<script>
(function () {
    var modal = document.getElementById('mp-seller-review-modal');
    if (!modal) {
        return;
    }

    function openModal() {
        modal.hidden = false;
        document.body.classList.add('mp-review-modal-open');
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
        var closeBtn = modal.querySelector('.mp-review-modal-close');
        if (closeBtn) {
            closeBtn.focus();
        }
    }

    function closeModal() {
        modal.hidden = true;
        document.body.classList.remove('mp-review-modal-open');
    }

    document.querySelectorAll('[data-mp-review-open]').forEach(function (btn) {
        btn.addEventListener('click', openModal);
    });

    modal.querySelectorAll('[data-review-modal-close]').forEach(function (el) {
        el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) {
            closeModal();
        }
    });
})();
</script>