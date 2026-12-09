# cPanel Git deploy without a clean working tree

cPanel only enables **Deploy HEAD commit** when the clone has a **clean working tree**. That rule cannot be turned off in Laravel.

You can still run migrations after **Update from Remote** without Deploy.

## Option A — HTTP deploy hook (recommended)

1. On the server `.env`, set a long random secret:

   ```env
   DEPLOY_RUN_SECRET=your-long-random-string-here
   ```

2. Push code, then **Update from Remote** on cPanel.

3. Run migrations with a **POST** request (browser extension, Postman, or curl on your PC):

   **Production** (`DOMAIN_ROUTING=true`):

   ```bash
   curl -X POST "https://onagidev.net/_deploy/run" -H "X-Deploy-Token: your-long-random-string-here"
   ```

   **Local XAMPP**:

   ```bash
   curl -X POST "http://localhost/fod1/onagidev/public/marketplace/_deploy/run" -H "X-Deploy-Token: your-long-random-string-here"
   ```

   Success returns JSON with `ok: true` and migrate output. Wrong or missing token returns **404**.

4. Throttled (5/min). Leave `DEPLOY_RUN_SECRET` empty locally unless you need to test.

This does **not** require a clean Git tree or Terminal.

## Option B — cPanel Cron (no button, no browser)

**Advanced → Cron Jobs** → every 15 minutes (or after you pull):

```bash
/usr/local/bin/php /home6/onagidev/repositories/fod1/onagidev/artisan migrate --force --no-interaction
```

Adjust the path. Cron does not need a clean working tree.

## Option C — Fix dirty tree at the source

A dirty tree usually means **tracked files were edited inside the clone** (not `.env`, which is gitignored). Avoid editing app code on the server in File Manager; only change **`.env`** and **`storage/`**.

## cPanel Deploy (when it works)

If Deploy is active: **Update from Remote** → **Deploy HEAD commit** (`.cpanel.yml` in **`fod1/`** repo root).