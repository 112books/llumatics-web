# Manual d'operacions — Pagaments i reserves

---

## 1. Cobrar un taller (flux sota demanda)

### Com funciona

Els tallers de Llumàtics no tenen dates fixes. El flux és:

1. L'alumne omple el formulari "Sol·licita una data" al web
2. Tu reps el missatge i contactes per acordar dia, hora i nombre d'alumnes
3. Un cop acordat, li dius com pagar (**Bizum** o **transferència**) i que la plaça es reserva amb el pagament per avançat
4. L'alumne paga i t'envia el justificant
5. El taller queda reservat

### Càlcul del preu

| Alumnes | Fórmula | Exemple (taller 4h) |
|---------|---------|---------------------|
| 1 | `preu_1` | 220€ |
| 2 | `preu_2` per persona | 125€/persona = 250€ total |
| 3 | `preu_3` per persona | 94€/persona = 282€ total |
| 4 | `preu_4` per persona | 79€/persona = 316€ total |

Els preus de cada taller estan al seu frontmatter (`content/ca/tallers/[slug]/index.md`).

### Com cobrar: Bizum o transferència

La plaça es reserva **sempre amb el pagament per avançat** — és el que diu la FAQ
(`/contacte/#pagament`). Dues opcions, la que li vagi millor:

**Bizum** — el més ràpid, sense comissions.
- Número: **687 836 757**
- Amb el justificant n'hi ha prou.

**Transferència bancària** — per a qui no té Bizum.
- Cal donar-li l'**IBAN complet** al correu (no és publicat al web).
- Que posi el seu nom al concepte.

Què ha de dur el correu: **import total**, **data límit** per pagar (72 h abans de la
sessió, o els dies que convingui) i que, en rebre el pagament, se li confirma la plaça.
En rebre'l, actualitzar `docs/control-cursos.md` i el registre del val si n'hi ha.

> **PayPal fora** (des del 2026-12-14): es va retirar com a opció de pagament per la
> comissió. Només queda viu al **val-regal** (`/regala/`), que es cobra amb els botons
> de PayPal.

---

## 2. Gestionar un val-regal venut

Quan algú compra un val-regal a `/regala/`, el web envia **dos correus** sol (no cal fer res a mà):

**Email 1 — Notificació de venda** (a hola@llumatics.com, sempre en català):
```
Nou val-regal — LLM-2026-XXXXX

Codi / Per a / De / Taller / Import / Comprador / PayPal / Idioma / Missatge
```

**Email 2 — Confirmació al comprador** (a l'adreça de compra), **en l'idioma de la pàgina on
s'ha comprat** (CA a `/regala/`, ES a `/es/regala/`, EN a `/en/regala/`):
```
Assumpte: El teu val-regal Llumàtics — [CODI]   (o «Tu vale-regalo…» / «Your Llumàtics gift voucher…»)

Hola [nom comprador],

Gràcies per regalar un val de Llumàtics a [nom destinatari].

Codi: [CODI] · Taller: [taller] · Import: [import] € · Vàlid fins: [data de caducitat]
Per fer servir el val, escriu-nos a hola@llumatics.com dient el codi i acordarem el dia.
```

- **Idioma:** surt del camp `lang` que envia el formulari (`document.documentElement.lang`).
  Els textos són a `llum_val_buyer_mail()` de `mailer.php`; si se n'ha d'afegir un altre, va allà.
- **Repetició manual:** si cal reenviar la confirmació, es fa amb un `POST` a
  `/form-handler.php` (`type=val`, mateixes dades i `lang`) amb capçalera `Origin:
  https://llumatics.com`: la fila de `vals.db` **no es duplica** (`INSERT OR IGNORE`) i els
  dos correus tornen a sortir.
- **`form-handler.php` no el desplega el workflow** (està exclòs del rsync): si es toca, s'ha
  de pujar a mà per `scp` a `www/form-handler.php` — i **primer `mailer.php`** (l'handler nou
  en depèn), després l'handler.

### En quin idioma surt cada correu automàtic

| Correu | Idioma | D'on surt |
|---|---|---|
| Confirmació del **val-regal** al comprador | l'idioma de la pàgina de compra | `$_POST['lang']` del formulari de `/regala/` |
| Confirmació d'**«Avisa'm»** (llista d'espera) | l'idioma de la fitxa | camp ocult `_language` de `tallers/single.html` |
| Doble opt-in de **material d'alumnes** i **butlletí** | l'idioma triat al formulari | select `IDIOMA` de `private.html` |
| Avisos **interns** a hola@llumatics.com | **català** (sempre) | — |

- Els textos dels tres primers són a `mailer.php`: `llum_val_buyer_mail()`, `llum_avisa_mail()` i
  `llum_subscriber_mail()`, amb `llum_lang_norm()` per normalitzar el codi d'idioma
  (`es-ES` → `es`). Si se n'ha d'afegir un altre, es fa allà.
- Els avisos interns porten el camp `Idioma` per saber en quina llengua s'ha escrit la persona.

### Registre de vals emesos

Recomanem portar un registre manual (full de càlcul o Notes) amb:
- Codi del val
- Data de venda
- Import
- Per a qui és
- Email comprador
- Estat: pendent / bescanviat / caducat

---

## 3. Bescanviar un val-regal

Quan algú contacta per bescanviar un val:

1. Demana el codi del val (format `LLM-YYYY-XXXXX`)
2. Verifica al registre que el val existeix i no ha caducat (6 mesos des de la data de venda)
3. Acorda taller, data i hora
4. Marca el val com a "bescanviat" al registre
5. **No cal cobrar res més** — el val ja estava pagat

Si l'import del val no cobreix el preu actual del taller, es cobra la diferència via el flux de pagament normal (punt 1).

---

## 4. Reemborsaments

La política publicada és a `/contacte/#cancelacio` (decidida el 2026-12-16):

| Qui cancel·la | Quan | Què es fa |
|---|---|---|
| Alumne | **≥72 h** abans | devolució **íntegra** o canvi de data, el que prefereixi |
| Alumne | **24–72 h** abans | canvi de data gratuït un cop; si no vol venir, es torna el **50 %** |
| Alumne | **<24 h** o no es presenta | no es torna res |
| **Llumàtics** | sempre | devolució íntegra o data nova |
| Força major | — | cas per cas |

Com es fa la devolució, segons com s'hagi cobrat:

- **Bizum** → des del mateix mòbil, al contacte amb què es va rebre (o tornant-li el
  Bizum si n'has de demanar el número).
- **Transferència** → fer una transferència de tornada al compte d'origen amb el
  concepte «devolució [taller] [data]».
- **Val-regal pagat amb PayPal** → paypal.com → **Activitat** → cerca la transacció →
  **Reembossar** → import parcial o total (torna a la targeta/compte en 3-5 dies hàbils).

---

## 5. Facturació

Si un alumne o empresa demana factura:

- L'activitat de formació està **exempta d'IVA** (art. 20.1.9 LIVA)
- Emets factura amb: NIF/CIF del client, concepte, import, nota d'exempció d'IVA
- Eines gratuïtes per emetre factures: Holded (pla gratuït), Invoice Ninja, o plantilla Word/Pages
