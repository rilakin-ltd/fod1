# cPanel Git — why Deploy is greyed out

**Deploy HEAD commit** stays inactive until **all** of this is true:

1. **`.cpanel.yml` is at the Git repo root** (`fod1/.cpanel.yml`), committed on GitHub, and present on the server after **Update from Remote**.
2. **Checked-out branch** is `main` (Manage → Basic Information → Update).
3. **Clean working tree** — no edited *tracked* files in the clone (common if you edited code in File Manager). Fix: HostPinacle **Terminal** → `cd` repo → `git status` → `git restore .` or re-clone.

**Update from Remote** only pulls; **Deploy HEAD commit** runs `migrate` and the other tasks in `.cpanel.yml`.

## Without Terminal

If the tree is dirty and you have no shell:

1. Backup **`onagidev/.env`** (download from File Manager).
2. Delete the repository in Git Version Control and clone again (public HTTPS URL).
3. **Update from Remote**.
4. Upload **`.env`** back into `…/fod1/onagidev/`.
5. **Deploy HEAD commit** should be active if `.cpanel.yml` is at `fod1/` on GitHub.

## Push from laptop (auto-deploy alternative)

If cPanel gives you a **clone/push URL** for the managed repo, `git push` to that remote can run `.cpanel.yml` via hook without the Deploy button (Ask HostPinacle for the URL).