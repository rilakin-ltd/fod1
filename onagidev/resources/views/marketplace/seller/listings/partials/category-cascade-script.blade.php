@php
    $picker = $categoryPicker ?? [];
    $categoryApiBase = rtrim(route('marketplace.api.categories.index'), '/');
@endphp
<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    var root = document.getElementById('category-cascade');
    if (!root) return;

    var levelsEl = document.getElementById('category-cascade-levels');
    var hiddenCategory = document.getElementById('category_id');
    var summaryEl = document.getElementById('category-cascade-summary');
    var otherWrap = document.getElementById('category-other-detail-wrap');
    var otherInput = document.getElementById('listing_attributes_other_category_detail');
    var listingType = root.getAttribute('data-listing-type') || 'product';
    var apiBase = @json($categoryApiBase);
    var embeddedRoots = @json($picker['roots'] ?? []);
    var initialChain = @json($picker['initialChain'] ?? []);
    var initialOther = @json($picker['initialOtherDetail'] ?? '');

    var LEVEL_LABELS = ['Main category', 'Subcategory', 'Type', 'Specific type', 'More detail'];

    function childrenUrl(parentId) {
        return apiBase + '/' + encodeURIComponent(parentId) + '/children?listing_type=' + encodeURIComponent(listingType);
    }

    function fetchChildren(parentId) {
        return fetch(childrenUrl(parentId), {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        }).then(function (res) {
            if (!res.ok) throw new Error('load failed');
            return res.json();
        }).then(function (payload) {
            return payload.children || [];
        });
    }

    function sortNodes(items) {
        return items.slice().sort(function (a, b) {
            var nameA = a.kind === 'alias' ? (a.label || '') : (a.name || '');
            var nameB = b.kind === 'alias' ? (b.label || '') : (b.name || '');
            return nameA.localeCompare(nameB, undefined, { sensitivity: 'base' });
        });
    }

    function clearFromLevel(level) {
        levelsEl.querySelectorAll('[data-level]').forEach(function (row) {
            if (parseInt(row.getAttribute('data-level'), 10) >= level) {
                row.remove();
            }
        });
    }

    function applyLeaf(node) {
        if (!node || !node.id) {
            hiddenCategory.value = '';
            summaryEl.hidden = true;
            otherWrap.hidden = true;
            if (otherInput) otherInput.removeAttribute('required');
            return;
        }

        hiddenCategory.value = node.id;
        var pathParts = [];
        levelsEl.querySelectorAll('select').forEach(function (sel) {
            var n = readPayload(sel);
            if (n && n.name) pathParts.push(n.name);
        });
        summaryEl.textContent = pathParts.length
            ? 'Selected: ' + pathParts.join(' › ')
            : 'Selected: ' + (node.name || node.id);
        summaryEl.hidden = false;
        summaryEl.classList.remove('is-error');

        var isOther = !!node.is_other;
        otherWrap.hidden = !isOther;
        if (otherInput) {
            if (isOther) {
                otherInput.setAttribute('required', 'required');
            } else {
                otherInput.removeAttribute('required');
            }
        }
    }

    function buildSelect(level, options, selectedId) {
        var row = document.createElement('div');
        row.className = 'mp-category-cascade-level';
        row.setAttribute('data-level', String(level));

        var label = document.createElement('label');
        label.textContent = LEVEL_LABELS[level] || ('Level ' + (level + 1));
        label.setAttribute('for', 'category_level_' + level);

        var select = document.createElement('select');
        select.className = 'mp-input';
        select.id = 'category_level_' + level;
        if (level === 0) select.required = true;

        var ph = document.createElement('option');
        ph.value = '';
        ph.textContent = level === 0 ? 'Select main category' : 'Select next level';
        select.appendChild(ph);

        sortNodes(options).forEach(function (item) {
            var opt = document.createElement('option');
            if (item.kind === 'alias') {
                opt.value = 'alias:' + item.target_id;
                opt.textContent = item.label;
                opt.dataset.payload = JSON.stringify({
                    kind: 'alias',
                    target_id: item.target_id,
                    id: item.target_id,
                    name: item.label,
                    selectable: false,
                    has_children: true,
                    is_other: false,
                });
            } else {
                opt.value = item.id;
                opt.textContent = item.name;
                opt.dataset.payload = JSON.stringify({
                    kind: 'node',
                    id: item.id,
                    name: item.name,
                    selectable: !!item.selectable,
                    has_children: !!item.has_children,
                    is_other: !!item.is_other,
                });
            }
            var matchId = item.kind === 'alias' ? item.target_id : item.id;
            if (selectedId && matchId === selectedId) {
                opt.selected = true;
            }
            select.appendChild(opt);
        });

        select.addEventListener('change', function () {
            handleChange(level, select);
        });

        row.appendChild(label);
        row.appendChild(select);
        levelsEl.appendChild(row);
        return select;
    }

    function readPayload(select) {
        var opt = select.options[select.selectedIndex];
        if (!opt || !opt.value || !opt.dataset.payload) return null;
        try {
            return JSON.parse(opt.dataset.payload);
        } catch (e) {
            return null;
        }
    }

    function handleChange(level, select) {
        clearFromLevel(level + 1);
        applyLeaf(null);

        var node = readPayload(select);
        if (!node) return;

        if (node.kind === 'alias') {
            fetchChildren(node.target_id).then(function (children) {
                if (children.length) {
                    buildSelect(level + 1, children, null);
                }
            });
            return;
        }

        if (node.has_children) {
            fetchChildren(node.id).then(function (children) {
                if (children.length) {
                    buildSelect(level + 1, children, null);
                } else if (node.selectable) {
                    applyLeaf(node);
                }
            });
            return;
        }

        if (node.selectable) {
            applyLeaf(node);
        }
    }

    function hydrateFromChain(chain) {
        if (!chain.length) {
            buildSelect(0, embeddedRoots, null);
            return;
        }

        buildSelect(0, embeddedRoots, chain[0]);

        var step = 0;

        function loadNext() {
            if (step >= chain.length - 1) {
                var leafId = chain[chain.length - 1];
                var lastRow = levelsEl.querySelector('[data-level="' + step + '"] select');
                var node = lastRow ? readPayload(lastRow) : null;
                if (node && node.selectable && !node.has_children) {
                    applyLeaf(node);
                } else {
                    hiddenCategory.value = leafId;
                    summaryEl.textContent = 'Selected: ' + leafId;
                    summaryEl.hidden = false;
                    if (leafId.indexOf('.other') !== -1 || (node && node.is_other)) {
                        otherWrap.hidden = false;
                        if (otherInput) otherInput.setAttribute('required', 'required');
                        if (initialOther && otherInput) otherInput.value = initialOther;
                    }
                }
                return;
            }

            var parentId = chain[step];
            var childId = chain[step + 1];
            fetchChildren(parentId).then(function (children) {
                step += 1;
                buildSelect(step, children, childId);
                loadNext();
            }).catch(function () {
                buildSelect(0, embeddedRoots, null);
            });
        }

        if (chain.length === 1) {
            var sel = levelsEl.querySelector('select');
            var node = sel ? readPayload(sel) : null;
            if (node && node.selectable && !node.has_children) {
                applyLeaf(node);
            } else {
                hiddenCategory.value = chain[0];
                summaryEl.hidden = false;
                summaryEl.textContent = 'Selected: ' + chain[0];
            }
        } else {
            loadNext();
        }
    }

    hydrateFromChain(initialChain);

    var form = document.getElementById('listing-form');
    if (form) {
        form.addEventListener('submit', function (e) {
            if (!hiddenCategory.value) {
                e.preventDefault();
                summaryEl.textContent = 'Please choose a category down to the most specific level (or Other).';
                summaryEl.hidden = false;
                summaryEl.classList.add('is-error');
            }
        });
    }
})();
</script>