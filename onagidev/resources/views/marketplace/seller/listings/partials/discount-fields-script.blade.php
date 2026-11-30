<script{!! $cspScriptAttr ?? '' !!}>
    (function () {
        var priceType = document.getElementById('price_type');
        var discountSection = document.getElementById('discount-section');
        var discountCheck = document.getElementById('has_discount');
        var compareWrap = document.getElementById('compare_at_price_wrap');
        var compareInput = document.getElementById('compare_at_price');
        var priceInput = document.getElementById('price');
        var priceLabel = document.getElementById('price-label');
        var percentEl = document.getElementById('discount_percent_display');

        if (!priceType || !discountCheck || !priceInput) {
            return;
        }

        function isContactPrice() {
            return priceType.value === 'contact';
        }

        function discountEnabled() {
            return !isContactPrice() && discountCheck.checked;
        }

        function updatePercent() {
            if (!percentEl) {
                return;
            }
            if (!discountEnabled()) {
                percentEl.hidden = true;
                percentEl.textContent = '';

                return;
            }

            var oldPrice = parseFloat(compareInput && compareInput.value ? compareInput.value : '');
            var newPrice = parseFloat(priceInput.value || '');

            if (!isFinite(oldPrice) || !isFinite(newPrice) || oldPrice <= 0 || newPrice <= 0 || newPrice >= oldPrice) {
                percentEl.hidden = false;
                percentEl.textContent = 'Enter a was price higher than the new price to see the discount %.';
                percentEl.classList.add('is-muted');

                return;
            }

            var pct = Math.round((1 - (newPrice / oldPrice)) * 100);
            percentEl.hidden = false;
            percentEl.classList.remove('is-muted');
            percentEl.textContent = 'Discount: ' + pct + '% off (save KSh ' + (oldPrice - newPrice).toLocaleString('en-KE', { maximumFractionDigits: 0 }) + ')';
        }

        function syncUi() {
            var contact = isContactPrice();

            if (discountSection) {
                discountSection.hidden = contact;
            }

            if (contact) {
                discountCheck.checked = false;
                if (compareWrap) {
                    compareWrap.hidden = true;
                }
                if (compareInput) {
                    compareInput.removeAttribute('required');
                }
                priceLabel.textContent = 'Price (KES)';
                updatePercent();

                return;
            }

            var on = discountCheck.checked;
            if (compareWrap) {
                compareWrap.hidden = !on;
            }
            if (compareInput) {
                if (on) {
                    compareInput.setAttribute('required', 'required');
                } else {
                    compareInput.removeAttribute('required');
                }
            }
            priceLabel.textContent = on ? 'New price (KES)' : 'Price (KES)';
            updatePercent();
        }

        priceType.addEventListener('change', syncUi);
        discountCheck.addEventListener('change', syncUi);
        if (compareInput) {
            compareInput.addEventListener('input', updatePercent);
        }
        priceInput.addEventListener('input', updatePercent);

        syncUi();
    })();
</script>