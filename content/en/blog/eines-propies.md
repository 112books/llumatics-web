---
title: "Our own tools: the Positivador, the Darkroom Timer, Estenop and Forçats"
lead: "Four web apps we have built with LinuxBCN for darkroom work and pinhole photography. They are free, they run in the browser and there is nothing to install."
description: "Positivador, Darkroom Timer, Estenop and Forçats: four web tools built with LinuxBCN for the darkroom and pinhole photography."
image: "/images/blog/positivador-app.png"
date: 2026-12-22
tags: ["eines", "aplicacions", "laboratori", "estenopeica", "programari lliure"]
draft: false
---

Some moments in the darkroom call for a small, precise tool: looking at a negative before printing it, keeping an eye on the tray without switching on the white light, working out the exposure for a pinhole camera instead of doing the numbers by hand.

So we have built, with the collaboration of [LinuxBCN](https://linuxbcn.com/en/), **four web apps**: the **Positivador**, the **Darkroom Timer**, **Estenop** and **Forçats**. They are free, they run in the browser and there is nothing to install. They are not courses, and they do not replace anything that happens in the tray: they are tools.

## <img class="post-ico" src="/images/utilitats/positivador.svg" alt="" width="28" height="28"> Positivador {#positivador}

The [Positivador](https://linuxbcn.com/en/projectes/app-positivador/) uses your phone's camera to invert the negative and show it as a positive on the screen, live. You can flip the image (the negative is mirrored), rotate it and freeze the frame to look at it calmly; the pro version also saves it to your device.

It is handy before committing to a print: you can see whether the negative is under- or overdeveloped and how much density you have in the shadows.

## <img class="post-ico" src="/images/utilitats/rellotge-laboratori.png" alt="" width="28" height="28"> Darkroom Timer {#rellotge-de-laboratori}

The [Darkroom Timer](https://linuxbcn.com/en/projectes/rellotge-laboratori/) is a darkroom clock that only uses **black and red**, like a safelight, and can be dimmed to 15 % so the paper is not fogged. The digits are big (up to 200 px) and so are the buttons, so you can hit them with wet hands.

It comes with the usual times at 20 °C already set (RC paper 1 min, fibre 3 min…), plus cycles and an alarm. It works **offline** and on old iPads too: if you have a retired tablet, you can still use it. It is [free software](https://112books.github.io/rellotge-laboratori).

## <img class="post-ico" src="/images/utilitats/estenop.svg" alt="" width="28" height="28"> Estenop {#estenop}

[Estenop](https://linuxbcn.com/en/projectes/app-estenop/) is an exposure calculator for pinhole cameras: it works out the exposure and reciprocity for more than twenty films. It is still in development, but it already saves you the table and the slide rule.

## <img class="post-ico" src="/images/utilitats/forcats.svg" alt="" width="28" height="28"> Forçats {#forcats}

[Forçats](https://linuxbcn.com/en/projectes/forcats/) is a development notebook for the darkroom: it keeps every combination you try (film, developer, dilution, shooting ISO and developing ISO, time, temperature, agitation) and works out how many stops you have pushed, in third stops. Each record takes dated comments —density, contrast, grain, what you would change— and you can develop straight from it.

The timer runs the six-step chain (develop, stop, fix, wash, wetting agent, dry): a tick every second for the first minute, then only the first ten seconds of each minute, and a signal at every step change. Everything in **black and red**, like a safelight.

It does not set out to replace the Massive Dev Chart: you start from its data and jot down your own. Your records live in a private GitHub repo of yours, so it works **offline** in the darkroom and you lose nothing if you change phones. It is [free software](https://forcats.linuxbcn.com/) (MIT licence) and it ships empty.

## Where to find them

The four tools are on the [spaces](/en/espais/#aplicacions) page, alongside the rest of the darkroom equipment. We wrote about the Positivador when we finished it: [Positivador WebApp, a small tool to help us in the darkroom](/en/blog/positivador-app/).

We built them with the collaboration of [LinuxBCN](https://linuxbcn.com/en/): they did the coding, we did the testing in the tray.
