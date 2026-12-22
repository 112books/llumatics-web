# Correu — Adèle Gussenhoven (val-regal LLM-2026-M9LB5, per a Steve Gussenhoven)

**Data:** 2026-12-22 (compra) · **Estat:** **esborrany — pendent d'enviar**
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
  `POST /form-handler.php` (tipus `val`) → `INSERT` a `vals` + avís intern a info@llumatics.com
  + correu de confirmació al comprador amb el codi.
- **Adèle ja té el codi**: el correu automàtic del formulari li va arribar el mateix 22/12 i la
  pantalla d'èxit li va donar el **val imprimible** (`window.print()`).
- **OJO — el correu automàtic és en català**: `form-handler.php` L197–209 té l'assumpte i el cos
  escrits a mà en català («El teu val-regal Llumàtics — …» / «Gràcies per regalar un val de
  Llumàtics a …»); l'argument `$lang` de `llum_send_html()` només canvia l'`<html lang>` i
  l'enllaç del peu legal. Adèle va rebre, doncs, un correu amb el títol i el cos en català.
  → **Pendent:** traduir el cos del correu de val-regal (CA/ES/EN).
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

- [x] Val verificat a `vals.db` (2026-12-22): `id 37`, actiu, 120 €, per a Steve Gussenhoven,
      comprat per Adèle Gussenhoven, caduca el 2027-06-22.
- [x] Apuntat a `docs/control-cursos.md` (taula «Vals-regal» i notes del val).
- [ ] Enviar aquest correu a Adèle (o el text que decideixi Joan).
- [ ] Si algú escriu per bescanviar-lo: acordar dia amb Steve → agenda (sessió privada,
      `status: full` + `max_places: 1`) i marcar el val com a *bescanviat* a `vals.db`.
- [ ] Traduir el cos del correu automàtic de val-regal (`form-handler.php` L197–209), ara en català
      fix.
