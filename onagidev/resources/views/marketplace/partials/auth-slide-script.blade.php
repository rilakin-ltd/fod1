<script{!! $cspScriptAttr ?? '' !!}>
    (function () {
        var card = document.getElementById('mpAuthCard');
        if (!card) {
            return;
        }

        var signInPane = document.getElementById('mpAuthSignIn');
        var signUpPane = document.getElementById('mpAuthSignUp');
        var mobileHero = document.querySelector('.mp-auth-mobile-hero');
        var loginUrl = card.dataset.loginUrl;
        var registerUrl = card.dataset.registerUrl;
        var animating = false;

        function setAuthMode(mode, updateHistory) {
            if (animating && mode === card.getAttribute('data-auth-mode')) {
                return;
            }

            var isSignUp = mode === 'register';
            animating = true;
            card.classList.toggle('mp-auth-card--sign-up', isSignUp);
            card.setAttribute('data-auth-mode', mode);

            if (signInPane) {
                signInPane.setAttribute('aria-hidden', isSignUp ? 'true' : 'false');
            }
            if (signUpPane) {
                signUpPane.setAttribute('aria-hidden', isSignUp ? 'false' : 'true');
            }
            if (mobileHero) {
                mobileHero.classList.toggle('is-register', isSignUp);
            }

            if (updateHistory !== false) {
                var url = isSignUp ? registerUrl : loginUrl;
                history.replaceState({ mpAuth: mode }, '', url);
            }

            window.setTimeout(function () {
                animating = false;
                var focusTarget = isSignUp
                    ? document.getElementById('register-name')
                    : document.getElementById('login-email');
                if (focusTarget && window.matchMedia('(min-width: 768px)').matches) {
                    focusTarget.focus({ preventScroll: true });
                }
            }, 680);

            if (window.lucide) {
                lucide.createIcons();
            }
        }

        card.querySelectorAll('[data-auth-switch]').forEach(function (control) {
            control.addEventListener('click', function (event) {
                event.preventDefault();
                var mode = control.getAttribute('data-auth-switch');
                if (!mode || mode === card.getAttribute('data-auth-mode')) {
                    return;
                }
                setAuthMode(mode, true);
            });
        });

        window.addEventListener('popstate', function (event) {
            var mode = event.state && event.state.mpAuth
                ? event.state.mpAuth
                : (window.location.pathname.indexOf('register') !== -1 ? 'register' : 'login');
            setAuthMode(mode, false);
        });

        if (mobileHero) {
            mobileHero.classList.toggle('is-register', card.getAttribute('data-auth-mode') === 'register');
        }
    })();
</script>