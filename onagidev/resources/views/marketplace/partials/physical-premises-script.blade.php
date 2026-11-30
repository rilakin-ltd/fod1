@php
    /** @var list<string> $physicalPremisesTypes */
    $shopNumberRequiredTypes = ['retail_shop', 'wholesaler'];
@endphp
@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush
@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script{!! $cspScriptAttr ?? '' !!}>
    (function () {
        const premisesTypes = @json($physicalPremisesTypes);
        const shopNumberTypes = @json($shopNumberRequiredTypes);
        const searchUrl = @json(route('marketplace.geocode.search'));
        const reverseUrl = @json(route('marketplace.geocode.reverse'));
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        const sellerTypeEl = document.getElementById('seller_type');
        const panel = document.getElementById('mp-premises-fields');
        const mapEl = document.getElementById('mp-premises-map');
        if (!sellerTypeEl || !panel || !mapEl) return;

        const latEl = document.getElementById('latitude');
        const lngEl = document.getElementById('longitude');
        const buildingNameEl = document.getElementById('building_name');
        const buildingAddressEl = document.getElementById('building_address');
        const searchInput = document.getElementById('premises_search');
        const searchBtn = document.getElementById('premises_search_btn');
        const resultsEl = document.getElementById('premises_search_results');
        const shopNumberField = document.getElementById('mp-shop-number-field');
        const shopNumberEl = document.getElementById('shop_number');
        const shopNumberRequiredMark = document.getElementById('mp-shop-number-required-mark');

        const defaultCenter = [-1.286389, 36.817223];
        const oldLat = parseFloat(latEl?.value || '');
        const oldLng = parseFloat(lngEl?.value || '');
        const startCenter = !Number.isNaN(oldLat) && !Number.isNaN(oldLng) ? [oldLat, oldLng] : defaultCenter;

        let map = null;
        let marker = null;
        let mapReady = false;

        function usesPremises() {
            return premisesTypes.includes(sellerTypeEl.value);
        }

        function shopNumberRequired() {
            return shopNumberTypes.includes(sellerTypeEl.value);
        }

        function togglePanel() {
            const show = usesPremises();
            panel.hidden = !show;
            if (shopNumberField) {
                const shopRequired = shopNumberRequired();
                if (shopNumberRequiredMark) {
                    shopNumberRequiredMark.hidden = !shopRequired;
                }
                if (shopNumberEl) {
                    shopNumberEl.required = shopRequired;
                }
            }
            if (show && !mapReady) {
                initMap();
            } else if (show && map) {
                setTimeout(function () { map.invalidateSize(); }, 120);
            }
        }

        function setMarker(lat, lng, pan) {
            if (!map) return;
            if (marker) {
                marker.setLatLng([lat, lng]);
            } else {
                marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                marker.on('dragend', function () {
                    const pos = marker.getLatLng();
                    applyPosition(pos.lat, pos.lng, true);
                });
            }
            latEl.value = String(lat);
            lngEl.value = String(lng);
            if (pan) {
                map.setView([lat, lng], Math.max(map.getZoom(), 16));
            }
        }

        function applyPosition(lat, lng, reverse) {
            setMarker(lat, lng, false);
            if (!reverse) return;
            const url = reverseUrl + '?lat=' + encodeURIComponent(lat) + '&lng=' + encodeURIComponent(lng);
            fetch(url, { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf || '' } })
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (data) {
                    if (!data || !data.result) return;
                    if (data.result.name && buildingNameEl && !buildingNameEl.value) {
                        buildingNameEl.value = data.result.name;
                    }
                    if (data.result.display_name && buildingAddressEl) {
                        buildingAddressEl.value = data.result.display_name;
                    }
                })
                .catch(function () {});
        }

        function initMap() {
            if (mapReady) return;
            map = L.map(mapEl, { scrollWheelZoom: true }).setView(startCenter, 13);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);
            map.on('click', function (e) {
                applyPosition(e.latlng.lat, e.latlng.lng, true);
            });
            if (!Number.isNaN(oldLat) && !Number.isNaN(oldLng)) {
                setMarker(oldLat, oldLng, true);
            }
            mapReady = true;
        }

        function renderResults(items) {
            resultsEl.innerHTML = '';
            if (!items.length) {
                resultsEl.hidden = true;
                return;
            }
            items.forEach(function (item) {
                const li = document.createElement('li');
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'mp-premises-result';
                btn.textContent = item.display_name || item.name;
                btn.addEventListener('click', function () {
                    resultsEl.hidden = true;
                    if (item.name && buildingNameEl) {
                        buildingNameEl.value = item.name;
                    }
                    if (item.display_name && buildingAddressEl) {
                        buildingAddressEl.value = item.display_name;
                    }
                    applyPosition(item.lat, item.lon, false);
                    map && map.setView([item.lat, item.lon], 17);
                });
                li.appendChild(btn);
                resultsEl.appendChild(li);
            });
            resultsEl.hidden = false;
        }

        function runSearch() {
            const q = (searchInput?.value || '').trim();
            if (!q) return;
            const url = searchUrl + '?q=' + encodeURIComponent(q);
            fetch(url, { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf || '' } })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    renderResults(data.results || []);
                })
                .catch(function () { renderResults([]); });
        }

        sellerTypeEl.addEventListener('change', togglePanel);
        searchBtn?.addEventListener('click', runSearch);
        searchInput?.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                runSearch();
            }
        });

        togglePanel();
    })();
    </script>
@endpush