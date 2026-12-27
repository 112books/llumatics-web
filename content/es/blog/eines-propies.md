---
title: "Herramientas propias: el Positivador, el Rellotge de laboratori, el Estenop y Forçats"
lead: "Cuatro aplicaciones web que hemos hecho con LinuxBCN para el laboratorio y la fotografía estenopeica. Son gratuitas, funcionan en el navegador y no hace falta instalar nada."
description: "El Positivador, el Rellotge de laboratori, el Estenop y Forçats: cuatro herramientas web hechas con LinuxBCN para el laboratorio y la fotografía estenopeica."
image: "/images/blog/positivador-app.png"
date: 2026-12-22
tags: ["eines", "aplicacions", "laboratori", "estenopeica", "programari lliure"]
draft: false
---

En el laboratorio hay momentos que piden una herramienta pequeña y precisa: mirar un negativo antes de pasarlo a papel, controlar el tiempo de cubeta sin encender la luz blanca, calcular la exposición de una estenopeica sin hacer números a mano.

Por eso hemos desarrollado, con la colaboración de [LinuxBCN](https://linuxbcn.com/ca/), **cuatro aplicaciones web**: el **Positivador**, el **Rellotge de laboratori**, el **Estenop** y **Forçats**. Son gratuitas, funcionan en el navegador y no hace falta instalar nada. No son cursos ni sustituyen nada de lo que se hace en la cubeta: son herramientas.

## <img class="post-ico" src="/images/utilitats/positivador.svg" alt="" width="28" height="28"> Positivador {#positivador}

El [Positivador](https://linuxbcn.com/ca/projectes/app-positivador/) usa la cámara del móvil para invertir el negativo y mostrarlo en positivo en la pantalla, en tiempo real. La imagen se puede girar (el negativo está volteado), rotar y congelar para mirarla con calma; la versión pro, además, la guarda en el dispositivo.

Va bien antes de decidir una copia: ves si el negativo está subrevelado o sobrerrevelado y qué densidad tienes en las zonas oscuras.

## <img class="post-ico" src="/images/utilitats/rellotge-laboratori.png" alt="" width="28" height="28"> Rellotge de laboratori {#rellotge-de-laboratori}

El [Rellotge de laboratori](https://linuxbcn.com/ca/projectes/rellotge-laboratori/) es un reloj de cuarto oscuro que solo usa **negro y rojo**, como la luz de seguridad, y que se puede bajar hasta el 15 % de luminosidad para que el papel no se velo. Las cifras son grandes (hasta 200 px) y los botones también, para acertarlos con las manos húmedas.

Lleva los tiempos típicos a 20 °C ya puestos (revelado de papel RC 1 min, fibra 3 min…), ciclos y alarma. Funciona **sin internet** y también en iPads viejos: si tienes una tableta jubilada, todavía puedes usarla. Es [software libre](https://112books.github.io/rellotge-laboratori).

## <img class="post-ico" src="/images/utilitats/estenop.svg" alt="" width="28" height="28"> Estenop {#estenop}

El [Estenop](https://linuxbcn.com/ca/projectes/app-estenop/) es una calculadora de exposición para cámaras estenopeicas: hace el cálculo y la reciprocidad para más de veinte emulsiones. Todavía está en desarrollo, pero ya ahorra la tabla y la regla de cálculo.

## <img class="post-ico" src="/images/utilitats/forcats.svg" alt="" width="28" height="28"> Forçats {#forcats}

El [Forçats](https://linuxbcn.com/ca/projectes/forcats/) es un cuaderno de revelados para el cuarto oscuro: guardas cada combinación que pruebas (película, revelador, dilución, ISO de disparo y ISO a revelar, tiempo, temperatura, agitación) y la app calcula cuántos pasos has forzado, en tercios de paso. Cada ficha admite comentarios con fecha —densidad, contraste, grano, qué cambiarías— y se puede revelar desde la misma ficha.

El cronómetro recorre la cadena de seis pasos (revelado, stop, fijado, lavado, humectante y secado): un tic cada segundo el primer minuto, después solo los diez primeros segundos de cada minuto, y una señal en cada cambio de paso. Todo en **negro y rojo**, como la luz de seguridad.

No pretende sustituir al Massive Dev Chart: partes de sus datos y anotas los tuyos. Las fichas se guardan en un repositorio privado de GitHub tuyo, así que funciona **sin internet** en el cuarto oscuro y no pierdes nada si cambias de móvil. Es [software libre](https://forcats.linuxbcn.com/) (licencia MIT) y se entrega vacío.

## Dónde están

Las cuatro herramientas están en la página de [espacios](/es/espais/#aplicacions), junto con el resto del equipamiento del laboratorio. Del Positivador ya hablamos cuando lo terminamos: [Positivador WebApp, una pequeña herramienta para ayudarnos en el laboratorio](/es/blog/positivador-app/).

Las hemos hecho con la colaboración de [LinuxBCN](https://linuxbcn.com/ca/): ellos han puesto la programación y nosotros las pruebas en la cubeta. Las páginas de las cuatro apps están en catalán (LinuxBCN todavía no las tiene en castellano).
