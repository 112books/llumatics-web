# Correu — Adele Gussenhoven (danse.adele@gmail.com) — val-regal per al taller Guinneol

**Data:** 2026-12-19 · **Estat:** **enviat el 2026-12-19**
**Tema:** vol comprar un **val-regal** per al taller **Guinneol: develop with Guinness**
**Formulari:** `Tipus: sol·licitar-taller` · Taller: «Guinneol: develop with Guinness» · Horari: indiferent · Alumnes: 1 · Idioma: **en**
**Pregunta literal:** «Can I buy the workshop voucher through your website?»

**Assumpte proposat:** Re: Guinneol: develop with Guinness — gift voucher

## Dades verificades al repo i en directe

| Què | Valor | Font |
|---|---|---|
| Pàgina del val-regal (EN) | **https://llumatics.com/en/regala/** — 200; PayPal actiu (`paypalClientID` + SDK) i `POST /form-handler.php` | directe + `gift.html` |
| Compra | import lliure **mínim 20 €**, nom del destinatari, de part de, missatge (màx. 220 car.), **correu del comprador**, pagament **PayPal** a la mateixa pàgina | `gift.html` L51–104, 279–338 |
| Després de pagar | codi `LLM-AAAA-XXXXX` a pantalla, **val imprimible** (`window.print()`) i correu de confirmació al comprador + avís a Joan | `gift.html` L342–363; `form-handler.php` L129–209 |
| Validesa | **6 mesos** des de la compra | `i18n`, FAQ `/contacte/#pagament` |
| Qui tria | **el destinatari** tria taller i data; el val és un **import** (crèdit), no un taller tancat | `content/en/regala/_index.md` |
| Quiz | 2 preguntes; el botó *Gift this workshop* dels resultats **preomple el taller i el `preu_1`** (`.gift-regala-btn`, `data-title`/`data-preu`) | `main.js` L184–330, `gift.html` L222–239 |
| Branca on surt **Guinneol** | «analogue photographer looking for a new challenge» → «making their own developer from scratch» → `reveladors-artesanals`, **`guinneol`**, `copies-beers-developer` | `main.js` L211–219 |
| Taller Guinneol (EN) | **2 h** · **120 €** 1 persona (68 € ×2 · 51 € ×3 · 43 € ×4) · màx. **4** places · **sota demanda** · intermedi · prereq: saber revelar B/N de manera autònoma (recomanable) · Llumàtics (Nau Bostik) | `content/en/tallers/guinneol/index.md` |
| Agenda | **cap data** de Guinneol (tots els tallers actius sense data són sota demanda) | `content/*/agenda/` |

> ⚠️ **Nota per a Joan:** a `/en/regala/` (i CA/ES) el resultat del quiz continua mostrant l'avís
> *«The online payment system is being prepared… contact us directly and we'll sort it out by hand in under 24 h»*
> (`gift_quiz_wip_title` / `gift_quiz_wip_text` / `gift_quiz_wip_link`, `main.js` L319–323).
> És **antic**: el pagament amb PayPal funciona i `form-handler.php` desa el val a `vals.db`. Convé
> treure'l o actualitzar-lo perquè no faci dubtar algú que arriba per comprar.

## Text del correu (EN)

```
Subject: Re: Guinneol: develop with Guinness — gift voucher

Hello Adele,

Thanks for writing. Yes — you can buy the voucher on our website: it is the
same page for every workshop:

https://llumatics.com/en/regala/

HOW IT WORKS

- You answer two quick questions and the page recommends two or three workshops.
  On the card you want, press "Gift this workshop": it fills in the name of the
  workshop and the suggested amount for one person (for Guinneol, €120).
- Then you add the name of the person it is for, your own name, a short message
  and your email, and you pay by PayPal on the same page.
- The voucher is generated straight away: you get a code, you can print it or
  save it as a PDF from your browser, and you also get a confirmation by email.
- It is valid for 6 months from purchase. The person receiving it chooses the
  workshop and the date.

To get Guinneol in the quiz: "the person already shoots film and wants a new
challenge" → "making their own developer from scratch". Guinneol is one of the
three options you get there.

The voucher is an amount rather than a fixed booking, so €120 covers Guinneol
for one person — and if she would rather use it on another workshop, she can
use it as credit. If you prefer, you can also buy it for any amount from €20
and write "Guinneol" in the message field; it prints on the voucher.

ABOUT THE WORKSHOP

Guinneol is 2 hours at Llumàtics (Nau Bostik, La Sagrera, Barcelona), for up to
four people. There is no published calendar: workshops are run on demand, so
the date is agreed with whoever takes it. It is an intermediate workshop —
it is recommended that the person already knows how to develop black-and-white
film on their own, though it is not essential; the session just moves faster if
they do.

Per person: €120 on your own, €68 each for two, €51 each for three and €43
each for four.

If you would rather sort the voucher out by hand, or anything on the page does
not work, just reply to this email and we will take care of it.

Best,
Joan — Llumàtics · hola@llumatics.com · llumatics.com
```

## Seguiment

- [x] Enviat el 2026-12-19.
- [x] **Va comprar el val el 2026-12-22** (PayPal, 120 € per a Guinneol): `LLM-2026-M9LB5`, per a **Steve Gussenhoven**, missatge «Merry Christmas!», `id 37` a `www/admin/vals.db`, **actiu** fins al 2027-06-22. Apuntat a `docs/control-cursos.md` (taula «Vals-regal» i notes del val). Resposta de confirmació pendent d'enviar: `docs/correu/2026-12-22-adele-gussenhoven-val-m9lb5.md`.
- [ ] Si respon que ho vol a mà: emetre el val i passar-li el codi (i passar-ho a `docs/control-cursos.md`).
- [ ] Decidir què es fa amb l'avís antic «online payment system is being prepared» de `/regala/` (treure'l o actualitzar-lo a CA/ES/EN).
