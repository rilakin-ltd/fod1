<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    var modal = document.getElementById('mp-contact-seller-modal');
    if (!modal) {
        return;
    }

    function openModal() {
        window.MpOverlay.open(modal, {
            bodyClass: 'mp-contact-modal-open',
            onOpen: function () {
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
                var closeBtn = modal.querySelector('.mp-contact-modal-close');
                if (closeBtn) {
                    closeBtn.focus();
                }
            },
        });
    }

    function closeModal() {
        window.MpOverlay.close(modal, { bodyClass: 'mp-contact-modal-open' });
    }

    document.querySelectorAll('[data-mp-contact-open]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            openModal();
        });
    });

    modal.querySelectorAll('[data-contact-close]').forEach(function (el) {
        el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && window.MpOverlay.isOpen(modal)) {
            closeModal();
        }
    });
})();
</script>