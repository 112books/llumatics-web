---
title: "Eines pròpies: el Positivador, el Rellotge de laboratori, l'Estenop i Forçats"
lead: "Quatre aplicacions web que hem fet amb LinuxBCN per al laboratori i la fotografia estenopeica. Són gratuïtes, funcionen al navegador i no cal instal·lar res."
description: "El Positivador, el Rellotge de laboratori, l'Estenop i Forçats: quatre eines web fetes amb LinuxBCN per al laboratori i la fotografia estenopeica."
image: "/images/blog/positivador-app.png"
date: 2026-12-22
tags: ["eines", "aplicacions", "laboratori", "estenopeica", "programari lliure"]
draft: false
---

Al laboratori hi ha moments que demanen una eina petita i precisa: mirar un negatiu abans de passar-lo a paper, controlar el temps de cubeta sense encendre la llum blanca, calcular l'exposició d'una estenopeica sense fer números a mà.

Per això hem desenvolupat, amb la col·laboració de [LinuxBCN](https://linuxbcn.com/ca/), **quatre aplicacions web**: el **Positivador**, el **Rellotge de laboratori**, l'**Estenop** i **Forçats**. Són gratuïtes, funcionen al navegador i no cal instal·lar res. No són cursos ni substitueixen res del que es fa a la cubeta: són eines.

## <img class="post-ico" src="/images/utilitats/positivador.svg" alt="" width="28" height="28"> Positivador {#positivador}

El [Positivador](https://linuxbcn.com/ca/projectes/app-positivador/) fa servir la càmera del mòbil per invertir el negatiu i mostrar-lo en positiu a la pantalla, en temps real. La imatge es pot girar (el negatiu està voltejat), rotar i congelar per mirar-la amb calma; la versió pro, a més, la desa al dispositiu.

Va bé abans de decidir una còpia: veus si el negatiu està subrevelat o sobrerevelat i quina densitat tens a les zones fosques.

## <img class="post-ico" src="/images/utilitats/rellotge-laboratori.png" alt="" width="28" height="28"> Rellotge de laboratori {#rellotge-de-laboratori}

El [Rellotge de laboratori](https://linuxbcn.com/ca/projectes/rellotge-laboratori/) és un rellotge de cambra fosca que només fa servir **negre i vermell**, com la llum de seguretat, i que es pot baixar fins al 15 % de lluminositat perquè el paper no es vetlli. Les xifres són grosses (fins a 200 px) i els botons també, per encertar-los amb les mans humides.

Porta els temps típics a 20 °C ja posats (revelat de paper RC 1 min, fibra 3 min…), cicles i alarma. Funciona **sense internet** i també en iPads vells: si tens una tauleta jubilada, encara pots fer-la servir. És [programari lliure](https://112books.github.io/rellotge-laboratori).

## <img class="post-ico" src="/images/utilitats/estenop.svg" alt="" width="28" height="28"> Estenop {#estenop}

L'[Estenop](https://linuxbcn.com/ca/projectes/app-estenop/) és una calculadora d'exposició per a càmeres estenopeiques: fa el càlcul i la reciprocitat per a més de vint emulsions. Encara és en desenvolupament, però ja estalvia la taula i la regla de càlcul.

## <img class="post-ico" src="/images/utilitats/forcats.svg" alt="" width="28" height="28"> Forçats {#forcats}

El [Forçats](https://linuxbcn.com/ca/projectes/forcats/) és un quadern de revelats per a la cambra fosca: hi deses cada combinació que proves (pel·lícula, revelador, dilució, ISO de disparar i ISO a revelar, temps, temperatura, agitació) i l'app calcula quants passos has forçat, en tercs de pas. Cada fitxa admet comentaris amb data —densitat, contrast, gra, què canviaries— i es pot revelar des de la mateixa fitxa.

El cronòmetre recorre la cadena de sis passos (revelat, stop, fixat, rentat, humectant i assecat): un tic cada segon el primer minut, després només els deu primers segons de cada minut, i un senyal a cada canvi de pas. Tot en **negre i vermell**, com la llum de seguretat.

No pretén substituir el Massive Dev Chart: hi parteixes de les seves dades i hi anotes les teves. Les fitxes es guarden en un repo privat de GitHub teu, així que funciona **sense internet** a la cambra fosca i no perds res si canvies de mòbil. És [programari lliure](https://forcats.linuxbcn.com/) (llicència MIT) i es lliura buit.

## On són

Les quatre eines són a la pàgina d'[espais](/espais/#aplicacions), amb la resta de l'equipament del laboratori. Del Positivador ja en vam parlar quan el vam enllestir: [Positivador WebApp, una petita eina per ajudar-nos al laboratori](/blog/positivador-app/).

Les hem fet amb la col·laboració de [LinuxBCN](https://linuxbcn.com/ca/): ells hi han posat la programació, i nosaltres les proves a la cubeta.
