<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    var modal = document.getElementById('mp-seller-review-modal');
    if (!modal) {
        return;
    }

    function openModal() {
        window.MpOverlay.open(modal, {
            bodyClass: 'mp-review-modal-open',
            onOpen: function () {
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
                var closeBtn = modal.querySelector('.mp-review-modal-close');
                if (closeBtn) {
                    closeBtn.focus();
                }
            },
        });
    }

    function closeModal() {
        window.MpOverlay.close(modal, { bodyClass: 'mp-review-modal-open' });
    }

    document.querySelectorAll('[data-mp-review-open]').forEach(function (btn) {
        btn.addEventListener('click', openModal);
    });

    modal.querySelectorAll('[data-review-modal-close]').forEach(function (el) {
        el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && window.MpOverlay.isOpen(modal)) {
            closeModal();
        }
    });
})();
</script>