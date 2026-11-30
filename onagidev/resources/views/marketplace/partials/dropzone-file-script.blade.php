<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    function initDropzone(zone) {
        var input = zone.querySelector('.mp-dropzone-input');
        var filenameEl = zone.querySelector('[data-dropzone-filename]');
        var field = zone.closest('.mp-dropzone-field');
        var previewId = field ? field.querySelector('.mp-dropzone-preview') : null;
        var cropMode = field ? field.getAttribute('data-crop-mode') : null;
        var aspectFieldId = field ? field.getAttribute('data-crop-aspect-field') : null;
        var aspectInput = aspectFieldId ? document.getElementById(aspectFieldId) : null;
        if (!input) return;

        function showName(file) {
            if (!filenameEl || !file) {
                if (filenameEl) filenameEl.hidden = true;
                return;
            }
            filenameEl.textContent = file.name;
            filenameEl.hidden = false;
        }

        function previewFile(file) {
            if (!previewId || !file || !file.type.startsWith('image/')) return;
            previewId.innerHTML = '';
            var img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = 'Preview';
            img.onload = function () { URL.revokeObjectURL(img.src); };
            previewId.appendChild(img);
            previewId.hidden = false;
        }

        function assignFile(file) {
            if (!file) return;

            function commit(croppedFile) {
                try {
                    var dt = new DataTransfer();
                    dt.items.add(croppedFile);
                    input.files = dt.files;
                } catch (e) {
                    return;
                }
                showName(croppedFile);
                previewFile(croppedFile);
                zone.classList.add('is-filled');
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }

            if (cropMode && window.MpImageCrop && file.type.startsWith('image/')) {
                window.MpImageCrop.open(file, cropMode, commit, aspectInput);
                return;
            }

            commit(file);
        }

        zone.addEventListener('click', function (e) {
            if (e.target === input) return;
            input.click();
        });

        zone.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                input.click();
            }
        });

        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            if (!file) return;
            if (cropMode && window.MpImageCrop) {
                input.value = '';
                assignFile(file);
                return;
            }
            showName(file);
            if (file) previewFile(file);
        });

        ['dragenter', 'dragover'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) {
                e.preventDefault();
                e.stopPropagation();
                zone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) {
                e.preventDefault();
                e.stopPropagation();
                zone.classList.remove('is-dragover');
            });
        });

        zone.addEventListener('drop', function (e) {
            var file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                assignFile(file);
            }
        });
    }

    document.querySelectorAll('.mp-dropzone').forEach(initDropzone);
})();
</script>