@php
    /** @var array<int, iterable<object|array>> $constituenciesByCountyId */
    $oldCountyId = old('county_id');
    $oldConstituencyId = old('constituency_id');
@endphp
<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    const byCounty = @json($constituenciesByCountyId);
    const countyEl = document.getElementById('county_id');
    const constituencyEl = document.getElementById('constituency_id');
    if (!countyEl || !constituencyEl) return;

    const oldConstituencyId = @json($oldConstituencyId);

    function optionLabel(item) {
        const code = item.iebc_code || '';
        return (code ? code + ' - ' : '') + item.name;
    }

    function fillConstituencies(preserveSelection) {
        const countyId = countyEl.value;
        constituencyEl.innerHTML = '<option value="">Select constituency</option>';
        constituencyEl.disabled = !countyId;

        if (!countyId || !byCounty[countyId]) {
            return;
        }

        byCounty[countyId].forEach(function (item) {
            const opt = document.createElement('option');
            opt.value = String(item.id);
            opt.textContent = optionLabel(item);
            if (preserveSelection && oldConstituencyId && String(item.id) === String(oldConstituencyId)) {
                opt.selected = true;
            }
            constituencyEl.appendChild(opt);
        });
    }

    countyEl.addEventListener('change', function () {
        fillConstituencies(false);
    });

    fillConstituencies(true);
})();
</script>