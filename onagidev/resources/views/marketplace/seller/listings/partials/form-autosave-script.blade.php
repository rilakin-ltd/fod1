@php
    $draftKey = 'fodm-mp-listing-' . auth()->id() . '-' . ($isEdit ? 'edit-' . $listing->id : 'new-' . $offer->value);
    $shouldClearDraft = session('listing_form_saved') === true;
    $serverStamp = $isEdit && $listing->updated_at ? $listing->updated_at->toIso8601String() : null;
@endphp
<script{!! $cspScriptAttr ?? '' !!}>
    (function () {
        var form = document.getElementById('listing-form');
        if (!form) {
            return;
        }

        var storageKey = @json($draftKey);
        var shouldClearDraft = @json($shouldClearDraft);
        var hasValidationErrors = @json($errors->any());
        var isEdit = @json($isEdit);
        var serverStamp = @json($serverStamp);

        var statusEl = document.getElementById('listing-autosave-status');
        var restoredBanner = document.getElementById('listing-draft-restored');
        var debounceTimer = null;
        var dirty = false;

        var fieldNames = [
            'title',
            'service_specialty',
            'category_id',
            'county_id',
            'town',
            'price_type',
            'price',
            'compare_at_price',
            'condition',
            'stock_quantity',
            'description',
        ];

        var otherCategoryEl = document.getElementById('listing_attributes_other_category_detail');

        function readForm() {
            var payload = { savedAt: new Date().toISOString() };
            fieldNames.forEach(function (name) {
                var el = form.elements.namedItem(name);
                if (!el) {
                    return;
                }
                payload[name] = el.value;
            });
            if (otherCategoryEl) {
                payload.listing_attributes_other_category_detail = otherCategoryEl.value;
            }
            var discountCheck = form.querySelector('#has_discount');
            if (discountCheck) {
                payload.has_discount = discountCheck.checked ? '1' : '0';
            }
            return payload;
        }

        function applyForm(payload) {
            if (!payload) {
                return;
            }
            fieldNames.forEach(function (name) {
                if (!Object.prototype.hasOwnProperty.call(payload, name)) {
                    return;
                }
                var el = form.elements.namedItem(name);
                if (!el) {
                    return;
                }
                el.value = payload[name];
            });
            if (otherCategoryEl && Object.prototype.hasOwnProperty.call(payload, 'listing_attributes_other_category_detail')) {
                otherCategoryEl.value = payload.listing_attributes_other_category_detail;
            }
            var discountCheck = form.querySelector('#has_discount');
            if (discountCheck && Object.prototype.hasOwnProperty.call(payload, 'has_discount')) {
                discountCheck.checked = payload.has_discount === '1' || payload.has_discount === true;
                discountCheck.dispatchEvent(new Event('change'));
            }
        }

        function setStatus(message) {
            if (!statusEl) {
                return;
            }
            statusEl.textContent = message;
            statusEl.hidden = !message;
        }

        function persistLocal() {
            try {
                localStorage.setItem(storageKey, JSON.stringify(readForm()));
                setStatus('Draft saved on this device · ' + new Date().toLocaleTimeString());
            } catch (e) {
                setStatus('Could not save draft locally (browser storage may be full or blocked).');
            }
        }

        function scheduleLocalSave() {
            dirty = true;
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(persistLocal, 450);
        }

        function clearDraft() {
            try {
                localStorage.removeItem(storageKey);
            } catch (e) {
                /* ignore */
            }
            dirty = false;
            setStatus('');
        }

        function isDraftNewerThanServer(payload) {
            if (!payload || !payload.savedAt) {
                return false;
            }
            if (!isEdit || !serverStamp) {
                return true;
            }
            return new Date(payload.savedAt).getTime() > new Date(serverStamp).getTime();
        }

        function restoreDraftIfNeeded() {
            if (shouldClearDraft) {
                clearDraft();
                setStatus('');
                return;
            }

            var saved;
            try {
                saved = localStorage.getItem(storageKey);
            } catch (e) {
                return;
            }

            if (!saved) {
                setStatus('Auto-saving your entries on this device as you type.');
                return;
            }

            var payload;
            try {
                payload = JSON.parse(saved);
            } catch (e) {
                return;
            }

            if (hasValidationErrors) {
                persistLocal();
                setStatus('Draft kept locally after validation errors.');
                return;
            }

            if (!isDraftNewerThanServer(payload)) {
                clearDraft();
                setStatus('Auto-saving your entries on this device as you type.');
                return;
            }

            applyForm(payload);

            if (restoredBanner) {
                var when = payload.savedAt ? new Date(payload.savedAt).toLocaleString() : 'earlier';
                restoredBanner.textContent = 'Restored your unsaved draft from ' + when + '. Photos are not stored offline - re-select files if needed.';
                restoredBanner.hidden = false;
            }
            setStatus('Draft restored from this device.');
            dirty = true;
        }

        fieldNames.forEach(function (name) {
            var el = form.elements.namedItem(name);
            if (!el) {
                return;
            }
            el.addEventListener('input', scheduleLocalSave);
            el.addEventListener('change', scheduleLocalSave);
        });

        form.addEventListener('submit', function () {
            clearDraft();
        });

        window.addEventListener('beforeunload', function (event) {
            if (!dirty) {
                return;
            }
            persistLocal();
            event.preventDefault();
            event.returnValue = '';
        });

        document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'hidden') {
                persistLocal();
            }
        });

        restoreDraftIfNeeded();
    })();
</script>