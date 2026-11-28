<script>
(function () {
    var modal = document.getElementById('mp-contact-seller-modal');
    if (!modal) {
        return;
    }

    function openModal() {
        modal.hidden = false;
        document.body.classList.add('mp-contact-modal-open');
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
        var closeBtn = modal.querySelector('.mp-contact-modal-close');
        if (closeBtn) {
            closeBtn.focus();
        }
    }

    function closeModal() {
        modal.hidden = true;
        document.body.classList.remove('mp-contact-modal-open');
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
        if (e.key === 'Escape' && !modal.hidden) {
            closeModal();
        }
    });
})();
</script>