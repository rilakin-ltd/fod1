# onagidev.net returns 404 (including `/index.php`)

A **404 on `/index.php`** means Apache is **not** serving a file from the folder you edited. Laravel is not involved yet.

## Step 1 - Open the *real* document root

1. cPanel → **Domains** → row for **onagidev.net**.
2. Click **document root** / folder icon (**Open in File Manager**).
3. Note the **full path** in File Manager’s address bar (not guesswork).

Common paths on shared hosting:

| Path | When |
|------|------|
| `/home6/onagidev/public_html` | Primary domain |
| `/home6/onagidev/domains/onagidev.net/public_html` | Per-domain folder |
| `/home6/onagidev/onagidev.net` | Some hosts |

## Step 2 - Static probe (no PHP)

In **that** folder only, create **`probe.txt`** containing: `ok`

Open: **https://onagidev.net/probe.txt**

| Result | Meaning |
|--------|---------|
| **404** | This folder is **not** what the domain serves - repeat Step 1 or ask HostPinacle which directory serves `onagidev.net`. |
| **ok** | Docroot found - continue Step 3. |

## Step 3 - Bridge `index.php`

In the **same** folder as `probe.txt`, create **`index.php`**:

```php
<?php
require '/home6/onagidev/repositories/fod1/onagidev/public/index.php';
```

(Adjust if your clone path differs.)

Test: **https://onagidev.net/index.php**

- **500 / blank** → Laravel/bootstrap issue - check `vendor/`, `.env`, `storage/logs/laravel.log` in the **clone**.
- **Works** → add **`.htaccess`** copied from `repositories/fod1/onagidev/public/.htaccess`.

## Step 4 - Deploy (keeps `public_html` in sync)

After pushing `fod1/.cpanel.yml`, **Deploy HEAD commit** writes bridge `index.php`, `.htaccess`, and `storage` symlink into **`/home6/onagidev/public_html`**.

If your docroot from Step 1 is **not** `public_html`, tell HostPinacle or change `WEBROOT` in `.cpanel.yml` to the path from Step 1.

## URLs (production `DOMAIN_ROUTING=true`)

- Landing: **https://onagidev.net/**
- Marketplace: **https://lunamart.onagidev.net/** (not `…/marketplace` on that host - that path redirects to `/` after deploy)

Both hostnames must share the same document root (`public_html` with deploy bridge). cPanel → **Create Domain** → subdomain **lunamart.onagidev.net** → **Share document root with onagidev.net**.

If you see Laravel’s “Page not found” with the marketplace header, the app is running; fix `.env` `LANDING_DOMAIN` / `MARKETPLACE_DOMAIN` or OAuth (e.g. Google callback: `https://lunamart.onagidev.net/auth/google/callback`).