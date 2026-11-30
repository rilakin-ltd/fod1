<script{!! $cspScriptAttr ?? '' !!}>
    (function () {
        function parseImages(raw) {
            try {
                var parsed = JSON.parse(raw);
                return Array.isArray(parsed) ? parsed.filter(Boolean) : [];
            } catch (e) {
                return [];
            }
        }

        function initGallery(root) {
            var images = parseImages(root.getAttribute('data-images') || '[]');
            if (images.length === 0) {
                return;
            }

            var img = root.querySelector('.mp-listing-gallery-img');
            var controls = root.parentElement && root.parentElement.querySelector('[data-listing-gallery-controls]');
            if (!controls) {
                controls = root.querySelector('[data-listing-gallery-controls]');
            }
            if (!img) {
                return;
            }

            var index = 0;
            var counter = controls ? controls.querySelector('[data-gallery-counter]') : null;
            var prev = controls ? controls.querySelector('[data-gallery-prev]') : null;
            var next = controls ? controls.querySelector('[data-gallery-next]') : null;

            function render() {
                img.src = images[index];
                if (counter) {
                    counter.textContent = (index + 1) + ' / ' + images.length;
                }
                if (prev) {
                    prev.disabled = images.length <= 1;
                }
                if (next) {
                    next.disabled = images.length <= 1;
                }
            }

            function step(delta) {
                if (images.length <= 1) {
                    return;
                }
                index = (index + delta + images.length) % images.length;
                render();
            }

            if (prev) {
                prev.addEventListener('click', function (event) {
                    event.preventDefault();
                    event.stopPropagation();
                    step(-1);
                });
            }
            if (next) {
                next.addEventListener('click', function (event) {
                    event.preventDefault();
                    event.stopPropagation();
                    step(1);
                });
            }

            render();
        }

        function initAll(root) {
            var nodes = root && root.querySelectorAll
                ? root.querySelectorAll('[data-listing-gallery]')
                : document.querySelectorAll('[data-listing-gallery]');
            nodes.forEach(initGallery);
        }

        window.MpListingGallery = { initAll: initAll };
        initAll();

        document.addEventListener('click', function (event) {
            var btn = event.target.closest('.mp-listing-card-gallery-controls [data-gallery-prev], .mp-listing-card-gallery-controls [data-gallery-next]');
            if (!btn) {
                return;
            }
            event.preventDefault();
            event.stopPropagation();

            var card = btn.closest('.mp-listing-card');
            if (!card) {
                return;
            }
            var gallery = card.querySelector('[data-listing-gallery]');
            if (!gallery) {
                return;
            }
            var images = parseImages(gallery.getAttribute('data-images') || '[]');
            if (images.length <= 1) {
                return;
            }

            var img = gallery.querySelector('.mp-listing-gallery-img');
            var counter = card.querySelector('[data-gallery-counter]');
            if (!img) {
                return;
            }

            var currentSrc = img.getAttribute('src');
            var index = Math.max(0, images.indexOf(currentSrc));
            if (index < 0) {
                index = 0;
            }
            index = btn.hasAttribute('data-gallery-prev')
                ? (index - 1 + images.length) % images.length
                : (index + 1) % images.length;

            img.src = images[index];
            if (counter) {
                counter.textContent = (index + 1) + ' / ' + images.length;
            }
        });
    })();
</script>