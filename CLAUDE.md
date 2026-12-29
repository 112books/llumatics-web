# CLAUDE.md — Llumàtics Web

> Guia operativa per a Claude Code en aquest projecte.

## Projecte

Web oficial de **Llumàtics**, escola de fotografia a Barcelona especialitzada en fotografia fotoquímica i processos alternatius. Construïda amb Hugo (static site generator), tema custom i continguts en Markdown.

- **Repositori:** `github.com/112books/llumatics-web`
- **Producció:** `https://llumatics.com` → VPS Dinahosting (`vl28359.dinaserver.com`) → rsync manual
- **Staging:** `https://112books.github.io/llumatics-web` → branca `develop` → GitHub Pages
- **Local:** `hugo server -D` → `http://localhost:1313`

---

## Stack tècnic

| Capa | Tecnologia |
|------|-----------|
| SSG | Hugo v0.168+ extended (local i CI han d'anar a la mateixa versió) |
| Tema | Custom (`themes/llumatics/`) |
| CSS | Vanilla CSS amb custom properties (cap framework) |
| JS | Vanilla JS mínim |
| Idiomes | CA (per defecte), ES, EN |
| Formularis | PHP propi pel MTA local de Dinahosting (vegeu `docs/manuals/correu-local.md`) |
| Newsletter | Retirat del web (2026-11-17); el correu propi queda per a «Avisa'm», contacte i material d'alumnes |
| PHP | **8.5** a producció (Dinahosting: 8.5.13 des del 22/11/2026; abans 8.1.34). El CLI de la shell continua sent 7.0.33 — només afecta les ordres per SSH, no el web. |
| PDF alumnes | Generació al navegador (`window.print()`) |
| DNS/Domini | Dinahosting |

---

## Entorns

> **Versió de Hugo:** la local i la del CI (`deploy-production.yml`, `deploy-staging.yml`, ara a `hugo-version: '0.168.0'`) han d'anar sempre a la mateixa. Si puja la local, puja també els dos workflows: si no, una plantilla nova pot funcionar en local i petar només al desplegament. Va passar el 2026-11-17 amb `.IsBranch`, que no existeix a 0.159.
>
> **Com està muntat (2026-12-21):** el binari actiu és `~/bin/hugo` → `~/bin/hugo-0.168.0` (**v0.168.0+extended** darwin/universal, el mateix que el CI; ve del `.pkg` oficial extret amb `pkgutil --expand-full`, sense `sudo`). `~/bin` va abans que `/opt/homebrew/bin` al `PATH`, així que **el Hugo de Homebrew (0.166.0) queda amagat** — `brew upgrade hugo` porta a 0.172.4 i trencaria la coincidència amb el CI. **Comprovació ràpida:** `which hugo` i `hugo version` han de dir `0.168.0+extended`.

### Local
```bash
hugo server -D              # Amb drafts
hugo server -D --port 1314  # Port alternatiu
```

### Staging (branca develop)
```bash
git checkout develop
git push origin develop     # Activa GitHub Action
```

### Producció (branca main)
```bash
git checkout main
git merge develop
git push origin main        # Activa GitHub Action
```

---

## Estructura de directoris

```
llumatics-hugo/
├── .github/workflows/       # CI/CD GitHub Actions
├── themes/llumatics/        # Tema custom (NO tocar sense necessitat)
│   ├── assets/css/main.css  # Tots els estils
│   ├── assets/js/main.js    # JS mínim
│   ├── layouts/             # Templates Hugo
│   │   ├── _default/        # baseof, list, single, private, gift
│   │   ├── tallers/         # single.html específic per cursos
│   │   └── partials/        # header, footer, course-card, etc.
│   └── i18n/                # ca.yaml, es.yaml, en.yaml
├── content/
│   ├── ca/                  # Contingut Català (per defecte)
│   ├── es/                  # Contingut Castellà
│   └── en/                  # Contingut Anglès
├── static/images/           # Imatges estàtiques
├── data/                    # YAML de dades (gift_amounts, etc.)
├── archetypes/              # Plantilles per `hugo new`
└── hugo.toml                # Configuració principal
```

---

## Tipus de contingut i frontmatter

### Taller (fitxa pública)
**Ruta:** `content/ca/tallers/[slug]/index.md`
**Crear:** `hugo new content ca/tallers/nom-taller/index.md`

```yaml
---
title: ""                  # Títol suggerent i atractiu
lead: ""                   # Resum curt: per a cards, hero i xarxes socials
description: ""            # SEO meta description (màx. 155 caràcters)
image: ""                  # /images/tallers/slug.jpg (1200×800px, jpg/webp)

# Classificació
tipus: "taller"            # taller | curs
canal: "llumatics"         # llumatics | externs | institucions
categoria: ""              # iniciacio | intermedi | avançat | tematic
estat: "idea"              # actiu | en-preparacio | idea

# Fitxa tècnica (requadre destacat)
preu_1: 0                  # Preu per 1 alumne (€, impostos inclosos)
preu_2: 0                  # Preu per persona si venen 2
preu_3: 0                  # Preu per persona si venen 3
preu_4: 0                  # Preu per persona si venen 4
durada_hores: 0            # Número enter o decimal (ex: 1.5)
lloc: "Llumàtics — Nau Bostik, La Sagrera, Barcelona"
max_places: 4              # Per defecte 4; pot variar en tallers externs o institucions
nivell: ""                 # Iniciació | Intermedi | Avançat
sota_demanda: true         # true per a llumatics i institucions; false per a externs

# Prerequisits
prerequisits: ""           # "Cap" si no en té; o descripció dels coneixements mínims

# Tallers relacionats (slugs, per a la secció "Continua aprenent")
continua_aprenent: []

tags: []
draft: true
---
```

#### Fórmula de preus
Base de càlcul: **50€/hora + 20€ de cost fix per persona** (refrigeri, espai, despeses mínimes).

```
cost_base = (durada_hores × 50) + 20

preu_1 = cost_base                          (mínim garantit)
preu_2 = round((cost_base × 1.14) / 2)
preu_3 = round((cost_base × 1.28) / 3)
preu_4 = round((cost_base × 1.43) / 4)
```

Exemple per a un taller de 4 hores:
- cost_base = (4 × 50) + 20 = 220€
- 1 alumne: 220€
- 2 alumnes: 125€/persona
- 3 alumnes: 94€/persona
- 4 alumnes: 79€/persona

> Alguns tallers (gran format, fotografia de carrer amb tutoria) tenen tarifa superior.
> En aquests casos s'indica explícitament al frontmatter i al contingut.
> Els preus inclouen els impostos. Si el client necessita factura, s'emet amb totes les dades fiscals.
> Si el client necessita factura, s'indica a les FAQ generals del web.

#### Canals
- **llumatics** — Tallers impartits a Llumàtics (Nau Bostik). Sota demanda, màx. 4 alumnes.
- **externs** — Tallers impartits fora de Llumàtics (actualment: Cameras and Films). Coordinació externa, sense dates sota demanda.
- **institucions** — Tallers per a instituts, centres cívics i centres d'art. Sous demanda, places variables.

#### Estats dels continguts
- **actiu** — Taller llest, visible al web, es pot sol·licitar.
- **en-preparacio** — Contingut en desenvolupament, no visible al web (`draft: true`).
- **idea** — Concepte apuntat, sense desenvolupar. No visible al web (`draft: true`).

---

### Material privat d'alumnes

Dos fitxers per taller, tots dos a `content/ca/privat/`:

**Porta (formulari d'accés)** — `content/ca/privat/[slug].md`

```yaml
---
title: "Material per a alumnes — [Nom del taller]"
layout: "private"
url: "/tallers/[slug]/privat/"
course_ref: "[slug-del-taller]"
noindex: true
sitemap:
  disable: true
robots: "noindex, nofollow"
draft: false
---
```

**Documentació** — `content/ca/privat/[slug]-doc.md`

```yaml
---
title: "[Nom del taller]"
layout: "private-doc"
url: "/tallers/[slug]/privat/doc/"
course_ref: "[slug-del-taller]"
image: "/images/tallers/[slug].jpg"
noindex: true
sitemap:
  disable: true
robots: "noindex, nofollow"
draft: false
---
```

> La fitxa del taller ha de portar `sense_doc: true` mentre la documentació sigui `draft: true`, perquè el botó de material no enllaci a un 404. En publicar-se, posar `sense_doc: false`.
>
> **⚠️ El material s'envia sempre DESPRÉS del curs, mai abans.** El correu de
> confirmació de la plaça (quan es cobra) **no** duu l'enllaç de `/tallers/[slug]/privat/`:
> la documentació és per acompanyar la sessió, no per fer-la abans. Es passa quan la
> sessió s'ha fet, juntament amb el correu de lliurament.

#### Flux del material d'alumnes (local)
1. L'alumne accedeix a `/tallers/[slug]/privat/`
2. Omple el formulari (nom + email + idioma + opt-in newsletter + RGPD)
3. `POST /subscribe.php` → desa a la taula `subscribers` (SQLite) i envia el correu de confirmació pel MTA local
4. Confirma des del correu → `GET /subscribe.php?confirm=TOKEN` → redirecció a `/tallers/[slug]/privat/doc/?nom=...`
5. La documentació es mostra al navegador amb el nom injectat i s'imprimeix/desa com a PDF (`window.print()`)

#### Peu del PDF (plantilla)
```
──────────────────────────────────────────────
Document generat per Llumàtics per a ús exclusiu de [NOM ALUMNE].
No es permet la distribució ni reproducció d'aquest material.
© Llumàtics — llumatics.com
──────────────────────────────────────────────
```

#### PDF imprimible amb la imatge corporativa

A més de la impressió des del navegador, es pot generar un PDF A4 maquetat amb la
imatge corporativa (logotip, Playfair/Inter i colors de marca) a partir del mateix Markdown:

```bash
python3 scripts/generate-doc-pdf.py                                   # CA, fonaments-iniciacio-puntual
python3 scripts/generate-doc-pdf.py revelat-bn --lang es
python3 scripts/generate-doc-pdf.py fonaments-iniciacio-puntual --lang all
python3 scripts/generate-doc-pdf.py --name "Nom Alumne"               # còpia nominal
```

- **Sortida:** `pdf/<slug>/<slug>-<lang>.pdf` — carpeta **local** i a `.gitignore`; no es desplega al web perquè la documentació és nominal i va darrere del formulari.
- **Contingut:** coberta (logotip, títol, lead, durada i nivell, lloc i data; **sense preu**), sumari amb números de pàgina, cos amb seccions i figures numerades, capçalera i peu correguts («Pàgina X de Y») i pàgina final amb contacte i avís legal.
- **Requisits:** `pandoc` + `weasyprint`. El script tria sol un intèrpret de Python que pugui importar WeasyPrint (es pot forçar amb `PDF_PYTHON`).
- El `nivell` del frontmatter es tradueix al PDF (mapa `NIVELL`) encara que a ES/EN estigui en català.
- `--keep-html` desa l'HTML intermedi per depurar la maquetació.

---

### Entrada d'agenda
**Ruta:** `content/ca/agenda/[slug].md`
**Crear:** `hugo new content ca/agenda/revelat-bn-maig-2026.md`

```yaml
---
title: ""
course_ref: ""            # slug del taller relacionat (dona imatge i descripció al schema)
date_start: "2026-05-10"
date: "2026-05-10"        # la data de l'esdeveniment (el schema Event la llegeix)
date_end: ""              # opcional: sessions de més d'un dia
time_start: "10:00"
time_end: "14:00"         # si falta, es calcula amb duration; sense hores, dia sencer
duration: "3 hores"       # text lliure; el schema en treu les hores si falta time_end
location: "Llumàtics — Nau Bostik, La Sagrera, Barcelona"
description: ""           # 1-2 frases; si falta, el schema agafa el lead del taller
price: 50                 # € per persona (impostos inclosos)
valid_from: "2026-05-01"  # data d'obertura de reserves → offers.validFrom del schema
max_places: 4
status: "active"          # active | full | soon | cancelled | past
draft: false
---
```

> **Schema Event (Search Console, des. 2026).** Cada entrada d'agenda emet un `Event`
> a `head.html` amb `image` (la portada del taller de `course_ref`), `performer`
> (la Person del `@graph`; `.Params.performer` el sobreescriu si un taller el porta
> un altre docent), `endDate` i `offers.validFrom`. Els llocs externs porten adreça
> pròpia (Cameras & Films, carrer d'en Rosic 3) i, si el lloc és genèric, la ciutat.
> Les dates amb hora surten amb fus horari (`Europe/Madrid`).

> **Sessions privades (val-regal, places pactades).** Es publiquen amb **`status: "full"`** i
> **`max_places: 1`**: surten a `/agenda/` amb la insígnia *Complet*, no ofereixen cap botó
> d'inscripció i **no apareixen al bloc «Properes dates» de la fitxa** (que només llista les
> `active`). Com que el `.ics` automàtic del tema només es genera des de `tallers/single.html`
> i només per a les dates `active`, per a aquestes sessions el calendari es posa **a mà** a
> `static/calendar/<slug>-<data>-{ca,es,en}.ics` (mateix format que el partial
> `agenda-calendar-links.html`). Exemple: `introduccio-al-positivat-2027-02-06` (2026-12-22).

---

### Post de blog
**Ruta:** `content/ca/blog/[slug].md`

Els posts van directament a `content/ca/blog/` — **no en carpeta pròpia** (diferent dels tallers).

```yaml
---
title: ""
lead: ""                   # 1-2 frases per a la card i xarxes socials
description: ""            # SEO meta description (màx. 155 caràcters)
image: "/images/blog/slug.jpg"
images:                    # opcional: galeria secundària amb lightbox
  - "/images/blog/slug-1.jpg"
  - "/images/blog/slug-2.jpg"
date: 2026-01-01
tags: []
course_ref: ""             # opcional: slug del taller relacionat (apareix com a CTA al peu)
draft: true
---
```

**Tipus de posts recomanats:**
- Crònica d'un procés experimental (origen dels tallers)
- Article tècnic sobre una tècnica concreta
- Notícia d'un nou taller o col·laboració

**Imatges de blog:**
- Principal: `static/images/blog/[slug].jpg` — ratio 3:2, 1200×800px, màx. 500KB
- Galeria: `static/images/blog/[slug]-1.jpg`, `[slug]-2.jpg`, etc.
- El template mostra la galeria amb lightbox (clic per veure en gran, Escape per tancar)

---

## Estructura de la pàgina de taller (layout single)

Ordre dels blocs al template `layouts/tallers/single.html`:

1. **Hero** — imatge principal + títol + lead
2. **Requadre destacat** (sticky o destacat visualment) amb:
   - Preu (taula 1/2/3/4 alumnes)
   - Durada
   - Lloc (amb enllaç a pàgina Contacte on hi ha el mapa)
   - Alumnes màx.
   - Nivell
   - Sota demanda (text: *"No hi ha dates fixes. Escriu-nos i busquem una data que t'encaixi."*)
   - Botó primari: **Sol·licita una data** → formulari Tally
   - Botó secundari: **Fer una consulta** → formulari Tally o mailto
3. **Cos del taller** (Markdown):
   - Descripció / motivació (per què fer aquest taller)
   - Continguts clau (llista)
   - Inclòs en el preu (llista)
   - Cal portar (llista)
   - No inclòs (llista — per evitar malentesos)
   - Fitxa: Objectiu / Metodologia / Resultat / Prerequisits / A qui va dirigit
4. **Continua aprenent** — cards dels tallers relacionats (via `continua_aprenent`)
5. **Botó de material per a alumnes** → `/tallers/[slug]/privat/`

---

## Multilingüisme

- La llengua per defecte és **CA** (`content/ca/`)
- Els fitxers ES i EN van a `content/es/` i `content/en/`
- Les traduccions de textos d'interfície estan a `themes/llumatics/i18n/`
- Cada idioma té el seu propi menú definit a `hugo.toml`
- Les URLs de l'idioma per defecte NO tenen prefix (`/tallers/`)
- Les URLs d'ES i EN SÍ que en tindran (`/es/tallers/`, `/en/tallers/`)
- Els tallers es tradueixen en última fase; primer es consolida el CA

---

## Variables de configuració (hugo.toml → params)

```toml
[params]
  contactEmail = "info@llumatics.com"
  instagram = "https://www.instagram.com/llumatics"
  tallyFormContact = ""       # ID del formulari Tally per inscripcions/PDF
  tallyFormGiftVoucher = ""   # ID del formulari Tally per vals-regal
  tallyFormSolicitud = ""     # ID del formulari Tally per sol·licitar data de taller
```

---

## Imatges

### Convencions de ruta i format

| Tipus | Ruta | Mida | Format |
|-------|------|------|--------|
| Logo | `static/images/logo.png` | — | PNG (fins SVG definitiu) |
| Taller (principal) | `static/images/tallers/[slug].jpg` | 1200×800px | jpg/webp |
| Taller (galeria) | `static/images/tallers/[slug]-1.jpg` | 1200×800px | jpg/webp |
| Blog (principal) | `static/images/blog/[slug].jpg` | 1200×800px | jpg/webp |
| Blog (galeria) | `static/images/blog/[slug]-1.jpg` | 1200×800px | jpg/webp |
| Espais | `static/images/espais/[nom].jpg` | lliure | jpg/webp |

- Sempre amb atribut `alt` descriptiu. Mai PNG per a fotografies.
- Màx. 500KB per imatge. Comprimir amb ImageMagick o Squoosh abans de pujar.
- Si no hi ha imatge, el component mostra un placeholder automàticament.

### Galeria amb lightbox

Tant el template de tallers (`layouts/tallers/single.html`) com el de blog (`layouts/blog/single.html`) implementen galeria amb lightbox vanilla JS:

- Camp `image` → imatge principal (gran, sense clic)
- Camp `images` (array) → galeria de miniatures a sota, amb lightbox al clic
- Clic a qualsevol imatge de la galeria → s'obre en gran
- Clic fora o `Escape` → tanca el lightbox

```yaml
# Exemple frontmatter amb galeria
image: "/images/tallers/revelat-bn.jpg"
images:
  - "/images/tallers/revelat-bn-1.jpg"
  - "/images/tallers/revelat-bn-2.jpg"
  - "/images/tallers/revelat-bn-3.jpg"
```

El CSS de la galeria ja existeix a `main.css` (`.course-single__gallery`, `.gallery__item`). No cal afegir res.

### Miniatures de galeria (rendiment)

Les galeries (`images:` al frontmatter) es mostren en un collage d'uns 100px, així que **no** s'hi ha de servir la imatge gran. Les plantilles (`tallers/single.html` i `blog/single.html`) busquen una miniatura a `<dir>/thumbs/<nom>.jpg` (+ `.webp`): si existeix la serveixen amb `<picture>`; si no, cauen a l'original.

Genera/actualitza totes les miniatures de cop (descobreix sol els blocs `images:` de tallers i blog, CA/ES/EN):

```bash
python3 scripts/generate-thumbs.py
```

- Mida: costat més llarg 360px · qualitat 80 · JPEG + WebP.
- Sortida: `static/images/<dir>/thumbs/` (es versionen al repo).
- El lightbox segueix carregant la imatge gran original (`data-src`).
- També accepta directoris o fitxers concrets: `python3 scripts/generate-thumbs.py static/images/blog`.
- **Conveni:** executar-lo sempre després d'afegir o canviar imatges d'una galeria.

---

## Vals-regal

- Pàgina: `content/ca/regala/_index.md` (layout: gift)
- Imports: els presets **no** surten de cap llista fixa. El quiz mostra «Des de X €» amb el `preu_1` de cada taller actiu i el botó «Regala aquest taller» preomple el formulari amb aquest valor; el mínim és 20 € (`min` del camp + text «Mínim 20 €»). `data/gift_amounts.yaml` és antic i **cap plantilla ni JS el llegeix** — si es volen imports predefinits, cal connectar-lo al quiz.
- Ressenyes: `data/ressenyes.yaml` (nom, valoracions 1–5, text, data, font i URL). El bloc de `/regala/` (partial `ressenyes.html`) i el JSON-LD `aggregateRating`/`review` es calculen **només** d'aquest fitxer; si és buit no es mostra res ni s'emet cap valoració. **Mai inventar ressenyes.**
- Flux actual: email a `info@llumatics.com`
- Flux futur: generació automàtica de codis únics (quan hi hagi VPS)
- **Registre operatiu:** panell `/admin/vals.php` (SQLite `admin/vals.db` al VPS: `actiu` / `bescanviat` / `cancel·lat`, amb `data_compra`, `data_caducitat` i `notes`). La vista de conjunt (sessions, vals i seguiment dels correus) és `docs/control-cursos.md`. El procediment per bescanviar-ne un és a `docs/manuals/operacions-pagaments.md` (§3).
- **Sessions privades de val-regal a l'agenda:** es publiquen amb `status: "full"` i `max_places: 1` (vegeu *Entrada d'agenda*), perquè surtin a `/agenda/` sense oferir inscripció ni aparèixer al bloc de dates de la fitxa.

---

## Normes per editar

- **CSS:** Tot a `themes/llumatics/assets/css/main.css`. Variables a `:root`.
- **No frameworks CSS.** Vanilla CSS amb custom properties.
- **No JavaScript innecessari.** El JS és mínim (menú mòbil, lazy load).
- **Continguts sempre en Markdown.** Cap HTML inline als fitxers `.md` tret de casos excepcionals documentats.
- **Imatges:** sempre amb `alt` descriptiu. Format jpg/webp, mai PNG per fotos.
- **Drafts:** `draft: true` mentre no estigui llest per publicar.
- **Noindex** obligatori a totes les pàgines privades d'alumnes.
- **Títols de tallers:** atractius i suggerents, no tècnics ni descriptius secs.
- **Tone of voice:** directe, sense floritures, expert però accessible. Res de corporatiu. Seguir sempre `docs/manuals/veu-terminologia-llumatics.md`: **química** al cos, **analògica** a `<title>`/`description`; lema «La fotografia com a procés i manera de mirar».
- **Preus:** impostos inclosos. Si cal factura, s'emet amb totes les dades fiscals.
- **Nom del lloc:** sempre **«Nau Bostik»** (o «la Nau Bostik»); **mai «Nau» a seques**. S'aplica a contingut, frontmatter (`lloc`), correus i metadades.
- **⚠️ Contrasenyes i secrets — mai al repo.** La contrasenya del panell `/admin/` existeix només com a **hash bcrypt** dins `~/.llumatics-secrets.php` del VPS (fora del webroot, 600). El repo és públic i l'historial de git no s'esborra: una contrasenya que ha estat en un fitxer versionat es dona per cremada. Vegeu `docs/manuals/panell-admin.md`.
- **`admin/` es puja a mà** (el rsync del workflow l'exclou, com `form-handler.php`), amb `chmod 644` i còpia prèvia a `~/admin-backups/`. **Mai `.bak` dins de `www/`**: es descarreguen per HTTP.
- **⚠️ `.htaccess` — NO afegir redirect HTTPS.** Dinahosting fa SSL termination al proxy: Apache veu HTTP tot i que el client ve per HTTPS. Afegir `RewriteCond %{HTTPS} off` causa bucle infinit de redireccions i cau el site. Dinahosting ja força HTTPS a nivell de servidor.

---

## Workflow per publicar un nou taller

1. Crear la fitxa pública:
   ```bash
   hugo new content ca/tallers/nom-taller/index.md
   ```
2. Omplir el frontmatter complet (vegeu l'apartat de frontmatter)
3. Calcular preus amb la fórmula (vegeu Fórmula de preus)
4. Escriure el contingut seguint l'ordre de blocs definit
5. Afegir la imatge a `static/images/tallers/`
6. Crear el material privat per alumnes:
   ```bash
   # Crear manualment a content/ca/privat/: [slug].md (porta) i [slug]-doc.md (documentació)
   # layout: "private" / "private-doc", noindex: true, url: /tallers/[slug]/privat/...
   ```
7. Crear entrada d'agenda si hi ha dates:
   ```bash
   hugo new content ca/agenda/nom-taller-mes-any.md
   ```
8. Duplicar les fitxes per ES i EN quan el CA estigui aprovat
9. Canviar `draft: false` i `estat: "actiu"` per publicar
10. Commit i push a `develop` → staging
11. Revisar staging → merge a `main` → producció

---

## Registre de canvis

> **Nota (2026-11-17).** El **butlletí s'ha retirat del web** i el proveïdor extern associat també:
> no hi ha cap servei de tercers, cap clau, cap Action ni cap formulari de subscripció. Les mencions
> que trobareu en entrades anteriors d'aquest registre són **històriques** i es conserven com a traça.

### 2026-12-29 — Adèle agraeix el val LLM-2026-M9LB5 i el fil queda a l'espera de Steve

- **Correu d'Adèle Gussenhoven** (`danse.adele@gmail.com`, 2026-12-29, en anglès): agraeix tota la informació, **l'ha compartida amb Steve** i escriuran si tenen cap dubte. **Cap pregunta, cap data, cap petició** → **no cal respondre-hi**; el fil es dona per tancat.
- **Qui ha de moure fitxa ara és Steve**: quan escrigui demanant dia, pactar la data, publicar la sessió a l'agenda com a **sessió privada** (`status: "full"` + `max_places: 1`, amb els `.ics` a mà a `static/calendar/`) i **marcar el val com a *bescanviat*** a `vals.db` (encara és `id 37`, actiu, fins al 2027-06-22).
- **Només documentació** — cap canvi al web ni al PHP. Anotat a `docs/correu/2026-12-22-adele-gussenhoven-val-m9lb5.md` (cronologia i estat) i a `docs/control-cursos.md` (notes del val i pendent).
- **Commits i deploys** — `50db33a67` a `develop` → merge `--no-ff` a `main` `cf387fa07`. **Deploy → Producció `52610154737`** verd al primer intent. Control horari — `.taques/llumatics/2026-12-29.md` (3 tasques, ~30 min).

### 2026-12-28 — Brevo fora del tot, resposta a Lukas amb l'IBAN i límit per IP del formulari

- **Brevo: res del web en fa servir.** Dues claus marcades inactives (la **SMTP** `llumatics`, usada per última vegada el 2026-10-03 04:55, i la d'**API** `Llumatics-mail`, `xkeysib-…`) poden caducar sense conseqüències: tot el correu surt pel MTA local des del 2026-10-03 i l'Action del butlletí es va esborrar el 2026-11-17. Comprovat al repo (cap referència a `content/`, `themes/`, `.github/`; a la web en directe, 0 mencions) i al VPS per SSH: a `~/www` les úniques mencions a Brevo són dos comentaris (`form-handler.php:14`, `admin/config.php:2`), `admin/config.php` només té `MAIL_*` i **cap cron**.
- **Secrets de GitHub esborrats** — `BREVO_API_KEY` i `BREVO_LIST_ID` (hi eren des del 2026-04-28 i cap workflow els llegia). Queden `SITE_PASSWORD`, `SSH_DEPLOY_KEY`, `VPS_HOST` i `VPS_USER`.
- **DNS de Brevo netejat el 2026-12-28 (fet per Joan, verificat amb `dig`)** — zona final: TXT `@` amb `v=spf1 a mx ip4:82.98.166.123 ~all` + `google-site-verification`; `_dmarc` → `v=DMARC1; p=reject; rua=mailto:hola@llumatics.com; ruf=mailto:hola@llumatics.com; fo=1`; DKIM `default._domainkey` (Dinahosting); MX `mail.llumatics.com`; A `@` 82.98.166.123. **Fora**: el TXT `brevo-code:a8e92300…`, l'`include:spf.brevo.com`, el `rua@dmarc.brevo.com` i els dos CNAME de DKIM de Brevo (`brevo1._domainkey`, `brevo2._domainkey`). El que hi havia abans: TXT `brevo-code:a8e92300…`, `include:spf.brevo.com` a l'SPF i `rua=mailto:rua@dmarc.brevo.com` al DMARC. Fora el `brevo-code`; SPF sense el include (queda `v=spf1 a mx ip4:82.98.166.123 ~all`); DMARC a `v=DMARC1; p=reject; rua=mailto:hola@llumatics.com; ruf=mailto:hola@llumatics.com; fo=1`; i **dos CNAME de DKIM de Brevo** que es van veure al panell i que el `dig` confirma: `brevo1._domainkey` → `b1.llumatics-com.dkim.brevo.com.` i `brevo2._domainkey` → `b2.llumatics-com.dkim.brevo.com.` (claus de 2048 bits de Brevo; fora). **Es queden**: el DKIM de Dinahosting `default._domainkey` (1024-bit), el TXT `google-site-verification` i els A/MX.
- **Lukas Calefice** (`lukas.calefice@cern.ch`) — **segon correu seu que cau a la brossa**. Confirma **dues persones** (**Lukas Calefice + Emma Behrla**) al **Film Swap** amb l'**opció A (blanc i negre)**: 2 × (50 € + 10 €) = **120 €**, i demana les dades per fer la transferència. **Resposta EN enviada el 2026-12-28 amb l'IBAN complet i el nom del titular** — `docs/correu/2026-12-28-lukas-calefice-film-swap-ban-i-negre.md` (l'IBAN no es reprodueix al repo: és públic). Pendent: llista blanca a Dinahosting, cobrament i fila a **Sessions** (2027-01-16), i recordar-los les **dues càmeres de 35 mm**.
- **Formulari — el límit per IP ja no compta els intents fallits** (`static/form-handler.php`): `rate_limit_ok()` només comprova i `rate_limit_record()` s'executa quan l'enviament ha anat bé (avisa, contacte, newsletter); un 429 deixa traça a `error_log`. Així, qui reintenta perquè el correu li ha fallat no es queda bloquejat amb el mateix «Error enviant el formulari». Pujat a mà al VPS (còpia a `~/admin-backups/20261228/`, `php -l` net, `sha1sum` coincident) i provat en directe: POST amb `Origin` → **200 `{"ok":true}`**, GET → 405, POST sense origen → 403. Als logs del VPS (21–28/12) **no hi ha cap POST** a `form-handler.php`, només GET (405): cap altra fallada registrada des d'aleshores (l'intent de Lukas del 20/12 queda fora del log, que rota cada dia).
- **Brossa d'entrada** — el filtre que marca els correus com a brossa és el de **Dinahosting** (o el del client): no es pot tocar des del web. Cal (1) **llista blanca** del remitent al panell i (2) si es vol diagnòstic, **les capçaleres** del missatge (`X-Spam-Status`, `Authentication-Results`).
- **Instagram — decisió de Joan (2026-12-28): es queda TANCAT.** El compte no deixa escriure a qui no el segueix i no es volen obrir més fronts; **el correu és l'únic canal** (el web no convida a DM: els enllaços d'Instagram són el del peu/contacte i els de Cameras & Films, que són de Cameras & Films).
- **Llista blanca de Dinahosting** — `lukas.calefice@cern.ch` afegit a la llista blanca (fet per Joan el 2026-12-28).
- **⚠️ `Setup SSH` dels workflows — arreglat el 2026-12-28.** El `Deploy → Producció` de l'últim commit de docs (`52354034017`) va fallar a **`Setup SSH`** (22 s, `exit code 1`), el mateix punt que havia petat el 16, 20, 21, 22, 24 i 27/12. El log mostra que el pas que cau és **`ssh-keyscan -H $VPS_HOST`**: amb `bash -e`, si el port 22 no respon en aquell moment, s'atura el job. **`deploy-production.yml` i `deploy-admin.yml`**: ara `ssh-keyscan -T 10` es reintenta fins a 5 vegades (5 s entre intents) i, si totes fallen, **avisa però no atura el job** (rsync i ssh ja van amb `StrictHostKeyChecking=no`). Provat amb el desplegament del mateix canvi: **verd** (`52356921283`). El contingut del run fallat ja era a producció pel run següent (18:16, verd), així que no calia re-executar-lo.
- **Còpia vella de `form-handler.php` a l'arrel local — esborrada** (`2026-12-28`): era del 3/10, gitignored i no es desplegava; la bona és `static/form-handler.php`.
- **Commits i deploys** — `6cbba0dd0` a `develop` → merge `--no-ff` a `main` `60aed0373`. **Deploy → Staging `52352331507`** i **Deploy → Producció `52352343846`**, tots dos verds al primer intent. Control horari — `.taques/llumatics/2026-12-28.md` (4 tasques, ~1 h 25 min).

### 2026-12-27 (vespre) — Forçats, quarta eina pròpia: portada, post del blog i espais

- **Eina nova**: **[Forçats](https://linuxbcn.com/ca/projectes/forcats/)** (app a https://forcats.linuxbcn.com) — quadern de revelats i forçats de negatiu amb cronòmetre i sons. És de LinuxBCN i funciona com les altres tres: el nom **no es tradueix** i les pàgines existeixen en CA i EN (en ES, `url_es` apunta a `/ca/`).
- **`data/utilitats.yaml`** — entrada nova al final (ordre: Positivador · Rellotge de laboratori · Estenop · **Forçats**), amb `slug: forcats`, icona pròpia descarregada de l'app (`forcats.linuxbcn.com/icones/logo.svg` → `static/images/utilitats/forcats.svg`) i les tres descripcions (ca/es/en).
- **Post `content/{ca,es,en}/blog/eines-propies.md`** — secció nova `## Forçats {#forcats}` amb la icona `post-ico`; el títol, el lead, la description i el text passen de **tres** a **quatre** eines (i «Les quatre eines són a la pàgina d'espais», i la nota ES de les apps en català). El bloc «Utilitats» de la portada enllaça sol a l'àncora nova.
- **`/espais/#aplicacions`** (CA/ES/EN) — quart element de la llista, perquè el post hi apunta.
- **i18n** — `section_utilitats_subtitle` passa de «Tres…» a «Quatre…» (ca/es/en).
- **CSS** — `.utilitats-grid` passa de `repeat(3, 1fr)` a `repeat(auto-fit, minmax(240px, 1fr))` amb `repeat(2, 1fr)` per sota de 1100px: amb 4 targetes no queda cap òrfena a la segona fila.
- **Verificat** — `hugo --minify` net (CA 553 / ES 451 / EN 461); al `public/` i **en directe** a llumatics.com: a `/`, `/es/` i `/en/` surten les **quatre** targetes en ordre amb l'enllaç `…/eines-propies/#forcats` (EN: *Darkroom Timer*), `/blog/eines-propies/` a 200 amb l'àncora `#forcats`, la icona i l'enllaç a `forcats.linuxbcn.com`, `projectes/forcats/` a les tres pàgines d'espais i `/images/utilitats/forcats.svg` a 200 (`image/svg+xml`).
- **Commits i deploys** — el repo ja era al dia amb `origin` (cap *rebase* ni conflicte): `b8ee21b6b` a `develop` → merge `--no-ff` a `main` `b3f32a030`. **Deploy → Staging `52142198367`** i **Deploy → Producció `52142207443`**, tots dos verds al primer intent. El commit de documentació (`84c48a3c7` → merge `7791806dd`) va tornar a petar a ***Setup SSH*** (staging `52143521859` verd, producció `52143536628` fallat) → **re-run de l'intent fallit** (`gh run rerun 52143536628 --failed`) → **verd a l'intent #2**. És la mateixa fallada transitòria del 16, 20, 21, 22 i 24/12.
- **Control horari** — `.taques/llumatics/2026-12-27.md` (sessió del vespre, 9 tasques) i `.taques-central/2026-12-27.md`: **9 tasques, ~50 min** (el dia suma 19 tasques i ~2h 50min).
- **Pendent** — res d'aquesta feina. Si algun dia hi ha una cinquena eina: entrada a `data/utilitats.yaml`, secció amb àncora al post `eines-propies` (CA/ES/EN), punt a `/espais/#aplicacions` i, si cal, el número de «quatre» als textos i al subtítol i18n.

### 2026-12-27 (tancament de sessió) — Correus automàtics en l'idioma del visitant, text personal a Adèle i sincronització

- **Resum del dia**: (1) **text personal (EN) enviat a Adèle Gussenhoven** pel val-regal `LLM-2026-M9LB5` (Guinneol), (2) **«Avisa'm» i subscripcions en l'idioma del visitant** (CA/ES/EN), (3) **rebase** del repo local, que era 16 commits enrere (sessions del 22–24/12), amb un conflicte resolt a `CLAUDE.md`, (4) **còpies `.bak` fora de `www/`** (eren descarregables per HTTP), (5) **cronologia** dels tres correus a Adèle documentada, (6) sincronització total comprovada.
- **Fitxers de codi tocats** — `static/mailer.php` (`llum_lang_norm()`, `llum_lang_base()`, `llum_avisa_mail()`, `llum_subscriber_mail()`), `static/form-handler.php` (idioma d'«Avisa'm» per `_language` + `Idioma` als avisos interns), `static/subscribe.php` (select `IDIOMA`), `themes/llumatics/layouts/tallers/single.html` (camp ocult `_language` a les dues variants del formulari d'«Avisa'm»).
- **Pujat a mà al VPS** `mailer.php`, `form-handler.php` (el **fusionat** després del rebase) i `subscribe.php`; `sha1sum` idèntic al repo i `admin/` també (només difereix `config.php`, la instància).
- **Commits** — `96cb41180` (develop) → merge `f2c9306ed` (main); `36e3645cf` → merge `eff6289f6`. **Deploys a producció verds**: `52117959273` i `52124131685` (i staging `52117949867`).
- **Control horari** — `.taques/llumatics/2026-12-27.md` i `.taques-central/2026-12-27.md`: **10 tasques, ~2 h**.
- **Pendent** — res d'aquesta feina: quan Steve (o Adèle) escrigui per fer Guinneol, cal pactar dia, publicar la sessió com a privada (`status: "full"` + `max_places: 1` + `.ics` a mà) i marcar el val `LLM-2026-M9LB5` com a *bescanviat* a `vals.db`. De fons, els pendents de sempre (vegeu *Pendent / Properes sessions*).

### 2026-12-27 — Correu personal a Adèle enviat i «Avisa'm» / subscripcions en l'idioma del visitant

- **Correu personal enviat a Adèle Gussenhoven** (2026-12-27, `danse.adele@gmail.com`), amb el text de l'esborrany de `docs/correu/2026-12-22-adele-gussenhoven-val-m9lb5.md`: codi `LLM-2026-M9LB5`, taller Guinneol (2 h, Nau Bostik), import 120 €, validesa fins al 22/06/2027, com es demana dia (Guinneol és sota demanda) i l'enllaç de la fitxa EN. Enviat des del VPS amb `llum_send_html()` (plantilla corporativa, `lang=en`, botó cap a `/en/tallers/guinneol/`); abans es va fer una còpia de prova a hola@llumatics.com. Script temporal esborrat del VPS.
- **Correus d'«Avisa'm» i de subscripcions traduïts** (el pendent que quedava de la tarda del 22/12) — `llum_lang_norm()` i `llum_lang_base()` nous a `mailer.php`, més:
  - `llum_avisa_mail()` — confirmació de la llista d'espera en **CA/ES/EN** (assumpte, títol, cos, text pla, botó cap a `/tallers/` de l'idioma i avís de baixa + privacitat).
  - `llum_subscriber_mail()` — doble opt-in de `subscribe.php` (material del taller i butlletí) en **CA/ES/EN** segons el select `IDIOMA` del formulari.
- **D'on surt l'idioma** — `form-handler.php` el llegeix de `$_POST['_language']` (camp ocult nou a les dues variants del formulari «Avisa'm» de `themes/llumatics/layouts/tallers/single.html`, com ja feia el formulari de contacte); `subscribe.php` el treu de `IDIOMA`. L'avís intern a hola@llumatics.com continua en català i ara porta el camp `Idioma`.
- **Provat** — banc local amb stub de `llum_send`: avisos d'«Avisa'm» i subscripcions en els tres idiomes (assumpte i cos correctes, sense duplicar files); `hugo --minify` net i el camp `_language` surt amb el valor de cada idioma (`ca`/`es`/`en`) a `/tallers/guinneol/`.
- **Pujat a mà al VPS** — `scp` de `mailer.php`, `form-handler.php` i `subscribe.php` (còpies prèvies a `~/admin-backups/20261227/`); `sha1sum` coincident amb el repo i `php -l` net també amb el CLI 7.0 del servidor. Després del *rebase* sobre `origin/develop` (el repo local era 16 commits enrere: **sessions del 22–24/12**), el `form-handler.php` pujat és el **fusionat**, amb el `mail_failed` (502) del 24/12 i les funcions noves.
- **⚠️ Lliçó apresa — res de `.bak` dins de `www/`**: les còpies `*.bak-20261227` es van deixar un moment dins de `www/` i **es podien descarregar per HTTP** (200); mogudes a `~/admin-backups/20261227/` i comprovat que ara donen **404**. És la norma que ja consta a *Normes per editar* (per a `admin/`, i val igual per a l'arrel).
- **Manual** — `docs/manuals/operacions-pagaments.md` §2: quadre de quins correus automàtics surten en quin idioma i d'on surt.

### 2026-12-24 (tancament de sessió) — Resposta a la consulta de dzelinskyiii@gmail.com: taller privat de revelat i escaneig el 26 de desembre

- **Consulta rebuda el 2026-12-24**, en castellà, des de **dzelinskyiii@gmail.com**: demana un **taller privat de revelado i escaneo manual de pel·lícules** per a **dues persones** el **dissabte 26 de desembre** i, si no és possible, si pot **comprar un pase de regalo**.
- **Resposta enviada el mateix dia**, tal com es va redactar — `docs/correu/2026-12-24-dzelinskyiii-revelat-escaneig-26-desembre.md` (el **text del correu en castellà**, com el seu missatge; la resta del fitxer, en català):
  - **El 26 de desembre no es pot**: és **Sant Esteve**, festiu a Barcelona (el laboratori està tancat).
  - **I fins la setmana de l'11 de gener de 2027 no hi ha disponibilitat** (l'11/01/2027 és dilluns). Els tallers de Llumàtics són **sota demanda**: es pregunta quin dia o dissabte els va bé, a partir d'aleshores.
  - **Avís d'agenda de gener**: el **16/01** (Film Swap, 10–13 h) i el **30/01** (Retrat en gran format a Cameras & Films, 10–13 h) tenen el matí ocupat; el **23/01 queda lliure**.
  - **El taller**: **Revelado de película B/N** (4 h, intermedi — requisit haver revelat alguna vegada) i **Digitalización y escáner** (4 h, iniciació), **125 €/persona cadascun si són dos** (220 € una sola persona), i es poden encadenar el mateix dia. **No s'ha inventat cap preu de taller combinat**: si ho volen així, es mira.
  - **El pase de regalo (= val-regal)**: sí — https://llumatics.com/es/regala/, **mínim 20 €**, PayPal, **6 mesos**, el destinatari tria taller i data; **només per als tallers de Llumàtics** (no per als de Cameras & Films). Es fa notar que **el val no reserva cap data**.
- **Registre** — fila nova a `docs/control-cursos.md` (secció **Pendent**, marcada *RESPOST el 2026-12-24*). Oberts: si trien data (taula de **Sessions**) i si compren el val (`/admin/vals.php`, taula de **Vals-regal**).
- **Cap canvi al web**: tot és documentació (cap fitxa, agenda ni plantilla tocada).
- **Control horari** — `.taques/llumatics/2026-12-24.md` i `.taques-central/2026-12-24.md`: **5 tasques, ~1,5 h** (les 3 de la matinada + la resposta i el tancament).
- **Sincronització** — commit `20ed83265` a `develop` → merge `--no-ff` a `main` `82fd2ae04`; **Deploy → Staging `51580380442`** i **Deploy → Producció `51580394847`**, tots dos verds al primer intent. En directe a 200: `/`, `/es/regala/`, `/es/tallers/revelat-bn/`. **Arbre net** (només queden les supressions dels directoris de skills de l'entorn, que no són d'aquesta feina).

### 2026-12-24 (matinada) — Pendents tancats: formulari amb sortida, FAQ dels vals i instruccions dels DM per Telegram

- **Formulari de contacte — investigat i reforçat**. Als logs del VPS (`~/logs/apache.log` només arriba fins al 21/12 a la nit: rotació diària; cap bloqueig de ModSecurity sobre `form-handler.php`) **no hi ha cap rastre del POST d'en Lukas**, així que del seu «em dona error» no se'n pot saber la causa. Especialment perquè no torni a quedar-se sense sortida:
  - `themes/llumatics/assets/js/main.js`: en cas d'error, a més del missatge surt **`hola@llumatics.com` enllaçat** com a sortida, i el detall de la resposta del servidor va a `console.warn`.
  - Claus i18n noves `contact_error_help` a **ca/es/en** i **afegida a la llista de claus de `partials/js-i18n.html`** (sense això, a ES/EN sortia en català).
  - `static/form-handler.php`: si `mail()` falla en un contacte → `error_log()` i **502** `{"ok":false,"error":"mail_failed"}` en lloc d'un 200 amb `ok:false`. Pujat a mà al VPS (còpia a `~/admin-backups/20261224/`, `sha1sum` coincident).
  - **Provat amb navegador headless** sobre `hugo server` amb `/contacte/?taller=film-swap`: el preomplert deixa el taller `film-swap`, els camps de taller visibles i el radio triat; un POST interceptat amb 502 mostra «Error enviant el formulari Torna-ho a provar o escriu-nos directament a hola@llumatics.com» amb l'enllaç `mailto:`; amb 200 redirigeix a `/gracies/?from=contacte`.
- **FAQ dels vals-regal** — a `/contacte/#pagament` (CA/ES/EN): 6 mesos des de la compra i **només per als tallers de Llumàtics** (no per als de Cameras & Films, que es gestionen directament amb ells). Arran de la consulta d'en Brendan.
- **Instagram — com obrir els DM** enviat per Telegram (`tgb send --plain`): app (perfil → ☰ → Configuració i privacitat → Missatges i respostes a les històries → Controls dels missatges → Altres persones → «Bústia de sol·licituds i bústia general») i web (Missatges → «Sol·licituds»), amb el recordatori de mirar **Sol·licituds ocultes**.
- **Verificat en directe**: FAQ als tres idiomes, `contact_error_help` als tres idiomes, `form-handler.php` viu (405 al GET) i el JS nou publicat. Commits `0db48b23f` i `37d3fd2de` (develop) → `main`, **Deploy → Producció verd**.
- **Control horari** — `.taques/llumatics/2026-12-24.md` i `.taques-central/2026-12-24.md`: **3 tasques, ~0,67 h** (més la tasca 10 del 23/12: la investigació del formulari, 30 min).

### 2026-12-23 (nit) — Galeria del taller Introducció al positivat: 10 imatges noves

- **Joan deixa a l'arrel** la carpeta `-noves-imatges-taller-Introducció al positivat` amb **10 fotos HEIC** (iPhone, 4032×2268 / 2268×4032, 9,1 MB en total).
- **Convertides** amb `magick`: **JPG** de 1600 px de costat llarg, qualitat 82, `-strip` (sense EXIF/GPS), totes entre **67 i 156 KB** (límit 500 KB). Noms seguits: **`introduccio-al-positivat-16.jpg` … `-25.jpg`** a `static/images/tallers/` (8 horitzontals i 2 verticals: la 18 i la 22).
- **Afegides** al camp `images:` de les **tres fitxes** (CA/ES/EN) darrere de les cinc que hi havia → la galeria passa de **5 a 15** imatges. La portada (`image:`) no es toca: continua `-10.jpg`.
- **Miniatures** amb `python3 scripts/generate-thumbs.py` (jpg + webp a `static/images/tallers/thumbs/`) i **`data/image_dimensions.yaml`** actualitzat amb `scripts/update-image-dimensions.py`. Descartats els canvis que el generador va fer a `thumbs/retrat-gran-format-2027-*`, que no venien d'aquesta feina.
- **Els HEIC originals surten del repo** (`git rm --cached`): 9,1 MB i metadades EXIF que no cal versionar; es queden al disc. Nova regla a `.gitignore`: `/-noves-imatges-*/` perquè una carpeta així a l'arrel no torni a entrar sola en un `git add -A`. (Els HEIC van entrar al repo per error al commit de tancament `154224123`.)
- **Verificat**: `hugo --minify` net (CA 553 / ES 451 / EN 461); el HTML de la fitxa té **15** `.gallery__item` i les miniatures són al `<picture>`. En directe (deploy verd): la pàgina a **200** amb 15 imatges, `-16`, `-18` i `-25` a **200** i la miniatura de la 16 a **200**.
- **Commits** — `b09bf83d2` (develop) → merge a `main` `cb2d2b365`; Deploy → Staging i Deploy → Producció verds.

### 2026-12-23 (tancament de sessió) — Panell /admin assegurat, token rotat i tres correus de SPAM contestats

- **Resum del dia**: (1) sincronitzat el repo (`develop` 7 commits enrere, `main` 14); (2) **contrasenya nova del panell /admin** fora de l'HTML (`scripts/admin-set-password.sh`, només el hash bcrypt al fitxer de secrets); (3) **autenticació de servidor** (`_auth.php`, `login.php`, `reset.php` amb enllaç d'un sol ús de 20 min per correu, `index.php`, `cache.php`, `.htaccess` amb 403, panells i `fetch-analytics.php` amb sessió) i `.bak` fora del webroot; (4) **`GC_TOKEN` rotat** (`scripts/admin-set-token.sh`) i verificat; (5) contestats **tres correus que eren a SPAM**: Lukas Calefice (dues places al Film Swap), Brendan Maen (dubtes d'un val-regal) i Negative Feed (prospecció de kits de cianotípia); (6) **10 imatges noves** a la galeria d'**Introducció al positivat** (HEIC → JPG, `-16` a `-25`, galeria de 5 a 15, miniatures i HEIC fora del repo).
- **Decisions de Joan**: el **val-regal no val per als tallers de Cameras & Films** (ho gestionen ells des de l'Instagram); **no té sentit vendre kits de cianotípia** perquè a Llumàtics ensenyem a preparar la química; la contrasenya del panell la posa ell amb l'script (la contrasenya no passa per l'agent).
- **Fitxers nous al repo** — `static/admin/_auth.php`, `login.php`, `reset.php`, `index.php`, `cache.php`, `.htaccess`; `scripts/admin-set-password.sh` i `scripts/admin-set-token.sh`; `docs/manuals/panell-admin.md`; esborranys a `docs/correu/2026-12-23-*.md` (Lukas, Brendan, Negative Feed).
- **Pendent** — (1) investigar el **formulari de contacte** (en Lukas diu que li donava error; l'endpoint respon 200 `{"ok":true}`); (2) obrir els **DM d'Instagram**; (3) dir a la **FAQ** (`/contacte/#pagament`, CA/ES/EN) que els vals-regal són només per als tallers de Llumàtics; (4) si Lukas confirma: cobrar 50 € ×2 + material i fila a Sessions; si Brendan compra: comprovar l'alta a `/admin/vals.php`; (5) el `ADMIN_PASS_HASH` i el `GC_TOKEN` van sortir en una sortida de diagnòstic: el token ja s'ha rotat i, si es vol, la contrasenya es pot regenerar amb `bash ~/admin-set-password.sh`.
- **Control horari** — `.taques/llumatics/2026-12-23.md` i `.taques-central/2026-12-23.md`: **9 tasques, ~3,25 h** (sincronitzar · contrasenya · autenticació + reset · rotar token · tres correus · tancament · imatges del positivat).

### 2026-12-22 (nit) — Panell /admin: login amb sessió de servidor i restabliment de la contrasenya per correu

- **El que hi havia** — `static/admin/index.html` portava la contrasenya **en text pla** (`const PASSWORD = 'LinuxBCN2026'`, des del 17/06/2026): es llegia amb un `curl https://llumatics.com/admin/`. Els PHP de `admin/` la comparaven amb `ADMIN_PASSWORD` i `fetch-analytics.php` acceptava un `?token=` per la URL. I a `www/admin/` hi havia **`.bak` descarregables per HTTP**, un dels quals (`fetch-analytics.php.bak-20261220200545`) **contenia el `GC_TOKEN` de GoatCounter que és el que hi ha actiu** — o sigui que el token d'API era públic.
- **Contrasenya nova** — posada per Joan amb `scripts/admin-set-password.sh` (pujat al VPS com a `~/admin-set-password.sh`): `read -rs` (sense eco ni historial) → `password_hash()` → només el **hash bcrypt** a `~/.llumatics-secrets.php`. Comprovat que **no** és la vella (`password_verify('LinuxBCN2026', …) = false`) i que el fitxer de secrets no és al repo ni al webroot.
- **Autenticació nova (`static/admin/_auth.php`)** — sessió de servidor: cookie `llumadm` amb `HttpOnly` + `Secure` + `SameSite=Lax` i `path=/admin/`; caducitat 2 h d'inactivitat / 12 h des del login; `session_regenerate_id()` en entrar; **5 errors per IP → 15 min de bloqueig**; CSRF en tots els formularis; `epoch` que tanca totes les sessions quan canvia la contrasenya. Capçaleres `no-store`, `X-Robots-Tag`, `X-Frame-Options: DENY`.
- **Fitxers nous** — `login.php` (formulari i sortida `?logout=1`), `reset.php` (restabliment per correu), `index.php` (serveix `index.html` només amb sessió), `cache.php` (serveix `analytics-cache.json` amb sessió), `_auth.php` i `.htaccess`.
- **Reset per correu** — `reset.php`: s'escriu l'adreça del panell (`ADMIN_EMAIL`, per defecte **hola@llumatics.com**); si coincideix, s'envia un **enllaç d'un sol ús que val 20 minuts** (token de 32 bytes; al servidor només se'n desa el SHA-256 a `~/.llumatics-admin-state.json`, 600); en desar la contrasenya nova (mínim 12 caràcters, dues vegades) es crema el token, s'apuja l'`epoch` (cauen totes les sessions) i s'envia **correu d'avís** amb data i IP. La resposta és sempre la mateixa (no es pot esbrinar si l'adreça és bona) i el correu està limitat a 5 peticions/hora.
- **Panells adaptats** — `vals.php`, `alumnes.php`, `impacte.php` i `subscriptors.php` ja no tenen formulari de contrasenya propi: fan `llum_admin_require()` i comparteixen la sessió (el botó «Sortir» tanca la sessió sencera). `fetch-analytics.php` ja no accepta `?token=`: demana sessió (401 JSON). Al dashboard (`index.html`) fora el `const PASSWORD`, fora el login client-side i el `sessionStorage`, la caché passa per `cache.php` i «↻ actualitzar» crida `fetch-analytics.php` amb la cookie.
- **Tancat per `.htaccess`** (`static/admin/.htaccess`, copiat a `www/admin/`) — `DirectoryIndex index.php`, `Options -Indexes` i **403** per a `*.json`, `*.html`, `*.db`, `*.sqlite`, `*.bak*`, `*.md`, `*.txt`, `*.log`, `*.sh`, `*.ini` i `_auth.php`. `analytics-cache.json` (122 KB d'estadístiques) ja **no** és públic.
- **Còpies fora del webroot** — tots els `.bak` de `www/admin/` moguts a `~/admin-backups/20261222-202737/`, juntament amb una còpia dels fitxers substituïts. `ADMIN_PASSWORD` i `ADMIN_TOKEN` (antics, també en text pla) **esborrats** de `~/.llumatics-secrets.php`; el fitxer queda amb `GC_TOKEN`, `ADMIN_PASS_HASH` i `ADMIN_EMAIL`.
- **Provat abans** en un directori de prova (`www/admin-prova/`, secrets i estat propis, correu a un log) — 19 comprovacions: 302 a `login.php` sense sessió; 403 d'`index.html`, `analytics-cache.json` i `.htaccess`; 401 de `cache.php` i `fetch-analytics.php`; contrasenya dolenta → «Contrasenya incorrecta»; bona → 302 a `index.php`; dashboard 200 amb sessió; reset → token de 64 caràcters → contrasenya nova → **token cremat**, **sessió antiga 401**, la vella ja no entra, la nova sí; 5 errors → «Massa intents… 15 min». Directori de prova i fitxers de prova esborrats.
- **Verificat en directe** (després de pujar per `scp` i fer `chmod 644`): `/admin/` → 302 `login.php?next=%2Fadmin%2F`; `index.html`, `analytics-cache.json`, `.htaccess` i `_auth.php` → 403; `cache.php` i `fetch-analytics.php` → 401 JSON; `login.php` i `reset.php` → 200 amb el formulari i «He oblidat la contrasenya»; token inventat → «no és vàlid o ha caducat»; els quatre panells → 302 a `login.php`; els `.bak` antics → 403. Capçaleres i cookie comprovades (`llumadm; path=/admin/; secure; HttpOnly; SameSite=Lax`).
- **Manual nou** — `docs/manuals/panell-admin.md`: com funciona l'accés, com es restableix per correu, com es canvia per SSH (`bash ~/admin-set-password.sh`), què queda tancat, i els dos avisos (mai contrasenyes al repo; mai `.bak` dins de `www/`).
- **Pendent** — (1) Joan ha de provar l'entrada amb la contrasenya nova i el reset per correu; (2) **rotar el `GC_TOKEN` a GoatCounter** (va estar públic al `.bak`; després, actualitzar-lo a `~/.llumatics-secrets.php`); (3) si vol que el correu de reset arribi a una altra adreça, canviar `ADMIN_EMAIL` al fitxer de secrets.
- **Token de GoatCounter rotat (2026-12-23)** — Joan genera el token nou a GoatCounter i el posa amb `bash ~/admin-set-token.sh` (`scripts/admin-set-token.sh`, sense eco ni historial; substitueix només la línia `GC_TOKEN` de `~/.llumatics-secrets.php` amb còpia `.bak`). Comprovat des del VPS amb la mateixa crida que fa `fetch-analytics.php` (`/api/v0/stats/total?start=…&end=…`): **HTTP 200, 3.299 visites i 367 dies** de sèrie diària → el token nou és bo. (Nota: `/stats/total` sense `start`/`end` retorna 404, no és cap problema de token.) El token vell, a esborrar a GoatCounter si no ho estava.

### 2026-12-22 (vespre) — Val-regal LLM-2026-M9LB5: Adèle Gussenhoven regala un Guinneol per Nadal

- **Venut per PayPal a `/en/regala/` el 2026-12-22, 16:45** — **Adèle Gussenhoven** (`danse.adele@gmail.com`) compra un **val-regal de 120 €** per al taller [guinneol](/tallers/guinneol/) (**Guinneol: develop with Guinness**), **per a Steve Gussenhoven**, amb el missatge **«Merry Christmas!»**. És el **regal de Nadal** d'una consulta del 19/12 (`docs/correu/2026-12-19-adele-gussenhoven-guinneol-val-regal.md`).
- **Comprovat a `www/admin/vals.db`** (SSH, només lectura) — `id 37`, codi **`LLM-2026-M9LB5`**, `estat actiu`, `data_compra 2026-12-22`, `data_caducitat 2027-06-22` (6 mesos), `paypal_order 0P313013JR484972S`, `created_at 2026-12-22 16:45:46`, `notes` buides. L'avís de PayPal porta la transacció `6NT12667XG716712F` i 120,00 €. El val el va crear sol el flux del web (`onApprove` → `POST /form-handler.php` tipus `val`).
- **Cobreix la plaça sencera** — 120 € = `preu_1` actual de Guinneol (2 h, màx. 4, **sota demanda**, intermedi). **No cal cobrar res**; la segona plaça serien 68 € (`preu_2`, no oferta).
- **Adèle ja té el codi** (correu automàtic del formulari + pantalla d'èxit amb el **val imprimible**), **però el correu automàtic li va arribar en català**: `form-handler.php` tenia l'assumpte i el cos escrits a mà en català i l'argument `$lang` de `llum_send_html()` només canviava l'`<html lang>` i el peu legal.
- **Corregit i reenviat en anglès el mateix vespre** (2026-12-22, 18:30) — `llum_val_buyer_mail()` nou a `mailer.php`: assumpte, títol, cos i text pla en **CA/ES/EN** segons el camp `lang` de la pàgina de compra (`/regala/`, `/es/regala/`, `/en/regala/`), amb la caducitat com a data llegible («22 June 2027») i el botó cap al `/regala/` de l'idioma. L'avis intern a hola@llumatics.com continua en català i ara porta `Idioma`. `form-handler.php` usa la funció nova. **Pujat a mà al VPS** (`scp` de `mailer.php` i després de `form-handler.php`, que està exclòs del rsync; còpies `*.bak-20261222`; `sha1sum` coincident amb el repo). **Reenviament**: `POST` a `/form-handler.php` (`type=val`, `lang=en`, mateixes dades) → `{"ok":true}` i **cap fila nova** a `vals.db` (`INSERT OR IGNORE`).
- **Manual actualitzat** — `docs/manuals/operacions-pagaments.md` §2: el correu al comprador surt sol i en l'idioma de compra, com reenviar-lo amb un `POST` i el recordatori que `form-handler.php` es puja a mà (primer `mailer.php`).
- **Esborrany del text personal (EN) per a Adèle** — `docs/correu/2026-12-22-adele-gussenhoven-val-m9lb5.md`: codi, taller, validesa fins al 22/06/2027 i com es demana dia. **Pendent d'enviar** (el correu automàtic ja li ha arribat dues vegades: la primera en català i la segona, corregida, en anglès).
- **Registre** — `docs/control-cursos.md`: fila nova a la taula de **Vals-regal**, secció **Notes del val LLM-2026-M9LB5**, casella de la consulta d'Adèle tancada i tres pendents nous (enviar el correu, pactar dia quan escriguin, traduir el correu automàtic). La nota del canvi de Guinneol a 3 h ara avisa que **ja hi ha un val de 120 € emès**.
- **Cap canvi de contingut del web** (fitxes, agenda i preus intactes): el que sí que ha canviat és el PHP del correu (`mailer.php` + `form-handler.php`), pujat a mà al VPS. El val és **actiu** i no hi ha data fins que el destinatari escrigui.
- **Pendent** — opcionalment el text personal a Adèle; quan escriguin, publicar la sessió com a privada (`status: "full"` + `max_places: 1` amb els `.ics` a mà) i marcar el val com a *bescanviat*.

### 2026-12-22 (tancament de sessió, tarda) — Val LLM-2026-OPUH9 tancat, pop-up de Nadal fora i llaunes de solargrafia apuntades

- **Resum de la sessió (tarda)**: (1) consulta de **Natali Lisohurska** pel val-regal **`LLM-2026-OPUH9`** (*Introduction to darkroom printing*), verificat a `vals.db` i **sessió tancada per al dissabte 6 de febrer de 2027, 10:00–13:00**; (2) **agenda CA/ES/EN** publicada amb `status: full` + `.ics` estàtics; (3) correu de confirmació **enviat**; (4) **val marcat com a *bescanviat*** a `vals.db`; (5) `CLAUDE.md` al dia; (6) **pop-up de Nadal desactivat**; (7) apuntat el pendent de **les llaunes de solargrafia**; (8) repàs de tots els pendents.
- **El repo local era 36 commits enrere** — la feina es va refer sobre `origin/develop` amb un *cherry-pick*, amb **un conflicte resolt** a `docs/control-cursos.md` (es conserven la fila de la sessió de Leo marcada *Fet* i les notes del lliurament del material).
- **Commits del dia (tarda)**: `5fdcc654a` + `27fc50674` (sessió, agenda, `.ics`, registre), `a0a87221a` + `c6b1cf330` (CLAUDE.md i docs), `b7978053d` + `9b8526daf` (val bescanviat), `881359d3a` + `491df7151` (pop-up de Nadal fora i llaunes de solargrafia).
- **Deploys → Producció** (tots verds al primer intent): `51047699977` · `51052035543` · `51059828192` · `51064202274`. Verificat en directe: 200 a `/agenda/introduccio-al-positivat-2027-02-06/` (CA/ES/EN) i als tres `.ics` de `/calendar/`, `/agenda/` amb la insígnia *Complet*, i la portada amb el pop-up del film-swap (el de Nadal ja no surt).
- **Decisions preses**: una sessió privada de val-regal s'publica a l'agenda amb `status: "full"` i `max_places: 1` i el `.ics` es posa a mà a `static/calendar/`; **no s'ofereix la segona plaça** d'un val que només en cobreix una; el pop-up d'una efemèride passada es queda a `actiu: false`.
- **Pendent obert**: si Natali prefereix la tarda, moure la sessió a 17–20 h; el lliurament del material, **després** del curs (06/02/2027); la cua de sempre (doc d'esperits, traducció de la doc de les postals, camps del formulari als flash, imatges de la cianotípia, CMS de tallers, Tally, `data/ressenyes.yaml`); **llaunes de solargrafia per acabar de preparar** (secció pròpia a *Pendent / Properes sessions*).
- **Control horari** — `.taques/llumatics/2026-12-22.md` i `.taques-central/2026-12-22.md`: **9 tasques, ~2 h 15 min** (la sessió del matí, en una altra còpia del repo, suma 8 tasques i ~2,5 h). Log de la sessió a `MEMORY.md`.
- **Avisat per Telegram** amb `tgb send`.

### 2026-12-22 (tarda) — Val LLM-2026-OPUH9 (Natali Lisohurska): sessió el dissabte 6 de febrer de 2027

- **Consulta rebuda el 2026-12-21** pel formulari de contacte (en anglès, des de **lisohurska.n@gmail.com**): vol fer servir el val-regal **`LLM-2026-OPUH9`** (*Introduction to darkroom printing*) i pregunta **quan el pot fer servir**. El codi arriba amb espais: `L LM - 2 0 2 6 - O P U H 9`.
- **El val, verificat a `vals.db`** (SSH, només lectura; `id 2`): taller **Introduction to darkroom printing** = [introduccio-al-positivat](/tallers/introduccio-al-positivat/), **170 €** (= `preu_1`, que no ha canviat des de l'abril de 2026 → **no cal cobrar res**), comprat el **2026-08-11**, **caduca l'11/02/2027**, `estat actiu` i `paypal_order` buit, amb `created_at 2026-08-11 14:00:40` (els dos primers vals es van precarregar a mà el dia que es va muntar `/admin/vals.php`). És un **regal d'aniversari** de **Michael Kisselgof** (`mdkisselgof@gmail.com`). Si vol venir amb algú, la segona plaça són 97 € — **no se li ha ofert** (tret del correu per decisió de Joan).
- **Només hi havia un dissabte possible**: ella serà fora de Barcelona tot el gener, i amb el val fins a l'11/02 els dissabtes de febrer (6, 13, 20 i 27) deixen **un sol dia dins de la validesa**, el **dissabte 6 de febrer de 2027**. (El 20/02, a més, hi ha el Film Swap · intercanvi de rodets.)
- **Sessió tancada (Joan, 2026-12-21)**: **dissabte 6 de febrer de 2027, 10:00–13:00**, 3 h, 1 plaça, sessió privada (u a u) a Llumàtics (Nau Bostik). A la carta s'ofereix la tarda (17–20 h) si li va millor.
- **Correu enviat el 2026-12-22** — `docs/correu/2026-12-21-natali-lisohurska-val-opuh9.md` (dades verificades, text final i seguiment): val bo fins l'11/02, taller sota demanda, data acordada, adreça de la Nau Bostik, accés trucant o per WhatsApp al 687 836 757, què cal portar (negatius de 35 mm revelats o negatius de mostra) i l'enllaç del calendari.
- **Agenda del web (CA/ES/EN)** — `content/{ca,es,en}/agenda/introduccio-al-positivat-2027-02-06.md`, `max_places: 1` i **`status: "full"`**: surt a `/agenda/` amb la insígnia *Complet*, **no ofereix inscripció** i **no apareix al bloc de dates de la fitxa** (que només llista les `active`). És el patró per a les sessions privades de val-regal.
- **`.ics` estàtics** — `static/calendar/introduccio-al-positivat-2027-02-06-{ca,es,en}.ics` (mateix format que el partial `agenda-calendar-links.html`). **Per què a mà:** el `.ics` automàtic del tema només es genera des de `tallers/single.html` i només per a les dates `active` de la fitxa; una entrada `full` no en tindria cap.
- **Registre** — `docs/control-cursos.md`: fila nova a la taula de **Sessions** (2027-02-06, 10:00–13:00, val-regal, `LLM-2026-OPUH9`, 170 €, **Programada**), notes de la sessió, taula de **Vals-regal** amb el val **Bescanviat** (sessió 06/02/2027) i pendents.
- **Pendent** — marcar el val com a *bescanviat* al panell `/admin/vals.php` (a `vals.db` encara consta `actiu`) i, després de la sessió, el correu de lliurament amb l'accés a `/tallers/introduccio-al-positivat/privat/` (versió EN).
- **Verificat i desplegat** — `hugo --minify` net (CA 553 / ES 451 / EN 461); commit `5fdcc654a` a `develop` i merge `--no-ff` a `main` → `27fc50674`. El repo local estava **36 commits enrere**: la feina es va refer sobre `origin/develop` amb un *cherry-pick*, amb **un conflicte resolt** a `docs/control-cursos.md` (es conserven la fila de la sessió de Leo marcada com a *Fet* i el seu lliurament del material). **Deploy → Staging** `51047662089` i **Deploy → Producció** `51047699977`, tots dos verds al primer intent. En directe, 200 a les tres pàgines d'agenda i als tres `.ics`; `/agenda/` amb la insígnia *Complet*.

### 2026-12-22 (tancament de sessió, 11:05) — Dia de les tres apps: d'apuntar el pendent a tenir-les a portada, a Espais i al blog

- **Resum del dia**: (1) apuntat el pendent de l'apartat amb les webapps de laboratori i estenopeica (migració del candidat a Espais); (2) comprovat que el **Rellotge de laboratori** ja és en línia; (3) muntat l'apartat **«Aplicacions útils» a `/espais/`** (CA/ES/EN); (4) **bloc «Utilitats» a la portada** amb les tres eines + **post nou `/blog/eines-propies/`** (CA/ES/EN) que les explica en ordre, enllaçat per àncores; (5) posades les **icones pròpies de cada app** i el text **«amb la col·laboració de LinuxBCN»**.
- **Decisions de Joan**: els **noms de les apps són els de LinuxBCN** i no es tradueixen (EN: *Darkroom Timer*); el bloc es diu **«Utilitats»** perquè es distingeixi de l'oferta de tallers i formacions; la **repetició a portada** (el post també surt al bloc de blog) és acceptable; **LinuxBCN no té castellà** i no passa res (el target són botigues de BCN o marques europees, amb qui es parla en anglès) — a `/es/` i al post ES hi ha la nota que les pàgines de les apps són en català.
- **Commits del dia** (tots a `develop` i `main`): `acb9f2bd3` (pendent), `36e7d5e32` + `0355eb0fb` + `6df735e30` (notes de tancament del matí), `36297edf3` (rellotge en línia), `ab0eb6a5b` (apartat a Espais), `b3f0ce9f0` (bloc Utilitats + post), `bea7c741c` (icones + text de col·laboració).
- **Deploys → Producció**: `50936773972` verd · `50937219199` fallat a *Setup SSH* → re-run verd (#2) · `50937857883` verd · `50938063338` verd · `50988100076` verd · `51012102199` verd · `51019420535` fallat a *Setup SSH* → re-run verd (#2) · `51024410687` verd. Comprovat en directe: `/` amb el bloc «Utilitats» i les tres icones, `/blog/eines-propies/` i ES/EN amb les tres seccions, `/espais/` amb `#aplicacions`, i `/images/utilitats/` a 200.
- **Control horari** — `.taques/llumatics/2026-12-22.md` i `.taques-central/2026-12-22.md`: **8 tasques, ~2,5 h** (apuntar el pendent · tancament del matí · re-run del deploy · rellotge en línia · apartat a Espais · bloc Utilitats + post · icones i text · tancament de sessió).
- **Pendent obert**: res d'aquesta feina. De fons, els de sempre (CMS per publicar tallers, Guinneol a 3 h, difusió de postals, etc. — llista a *Pendent / Properes sessions*). El post `eines-propies` sortirà sol del bloc de blog quan hi hagi posts nous.
- **Avisat per Telegram** amb `tgb send` (tancament correcte).

### 2026-12-22 (nit) — Bloc «Utilitats» a la portada i post del blog amb les tres eines

- **Bloc nou a la portada** (*Utilitats*, després del bloc del blog): `<section class="section section--alt">` a `themes/llumatics/layouts/index.html`, alimentada per **`data/utilitats.yaml`** (ordre: **Positivador · Rellotge de laboratori · Estenop**; camps `slug`, `icon`, `nom_*`, `desc_*`, `url_*`). Targetes compactes `.utilitat-tile` (icona petita discreta, sense logo gran) amb el nom, una frase i una fletxa; cada targeta enllaça al **post del blog amb la seva àncora** (`/blog/eines-propies/#positivador`, `…/#rellotge-de-laboratori`, `…/#estenop`) i sota hi ha el botó **«Com funcionen»** cap al post. Claus i18n noves: `section_utilitats_eyebrow` (**Utilitats** / Utilidades / Tools), `section_utilitats_title` (Eines pròpies / Herramientas propias / Our own tools), `section_utilitats_subtitle`, `section_utilitats_cta`. CSS nou a `main.css` (`.utilitats-grid` 3 columnes → 1 a mòbil, `.utilitat-tile` i fills). **No és un bloc de formació**: és un afegit d'utilitats, per això va amb fons `section--alt` i estil propi, diferent de les targetes de tallers.
- **Post nou del blog** — `content/{ca,es,en}/blog/eines-propies.md` (2026-12-22): *«Eines pròpies: el Positivador, el Rellotge de laboratori i l'Estenop»* / *«Herramientas propias…»* / *«Our own tools: the Positivador, the Darkroom Timer and Estenop»*. Tres seccions en el mateix ordre amb àncores explícites (`{#positivador}`, `{#rellotge-de-laboratori}`, `{#estenop}`), portada `/images/blog/positivador-app.png`, i enllaços a la pàgina de LinuxBCN de cada app. **Els noms són els de LinuxBCN i no es tradueixen**: al web EN, el rellotge es diu **Darkroom Timer** (així és a linuxbcn.com/en).
- **⚠️ LinuxBCN no té pàgines en castellà** — `linuxbcn.com/es/projectes/…` i `/es/` retornen 200 però son la **portada en català** (canonical `/ca/`). Per això **`url_es` apunta a `/ca/`** i els enllaços de `/es/espais/` s'han corregit (abans apuntaven a `/es/`); a la pàgina ES s'hi diu que les pàgines són en català. Les pàgines EN sí que existeixen (`/en/`).
- **Enllaç creuat** — el bloc `/espais/#aplicacions` (CA/ES/EN) ara acaba amb un enllaç al post nou, i el post enllaça a `/espais/#aplicacions` i al post antic `/blog/positivador-app/`.
- **Verificat** — `hugo --minify` net (CA 552 / ES 450 / EN 460); navegador headless sobre `hugo server`: a `/`, `/es/` i `/en/` el bloc «Utilitats» surt amb les tres targetes en ordre i les àncores correctes (ES *Rellotge de laboratori*, EN *Darkroom Timer*), el botó «Com funcionen» apunta al post, i els posts `/blog/eines-propies/` (i ES/EN) tenen les tres seccions i els enllaços a LinuxBCN; **0 errors de consola i 0 peticions fallides**.
- **Repetició a portada volguda** (Joan, 22/12): el post nou també surt a les 3 targetes del bloc de blog; aviat quedarà fora i no cal excloure'l.
- **Icones pròpies de cada app** (22/12, 10:35) — fora les icones genèriques (◐ ◷ ◎): ara cada targeta i cada secció del post fan servir **la icona de l'app**, descarregada dels seus webs a `static/images/utilitats/`: `positivador.svg` (de `positivador.linuxbcn.com/icon.svg`), `rellotge-laboratori.png` (de `112books.github.io/rellotge-laboratori/icones/icona-192.png`, 192 px) i `estenop.svg` (de `estenop.linuxbcn.com/icon.svg`). Al bloc de portada es renderitzen amb `<img class="utilitat-tile__icon" width="32" height="32" loading="lazy">` (camp nou `icona` de `data/utilitats.yaml`); al post van **a l'esquerra del títol** de cada secció amb HTML inline al Markdown (`## <img class="post-ico" src="…" alt="" width="28" height="28"> Positivador {#positivador}`, CSS `.post-ico` amb mida `1.15em`). Així queda clar que són apps i no cursos.
- **Text de col·laboració** (Joan, 22/12): el bloc «Utilitats» diu ara **«amb la col·laboració de LinuxBCN»** (i també el post i el bloc de `/espais/#aplicacions`, als tres idiomes).
- **Verificat** (icones): `hugo --minify` net (CA 552 / ES 450 / EN 460); navegador headless sobre `hugo server`: les tres icones carreguen (32×32 a la portada, 35×35 dins dels títols del post), els `<h2>` conserven les àncores `#positivador` / `#rellotge-de-laboratori` / `#estenop`, **0 errors de consola i 0 peticions fallides**.

### 2026-12-22 (tarda) — Muntat l'apartat «Aplicacions útils» a Espais (CA/ES/EN)

- **Subsecció nova a la pàgina d'Espais**: `## Aplicacions útils {#aplicacions}` (ES *Aplicaciones útiles* · EN *Handy apps*), **entre «La biblioteca» i «Com arribar-hi»**, a `content/{ca,es,en}/espais/_index.md`. Un paràgraf curt («Hem desenvolupat amb LinuxBCN unes quantes eines web per a les tasques del laboratori i la fotografia estenopeica. Són gratuïtes, funcionen al navegador i no cal instal·lar res.») i una llista de tres enllaços:
  - **Positivador** (veure els negatius en positiu amb la càmera del mòbil) · **Rellotge de laboratori** (rellotge de cambra fosca amb llum vermella, amb els temps de revelat ja posats) · **Estenop** (calculadora d'exposició per a estenopeiques, «encara en desenvolupament»).
- **Enllaços per idioma**: cada versió apunta a la pàgina de LinuxBCN del seu idioma — `/ca/`, `/es/` i `/en/` `/projectes/...` (comprovats a 200 els nou: tres apps × tres idiomes, més les portades `/ca/`, `/es/`, `/en/`).
- **Verificat**: `hugo --minify` net (CA 545 / ES 441 / EN 449); amb navegador headless sobre `hugo server`: la secció surt a `/espais/`, `/es/espais/` i `/en/espais/`, amb l'àncora `#aplicacions`, el paràgraf i la llista de tres enllaços, **0 errors de consola i 0 peticions fallides**. No s'ha tocat `description` ni el `title` de la pàgina.
- **Pendent donat per fet** a `CLAUDE.md` (*Pendent / Properes sessions* → «Secció de webapps de laboratori i estenopeica — FET el 2026-12-22»).

### 2026-12-22 — Apuntat (sense fer): apartat «Aplicacions útils» amb les webapps de laboratori i estenopeica

- **Pendent nou a `CLAUDE.md`** (*Pendent / Properes sessions* → «Secció de webapps de laboratori i estenopeica»): **fer un apartat amb les webapps desenvolupades amb LinuxBCN.com** per a les tasques de laboratori i la fotografia estenopèica. **Només apuntat el 2026-12-22, sense començar.**
- **Webapps** (pàgines comprovades el 2026-12-22): **Positivador** `https://linuxbcn.com/ca/projectes/app-positivador/` (200; invertir negatius en temps real; ja té post al blog `content/ca/blog/positivador-app.md`) · **Rellotge de laboratori** `https://linuxbcn.com/ca/projectes/rellotge-laboratori/` (el 22/12 al matí feia 404 — **ja publicat el mateix dia**, vegeu més avall) · **Estenop** `https://linuxbcn.com/ca/projectes/app-estenop/` (200; calculadora d'exposició pinhole, «en desenvolupament» a la seva pàgina).
- **Candidat de Joan per a la ubicació (2026-12-22): a sota de la pàgina d'Espais (`/espais/`), una subsecció «Aplicacions útils»** — encaixa amb el to de la pàgina, que ja llista equipament (fotòmetres, mesuradors de pH, termòmetres…). Lloc natural: després de «La biblioteca» i abans de «Com arribar-hi» (`content/{ca,es,en}/espais/_index.md`). Per decidir: text amb enllaços o targetes amb imatge, i fer-ho en **CA/ES/EN**.
- **Alternatives:** pàgina pròpia tipus `/apps/`, secció de `/laboratori-fotografic-barcelona/`, bloc a la portada o la fitxa de `fotografia-estenopeica`.
- **Sincronització i tancament (22/12, 01:37–01:45)** — commit `acb9f2bd3` a `develop` (només `CLAUDE.md`: `MEMORY.md` és `.gitignore` i queda local), merge `--no-ff` a `main` → `34e903636`, push i **Deploy → Producció `50936773972` verd al primer intent**. En directe a 200: `/`, `/espais/`, `/en/espais/` i `/tallers/`. **Cap canvi de contingut al web**: tot el del dia és documentació.
- **Segon push (la nota de tancament) — *Setup SSH* un altre cop** — `36e7d5e32` a `develop` i merge a `main` → `e4f56a657`; el **Deploy → Producció `50937219199` va fallar a *Setup SSH*** (el mateix símptoma transitori del 16, 20 i 21/12; el build de Hugo passava). **Re-run de l'intent fallit** (`gh run rerun 50937219199 --failed`) → **verd a l'intent #2**. Comprovat en directe a 200: `/`, `/espais/`, `/en/espais/`, `/tallers/` i `/regala/`. **Pauta:** re-run de l'intent fallit, no cal re-llançar res.
- **Control horari** — `.taques/llumatics/2026-12-22.md` i `.taques-central/2026-12-22.md`: **3 tasques, ~0,75 h** (apuntar el pendent 15 min · tancament i sincronització 20 min · re-run del deploy 10 min).
- **Tercer push (aquesta nota) — *Setup SSH* sí** — `0355eb0fb` a `develop`, merge a `main` → `ebe702cd9`; **Deploy → Producció `50937857883` verd al primer intent**.
- **Rellotge de laboratori JA ÉS EN LÍNIA (22/12, 07:10)** — Joan avisa que la pàgina ja existeix (el matí del 22/12). Comprovat a 200: `https://linuxbcn.com/ca/projectes/rellotge-laboratori/`, *«Rellotge de laboratori: rellotge de cambra fosca amb llum vermella»* — només negre i vermell, lluminositat fins al 15 %, xifres de fins a 200 px, temps típics a 20 °C (RC 1 min, fibra 3 min…), funciona sense internet i també en iPads vells, **programari lliure**; l'app és a `https://112books.github.io/rellotge-laboratori`. Actualitzat el pendent: **les tres webapps ja són vives**, així que el bloc «Aplicacions útils» es pot muntar quan es vulgui.
- **Estat final del dia (22/12)** — `origin/develop` = `origin/main` al darrer commit de tancament (merge a `main`, deploy verd), arbre net, cap run pendent ni fallida; el pendent de l'apartat «Aplicacions útils» queda obert i apuntat.

### 2026-12-21 — Sessió del positivat feta: material lliurat a Leo amb l'enllaç de la ressenya de Google

- **Sessió del 21/12 (17–20 h) feta** — Leo (Lleonard Avalos) + Sara López, 194 € cobrats per Bizum el 15/12. Fila de `docs/control-cursos.md` marcada **Fet**.
- **Correu de lliurament ENVIAT el 2026-12-21** (amb els dos PDF adjunts) — `docs/correu/2026-12-21-leo-positivat-material-lliurament.md`: dona la documentació **després** del curs, com mana la regla de `CLAUDE.md`, amb (1) l'enllaç de la pàgina privada `/tallers/introduccio-al-positivat/privat/` (nom + correu → confirmació → doc amb el nom), (2) els dos PDF nominals adjunts i (3) l'enllaç de la **ressenya de Google** `https://g.page/r/CRWgnPBp1N1uEBM/review` (mateix valor que `googleReviewURL` de `hugo.toml`).
- **PDFs nominals** — `pdf/alumnes/2026-12-21/leo-positivat-ca.pdf` i `…/sara-lopez-positivat-ca.pdf` (8 p. cadascun, «Preparat per a: …»), generats amb `python3 scripts/generate-doc-pdf.py introduccio-al-positivat --lang ca --name "…" --out <tmp>` i renomenats; la carpeta `pdf/` és local i a `.gitignore`.
- **Superat l'esborrany del 15/12** (`docs/correu/2026-12-15-leo-positivat-resposta-nom.md`): el correu de lliurament ja dona Sara López per apuntada i el «sense factura» per confirmat. Seguiment actualitzat als tres fitxers de correu de Leo i a `docs/control-cursos.md`.
- **Pendent** — res: el correu és enviat i `docs/control-cursos.md` ho recull (sessió **Fet**, lliurament **ENVIAT**). Si en Leo o la Sara deixen una ressenya a Google i se'n vol publicar alguna al web, va a `data/ressenyes.yaml` (mai inventar-ne).
- **Sincronització develop → main (21/12, 22:22)** — `main` estava un commit enrere: li faltaven `32da5aa27` (*«treu del repo els secrets de llumatics»*, token de GoatCounter i contrasenya d'admin, d'una sessió paral·lela), `71bcf1c54` i `706625a98` (lliurament del positivat). Fusionat amb `--no-ff` → `43559bd1d`, push a `main` i `develop` alineats al mateix commit.
- **Deploy → Producció `50902307344` verd al primer intent** (25 s; *Setup SSH* i *Deploy via rsync* inclosos). En directe a 200: `/`, `/tallers/`, `/tallers/introduccio-al-positivat/` i `/privat/`, `/agenda/`, `/regala/` i `/en/regala/`.
- **⚠️ Nota dels secrets** — el workflow exclou `admin/` i `form-handler.php` del rsync: el canvi de `static/admin/*.php` (`32da5aa27`) **no arriba sol al VPS** (ha de pujar-se a mà; el codi antic, amb els secrets en línia, continua funcionant-hi). Els secrets viuen a `/home/llumatics/.llumatics-secrets.php` (600), fora del repo i del webroot.
- **Altra vegada *Setup SSH* (21/12, 22:24)** — el segon push del dia (la nota d'aquesta mateixa sincronització, run `50902657536`) va **fallar a *Setup SSH*** amb el mateix símptoma transitori del 16 i del 20/12. **Re-run de l'intent fallit** (`gh run rerun <id> --failed`) → **verd en 20 s**. Cap altre canvi: el deploy anterior (`50902307344`) ja havia deixat el web bé. `gh run view <id>` diu quina passa ha petat; el web continua a 200 mentre falla.
- **Verificació completa de producció (21/12, 22:35–22:42)** — auditades les tres capes, sense tocar res de producció:
  - **`admin/` ja era al VPS** — els 5 PHP i `index.html` són **idèntics** al repo (`sha1sum` coincident amb `git show HEAD`), pujats el 20/12 a les 21:05; `admin/config.php` és la instància (no és al repo, només l'`example`). Els secrets són a `/home/llumatics/.llumatics-secrets.php` (600, 473 B).
  - **`form-handler.php`** — només diferia un **comentari** («`; sense Brevo.`» a producció). Alineat el repo amb producció (ara els dos `0ebbdaaa85af`), sense tocar el VPS.
  - **Build vs VPS (rsync `-n --checksum`)** — cap `*deleting` (producció no té res orfe) i **cap diferència de contingut** tret del `<meta name=generator>` (local 0.166.0 vs CI 0.168.0). Els `static/docs/fitxes/pdf/sessio-*.pdf` no surten perquè són `.gitignore` locals, com pertoca.
  - **Endpoints** — `/admin/`, `index.html`, `vals.php`, `alumnes.php`, `impacte.php`, `subscriptors.php` a 200; `fetch-analytics.php` a **403 amb JSON** (el propi script, sense sessió: és el comportament esperat). `robots.txt`, `sitemap.xml`, `llms.txt`, `.well-known/security.txt` a 200.
  - **Hugo local alineat amb el CI (21/12, 23:42)** — la local era a 0.166.0 i el CI a 0.168.0. **Instal·lat el 0.168.0+extended oficial** a `~/bin/hugo-0.168.0` (symlink `~/bin/hugo`, que va davant d'`/opt/homebrew/bin` al `PATH`); el `.pkg` de macOS es va extreure amb `pkgutil --expand-full` (sense `sudo`). `brew upgrade hugo` **no** serveix: porta a 0.172.4 i tornaria a descasalar-se. El Hugo de Homebrew (0.166.0) queda instal·lat però amagat. Comprovat: `which hugo` → `/Users/joan/bin/hugo`, `hugo version` → `v0.168.0+extended`, build net (CA 545 / ES 441 / EN 449) i `<meta name=generator>` = `Hugo 0.168.0`.
- **Bug de taxonomies (21/12) — noms de tag no deterministes.** El `rsync --checksum` va destapar que `/tags/film-swap/` sortia com a *«Film Swap»* o *«Film-Swap»* segons la build: el terme s'escrivia de dues maneres al frontmatter (`"film swap"` al blog i `"film-swap"` a la fitxa del taller) i Hugo es quedava amb la grafia que arribava última. Igual amb `holga week` / `holga-week`. **Unificat** a la forma amb espai (`"film swap"` a `content/{ca,es,en}/tallers/film-swap/index.md` i `"holga week"` a `content/ca/tallers/holga-week-2027/index.md`; els `efemeride:` no s'han tocat). Ara dues builds seguides són **idèntiques byte a byte** (només ballen els `DTSTAMP` dels `.ics` i l'ordre del `sitemap`), i la build local 0.168.0 és **idèntica a producció** (0 fitxers amb contingut diferent al `rsync -n --checksum`, sense comptar els `sessio-*.pdf` gitignored i els `.ics`).
- **Tancament de sessió (21/12, 23:55)** — resum del dia: (1) material del positivat lliurat a Leo amb la ressenya de Google; (2) `main` sincronitzat i els secrets de la sessió paral·lela integrats; (3) auditoria de producció sense trobar res per pujar a mà; (4) Hugo local a 0.168.0 (= CI); (5) bug de taxonomies corregit i builds reproducibles. Pendent marcat: el del material («El material NO s'envia ara») passa a **[x] 2026-12-21** a la secció *Reserva del 21/12*. Log de la sessió a `MEMORY.md` (entrada nova del 2026-12-21).
- **Estat final del dia (21/12)** — `origin/develop` = `origin/main` = el commit del tancament (merge a `main`, deploy verd), arbre net, cap run pendent ni fallida. Control horari a `.taques/llumatics/2026-12-21.md` i `.taques-central/2026-12-21.md` (6 tasques, ~1 h 25 min).

### 2026-12-20 — Tancament de sessió: dues consultes respostes, avís antic del val-regal fora, Guinneol sense tocar

- **Dos correus de contacte resolts i enviats** (19/12): **Òscar Javierre** (vol regalar alguna cosa creativa a la seva noia; `docs/correu/2026-12-19-oscar-javierre-val-regal.md`) i **Adele Gussenhoven** (vol un **val-regal per a Guinneol**; `docs/correu/2026-12-19-adele-gussenhoven-guinneol-val-regal.md`). Tots dos amb les dades verificades al repo i el seguiment apuntat a `docs/control-cursos.md`.
- **Retirat l'avís antic del quiz del val-regal** (CA/ES/EN) — «El sistema de pagament en línia està en preparació… ho gestionem a mà en menys de 24 h» contradeia el PayPal que ja funciona. Commit `01a0c714f`; verificat en directe i amb navegador headless (vegeu l'entrada del 19/12 tarda).
- **Decisió: el val-regal es queda amb PayPal** (compra impulsiva); no s'ofereix Bizum ni transferència llevat que es demani.
- **Guinneol es deixa tal com és (2 h, 120 €)** — hauria de ser de 3 h (170 / 97 / 73 / 61 € amb la fórmula, com Caffenol), però no es canvia: Adele el vol regalar i quedaria lleig. Es va plantejar fer-ho en una setmana i **es descarta** (20/12): queda **sense tocar i sense data prevista**, amb la recepta del canvi anotada a `docs/control-cursos.md`.
- **No s'ha tocat** `static/admin/fetch-analytics.php` ni `static/admin/index.html`: són canvis locals d'una **sessió paral·lela** sobre el control de visites (KPI de mitjana per dia), i queden sense cometre.
- **Sincronització** — `develop` i `main` alineats amb GitHub (commit `e38987488`); deploys verds; arbre net. Control horari del 19–20/12 a `.taques/` i `.taques-central/`.
- **Incident del desplegament (20/12, 19:52–20:00)** — **Deploy → Producció `50665752207` va fallar dues vegades** al pas *Setup SSH* (`ssh-keyscan -H $VPS_HOST` surt amb codi 1; el build de Hugo sí que passava). És **transitori**, com el del 16/12: el tercer intent (re-run) va passar sencer, amb *Deploy via rsync* inclòs. El push va arrossegar també el commit de la sessió paral·lela `f6f8060fa` (*«el dashboard d'estadístiques sumava només les 100 pàgines principals»*, `static/admin/*`). **Nota:** `admin/` està exclòs del rsync del workflow, així que els canvis de `static/admin/` **no arriben al VPS pel desplegament**: s'han de pujar a mà. Comprovat en directe després del re-run: portada, `/en/regala/` i `/tallers/guinneol/` a 200.
- **Correu d'avís de GitHub (20/12, 20:19)** — arriba la notificació *«Deploy → Producció, Attempt #2: All jobs have failed»* de la run `50665752207`. És **endarrerida**: GitHub envia un correu per cada intent fallit, i aquell intent ja s'havia superat amb el #3 (18:57). El commit següent (`81f0e72cc`, la nota de l'incident) va desplegar **al primer intent** (run `50666547868`, success). Estat comprovat: cap run pendent ni fallida a `main`/`develop`, `origin/develop` = `origin/main` = `81f0e72cc` i el web a 200 sense l'avís antic. **Pauta si torna a sortir:** re-run de l'intent fallit; no cal re-llançar res més.

### 2026-12-19 (tarda) — Consulta d'Adele Gussenhoven (val-regal per a Guinneol) i fora l'avís antic del pagament en línia

- **Consulta rebuda** pel formulari (`Tipus: sol·licitar-taller`, taller «Guinneol: develop with Guinness», 1 alumne, idioma **en**) — **Adele Gussenhoven** (`danse.adele@gmail.com`) pregunta si pot **comprar el val-regal del taller des del web**.
- **Verificat** — el flux del val-regal funciona de cap a cap: `/en/regala/` (200) amb PayPal actiu i `POST /form-handler.php` → `vals.db` + correus. El quiz de 2 preguntes recomana tallers i el botó *Gift this workshop* **preomple taller i `preu_1`**. **Guinneol** surt a la branca *analogue photographer looking for a new challenge* → *making their own developer from scratch`* (amb `reveladors-artesanals` i `copies-beers-developer`), a **120 €** per a 1 persona.
- **Resposta enviada el 2026-12-19** (EN) — `docs/correu/2026-12-19-adele-gussenhoven-guinneol-val-regal.md`: com es compra el val (import des de 20 €, imprimible, 6 mesos, el destinatari tria taller i data), la branca del quiz per arribar a Guinneol, els preus (120 / 68 / 51 / 43 €) i que el taller és 2 h, sota demanda i de nivell intermedi.
- **Avís antic retirat del quiz del val-regal** (CA/ES/EN) — el resultat del quiz mostrava *«El sistema de pagament en línia està en preparació… ho gestionem a mà en menys de 24 h»*, que contradeia el PayPal que ja funciona: fora el bloc `.gift-wip-notice` de `themes/llumatics/assets/js/main.js`, el seu CSS a `main.css`, les 3 claus `gift_quiz_wip_*` dels tres `i18n` i l'URL `gift_quiz_wip_link_url` de `partials/js-i18n.html`.
- **Verificat** — `hugo --minify` net (CA 545 / ES 441 / EN 449); cap rastre del text antic al `public/`; recorregut del quiz en navegador headless a `/regala/` i `/en/regala/`: surt la targeta de Guinneol (`Des de 120€ per persona` / `Guinneol: develop with Guinness`), **0** `.gift-wip-notice`, el botó obre el formulari amb el taller i l'import preomplerts (120) i cap error de consola ni petició fallida.
- **Pendent apuntat (Joan, 19/12) — Guinneol hauria de ser de 3 h, no de 2 h.** No es canvia ara perquè Adele el vol regalar i quedaria estrany canviar durada i preu després d'haver-li dit 2 h i 120 €. Quan es faci: `durada_hores: 3` a les tres fitxes (`content/{ca,es,en}/tallers/guinneol/index.md`; el cos no diu cap durada) i preus nous per fórmula (3 × 50 + 20 = 170 € → **170 / 97 / 73 / 61 €**), com Caffenol o Revelar color com si fos B/N. Caldrà decidir també què es fa amb un val de 120 € ja emès. Anotat a `docs/control-cursos.md`.

### 2026-12-19 — Consulta web d'Òscar Javierre: regal creatiu (val-regal i Film Swap)

- **Consulta rebuda** pel formulari de contacte (`Tipus: consulta-general`, idioma ca, 1 alumne) — **Òscar Javierre** (`oscar.javierre@gmail.com`) vol **regalar** a la seva noia alguna cosa «especial, creativa»: ella fa molt bones fotos amb l'iPhone (mirada, color, intenció) i fa temps va fer coses d'analògica. No vol un curs convencional.
- **Resposta enviada el 2026-12-19** — `docs/correu/2026-12-19-oscar-javierre-val-regal.md`: s'aclareix d'entrada que **Llumàtics no fa formació de mòbil ni digital** (reconduït a «mirada» + processos), i després es donen (1) el **val-regal** de `/regala/` (mínim 20 €, 6 mesos, imprimible, ella tria taller i data, quiz de 4 preguntes) i (2) cinc blocs de propostes: **Film Swap** (16/01/2027, 50 € + material A 10 € / B 30 €, 8 places, **cal càmera pròpia de 35 mm**), processos sense càmera (fotogrames amb cianotípia 120 € · cianotípia 420 € · fotografia estenopeica 220 €), laboratori com a joc (caffenol 170 € · wineol/guinneol 120 €), mirada (tutoria 120 € · retrat amb Holga 220 €) i **Retrat en gran format** (30/01/2027, 55 €, 10 places, Cameras & Films).
- **Matís de preus explicat al correu** — els tallers de 4 h **per a una sola persona són 220 €** (privats, sota demanda); els barats (50–55 €) són els col·lectius amb data publicada. Gairebé tot funciona sota demanda, i per això el val-regal hi encaixa.
- **Decisió de Joan (19/12)** — el **val-regal es queda amb PayPal** a `/regala/` (compra impulsiva); no s'ofereix Bizum ni transferència llevat que ho demani.
- **Pendent** — resposta d'Òscar; si compra un val, comprovar l'alta a `/admin/vals.php` i apuntar-la a `docs/control-cursos.md` (secció «Vals-regal»).

### 2026-12-17 — Search Console: dades estructurades de l'Event completes

- **Avís de Search Console (4 problemes no greus a «Dades estructurades de Esdeveniments»)** — faltaven `performer`, `offers.validFrom`, `endDate` i `image` a les 96 pàgines d'agenda (CA/ES/EN). Tots quatre s'omplen ara a `themes/llumatics/layouts/partials/head.html` amb dades que ja eren al repositori:
  - **`image`** — la portada de la fitxa del taller de `course_ref` (totes les entrades en resolen una); si no n'hi hagués, `defaultOgImage`.
  - **`performer`** — la Person del `@graph` (Joan Linux Martínez), amb el nom en línia perquè el validador no hagi de resoldre la referència entre dos blocs JSON-LD. `.Params.performer` el sobreescriu si un taller el porta un altre docent.
  - **`endDate`** — `time_end`; si falta, `time_start` + `duration`; si l'entrada no porta hores (les 68 antigues), **data sola** a `startDate` i `endDate`, que és el que demana Google quan l'hora no es coneix. Les dates amb hora surten amb fus horari `Europe/Madrid` (`time.AsTime … "Europe/Madrid"`), com recomana Google.
  - **`offers.validFrom`** — `.Params.valid_from` nou: data d'obertura de reserves. **Retroactiu** a les 25 entrades amb `price` (data en què el fitxer es va afegir al repo, treta de `git log --diff-filter=A`: 2026-12-15 per al film swap, 2026-11-05 per a les postals, etc.).
- **De pas, tres millores del mateix schema** — (1) el lloc extern **Cameras & Films** porta adreça (carrer d'en Rosic 3, 08001 Barcelona) i els llocs genèrics (Festival de Blues) la ciutat, perquè Google exigeix `location.address`; (2) les entrades antigues sense `description` fan servir el **lead** de la fitxa del taller, i la descripció ja no arrenca amb el nom de l'organitzador; (3) `eventStatus` passa a `EventCancelled` amb `status: cancelled`, i l'isPast mira l'hora de fi quan n'hi ha.
- **Bug menor corregit** — les agendes ES/EN `revelat-bn-cameras-films-maig-2026.md` no portaven `date` i es quedaven sense cap schema; afegit el camp i, a la plantilla, `date_start` com a reserva.
- **Verificat** — `hugo --minify` net (CA 545 / ES 441 / EN 449); 96 pàgines d'agenda amb `Event` complet (script de comprovació: cap camp a faltar, formats ISO i imatges absolutes) i 0 errors de parseig als 1.054 HTML del lloc (Course 102, FAQPage 97, Event 96, BlogPosting 91, Product 3).
- **Comprovació en directe (17/12, migdia)** — el panell de Search Console encara ensenyava **4 problemes / 3 elements** amb la validació **«No iniciat»**: és la dada del rastreig **anterior** al desplegament (la gràfica arriba fins al 6/12). Crawl de totes les pàgines publicades: **96/96** amb `performer`, `image`, `endDate` i `validFrom` quan hi ha `offers`; les 28 URL d'agenda del `sitemap.xml` també netes; els slugs antics `iniciacio-revelat-2026-10-31` (CA/ES/EN) fan 301 a la data nova. L'`Event` només s'emet des de `head.html`: no hi ha cap altra font.
- **Validacions iniciades** (Joan, 17/12/26) — les quatre alhora (**performer**, **validFrom**, **endDate**, **image**), estat *«Validació iniciada»*. Google re-rastrejarà les URL; el recompte hauria de caure a 0 en uns quants dies. Si alguna validació surt fallida, cal mirar la URL concreta que marqui.

### 2026-12-16 — Pop-up del Film Swap, política de devolució (opció A) i PayPal fora del manual

- **Política de devolució decidida (opció A) a la FAQ** — `content/{ca,es,en}/contacte/index.md`, entrada `#cancelacio`: **≥72 h** → devolució íntegra o canvi de data (el que prefereixi l'alumne); **24–72 h** → canvi de data gratuït un cop, o retorn del **50 %**; **<24 h o no-show** → res; **si cancel·lem nosaltres** → íntegra o data nova; **força major** → cas per cas. Mateixa taula al manual `docs/manuals/operacions-pagaments.md` (secció 4). Abans la FAQ només parlava de canviar la data i no deia res de tornar diners.
- **Caducitat del val-regal a la FAQ** — «Els **vals-regal** es poden fer servir durant 6 mesos des de la compra» (CA/ES/EN), dins l'entrada de pagament (`#pagament`).
- **PayPal es queda al val-regal** (decisió de Joan): permet pagar de forma fàcil i al moment. Fora de les reserves (Bizum o transferència) i del manual de pagaments.

- **Pop-up `film-swap` activat** — `data/efemerides.yaml`: `actiu: true` amb la finestra **16 de desembre – 16 de gener de 2027**. La finestra s'havia obert el 9 de gener per error (el pop-up no sortia enlloc durant la difusió): ara comença el mateix 16/12, el dia d'activar-lo, i es tanca sola l'endemà del taller del 16/01. Imatge `/images/tallers/film-swap-2027.webp` i textos en **CA/ES/EN** (títol, subtítol «Dissabte 16 de gener · Llumàtics (Nau Bostik)», descripció, botó i pestanya).
- **PayPal fora del manual de pagaments** — `docs/manuals/operacions-pagaments.md`: la secció 1 passa a «Com cobrar: **Bizum o transferència**» (número de Bizum 687 836 757, IBAN a demanda, pagament per avançat i data límit, actualització de `control-cursos.md`), i la secció 4 «Reemborsaments» explica com tornar els diners per Bizum o transferència. Nota nova que deixa clar que PayPal es va retirar el 14/12 i que només queda viu al **val-regal**.
- **On és encara PayPal** — només al **val-regal** (`/regala/`): `gift.html` (botons + `onApprove`), `paypalClientID` de `hugo.toml`, la CSP de `static/.htaccess`, `form-handler.php` i `admin/vals.php` (camp `paypal_order`). Els plans de `docs/superpowers/` són històrics i es queden com eren.
- **Verificat** — `hugo --minify` net (CA 545 / ES 441 / EN 449); en directe, a `/contacte/`, `/es/contacte/` i `/en/contacte/` el text nou de cancel·lació, la caducitat dels vals i el JSON-LD `FAQPage` actualitzat; el pop-up del Film Swap surt a la portada dels tres idiomes i a `/tallers/film-swap/` amb la imatge `film-swap-2027.webp` i els textos de cada llengua.
- **Desplegat** — commits `bf2251d88` (pop-up + manual), `ff213d478` (política de devolució + val-regal) i `c2d5ffae4` (finestra del pop-up) a develop i main. Actions `49776003587`, `49780894361` i `49782678220` verdes; la del mig va **fallar al pas «Setup SSH»** (abans del rsync) i es va repetir.
- **Control horari** — `.taques/llumatics/2026-12-16.md` i `.taques-central/2026-12-16.md` (6 tasques, ~1h).
- **Difusió del Film Swap — feta** — **Instagram**, **Facebook de Llumàtics** i **naubostik.com** publicats el **2026-12-16** (a naubostik com a **esdeveniment d'entitat**, no com el post de promoció redactat). Amb el blog del 15/12, no queda res per publicar. Actualitzat `docs/social/2026-12-15-film-swap-difusio-pendent.md` (estat: FET).
- **Pendents marcats com a fets** — `docs/control-cursos.md`: política de devolució (decidida) i factura descartada; `CLAUDE.md`: acompanyant (Sara López) i detall de la reserva/correu (commit `e4493aa0b`).

### 2026-12-15 (tancament de sessió)

- **Film Swap Llumàtics, estat final del dia** — fitxa, agenda (3 trobades), blog i traduccions **publicats i en directe** a CA/ES/EN; 24 imatges de galeria; portada `film-swap-2027.jpg`; preu 50 € + material (A 10 € · B 30 €); `preu_nota` estrenat a la plantilla del taller. Tot desplegat amb Actions verdes.
- **Solargrafia** — traslladada al cicle estiu → hivern de 2027 (instal·lació 21/06, recollida 21/12) i fitxa en esborrany, pendent de desenvolupar quan s'acosti la data.
- **Pendents que queden (apuntats, no fets)** — 1) **publicar** la difusió: Instagram, Facebook i naubostik.com (textos a `docs/social/2026-12-15-film-swap-instagram-naubostik.md`); 2) **coordinar el missatge amb l'anunci del repte de 112 Revelats**, encara no públic; 3) **activar el pop-up** `film-swap` de `data/efemerides.yaml` (finestra 9–16 de gener); 4) opcional: `estat: proxim` per a la insígnia de data; 5) opcional: material privat d'alumnes (`/tallers/film-swap/privat/`, ara `sense_doc: true`).
- **Avís enviar per Telegram** — `tgb send` amb el resum de pendents (projecte `llumatics`).
- **Resposta de Leo (sessió del 21/12) — 22:57** — l'acompanyant és **Sara López** i **no cal factura**. Actualitzats `docs/control-cursos.md` (fila de la sessió, nota i casella del pendent) i `docs/correu/2026-12-15-leo-positivat-pagament-confirmat.md` (seguiment). Queda **respondre-li breument** per confirmar el nom i que no cal factura, i l'accés al material abans del 21/12.
- **Esborrany de resposta a Leo** — `docs/correu/2026-12-15-leo-positivat-resposta-nom.md` (apuntat Sara López, sense factura, recordatori dels negatius i de l'hora); enllaçat des dels pendents de `docs/control-cursos.md` i del correu de confirmació. **Pendent d'enviar.**
- **Control horari** — `.taques/llumatics/2026-12-15.md` i `.taques-central/2026-12-15.md`: **22 tasques, 5,83 h**; el dia tanca amb `develop` i `main` sincronitzats i l'arbre net.

### 2026-12-15 (nit, cinquena ronda) — Textos de promoció per a Instagram i naubostik.com

- **Document nou** — `docs/social/2026-12-15-film-swap-instagram-naubostik.md`, amb els textos llestos per copiar: **peu del post d'Instagram** (sense emoticones; els primers 125 caràcters són «Film Swap Llumàtics: del 16 de gener al 20 de març de 2027, a Llumàtics (Nau Bostik).»), **versió curta per a stories** amb sticker d'enllaç, **seqüència suggerida del carrusel** (7 slides, amb la portada i les dobles de la galeria), el mateix text per a **Facebook** (amb la localitat), i el **post de naubostik.com** amb títol SEO («Film Swap Llumàtics: dobles exposicions a l'atzar a la Nau Bostik»), meta description de 144 caràcters, frase clau (`film swap Barcelona`), etiquetes i cos.
- **Ganxo triat** — la doble exposició a l'atzar i la confiança en l'altra persona; el lloc sempre **«Llumàtics (Nau Bostik)»**; sense emoticones i sense inventar URLs (només fitxa, blog i formulari).
- **Avisos al document** — cal **coordinar el missatge amb l'anunci del repte de 112 Revelats**, que encara no és públic.
- **Pendents actualitzats** — `docs/social/2026-12-15-film-swap-difusio-pendent.md` ara apunta als textos: queda només **publicar** (Instagram, Facebook i naubostik.com).
- **Control horari** — tasca 19 de `.taques/llumatics/2026-12-15.md`; el dia tanca amb 19 tasques i 5,32 h.

### 2026-12-15 (nit, quarta ronda) — Traduccions ES/EN del Film Swap

- **Fitxa ES/EN** — `content/es/tallers/film-swap/index.md` i `content/en/tallers/film-swap/index.md`: frontmatter complet (subtítol amb les dues dates, `sessions: 3`, `preu_nota` en cada idioma, `prerequisits`, `target`, `continua_aprenent`, **les 24 imatges** de la galeria) i el cos sencer traduït. `descripció` de 144 i 127 caràcters.
- **Agenda ES/EN** — `content/{es,en}/agenda/film-swap-2027-01-16.md`, `…-02-20.md` i `…-03-20.md` (3 h + 1 h + 1 h, 8 places, 50 €, `cta_label` «Inscríbeme» / «Book a place»).
- **Article de blog ES/EN** — `content/{es,en}/blog/film-swap-llumatics.md` amb títol, lead i descripció propis («Nuevo taller: Film Swap Llumàtics, dobles exposiciones al azar» / «New workshop: Film Swap Llumàtics, double exposures at random»), `course_ref: film-swap` i les mateixes 4 imatges.
- **Enllaços localitzats** — dins dels textos ES/EN: `/es/` i `/en/` per a la fitxa i el formulari de contacte, i **112revelats.112books.eu/es/** i **/en/** (comprovats a 200) en lloc de l'arrel.
- **Verificat i desplegat** — `hugo --minify` net; commit `c85b084b7` a develop i main; **Deploy → Producció** `49611745081` verda. En directe, 200 a `/es/tallers/film-swap/`, `/en/tallers/film-swap/`, `/es/blog/film-swap-llumatics/`, `/en/blog/film-swap-llumatics/` i a les agendes ES/EN; 24 imatges de galeria i nota del material en els dos idiomes.
- **Control horari** — tasca 18 de `.taques/llumatics/2026-12-15.md`; el dia tanca amb 18 tasques i 5,07 h.

### 2026-12-15 (nit, tercera ronda) — Article de blog del Film Swap

- **Entrada nova al blog** — `content/ca/blog/film-swap-llumatics.md`: **«Nou taller: Film Swap Llumàtics, dobles exposicions a l'atzar»** (`description` de 144 car., `date: 2026-12-15`, `tags` film swap / doble exposició / flash / fotografia analògica / 112 revelats, **`course_ref: "film-swap"`** — fa sortir la targeta del taller al cos). Publicada a `/blog/film-swap-llumatics/`.
- **Cos** — què és el film swap, la història de la doble exposició (l'accident de les primeres plaques, la fotografia d'esperits, **Man Ray** i **Lee Miller**, **Jerry Uelsmann**, **Duane Michals**, el *film swap* actual), «Com anirà» (les tres trobades), «Blanc i negre o color» (opcions A 10 € i B 30 €), «El repte de 112 Revelats», inscripcions i referències. Tots els enllaços verificats a 200 (Viquipèdia anglesa i 112revelats.112books.eu).
- **Imatges** — portada `static/images/blog/film-swap-llumatics.jpg` (+ `.webp`) **1200×800** a partir de la mateixa foto que la portada de la fitxa (Lca+ Foma 400@800), retallada a 3:2; **galeria de 3** (`film-swap-llumatics-1…3.jpg`, 1200×800) amb miniatures JPEG+WebP a `thumbs/`; `data/image_dimensions.yaml` amb +11 entrades.
- **Originals esborrats** — la carpeta `dobles/` (10 JPG) s'ha esborrat a petició de Joan; les còpies del web (galeria de la fitxa i blog) es queden com són.
- **Pendents de difusió actualitzats** — `docs/social/2026-12-15-film-swap-difusio-pendent.md`: l'entrada de blog queda marcada com a feta; queden **Instagram**, **Facebook** i **naubostik.com**.
- **Verificat i desplegat** — `hugo --minify` net; commit `ff4fb6d53` a develop i main; **Deploy → Producció** `49601734043` verda. En directe: `/blog/film-swap-llumatics/` 200 amb el títol, 3 elements de galeria, `film-swap-llumatics.webp` i la imatge de portada a 200; l'entrada surt a `/blog/`.
- **Control horari** — tasca 17 de `.taques/llumatics/2026-12-15.md`; el dia tanca amb 17 tasques i 4,73 h.

### 2026-12-15 (nit, segona ronda) — Film Swap: tres trobades, preu amb material i portada nova

- **Subtítol amb les dues dates i la ubicació** — passa a «Dissabte 16 de gener, 10–13 h · cloenda el 20 de març · **Llumàtics (Nau Bostik)**». Joan recorda que la ubicació és **Llumàtics** (dins la Nau Bostik), no «la Nau Bostik» a seques.
- **Format de tres trobades (3 h + 1 h + 1 h)** — `sessions: 3` i `durada_hores: 3`: **obertura** 16 de gener 10–13 h (teoria de les dobles + demostració amb **dos rodets en B/N** que es passen de mà en mà i es revelen a l'estaf per enviar-los per correu + repartiment de rodets); **intercanvi** 20 de febrer 11–12 h (els rodets es deixen a Llumàtics i el professor fa les **barreges anònimes**; cafè i conversa); **cloenda** 20 de març 11–12 h (entrega de rodets; opció A al taller d'iniciació al revelat o els revela Llumàtics; opció B al laboratori de confiança, resultats en pocs dies).
- **Agenda** — entrada nova `content/ca/agenda/film-swap-2027-02-20.md` (1 h) i `…-2027-03-20.md` reescrita com a cloenda d'1 h (11–12 h en lloc de 10–13 h).
- **Preu amb material (50 € + opció A/B)** — el bloc de la dreta mostra la taula de 50 € per persona i, a sota, la nota del material. Per això s'ha afegit a `themes/llumatics/layouts/tallers/single.html` el paràmetre opcional **`preu_nota`** (es renderitza amb `markdownify` després de la nota d'impostos; atenció: no ha de començar amb `+` perquè Markdown el converteix en llista). A la fitxa: «Material a part, segons l'opció: **A** 10 € (rodet de blanc i negre) — **B** 30 € (color, amb rodet, revelat i escaneig).»
- **Portada nova** — `static/images/tallers/film-swap-2027.jpg` (+ `.webp`, 1200×723) a partir de `dobles/2025-10-13- LCa+ - Foma400@800 - Varies - 0013.jpg`, triada per Joan. **Nom nou amb `2027`** perquè `.htaccess` cacheja les imatges 1 any. L'antiga portada (Swap006) passa a la galeria com a `film-swap-14.jpg`; `film-swap.jpg` i `film-swap.webp` s'esborren.
- **To suavitzat** — «No en deixem cap: … no podem tenir una càmera tant de temps» passa a «**No oferim préstec de càmeres**: el rodet queda dins la teva càmera durant setmanes», i `prerequisits` queda en «Cap. Cal portar una càmera analògica de 35 mm.»
- **Pla de formacions flash (§5.6)** — dates i format de les tres trobades, programa reescrit i nota de les imatges publicades (portada + 24 de galeria).
- **Verificat i desplegat** — `hugo --minify` net; commit `6ea2d6e16` a develop i main; **Deploy → Producció** `49595975939` verda. En directe a `llumatics.com/tallers/film-swap/`: 200 amb el subtítol nou, «Material a part, segons l'opció: A 10 € … B 30 € …», 24 elements de galeria, portada `film-swap-2027.jpg` i `.webp` a 200; `/agenda/` amb les tres trobades.
- **Control horari** — tasca 16 de `.taques/llumatics/2026-12-15.md`; el dia tanca amb 16 tasques i 4,57 h.

### 2026-12-15 (nit) — Revisió del taller del Film Swap amb Joan

- **Material en dues opcions (A/B), a part del preu** — el preu de 50 € per persona queda com a preu del taller (dues sessions de 3 h); el material es tria en el moment de la inscripció i en tots dos casos és **un rodet per participant**: **Opció A — blanc i negre: 10 €** (un rodet de B/N de 35 mm) i **Opció B — color: 30 €** (rodet Kodak Gold 15 € + revelat 15 € + escaneig). Total: 60 € (A) o 80 € (B). Fora el «50 € amb el rodet inclòs / 40 € si porten el seu». 
- **El revelat, en dues vies** — **A (B/N):** es revela al laboratori de Llumàtics; qui tria aquesta opció s'apunta al **taller d'iniciació al revelat** i el revela amb les seves mans. **B (color):** entrega dels rodets i es porten al **laboratori de confiança**; quan arriben, s'envien per **WeTransfer**.
- **La càmera l'han de portar** — fora el «si no en tens, te'n deixem una»: el rodet queda dins la càmera durant setmanes i no es deixen càmeres tant de temps. Corregit al cos i a `prerequisits`.
- **«Nau Bostik» sempre** — Joan ho recorda: **mai «Nau» a seques**. Canviat «a la Nau» → «a Llumàtics (Nau Bostik)» a la fitxa, i normalitzades les 14 ocurrències de «Nau» del pla de formacions flash (`docs/cursos-flash/llumatics-formacions-flash-efemerides.md`) i el títol de l'estenopeica a `data/formacions-flash.yaml` («Estenopeica a la Nau Bostik»). `grep` net a `content/`, `data/`, `i18n` i `hugo.toml`.
- **Enllaç a 112 Revelats** — el bloc del repte porta l'enllaç a **https://112revelats.112books.eu/** (visible com a text i com a enllaç).
- **Pla de formacions flash (§5.6)** — actualitzat amb el preu i les opcions A/B, les dues vies de revelat, la càmera obligatòria i l'estat (publicat).
- **Verificat i desplegat** — `hugo --minify` net; commit `78591b32b` a develop i main; **Deploy → Producció** `49587292858` verda. En directe a `llumatics.com/tallers/film-swap/`: 200 amb «Opció A — blanc i negre: 10 €», «Opció B — color: 30 €», «No en deixem cap» i l'enllaç a 112 Revelats; cap «Nau» solt.
- **13 fotografies més de dobles a la galeria (17:20)** — de la carpeta `dobles/` de l'arrel del projecte (LCA 120 CN100, Lca+ amb varis, Lca+ Foma 400@800, Diana F+ amb **Caffenol**, Lomography 1293 px, i 5 fotogrames més): `static/images/tallers/film-swap-12…24.jpg` a 1200 px el costat més llarg (la de la Diana es queda a 800, no s'amplia), q82 i sense EXIF; miniatures JPEG+WebP a `thumbs/` (26 fitxers nous) i `data/image_dimensions.yaml` (+39 entrades). La **galeria de la fitxa passa d'11 a 24 imatges**. Els originals de `dobles/` **no es versionen** i queden al disc.
- **Desplegat (17:28)** — commit `073431fc2` a develop i main; **Deploy → Producció** `49589691290` verda; en directe: 24 elements de galeria a `/tallers/film-swap/` i les imatges noves a 200.
- **Control horari** — tasques 14 i 15 de `.taques/llumatics/2026-12-15.md`; el dia tanca amb 15 tasques i 4,07 h.

### 2026-12-15 (vespre) — Solargrafia al solstici d'estiu de 2027 i fitxa del Film Swap lligada a 112 Revelats

- **Solargrafia — passa al cicle estiu → hivern de 2027.** Decisió de Joan: un mes d'exposició no dona cap arc de sol, i les llaunes col·locades el novembre de 2026 arribaran al juny amb **set mesos**, que és el material que dona sentit a la primera sessió. Dates noves: **instal·lació el dilluns 21 de juny de 2027** (ds 19 / dg 20 com a alternativa) i **recollida al solstici d'hivern, dimarts 21 de desembre de 2027**. Es mantenen el format de flash en dues sessions i la col·laboració amb **Jesús Joglar** (dues reunions fetes al desembre de 2026; hi ha llaunes preparades per col·locar).
- **Fitxa de la solargrafia** (`content/ca/tallers/solargrafia/index.md`) — data 2027-06-21, efemèride `solstici-estiu`, lead i cos capgirats («Del solstici d'estiu a l'hivern»).
- **`data/efemerides.yaml`** — finestra nova `solstici-estiu` (14–21 de juny de 2027, instal·lació) i `solstici-hivern` moguda al desembre de 2027 (recollida). Totes dues amb `actiu: false`.
- **`data/formacions-flash.yaml`** — la solargrafia passa al 21/06/2027 i es reordena després del col·lodió humit.
- **Film Swap Llumàtics — fitxa completa en `draft`** (abans només era el text d'`en-preparacio`): **dissabte 16 de gener de 2027, 10–13 h** (sessió d'obertura), intercanvi el **20 de febrer** i **revelat i resultats el 20 de març**. **4 parelles (8 persones)**, mínim 4, **50 € amb el rodet de B/N inclòs** (40 € si porten el seu): 6 h de taller → 320 € ÷ 8 = 40 € + rodet. Cos amb les històries de les dobles (l'accident, la fotografia d'esperits, Man Ray i Lee Miller, Uelsmann, Michals, el *film swap* actual), els trucs tècnics (subexposar 1–2 passos, marcar l'inici del rodet, deixar la cua fora, 35 mm i B/N) i el bloc **112 Revelats**.
- **Exercici col·lectiu a l'obertura** — abans de repartir els rodets es fan un parell de dobles entre tots amb **dos rodets col·lectius** que passen de mà en mà dins la mateixa sessió.
- **Lligam amb 112 Revelats** — el proper repte de 112 Revelats (gener de 2027) és el mateix film swap, obert a tot el món des de 112books; el taller de Llumàtics n'és el laboratori i les imatges es poden presentar al repte (amb opció de sortir al fotollibre col·lectiu). Els dos projectes es retroalimenten.
- **Entrades d'agenda** (en `draft`): `content/ca/agenda/film-swap-2027-01-16.md` i `…-2027-03-20.md`.
- **`docs/cursos-flash/llumatics-formacions-flash-efemerides.md`** — calendari (film swap al 16 de gener; solargrafia juny/desembre 2027), §5.5 (estat, dates, programa amb l'escaneig de solargrafies reals, text públic) i §5.6 (dates, 4 parelles, 50 €, lligam amb 112 Revelats, exercici col·lectiu). Taula de col·laboradors i pendent 10 actualitzats (Jesús Joglar: parlat).
- **Publicat a producció (15/12, a petició de Joan per repassar-ho en directe)** — la fitxa `film-swap` i les dues entrades d'agenda passen a `draft: false` amb `estat: en-preparacio`; la fitxa surt a `/tallers/`, a la portada, a `/agenda/` i al recomanador. Commit `85cbd0812` a develop i main; Actions **Deploy → Staging** `49521410368` i **Deploy → Producció** `49521430068`, totes dues verdes.
- **Imatges del Film Swap (15/12)** — 12 fotografies de `filmsuwap/` (Lomo LC-A, rodet 8459 — frames 004/006/013/021/030/031/034/040 — i 4 fotogrames 6731xx) passades a 1200 px i q82: **portada `static/images/tallers/film-swap.jpg`** (Swap006) i **galeria `film-swap-1…11.jpg`**; WebP de la portada (`film-swap.webp`), miniatures JPEG+WebP a `thumbs/` (22 fitxers) i `data/image_dimensions.yaml` actualitzat (+35 entrades). La carpeta `filmsuwap/` amb els originals **no es versiona** (queda al disc, fora del commit). La portada és provisional: bescanviar-la vol només copiar un altre fotograma com a `film-swap.jpg` i refer webp/thumbs.
- **Desplegat (15/12)** — commit `fb42591b0` a develop i main; Actions **Deploy → Staging** `49524321076` i **Deploy → Producció** `49524327788`, verdes. En directe: `film-swap.jpg` 200 (166 KB), `film-swap.webp` 200, galeria amb 11 elements a `/tallers/film-swap/` i miniatures 200.
- **Originals esborrats** — la carpeta `filmsuwap/` (12 JPG + `.DS_Store`) s'ha esborrat a petició de Joan un cop processades; no era versionada. Al web queden les còpies a 1200 px.
- **Pendent de difusió (apuntat, sense fer — Joan no té temps)** — **Instagram** (feed + stories), **Facebook**, **post a naubostik.com** i **entrada al blog de Llumàtics** del nou taller. Tot documentat amb les dades per copiar i el material gràfic a `docs/social/2026-12-15-film-swap-difusio-pendent.md`. Avís: el missatge cal coordinar-lo amb l'anunci del repte de 112 Revelats, que encara no és publicat.
- **Altres pendents** — traduccions ES/EN del film swap; obrir la finestra del pop-up `film-swap` (9–16 de gener) quan s'anunciï el repte de 112 Revelats; passar `estat` a `proxim` si es vol la insígnia de data.
- **Verificat** — `hugo --minify` net (CA 541 / ES 430 / EN 438 amb la fitxa i les agendes publicades); en directe a `llumatics.com`: `/tallers/film-swap/` 200 amb títol, subtítol, 50 €, 3 h, màx. 8, dates del 16 de gen i del 20 de març de 2027 i l'enllaç a 112 Revelats; el film swap surt a `/tallers/`, a `/agenda/` i a la portada.

### 2026-12-15 — Leo cobrat (Bizum), material del positivat revisat i traduït (CA/ES/EN)

- **Sessió del 21/12 (Leo, Introducció al positivat) — cobrada.** `docs/control-cursos.md`: la fila passa de *Pendent de pagament* a **Pagat** — **194 € per Bizum** (avís d'ingrés al 687 836 757 el 15/12 + captura del justificant enviada per Leo), dos dies abans del límit del 17/12. Plaça confirmada.
- **Correu de confirmació enviat** el 15/12: adreça de la Nau Bostik, **accés trucant o per WhatsApp al 687 836 757** en arribar (Joan baixa a buscar-los) i què cal portar (negatius de 35 mm). **No hi duu l'enllaç del material**: el material s'envia sempre **després** del curs — regla afegida a la secció *Material privat d'alumnes* d'aquest fitxer. Text, diferències i seguiment a `docs/correu/2026-12-15-leo-positivat-pagament-confirmat.md`.
- **Material d'*Introducció al positivat* revisat** — `content/ca/privat/introduccio-al-positivat-doc.md` (131 l.) reescrit amb les notes de Joan i els seus PDF de 2022: darkroom → **quarto fosc**, fora la menció al paper de color, Easel → **marginador** (+ portanegatius, manxa), paper **només RC** (la fibra, fora del taller), i seccions noves **posar el negatiu al portanegatius** (pols, emulsió, tot queda voltejat), **diafragma i enfocament** (obert del tot per enfocar, tancar dos punts, cada punt dobla el temps), **preparació dels productes màgics** (taula de cubetes, dilucions i temps, 20 °C) i **màscares i cremat** (abans *esquivat i cremada*), més **bibliografia** (Ansel Adams *The Negative* i *The Print*, Horenstein, Langford, Anchell, Rudman, fullets Ilford/Kodak).
- **Traduccions ES/EN** — `content/{es,en}/privat/introduccio-al-positivat-doc.md`, mateixes 11 seccions i rutes `/es/` i `/en/`: ES *cuarto oscuro*, *portanegativos*, *máscaras y quemado*; EN *the darkroom*, *easel*, *dodging and burning*.
- **PDFs** — `pdf/introduccio-al-positivat/introduccio-al-positivat-{ca,es,en}.pdf` (8 p. cadascun, sense nom d'alumne) amb `python3 scripts/generate-doc-pdf.py introduccio-al-positivat --lang all`. Calgué instal·lar **pango** amb Homebrew: WeasyPrint fallava per `libpango-1.0-0`.
- **Verificat** — `hugo --minify` net (CA 536 / ES 429 / EN 437); les tres pàgines privades amb els 11 encapçalaments; sumari dels PDFs correcte.
- **Control horari** — `.taques/llumatics/2026-12-15.md` i `.taques-central/2026-12-15.md` (7 tasques, ~2,08 h).

### 2026-12-14 — FAQ: pagament per avançat, àncores i arreglada la del FAQPage

- **Pagament per avançat a la FAQ** — `content/{ca,es,en}/contacte/index.md`: l'entrada «Com es fa el pagament?» ara diu «La plaça es reserva amb el **pagament per avançat**» (CA/ES/EN), que és el que es demana als correus de reserva. Segueix sent **transferència o Bizum**; PayPal queda fora de les opcions (comissió).
- **Àncores noves** — `id="pagament"` i `id="cancelacio"` als dos `<details>` de la FAQ, per poder-hi enllaçar directament (`/contacte/#pagament`, `/contacte/#cancelacio`) des dels correus de reserva.
- **Bug del JSON-LD FAQPage** — a 97 pàgines (contacte, /aprendre-a-revelar/, /laboratori-fotografic-barcelona/ i totes les fitxes amb FAQ) el `name` i el `text` de cada pregunta sortien literalment com `"60"`. Causa: `findRE` amb regex de grups de captura retorna el match sencer, i `index . 0` sobre una cadena dóna el codi del primer byte (`<` = 60). `head.html` passa a `findRESubmatch` i als índexs 1 i 2. Ara: 97 pàgines amb schema vàlid i 325 preguntes amb text real.
- **Sessió del 21/12 (Leo, Introducció al positivat)** — `docs/control-cursos.md`: fila a la taula (17:00–20:00, 2 places, 194 € = 97 € × 2, pendent de pagament), notes i tasques. Esborrany del correu de resposta a `docs/correu/2026-12-14-leo-positivat-21-desembre.md`. Horari corregit: l'11/12 se'ls havia ofert 17–19 h per error, la fitxa són 3 h i el preu en depèn.
- **Verificat** — `hugo --minify` net (CA 536 / ES 429 / EN 437); àncores i text nou als tres idiomes; cap FAQPage trencat.
- **Desplegat** — commit `5116f37d2` a develop i main; Action **Deploy → Producció** `49327618903`, verda. Verificat en directe: `/contacte/`, `/es/contacte/` i `/en/contacte/` a 200 amb `id=pagament`, `id=cancelacio`, el text nou i el FAQPage amb 12 preguntes; `/tallers/introduccio-al-positivat/` amb el schema arreglat (abans `"60"`) i portada a 200.
- **Correu enviat** (14/12, amb l'IBAN i el telèfon de Bizum) — estat i seguiment actualitzats a `docs/correu/2026-12-14-leo-positivat-21-desembre.md` i `docs/control-cursos.md` (commit `2ea3c1b7d`). Límit de cobrament: **dijous 17/12**; si no arriba, alliberar la data del 21.
- **Control horari** — `.taques/llumatics-web/2026-12-14.md` i `.taques-central/2026-12-14.md` (7 tasques, ~1h).

### 2026-11-22 (nit) — Tancament: documentació v2, guia, PDFs i sincronització

- **Documentació v2 del taller d'iniciació** — reescriptura completa a partir de la crítica (desalineació amb la fitxa, 37% de química enciclopèdica, manca d'exercicis i errors). Cos nou: agenda, per què l'argèntica, càmera i càrrega del carret, exposició, triangle, dins el carret, mesurar la llum, profunditat de camp i bokeh, focal, **composició**, sis exercicis, errors freqüents, què fer amb el carret, per continuar i xinxeta; apèndixs A–E (procés fotoquímic, formats, simuladors, bibliografia, glossari). **18 pàgines** de PDF.
- **Correccions de l'autor aplicades** — 36 fotos per carret (24 o 12 segons el rodet) a tot el document, comprovació d'encaix dels forats i de la roda de rebobinat amb la tapa tancada, «el rodet més polivalent», fora la taula de temps de la versió de l'alumne (viu a la guia). «Carret» i «rodet» s'usen indistintament.
- **Guia del professor** (NOU) — `docs/guies/fonaments-iniciacio-puntual-guia-professor-ca.md` i PDF de 5 pàgines; el script té `--kind guia` (sense sumari ni comiat, capçalera pròpia).
- **Publicat al web** — `/tallers/fonaments-iniciacio-puntual/privat/doc/` amb la v2, verificat 200 en directe.
- **Enviat al Telegram** de Joan — PDF nominal de l'alumna (18 p.) i guia de classe (5 p.), via `tgb`.
- **Incident i reparació** — `./scripts/deploy.sh` es va executar amb l'arbre local **31 commits enrere**: el `rsync --delete` va revertir contingut de producció (404 a les postals, butlletí de tornada). Detectat pel push rebutjat, reparat amb `git pull --rebase` (conflicte només a `CLAUDE.md`), push i Action de desplegament. Verificat: portada, postals CA/ES/EN, agenda i doc de fonaments a 200.
- **Xinxeta d'una pàgina** (NOU) — `docs/guies/fonaments-iniciacio-puntual-xinxeta-ca.md` i PDF d'**1 pàgina** per imprimir i tenir a la taula: temps per bloc amb el que no pot faltar, les tres escales, les cinc preguntes, l'ordre de decisions, senyals i material/tancament. Es genera amb `--kind xinxeta` (sense coberta, sumari ni comiat).
- **Control horari** — `.taques/llumatics/2026-11-22.md` i `.taques-central/2026-11-22.md` (7 tasques, ~9,7 h, durades estimades).
- **Traduccions ES/EN de la v2** (23/11) — `content/es/privat/fonaments-iniciacio-puntual-doc.md` i `content/en/privat/fonaments-iniciacio-puntual-doc.md` amb el cos complet (20 seccions, apèndixs inclosos) i les rutes enllaçades a les fitxes de cada idioma; les figures usen triangle-es.png i triangle-en.png. PDF de 19 pàgines a cada idioma, enviats per Telegram.
### 2026-11-17 (vespre) — Blog de les postals, fora el butlletí, traduccions i documentació

- **Entrada de blog publicada** — `content/ca/blog/postals-cianotipia-nadal.md` (CA, a producció): història de la tècnica —Herschel el 1842 i Anna Atkins amb *Photographs of British Algae*, enllaçat a l'exemplar digitalitzat del Metropolitan— i el desenvolupament del taller en sis passos (fórmula, sensibilització de les cartolines, composicions, insolació amb UV o sol, revelat en aigua) fins a «en pots fer tantes com vulguis a casa». Títol final: **«Nou taller per fer Postals (nadalenques o no) en cianotípia.»** Commits `a108ad51d` i `3a8157441`.
- **Fora el servei extern de butlletí** — esborrats `.github/workflows/newsletter-draft.yml` i `.github/scripts/newsletter_draft.py`: creaven un esborrany a cada push amb `BREVO_API_KEY`/`BREVO_LIST_ID` i fallaven sempre. `hugo.toml` ja no tenia cap param associat i no queda cap clau al repo.
- **Legal** — treta la fila del proveïdor de la taula de cookies a CA/ES/EN (`content/{ca,es,en}/cookies/index.md`). La política ja descrivia correctament que el web no genera cookies pròpies.
- **Codi** — `private.html`: el formulari passa a `private-doc-form` (abans `private-brevo-form`) i els comentaris deixen de parlar del servei; `confirmat.html`, `subscribe.php`, `mailer.php` i `form-handler.php` amb comentaris netejats; `README.md` amb la fila de newsletter correcta.
- **Docs** — `docs/manuals/crear-contingut.md` i `docs/manuals/correu-local.md` descriuen el flux local (subscribe.php + SQLite + MTA); el text del butlletí de les postals queda marcat **retirat** a `docs/social/2026-11-17-butlleti-postals-cianotipia.md`.
- **Traduccions ES/EN de l'entrada** — `content/{es,en}/blog/postals-cianotipia-nadal.md` amb títol i meta descripció propis (147 i 150 car.) i enllaços a les fitxes de cada idioma. Verificat que apareixen a `/es/blog/`, `/en/blog/` i a la portada.
- **Documentació d'alumnes de les postals** — porta `content/ca/privat/postals-cianotipia-nadal.md` i guia `…-doc.md` (1.150 paraules: fórmula A/B, sensibilització 10×15, taula de temps d'exposició, revelat, acabats, taula de problemes, seguretat del ferricianur). La fitxa CA passa a `sense_doc: false`; ES/EN el mantenen a `true` fins que hi hagi la doc traduïda. Fora del sitemap i amb `noindex`.
- **Formulari de contacte** — la llista de tallers només incloïa `estat: actiu`, així que els flash (`proxim`) no hi sortien i `?taller=slug` no preseleccionava res: ara inclou actiu i pròxim, afegeix una opció si el slug no és a la llista, mostra el preu fix als flash («— 55 €») i omple el camp Data amb la data del taller.
- **Butlletí retirat del web** — fora la banda del peu, el partial `newsletter.html`, la nota sota els botons dels tallers, el handler JS de `[data-subscribe-form]`, les 10 claus i18n (`newsletter_*`, `cta_newsletter_*`, `gracies_msg_newsletter`) i tot el CSS associat; `tallyFormNewsletter` i `tallyFormAvisa` fora de `hugo.toml`. Legal: tret el punt del butlletí de la privacitat i la fila de dades, i les mencions a cookies (CA/ES/EN). **«Avisa'm» no es toca**: va pel formulari local → `form-handler.php` → SQLite + MTA, sense cap servei extern.

### 2026-11-17 — L'agenda amaga les dates l'endemà i recupera l'historial

- **Regla temporal** — una sessió deixa de llistar-se **l'endemà** d'haver-se fet, no el mateix dia. Amb el filtre anterior (`date_start >= avui`) la sessió de l'11 de desembre desapareixia l'11 al matí; ara tot l'11 es veu i el 12 a les 00:01 ja no. Si l'entrada té `date_end`, mana la data de fi (sessions de més d'un dia).
- **`partials/agenda-list.html`** (nou) — la lògica (font canònica CA + traducció si existeix + tall temporal + properes i historial) viu en un sol lloc; l'usen `agenda/list.html` i `_default/list.html`, que abans la duplicaven.
- **Historial recuperat** — les 73 sessions passades tornen a ser visibles, plegades en un `<details>` i agrupades per any (2026 → 2018), amb el recompte al text («Ja hem fet 73 sessions…»). S'havia tret el 2026-11-05; torna plegat perquè no mengi la pàgina però es vegi l'activitat de l'escola.
- **Pàgina d'una data passada** — `agenda/single.html` aplica la mateixa regla: una data passada ja no ofereix «Inscriu-m'hi», sinó «Realitzat» + enllaç a la fitxa del taller.
- **Bug arreglat** — `site.GetPage "/ca/tallers/…"` a `agenda/single.html` no resolia mai (la ruta és relativa a l'idioma), així que el bloc «Taller relacionat» no sortia en cap idioma. Ara amb `/tallers/…`.
- **i18n** — `agenda_past_intro` i `agenda_past_summary` a CA/ES/EN; CSS nou per al bloc plegat (`.agenda-historic__summary`, `__intro`).
- **Verificat** — `hugo --minify` net (CA 529 / ES 424 / EN 430). Amb `--clock`: l'11 des a les 23:30 la sessió encara és a «Properes dates»; el 12 des a les 00:01 ja és a l'historial. CA/ES/EN amb textos propis i HTML sense desbalancejos.

### 2026-11-17 (tarda) — Subscriptors: el formulari desava newsletter=0

- **Bug** — els formularis de butlletí (partial `newsletter.html` i el peu) enviaven només `email`, `idioma` i el honeypot, sense el camp `newsletter`. `subscribe.php` el llegeix amb `!empty($_POST['newsletter'])`, així que **tothom que es donava d'alta al butlletí quedava desat amb `newsletter = 0`** i no es podia distingir dels alumnes que demanaven material. Afegit `<input type="hidden" name="newsletter" value="1">` als dos formularis.
- **Conseqüència pràctica** — la llista de butlletí viu a SQLite (`www/admin/vals.db` al VPS), no a cap servei extern, des del 2026-10-03. Per comptar-la: files amb `taller = ''` i `estat = 'confirmat'` (el flag no és fiable per a les altes anteriors a aquesta data).
- **Consulta ràpida (només lectura)** — `ssh llumatics@llumatics.com "sqlite3 -readonly www/admin/vals.db 'SELECT estat, COUNT(*) FROM subscribers GROUP BY estat;'"`
- **A 2026-11-17 hi ha 1 subscriptor confirmat** (alta del 18 d'octubre). El butlletí de difusió de les postals (`docs/social/2026-11-17-butlleti-postals-cianotipia.md`) no té sentit com a campanya: es resol amb un correu personal, i la difusió real és Instagram + el pop-up de portada.
- **Resolt al vespre** — l'Action `newsletter-draft.yml` i el seu script s'han **retirat del repo**: no queda cap servei extern de butlletí. El que queda per decidir és si el butlletí es manté o se suspèn (vegeu l'entrada de sota).


### 2026-11-05 — Pop-ups, agenda sense dates passades i nova data de «Retrat en gran format»

- **Pop-up de portada** — `castanyada` desactivat a `data/efemerides.yaml` (la finestra 9–31 oct ja havia passat). Activat el de **Nadal** (`nadal`, finestra **5 nov – 11 des**: es va obrir el mateix dia per començar la difusió i es tanca sol l'endemà del taller) amb la imatge `static/images/popup/cianotipia-nadal.webp` i textos en CA/ES/EN.
- **Guarda anti-404 al pop-up** — `partials/efemeride-popup.html` ara resol la pàgina destí (idioma actual o, si no, CA) i **només renderitza el pop-up si aquella pàgina existeix**. Si la fitxa enllaçada encara és un esborrany no es mostra res, en lloc d'un enllaç trencat. Verificat amb el fitxer en `draft` (cap pop-up) i sense (pop-up als tres idiomes amb fallback a CA).
- **`/agenda/` amaga les dates passades** — `layouts/agenda/list.html` i `layouts/_default/list.html` filtren automàticament per `date_start >= avui` i `status != past`; eliminada la secció «Tallers anteriors» (`agenda-historic`). Les pàgines antigues continuen publicades (URL i SEO), però ja no es llisten.
- **«Retrat en gran format» — 30 de gener de 2027 a Cameras & Films** — noves entrades `content/{ca,es,en}/agenda/retrat-gran-format-2027-01-30.md` (10–13 h, 55 €, 10 places, inscripció per C&F). Es propaga a la fitxa (amb enllaç .ics), a la portada i a `/agenda/` en les tres llengües.
- **Imatges noves del taller** — portada `retrat-gran-format-2027.jpg` (1600×2000) + 11 imatges de galeria (`-2027-1`…`-2027-11`, 1000×1250) a partir de l'àlbum de Google Photos indicat per Joan; `.webp` de la portada, miniatures `thumbs/` (JPEG+WebP 360 px) i `data/image_dimensions.yaml` regenerat. **Renombrades amb el sufix `2027`** perquè `.htaccess` cacheja les imatges 1 any i els navegadors no haurien vist la portada nova; el doc privat de l'alumne també apunta al nom nou.
- **Fitxa nova `postals-cianotipia-nadal`** — publicada en **CA/ES/EN** amb el pop-up: una sola sessió **divendres 11 de desembre, 18–21 h**, 3 h, **55 €** (preu pla; el flash de la Castanyada era 60 €), 4 places a la Nau Bostik, material inclòs. Entrada d'agenda `postals-cianotipia-nadal-2026-12-11.md` als tres idiomes amb `purchase_url` al formulari de contacte. `data/formacions-flash.yaml` actualitzat (11 des) i imatge `static/images/tallers/postals-cianotipia-nadal.*`.
- **Horari del taller de postals** — fixat a la **tarda, 18–21 h** (agenda, fitxes CA/ES/EN, ICS i pop-up). El «Retrat en gran format» del 30 de gener es manté al matí (10–13 h).
- **Verificat** — `hugo --minify` net (CA 529 / ES 424 / EN 430 pàgines); `/agenda/` només amb les dates futures; `calendar/retrat-gran-format-2027-01-30-ca.ics` 10:00–13:00 i `calendar/postals-cianotipia-nadal-2026-12-11-ca.ics` 18:00–21:00; pop-up de Nadal en directe als tres idiomes.

### 2026-10-26 — «Iniciació al revelat»: del 31 d'octubre al 7 de novembre

- **`content/{ca,es,en}/agenda/iniciacio-revelat-2026-11-07.md`** (renomenats des de `…-2026-10-31.md`) — la sessió amb Cameras & Films passa del **dissabte 31 d'octubre** al **dissabte 7 de novembre**, mateix horari (10–13 h), lloc (Cameras & Films) i preu (55 €, 10 places).
- **Explicació pública** — cos curt a la pàgina de l'entrada («Sessió ajornada» / «Sesión aplazada» / «Session rescheduled») que diu que s'ha mogut per la Castanyada i que l'hora i el lloc no canvien. Afegit un `description` propi (≤140 car.) perquè la meta no depengui del resum.
- **Propagació automàtica** — la fitxa `/tallers/iniciacio-revelat/` mostra «7 de nov. 2026», la portada i `/agenda/` la llistem a *Properes dates* en les tres llengües i es regenera el calendari `calendar/iniciacio-revelat-2026-11-07-*.ics`.
- **`static/.htaccess`** — 301 de `/agenda/iniciacio-revelat-2026-10-31/` (i variants `/es/`, `/en/`) a la data nova, perquè l'enllaç antic no doni 404.
- **Difusió a Instagram** — el mateix dia es va publicar el re-anunci de la data nova amb una captura de la fitxa: **comentari al post antic** del 31 d'octubre (perquè qui el torni a veure trobi la data bona), **post nou** amb el peu llarg i **stories** amb la versió curta. Els textos queden a `docs/social/2026-10-26-instagram-revelat-7-novembre.md` (sense emoticones, primers 125 caràcters amb data + taller, i les dades del taller per reutilitzar-les).
- **Sense tocar** — el taller flash de Castanyada («Fotografia d'esperits», 31 d'octubre, 19–22 h, Nau Bostik) i el pop-up d'efemèride es queden tal com eren.
### 2026-11-22 — Control de cursos + sessió d'Alejandra (val LLM-2026-0X2ZB)

- **`docs/control-cursos.md`** (NOU) — registre de sessions i vals: data, hora, taller, alumne, origen, codi, import i estat, amb notes per sessió i un esborrany del correu de lliurament. És la vista de conjunt; l'estat operatiu continua sent el panell (`/admin/vals.php`, `/admin/alumnes.php`).
- **Val `LLM-2026-0X2ZB`** (Alejandra Céspedes Antolin, `alejandracean@gmail.com`) — sessió **23/11/2026 10:00-14:00**, iniciació a la fotografia analògica. Marcat com a *bescanviat* a `www/admin/vals.db` del VPS (backup `vals.db.bak-20261122`) i alta a la waitlist de `revelat-bn` (id 11, estat espera). El correu del val és el del comprador, no el de l'alumna.
- **Còpia nominal de la documentació** — `pdf/alumnes/2026-11-23/alejandra-cespedes-iniciacio-ca.pdf` (13 pàgines, 1,2 MB), generada amb `--name` des del document publicat.
- **`scripts/generate-doc-pdf.py`** — correccions al nom de sortida (tornava a perdre el sufix d'idioma després d'afegir `--md`) i a `--out` relatiu; ara arrela a `ROOT` i no peta amb `relative_to`.
- **PHP 8.5.13** — pujat des de 8.1.34 al panell de Dinahosting el 22/11/2026. Verificat en directe: tots els endpoints 200 sense avisos, panells admin amb sessió i SQLite llegint bé (val i waitlist), `mail()` amb `llum_send_html()` = SEND_OK (correu de prova a info@llumatics.com, rebut) i cap deprecació a `apache.error.log`. El CLI de la shell continua a 7.0.33 (només afecta SSH/deploy).

### 2026-11-22 (vespre) — Documentació v2 de «fonaments» publicada + guia del professor

- **`content/ca/privat/fonaments-iniciacio-puntual-doc.md`** — substituït el cos pel de la v2 (l'esborrany era a `docs/esborranys/`): agenda de taller a l'obertura, càrrega del carret amb comprovació d'encaix i de la roda de rebobinat, latitud i gra, mesura de la llum amb compensació, profunditat de camp i bokeh, distància focal, **composició** (secció nova), sis exercicis, errors freqüents i xinxeta. Fora la taula de temps (viu a la guia). 36 fotos per carret (24 o 12 segons el rodet).
- **Durada 4 h, 18 pàgines** en PDF; ES/EN encara tenen la v1 — pendent de traduir.
- **Desplegat a producció** amb `./scripts/deploy.sh` (rsync directe al VPS, exit 23 conegut); verificat en directe: 200 a `/tallers/fonaments-iniciacio-puntual/privat/doc/` amb el contingut nou.
- **Guia del professor** (NOU) — `docs/guies/fonaments-iniciacio-puntual-guia-professor-ca.md` i PDF de 5 pàgines: material i revisió de càmeres, temps per bloc, demos, què vigilar, cinc preguntes i senyals d'alerta. Es genera amb `--kind guia` (sense sumari ni pàgina de comiat).
- **Còpia nominal** — `pdf/alumnes/2026-11-23/alejandra-cespedes-iniciacio-ca.pdf` (18 p., amb el nom a la coberta).
### 2026-11-22 — Documentació de «fonaments»: alts descriptius + PDF corporatiu

- **`content/{ca,es,en}/privat/fonaments-iniciacio-puntual-doc.md`** — les 8 figures (24 en total, 8 per idioma) tenien l'alt genèric «Descripció de la imatge». Reescrit amb una descripció real de cada figura (formats de pel·lícula, funcionament de la càmera, exposició, distància focal, triangle d'exposició, perspectiva, profunditat de camp), en els tres idiomes.
- **`.DS_Store`** — 43 fitxers escombrats del repo (ja eren a `.gitignore`), inclòs el de `static/images/docs/fonaments-iniciacio-puntual/`.
- **`scripts/generate-doc-pdf.py`** (NOU) — PDF A4 imprimible amb la imatge corporativa generat des del Markdown: coberta amb logotip i metadades del taller, sumari amb números de pàgina (`target-counter`), seccions i figures numerades, capçalera i peu correguts amb «Pàgina X de Y», i pàgina final amb contacte, ressenya i avís legal. Necessita `pandoc` + WeasyPrint i tria sol un intèrpret que pugui importar-lo.
- **Sortida local** — `pdf/fonaments-iniciacio-puntual/fonaments-iniciacio-puntual-{ca,es,en}.pdf` (13/13/12 pàgines, ~1,2 MB); `pdf/` afegit a `.gitignore` perquè no es desplegui (la documentació és nominal i va darrere del formulari).
- **Verificat** — cap text fora de marge (`pdftotext -bbox`), cap xoc entre capçalera esquerra i dreta a les tres llengües, 8 figures numerades 1–8 a cada idioma i logotip present a la coberta.
- **Pendent (no tocat)** — la fitxa ES/EN de `fonaments-iniciacio-puntual` porta `nivell: "Iniciació"` en català; el PDF el tradueix, però la fitxa web encara el mostra així. I `caffenol-doc.md` conserva 3 alts genèrics.

### 2026-10-18 — Search Console: «Fragments de producte» del val-regal

- **`themes/llumatics/layouts/partials/head.html`** — el JSON-LD `Product` de `/regala/` (CA/ES/EN) tenia un `AggregateOffer` amb només `lowPrice` i Search Console el marcava amb «Falta el camp highPrice» i «Falta el camp offerCount (a offers)». Afegits **`highPrice`**, **`offerCount`**, `itemCondition` i `url` de l'oferta.
- **Rang derivat de dades** — `lowPrice` = 20 € (el `min` del formulari i el text visible «Mínim 20 €»); `highPrice` = `preu_1` més alt dels tallers actius (620 €, el mateix preu que mostren les targetes «Des de X €» del quiz i que preomple el botó «Regala aquest taller»); `offerCount` = nombre de tallers actius amb preu (28). Si canvien els preus a les fitxes, el schema s'actualitza sol sense tocar la plantilla.
- **`aggregateRating` i `review`** — mai inventats. S'ha muntat la infraestructura de ressenyes reals: `data/ressenyes.yaml` + partial `ressenyes.html` (bloc visible a `/regala/` amb estrelles, text, autor, data i font) + càlcul de `aggregateRating`/`review` al JSON-LD a partir de les mateixes dades. Mentre el fitxer sigui buit no es renderitza el bloc ni s'emet cap valoració (verificat).
- **Verificat** — `hugo --minify` net; JSON-LD vàlid a les 3 llengües; `Product` només apareix a `/regala/`, `/es/regala/` i `/en/regala/`.
- **Desplegat** — `b086c4083` a `main` (Action `39114594571`, rsync al VPS) i a `develop` (Action `39114616372`, staging); verificat en directe a `llumatics.com/regala/`, `/es/regala/` i `/en/regala/` amb `lowPrice 20`, `highPrice 620` i `offerCount 28`. Pendent a Search Console: clicar **Valida la correcció** quan Google torni a rastrejar.
- **`data/gift_amounts.yaml`** — cap plantilla ni JS no el llegia (els imports surten del `preu_1` de cada taller); documentat al fitxer i a la secció *Vals-regal* de `CLAUDE.md`.

### 2026-10-12 — Blog Tarda Holga + traduccions + analítiques + fix dashboard campanyes

- **Post naubostik.com** — cos CA, títol SEO, meta description, frase clau i etiquetes Yoast per promocionar «Fotografia d'esperits» (31 oct).
- **`content/ca/blog/tarda-holga-nau-bostik.md`** — crònica de la Tarda Holga (8 oct): imatge Asta i Selma processada de 2500px → 1200×1187px JPEG+WebP, post escurçat amb links a Holga Wiki, Nau Bostik i blog pocallum. Publicat.
- **Traduccions ES/EN** — `tarda-holga-nau-bostik` i `fotografia-desperits-castanyada` creats i publicats en ES i EN.
- **Analítiques** — `fotografia-desperits` afegit a `$nous_slugs` a `fetch-analytics.php`; desplegat via scp. La campanya `?campaign=desperits&ref=naubostik` ja es captura automàticament.
- **Text Instagram** — text en català per al taller «Fotografia d'esperits», sense emoticones, per a un post d'una imatge.
- **Norma nova** — mai inventar URLs: si no es coneix la URL real, deixar el text sense link.
- **Fix dashboard campanyes** — `static/admin/index.html`: `renderCampaigns` reescrit per mostrar una barra per cada combinació `campanya · ref` (flat expansion), en lloc d'unir totes les refs en una sola barra. Deploy via scp.

### 2026-10-09 (vespre) — Entrada de blog i agenda del taller de Castanyada, en producció

- **`content/ca/blog/fotografia-desperits-castanyada.md`** (nou) — entrada CA de promoció de «Fotografia d'esperits»: títol *Fotografia d'esperits: com fer aparicions amb una càmera analògica*, `description` de 134 car., imatge principal `fotografia-desperits-1.jpg` + galeria amb les altres dues, `course_ref: fotografia-desperits` i secció **Referències** amb enllaços a *The Perfect Medium*, *The Apparitionists* i les Viquipèdies de *Spirit photography*, William H. Mumler i Mary Todd Lincoln.
- **`content/{ca,es,en}/agenda/fotografia-desperits-2026-10-31.md`** (nous) — 31 d'octubre, 19–22 h, Nau Bostik, 8 places, 60 €, CTA al formulari de contacte. Apareix a **Properes dates** de la portada i a `/agenda/` en els tres idiomes. El recomanador ja la llistava via `data/formacions-flash.yaml`.
- **Desplegament** — commits `5ab1bf3ed`, `69623b2b6` i `bf1cd1784` a `develop`; verificat a staging (Actions `37923014883`, `37923184062`, `37956846004`); `develop` → `main` (fast-forward) i producció (Action `37957093911`, rsync al VPS). Verificat en directe a `llumatics.com` (blog i agenda CA/ES/EN, 200 OK).
- **Butlletí** — l'Action **Crea esborrany de butlletí** (`37957094024`) ha detectat l'entrada nova i ha creat un esborrany a Brevo (no s'envia sol).
- **Pendent** — falta el **post d'Instagram** i el **post per a naubosti.com** del taller; la **documentació d'alumnes** continua en esborrany fins a revisió.

### 2026-10-09 — Visibilitat del proper flash «Fotografia d'esperits» + nota blog Holga Week

- **`content/ca/tallers/fotografia-desperits/index.md`** — fitxa publicada (de `draft: true` a pública, estat `proxim`): `seo_title`, subtitle amb data i horari, durada 3 h, 8 places, lloc, prerequisits i text públic basat en `docs/cursos-flash/llumatics-formacions-flash-efemerides.md`. Preu **60 €** amb un rodet de blanc i negre per alumne.
- **`data/efemerides.yaml`** — `castanyada` → `actiu: true`, `inici: 2026-10-09` (pop-up visible ja) i data/fi `2026-10-31`; `holga-week` → `actiu: false` (trobada del 8 oct). El pop-up apunta a `/tallers/fotografia-desperits/`.
- **`data/formacions-flash.yaml`** — `fotografia-desperits` a `2026-10-31`.
- **`themes/llumatics/layouts/partials/efemeride-popup.html`** — si la pàgina enllaçada no té traducció a l'idioma actual, el pop-up cau a la versió CA (evita 404 a ES/EN). Verificat en els tres idiomes.
- **Decisió** — data **dissabte 31 d'octubre de 2026** (el matí hi ha un altre taller; el flash es fa al vespre), horari **19–22 h** i preu fixat a **60 € amb 1 rodet de B/N per alumne**.
- **Convenció de nom** — afegida a *Normes per editar*: sempre **«Nau Bostik»** (o «la Nau Bostik»), **mai «Nau» a seques**. Normalitzades les 12 ocurrències de contingut (CA/ES/EN) i els textos de transport dels `i18n`.
- **Imatge i galeria** — 3 fotografies de retrats de terror afegides a `static/images/tallers/` (`fotografia-desperits.jpg` + `-1`/`-2`, 1200 px, JPEG+WebP) amb miniatures. Portada triada per Joan: **`fotografia-desperits-1.jpg`** (+ `.webp`); la resta, galeria; el pop-up fa servir `fotografia-desperits-1.webp`. Afegit a la fitxa que el **maquillatge i la caracterització van a càrrec de cada alumne**.
- **Traduccions** — fitxes **ES/EN** creades (`content/{es,en}/tallers/fotografia-desperits/index.md`) i pop-up traduït (títol, subtítol, descripció, botó i pestanya).
- **Documentació d'alumnes (esborrany, no publicada)** — `content/ca/privat/fotografia-desperits-doc.md` (layout `private-doc`, guia tècnica del taller) i la porta `content/ca/privat/fotografia-desperits.md`, tots dos `draft: true`. La fitxa manté `sense_doc: true` per no deixar cap enllaç trencat. Per publicar-los: `draft: false` als dos fitxers i `sense_doc: false` a la fitxa. **CA pendent de revisió a l'estudi.**

### 2026-10-08 — Imatge de capçalera de l'article «Fotografia analògica o química?»

- **`content/ca/blog/fotografia-analogica-o-quimica.md`** — afegit el camp `image` (el post no en tenia i mostrava el placeholder).
- **`static/images/blog/fotografia-analogica-o-quimica.jpg`** — optimitzada a partir de `quimica.jpg` (2500×1668, 2,5 MB) → **1200×800, 173 KB** (q82, stripped) + germà **`.webp`** (134 KB, cwebp q82).
- **`data/image_dimensions.yaml`** — regenerat amb `scripts/update-image-dimensions.py` (525 imatges; +253 entrades de miniatures/WebP que faltaven).

### 2026-10-08 (tarda) — Fix de les estadístiques del panell (`/admin/`)

- **Símptoma** — el panell mostrava zero. Causa: un `fetch-analytics.php` que va fallar havia sobreescrit `analytics-cache.json` amb una caché buida (`total=0`); els logs del servidor ho confirmen (caché de només 1.006 B després d'un «↻ actualitzar»).
- **`static/admin/fetch-analytics.php`** — `gc_fetch` amb **3 reintents** (backoff progressiu i espera de 3 s per a HTTP 429) i **guarda anti-zero**: si `hits` falla o el total surt 0 havent-hi caché prèvia >0, retorna 502 i **no sobreescriu** la caché.
- **Desplegat** al VPS via `scp` (els fitxers `admin/` no van pel rsync de producció), amb backup `fetch-analytics.php.bak-20261008`.
- **Nota d'inici de dades** — `static/admin/index.html`: el KPI «total» ara mostra «des de {data}» i una nota sota els KPIs informa que el seguiment de GoatCounter va començar el **2 de maig de 2026** (calculat dinàmicament de `hits_by_day`), perquè el total de «365 dies» no sembli anormalment baix.

### 2026-10-07 — Nou logotip rodó (disc gris clar, text al 72% de negre) a tota la web

- **`static/images/llumatics-logo.svg`** — instal·lat el nou logotip rodó (`Logo-llumatics-rodo.svg`): disc de diafragma **gris clar `#E6E6E6`** amb la paraula «Llumàtics» a **`#474747` (72% de negre)**. Substitueix el logo anterior a header, footer, 404, password-gate, val-regal, mapa de contacte i JSON-LD. Fills en atribut (no dins de `style`), perquè ImageMagick els rasteritzi correctament.
- **Assets derivats regenerats** des del nou SVG — correu `static/images/email/llumatics-logo.png` (240) + `@2x` (480), fons transparent; favicons `favicon.ico` (16/32/48), `favicon-16x16.png`, `favicon-32x32.png` i `apple-touch-icon.png` (180), fons blanc.
- **Cache-busting** — param `logoVersion = "20261007"` a `hugo.toml` i query `?v={{ site.Params.logoVersion }}` a totes les referències (logo + favicons). Calia perquè el navegador tenia el SVG antic cachejat 1 any (`max-age=31536000` a `.htaccess`). En canvis futurs del logo, bumpjar `logoVersion`. Al JSON-LD el valor s'injecta amb `printf` (dins d'un `dict` la interpolació no s'avalua).
- **Desplegat** — staging i producció (Actions `37682346941` i `37682687853`); verificat a `llumatics.com`.

### 2026-10-06 — Miniatures de galeria (rendiment) + campanyes GoatCounter al panell

- **Miniatures de galeria** — nou `scripts/generate-thumbs.py` (descobreix els blocs `images:` de tallers/blog CA/ES/EN sense arguments); 95 imatges miniaturitzades a `static/images/{tallers,blog,holga}/thumbs/` (JPEG+WebP 360px, q80). `tallers/single.html` i `blog/single.html` serveixen la miniatura amb `<picture>` i deixen la imatge gran al lightbox; CSS `.gallery__item picture { display: contents; }`. Galeries: 20,7 MB → 1,07 MB (WebP, ~19× menys).
- **Panell admin** — `fetch-analytics.php` afegeix la clau `gc_campaigns` (GoatCounter) amb l'origen (`?ref=`/`?utm_source=`) per campanya; secció nova a `index.html` (pestanya Pàgines) i a `impacte.php`.
- **Campanyes nau bostik** — verificat el tracking natiu de GoatCounter (`?campaign=` + `?ref=`) als enllaços de naubostik.com. Commits `e72488c1b`, `65dc2d9bb`, `3e68aab15`, `e1b97cfa3`.

### 2026-10-03 — Correu 100% local (MTA Dinahosting) + plantilla HTML, fora Brevo i web3forms

- **`static/mailer.php`** (nou) — plantilla corporativa (logo + peu) i enviament multipart/alternative amb `mail()` pel MTA local.
- **`static/form-handler.php`** — avís intern i confirmació d'«Avisa'm» pel MTA local; tipus nous `contacte` i correus del val-regal; anti-bot (origen + límit per IP) i sense duplicats. Ara versionat (sense credencials).
- **`static/subscribe.php`** (nou) — subscripció local (butlletí + material d'alumnes) amb doble opt-in a SQLite (`admin/vals.db`), confirmació i baixa.
- **Formularis** — `newsletter.html`, `footer.html`, `private.html` i `main.js` connectats a `subscribe.php`; `contacte/single.html` i `gift.html` a `form-handler.php`. Fora `web3forms`.
- **Admin** — `alumnes.php`, `vals.php` i `subscriptors.php` sense Brevo; `config.php` només amb `MAIL_*`.
- **Config/legal** — `hugo.toml`, `.htaccess`, `humans.txt` i privacitat/cookies (CA/ES/EN) sense Brevo ni web3forms.
- **Assets** — `static/images/email/llumatics-logo.png` (+ `@2x`), generat de l'SVG.
- **Peu legal en dos models** — `llum_legal_footer()` (CA/ES/EN): **transaccional** (responsable + drets + enllaç a la privacitat) i **comercial** (+ nom, **NIF** i domicili per LSSI + baixa). El comercial s'aplica al butlletí i als avisos de places; la resta, transaccional. L'idioma es propaga des de la subscripció, el val-regal i els formularis de butlletí.
- **Verificat** — flux `Avisa'm`, subscripció (alta/confirmació/baixa), contacte i val-regal en directe; commits `91740112` i `5de6ca7c`.

### 2026-10-03 (nit) — Guia de veu i terminologia aplicada + descripcions

- **Guia** — `docs/manuals/veu-terminologia-llumatics.md` (nova) + regla a *Normes per editar* (química al cos, analògica a `<title>`/`description`).
- **Portada (CA/ES/EN)** — títol/descripció segons la guia; lema «La fotografia com a procés i manera de mirar» + línia «Escola de fotografia química a la Nau Bostik, Barcelona».
- **`head.html`** — separador de títol `·` i `seo_title` literal (sense sufix automàtic).
- **Fitxes** — `seo_title` «· Taller de fotografia analògica · Llumàtics» a 93 fitxes; **descripcions reescrites** (55 amb la paraula de cerca + 14 escurçades, totes ≤155) segons la guia.
- **Blog** — article CA «Fotografia analògica o química? Per què a Llumàtics diem química».
- **Verificat** — build net i desplegat (`cf675332`).

### 2026-10-03 (nit) — SEO competidors, landing i logo

- **Anàlisi competidors** — La Perversa (mateix complex, ES-only, on-page feble) i Fotoespai (Sant Andreu, CA-only, sense hreflang ni Course/FAQPage). Informes via subagents.
- **301** — slugs legacy en castellà a l'arrel i `/es/` que donaven 404 (`04-10-2025-taller-de-revelado…`, `taller-de-iniciacion-a-la-fotografia[-2]`).
- **Nova landing** `/laboratori-fotografic-barcelona/` (CA, FAQPage) + enllaços interns des de `/espais/` i `/aprendre-a-revelar/` i a `llms.txt`.
- **Títols** — portada i `/tallers/` amb «fotografia analògica a Barcelona»; `revelat-bn` amb `seo_title` (nou suport a `head.html`).
- **Terminologia** — «fotografia química» → «fotografia analògica» (el terme més cercat).
- **Logo** — tret «Fotoespai» de `llumatics-logo.svg` (queda només «Llumàtics»).
- **Pendent** — verificar sitemaps a Google Search Console i Bing Webmaster Tools.

### 2026-10-03 (nit)
**WebP de les imatges principals**

- **`picture.html`** (NOU) — partial que renderitza `<picture>` amb `<source type="image/webp">` + fallback a l'original. El `<source>` només s'emet si el `.webp` germà existeix a `static/` (`fileExists`), així que si falta una imatge el lloc degrada sol.
- **Plantilles** — `tallers/single.html`, `blog/single.html` i `_default/single.html` fan servir el partial per a la imatge principal (es conserven `width`/`height`, `alt`, `loading`, `fetchpriority` i l'estil inline).
- **Preload LCP** — `head.html` apunta al `.webp` (amb `type="image/webp"`) quan existeix; si no, manté l'original sense `type`.
- **Assets** — `scripts/generate-webp.py` genera 58 `.webp` (q82) per a les imatges principals; ~6,1 MB afegits.
- **Verificat** — build net; 168 pàgines amb `<picture>` i 202 amb `<source>`/preload WebP; CSS intacte (selectors descendents). Les 3 referències sense JPEG són contingut `draft: true`.

### 2026-10-03
**Correu del val-regal multilingüe + enllaç de ressenya Google**

- **Correu de confirmació del val-regal** — fora del català hardcodejat a `gift.html`; 10 claus noves a `i18n/{ca,es,en}.yaml` (`gift_email_*`) i objecte `GIFT_TXT` + helper `fill()`. Surt en l'idioma de la pàgina.
- **Ressenya Google** — bloc a `/gracies/` (`.gracies-page__review` + `gracies_review_text`) i al peu dels docs d'alumnes (`.doc-review` web + línia al `doc-print-footer` del PDF amb `doc_review_short`).
- **Fix** — `jsonify` sense `safeJS` a `gracies.html` i `private-doc.html` duplicava les cometes; corregit.
- **HSTS** — capçalera `Strict-Transport-Security: max-age=31536000` afegida a `static/.htaccess` (quick win del scan de seguretat; verificada en producció).
- **Auditoria per categories (scan Vibe, tarda)** — imatges 113,9 MB → 36,6 MB; CSP + Permissions-Policy + COOP/CORP + X-Permitted; Google Fonts i Chart.js autoallotjats; `theme-color` i preload LCP; 9 meta descriptions escurçades. Detall a `MEMORY.md`.
- **Ronda 2 (width/height + SEO)** — `data/image_dimensions.yaml` + width/height a totes les imatges (100% a pàgines públiques); sufix del títol només si ≤60 caràcters; 0 enllaços interns trencats (6 `/privat/` arreglats amb `sense_doc`).
- **Ronda 3 (social/security/LCP/favicon)** — `og:image:width/height` reals, `/.well-known/security.txt`, `fetchpriority=high` a les imatges principals i favicons reals (`favicon.ico` + PNG 16/32 + `apple-touch-icon` 180).
- **Ronda 4 (Lighthouse)** — Performance 99, Accessibility 100, SEO 100, Best Practices 100; 404 directe, contrast footer, hero WebP, `AddType image/webp`, preconnect i cache 1 any.
- Build Hugo correcte (CA 498 / ES 403 / EN 409 pàgines).

### 2026-10-02
**Recomanador, FAQ per curs, panell i auditoria SEO/a11y/traducció**

- **Recomanador «Quin curs em convé?»** — pas 2 agrupat per temes, salt al capdamunt en canviar de pas, capçalera de passos clicable i CTA a l'hero de la portada.
- **FAQ per curs** — 3 preguntes amb schema FAQPage a tots els cursos actius (CA/ES/EN) més l'efemèride Tarda Holga.
- **Preus** — «Impostos inclosos» (fora l'exempció d'IVA).
- **Footer** — sense la llista arbitrària de tallers; ordre Tria un curs | Espais | Legal | Contacte.
- **Panell admin** — /admin/subscriptors.php (Brevo) i /admin/impacte.php (cupó regal, recomanador i cursos nous).
- **Auditoria** — SEO/AEO/a11y/traducció amb 3 tandes: i18n ES/EN, contrast, skip link, galeria accessible, JSON-LD global (Organization/Person/WebSite/BreadcrumbList/Product), durada ISO, sitemap net i validació i18n al build. Doc a docs/manuals/auditoria-seo-a11y-traduccio-2026-10-02.md.
- **Docs flash** — correus a col·laboradors, #DianaDay i World Toy Camera Day, Menorca analògica (futur).
- Commits 15c787d1…ddb35fe2; main i develop sincronitzats.

### 2026-05-29
**Tallers complets + metàfora metro + SEO/GEO + animació recorregut**

- **Docs alumnes CA publicats** (`draft: false`): 20 docs passats a visible (cianotipia, copies-beers-developer, copies-en-paper, digitalitzacio-escaner, edicio-imatges-fotoquimiques, fotografia-de-carrer, fotografia-estenopeica, fotogrames-cianotipia, gran-format-4x5, guinneol, hasselblad-500, introduccio-al-positivat, introduccio-gran-format, retrat-6x6, retrat-amb-holga, retrat-analogic, reveladors-artesanals, revelat-color-bn, revelat-i-positivat, revelats-experimentals).
- **Preus fixats**: `revelat-i-positivat` → 420€ (CA/ES/EN), `tutoria-fotografica` → `durada_hores: 2` (CA/ES/EN), `preu_3` arrodoniment a `introduccio-al-positivat` i `revelat-color-bn` (CA/ES/EN).
- **Fix imatge**: `digitalitzacio-scanner.jpg` → `digitalitzacio-escaner.jpg` (ES/EN apuntaven a fitxer inexistent).
- **Fix CSS**: `section__subtitle` usava `--color-error` (vermell) → ara `--color-text-muted`.
- **Metàfora metro**: home secció "Sis línies de formació" + paràgraf explicatiu (CA/ES/EN). `_index.md` tallers (CA/ES/EN) reescrit: subtítol metro, cos curt, fix "cinc→sis àmbits".
- **FAQPage schema** (`/contacte/`): 10 preguntes/respostes JSON-LD per AEO/featured snippets.
- **llms.txt** actualitzat: +20 tallers, 6 línies metro, fets citable per IA, secció "Fets clau".
- **Pàgina Sobre**: paràgraf de fets estructurats citable (70 paraules, autocontingut).
- **Animació recorregut** (`/tallers/`): acordió smooth (`max-height` cubic-bezier), swatch creix 28→44px en obrir, stops entren amb `@keyframes stopIn` + stagger nth-child.

### 2026-05-22
**Val-regal complet (front-end) + agenda externs + hover quiz**

- **Val-regal `gift.html`**: formulari inline de compra (destinatari, remitent, missatge opcional, email, import editable min 20€), PayPal Smart Buttons SDK JS v2, pantalla d'èxit inline sense redirecció. Webhook Make.com s'envia a `onApprove` amb totes les dades (per_a, de, missatge, email, import, taller_nom, paypal_order_id, paypal_payer_email, data).
- **PayPal locale**: CA → `en_US` (preferència política, no `ca_ES` que PayPal no suporta), ES → `es_ES`, EN → `en_US`.
- **`hugo.toml`**: afegit `paypalClientID` (sandbox actiu, verificat) i `makecomGiftWebhook` (buit, pendent Make.com).
- **Hover quiz** (`main.css`): `.gift-option` amb barra accent esquerra animada `scaleY`, fletxa `→` que llisca des de la dreta, lift `translateY(-2px)`, tint de fons accent 7%. `focus-visible` per accessibilitat.
- **Agenda tallers externs** (`single.html`): llista dates properes des de CA com a font de veritat (`hugo.Sites`), filtre futur per data ISO, CTA genèric → Instagram `camerasandfilms.barcelona/` (sense `purchase_url` per data).
- **Instagram URL** Cameras & Films: corregida de `camerasandfilms/` a `camerasandfilms.barcelona/`.
- **`static/val-regal/marc-val-regal.png`**: fons del PDF val-regal (1491×1055px, ja al repo).
- **Sandbox verificat**: flux complet formulari → PayPal → success screen funciona.

### 2026-05-23
**Sincronització multi-ordinador + val-regal complet en producció + nous continguts**

- **Sincronització**: fusió de 11 commits de l'estudi (origin/main) a develop. Conflictes resolts: `main.js` (quiz + cerca), `contacte/single.html` (access_key duplicat), `agenda-item.html` (GetPage sense `/` inicial).
- **Imatge hero portada**: canviada a `taller-revelat-CandF.jpeg` (CA/ES/EN). Efecte vignette invertit: màscara radial `transparent` al centre → `black` a les vores, `opacity: 0.35`.
- **Val-regal live**: Make.com eliminat completament. Flux definitiu: PayPal `onApprove` → genera codi `LLM-YYYY-XXXXX` al browser → 2 POSTs web3forms. Email 1: notificació completa a `hola@llumatics.com`. Email 2: confirmació al comprador (web3forms free plan no respecta el camp `to` — arriba a `linuxbcn@gmail.com`, cal reenviar manualment). PayPal live Client ID `ARfv0r9Y...` configurat i verificat.
- **Voucher imprimible**: `#gift-voucher-print` amb disseny centrat, header lleuger (poc tinta), nom del taller en gran (display font), import eliminat del val, codi en pill. `@media print` amaga tot menys el val. Botó "Imprimeix el val / Desa com a PDF →" → `window.print()`.
- **Textos actualitzats**: hint email del formulari corregit. `gift_info` CA/ES/EN: informa que el val s'imprimeix des del navegador i recomana posar-lo en un sobre.
- **Manual d'operacions pagaments**: `docs/manuals/operacions-pagaments.md` — com enviar link de pagament PayPal, gestionar vals-regal rebuts, bescanviar vals, reemborsaments, facturació.
- **Nou taller `edicio-imatges-fotoquimiques`**: publicat CA/ES/EN, `blocs: ["fonaments"]`, `weight: 30`. Pas 5 del recorregut actiu.
- **Manual de continguts**: `docs/manuals/crear-contingut.md` creat.
- **Ordre bloc Fonaments** per camp `weight`: 10-iniciació, 20-digitalitzacio-escaner, 30-edicio-imatges, 40-estenopeica, 50-fotogrames. CA/ES/EN.
- **Camps obligatoris al frontmatter**: `extern: false` (per aparèixer a la llista), `weight` (ordre dins bloc).

### 2026-05-25
**Documentació alumnes CA/ES/EN: fonaments, Caffenol, Wineol + taller Wineol + GDPR**

- **`fonaments-iniciacio-puntual-doc`** CA/ES/EN: documentació completa del taller d'iniciació. Imatges pedagògiques (formats, càmera, exposició, focal, perspectiva, profunditat de camp), triangle d'exposició amb gràfic específic per idioma (`triangle-ca/es/en.png`). Typos CA corregits.
- **`caffenol-doc`** CA/ES/EN: documentació definitiva del taller Caffenol. Fórmula Llumàtics per 500ml (14,5g cafè / 20g Na₂CO₃ / 1,8g vitamina C), taula d'escala per 4 volums, procés Solució A+B, ajust contrast/densitat, escaneig en color i tons vermellosos. Imatges caffenol-01 a 09.
- **`wineol-doc`** CA/ES/EN + **taller `wineol`** CA/ES/EN + **pàgines privades gate** CA/ES/EN: revelador de vi negre (54g Na₂CO₃ / 16g vit.C / 10g sal per 500ml vi), 20min a 22°C, 4 cops per bombolles, rentat final 12min. Taller amb avís experimental molt destacat, anècdota personal d'inestabilitat. Imatges wineol01-05.
- **GDPR**: checkbox obligatori afegit a `private.html` (`RGPD_CHECK` required + camp hidden `RGPD` → "true" via JS). Clau `private_gdpr_label` afegida a CA/ES/EN amb link a política de privacitat.
- **Deploy**: tot mergetat a `main` i en producció via GitHub Actions.

### 2026-05-24
**Camp `weight` per a tots els tallers + sistema de documentació nominal per a alumnes (Fase 1)**

- **Camp `weight` afegit** a 21 tallers que no el tenien (`content/ca/tallers/*/index.md`). Ordre pedagògic dins de cada bloc. Commit `7623ad7`.

- **Sistema de documentació nominal — infraestructura completa implementada** (Tasks 2-8 del pla `docs/superpowers/plans/2026-05-24-documentacio-alumnes.md`):
  - **`hugo.toml`**: nou param `brevoListFormAction = ""` (buit fins configurar Brevo)
  - **`private.html`** (reescrit): formulari amb camps NOM, EMAIL, IDIOMA (select pre-seleccionat per idioma de la pàgina), TALLER (hidden, del `course_ref`), honeypot Brevo (`email_address_check`), checkbox newsletter no pre-marcat. JS guarda `localStorage` just abans del submit i amaga el formulari visualment.
  - **`confirmat.html`** (NOU): pàgina relay post-confirmació Brevo. JS llegeix `llum_doc` de `localStorage`, l'esborra i redirigeix a `/tallers/{taller}/privat/doc/?nom=...&taller=...&lang=...`
  - **`private-doc.html`** (NOU): layout documentació. Mostra contingut Markdown del taller + certificat formal. JS llegeix `nom` de la URL; si no n'hi ha, mostra "Accés restringit". Injecta nom a capçalera, certificat i peu PDF.
  - **`content/ca/confirmat/_index.md`** (NOU): pàgina relay (noindex, draft: false)
  - **`content/ca/tallers/revelat-bn/privat/doc/index.md`** (NOU): primera documentació de taller. Layout `private-doc`, imatge principal, contingut complet: introducció, història, procediment pas a pas (7 passos), consells, taula de resum, referències externes.
  - **`static/images/docs/`**: directori creat per a imatges de documentació
  - **i18n** (CA/ES/EN): 19 claus noves: `private_name_label`, `private_name_placeholder`, `private_language_label`, `private_newsletter_label`, `private_submit_cta`, `private_confirm_message`, `private_footer_nominal`, `confirmat_title`, `confirmat_message`, `doc_prepared_for`, `doc_no_access_title`, `doc_no_access_message`, `doc_no_access_cta`, `doc_print_cta`, `doc_footer_copyright`, `certificate_certifies`, `certificate_completed`, `certificate_place`, `certificate_issuer`
  - **`main.css`**: afegit `.private-form`, `.private-gate__confirm`, `.private-gate__footer`, `.doc-header`, `.doc-hero-image`, `.doc-print-bar`, `.doc-print-btn`, `.doc-body`, `.doc-print-footer`, `.certificate` (i tots els elements `certificate__*`), estils impressió `@media print` (amaga site header/footer, mostra `.doc-header` i `.doc-print-footer`, `.certificate` amb `page-break-before:always`, `@page { size: A4; margin: 2cm }`)

- **Fix staging (staticrypt)**: `deploy-staging.yml` — substituïda la lògica de globstar amb `npx staticrypt public --recursive`. El problema anterior era que `shopt -s globstar` no trobava fitxers en subdirectoris profunds i staticrypt descartava les pàgines no processades. Amb `--recursive` tot el directori `public/` s'encripta correctament. Commit `228647d9`.

- **Spec i pla escrits**: `docs/superpowers/specs/2026-05-24-documentacio-alumnes-design.md` + `docs/superpowers/plans/2026-05-24-documentacio-alumnes.md`

### 2026-04-19
**Redisseny home + pàgina tallers + línia del temps del recorregut**

- **Home page** (`layouts/index.html`): substituïda la graella genèrica de 6 tallers per 6 tiles de colors (un per àmbit de formació), preview de les 3 últimes entrades del blog, i secció de properes dates. Eliminada la secció d'espais de la home.
- **Sistema de colors per blocs** (`main.css`): custom properties `--bloc-color`, `--bloc-bg`, `--bloc-text` assignades via `data-bloc="[slug]"` a cada element. Colors definits per a 6 blocs: fonaments (daurat), proces (terracota), practica (verd), mig-format (blau), gran-format (gris), processos-alternatius (violeta).
- **Course card** (`partials/course-card.html`): franja de color superior via `::before`, CTA "El vull →" per a tallers propis i "Veure dates →" per a tallers externs (C&F).
- **Pàgina de tallers** (`layouts/tallers/list.html`): afegida línia del temps del recorregut formatiu ideal dalt de tot, seguida del filtre per blocs i les seccions acolorides per àmbit.
- **Línia del temps** (`partials/recorregut.html` + `data/recorregut.yaml`): 8 passos del camí core (passos 5 i 8 marcats com "Aviat") + 7 especialitzacions temàtiques en pills de color. Horitzontal en desktop, vertical en mòbil. Multilingüe CA/ES/EN.
- **Logo** (`main.css`): ampliat de 44px a 56px per millor llegibilitat.
- **Imatges** baixades del lloc antic: 21 imatges de tallers a `static/images/tallers/`, 8+ imatges de blog a `static/images/blog/`.
- **Blog** (`layouts/blog/`): nou layout list i single. 10 entrades noves a `content/ca/blog/` (algunes publicades, altres draft).
- **Traduccions** (`i18n/ca.yaml`, `es.yaml`, `en.yaml`): afegides keys per a blocs, blog, recorregut, agenda i elements de preu/estat.
- **Contingut multilingüe**: tots els tallers duplicats a `content/es/` i `content/en/` (21 tallers × 3 idiomes). Pàgines d'índex per a agenda, blog, espais i regala en ES i EN.
- **Data**: `data/blocs.yaml` (6 blocs amb nom, icon, desc en 3 idiomes), `data/recorregut.yaml` (recorregut formatiu en 3 idiomes).
- **Remote GitHub** afegit: `git@github.com:112books/llumatics-web.git` (branca `main`).

---

## Pendent / Properes sessions

> **Convenció (2026-10-02):** els pendents completats es marquen `[x]` i es conserven amb la data de resolució. **Mai s'esborren**: la llista és un registre acumulatiu de tot el que s'ha fet i del que queda.

### Brevo fora del web, brossa d'entrada i Lukas (2026-12-28)

- [x] **Brevo no es fa servir al web** (correu 100 % pel MTA local des del 2026-10-03; butlletí retirat el 2026-11-17). Les claus que avisen que caduquen — la **SMTP** (`llumatics`) i l'**API** (`Llumatics-mail`) — es poden deixar morir: no hi ha cap codi, cron ni script que les faci servir.
- [x] **Secrets de GitHub esborrats** — `BREVO_API_KEY` i `BREVO_LIST_ID` (cap workflow els llegia des del 2026-11-17).
- [x] **Netejar el DNS de Brevo al panell de Dinahosting** — **FET per Joan el 2026-12-28 i verificat amb `dig`** (SPF sense el include, sense `brevo-code`, DMARC sense el `rua` de Brevo, i els CNAME `brevo1`/`brevo2` esborrats; `default._domainkey`, MX i A intactes). Els 5 canvis eren: (1) SPF → `v=spf1 a mx ip4:82.98.166.123 ~all`; (2) fora el TXT `brevo-code:a8e92300…`; (3) `_dmarc` → `v=DMARC1; p=reject; rua=mailto:hola@llumatics.com; ruf=mailto:hola@llumatics.com; fo=1`; (4) fora el CNAME `brevo1._domainkey` → `b1.llumatics-com.dkim.brevo.com.`; (5) fora el CNAME `brevo2._domainkey` → `b2.llumatics-com.dkim.brevo.com.`. **Es queden**: el DKIM de Dinahosting `default._domainkey`, `google-site-verification` i els A/MX.
- [ ] **Decidir què es fa amb el compte de Brevo** — si no es vol conservar, exportar les llistes de contactes antigues i esborrar-les (des del 2026-10-03 la privacitat ja no nomena Brevo com a encarregat).
- [x] **Brossa d'entrada: llista blanca de `lukas.calefice@cern.ch`** — **FET per Joan el 2026-12-28** al panell de Dinahosting. Si algun dia es vol saber per què cauen a la brossa, calen **les capçaleres** del missatge (`X-Spam-Status`, `Authentication-Results`); el filtre no es pot tocar des del web.
- [x] **Lukas Calefice** — resposta EN enviada el 2026-12-28 amb l'IBAN i el nom del titular (`docs/correu/2026-12-28-lukas-calefice-film-swap-ban-i-negre.md`): **2 places al Film Swap, opció A (blanc i negre) = 120 €**.
- [ ] **Lukas — seguiment**: quan arribin els 120 € (transferència o Bizum), fila a la taula de **Sessions** de `docs/control-cursos.md` (2027-01-16) i recordar-los que calen **dues càmeres de 35 mm** (una per persona).
- [x] **Formulari: el límit per IP ja no compta els intents fallits** (`static/form-handler.php`, pujat al VPS el 2026-12-28 i provat en directe). Qui reintenta perquè el correu ha fallat no es queda bloquejat amb el mateix «Error enviant el formulari».
- [x] **Instagram: es queda tancat** (decisió de Joan, 2026-12-28: «massa coses ja a estar pendent»). **El correu és l'únic canal**; ja es diu així als correus i el web no convida a DM.
- [ ] **Esborrar la còpia vella `form-handler.php` de l'arrel local** (del 3/10, gitignored, no es desplega; la bona és `static/form-handler.php`).

### Consulta dzelinskyiii@gmail.com (2026-12-24) — taller privat de revelat i escaneig el 26/12 — RESPOSTA ENVIADA

- [x] **Resposta enviada el 2026-12-24** (en castellà, tal com es va redactar) — `docs/correu/2026-12-24-dzelinskyiii-revelat-escaneig-26-desembre.md`: el **26/12 és Sant Esteve** (festiu a Barcelona) i **fins la setmana del 11 de gener de 2027 no hi ha disponibilitat**; s'ofereixen **Revelado de película B/N** (4 h, intermedi) + **Digitalización y escáner** (4 h, iniciació), **125 €/persona** cadascun si són dos, encadenables el mateix dia, i el **pase de regalo** (val-regal: des de 20 €, 6 mesos, PayPal a `/es/regala/`, només per a tallers de Llumàtics).
- [ ] **Si trien data**: a partir de la **setmana de l'11 de gener de 2027**; apuntar-ho a la taula de **Sessions** de `docs/control-cursos.md`. Matins ocupats el **16/01** (Film Swap) i el **30/01** (Retrat en gran format, C&F); el **23/01** és lliure.
- [ ] **Si compren el val-regal**: comprovar l'alta a `/admin/vals.php` i fer-ne fila a la taula de **Vals-regal**. Recordar que el val **no reserva data**: es concreta en bescanviar-lo.
- [ ] **Confirmar si han revelat alguna vegada**: si comencen de zero, el taller de revelat B/N (intermedi) no encaixa i cal reconduir-ho.

### Secció de webapps de laboratori i estenopeica — FET el 2026-12-22

- [x] **Fer un apartat amb les webapps que hem desenvolupat amb LinuxBCN.com** per a les tasques de
      laboratori i la fotografia estenopèica — **[x] 2026-12-22**: subsecció **«Aplicacions útils»
      a `/espais/`**, en **CA/ES/EN**, entre «La biblioteca» i «Com arribar-hi»
      (`content/{ca,es,en}/espais/_index.md`, àncora `#aplicacions`). És un títol, un paràgraf
      curt i una llista de tres enllaços (sense imatges ni targetes). Els enllaços van a la versió
      de LinuxBCN de cada idioma (`/ca/`, `/es/`, `/en/`).
  - Es va apuntar el 2026-12-22 al matí, amb el candidat d'Espais proposat per Joan; muntat el
    mateix dia quan el Rellotge de laboratori va passar a estar en línia.
  - **Positivador** (invertir negatius en temps real amb la càmera del dispositiu):
    https://linuxbcn.com/ca/projectes/app-positivador/ — ja té post al blog
    (`content/ca/blog/positivador-app.md`).
  - **Rellotge de laboratori** (rellotge de cambra fosca amb llum vermella per al revelat de paper:
    només negre i vermell, lluminositat fins al 15 %, funciona sense internet i també en iPads vells,
    programari lliure): https://linuxbcn.com/ca/projectes/rellotge-laboratori/ — **ja està publicat**
    (200 el 2026-12-22; el 22/12 al matí encara feia 404). L'app: https://112books.github.io/rellotge-laboratori
  - **Estenop** (calculadora d'exposició pinhole: càlcul i reciprocitat per a més de 20 emulsions):
    https://linuxbcn.com/ca/projectes/app-estenop/ — la seva pàgina encara diu «en desenvolupament».
  - **Les tres URLs ja són vives (2026-12-22)**, així que l'apartat es pot muntar quan es vulgui.
  - **Alternatives si no acaba d'encaixar a Espais:** pàgina pròpia (tipus `/apps/`), secció de
    `/laboratori-fotografic-barcelona/`, bloc a la portada o fitxa de `fotografia-estenopeica`.

### Val-regal LLM-2026-OPUH9 — Natali (Introduction to darkroom printing) — SESSIÓ EL 06/02/2027

- [x] **Val verificat a `vals.db`** (2026-12-21): 170 € = `preu_1` d'`introduccio-al-positivat`, comprat el 2026-08-11 i **caduca l'11/02/2027**; regal d'aniversari de Michael Kisselgof. No cal cobrar res.
- [x] **Data tancada amb Joan**: **dissabte 6 de febrer de 2027, 10:00–13:00** — l'únic dissabte dins de la validesa (ella és fora tot el gener i li va bé dissabte).
- [x] **Agenda CA/ES/EN publicada** amb `status: full` i `max_places: 1`, més els `.ics` estàtics a `static/calendar/`; desplegat a producció el 2026-12-22 (commits `5fdcc654a` a `develop` i `27fc50674` a `main`).
- [x] **Correu de confirmació enviat el 2026-12-22** (`docs/correu/2026-12-21-natali-lisohurska-val-opuh9.md`).
- [x] **Val marcat com a *bescanviat* a `vals.db` el 2026-12-22** (backup previ `www/admin/vals.db.bak-20261222`). `notes`: «Sessió 06/02/2027 10:00-13:00 · lisohurska.n@gmail.com · val bescanviat en reservar la sessió». Comprovat amb `SELECT` a la taula `vals`: `id 2` → `estat bescanviat`.
- [ ] Si contesta que prefereix la tarda: moure la sessió a 17:00–20:00 (`time_start`/`time_end` a les tres entrades d'agenda i als tres `.ics`).
- [ ] Després de la sessió: correu de lliurament amb l'accés al material (`/tallers/introduccio-al-positivat/privat/`, versió EN) — **mai abans del curs**.

### Val-regal LLM-2026-M9LB5 — Adèle i Steve Gussenhoven (Guinneol, regal de Nadal) — VENUT el 2026-12-22

- [x] **Venut per PayPal a `/en/regala/` el 2026-12-22, 16:45**: **120 €** per a [guinneol](/tallers/guinneol/), **per a Steve Gussenhoven**, de part d'**Adèle Gussenhoven** (`danse.adele@gmail.com`), missatge «Merry Christmas!». Comprovat a `www/admin/vals.db` (SSH, només lectura): `id 37`, **`LLM-2026-M9LB5`**, `estat actiu`, `data_compra 2026-12-22`, `data_caducitat 2027-06-22`, `paypal_order 0P313013JR484972S`. La va crear sol el flux del web.
- [x] **Registrat** a `docs/control-cursos.md`: fila a la taula «Vals-regal» + secció «Notes del val LLM-2026-M9LB5».
- [ ] **Enviar el correu de resposta (EN) a Adèle** — esborrany a `docs/correu/2026-12-22-adele-gussenhoven-val-m9lb5.md` (codi, taller, validesa fins al 22/06/2027, com es demana dia). El correu automàtic del formulari ja li va arribar, però **en català**.
- [ ] **Quan escriguin per fer el taller**: pactar dia, publicar la sessió com a privada (`status: "full"` + `max_places: 1` i els `.ics` a mà a `static/calendar/`) i marcar el val com a ***bescanviat*** a `vals.db`.
- [x] **Correu automàtic del val-regal traduït** (2026-12-22, vespre): `llum_val_buyer_mail()` a `mailer.php` fa l'assumpte, el títol, el cos i el text pla en **CA/ES/EN** segons el camp `lang` de la pàgina de compra, amb la caducitat com a data llegible i el botó cap al `/regala/` de l'idioma. L'avis intern continua en català i ara porta `Idioma`. Pujat a mà al VPS (`mailer.php` i `form-handler.php`, còpies `*.bak-20261222`) i **reenviat a Adèle en anglès** amb un `POST` a `/form-handler.php`.
- [x] **Text personal (EN) enviat a Adèle el 2026-12-27** (`docs/correu/2026-12-22-adele-gussenhoven-val-m9lb5.md`): codi, taller, validesa i com es demana dia, amb l'enllaç de la fitxa EN. Sortit del VPS amb `llum_send_html()` (`lang=en`), després d'una còpia de prova a hola@llumatics.com.
- [x] **Resta de correus automàtics en l'idioma del visitant** (2026-12-27) — `llum_avisa_mail()` (llista d'espera d'«Avisa'm», idioma del camp ocult `_language` que ara porten els dos formularis de `tallers/single.html`) i `llum_subscriber_mail()` (doble opt-in de `subscribe.php`: material i butlletí, segons el select `IDIOMA`), els dos en **CA/ES/EN**. Els avisos interns a hola@llumatics.com continuen en català i porten el camp `Idioma`.
- **Nota**: la segona plaça de Guinneol serien **68 €** (`preu_2`) — no oferta al correu. I si algun dia es fa el canvi de Guinneol a 3 h (170/97/73/61 €), **aquest val de 120 € ja és emès** (respectar-lo o demanar la diferència).

### Solargrafia — llaunes per acabar de preparar (sessió 21/06/2027)

- [ ] **Acabar de preparar la resta de llaunes de solargrafia**, per poder-les posar a **diversos punts** (Joan, recordatori del 2026-12-22).
  - Context: la solargrafia és un **flash en dues sessions** — **instal·lació el dilluns 21 de juny de 2027** (alternativa ds 19 / dg 20) i **recollida el dimarts 21 de desembre de 2027** (alternativa ds 18 / dg 19); vegeu `docs/cursos-flash/llumatics-formacions-flash-efemerides.md` §5.5.
  - Les llaunes ja col·locades el novembre de 2026 arribaran al juny amb **set mesos** d'exposició i serveixen per **escanejar i llegir solargrafies reals** davant del grup a la sessió 1.
  - Material: llaunes, planxa d'alumini per fer el forat, cinta, paper fotogràfic, bossa de canvi o laboratori i escàner. Col·labora **Jesús Joglar** (dues reunions fetes el desembre de 2026).
  - També pendent quan s'acosti la data: desenvolupar la **fitxa** (ara en esborrany), el **mapa compartit dels punts** on hi ha llaunes (Nou Barris, la Sagrera, la resta de la ciutat) i el **seguiment per correu** durant els sis mesos (solstici, equinocci).

### Infraestructura i deploy
- [x] VPS: `/admin/` té `chmod 777` — PHP pot escriure `analytics-cache.json`
- [x] Dashboard `/admin/` funciona — clicar "↻ actualitzar" per regenerar dades
- ⚠️ `static/admin/` NO es despleguen via rsync (exit 23). Usar sempre `scp` directe:
  ```bash
  hugo --minify --baseURL "https://llumatics.com/"
  scp public/admin/fetch-analytics.php llumatics@llumatics.com:www/admin/fetch-analytics.php
  scp public/admin/index.html llumatics@llumatics.com:www/admin/index.html
  ```
- [x] Branca `develop` per a staging — ja configurada
- ⚠️ **Abans de `./scripts/deploy.sh`, posa't al dia** (`git pull --rebase`). El rsync va amb `--delete` i, si l'arbre local va endarrerit, **esborra del servidor** tot el contingut que no hi és (va passar el 2026-11-22: 31 commits enrere → 404 a les postals i el butlletí tornant). Alternativa segura: `git push` a `main` i deixar que ho faci l'Action, que construeix amb la versió de Hugo del CI.

### Reserva del 21/12 — Leo (Introducció al positivat) — COBRAT

- [x] **194 € cobrats per Bizum el 2026-12-15** (avís d'ingrés al 687 836 757 + captura
      del justificant). Fila del 21/12 marcada com a **Pagat** a `docs/control-cursos.md`.
- [x] Plaça confirmada per correu el 2026-12-15 (`docs/correu/2026-12-15-leo-positivat-pagament-confirmat.md`):
      adreça i accés trucant o per WhatsApp al 687 836 757 (Joan baixa a buscar-los).
- [x] **El material no es va enviar abans** (regla: sempre després del curs) — **enviat el 2026-12-21**, acabada la sessió: enllaç de `/tallers/introduccio-al-positivat/privat/`, els dos PDF nominals (`pdf/alumnes/2026-12-21/`) i l'enllaç de la ressenya de Google (`docs/correu/2026-12-21-leo-positivat-material-lliurament.md`).
- [x] Acompanyant apuntada: **Sara López** (correu de Leo del 2026-12-15, 22:57).
- [x] Detall de la reserva i el correu: `docs/correu/2026-12-14-leo-positivat-21-desembre.md` (i el de confirmació, `2026-12-15-leo-positivat-pagament-confirmat.md`). 2 places de 4, 17:00–20:00, 3 h.

### Política de devolució i pagaments — DECIDIT el 2026-12-16

- [x] **Política de devolució, opció A**, publicada a `/contacte/#cancelacio` (CA/ES/EN): **≥72 h** → devolució íntegra o canvi de data (el que prefereixi l'alumne); **24–72 h** → canvi de data gratuït un cop o retorn del **50 %**; **<24 h o no-show** → res; **si cancel·lem nosaltres** → íntegra o data nova; **força major** → cas per cas. Mateixa taula a `docs/manuals/operacions-pagaments.md` (secció 4).
- [x] **Caducitat del val-regal a la FAQ**: «Els **vals-regal** es poden fer servir durant 6 mesos des de la compra» (CA), dins l'entrada de pagament.
- [x] **PayPal es queda al val-regal** (decisió de Joan, 2026-12-16): permet pagar de forma fàcil i al moment. Fora de les reserves, on es cobra per Bizum o transferència, i fora del manual de pagaments (fet el 16/12).

### CMS per publicar tallers — PENDENT D'ESTUDIAR

- [ ] **Muntar un CMS per publicar i editar tallers sense tocar el Markdown a mà** — avui cada taller és un `content/{ca,es,en}/tallers/[slug]/index.md`, més imatges (portada + galeria amb WebP i miniatures), l'entrada d'agenda i, si escau, la documentació d'alumnes; es publica amb commit → GitHub Action → rsync. Cal **comparar opcions i decidir-ne una abans d'implementar res**. Anotat 2026-10-26.
  - **Què ha de cobrir:** crear i editar la fitxa amb tot el frontmatter (preus 1/2/3/4, durada, places, nivell, bloc, `weight`, `estat`, `sota_demanda`, `continua_aprenent`), pujar imatges i generar-ne els derivats, traducció CA/ES/EN, entrada d'agenda (data, horari, preu, places, CTA) i **vista prèvia abans de publicar**.
  - **Restriccions:** lloc estàtic (Hugo + tema custom); desplegament per GitHub Actions + rsync al VPS; al VPS Dinahosting només hi pot córrer PHP (on ja hi ha `/admin/` amb SQLite i s'hi puja per `scp`); repo `112books/llumatics-web`; tres idiomes; cal respectar les convencions de `CLAUDE.md` (fórmula de preus, «Nau Bostik», noindex a les pàgines privades, veu i terminologia).
  - **Candidates a comparar:**
    - **Git-based** (Decap/Netlify CMS, Pages CMS, Sveltia CMS, TinaCMS) — zero servidor i el contingut continua al repo; a canviar: autenticació (OAuth/GitHub App), poc control sobre imatges derivades i validació del frontmatter.
    - **Panell PHP propi al VPS** — continuïtat amb `/admin/` i control total de les validacions; és la feina més gran i caldria exposar-hi el repo o un flux d'esborranys.
    - **Editor d'escriptori amb plantilles** (tipus Obsidian) — cost zero i aprofita l'ecosistema actual, però no és multiusuari ni té vista prèvia del web.
    - **Headless (Sanity, Contentful)** — descartable: cost, i el contingut deixaria de viure al repo (trencaria el desplegament actual).
  - **Decisió pendent de Joan:** abast (només tallers o també blog i agenda), qui hi tindrà accés, i si ha de generar WebP/miniatures automàticament.

### Val-regal — LLEST EN PRODUCCIÓ ✅

Flux complet funcionant a `llumatics.com/regala/` des de 2026-05-23.

**Com funciona:**
1. Comprador omple el quiz → selecciona taller i import → omple formulari (Per a, De part de, missatge, email)
2. PayPal Smart Buttons → pagament live
3. `onApprove` → genera codi `LLM-YYYY-XXXXX` (random al browser) → 2 POSTs web3forms:
   - **Email 1** → `hola@llumatics.com`: totes les dades de la venda (per_a, de, missatge, email, import, taller, codi, paypal_order_id)
   - **Email 2** → intent d'enviar al comprador (web3forms free no respecta `to` → arriba a `linuxbcn@gmail.com`)
4. Pantalla d'èxit inline amb el val imprimible
5. Botó "Imprimeix / Desa com a PDF" → `window.print()`

**⚠️ Limitació web3forms (pla gratuït):**
El camp `to` no funciona — tots els emails arriben a `linuxbcn@gmail.com` (compte propietari).
**Workaround manual:** quan arriba l'Email 1 a `hola@llumatics.com`, copiar l'email del comprador i reenviar-li el codi. Veure `docs/manuals/operacions-pagaments.md` per al text exacte.

**Configuració a `hugo.toml`:**
- `paypalClientID` → Client ID live `ARfv0r9Y...` ✅
- `makecomGiftWebhook` → URL webhook Make.com (ja no s'usa, pot quedar buit) ✅
- `web3formsKey` → `31b4da8e-2f87-4909-8019-67ed2df04295` ✅

**Pendent val-regal (millores futures, no bloquejants):**
- [ ] Actualitzar nom/adreça de PayPal Business → `paypal.com → Settings → Business Information` (ara surt el nom personal del titular)
- [ ] Considerar upgrade web3forms de pagament si es vol email automàtic al comprador

---

### Formularis i integracions

#### "Avisa'm" per taller — FUNCIONA (local)

```
Botó "Avisa'm" (tallers/single.html, .js-avisa-toggle)
  → formulari inline [data-avisa-form] (email + TALLER ocult + honeypot `website`)
  → POST /form-handler.php (type=avisa)
  → SQLite: taula `waitlist` (email+taller únics: no duplica)
  → correu intern a hola@llumatics.com (+ avís «[ACCIÓ]» quan ja hi ha 2 persones)
  → correu de confirmació a l'usuari → /gracies/?from=avisa
```

- **Tot local**: MTA de Dinahosting i `admin/vals.db`. No depèn de cap servei extern ni del butlletí.
- Els paràmetres de Tally (`tallyFormSolicitud`, `tallyFormContact`, `tallyFormGiftVoucher`) són per als altres botons; el d'avisos ja no en necessita cap.
- **No tocar** sense necessitat: el flux està verificat en producció.

#### Altres formularis Tally pendents
- [ ] `tallyFormSolicitud` — sol·licitar data de taller
- [ ] `tallyFormContact` — formulari de contacte general

#### PDF alumnes
- [ ] Pipeline Make.com → Pandoc → email. **SUBSTITUÏT** per sistema de documentació al navegador (vegeu secció següent).

---

### Documentació nominal alumnes — EN CURS (Fase 1 infraestructura feta)

**Estat:** funciona en local (subscribe.php + SQLite + MTA). El doble opt-in i la baixa són propis del web.

**Pla complet:** `docs/superpowers/plans/2026-05-24-documentacio-alumnes.md`
**Spec de disseny:** `docs/superpowers/specs/2026-05-24-documentacio-alumnes-design.md`

**Arquitectura:** Formulari identificació → POST `/subscribe.php` (doble opt-in local) → correu de confirmació pel MTA → `subscribe.php?confirm=TOKEN` → `/confirmat/` → `/privat/doc/?nom=...` → JS injecta nom → `window.print()` → PDF nominal amb certificat.

> **No cal configurar cap servei extern:** el formulari d'alumnes envia a `subscribe.php` i tot queda al servidor (SQLite + MTA).

**Tasks 2-8 — Codi (LLESTS ✅):**
- `layouts/_default/private.html`: formulari + localStorage
- `layouts/_default/confirmat.html`: relay localStorage → /doc/
- `layouts/_default/private-doc.html`: documentació + injecció nom + certificat
- `content/ca/confirmat/_index.md`: pàgina relay
- `content/ca/privat/revelat-bn-doc.md`: documentació completa revelat B/N
- `main.css`: estils formulari, doc, certificat, @media print A4
- i18n CA/ES/EN: 19 claus noves

**Task 9 — Test staging (pendent):**
Un cop el staging funcioni correctament (fix staticrypt acabat de pujar, commit `228647d9`):
- `https://112books.github.io/llumatics-web/tallers/revelat-bn/privat/doc/?nom=Joan+Puig&taller=revelat-bn&lang=ca` → ha de mostrar la documentació completa

**Task 9 — Test end-to-end (local, pendent de fer):**
1. Obrir `/tallers/revelat-bn/privat/` → omplir formulari → verificar el correu de confirmació del MTA
2. Confirmar email → verificar redirecció a `/confirmat/` → redirecció automàtica a `/doc/?nom=...`
3. Verificar document amb nom + botó impressió + certificat + PDF A4

**Inventari complet de documentació per alumnes (2026-05-26):**

Format: `slug | doc CA | doc ES/EN | hores taller`

✅ = publicat (draft:false) | 🔶 = esborrany (draft:true, té contingut) | ❌ = no existeix

| Taller | Doc CA | Doc ES/EN | Hores |
|--------|--------|-----------|-------|
| fonaments-iniciacio-puntual | ✅ | ✅ | 4h |
| revelat-bn | ✅ (path antic*) | ✅ | 4h |
| caffenol | ✅ | ✅ | 3h |
| wineol | ✅ | ✅ | 2h |
| iniciacio-revelat | ✅ | ✅ | 3h |
| retrat-gran-format | ✅ | ✅ | 3h |
| guinneol | 🔶 | ❌ | 2h |
| cianotipia | 🔶 | ❌ | 8h |
| copies-beers-developer | 🔶 | ❌ | 4h |
| copies-en-paper | 🔶 | ❌ | 4h |
| digitalitzacio-escaner | 🔶 | ❌ | 4h |
| edicio-imatges-fotoquimiques | 🔶 | ❌ | 4h |
| fotografia-de-carrer | 🔶 | ❌ | 3.5h |
| fotografia-estenopeica | 🔶 | ❌ | 4h |
| fotogrames-cianotipia | 🔶 | ❌ | 2h |
| gran-format-4x5 | 🔶 | ❌ | 8h |
| hasselblad-500 | 🔶 | ❌ | 3.5h |
| introduccio-al-positivat | 🔶 | ❌ | 3h |
| introduccio-gran-format | 🔶 | ❌ | 4h |
| retrat-6x6 | 🔶 | ❌ | 4h |
| retrat-amb-holga | 🔶 | ❌ | 4h |
| retrat-analogic | 🔶 | ❌ | 4h |
| reveladors-artesanals | 🔶 | ❌ | 8h |
| revelat-color-bn | 🔶 | ❌ | 3h |
| revelat-i-positivat | 🔶 | ❌ | 8h |
| revelats-experimentals | 🔶 | ❌ | 8h |
| tutoria-fotografica | 🔶 | ❌ | ⚠️ buit! |

`*` El doc de `revelat-bn` ja és a la ruta nova: `content/ca/privat/revelat-bn-doc.md` (migrat).

**Flux de revisió per a cada doc 🔶:**
1. Revisar contingut CA: text, hores, preus, imatges
2. Corregir `durada_hores` al frontmatter del taller si cal
3. Canviar `draft: false` al doc CA
4. Crear versions ES i EN (`content/es/privat/[slug]-doc.md`, `content/en/privat/[slug]-doc.md`)

**Bug resolt (2026-10-02):** `tutoria-fotografica` — `durada_hores` ja és `2` al frontmatter del taller (abans era buit).

**Nota:** tallers públics orgànics llests:
- [x] `wineol` — CA/ES/EN ✅
- [x] `caffenol` — CA/ES/EN ✅

**Pendent (logo C&F per tallers externs):**
- [x] Afegir suport `partner_logo` a `private-doc.html` (resolt 2026-10-02)
- [x] Copiar logo (resolt 2026-10-02): `docs-cursos/Camera-and-films-inciacio-revelat/im/LOGO_C&F.png` → `static/images/logos/cameras-and-films.png`
- [x] Afegir `partner_logo: /images/logos/cameras-and-films.png` al doc de `iniciacio-revelat`

---

### Contingut

- [x] Imatges tallers que faltaven: `revelat-color-bn`, `guinneol`, `copies-beers-developer` (resolt 2026-10-02: ja existeixen a `static/images/tallers/`)
- [x] `continua_aprenent` de `revelats-experimentals` — afegits `guinneol` i `revelat-color-bn` (resolt 2026-10-02)
- [x] `archetypes/tallers.md` — actualitzat amb el frontmatter actual (resolt 2026-10-02)
- [ ] **Il·luminació bàsica** — taller nou: flaixos, modificadors, relació llum/ombra per a retrat analògic
- [ ] **Post per a naubosti.com** — article sobre la col·laboració / la Tarda Holga a la Nau Bostik (encarregat 2026-10-02).
- [x] **Post per a naubosti.com — taller flash «Fotografia d'esperits» (Castanyada)** — difusió de la col·laboració i del taller del 31 d'octubre a la Nau Bostik. Redactat 2026-10-12: post CA, títol SEO, meta description, frase clau i etiquetes Yoast.
- [ ] **Post d'Instagram — taller flash «Fotografia d'esperits» (Castanyada)** — anunci del taller del 31 d'octubre: carrusel amb fotos del taller i CTA a la fitxa i a l'entrada de blog. Anotat 2026-10-09.
- [x] **Recordatori a Instagram de la nova data del «revelat» (7 nov)** — comentari al post que anunciava el 31 d'octubre, post nou amb captura i stories. Publicat 2026-10-26; textos a `docs/social/2026-10-26-instagram-revelat-7-novembre.md`.
- [ ] **Revisar i, si cal, publicar la documentació d'alumnes de «Fotografia d'esperits»** — esborrany CA a `content/ca/privat/fotografia-desperits-doc.md` i porta `content/ca/privat/fotografia-desperits.md`. Quan estigui aprovada: `draft: false` als dos i `sense_doc: false` a la fitxa. Anotat 2026-10-09.
- [x] **Article de blog — jornada Holga Week (Tarda Holga, 8 oct 2026)** — crònica de la trobada a la Nau Bostik: `content/ca/blog/tarda-holga-nau-bostik.md` (draft:true, pendent revisió i publicació). Creat 2026-10-12.
- [x] **WebP de les imatges principals (tallers/blog)** — resolt (2026-10-03): partial `picture.html` amb `<source type="image/webp">` + fallback, usat a `tallers/single.html`, `blog/single.html` i `_default/single.html`; preload de `head.html` apunta al `.webp`. 58 `.webp` generats amb `scripts/generate-webp.py`.
- [ ] **Difusió del flash «Postals en cianotípia» (11 des, 18–21 h)** — text per a Instagram (post + stories) i butlletí (en pausa: 1 subscriptor confirmat). El pop-up de la portada ja el promociona al web; falta la difusió exterior. Anotat 2026-11-05.
- [ ] **Pop-up de Nadal: apagar-lo després de l'11 de desembre** — es tanca sol l'endemà del taller (`fi` + 1 dia), però cal deixar `actiu: false` a l'entrada `nadal` quan es prepari el següent pop-up, com es va fer amb la Castanyada. Anotat 2026-11-05.
- [x] **Entrada de blog del flash** — publicada en CA/ES/EN el 2026-11-17 (`content/{ca,es,en}/blog/postals-cianotipia-nadal.md`), amb el llibre d'Anna Atkins enllaçat a l'exemplar digitalitzat del Met.
- [x] **Documentació d'alumnes del flash** — porta i guia publicades en CA el 2026-11-17 (`content/ca/privat/postals-cianotipia-nadal{,-doc}.md`); la fitxa CA ja enllaça el material.
- [ ] **Traducció ES/EN de la doc d'alumnes de les postals** — quan hi sigui, posar `sense_doc: false` a les fitxes ES i EN (ara el botó de material només surt en CA).
- [ ] **Fotos del procés i de les postals acabades** — Joan les farà el 18 de novembre: afegir-les a la guia i, si vols, com a galeria de l'entrada de blog (portada + `images:` + `scripts/generate-thumbs.py` i WebP).
- [ ] **Formulari de contacte: menys camps als flash** — en triar un taller amb data fixa, amagar «data», «horari» i «alumnes» i deixar només nom, email, taller i missatge.
- [ ] **Imatges «guapes» de la cianotípia de Nadal** — Joan en farà de millors; substituir `static/images/tallers/postals-cianotipia-nadal.*` i `static/images/popup/cianotipia-nadal.*` (recordar el renombrament per la caché d'1 any si es manté la mateixa URL). Anotat 2026-11-05. **2026-11-17: encara no s'han fet — falta material de cianotípia; no bloquegen res, la fitxa i el pop-up ja tenen imatge.**

### Qualitat i acabats
- [x] **Logo dels correus** — resolt (2026-10-07): nou logotip rodó al 72% de negre; regenerats `static/images/email/llumatics-logo.png` (240) + `@2x` (480) i tots els favicons des del nou SVG.
- [ ] Responsive: revisió pendent (mòbil)
- [ ] Traduccions ES i EN — pendent fins tenir CA ben polit
- [ ] Connexió xarxes socials (Instagram embed o feed)
- [ ] **Indexació i sitemaps (Google/Bing)** — verificar que `sitemap.xml` estigui enviat i actualitzat a Google Search Console i Bing Webmaster Tools, i revisar errors de cobertura. El `robots.txt` ja hi apunta; falta confirmar l'alta i el reenviament als panells.

### Auditoria Sonnet (2026-10-02) — pendent de revisar
> Docs complets: `docs/auditoria de SOnnet5.5/` (extrets de `files.zip`). Resum ordenat: `llumatics-ruta-d-aplicacio.md`. **No fer res marcat «decisió de Joan» o `CONFIRMAR` sense confirmar-ho.**

- [ ] **Tarda Holga (8 oct)** — fitxa i agenda existeixen; confirmar unitats de càmeres i sistema d'inscripció.
- [x] **robots.txt IA** — resolt (2026-10-03): oberts tots els rastrejadors (cerca, citació i entrenament); només les rutes privades queden disallowed.
- [ ] **Sitemaps GSC/Bing** — alta, enviament i cobertura (vegeu `docs/manuals/indexacio-sitemaps-google-bing.md`).
- [ ] **Dades estructurades** — revisar `CourseInstance` a tallers i afegir `EducationEvent` a les sessions d'agenda si falta.
- [ ] **Fragments de producte (`/regala/`)** — la infraestructura de ressenyes reals ja existeix (`data/ressenyes.yaml`); falta **omplir-la** amb 2–3 ressenyes reals perquè el bloc i el `aggregateRating`/`review` s'emetin (2026-10-18).
- [ ] **Accessibilitat** — afegir comprovació automàtica (axe o Pa11y) al desplegament.
- [ ] **Recomanador** — revisar `format`/`nivell_minim`/`estat` al frontmatter i la validació al build.
- [ ] **Formacions flash i efemèrides** — `data/efemerides.yaml`, pop-up accessible i llista de subscriptors (decisions de Joan).
- [ ] **SEO continu** — una guia al mes al blog; prova mensual als assistents d'IA; revisió semestral de `robots.txt`.
- [x] **Veu i terminologia** — aplicada (lema, títols/descripcions, química/analògica i article de blog).

### Fet aquesta sessió (2026-09-22)
**Canvi de password panell admin**

- **Password admin** canviat de `llumatics` a `LinuxBCN2026` als fitxers `static/admin/vals.php` i `static/admin/alumnes.php` (línia 4, `define('ADMIN_PASSWORD', ...)`).
- Deploy via `scp` directe al VPS (els fitxers admin no van per rsync).

### Fet aquesta sessió (2026-09-27)
**Enllaç de ressenya Google al footer + missatge per demanar ressenyes**

- **Param `googleReviewURL`** a `hugo.toml` = `https://g.page/r/CRWgnPBp1N1uEBM/review` (enllaç "Demana ressenyes" de Google Business Profile).
- **Footer** (`partials/footer.html`): enllaç discret "Deixa'ns una ressenya ★" a la columna Contacte, sota "Sobre Llumàtics". Condicional: si el param és buit, no es mostra. Obre en pestanya nova.
- **i18n** CA/ES/EN: clau `google_review` ("Deixa'ns una ressenya" / "Déjanos una reseña" / "Leave us a review").
- **Deploy** via `./scripts/deploy.sh` (des de `develop`), verificat en directe a `/` i `/es/`. Commit `474aca3c`.
- **Plantilla WhatsApp (ES)** per demanar ressenya sense pressió, després d'un taller:
  > ¡Hola [Nombre]! 😊 Muchas gracias por venir al taller, fue un placer tenerte en el laboratorio. Somos una escuela pequeña y las reseñas en Google nos ayudan mucho a que nos encuentre más gente. Si algún día te apetece y tienes un minuto: 👉 https://g.page/r/CRWgnPBp1N1uEBM/review — Y si no, ¡ningún problema! Lo importante es que lo hayas disfrutado. Cualquier duda con tus fotos, aquí estoy 📷 — Joan, Llumàtics
- Normes: enviar el mateix dia o l'endemà, un sol cop, **mai incentius** (prohibit per Google).
- Sincronització: `origin/main` (commit `ac56972d`, canvi password admin) fusionat a `develop`; `develop` fusionat a `main`. Verificat que `deploy.sh` exclou `admin/` → password nou intacte al VPS.

**Idea (feta el 2026-10-03):** enllaç de ressenya afegit a `/gracies/` i al peu de la documentació d'alumnes (blocs `.gracies-page__review` i `.doc-review`, més la línia del `doc-print-footer` del PDF).

### Fet aquesta sessió (2026-09-14)
**Agenda taller extern + clau SSH deploy GitHub Actions + text Instagram**

- **Agenda `iniciacio-revelat` 31 oct 2026** — creades entrades CA i ES (`content/ca/agenda/iniciacio-revelat-2026-10-31.md`, `content/es/agenda/`). 10h–13h, Cameras & Films, 55€, 10 places, `status: active`.
- **Clau SSH GitHub Actions** — generada `~/.ssh/llumatics_deploy` (ed25519, sense contrasenya), copiada al VPS, verificada. Cal afegir el secret `SSH_DEPLOY_KEY` (i `VPS_HOST`, `VPS_USER`) a `github.com/112books/llumatics-web/settings/secrets/actions` perquè el workflow de deploy funcioni.
- **Text Instagram** — redactat text d'anunci en CA per al taller Iniciació al revelat del 31 oct. Publicat manualment per l'usuari.
- Deploy manual (`./scripts/deploy.sh`) operatiu: build Hugo 491 pàgines CA, rsync al VPS (exit 23 ignorat, normal).

### Fet aquesta sessió (2026-08-12)
**Waitlist alumnes + recordatori vals + FAQ laboratori + mapa Leaflet transport públic**

- **`static/admin/alumnes.php`** — panell PHP+SQLite de gestió de waitlist. Resum per taller amb alerta si ≥2 inscrits ("PROPOSA DATA"). Estats espera/contactat/confirmat/completat. Botó "Avisa" per enviar SMTP. Inserció manual. Auth: `llumatics`.
- **`form-handler.php`** (VPS, gitignored) — `type=avisa`: insereix a taula `waitlist` (UNIQUE email+taller), compta inscrits per taller, envia avís intern `[ACCIÓ] PROPOSA DATA` si ≥2. Waitlist comparteix `www/admin/vals.db`.
- **`static/admin/vals.php`** — botó "Recordatori" per enviar email en anglès al comprador d'un val actiu. Link "Alumnes" afegit a la topbar.
- **`static/admin/config.php`** (gitignored) — credencials SMTP Brevo extretes de tots els PHP. Clau Brevo rotada (`...xCp4hnW4vtjbWByy`) per secret exposat en push.
- **`static/admin/config.example.php`** — plantilla de config sense secrets (tracked).
- **FAQ laboratori independent** — afegida entrada FAQ a `content/{ca,es,en}/contacte/index.md`: "El laboratori és un temple, accés exclusiu per a tallers."
- **Mapa Leaflet** (`themes/llumatics/layouts/contacte/single.html`):
  - Base: CartoDB Light (`light_all`)
  - Marcador: logo SVG de Llumàtics (`static/images/llumatics-logo.svg`)
  - Transport: Overpass API — metro (vermell), tren/Rodalies (taronja), bus (blau), Bicing (verd)
  - Leaflet servit localment (`static/vendor/leaflet/`) per evitar bloqueig ad-blocker
  - Lliçó: operador `!=` a Overpass falla silenciosament; classificar metro vs tren al JS
  - Llegenda sota el mapa amb punt de color per a cada tipus de transport
  - Zoom: scroll normal = pàgina, Ctrl+scroll = zoom al mapa (comportament estàndard web)

**Incidència secrets:**
- Clau SMTP Brevo apareixia hardcodejada a `vals.php` i `alumnes.php` → GitHub push protection ho va bloquejar
- Solució: `git reset --soft` al commit net, extracció a `config.php` gitignored, rotació de clau a Brevo
- Pattern definitiu: tots els PHP d'admin fan `require_once __DIR__ . '/config.php'`

### Fet aquesta sessió (2026-08-11)
**Sistema de gestió de vals-regal + tracking de temps**

- **`static/admin/vals.php`** — panell PHP+SQLite per gestionar vals-regal. Login per sessió (password: `llumatics`). KPIs (actius, bescanviats, total emesos, volum €). Filtres per estat. Taula amb codi, taller, import, destinatari, comprador, dates, notes. Accions: bescanviat / cancel·lar / reactivar / nota inline. Formulari d'inserció manual. Precarrega automàtica dels 2 vals pendents en el primer arrencada.
- **`static/admin/index.html`** — afegit link "Vals-regal" a la topbar per navegar entre panells.
- **`themes/llumatics/layouts/_default/gift.html`** — `onApprove` de PayPal ara fa un tercer POST a `/form-handler.php` (type=`val`) per registrar cada venda automàticament.
- **`form-handler.php`** (VPS, gitignored) — nou handler `type=val`: valida codi, insereix a SQLite (`www/admin/vals.db`), calcula caducitat a +6 mesos.
- **Deploy**: `vals.php` i `index.html` via `scp`; `form-handler.php` via `scp`; `gift.html` via commit+push a `main`.
- **Tracking de temps** — skill `gestor-hores` activat. Directoris `.taques/llumatics/` i `.taques-central/` creats. ~1.8h registrades avui.

**Vals registrats manualment (precarregats al DB):**
| Codi | Taller | Import | Per a | Comprador | Compra | Caduca |
|------|--------|--------|-------|-----------|--------|--------|
| LLM-2026-0X2ZB | Aprende a controlar la luz (fonaments-iniciacio-puntual) | 220€ | Alejandra Céspedes Antolin | elenavigoolivan@gmail.com | 2026-07-17 | 2027-01-17 |

> **Control de cursos:** l'estat viu de les sessions i dels vals és a `docs/control-cursos.md`. Aquí només hi ha el registre històric.
| LLM-2026-OPUH9 | Introduction to darkroom printing | 170€ | Nataliia Lisohurska | mdkisselgof@gmail.com | 2026-08-11 | 2027-02-11 |

### Fet aquesta sessió (2026-07-08) — continuació
**Avisa'm: sistema de confirmació complet**

- **form-handler.php** (gitignored, desplegat via scp): flux definitiu:
  1. SMTP (Brevo relay) → avís intern a `hola@llumatics.com` (taller + email + data)
  2. API Brevo `/v3/smtp/email` → confirmació HTML al subscrit amb nom del taller
  3. API Brevo `/v3/contacts` → contacte afegit a llista #5 (Waitlist tallers)
- **Brevo Automation #2** — desactivada (enviava mail duplicat amb taller buit; l'API Brevo contactes no dispara automacions)
- **Brevo IP autoritzada** — 82.98.166.123 (VPS Dinahosting) autoritzada per a API keys
- **Filtre anti-spam Dinahosting** — whitelist `hola@llumatics.com` al panell de control i a Roundcube. Si segueix a spam, obrir ticket a Dinahosting.
- **Pendent app gestió alumnes** — PHP+SQLite: waitlist per taller, comptador inscrits per taller, proposta de grup GDPR-compliant (veure memory)

### Fet aquesta sessió (2026-07-07 / 08)
**Tallers nous + lightbox + email autenticació**

- **Taller Fotollibre: del concepte a la materialització** — fitxa pública CA/ES/EN publicada (`estat: actiu`, `sota_demanda: true`, `preu_1: 620`). Tres sessions de 4h amb 112books.eu com a acompanyament d'impressió. Affinity Publisher (gratuït des de 2024).
- **Taller Del Carrer al Llibre** — fitxa publicada CA/ES/EN (`estat: proxim`, `proper_inici: Octubre 2026`). 12 sessions mensuals, màx. 6 persones. Preu semestral i anual amb escala 1-4+ alumnes.
- **data/recorregut.yaml** — substituït `carrer-i-mirada` (en_construccio) per `del-carrer-al-llibre` (actiu) a la línia `practica`; afegit `fotollibre` a continuació.
- **Blog** — 2 posts nous: `del-carrer-al-llibre-nou-curs.md` i `fotollibre-del-concepte-a-la-materialitzacio.md`, amb `course_ref` i links inline als tallers.
- **Imatges fotollibre** — `fotollibre-4/5/6.tif` convertits a JPG (max 1200px, ~250-400KB). Frontmatter CA/ES/EN actualitzat.
- **Lightbox galeria** — JS afegit a `main.js` (`.js-lightbox-trigger` + `data-gallery`). CSS i DOM ja existien. Navegació fletxes teclat, Escape per tancar.
- **form-handler.php** (gitignored, desplegat via scp) — correcció de text: "avisada/avisada" → "avisat/avisada", accents ("Llumàtics", "perquè", "política", "No és brossa", "compromís").
- **Email autenticació (SPF + DKIM + DMARC)** — mails de Brevo ja no van a spam:
  - SPF: afegit `include:spf.brevo.com` al registre TXT de llumatics.com a Dinahosting
  - DKIM: domini llumatics.com verificat a Brevo (Senders & IPs → Domains → Authenticated)
  - DMARC: registre actualitzat amb `rua` de Brevo i tornant a `p=reject`:
    `v=DMARC1; p=reject; rua=mailto:hola@llumatics.com,mailto:rua@dmarc.brevo.com; ruf=mailto:hola@llumatics.com; fo=1`

**Pendent comunicació:**
- [ ] Post per a 112books.eu anunciant la col·laboració al taller Fotollibre
- [x] Newsletter — retirat del web el 2026-11-17 (sense subscripció ni enviament periòdic)

### Fet aquesta sessió (2026-06-01)
**Instagram — Posts pilot publicats + perfil optimitzat + Meta Developer App iniciada**

- **3 posts taller 13 juny** publicats/programats a Instagram via Meta Business Suite:
  - Post 1 (Anunci): publicat avui
  - Post 2 (Procés): programat per al 6 de juny
  - Post 3 (Recordatori): programat per a l'11 de juny
- **Perfil Instagram** optimitzat: bio, nom amb accent, lloc web `llumatics.com`
- **Meta Developer App** iniciada a `developers.facebook.com` — nom: `Llumatics Publisher`, use case: "Manage messaging & content on Instagram". **Pendent:** connectar el business portfolio correcte (el que té el compte Instagram de Llumàtics) i completar la creació.

**Pendent per a la propera sessió:**

1. **Meta Developer App** — tornar a `developers.facebook.com`, trobar l'app guardada, connectar el business portfolio i completar la configuració
2. **Token Instagram** — Graph API Explorer → permisos `instagram_basic` + `instagram_content_publish` + `pages_read_engagement` → intercanviar per token de llarga durada (~60 dies)
3. **Instagram User ID** — `GET /{page-id}?fields=instagram_business_account` via Graph API Explorer
4. **Make.com Escenari 1** — "Nou taller": webhook → captions → Instagram Graph API (3 posts) → email preview
5. **Make.com Escenari 2** — "Nova agenda": webhook → Posts 2 i 3 programats
6. **`.env` local** — `cp .env.example .env` + omplir els dos webhooks de Make.com
7. **SSH key sense contrasenya** per al VPS (per a `./scripts/deploy.sh`)
8. **Test end-to-end** — crear taller de prova, córrer `./scripts/deploy.sh`, verificar post a Meta Business Suite

### Fet aquesta sessió (2026-05-31)
**Instagram — Disseny i infraestructura de promoció automàtica de tallers**

- **Spec dissenyada i aprovada:** `docs/superpowers/specs/2026-05-30-instagram-promocio-tallers-design.md`
- **Pla d'implementació:** `docs/superpowers/plans/2026-05-31-instagram-promocio-tallers.md`
- **`scripts/deploy.sh`** — substitueix el rsync manual. Fa: build Hugo + rsync VPS + detecció de tallers/agenda nous + webhook Make.com. Executable, sense dependència de GitHub Actions.
- **`.env.example`** — plantilla per a les URLs dels webhooks de Make.com (el `.env` real va gitignored, l'usuari l'ha de crear)
- **`.gitignore`** — afegit `.env`
- **GitHub Actions descartats** — s'havien creat i revisat 3 workflows (deploy-production, instagram-taller, instagram-agenda) però eliminats per preferència de l'usuari: vol sistema independent i simple, sense dependències externes.
- **Posts pilot (13 juny)** — 3 posts redactats per a "Iniciació al revelat" (Cameras & Films). L'usuari els publicarà manualment a Meta Business Suite.

**Pendent per a la propera sessió — TASQUES MANUALS (requereixen l'usuari):**

1. **Perfil Instagram** — bio, foto, highlights (15 min, des del mòbil)
2. **Meta Developer App** — `developers.facebook.com` → crear app "Llumatics Instagram Publisher" → permisos `instagram_basic`, `instagram_content_publish`, `pages_read_engagement` → obtenir token llarga durada (~60 dies)
3. **Instagram User ID** — via Graph API Explorer: `GET /{page-id}?fields=instagram_business_account`
4. **Make.com — Escenari 1 "Nou taller"** — webhook → captions → Instagram Graph API (3 posts programats) → email preview a hola@llumatics.com
5. **Make.com — Escenari 2 "Nova agenda"** — webhook → Posts 2 i 3 programats relatius a la data
6. **Copiar URLs webhooks a `.env`** — `cp .env.example .env` i omplir `MAKECOM_INSTAGRAM_TALLER_WEBHOOK` i `MAKECOM_INSTAGRAM_AGENDA_WEBHOOK`
7. **SSH key per al deploy** — `ssh-keygen -t ed25519 -C "llumatics-deploy"` + `ssh-copy-id` al VPS (per poder usar `scripts/deploy.sh` sense contrasenya)
8. **Test end-to-end** — crear taller de prova, córrer `./scripts/deploy.sh`, verificar post a Meta Business Suite

**Posts pilot 13 juny — PUBLICAR MANUALMENT (urgent, queden 13 dies):**

| Post | Data | Imatge |
|------|------|--------|
| Anunci | Avui | `static/images/tallers/iniciacio-revelat.jpg` |
| Procés | 6 de juny | `static/images/tallers/iniciacio-revelat-1.jpg` |
| Recordatori | 11 de juny | `static/images/tallers/iniciacio-revelat-2.jpg` |

Els 3 textos estan a la conversa del 2026-05-30/31. Publicar a Meta Business Suite: `business.facebook.com/content_management`.

### Fet aquesta sessió (2026-05-29)
**SEO tècnic + recorregut acordió responsive**

- **SEO — 3 fixes crítics/alts:**
  - `head.html`: meta `noindex` renderitzat des del frontmatter (`noindex: true` o `robots: "noindex, nofollow"`)
  - `head.html`: `hreflang x-default` apuntant sempre a la versió CA
  - `robots.txt`: afegits blocs per `/privat/`, `/confirmat/` (CA/ES/EN) i AI crawlers (GPTBot, Google-Extended, Bytespider)
- **Recorregut formatiu — redisseny complet a acordió:**
  - `data/recorregut.yaml`: `trunk` reestructurat com a objecte (era llista plana); afegit `bloc` a `path_a` i `path_b`
  - `partials/recorregut.html`: reescrit complet — acordió data-driven, hub station, tronc comú obert per defecte, línies temàtiques, targeta especial, i18n CA/ES/EN, `en_construccio` + `avait`
  - `main.css`: reemplaçats ~375 línies CSS de timeline/metro per ~160 línies d'acordió. Colors automàtics via `data-bloc` i variables CSS existents
  - `main.js`: accordion toggle amb `aria-expanded`
  - Manteniment: afegir nova línia = 1 entrada YAML a `linies[]`
- Commit: `dda9d99d` — branca `develop` pujada a GitHub

**SEO pendent (mig prioritat):**
- [x] og:image fallback (resolt 2026-10-02: `defaultOgImage` + fallback a `/images/tallers/revelat-bn.jpg` a `head.html`)
- [x] og:site_name + twitter:card (resolt 2026-10-02, verificat a `head.html`)
- [x] og:locale per ES/EN (resolt 2026-10-02, verificat a `head.html`)

### Fet aquesta sessió (2026-05-09)
- [x] `fetch-analytics.php`: fix GoatCounter API v0 — endpoints i keys de resposta incorrectes
  - `/stats/refs` → `/stats/toprefs`
  - `$raw['browsers']` → `$raw['stats']` (ídem systems, sizes, locations, refs)
  - `norm_items`: llegir `item['count']` directament (no `stats[].daily`)
  - **Resultat:** navegadors, SO i dispositius ja apareixen al dashboard
- [x] `index.html`: KPI "pàg./sessió" → "mitjana/dia" (GoatCounter API v0 no exposa `total_unique`)
- [x] Deploy: rsync (exit 23 per admin) + `scp` directe de `fetch-analytics.php` i `index.html` al VPS

### Fet aquesta sessió (2026-05-05)
- [x] Adreça al footer sota el logo ("Nau Bostik, La Sagrera · Barcelona") → link a `/contacte/#com-arribar-hi`
- [x] Dashboard `/admin/`: KPI pàgines/sessió + secció localització de visites
- [x] Dashboard `/admin/`: token GoatCounter actualitzat, parsing `daily` corregit
- [x] Deploy admin: documentat que `static/admin/` cal scp directe (rsync els salta per exit 23)

### Fet aquesta sessió (2026-05-04 tarda)
- [x] Tutoria fotogràfica: preu per hora (`preu_hora: 60`), blocs de 2h/3h/4h, inclou químics, no inclou paper ni pel·lícula (12€/unitat)
- [x] Template `single.html`: taula de preus condicional per a tallers per hora vs. per alumnes (i18n complet CA/ES/EN)
- [x] i18n CA/ES/EN: keys noves `preu_hora_minim`, `durada_col`, `preu_col`, `preu_2h`, `preu_3h`, `preu_4h`
- [x] Tutoria fotogràfica: traduccions ES i EN amb nou frontmatter
- [x] Introducció al positivat: traduccions ES i EN (preu_1:170/2:97/3:72/4:61, 10 fulls RC)
- [x] Preus dels carretes unificats a 12€ en tots els tallers (CA/ES/EN)
- [x] 36 fitxers ES/EN (18 tallers) migrats del frontmatter antic al nou format (preu_1-4, durada_hores, estat, etc.)
- [x] Deploy a producció (llumatics.com) via rsync al VPS Dinahosting

### Fet aquesta sessió (2026-05-04)
- [x] Tallers de retrat: camp `preu_model: 50` (CA/ES/EN) — model opcional +50€ o el porta l'alumne
- [x] Info-box tallers: fila "Model" explícita (+50€ opcional / o portes el teu·la teva)
- [x] Secció "No inclòs" dels 3 tallers de retrat: afegida línia de model
- [x] Tallers info-box: "Lloc" → link "Llumàtics" amb color accent + subratllat, apunta a `/contacte/#com-arribar-hi`
- [x] Pàgina contacte: bloc dades (adreça/correu/instagram) mogut sota "Com arribar-hi", ordre adreça → correu → instagram
- [x] Pàgina `/gracies/` (CA/ES/EN, noindex) amb missatge contextual per `?from=contacte` i `?from=newsletter`
- [x] Formulari contacte: redirect a `/gracies/?from=contacte` via web3forms
- [x] Newsletter: redirect a `/gracies/?from=newsletter` (en lloc de missatge inline)
- [x] header.html: `.Site.Languages` → `site.Languages` (deprecation Hugo v0.156)
- [x] Flux de branques: sincronització `develop` ↔ `main` regularitzada

### Fet aquesta sessió (2026-05-02)
- [x] Dashboard `/admin/` amb estadístiques GoatCounter (password: `llumatics`)
- [x] GoatCounter tracking a totes les pàgines (`goatcounterSite = "llumatics"`)
- [x] robots.txt custom + humans.txt + `<link rel="author">`
- [x] 404: el "404" ara és visible + eyebrow "Error 404 · Vel·lada total"
- [x] Pàgina contacte: formulari duplicat eliminat, layout 2 columnes, anchor nav darkroom
- [x] Anchor nav contacte traduïda CA/ES/EN
- [x] Nota newsletter sota botó "Avisa'm" a les fitxes de taller
- [x] GDPR/LOPD: fonts autoallotjades (Inter + Playfair Display), OSM mapa lazy-load
- [x] Pàgines legals en ES i EN (avís legal, privacitat, cookies)
- [x] `waitlist.csv` (no a git) — Nuria Graell Bullich apuntada per a `retrat-6x6`

---

## Comandes útils

```bash
# Servidor local amb drafts
hugo server -D

# Build de producció
hugo --minify

# Crear nou taller
hugo new content ca/tallers/nom-taller/index.md

# Crear nova entrada d'agenda
hugo new content ca/agenda/taller-mes-any.md

# Llistar tot el contingut
hugo list all

# Verificar el build sense errors
hugo --templateMetricsHints

# Generar miniatures de les galeries (JPEG + WebP 360px)
python3 scripts/generate-thumbs.py

# Generar WebP de les imatges principals (image: del frontmatter)
python3 scripts/generate-webp.py
```

---

# Sessió 2026-04-20 — Resum de canvis

## Fitxers nous

### Tallers
- `content/ca/tallers/revelat-color-bn/index.md` — taller nou: revelat C-41 amb procés B/N
- `content/ca/tallers/guinneol/index.md` — taller nou: revelat amb cervesa Guinness
- `content/ca/tallers/copies-beers-developer/index.md` — taller nou: còpies a l'ampliadora amb Beers Developer

### Blog
- `content/ca/blog/guinneol-revelat-cervesa.md` — post: crònica del Guinneol (2017)
- `content/ca/blog/beers-paper-developer.md` — post: fórmula Beers Developer (2017)

## Fitxers modificats

### Templates
- `themes/llumatics/layouts/tallers/single.html` — afegida galeria amb lightbox, taula de preus preu_1/2/3/4, camps nous (nivell, continua_aprenent, prerequisits, lloc)
- `themes/llumatics/layouts/partials/course-card.html` — migrat a camps nous (nivell, durada_hores, preu_1/preu_4, estat)
- `themes/llumatics/layouts/blog/single.html` — afegida galeria amb lightbox i camp images

### Dades i configuració
- `themes/llumatics/i18n/ca.yaml` — hero_title, hero_subtitle, hero_eyebrow, section_blocs_subtitle, footer_tagline, footer_sub
- `CLAUDE.md` — actualitzat amb nous camps, fórmula de preus, sistema de galeria/lightbox, canals, estats

### Contingut (migració frontmatter)
- Tots els tallers existents migrats del frontmatter antic (levels/formats/price/related) al nou (nivell/tipus/preu_1-4/continua_aprenent)
- `camera-i-exposicio` eliminat (duplicat de fonaments-iniciacio-puntual)
- `fotografia-estenopèica` reanomenat a `fotografia-estenopeica` (slug sense accent)

## Estat actual dels tallers

| Slug | Estat |
|------|-------|
| fonaments-iniciacio-puntual | actiu |
| revelat-bn | actiu |
| revelat-color-bn | actiu ← NOU |
| guinneol | actiu ← NOU |
| copies-beers-developer | actiu ← NOU |
| copies-en-paper | actiu |
| revelat-i-positivat | actiu |
| revelats-experimentals | actiu |
| reveladors-artesanals | actiu |
| introduccio-al-positivat | actiu |
| digitalitzacio-escaner | actiu |
| fotografia-estenopeica | actiu |
| fotogrames-cianotipia | actiu |
| cianotipia | actiu |
| retrat-analogic | actiu |
| retrat-6x6 | actiu |
| hasselblad-500 | actiu |
| gran-format-4x5 | actiu |
| introduccio-gran-format | actiu |
| retrat-gran-format | actiu (externs) |
| iniciacio-revelat | actiu (externs) |
| fotografia-de-carrer | actiu |
| tutoria-fotografica | actiu |
| carrer-i-mirada | en-preparacio |

## Pendent (sessió 2026-04-20)

- Caffenol i Wineol — tallers independents per fer (com el Guinneol)
- Imatges que falten per a tallers nous (revelat-color-bn, guinneol, copies-beers-developer)
- Traduccions ES i EN — pendent per a tots els tallers
- `archetypes/tallers.md` — actualitzar amb el nou frontmatter
- `continua_aprenent` de `revelats-experimentals` — afegir guinneol, revelat-color-bn

---

## Comportament de l'agent

### Inici de sessió (casa o estudi)
Abans de fer qualsevol altra cosa, sincronitza amb GitHub:

```bash
git fetch origin
git status
```

Si la branca local va per darrere del remote, fes pull i resol els conflictes:

```bash
git pull origin main
# Si hi ha conflictes a CLAUDE.md o altres fitxers, resol'ls manualment
# i fes commit de la resolució abans de continuar
```

> Treballem des de dos ordinadors (casa i estudi). Sempre pot haver-hi canvis al remote que no tenim en local.

---

### Abans de qualsevol implementació
- **Cerca prèvia obligatòria:** Abans d'implementar qualsevol biblioteca, API, patró o
  tecnologia externa, cerca a internet la documentació oficial i casos d'ús reals actuals.
  No assumeixis que el que saps és la versió vigent.
- **Seguretat del 100%:** No implementis cap dependència externa, crida a API o integració
  de tercers fins que hagis confirmat que funciona tal com s'espera en la versió actual.
  Si tens dubtes, pregunta abans d'actuar.
- **Comprova la compatibilitat** amb les versions exactes del projecte abans de proposar
  qualsevol canvi que afecti dependències.

### Memòria de sessió (MEMORY.md)
- En iniciar una sessió, llegeix `MEMORY.md` si existeix per recuperar el context previ.
- En tancar o en arribar a un punt de pausa significatiu, actualitza `MEMORY.md` afegint
  una entrada nova al principi del fitxer amb aquest format:
  
YYYY-MM-DD
Fet: resum breu de les accions completades
Decisions: canvis d'arquitectura o criteris adoptats
Pendent: tasques que queden obertes per a la propera sessió

- No esborris entrades anteriors. `MEMORY.md` és un log acumulatiu de totes les sessions.
- `MEMORY.md` no s'inclou al build de Hugo (afegeix-lo a `.gitignore` si no vols que
aparegui al repositori públic).

### Sub-agents per a tasques feixugues
Utilitza sub-agents per a:
- Exploració àmplia del codebase (més de 5 fitxers implicats)
- Recerca web que requereixi múltiples cerques i síntesi
- Tasques paral·lelitzables independents (anàlisi de templates, traduccions, validació)
- Qualsevol tasca que pugui saturar el context principal
Mantén el context principal net i delega el treball pesat als sub-agents.

---

# Sessió 2026-09-14 — Alerta de tràfic

- Repositori `develop` sincronitzat amb `origin/develop` fins a `60cf1647`.
- Revisada l'alerta de caiguda setmanal a `/tallers/`, `/inici/` i `/blog/`.
- No es considera una incidència confirmada: les mostres són massa petites (22→15, 10→6 i 3→1 visites).
- Abans d'actuar, cal comparar 4-8 setmanes, validar impressions/clics/CTR/posició a GSC i comprovar què representa `/inici/`; la portada actual és `/`.

# Sessió 2026-04-22 — Resum de canvis

## Correccions

- **Galeria espais (bug crític):** `strings.Split` al shortcode `galeria.html` tenia els arguments invertits via pipe → galleries renderitzaven buides. Fix: `strings.Split .Inner "\n"` sense pipe.
- **Lloc als tallers:** camp "Lloc" a la info-box ara és un link. Llumàtics → `/espais/#com-arribar-hi`. Extern (Cameras & Films) → Google Maps amb adreça Carrer d'en Rosic 3.

## Funcionalitats noves

### Biblioteca collapsible (espais)
- Nou shortcode `{{% seccions-collapsibles %}}` — wrapa contingut Markdown en un `<div class="collapsible-sections">`
- JS a `main.js`: agrupa el contingut de cada `h2` en un panel i afegeix toggle al clic (FAQ-style)
- CSS: estil amb `+` / `−`, tot tancat per defecte
- Aplicat a les categories de la biblioteca a `content/ca/espais/_index.md`

### Sistema d'avisos per taller ("Avisa'm")
- Botó "Avisa'm quan hi hagi places →" a la info-box de cada taller (CTA terciari, estil ghost)
- Nou param `tallyFormAvisa` a `hugo.toml` (buit fins crear el formulari Tally)
- Fallback: mailto si el param no està configurat
- Concepte: waitlist per taller → tag a Brevo → avís quan es programi

### Newsletter al footer
- Banda horitzontal al footer amb formulari de subscripció inline
- Connectat a **web3forms** (clau ja existent a `hugo.toml`) → envia email a `hola@llumatics.com`
- Quan `tallyFormNewsletter` tingui ID → mostra botó Tally en lloc del formulari nadiu
- Responsive: columna en mòbil

## Arquitectura del sistema d'avisos (concepte documentat)

```
Visitant al taller
  ├── "Sol·licita una data"  → vol reservar ara     → Tally form → Brevo
  ├── "Fer una consulta"     → vol parlar           → Tally form / mailto
  └── "Avisa'm"             → interès futur        → Tally form → Brevo (tag = slug-taller)

Quan hi ha 2+ interessats en un taller:
  → Filtrar a Brevo per tag
  → Enviar avís als interessats
  → Promo a xarxes socials per omplir places
  → Si s'omple → crear entrada d'agenda (estat: active)
```

## Fitxers modificats

| Fitxer | Canvi |
|--------|-------|
| `themes/llumatics/layouts/shortcodes/galeria.html` | Fix strings.Split |
| `themes/llumatics/layouts/shortcodes/seccions-collapsibles.html` | NOU |
| `themes/llumatics/layouts/tallers/single.html` | Lloc amb links + botó Avisa'm |
| `themes/llumatics/layouts/partials/footer.html` | Banda newsletter |
| `themes/llumatics/assets/css/main.css` | Collapsible + newsletter-band + btn--ghost |
| `themes/llumatics/assets/js/main.js` | Collapsible JS + web3forms real |
| `content/ca/espais/_index.md` | Biblioteca amb shortcode collapsible |
| `hugo.toml` | tallyFormAvisa + comentari |


## incidència amb formulari de contacte 11/04/2026

Entesos. Versió sobria i directa.

⸻

Llumàtics — Formulari de contacte Web3Forms

Incidència resolta i documentació

Context

El formulari de contacte no enviava missatges correctament en producció. El navegador retornava:

* POST https://api.web3forms.com/submit 400 (Bad Request)
* Missatge d’error a la interfície: “Error enviant el formulari”

El problema afectava només el formulari de contacte, no el newsletter.

⸻

Causes identificades

1. Duplicació de access_key

Es trobaven dues declaracions del mateix camp:

<input type="hidden" name="access_key" ...>

Això generava un payload inconsistent per Web3Forms.

Solució: eliminació d’un dels camps i manteniment d’una única clau.

⸻

2. Camp botcheck incorrecte

Inicialment definit com a checkbox ocult:

<input type="checkbox" name="botcheck">

Aquest format podia generar valors inesperats o ser interpretat com spam.

Solució: substitució per:

<input type="hidden" name="botcheck" value="">

⸻

3. Camp de missatge no estàndard

El camp utilitzava:

name="missatge"

Web3Forms espera preferentment:

name="message"

Solució: normalització del nom del camp.

⸻

4. Errors residuals de JavaScript

Es van detectar i eliminar:

* fragments de codi invàlid (...)
* duplicació de listeners de submit
* possibles conflictes d’abast del formulari

⸻

5. Error secundari de consola

A listener indicated an asynchronous response...

No està relacionat amb el formulari. Prové d’extensions del navegador o eines de desenvolupament.

⸻

Estat final

* Enviament de formulari operatiu
* Web3Forms accepta correctament les peticions
* Sense errors 400
* Newsletter sense afectació
* JavaScript estable

⸻

Aprenentatges

* Web3Forms és sensible a duplicats i camps no esperats
* Un sol camp incorrecte pot invalidar tot el request
* Els errors 400 en aquest context són gairebé sempre de payload, no de JS
* Cal evitar duplicacions en hidden inputs i normalitzar noms de camps

⸻

Tasques pendents

Interfície

* Afegir feedback d’estat clar en enviament (èxit/error)
* Millorar estat de “loading” del botó
* Substituir alertes per missatges inline

⸻

Formulari

* Millorar validació abans d’enviament
* Evitar doble submit (bloqueig del botó)
* Opcional: millorar sistema anti-spam (honeypot o temps mínim)

⸻

Depuració i manteniment

* Opcional: logging de payload en entorn de desenvolupament
* Revisió futura d’unificació de formularis del lloc

⸻

Conclusió

El problema no era estructural del projecte sinó una combinació de camps duplicats i incompatibilitats amb l’esquema esperat per Web3Forms. Un cop corregit, el sistema funciona de forma estable.

⸻

## graphify

This project has a knowledge graph at graphify-out/ with god nodes, community structure, and cross-file relationships.

Rules:
- For codebase questions, first run `graphify query "<question>"` when graphify-out/graph.json exists. Use `graphify path "<A>" "<B>"` for relationships and `graphify explain "<concept>"` for focused concepts. These return a scoped subgraph, usually much smaller than GRAPH_REPORT.md or raw grep output.
- If graphify-out/wiki/index.md exists, use it for broad navigation instead of raw source browsing.
- Read graphify-out/GRAPH_REPORT.md only for broad architecture review or when query/path/explain do not surface enough context.
- After modifying code, run `graphify update .` to keep the graph current (AST-only, no API cost).
