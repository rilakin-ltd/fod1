@php
    use App\Support\Marketplace\CoverAspect;
    $coverPresets = CoverAspect::PRESETS;
@endphp
<script{!! $cspScriptAttr ?? '' !!}>
window.MpImageCropConfig = {
    coverPresets: @json($coverPresets),
    avatarSize: 512,
};
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    if (typeof Cropper === 'undefined') return;

    var modal = document.getElementById('mp-image-crop-modal');
    var img = document.getElementById('mp-image-crop-image');
    var applyBtn = document.getElementById('mp-crop-apply');
    var aspectToolbar = document.getElementById('mp-crop-aspect-toolbar');
    var aspectOptions = document.getElementById('mp-crop-aspect-options');
    if (!modal || !img || !applyBtn) return;

    var cropper = null;
    var pending = null;
    var selectedAspectKey = 'banner-standard';

    function destroyCropper() {
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
    }

    function closeModal() {
        window.MpOverlay.close(modal, {
            bodyClass: 'mp-crop-modal-open',
            onClose: function () {
                destroyCropper();
                if (img.src && img.src.indexOf('blob:') === 0) {
                    URL.revokeObjectURL(img.src);
                }
                img.removeAttribute('src');
                pending = null;
            },
        });
    }

    function buildAspectButtons() {
        aspectOptions.innerHTML = '';
        Object.keys(MpImageCropConfig.coverPresets).forEach(function (key) {
            var preset = MpImageCropConfig.coverPresets[key];
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'mp-crop-aspect-btn';
            btn.dataset.aspectKey = key;
            btn.textContent = preset.label;
            if (key === selectedAspectKey) btn.classList.add('is-active');
            btn.addEventListener('click', function () {
                selectedAspectKey = key;
                aspectOptions.querySelectorAll('.mp-crop-aspect-btn').forEach(function (b) {
                    b.classList.toggle('is-active', b.dataset.aspectKey === key);
                });
                if (cropper) {
                    cropper.setAspectRatio(preset.ratio);
                }
                var field = pending && pending.aspectInput;
                if (field) field.value = key;
            });
            aspectOptions.appendChild(btn);
        });
    }

    function openModal(file, mode, onApply, aspectInput) {
        pending = { file: file, mode: mode, onApply: onApply, aspectInput: aspectInput };
        var url = URL.createObjectURL(file);
        img.src = url;

        destroyCropper();
        aspectToolbar.hidden = mode !== 'cover';
        if (mode === 'cover') {
            if (aspectInput && aspectInput.value) {
                selectedAspectKey = aspectInput.value;
            }
            buildAspectButtons();
        }

        window.MpOverlay.open(modal, { bodyClass: 'mp-crop-modal-open' });

        img.onload = function () {
            var ratio = 1;
            var preset = null;
            if (mode === 'cover') {
                preset = MpImageCropConfig.coverPresets[selectedAspectKey] || MpImageCropConfig.coverPresets['banner-standard'];
                ratio = preset.ratio;
            }
            cropper = new Cropper(img, {
                aspectRatio: ratio,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.92,
                responsive: true,
                background: false,
            });
        };
    }

    applyBtn.addEventListener('click', function () {
        if (!cropper || !pending) return;
        var canvas;
        if (pending.mode === 'avatar') {
            var size = MpImageCropConfig.avatarSize || 512;
            canvas = cropper.getCroppedCanvas({ width: size, height: size, imageSmoothingQuality: 'high' });
        } else {
            var p = MpImageCropConfig.coverPresets[selectedAspectKey] || MpImageCropConfig.coverPresets['banner-standard'];
            canvas = cropper.getCroppedCanvas({ width: p.width, height: p.height, imageSmoothingQuality: 'high' });
            if (pending.aspectInput) pending.aspectInput.value = selectedAspectKey;
        }
        if (!canvas) return;

        canvas.toBlob(function (blob) {
            if (!blob || !pending) return;
            var base = pending.file.name.replace(/\.[^.]+$/, '');
            var cropped = new File([blob], base + '-cropped.jpg', { type: 'image/jpeg', lastModified: Date.now() });
            pending.onApply(cropped);
            closeModal();
        }, 'image/jpeg', 0.9);
    });

    modal.querySelectorAll('[data-crop-close]').forEach(function (el) {
        el.addEventListener('click', closeModal);
    });

    window.MpImageCrop = { open: openModal };
})();
</script>