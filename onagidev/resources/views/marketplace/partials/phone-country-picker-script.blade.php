@php
    $countries = $phoneCountries ?? [];
@endphp
<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    var countries = @json(array_values($countries));
    var flagCdnBase = @json(rtrim((string) config('marketplace.phone_flag_cdn', 'https://flagcdn.com/w40'), '/'));
    if (!countries.length) {
        return;
    }

    function countryByCode(code) {
        for (var i = 0; i < countries.length; i++) {
            if (countries[i].code === code) {
                return countries[i];
            }
        }
        return countries[0];
    }

    function flagImageUrl(code) {
        return flagCdnBase + '/' + String(code || '').toLowerCase() + '.png';
    }

    function createFlagImg(code) {
        var img = document.createElement('img');
        img.className = 'mp-country-flag-img';
        img.src = flagImageUrl(code);
        img.alt = '';
        img.width = 20;
        img.height = 15;
        img.decoding = 'async';
        img.loading = 'lazy';
        return img;
    }

    function filterCountries(query) {
        query = (query || '').trim().toLowerCase();
        if (!query) {
            return countries;
        }
        var dialDigits = query.replace(/^\+/, '');
        return countries.filter(function (c) {
            return (
                c.name.toLowerCase().indexOf(query) !== -1
                || c.code.toLowerCase().indexOf(query) !== -1
                || c.dial.toLowerCase().indexOf(query) !== -1
                || (dialDigits && c.dial.replace(/\D/g, '').indexOf(dialDigits) !== -1)
            );
        });
    }

    function setTriggerLabel(labelEl, country) {
        if (!labelEl || !country) {
            return;
        }
        labelEl.innerHTML = '';
        labelEl.appendChild(createFlagImg(country.code));
        var dial = document.createElement('span');
        dial.className = 'mp-phone-country-dial';
        dial.textContent = country.dial || '';
        labelEl.appendChild(dial);
    }

    function buildOptionLabel(country) {
        var wrap = document.createElement('span');
        wrap.className = 'mp-phone-country-option-label';
        wrap.appendChild(createFlagImg(country.code));
        var text = document.createElement('span');
        text.className = 'mp-phone-country-option-text';
        text.textContent = country.dial + ' ' + country.name;
        wrap.appendChild(text);
        return wrap;
    }

    function closeAll(except) {
        document.querySelectorAll('[data-mp-phone-country-picker]').forEach(function (root) {
            if (except && root === except) {
                return;
            }
            var panel = root.querySelector('.mp-phone-country-panel');
            var trigger = root.querySelector('.mp-phone-country-trigger');
            if (panel) {
                panel.hidden = true;
            }
            if (trigger) {
                trigger.setAttribute('aria-expanded', 'false');
            }
        });
    }

    function initPicker(root) {
        var hidden = root.querySelector('input[type="hidden"][name]');
        var trigger = root.querySelector('.mp-phone-country-trigger');
        var panel = root.querySelector('.mp-phone-country-panel');
        var search = root.querySelector('.mp-phone-country-search');
        var list = root.querySelector('.mp-phone-country-list');
        var label = root.querySelector('.mp-phone-country-trigger-label');
        if (!hidden || !trigger || !panel || !search || !list || !label) {
            return;
        }

        function renderList(items) {
            list.innerHTML = '';
            if (!items.length) {
                var empty = document.createElement('li');
                empty.className = 'mp-phone-country-empty';
                empty.textContent = 'No countries match your search.';
                list.appendChild(empty);
                return;
            }
            items.forEach(function (c) {
                var li = document.createElement('li');
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'mp-phone-country-option';
                btn.setAttribute('role', 'option');
                btn.dataset.code = c.code;
                btn.appendChild(buildOptionLabel(c));
                if (hidden.value === c.code) {
                    btn.setAttribute('aria-selected', 'true');
                }
                btn.addEventListener('click', function () {
                    hidden.value = c.code;
                    setTriggerLabel(label, c);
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
            renderList(countries);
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
            renderList(filterCountries(search.value));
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

        var initial = countryByCode(hidden.value);
        setTriggerLabel(label, initial);
    }

    document.querySelectorAll('[data-mp-phone-country-picker]').forEach(initPicker);

    function stripLeadingZero(el) {
        if (!el) {
            return;
        }
        var digits = el.value.replace(/\D/g, '');
        var trimmed = digits.replace(/^0+/, '');
        if (el.value !== trimmed) {
            el.value = trimmed;
        }
    }

    document.querySelectorAll('[data-mp-phone-national]').forEach(function (el) {
        el.addEventListener('input', function () {
            stripLeadingZero(el);
        });
        el.addEventListener('blur', function () {
            stripLeadingZero(el);
        });
    });
})();
</script>