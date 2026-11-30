<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    var mq = window.matchMedia('(max-width: 899px)');
    var lastY = 0;
    var ticking = false;
    var minDelta = 8;
    var hideAfterY = 72;
    var body = document.body;

    if (!body.classList.contains('mp-products-browse')) {
        return;
    }

    function setRetracted(retracted) {
        body.classList.toggle('mp-chrome-retracted', retracted);
    }

    function onScrollFrame() {
        ticking = false;
        if (!mq.matches) {
            setRetracted(false);
            return;
        }

        var y = window.scrollY || document.documentElement.scrollTop || 0;
        var diff = y - lastY;

        if (y <= 6) {
            setRetracted(false);
            lastY = y;
            return;
        }

        if (diff > minDelta && y > hideAfterY) {
            setRetracted(true);
        } else if (diff < -minDelta) {
            setRetracted(false);
        }

        lastY = y;
    }

    function onScroll() {
        if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(onScrollFrame);
        }
    }

    function onMqChange() {
        if (!mq.matches) {
            setRetracted(false);
        }
        lastY = window.scrollY || 0;
    }

    lastY = window.scrollY || 0;
    window.addEventListener('scroll', onScroll, { passive: true });
    if (typeof mq.addEventListener === 'function') {
        mq.addEventListener('change', onMqChange);
    } else if (typeof mq.addListener === 'function') {
        mq.addListener(onMqChange);
    }
})();
</script>