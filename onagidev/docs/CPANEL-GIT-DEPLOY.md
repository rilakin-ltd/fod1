# HostPinacle deploy checklist

Run **locally** before every production push:

```bash
cd onagidev
php artisan deploy:readiness --fail
php artisan test
git push origin main
```

## One-time server setup

| Step | Action |
|------|--------|
| Document root | HostPinacle often **locks** the domain to **`public_html`**. Deploy copies `deploy/hostpinacle/public_html-index.php` → `public_html/index.php` (full Laravel bootstrap, not a one-line `require`). |
| Database | cPanel MySQL → credentials in server `.env` |
| `.env` | **Once:** copy `.env.example` → `.env` on the server only; run `php artisan key:generate` once; fill `DB_*`, mail, OAuth, `DEPLOY_RUN_SECRET`, etc. **Never commit `.env`.** |
| No edits in clone | Change **only** `.env` and `storage/` inside the repo - editing tracked PHP/views causes a **dirty tree** and disables Deploy |

## `.env` and secrets on pull / deploy

Git **does not update** `onagidev/.env` when you pull - the file is in `.gitignore` and lives only on the server (and in your private local copy).

| Action | Touches production `.env`? |
|--------|---------------------------|
| `git pull` in `~/repositories/fod1` | **No** (unless `.env` was mistakenly committed to GitHub - never do that) |
| **Deploy HEAD commit** / `.cpanel.yml` | **No** - deploy checks that `.env` exists and `APP_KEY` is set; it does **not** copy `.env.example` over `.env` or run `key:generate` |
| `composer install` on the server | **No** - does not create `.env` (only `composer create-project` / local `composer setup` do) |
| `git restore .` on tracked files | **No** - only resets tracked files (e.g. `.env.example`), not `.env` |

What **does** change on deploy: application code, `vendor/`, migrations, and **config/route caches** (`php artisan optimize`), which read the **existing** `.env` but do not edit it. After you change secrets in `.env`, run `php artisan config:clear` or redeploy so caches pick up new values.

**Backup (recommended):** `cp ~/repositories/fod1/onagidev/.env ~/onagidev.env.backup` before the first deploy. Restore that file if you ever re-clone the repo.

**Tracked templates:** `onagidev/.env.example` and `.env.local.example` **do** update from Git - they are empty templates, not your live secrets. Compare them manually when new keys are added; copy new variable *names* into server `.env` by hand.

## Release (clean tree - cPanel Deploy)

1. **Update from Remote**
2. **Deploy HEAD commit** - runs `fod1/.cpanel.yml` (composer, migrate, storage:link, optimize)

`.cpanel.yml` must live at **`fod1/.cpanel.yml`** on GitHub (not inside `onagidev/`).

## Release (dirty tree or Deploy disabled)

Set `DEPLOY_RUN_SECRET` in server `.env`, then after pull:

```bash
curl -X POST "https://lunamart.onagidev.net/_deploy/run" -H "X-Deploy-Token: YOUR_SECRET"
```

## Clean working tree (so Deploy enables)

cPanel requires **no modified tracked files** in the clone.

**Without Terminal:** back up `onagidev/.env`, delete & re-clone the repo, pull, restore `.env`, avoid File Manager edits to application code.

**With Terminal:** `cd` repo → `git status` → `git restore .` for mistaken edits.

## Verify deploy

- `storage/logs/cpanel-deploy.log` - new timestamp after Deploy  
- Landing at `https://onagidev.net`, marketplace at `https://lunamart.onagidev.net`  
- Landing hero images: `https://onagidev.net/landingpage/imgs/brian-kungu-rmvuk5sWP7c-unsplash.jpg` should return **200** (deploy copies `public/landingpage/imgs` into `public_html`; Laravel routes serve them if files are missing from the docroot)  
- LunaMart branding: `https://lunamart.onagidev.net/images/lunamart-logo.png` and `/images/lunamart-favicon-32.png` should return **200** (deploy copies `public/images/`; routes are cacheable via `StaticAssetController`)  
- `/_deploy/run` or logs if migrate failed  

**Logo/favicon 404 on lunamart:** run **Deploy HEAD commit** so `public/images` is copied and routes are rebuilt (`route:clear` then `optimize`). If deploy fails on `Missing LunaMart logo`, run `git pull` in the repo so `public/images/lunamart-logo.png` exists on the server.

## After changing domain `.env` (landing vs lunamart)

Laravel **route cache** stores the old `MARKETPLACE_DOMAIN` / `LANDING_DOMAIN` until you rebuild. Symptom: marketplace chrome but **404 on home** on the new host.

On the server (or run **Deploy HEAD commit** after pull):

```bash
cd ~/repositories/fod1/onagidev
php artisan config:clear
php artisan route:clear
php artisan optimize
```

Confirm server `.env`:

```env
LANDING_DOMAIN=onagidev.net
MARKETPLACE_DOMAIN=lunamart.onagidev.net
LANDING_URL=https://onagidev.net
MARKETPLACE_URL=https://lunamart.onagidev.net
APP_URL=https://lunamart.onagidev.net
DOMAIN_ROUTING=true
```