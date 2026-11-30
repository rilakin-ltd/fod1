@if (config('security.turnstile.site_key'))
    <div
        class="mp-turnstile-wrap"
        data-turnstile
    >
        <div
            class="cf-turnstile"
            data-sitekey="{{ config('security.turnstile.site_key') }}"
            data-theme="auto"
        ></div>
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    </div>
@endif