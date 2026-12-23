# Panell /admin — accés i contrasenya

> Panell intern de Llumàtics: estadístiques, vals-regal, alumnes, subscriptors i impacte.
> URL: `https://llumatics.com/admin/` (tancat a `robots.txt` i `noindex`).

## Com funciona l'accés (des del 2026-12-22)

- **El login es comprova al servidor** (`admin/login.php` + `admin/_auth.php`).
- La contrasenya **no és enlloc en text pla**: només el hash bcrypt `ADMIN_PASS_HASH`
  dins `/home/llumatics/.llumatics-secrets.php` (fora del repo i fora del webroot, 600).
- La sessió és de servidor: cookie `llumadm` amb `HttpOnly`, `Secure`, `SameSite=Lax`
  i `path=/admin/`. Caduca als **2 h** sense activitat i a les **12 h** des del login.
- **5 errors de contrasenya per IP → 15 min de bloqueig**.
- Un canvi de contrasenya (per correu o per SSH) apuja l'`epoch` i **tanca totes les sessions**.

## Entrar-hi

1. `https://llumatics.com/admin/` → redirigeix a `login.php`.
2. Contrasenya → `llumadm` (sessió). El panell surt amb l'«↻ actualitzar» per demanar
   dades noves a GoatCounter (`fetch-analytics.php`, ja no cal cap token a la URL).

## He oblidat la contrasenya (des de qualsevol lloc)

1. A la pàgina de login, **«He oblidat la contrasenya»** (`reset.php`).
2. Escriu l'adreça del panell (la de `ADMIN_EMAIL`, per defecte **hola@llumatics.com**).
3. Arriba un correu amb un enllaç **d'un sol ús que val 20 minuts**.
4. L'enllaç obre el formulari de contrasenya nova (mínim 12 caràcters, dues vegades).
5. En desar: hash nou al fitxer de secrets, token cremat, totes les sessions tancades
   i **correu d'avís** a la mateixa adreça (amb data i IP) per si no ho has demanat tu.

Detalls: el token viatja en clar només dins del correu; al servidor es desa el seu
SHA-256 a `/home/llumatics/.llumatics-admin-state.json` (600). La resposta del
formulari és sempre la mateixa, hi coincideixi o no l'adreça. Límit: 5 peticions
per hora i IP.

## Canviar-la des de SSH (pla B si no arriba el correu)

```bash
ssh llumatics@vl28359.dinaserver.com
bash ~/admin-set-password.sh      # demana la contrasenya dues vegades, sense eco
```

Desa només el hash a `~/.llumatics-secrets.php` (amb còpia `.bak-<data>`). La contrasenya
no queda ni a l'historial de shell ni a cap fitxer. (El script és `scripts/admin-set-password.sh`
del repo.)

## On és cada cosa

| Fitxer (al VPS) | Què és |
|---|---|
| `~/.llumatics-secrets.php` (600) | `GC_TOKEN`, `ADMIN_PASS_HASH`, `ADMIN_EMAIL`. **Fora del webroot.** |
| `~/.llumatics-admin-state.json` (600) | intents fallits, tokens de reset, `epoch`. **Fora del webroot.** |
| `~/admin-set-password.sh` | script per posar contrasenya nova sense eco. |
| `~/admin-backups/<data>/` | còpies dels fitxers de `admin/` i dels `.bak` antics (fora de `www/`). |

## Token de GoatCounter (`GC_TOKEN`)

Les estadístiques es demanen a l'API de GoatCounter amb `GC_TOKEN`, que viu a
`~/.llumatics-secrets.php`. Per canviar-lo (rotació, per exemple si s'ha filtrat):

```bash
ssh llumatics@vl28359.dinaserver.com
bash ~/admin-set-token.sh        # demana el token sense eco (no queda a l'historial)
```

- Comprova que no tingui espais i que tingui 20+ caràcters, fa còpia `.bak-<data>` i
  substitueix només la línia `GC_TOKEN` (la resta del fitxer queda igual).
- Després de canviar-lo: entrar al panell i prémer **«↻ actualitzar»** per veure que
  `fetch-analytics.php` torna dades (si el token no és bo, surt error).
- El token vell s'esborra a GoatCounter (Settings → API tokens).
- El script és `scripts/admin-set-token.sh` del repo.

## Què queda tancat (i com)

L'`.htaccess` de `www/admin/` (versionat a `static/admin/.htaccess`) fa:

- `DirectoryIndex index.php` → `/admin/` passa per `index.php` (sessió).
- `403` per a `*.json`, `*.html`, `*.db`, `*.sqlite`, `*.bak*`, `*.md`, `*.txt`, `*.log`, `*.sh`, `*.ini` i `_auth.php`.
- `index.html` (el dashboard) només el llegeix `index.php` per dins; `analytics-cache.json`
  només el serveix `cache.php` (amb sessió), i `fetch-analytics.php` també demana sessió.

> ⚠️ **Mai posar cap contrasenya en un fitxer del repo** (ni a `static/admin/index.html`,
> ni en un `.md`, ni en un script): el repo és públic i l'historial de git no s'esborra.
> Una contrasenya que ha estat en un HTML públic es considera cremada: es canvia.

> ⚠️ Les **còpies `.bak`** de fitxers de `admin/` **no** s'han de deixar dins de `www/admin/`:
> es poden descarregar per HTTP. Es guarden a `~/admin-backups/`.

## Pujar canvis de `admin/`

```bash
scp -i ~/.ssh/llumatics_deploy static/admin/<fitxers> llumatics@vl28359.dinaserver.com:www/admin/
ssh -i ~/.ssh/llumatics_deploy llumatics@vl28359.dinaserver.com 'chmod 644 ~/www/admin/<fitxers>'
```

- `admin/` i `form-handler.php` estan **exclosos del rsync** del workflow: no arriben sols.
- Els fitxers nous han de quedar **644** (el servidor web no és l'usuari `llumatics`).
- Abans de substituir res: `cp` a `~/admin-backups/<data>/`.
- `.htaccess` amb error de sintaxi deixa tot `/admin/` en 403/500: es prova primer en un
  directori de prova (`www/admin-prova/`) i s'esborra després.

## Historial

- **2026-12-22 (nit)** — muntat: login amb sessió de servidor, reset per correu, `cache.php`,
  `.htaccess` amb el 403, còpies `.bak` fora del webroot, contrasenya en text pla fora
  de l'HTML. `ADMIN_PASSWORD` i `ADMIN_TOKEN` (antics, també en text pla) esborrats del
  fitxer de secrets.
