# Correu — dzelinskyiii@gmail.com — consulta: taller privat de revelat i escaneig per a dues persones el 26 de desembre

**Data:** 2026-12-24 · **Estat:** **enviat el 2026-12-24** (tal qual, text del correu en castellà)
**Tema:** demana un **taller privat de revelado i escaneo manual de pel·lícules** per a **dues persones** el **dissabte 26 de desembre**, i si no és possible, si pot **comprar un pase de regalo** per al taller.

**Missatge literal:**

> Hola, ¿podrían informarme si es posible reservar un taller privado de revelado y escaneo manual de películas para dos personas este sábado 26 de diciembre?
>
> Si no es posible, ¿puedo comprar un pase de regalo para el taller?
>
> ¡Gracias!

**Assumpte proposat:** Re: taller privado de revelado y escaneo — 26 de diciembre

**Idioma de la resposta:** castellà (el correu arriba en castellà). El text del correu va en castellà; la resta d'aquest fitxer, en català com sempre.

## Dades verificades al repo i en directe

| Què | Valor | Font |
|---|---|---|
| **26/12/2026** | **dissabte**, però és **Sant Esteve**, festiu a Barcelona → **no es pot fer** | calendari (`date`) |
| **Setmana del 11** | el **11/01/2027 és dilluns** → primera setmana amb disponibilitat (Joan, 2026-12-24) | `date` + indicació de Joan |
| Tallers de Llumàtics | **sota demanda**, **1 a 4 alumnes**, el dia es pacta amb l'alumne | `sota_demanda: true` de les fitxes |
| Lloc | **Llumàtics — Nau Bostik**, La Sagrera, Barcelona | fitxes |
| **Agenda gener 2027** | **16/01** Film Swap (10–13 h, sessió d'obertura) · **30/01** Retrat en gran format a Cameras & Films (10–13 h) → **matins ocupats**; el **23/01** queda lliure | `content/ca/agenda/` |
| Taller de revelat | **Revelado de película B/N** — 4 h, **intermedi**: **220 €** 1 pers. · **125 €/pers. (2)** · 94 € (3) · 79 € (4). Requisit: **haver revelat alguna vegada** | `content/{ca,es}/tallers/revelat-bn/index.md` |
| Taller d'escaneig | **Digitalización y escáner** — 4 h, **iniciación**: **220 €** 1 pers. · **125 €/pers. (2)** · 94 € (3) · 79 € (4) | `content/{ca,es}/tallers/digitalitzacio-escaner/index.md` |
| Si no han revelat mai | **Revelat + positivat en un dia** (8 h, iniciació, Llumàtics): 420 € 1 pers. · **239 €/pers. (2)** — però és revelat + **còpies en paper**, no escaneig | `content/ca/tallers/revelat-i-positivat/index.md` |
| Val-regal | **mínim 20 €**, **PayPal** a la mateixa pàgina, **val 6 mesos**, imprimible / PDF | `themes/llumatics/i18n/es.yaml` (L301, 307, 312), `content/es/regala/_index.md` |
| Qui tria | **el destinatari** tria taller i data; és un **import** (crèdit), **no** reserva cap data; es bescanvia escrivint a hola@llumatics.com amb el codi | FAQ `/contacte/#pagament` |
| Cameras & Films | el val **no** hi val (Joan, 2026-12-23) | FAQ `/es/contacte/#pagament` |
| Pàgines | /es/regala/ · /es/tallers/revelat-bn/ · /es/tallers/digitalitzacio-escaner/ · /regala/ — totes a **200** | directe (2026-12-24) |

## Text del correu (ES)

```
Asunto: Re: taller privado de revelado y escaneo — 26 de diciembre

Hola,

Gracias por escribir. Te contesto a las dos cosas.

EL 26 DE DICIEMBRE NO PODEMOS

El sábado 26 es Sant Esteve, festivo en Barcelona, y el laboratorio está
cerrado: ese día no hacemos talleres.

Y hay una segunda razón, que vale para cualquier fecha: hasta la semana del 11
de enero no tenemos disponibilidad. A partir de ahí sí, así que la primera
semana posible es la del 11 de enero de 2027 y de ahí en adelante encontramos
día sin problema.

Los talleres de Llumàtics funcionan bajo demanda: no hay calendario fijo,
nos decís qué días os van bien y buscamos fecha. Si os va bien enero, dime qué
día de la semana o qué sábado os encaja y lo miramos.

Para que lo tengas en cuenta: los sábados del 16 y del 30 de enero tenemos
actividad por la mañana (el 16, la sesión de apertura del Film Swap; el 30, un
taller en Cameras & Films), así que esos dos días sería por la tarde. El sábado
23 está libre.

CÓMO SE HACE EL REVELADO + ESCANEO

Son dos talleres de 4 horas cada uno, y se pueden hacer seguidos:

- Revelado de película B/N (4 h, nivel intermedio). Revelado estándar, forzado
  (push) y compensado (pull): controlar la densidad del negativo. Dos carretes
  por persona. 125 € por persona si venís dos (220 € si es una sola persona).
  Requisito: haber revelado alguna vez; si no, decídmelo y os propongo otra
  cosa.
  https://llumatics.com/es/tallers/revelat-bn/

- Digitalización y escáner (4 h, nivel iniciación). Configuración del escáner,
  gestión del color y edición: negativos digitalizados con calidad de archivo.
  125 € por persona si venís dos (220 € si es una sola persona).
  https://llumatics.com/es/tallers/digitalitzacio-escaner/

Se pueden encadenar en un mismo día (revelado por la mañana, escaneo por la
tarde). Dime si os interesa así y lo montamos.

Todo se hace en Llumàtics, en la Nau Bostik (La Sagrera, Barcelona).

EL PASE DE REGALO

Sí, se puede comprar: https://llumatics.com/es/regala/

- El importe lo eliges tú, con un mínimo de 20 €, y se paga con PayPal en la
  misma página.
- Es un importe (un crédito), no un taller cerrado: la persona que lo recibe
  elige taller y fecha cuando le vaya bien, y nos escribe con el código.
- Vale 6 meses desde la fecha de compra. Se puede imprimir o guardar en PDF
  desde el navegador, y también llega un correo con el código.
- Vale para los talleres de Llumàtics. No vale para los talleres que hacemos en
  colaboración con Cameras & Films, que se gestionan directamente con ellos.

Una cosa a tener en cuenta: el pase no reserva fecha. La fecha se concreta
cuando lo uséis, y entonces escribís y buscamos día — con la misma
disponibilidad que te he dicho antes, a partir de la semana del 11 de enero.

Si quieres, dime si habéis revelado antes y si preferís hacer los dos talleres
en un solo día o en dos, y lo dejamos apuntado con la fecha que elijáis.

Un saludo,

Joan
Llumàtics — llumatics.com
```

## Seguiment

- [x] Enviat el 2026-12-24, tal qual (en castellà, amb el fil del correu original).
- [ ] Si trien data: pactar el dia (a partir de la **setmana de l'11 de gener de 2027**) i
      apuntar la reserva a `docs/control-cursos.md` (taula de **Sessions**).
- [ ] Confirmar si **han revelat alguna vegada**: si no, el taller de revelat B/N no
      encaixa i cal oferir-los una altra cosa abans de tancar el dia.
- [ ] Si compren un **val-regal**: comprovar l'alta a `/admin/vals.php` i apuntar-la a la
      taula de **Vals-regal** de `docs/control-cursos.md`. Recorda que el val no reserva
      data: qui el rebi haurà d'escriure per pactar el dia.
- [ ] Si prefereixen el val per regalar, dia **i** data es concreten en el moment de
      bescanviar-lo (mateixa disponibilitat: a partir de la setmana de l'11 de gener).

## Notes per a Joan

- **El «no» del 26** va per dues bandes: és **Sant Esteve** (festiu a Barcelona) i,
  a més, **fins la setmana de l'11 de gener no tenim disponibilitat**. El correu ho diu
  així, en aquest ordre.
- **El «pase de regalo» és el val-regal del web** (aquí en diem *val-regal*; a la resposta
  s'usa la seva paraula, «pase de regalo»).
- **No s'ha inventat cap preu de taller combinat.** El correu dona els dos tallers de 4 h
  per separat (125 €/persona cadascun si venen dos) i diu que es poden encadenar el
  mateix dia, sense posar-hi un import tancat: si els encaixa, es mira.
- **Nivell:** el de revelat B/N és **intermedi** i dona per fet que ja han revelat alguna
  cosa. Si resulta que comencen de zero, caldrà reconduir-ho (p. ex.
  *Revelat + positivat en un dia*, 8 h, 239 €/persona si són dos — però allò és positivat
  en paper, no escaneig).
- **Cameras & Films:** el val no hi val, ja s'ha dit al correu (és la mateixa cosa que es
  va respondre a en Brendan el 23/12).
