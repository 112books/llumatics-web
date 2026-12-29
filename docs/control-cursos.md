# Control de cursos

Registre de sessions impartides i programades, amb l'origen de la inscripció (val-regal,
pagament, invitació) i l'estat del codi associat.

- **Aquest fitxer** és la vista de conjunt, la que es llegeix i s'actualitza a mà.
- **/admin/vals.php** (SQLite admin/vals.db al VPS) és l'estat operatiu dels vals:
  actiu / bescanviat / cancel·lat.
- **/admin/alumnes.php** és la waitlist per taller.

Quan es fa una sessió, s'anota aquí i es marca el val com a bescanviat al panell.

## Sessions

| Data | Hora | Taller | Alumne | Origen | Codi | Import | Estat |
|------|------|--------|--------|--------|------|--------|-------|
| 2026-11-23 | 10:00–14:00 | Taller d'iniciació a la fotografia analògica | Alejandra Céspedes Antolin · alejandracean@gmail.com | val-regal | LLM-2026-0X2ZB | 220 € | Programada |
| 2026-12-21 | 17:00–20:00 | Introducció al positivat | Leo (Lleonard Avalos) · lleonard.avalos@gmail.com + Sara López | directe (Bizum) | — | 194 € (97 € × 2) | **Pagat** (Bizum rebut el 15/12) · **Fet** (sessió del 21/12) |
| 2027-02-06 | 10:00–13:00 | Introducció al positivat | Nataliia Lisohurska · lisohurska.n@gmail.com | val-regal | LLM-2026-OPUH9 | 170 € | **Programada** (val) |

### Notes de la sessió del 06/02/2027

- Alumna: **Nataliia Lisohurska** (signa *Natalia*), correu **lisohurska.n@gmail.com**.
  1 plaça, sessió privada (u a u).
- Taller [introduccio-al-positivat](/tallers/introduccio-al-positivat/), 3 h,
  **dissabte 6 de febrer de 2027, 10:00–13:00**, a Llumàtics (Nau Bostik).
- **Val-regal LLM-2026-OPUH9** (regal d'aniversari de Michael Kisselgof, comprat el
  2026-08-11, **caduca l'11/02/2027**): 170 € = `preu_1` → **no cal cobrar res**.
- El 6 de febrer és **l'únic dissabte dins de la validesa del val** (els altres dissabtes
  de febrer —13, 20 i 27— ja són després de l'11/02). Ella serà fora de Barcelona tot el gener.
- **2026-12-21 — data acordada** per Joan. Resposta de confirmació en esborrany a
  `docs/correu/2026-12-21-natali-lisohurska-val-opuh9.md` (matí 10–13 h; s'ofereix la
  tarda 17–20 h com a alternativa).
- **Agenda del web** — `content/{ca,es,en}/agenda/introduccio-al-positivat-2027-02-06.md`,
  `status: "full"` i `max_places: 1`: surt a /agenda/ amb la insígnia *Complet*, no ofereix
  inscripció i no apareix al bloc de dates de la fitxa (que només llista les `active`).
  L'`.ics` és estàtic: `static/calendar/introduccio-al-positivat-2027-02-06-{ca,es,en}.ics`
  (l'ICS automàtic del tema només es genera per a les dates `active` de la fitxa).
- Material: negatius de 35 mm revelats si en té (si no, negatius de mostra). Paper,
  químics i ampliadora inclosos.
- **2026-12-22 — val marcat com a *bescanviat* a `vals.db`** (backup previ
  `www/admin/vals.db.bak-20261222`), amb `notes`: «Sessió 06/02/2027 10:00-13:00 ·
  lisohurska.n@gmail.com · val bescanviat en reservar la sessió».

### Notes de la sessió del 21/12/2026

- Alumne: **Leo (Lleonard Avalos)**, correu **lleonard.avalos@gmail.com**, amb
  **Sara López** d'acompanyant. 2 places de 4.
- Taller [introduccio-al-positivat](/tallers/introduccio-al-positivat/), 3 h,
  **dilluns 21 de desembre, 17:00–20:00**. L'11/12 se'ls havia ofert 17–19 h per error;
  el 14/12 es corregeix a 17–20 h (la durada de la fitxa són 3 h i el preu en depèn).
- **194 € = 97 €/persona** (`preu_2`), impostos inclosos. Pagament **per avançat**:
  Bizum (687 836 757) o transferència amb IBAN; **PayPal fora** (comissió).
- **Límit de pagament: dijous 17/12/2026** (les 72 h de la política de cancel·lació
  cauen el divendres 18 a les 17 h). Si no arriba el pagament, la data s'allibera.
- **2026-12-15 — pagat.** Leo confirma per correu que ha fet el Bizum i n'adjunta
  la captura del justificant; el mateix dia arriba l'avís d'ingrés de **194 €** al
  telèfon (687 836 757). Cobrat, plaça confirmada.
- **2026-12-15 — correu de confirmació enviat**
  (`docs/correu/2026-12-15-leo-positivat-pagament-confirmat.md`): pagament confirmat,
  adreça de la Nau Bostik, **accés trucant o per WhatsApp al 687 836 757** en arribar
  (Joan baixa a buscar-los) i què cal portar (negatius de 35 mm si en tenen).
  **L'accés al material no es va incloure**: queda pendent d'enviar.
- Esborrany del correu: `docs/correu/2026-12-14-leo-positivat-21-desembre.md`.
- Dubte resolt a l'11/12: es poden fer còpies B/N a partir de negatius de color, amb
  ajustos de contrast i filtres.
- **2026-12-15 (22:57) — resposta de Leo**: l'acompanyant es diu **Sara López** i confirma que **no fa falta factura**. Resposta breu pendent (confirmar el nom apuntat i que no cal factura).
- **2026-12-15 — material revisat** (`content/ca/privat/introduccio-al-positivat-doc.md`)
  segons les notes de Joan i els seus PDF antics (quarto fosc, marginador, només RC,
  portanegatius, diafragma i enfocament, productes màgics, màscares i cremat i
  bibliografia).
- **2026-12-15 — traduccions ES/EN del material** — `content/es/privat/introduccio-al-positivat-doc.md`
  (cuarto oscuro, portanegativos, máscaras y quemado) i `content/en/privat/introduccio-al-positivat-doc.md`
  (the darkroom, easel, dodging and burning). Les tres versions tenen les mateixes 11 seccions.
- Còpies per a Joan (sense nom d'alumne):
  `pdf/introduccio-al-positivat/introduccio-al-positivat-{ca,es,en}.pdf` (8 p. cadascuna),
  generades el 2026-12-15 amb `python3 scripts/generate-doc-pdf.py introduccio-al-positivat --lang all`.
- Material: `content/ca/privat/introduccio-al-positivat-doc.md` — l'accés
  (/tallers/introduccio-al-positivat/privat/) queda pendent d'enviar (el pagament ja
  és cobrat i la plaça confirmada).
- **2026-12-21 — sessió feta** (17–20 h, Leo + Sara López).
- **2026-12-21 — lliurament del material ENVIAT** (`docs/correu/2026-12-21-leo-positivat-material-lliurament.md`):
  enllaç de la pàgina privada (`/tallers/introduccio-al-positivat/privat/`), els dos
  PDF nominals adjunts (`leo-positivat-ca.pdf` i `sara-lopez-positivat-ca.pdf`) i
  l'enllaç de la ressenya de Google (`https://g.page/r/CRWgnPBp1N1uEBM/review`).
  Substitueix l'esborrany del 15/12 de la resposta del nom de l'acompanyant.
- **2026-12-21 — PDFs nominals**: `pdf/alumnes/2026-12-21/leo-positivat-ca.pdf` i
  `…/sara-lopez-positivat-ca.pdf` (8 p. cadascun, coberta «Preparat per a: …»),
  generats amb `python3 scripts/generate-doc-pdf.py introduccio-al-positivat --lang ca --name "…" --out <tmp>`.

### Notes de la sessió del 23/11/2026

- Alumna: **Alejandra Céspedes Antolin**, correu **alejandracean@gmail.com**.
- El taller és el que el val identifica com a «Aprende a controlar la luz»: la fitxa
  [fonaments-iniciacio-puntual](/tallers/fonaments-iniciacio-puntual/), 4 h, 1 alumna.
- Val comprat el **2026-07-17** per elenavigoolivan@gmail.com (correu del comprador,
  no de l'alumna); caduca el **2027-01-17**.
- Material: càmera analògica (se'n pot deixar una), carret de 35 mm B/N, plató.
- **2026-11-22** — val passat a *bescanviat* a vals.db (backup: vals.db.bak-20261122),
  amb el nom complet de l'alumna i les notes de la sessió.
- **2026-11-22** — alta a la waitlist de revelat-bn (id 11, estat *espera*).
- Document de l'alumne **v2 publicat al web** el 22/11/2026 a
  /tallers/fonaments-iniciacio-puntual/privat/doc/ (després del formulari, amb el nom a la URL).
- Còpia nominal del material per a ella (v2, 18 p.):
  pdf/alumnes/2026-11-23/alejandra-cespedes-iniciacio-ca.pdf
- Guia per impartir la classe: pdf/fonaments-iniciacio-puntual/fonaments-iniciacio-puntual-guia-professor-ca.pdf (5 p.)

### Correu de lliurament (esborrany)

**Assumpte:** El teu material del taller d'iniciació — Llumàtics

Hola Alejandra,

Gràcies per venir al laboratori. Aquí tens la documentació del taller: el resum del
que vam fer, les taules d'exposició, sis exercicis per continuar amb el carret i la
bibliografia per si vols aprofundir.

Tres coses que et poden anar bé:

- El carret no l'obris i revela'l aviat. Si vols, ho fem al Taller de Revelat B/N.
- Apunta cada foto en una llibreta (número, obertura, velocitat): quan arribi el
  negatiu entendràs per què cada foto ha sortit com ha sortit.
- Quan el tinguis revelat, porta el full de contactes i els mirem junts.

Qualsevol dubte, respon a aquest correu.

Bona llum,
Joan
Llumàtics · Nau Bostik, La Sagrera · llumatics.com

P.D. Si t'ha agradat el taller, una ressenya a Google ens ajuda molt:
https://g.page/r/CRWgnPBp1N1uEBM/review

## Vals-regal

| Codi | Taller | Import | Per a | Comprador | Compra | Caduca | Estat |
|------|--------|--------|-------|-----------|--------|--------|-------|
| LLM-2026-0X2ZB | Taller d'iniciació a la fotografia analògica | 220 € | Alejandra Céspedes Antolin · alejandracean@gmail.com | elenavigoolivan@gmail.com | 2026-07-17 | 2027-01-17 | **Bescanviat** (sessió 23/11/2026) |
| LLM-2026-OPUH9 | Introduction to darkroom printing | 170 € | Nataliia Lisohurska | mdkisselgof@gmail.com | 2026-08-11 | 2027-02-11 | **Bescanviat** (sessió 06/02/2027) — marcat a `vals.db` el 2026-12-22 |
| LLM-2026-M9LB5 | Guinneol: develop with Guinness | 120 € | Steve Gussenhoven | Adèle Gussenhoven · danse.adele@gmail.com | 2026-12-22 | 2027-06-22 | **Actiu** (regal de Nadal) |

### Notes del val LLM-2026-OPUH9

- **2026-12-21 — escriu la destinatària** pel formulari de contacte (en anglès, des de
  **lisohurska.n@gmail.com**, la compradora és mdkisselgof@gmail.com): *«I have a gift
  certificate and wanted to use it — Introduction to darkroom printing —
  LLM-2026-OPUH9 — could you please let me know when I can use it?»*. 1 alumne, horari
  indiferent.
- El val **cobreix la plaça sencera**: 170 € = `preu_1` actual de
  [introduccio-al-positivat](/tallers/introduccio-al-positivat/) (3 h, màx. 4,
  sota demanda). **No cal cobrar res.** Si vol venir amb algú, la segona plaça són 97 €.
- **Caduca el 2027-02-11** (6 mesos des del 2026-08-11): queden ~7 setmanes.
- Cap data programada del taller al web (és sota demanda) → cal oferir-li dates.
- **Dates (decidit el 2026-12-21)**: a partir del gener, **des de l'11 de gener de 2027**
  (dilluns); ens hi adaptem. Cal preguntar-li **setmana i/o dissabte** i **matí o tarda**.
- **2026-12-21 — resposta de l'alumna**: **el gener és fora** (serà fora de Barcelona) i
  demana si pot ser **al febrer**; **dissabte li va bé, a qualsevol hora**.
  Com que el val caduca l'**11/02**, l'**únic dissabte dins de la validesa és el 6 de febrer
  de 2027**. Esborrany de resposta amb aquesta data:
  `docs/correu/2026-12-21-natali-lisohurska-val-opuh9.md`. Si el 6/02 no li va bé, cal
  decidir si s'allarga el val.
- **2026-12-21 — respost** (en anglès). Esborrany i text enviat:
  `docs/correu/2026-12-21-natali-lisohurska-val-opuh9.md`. Se li diu que el val és bo
  fins l'11/02/2027, que el taller és sota demanda, que **a partir de l'11 de gener de 2027**
  ens hi adaptem, i se li pregunta **setmana o dissabte** i **matí o tarda**.
  **No se li ha ofert la segona plaça de 97 €** (tret del correu per decisió de Joan).

### Notes del val LLM-2026-M9LB5

- **2026-12-22, 16:45 — venut per PayPal a `/en/regala/`**: **Adèle Gussenhoven**
  (`danse.adele@gmail.com`) compra un val-regal de **120 €** per al taller
  [guinneol](/tallers/guinneol/) (**Guinneol: develop with Guinness**), **per a
  Steve Gussenhoven** i amb el missatge **«Merry Christmas!»** — és un **regal de Nadal**.
  La mateixa Adèle havia escrit el 19/12 preguntant com es comprava el val
  (`docs/correu/2026-12-19-adele-gussenhoven-guinneol-val-regal.md`).
- **El val el va crear el flux del web** (formulari → PayPal `onApprove` →
  `POST /form-handler.php` tipus `val`), comprovat a `www/admin/vals.db` (SSH, només
  lectura): `id 37`, `estat actiu`, `data_compra 2026-12-22`, `data_caducitat 2027-06-22`,
  `paypal_order 0P313013JR484972S`, `created_at 2026-12-22 16:45:46`, `notes` buides.
  L'avís de PayPal porta la transacció `6NT12667XG716712F` i l'import de 120,00 €.
- **Cobreix la plaça sencera**: 120 € = `preu_1` actual de Guinneol (2 h, màx. 4, **sota
  demanda**, intermedi). **No cal cobrar res**; si vol venir amb algú, la segona plaça són
  68 € (`preu_2`) — **no s'ha ofert al correu**.
- **Caduca el 2027-06-22** (6 mesos des del 22/12/2026): té tot el 2027 per endavant.
- **Cap data programada**: Guinneol és sota demanda, així que el destinatari ha d'escriure
  per pactar dia (sense agenda fins que hi hagi data).
- **Adèle ja té el codi**: el correu automàtic de `form-handler.php` li va arribar el mateix
  22/12 i la pantalla d'èxit li va ensenyar el **val imprimible**. El correu automàtic **li va
  arribar en català** (l'assumpte i el cos eren escrits a mà en català) tot i comprar des de
  `/en/regala/`.
- **2026-12-22 (vespre) — correu traduït i reenviat en anglès**: `llum_val_buyer_mail()`
  (`mailer.php`) fa l'assumpte, el títol, el cos i el text pla en **CA/ES/EN** segons el camp
  `lang` de la pàgina de compra, amb la caducitat com a data llegible i el botó cap al
  `/regala/` de l'idioma; l'avís intern continua en català i ara porta `Idioma`. Pujat a mà
  al VPS (`mailer.php` i `form-handler.php`, còpies `*.bak-20261222`) i **reenviat a Adèle
  amb un `POST` a `/form-handler.php`** (`type=val`, `lang=en`): `{"ok":true}`, cap fila nova.
- **2026-12-27 — text personal ENVIAT a Adèle** (en anglès, del VPS amb `llum_send_html()`): codi,
  taller, validesa, com es demana dia i l'enllaç de la fitxa EN. Text i seguiment a
  `docs/correu/2026-12-22-adele-gussenhoven-val-m9lb5.md`.
- **2026-12-29 — Adèle respon i agraeix** (en anglès): ha compartit el val i tota la informació
  amb **Steve** i escriuran si tenen cap dubte. Cap pregunta ni cap data proposada: **no cal
  respondre-hi**. El fil queda tancat a l'espera que **Steve** escrigui per pactar el dia
  (llavors: sessió privada a l'agenda i val marcat com a *bescanviat*).
- **Adreça postal de la compradora** (a l'avís de PayPal): 23 Rue Emile Zola, 92240
  Malakoff, França — només per si es vol enviar el val imprès per correu ordinari; el flux
  normal és imprimir-lo des del navegador.

## Pendent

- [x] **Val LLM-2026-OPUH9 (Natali Lisohurska)** — **respost el 2026-12-21**: val vàlid
      fins l'11/02/2027, taller sota demanda, sessions a partir de l'11/01/2027; se li
      pregunten dia (setmana o dissabte) i franja (matí o tarda).
      Detall a `docs/correu/2026-12-21-natali-lisohurska-val-opuh9.md`.
- [x] **Val LLM-2026-OPUH9** — **data tancada el 2026-12-21**: **dissabte 6 de febrer de
      2027, 10:00–13:00** (l'únic dissabte abans de la caducitat, 11/02/2027). Fila a la
      taula de sessions posada i agenda publicada (`status: full`).
- [x] **Val LLM-2026-OPUH9** — **confirmació enviada el 2026-12-22** (dissabte 6 de febrer de
      2027, 10:00–13:00, adreça, accés i enllaç del calendari).
- [x] **Val LLM-2026-OPUH9** — **marcat com a *bescanviat* a `vals.db` el 2026-12-22**
      (backup previ `www/admin/vals.db.bak-20261222`). `notes`: «Sessió 06/02/2027 10:00-13:00 ·
      lisohurska.n@gmail.com · val bescanviat en reservar la sessió».
- [ ] Enviar el correu de lliurament amb el PDF adjunt, després de la sessió.
- [ ] Enganxar el full de contactes quan es reveli el carret.
- [x] **Sessió del 21/12**: correu de resposta enviat el 2026-12-14 amb l'IBAN i el
      telèfon de Bizum (`docs/correu/2026-12-14-leo-positivat-21-desembre.md`).
- [x] **Sessió del 21/12**: 194 € cobrats per Bizum el 2026-12-15 (captura del
      justificant rebuda per correu). Plaça confirmada.
- [x] **Sessió del 21/12**: correu de confirmació **enviat** el 2026-12-15
      (`docs/correu/2026-12-15-leo-positivat-pagament-confirmat.md`): pagament
      confirmat, adreça, accés trucant o per WhatsApp al 687 836 757 i què cal portar.
- [x] **Sessió del 21/12**: fer-los arribar l'accés al material
      (/tallers/introduccio-al-positivat/privat/) **després** de la sessió, amb el
      correu de lliurament i el PDF nominal — **ENVIAT el 2026-12-21**
      (`docs/correu/2026-12-21-leo-positivat-material-lliurament.md`): enllaç de la
      pàgina privada, els dos PDF nominals adjunts (`pdf/alumnes/2026-12-21/`) i
      l'enllaç de la ressenya de Google (`https://g.page/r/CRWgnPBp1N1uEBM/review`).
- [x] **Sessió del 21/12**: apuntar el nom de l'acompanyant — **Sara López** (correu de Leo del 2026-12-15, 22:57). També confirma que **no cal factura**.
- [x] **Sessió del 21/12**: resposta a Leo del nom de l'acompanyant — **superada** pel
      correu de lliurament del 2026-12-21
      (`docs/correu/2026-12-21-leo-positivat-material-lliurament.md`), que ja dona Sara
      López per apuntada i el «sense factura» per confirmat.
- [x] **Sessió del 21/12**: la factura queda descartada (Leo no en vol, confirmat el 2026-12-15).
- [x] Decidir la política de devolució quan algú cancel·la sense ajornar — **fet el
      2026-12-16**: opció A publicada a la FAQ `/contacte/#cancelacio` i al manual
      (≥72 h íntegra o canvi; 24–72 h canvi gratuït un cop o 50 %; <24 h res; si
      cancel·lem nosaltres, íntegra o data nova; força major cas per cas).
- [x] Netejar el PayPal del manual `docs/manuals/operacions-pagaments.md` (secció 1),
      que ja no és una opció de pagament — **fet el 2026-12-16**: Bizum o transferència
      (i també els reemborsaments). PayPal queda només al val-regal.
- [ ] **Òscar Javierre (consulta web, 2026-12-19)** — vol regalar alguna cosa creativa a la seva noia; resposta enviada el 19/12 (`docs/correu/2026-12-19-oscar-javierre-val-regal.md`). Si compra un **val-regal**: comprovar l'alta a `/admin/vals.php` i apuntar-la a la taula de «Vals-regal» d'aquest fitxer. Si tria un taller amb data (Film Swap 16/01/2027), confirmar plaça i càmera de 35 mm pròpia; si en tria un de sota demanda, pactar dia.
- [x] **Adèle Gussenhoven (consulta web, 2026-12-19)** — volia un **val-regal per al taller Guinneol** (2 h, 120 € 1 persona); resposta enviada el 19/12 amb el flux de `/en/regala/` (`docs/correu/2026-12-19-adele-gussenhoven-guinneol-val-regal.md`). **Va comprar el val el 2026-12-22** (PayPal, 120 €) → codi **`LLM-2026-M9LB5`**, per a **Steve Gussenhoven**, missatge «Merry Christmas!», **actiu** a `vals.db` (`id 37`), caduca el **2027-06-22**. Fila a la taula de «Vals-regal» i notes del val. **Regal de Nadal.**
- [x] **Val LLM-2026-M9LB5** — **confirmació reenviada en anglès el 2026-12-22 (18:30)**: Adèle havia rebut el correu automàtic **en català** tot i comprar des de `/en/regala/`. Es va traduir el correu (vegeu el pendent de sota) i es va reenviar amb un `POST` a `/form-handler.php` (`type=val`, `lang=en`): `{"ok":true}`, cap fila nova a `vals.db`. El **text personal** es va enviar el 2026-12-27 (text i seguiment a `docs/correu/2026-12-22-adele-gussenhoven-val-m9lb5.md`).
- [ ] **Val LLM-2026-M9LB5** — quan Steve (o Adèle) escrigui per fer el taller: pactar dia, publicar la sessió a l'agenda com a **sessió privada** (`status: "full"` + `max_places: 1`, amb els `.ics` a mà) i **marcar el val com a *bescanviat*** a `vals.db`. *Adèle ha confirmat el 2026-12-29 que ja ha passat el val i la informació a Steve — ara la pilota és a la seva teulada; cap resposta pendent per part nostra.*
- [x] **Correu automàtic del val-regal en català** — **FET el 2026-12-22**: `llum_val_buyer_mail()` a `mailer.php` construeix assumpte, títol, cos i text pla en **CA/ES/EN** segons el camp `lang` de la pàgina (`/regala/`, `/es/regala/`, `/en/regala/`), amb la caducitat com a data llegible i el botó cap al `/regala/` de l'idioma. L'avís intern continua en català i ara porta el camp `Idioma`. Pujat a mà al VPS (`mailer.php` i `form-handler.php`, còpies `*.bak-20261222`). Manual actualitzat: `docs/manuals/operacions-pagaments.md` §2.
- [ ] **Canvi pendent: Guinneol hauria de ser de 3 h, no de 2 h** — **es deixa sense tocar, sense data prevista** (Joan, 2026-12-19: no es fa ara perquè Adele Gussenhoven el vol regalar i quedaria lleig canviar-lo després d'haver-li dit 2 h i 120 €; 2026-12-20: es planteja fer-ho en una setmana i es descarta). Quan es faci: `durada_hores: 3` a `content/{ca,es,en}/tallers/guinneol/index.md` i preus nous amb la fórmula (3 × 50 + 20 = 170 €): **170 / 97 / 73 / 61 €**. El cos de la fitxa no diu cap durada, així que només cal tocar el frontmatter. Val a dir què es fa amb un val de 120 € ja emès (respectar-lo o demanar la diferència). **Nota (2026-12-22):** ja n'hi ha un de venut — **`LLM-2026-M9LB5`** (120 €, Guinneol, per a Steve Gussenhoven, actiu fins al 2027-06-22).

- [x] **Lukas Calefice (correu del 2026-12-20, trobat a SPAM el 2026-12-23) — RESPOST el 2026-12-23** — vol **dues places al Film Swap** (obertura 16/01/2027 10–13 h, intercanvi 20/02 11–12 h, cloenda 20/03 11–12 h). **Cap inscrit encara** (8 places, 4 parelles; ni `waitlist` ni `subscribers` a `vals.db`). Resposta (EN) enviada — `docs/correu/2026-12-23-lukas-calefice-film-swap.md`: **sí, hi ha lloc per a dos** (8 places, cap inscrit), tres trobades, 50 € + material (A 10 € / B 30 €), càmera de 35 mm pròpia, i el formulari i l'Instagram explicats. **Pendent: que confirmi** — si confirma: cobrar 50 € ×2 + material (A 10 € rodet B/N · B 30 € color amb revelat i escaneig) per Bizum o transferència, fila a la taula de **Sessions** (2027-01-16), confirmar que porten **càmera analògica de 35 mm pròpia** i apuntar-ho aquí.
- [x] **Lukas Calefice (correu del 2026-12-24, trobat a SPAM el 2026-12-28) — RESPOST el 2026-12-28** — confirma **dues persones** (**Lukas Calefice + Emma Behrla**) al **Film Swap** amb l'**opció A (blanc i negre)**: 2 × (50 € + 10 €) = **120 €**, i demana les **dades bancàries** per fer la transferència. Adjunta dues captures: l'error del formulari i Instagram que no el deixa escriure. Resposta (EN) a `docs/correu/2026-12-28-lukas-calefice-film-swap-ban-i-negre.md` — **falten `[EL TEU IBAN]` i `[NOM TITULAR]`** al bloc de transferència. **Enviat el 2026-12-28** amb l'IBAN complet i el nom del titular (no es reprodueixen al repo). **Pendent:** (1) quan arribin els **120 €** (transferència o Bizum), fila a la taula de **Sessions** (2027-01-16); (2) recordar-los que calen **dues càmeres de 35 mm** (una per persona). *Llista blanca de `lukas.calefice@cern.ch` feta per Joan el 2026-12-28.*
- [x] **Formulari de contacte — investigat el 2026-12-24 (matinada)** — als logs del VPS (`~/logs/apache.log` només arriba fins al 21/12 a la nit, rotació diària; sense bloquejos de ModSecurity sobre `form-handler.php`) **no hi ha rastre del POST d'en Lukas**, així que no es pot confirmar què li va passar. Arreglat perquè no deixi mai l'usuari sense sortida: si el formulari falla, a més del missatge surt **hola@llumatics.com** enllaçat (`contact_error_help` ca/es/en, també a `partials/js-i18n.html`) i el detall queda a `console.warn`; `form-handler.php` registra el fallada de `mail()` amb `error_log()` i respon 502 `mail_failed`. Provat amb navegador headless (`?taller=film-swap`, POST interceptat): preomplert OK, fallada → missatge amb el correu, èxit → `/gracies/`. Detall antic: Provat el 2026-12-23: `GET /form-handler.php` → 405, email invàlid → 400, `POST type=contacte` → **200 `{"ok":true}`**, i el correu arriba. El JS (`main.js` L134–171) fa `fetch('/form-handler.php')` i, si `data.ok` és fals, mostra «Error enviant el formulari». Mirar: què passa si `mail()` falla (torna `ok:false`), el temps de resposta, camps obligatoris i si algun bloqueix del navegador pot tallar el `fetch`.
- [x] **Instagram — obrir els missatges: fetes les passes per Telegram el 2026-12-24 (00:25)** — app: perfil → ☰ → Configuració i privacitat → Missatges i respostes a les històries → Controls dels missatges → Altres persones → «Bústia de sol·licituds i bústia general»; web: Missatges → pestanya «Sol·licituds». Recordat de mirar **Sol·licituds ocultes** (potser el missatge d'en Lukas hi és). En Lukas diu que no li deixaven escriure-hi; els DM estan plens de brossa i no es miren. Val la pena obrir-los i posar-los en mode que es puguin llegir (o indicar a la fitxa que s'escrigui per correu).
- [x] **Brendan Maen (correu del 2026-12-10, trobat a SPAM el 2026-12-23) — RESPOST el 2026-12-23** — vol **regalar un taller de revelat** per Nadal (val-regal) i pregunta abans de comprar: si els tallers es poden fer individualment o en grup, preus, dates de 2027, si el destinatari reserva directament amb nosaltres, si el val val per a Cameras & Films i quin taller recomanaríem per a revelar carrets i fer còpies. Resposta (CA) enviada — `docs/correu/2026-12-23-brendan-maen-val-regal.md`: com funciona el val-regal (des de 20 €, 6 mesos, PayPal, el destinatari tria taller i data i reserva amb nosaltres), tallers sota demanda d'1 a 4 persones, dates publicades de 2027, i recomanació de **Revelat + positivat en un dia** (420 € 1 persona · 239 € si 2). **Decidit (Joan, 2026-12-23): el val-regal NO val per als tallers de Cameras & Films; allò es gestiona des del seu Instagram** — dit al correu. Si compra: comprovar l'alta a `/admin/vals.php` i fila a la taula de **Vals-regal**.
- [x] **FAQ: els vals-regal són només per als tallers de Llumàtics — FET el 2026-12-24 (00:10)** — afegit a la resposta `#pagament` de `content/{ca,es,en}/contacte/index.md`: «…6 mesos des de la compra i **només per als tallers de Llumàtics** (no per als tallers en col·laboració amb Cameras & Films, que es gestionen directament amb ells)». Verificat al `public/` i en directe als tres idiomes.
- [x] **dzelinskyiii@gmail.com (correu del 2026-12-24, en castellà) — RESPOST el 2026-12-24** — demana un **taller privat de revelado i escaneo manual de pel·lícules per a dues persones el dissabte 26 de desembre**, i si no es pot, si pot **comprar un pase de regalo** (val-regal). **Resposta esborranyada** a `docs/correu/2026-12-24-dzelinskyiii-revelat-escaneig-26-desembre.md` (EN CASTELLÀ, el seu idioma): el 26/12 és **Sant Esteve** (festiu a Barcelona) i, a més, **fins la setmana del 11 de gener de 2027 no tenim disponibilitat**; s'ofereixen els dos tallers de 4 h — **Revelado de película B/N** (intermedi, requisit haver revelat alguna vegada) i **Digitalización y escáner** (iniciació), **125 €/persona** cadascun si venen dos — encadenables el mateix dia, i el **val-regal** (des de 20 €, 6 mesos, PayPal a `/es/regala/`, només per a tallers de Llumàtics). Matins del 16/01 (Film Swap) i del 30/01 (Retrat gran format, C&F) ocupats; el 23/01 lliure. **Resposta enviada el 2026-12-24, tal qual.** Pendent: si tria data, apuntar-la a la taula de **Sessions**; si compra el val, comprovar l'alta a `/admin/vals.php`.
- [ ] **Negative Feed (info@negativefeed.com, Rotterdam) — oferta de kits de cianotípia** — tres correus de prospecció (17 nov, 27 nov i 17 des 2026, tots a SPAM); el darrer és un comiat i no demana resposta. **Decisió de Joan (2026-12-23): no té sentit vendre un kit d'aquest tipus** — a Llumàtics ensenyem a preparar la química i va inclosa al preu; no hi ha botiga. Text curt de resposta (EN) a `docs/correu/2026-12-23-negative-feed-cianotipia-kit.md` — **pendent d'enviar o de deixar estar** (el darrer correu seu és un comiat).

