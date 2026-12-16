# Difusió del «Film Swap Llumàtics» — en curs

**Estat: PARCIAL (actualitzat el 2026-12-16).** Fets el blog (15/12), **Facebook** i **naubostik.com** (16/12). Queda **Instagram**. El pop-up de portada ja és actiu fins al 16 de gener.

El taller ja és **en directe** a `https://llumatics.com/tallers/film-swap/` (del 2026-12-15) i les tres
sessions són a `/agenda/` i a la portada.

## Què falta fer

- [ ] **Instagram** — textos **llestos** a `docs/social/2026-12-15-film-swap-instagram-naubostik.md` (peu del post, versió curta per a stories i seqüència del carrusel). Queda pendent de publicar.
- [x] **Facebook (Llumàtics)** — **publicat el 2026-12-16** amb el text previst (el mateix d'Instagram, amb la localitat a la primera línia).
- [x] **naubostik.com** — **publicat el 2026-12-16**, però com a **esdeveniment d'entitat** (fitxa d'activitat de la Nau Bostik), no com a post de promoció: el text de blog redactat (`docs/social/2026-12-15-film-swap-instagram-naubostik.md`) queda sense publicar.
- [x] **Entrada de blog a Llumàtics** — **feta (2026-12-15)**: `content/ca/blog/film-swap-llumatics.md`, «Nou taller: Film Swap Llumàtics, dobles exposicions a l'atzar», amb portada 1200×800 (`static/images/blog/film-swap-llumatics.jpg` + `.webp`) i galeria de 3 (`film-swap-llumatics-1…3.jpg`). Publicada a `/blog/film-swap-llumatics/`.

## Dades del taller (per copiar)

| Camp | Valor |
|---|---|
| Títol | Film Swap Llumàtics |
| Sessió d'obertura | **dissabte 16 de gener de 2027, 10–13 h** · La Nau Bostik |
| Intercanvi de rodets | dissabte 20 de febrer (o abans, entre les parelles) |
| Revelat i resultats | **dissabte 20 de març de 2027, 10–13 h** · La Nau Bostik |
| Preu | **50 €** amb el rodet de B/N inclòs (40 € si porten el seu) |
| Places | **4 parelles (8 persones)** · mínim 4 |
| Enllaç | https://llumatics.com/tallers/film-swap/ |
| Inscripció | https://llumatics.com/contacte/?taller=film-swap#formulari |

**Frase de ganxo (de la fitxa):** «Tu dispares un rodet; una altra persona hi torna a disparar a
sobre, sense saber què hi ha.»

**Lligam amb 112 Revelats:** el proper repte de 112 Revelats (gener de 2027) és el mateix film swap,
obert a tot el món des de 112books; les imatges del taller s'hi podran presentar i 112 Books en
selecciona una part per al fotollibre col·lectiu. **Cal coordinar el missatge amb l'anunci del repte**
(encara no publicat a 112revelats.112books.eu): no anunciar el repte abans que 112books el publiqui.

## Material gràfic disponible

- **Portada:** `static/images/tallers/film-swap.jpg` (+ `.webp`) — Lomo LC-A, rodet 8459 (Swap006).
- **Galeria:** `static/images/tallers/film-swap-1…11.jpg` — set fotogrames del rodet 8459 (Swap004/013/021/030/031/034/040) i quatre fotogrames 6731xx.
- Miniatures a `static/images/tallers/thumbs/` (JPEG + WebP, 360 px).

## Notes per a l'entrada de blog (JA FETA — 2026-12-15)

> Fet: `content/ca/blog/film-swap-llumatics.md` publicat a `/blog/film-swap-llumatics/`, amb `course_ref: "film-swap"`, portada 1200×800 i galeria de 3. **Traduït a ES i EN** (`content/{es,en}/blog/film-swap-llumatics.md`), així com la fitxa i les tres entrades d'agenda.

- Ruta: `content/ca/blog/[slug].md` (directament a la carpeta, **sense** subcarpeta pròpia).
- Frontmatter mínim: `title`, `lead`, `description` (≤155 car.), `image: "/images/blog/[slug].jpg"` (1200×800), `date`, `tags`, `course_ref: "film-swap"` (fa sortir la CTA del taller al peu) i `draft: true` fins que sigui a punt.
- La imatge del blog va a `static/images/blog/` — cal copiar-hi un fotograma i retallar-lo a 3:2 (1200×800), perquè les de `static/images/tallers/` són 1200×738–811.
- Després: traduccions ES/EN de l'entrada (com les postals) i `python3 scripts/generate-thumbs.py` si hi ha galeria.

## Altres pendents relacionats

- **Traduccions ES/EN** de la fitxa del film swap (ara només és en CA; a `/es/` i `/en/` no apareix).
- **Pop-up** d'efemèride `film-swap`: finestra 9–16 de gener de 2027, ara `actiu: false` a `data/efemerides.yaml`. S'encén quan es publiqui el repte.
- `estat: en-preparacio` — la insígnia «pròxima edició» només surt amb `estat: proxim`.
