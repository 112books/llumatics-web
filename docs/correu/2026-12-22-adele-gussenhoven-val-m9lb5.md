# Correu — Adèle Gussenhoven (val-regal LLM-2026-M9LB5, per a Steve Gussenhoven)

**Data:** 2026-12-22 (compra) · **Estat:** **tancat a l'espera** — correus enviats (confirmació automàtica en anglès el 2026-12-22, 18:30, i text personal el 2026-12-27) i **Adèle agraeix el 2026-12-29**; el fil queda a l'espera que Steve escrigui per pactar el dia
**Origen:** compra directa a **/en/regala/** (PayPal) — no és cap consulta
**Tema:** val-regal de **Nadal** per al taller **Guinneol: develop with Guinness**, a nom de **Steve Gussenhoven**
**Idioma:** anglès

## Dades verificades

| Camp | Valor |
|---|---|
| Codi | `LLM-2026-M9LB5` |
| Taller | *Guinneol: develop with Guinness* = [guinneol](/tallers/guinneol/) — **2 h**, màx. 4, **sota demanda** |
| Import | **120 €** = `preu_1` actual del taller (1 persona). Cobreix la plaça sencera |
| Per a | **Steve Gussenhoven** |
| De part de | **Adèle** (missatge: «Merry Christmas!») — **regal de Nadal** |
| Comprador | **Adèle Gussenhoven** · danse.adele@gmail.com |
| Compra | **2026-12-22** → **caduca el 2027-06-22** (6 mesos) |
| PayPal | order `0P313013JR484972S` (el de `vals.db`) · transacció `6NT12667XG716712F` (avís de PayPal) |
| Estat | **actiu** |

Comprovat a `www/admin/vals.db` (SSH, només lectura, 2026-12-22):

- `id 37` · `created_at 2026-12-22 16:45:46` · `estat actiu` · `notes` buides.
- El val el va crear sol el flux del web: formulari de `/en/regala/` → **PayPal** (`onApprove`) →
  `POST /form-handler.php` (tipus `val`) → `INSERT` a `vals` + avís intern a hola@llumatics.com
  + correu de confirmació al comprador amb el codi.
- **Adèle ja té el codi**: el correu automàtic del formulari li va arribar el mateix 22/12 i la
  pantalla d'èxit li va donar el **val imprimible** (`window.print()`).
- **El correu automàtic era en català** — `form-handler.php` tenia l'assumpte i el cos escrits a
  mà en català i l'argument `$lang` de `llum_send_html()` només canviava l'`<html lang>` i el
  peu legal: Adèle va rebre la confirmació en català tot i comprar des de `/en/regala/`.
  **Corregit el mateix 2026-12-22** i **reenviat en anglès** (vegeu el seguiment).
- A l'avís de PayPal hi consta l'**adreça postal de la compradora** (23 Rue Emile Zola,
  92240 Malakoff, França) — per si es vol enviar el val imprès per correu ordinari (el flux
  normal és imprimir-lo des del navegador; el web no envia res físic).
- El val és un **import**: si el destinatari prefereix un altre taller, els 120 € li serveixen
  com a crèdit.

## Esborrany de resposta (EN)

**Subject:** Your Llumàtics gift voucher — LLM-2026-M9LB5 (Guinneol)

Hello Adèle,

Thanks — the voucher went through and it's all set. Just so you have it in one place:

- Code: LLM-2026-M9LB5
- Workshop: Guinneol: develop with Guinness — 2 hours at Llumàtics (Nau Bostik, La Sagrera, Barcelona)
- Amount: €120, one person
- Valid until: 22 June 2027

You should already have an email with the code, and the printable voucher
was shown right after payment. If you can't find either, reply to this
message and I'll send it over.

HOW TO USE IT

Guinneol has no fixed dates — we run workshops on demand. Whenever Steve
wants to come, he just writes to hola@llumatics.com quoting the code
LLM-2026-M9LB5 and we'll find a day that suits him (weekday or Saturday,
morning or afternoon).

ABOUT THE WORKSHOP

Two hours, up to four people, and at the moment it's just him so it will
be one to one. A can of Guinness, sodium carbonate and vitamin C, and the
film gets developed — it works, the results aren't perfect, and that's
part of it. He leaves with a roll developed with Guinneol and a look at
what the developer actually did to the negatives.

It's an intermediate workshop: it helps if he already develops
black-and-white film on his own, but it's not essential — we just move
faster if he does. Everything (chemicals, film, lab) is included.

The page, in case you want to see the details:
https://llumatics.com/en/tallers/guinneol/

And if Steve would rather put the €120 towards another workshop, that's
fine too — it's an amount, so it works as credit.

Merry Christmas to you both,

Joan
Llumàtics · Nau Bostik, La Sagrera · hola@llumatics.com · llumatics.com

## Seguiment

### Què ha rebut Adèle (cronologia)

| Quan | Què | Idioma |
|---|---|---|
| 2026-12-22, 16:45 | **Correu automàtic** del formulari en pagar (codi + taller + import) — **li va arribar en català** | ca (error) |
| 2026-12-22, 18:30 | **Mateix correu automàtic reenviat** després de traduir-lo (`POST` a `/form-handler.php`) | en |
| 2026-12-27 | **Text personal** (aquest document): taller, validesa, com es demana dia i enllaç de la fitxa | en |
| 2026-12-29 | **Resposta d'Adèle**: agraeix la informació, l'ha compartida amb **Steve** i escriuran si tenen cap dubte | en |

- [x] Val verificat a `vals.db` (2026-12-22): `id 37`, actiu, 120 €, per a Steve Gussenhoven,
      comprat per Adèle Gussenhoven, caduca el 2027-06-22.
- [x] Apuntat a `docs/control-cursos.md` (taula «Vals-regal» i notes del val).
- [x] **Correu automàtic de confirmació traduït** (2026-12-22, vespre): `llum_val_buyer_mail()`
      a `mailer.php` construeix l'assumpte, el títol, el cos i el text pla en **CA/ES/EN** segons
      el camp `lang` de la pàgina de compra; la caducitat surt com a data llegible («22 June
      2027») i el botó apunta al `/regala/` de l'idioma. L'avís intern a hola@llumatics.com
      continua en català i ara porta el camp `Idioma`.
- [x] **Reenviat en anglès el 2026-12-22, 18:30** — `POST` a `/form-handler.php` (`type=val`,
      `lang=en`, mateixes dades): `{"ok":true}` i **cap fila nova** a `vals.db`
      (`INSERT OR IGNORE`; el val segueix sent `id 37`, actiu).
- [x] **Pujat al VPS a mà** (`form-handler.php` està exclòs del rsync): `scp` primer de
      `mailer.php` i després de `form-handler.php`, amb còpies `*.bak-20261222`.
- [x] **Text personal ENVIAT el 2026-12-27** — el text d'aquest document, amb el codi, el taller,
      la validesa fins al 22/06/2027, com es demana dia i l'enllaç de la fitxa EN. Sortit del VPS
      amb `llum_send_html()` (`lang=en`, plantilla corporativa, botó cap a
      `/en/tallers/guinneol/`), després d'una còpia de prova a hola@llumatics.com.
- [x] **Resposta d'Adèle rebuda el 2026-12-29** (danse.adele@gmail.com): «Thank you very much for
      all the additional information, I shared the gift card and all additional with Steve and we
      will make sure to reach out to you if we have any additional questions». Cap pregunta i cap
      petició de data: **no cal respondre-hi** (com a molt, un «you're welcome» curt) — el fil es
      dona per tancat i qui ha d'escriure ara és **Steve**, quan vulgui venir.
- [ ] Si algú escriu per bescanviar-lo: acordar dia amb Steve → agenda (sessió privada,
      `status: full` + `max_places: 1`) i marcar el val com a *bescanviat* a `vals.db`.
