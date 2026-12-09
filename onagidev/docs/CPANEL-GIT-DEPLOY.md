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
| Document root | **`/home6/onagidev/repositories/fod1/onagidev/public`** for both `onagidev.net` and `www.onagidev.net` (cPanel → **Domains** → wrench icon → **Document Root**). If this still points at `public_html`, every URL returns **404** even when Deploy succeeds. |
| Database | cPanel MySQL → credentials in server `.env` |
| `.env` | Copy from `.env.example`; set `APP_KEY` (or let deploy generate), `DB_*`, mail, `DOMAIN_ROUTING=true`, `APP_URL=https://onagidev.net` |
| No edits in clone | Change **only** `.env` and `storage/` inside the repo — editing tracked PHP/views causes a **dirty tree** and disables Deploy |

## Release (clean tree — cPanel Deploy)

1. **Update from Remote**
2. **Deploy HEAD commit** — runs `fod1/.cpanel.yml` (composer, migrate, storage:link, optimize)

`.cpanel.yml` must live at **`fod1/.cpanel.yml`** on GitHub (not inside `onagidev/`).

## Release (dirty tree or Deploy disabled)

Set `DEPLOY_RUN_SECRET` in server `.env`, then after pull:

```bash
curl -X POST "https://onagidev.net/_deploy/run" -H "X-Deploy-Token: YOUR_SECRET"
```

## Clean working tree (so Deploy enables)

cPanel requires **no modified tracked files** in the clone.

**Without Terminal:** back up `onagidev/.env`, delete & re-clone the repo, pull, restore `.env`, avoid File Manager edits to application code.

**With Terminal:** `cd` repo → `git status` → `git restore .` for mistaken edits.

## Verify deploy

- `storage/logs/cpanel-deploy.log` — new timestamp after Deploy  
- Site loads at `https://onagidev.net`  
- `/_deploy/run` or logs if migrate failed