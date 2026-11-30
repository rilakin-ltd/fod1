<script{!! $cspScriptAttr ?? '' !!}>
    (function () {
        var input = document.getElementById('images');
        var gallery = document.getElementById('listing-image-gallery');
        var previewRoot = document.getElementById('listing-image-preview-root');
        var emptyState = document.getElementById('listing-image-gallery-empty');
        var maxImages = 5;

        if (!input || !previewRoot || !gallery) {
            return;
        }

        var objectUrls = [];

        function revokeObjectUrls() {
            objectUrls.forEach(function (url) {
                URL.revokeObjectURL(url);
            });
            objectUrls = [];
        }

        function syncGalleryVisibility() {
            var hasSaved = gallery.querySelector('.mp-listing-image-tile--saved') !== null;
            var hasPending = previewRoot.children.length > 0;

            if (hasSaved || hasPending) {
                gallery.hidden = false;
                if (emptyState) {
                    emptyState.hidden = true;
                }
            } else if (emptyState) {
                gallery.hidden = true;
                emptyState.hidden = false;
            }
        }

        function renderPreviews() {
            revokeObjectUrls();
            previewRoot.innerHTML = '';

            var files = Array.prototype.slice.call(input.files || [], 0, maxImages);

            files.forEach(function (file, index) {
                if (!file.type.match(/^image\//)) {
                    return;
                }

                var url = URL.createObjectURL(file);
                objectUrls.push(url);

                var tile = document.createElement('figure');
                tile.className = 'mp-listing-image-tile mp-listing-image-tile--pending';

                var img = document.createElement('img');
                img.src = url;
                img.alt = 'Selected image ' + (index + 1);

                var tag = document.createElement('span');
                tag.className = 'mp-listing-image-tag';
                tag.textContent = 'New';

                tile.appendChild(img);
                tile.appendChild(tag);
                previewRoot.appendChild(tile);
            });

            syncGalleryVisibility();

            if (window.lucide) {
                window.lucide.createIcons();
            }
        }

        input.addEventListener('change', renderPreviews);
        syncGalleryVisibility();
    })();
</script>