<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    function parseOptions(root) {
        try {
            return JSON.parse(root.getAttribute('data-options') || '[]');
        } catch (e) {
            return [];
        }
    }

    function filterOptions(options, query) {
        query = (query || '').trim().toLowerCase();
        if (!query) {
            return options;
        }
        return options.filter(function (row) {
            return String(row.label || '').toLowerCase().indexOf(query) !== -1
                || String(row.value || '').toLowerCase().indexOf(query) !== -1;
        });
    }

    function optionByValue(options, value) {
        for (var i = 0; i < options.length; i++) {
            if (String(options[i].value) === String(value)) {
                return options[i];
            }
        }
        return null;
    }

    function closeAll(except) {
        document.querySelectorAll('[data-mp-searchable-select]').forEach(function (root) {
            if (except && root === except) {
                return;
            }
            var panel = root.querySelector('.mp-searchable-select-panel');
            var trigger = root.querySelector('.mp-searchable-select-trigger');
            if (panel) {
                panel.hidden = true;
            }
            if (trigger) {
                trigger.setAttribute('aria-expanded', 'false');
            }
        });
    }

    function initSearchableSelect(root) {
        var options = parseOptions(root);
        var placeholder = root.getAttribute('data-placeholder') || 'Select…';
        var hidden = root.querySelector('input[type="hidden"][name]');
        var trigger = root.querySelector('.mp-searchable-select-trigger');
        var panel = root.querySelector('.mp-searchable-select-panel');
        var search = root.querySelector('.mp-searchable-select-search');
        var list = root.querySelector('.mp-searchable-select-list');
        var triggerLabel = root.querySelector('.mp-searchable-select-trigger-label');
        if (!hidden || !trigger || !panel || !search || !list || !triggerLabel) {
            return;
        }

        function updateTriggerFromValue() {
            var row = optionByValue(options, hidden.value);
            if (row) {
                triggerLabel.textContent = row.label;
                triggerLabel.classList.remove('is-placeholder');
            } else {
                triggerLabel.textContent = placeholder;
                triggerLabel.classList.add('is-placeholder');
            }
        }

        function renderList(items) {
            list.innerHTML = '';
            if (!items.length) {
                var empty = document.createElement('li');
                empty.className = 'mp-searchable-select-empty';
                empty.textContent = 'No matches found.';
                list.appendChild(empty);
                return;
            }
            items.forEach(function (row) {
                var li = document.createElement('li');
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'mp-searchable-select-option';
                btn.setAttribute('role', 'option');
                btn.dataset.value = row.value;
                btn.textContent = row.label;
                if (String(hidden.value) === String(row.value)) {
                    btn.setAttribute('aria-selected', 'true');
                }
                btn.addEventListener('click', function () {
                    hidden.value = row.value;
                    updateTriggerFromValue();
                    hidden.dispatchEvent(new Event('change', { bubbles: true }));
                    closeAll();
                    trigger.focus();
                });
                li.appendChild(btn);
                list.appendChild(li);
            });
        }

        function openPanel() {
            closeAll(root);
            panel.hidden = false;
            trigger.setAttribute('aria-expanded', 'true');
            search.value = '';
            renderList(options);
            search.focus();
        }

        trigger.addEventListener('click', function () {
            if (panel.hidden) {
                openPanel();
            } else {
                panel.hidden = true;
                trigger.setAttribute('aria-expanded', 'false');
            }
        });

        search.addEventListener('input', function () {
            renderList(filterOptions(options, search.value));
        });

        search.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                panel.hidden = true;
                trigger.setAttribute('aria-expanded', 'false');
                trigger.focus();
            }
        });

        document.addEventListener('click', function (e) {
            if (!root.contains(e.target)) {
                panel.hidden = true;
                trigger.setAttribute('aria-expanded', 'false');
            }
        });

        updateTriggerFromValue();
    }

    document.querySelectorAll('[data-mp-searchable-select]').forEach(initSearchableSelect);
})();
</script>