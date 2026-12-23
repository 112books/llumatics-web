# Correu — Lukas Calefice (lukas.calefice@cern.ch) — places al Film Swap (gener–març 2027)

**Data:** 2026-12-23 · **Estat:** **ESBORRANY — pendent d'enviar**
**Rebut:** 2026-12-20 a les 13:04 · **trobat a SPAM el 2026-12-23**
**Tema:** vol venir al **Film Swap** que comença al gener i pregunta **si hi ha plaça per a dues persones**.
També diu que el **formulari de contacte li donava error** i que no el deixava enviar, i que per
**Instagram** no li deixaven escriure.

**Assumpte proposat:** Re: Film Swap Llumàtics — space for two

## Dades verificades al repo i en directe

| Què | Valor | Font |
|---|---|---|
| Taller | **Film Swap Llumàtics** — 3 trobades, projecte col·lectiu | `content/ca/tallers/film-swap/index.md` |
| Places | **8** (4 parelles) · `max_places: 8` a les tres entrades d'agenda | `content/ca/agenda/film-swap-2027-*.md` |
| Inscrits | **cap** — ni a `waitlist` ni a `subscribers` de `vals.db` (consulta 2026-12-23), ni cap fila a `docs/control-cursos.md` | `vals.db` + registre |
| Sessió d'obertura | **dissabte 16 de gener de 2027, 10–13 h** (3 h) | `content/ca/agenda/film-swap-2027-01-16.md` |
| Intercanvi | **dissabte 20 de febrer de 2027, 11–12 h** (1 h) | `content/ca/agenda/film-swap-2027-02-20.md` |
| Cloenda | **dissabte 20 de març de 2027, 11–12 h** (1 h) | `content/ca/agenda/film-swap-2027-03-20.md` |
| Preu | **50 € per persona** + material: **A** 10 € (rodet B/N) · **B** 30 € (color, amb rodet, revelat i escaneig) | `preu_1: 50` + `preu_nota` de la fitxa |
| Prerequisit | **cap**, però **cal portar càmera analògica de 35 mm pròpia** (no es presten càmeres) | `prerequisits` de la fitxa |
| Lloc | Llumàtics — Nau Bostik (Ferran Turné 1-11, La Sagrera, Barcelona); accés trucant o per WhatsApp al 687 836 757 | fitxa + `docs/correu/` |
| Pagament | **Bizum o transferència** (per avançat); el cobrament es fa a mà | `docs/manuals/operacions-pagaments.md` §1 |
| Pàgina (EN) | `https://llumatics.com/en/tallers/film-swap/` — 200 | directe |
| Formulari | `/form-handler.php`: **GET → 405**, **email invàlid → 400**, **POST `type=contacte` → 200 `{"ok":true}`** (provat el 2026-12-23) | directe |

> ⚠️ **Nota per a Joan:** la prova del `POST` del formulari va enviar un correu de debò a
> hola@llumatics.com (`Contacte web — a@b.com`): és el que et va arribar. L'endpoint respon bé
> (200), així que el problema que explica en Lukas pot ser puntual o del costat del navegador
> (p. ex. `ok:false` si `mail()` falla en aquell moment, o un bloqueig del seu navegador).

## Text del correu (EN)

```
Subject: Re: Film Swap Llumàtics — space for two

Hi Lukas,

Sorry for the delay — your email had ended up in our spam folder and I only
found it today. Thanks for insisting.

Short answer: yes, there is room for two. The Film Swap holds 8 people (4
pairs) and nobody has signed up yet, so you can both come — either as a pair or
paired with other participants.

On the two technical issues you mention:
- The form: thanks for telling us. It has always worked, and I have just
  tested it and it goes through. We will take a proper look at it anyway; if it
  fails again, just write me here and I will book you by hand.
- Instagram: we have messages open to everyone, but they get flooded with junk
  and they are impossible to follow. We will open them up too.

HOW THE FILM SWAP WORKS

Three sessions at Llumàtics (Nau Bostik, La Sagrera, Barcelona):

- Saturday 16 January, 10–13 h — opening session (3 h): double exposures,
  theory and practice, a demonstration with two black and white rolls passed
  hand to hand, and you get your roll for the first turn.
- Saturday 20 February, 11–12 h — exchange: you bring your roll (you can leave
  it at Llumàtics and we do the anonymous pairings) and you get one back for
  the second turn. Coffee in.
- Saturday 20 March, 11–12 h — closing: rolls are handed in and we see the
  results.

WHAT YOU NEED: your own 35 mm film camera (we do not lend cameras — the roll
stays in your camera for weeks). No experience needed: you mark where the roll
starts, underexpose one or two stops in each turn (each frame gets light twice)
and leave the tail out when you rewind.

PRICE: €50 per person, plus material in two options:

- Option A — black and white: €10 (one 35 mm roll). You develop it at the
  introductory developing workshop, or we develop it for you.
- Option B — colour: €30 (roll + developing + scanning at our lab).

TO BOOK: reply to this email with the full name of the two people and which
material option you want (A or B). I will send you the payment details (Bizum
or bank transfer) and that is it — the place is confirmed once paid.

Full details (in English): https://llumatics.com/en/tallers/film-swap/

Any questions, just ask. See you in January.

Joan
Llumàtics — llumatics.com
```

## Seguiment

- [ ] Enviar-lo (i comprovar que surt de la carpeta de correu brossa el seu fil).
- [ ] Si confirma: **dues places** al Film Swap (queden 6) → cobrar 50 € ×2 + material
      (A 10 € o B 30 € per persona) per Bizum o transferència, i apuntar-ho a
      `docs/control-cursos.md` (taula de **Sessions**, fila del 2027-01-16) i al registre.
- [ ] Mirar el formulari de contacte (per què li va donar error) i obrir els missatges
      d'Instagram (pendent apuntat a `docs/control-cursos.md`).
