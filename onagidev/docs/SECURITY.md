# FODM Marketplace — Security operations

## Secrets and `.env.example`

- **`.env`** and **`.env.local`** are gitignored.
- **`/.env.example`** — production/cPanel template only (empty secrets).
- **`/.env.local.example`** — localhost team template (XAMPP URLs, mail box names, local Google/Reverb). Put **mailbox passwords** in your private **`.env`** after copy; do not commit `.env`.
- If a secret was committed to Git, **rotate it** in the provider and update `.env` / server only.
- **HostPinacle pull/deploy** does not overwrite server `.env` or auto-rotate `APP_KEY` (see `docs/CPANEL-GIT-DEPLOY.md`). Only `.env.example` templates update from Git.
- `DEPLOY_RUN_SECRET` — long random; protects `POST /_deploy/run` on production. Disable by leaving unset.

## Annual external penetration test

Schedule a **third-party penetration test at least once every 12 months** (or after major releases).

| Config key | Purpose |
|------------|---------|
| `SECURITY_PEN_TEST_MONTHS` | Cadence (default `12`) |
| `SECURITY_PEN_TEST_VENDOR` | Vendor name |
| `SECURITY_PEN_TEST_LAST_AT` | Last completed date (`YYYY-MM-DD`) |
| `SECURITY_PEN_TEST_NEXT_DUE` | Next due date (`YYYY-MM-DD`) |

**Checklist:** auth/OAuth/OTP, seller & admin IDOR, file uploads, inbox attachments (private disk), rate limits, CSP, CSRF, SQLi, XSS, business-logic (listings, payments), infrastructure (TLS, headers, `public/` docroot).

Remind before due date:

```bash
php artisan marketplace:security-pen-test-reminder
```

## Edge / WAF (Cloudflare or similar)

Recommended **in addition to** Laravel throttles:

1. **Rate limiting rule** — e.g. 300 req/min per IP on `/*/marketplace/*` and login/register.
2. **Bot Fight Mode** or managed rules on auth endpoints.
3. **WAF** — block known attack vectors; challenge suspicious ASNs on `POST /register`, `POST /login`, `POST /verify-email`.
4. Set `TRUSTED_PROXIES=*` (or Cloudflare IP ranges) so `Request::ip()` uses `CF-Connecting-IP`.
5. `EDGE_GLOBAL_RPM` — application safety net (default `240` per IP per minute).

## Turnstile (registration abuse)

| Variable | Purpose |
|----------|---------|
| `TURNSTILE_ENABLED` | Turn on server verification |
| `TURNSTILE_SITE_KEY` / `TURNSTILE_SECRET_KEY` | Cloudflare Turnstile keys |
| `TURNSTILE_REGISTER_AFTER_FAILURES` | Show CAPTCHA after N failed sign-up attempts from same IP (default `2`) |
| `TURNSTILE_REGISTER_ALWAYS` | Always require CAPTCHA on register |

## CSP

| Variable | Purpose |
|----------|---------|
| `SECURITY_CSP_ENABLED` | Nonce-based Content-Security-Policy (default `true`) |
| `SECURITY_CSP_REPORT_ONLY` | Report-only mode for tuning (`false` = enforce) |

## Private inbox attachments

New uploads use the **`local`** disk (`storage/app/private`). Downloads go through:

`GET /marketplace/inbox/attachments/{id}` (authenticated participant only).

Legacy files on the `public` disk remain reachable by old URLs until migrated.