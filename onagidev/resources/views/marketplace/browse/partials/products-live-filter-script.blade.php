<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    var form = document.getElementById('mp-products-filter-form');
    var results = document.getElementById('mp-products-results');
    if (!form || !results) {
        return;
    }

    var resultsUrl = form.getAttribute('data-results-url') || '';
    var indexUrl = form.getAttribute('action') || window.location.pathname;
    var searchInput = form.querySelector('input[name="q"]');
    var filterLink = form.querySelector('[data-mp-products-filter-link]');
    var debounceTimer = null;
    var requestId = 0;
    var DEBOUNCE_MS = 320;

    function hiddenFor(key) {
        return form.querySelector('input[name="' + key + '"]');
    }

    function syncSelectsFromHidden() {
        form.querySelectorAll('[data-mp-filter-sync]').forEach(function (sel) {
            var key = sel.getAttribute('data-mp-filter-sync');
            var hidden = hiddenFor(key);
            if (hidden) {
                sel.value = hidden.value || (key === 'sort' ? 'newest' : '');
            }
        });
    }

    function syncHiddenFromSelect(sel) {
        var key = sel.getAttribute('data-mp-filter-sync');
        var hidden = hiddenFor(key);
        if (hidden) {
            hidden.value = sel.value;
        }
    }

    function buildParams(page) {
        var params = new URLSearchParams(new FormData(form));
        params.forEach(function (value, key) {
            if (value === '' || (key === 'sort' && value === 'newest')) {
                params.delete(key);
            }
        });
        if (page && page > 1) {
            params.set('page', String(page));
        } else {
            params.delete('page');
        }
        return params;
    }

    function syncUrl(params) {
        var qs = params.toString();
        var next = qs ? indexUrl + '?' + qs : indexUrl;
        if (window.location.pathname + window.location.search !== next) {
            window.history.replaceState(null, '', next);
        }
    }

    function updateFilterLink() {
        if (!filterLink || !filterLink.href) {
            return;
        }
        var base = filterLink.href.split('?')[0];
        var params = buildParams();
        filterLink.href = params.toString() ? base + '?' + params.toString() : base;
    }

    function afterInject() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
        if (window.MpListingGallery && typeof window.MpListingGallery.initAll === 'function') {
            window.MpListingGallery.initAll(results);
        }
    }

    function setLoading(loading) {
        results.classList.toggle('mp-products-results--loading', loading);
        results.setAttribute('aria-busy', loading ? 'true' : 'false');
    }

    function fetchResults(page) {
        if (!resultsUrl) {
            return;
        }
        var params = buildParams(page);
        var id = ++requestId;
        setLoading(true);
        fetch(resultsUrl + '?' + params.toString(), {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
        })
            .then(function (res) {
                if (!res.ok) {
                    throw new Error('Request failed');
                }
                return res.json();
            })
            .then(function (data) {
                if (id !== requestId) {
                    return;
                }
                results.innerHTML = data.html || '';
                syncUrl(params);
                updateFilterLink();
                afterInject();
            })
            .catch(function () {
                if (id !== requestId) {
                    return;
                }
                results.innerHTML = '<div class="mp-empty">Could not load products. Try again.</div>';
            })
            .finally(function () {
                if (id === requestId) {
                    setLoading(false);
                }
            });
    }

    function scheduleFetch() {
        window.clearTimeout(debounceTimer);
        debounceTimer = window.setTimeout(function () {
            fetchResults(1);
        }, DEBOUNCE_MS);
    }

    syncSelectsFromHidden();
    updateFilterLink();

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        window.clearTimeout(debounceTimer);
        fetchResults(1);
    });

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            updateFilterLink();
            scheduleFetch();
        });
    }

    form.querySelectorAll('[data-mp-filter-sync]').forEach(function (sel) {
        sel.addEventListener('change', function () {
            syncHiddenFromSelect(sel);
            updateFilterLink();
            window.clearTimeout(debounceTimer);
            fetchResults(1);
        });
    });

    results.addEventListener('click', function (e) {
        var link = e.target.closest('.mp-pagination-wrap a[href]');
        if (!link) {
            return;
        }
        e.preventDefault();
        try {
            var pageUrl = new URL(link.href, window.location.origin);
            var page = parseInt(pageUrl.searchParams.get('page') || '1', 10);
            fetchResults(page > 0 ? page : 1);
            results.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (err) {
            window.location.href = link.href;
        }
    });
})();
</script>