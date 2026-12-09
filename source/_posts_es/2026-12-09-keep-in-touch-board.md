---
title: 'Ahora puedes ordenar a todos los de una bóveda por ritmo, en un solo tablero'
slug: keep-in-touch-board
date: 2026-12-09
author: 'Regis Freyd'
description: 'Un tablero Mantener el contacto en cada bóveda, con una columna por cada ritmo y otra para las personas sobre las que aún no has decidido. Arrastra una tarjeta, y Monica sabe cada cuánto quieres retomar el contacto.'
category: feature
icon: grip
screenshot:
  src: /assets/images/blog/2026-12-09-keep-in-touch-board-preview.webp
  alt: 'El tablero Mantener el contacto de la bóveda Personal: Aún sin decidir primero, con las personas que no tienen ritmo, luego Mike Hannigan en Cada semana, nadie todavía en Cada dos semanas, Joey Tribbiani con 7 días de retraso y Rachel Green en Cada mes, y Phoebe Buffay en Cada tres meses'
  caption: 'Todos los de la bóveda, ordenados según cada cuánto quieres retomar el contacto.'
pullRequest: 8171
docs: https://my.monicahq.com/docs/en/relationships-and-life-events/keep-in-touch
related: [keep-in-touch]
---
Monica ha aprendido hace poco a [sugerir cuándo retomar el contacto con alguien](/es/blog/keep-in-touch/). Eliges cada cuánto te gustaría ver a una persona, y Monica cuenta desde la última vez que estuvisteis en contacto.

Había un inconveniente. Elegías ese ritmo desde la página de cada persona, de una en una. Para los tres amigos en los que piensas primero, no pasa nada. Para toda una bóveda, significa abrir veinte páginas, y nada te decía de quién aún no habías decidido. Ursula, Richard y Frank Jr. simplemente no aparecían.

Ahora cada bóveda tiene un tablero **Mantener el contacto**. Tiene una columna por cada ritmo, desde cada semana hasta cada año, y una columna llamada **Aún sin decidir**, donde esperan todos los demás. Mueve una tarjeta de una columna a otra, y esa persona tiene un ritmo. Puedes ordenar una bóveda entera de una sentada, y ver de un vistazo con quién mantienes el contacto, y cada cuánto.

El tablero no te pide que des un ritmo a todo el mundo. Dejar a alguien en **Aún sin decidir** es una respuesta perfectamente válida: Monica no sugiere nada para esa persona. Una tarjeta es una persona, no una tarea que despachar.

## Cómo ordenar a todos por ritmo

1. Abre tu bóveda. En la barra lateral, elige **Mantener el contacto**, justo encima de **Personas**. Si estás en la vista Mantener el contacto del panel, **Verlos por ritmo** lleva al mismo sitio.

   ![La barra lateral de la bóveda Personal, con Mantener el contacto seleccionado justo encima de Personas, bajo el encabezado Personas](/assets/images/blog/2026-12-09-keep-in-touch-board-sidebar.webp "Mantener el contacto está justo encima de Personas.")

2. Busca a la persona a la que quieres dar un ritmo. Todos los que no tienen uno están en **Aún sin decidir**, la primera columna. Para encontrar a alguien rápido, escribe parte de su nombre o apodo en **Filtrar personas**.

3. Arrastra su tarjeta a la columna que quieras, como **Cada dos semanas**. Sin ratón, o en un teléfono, elige en su lugar la flecha de su tarjeta, y luego el ritmo bajo **Mover a**.

   ![La tarjeta de Ross Geller en Aún sin decidir, último contacto hace 11 días, con su menú abierto en un teléfono bajo Mover a, que lista Aún sin decidir, Cada semana, Cada dos semanas, Cada mes, Cada tres meses, Cada seis meses, Cada año y Otro ritmo, en su página](/assets/images/blog/2026-12-09-keep-in-touch-board-move.webp "No hace falta ratón: cada tarjeta tiene su propio menú.")

4. La línea sobre el tablero dice qué ha cambiado, y cuándo se sugerirá a la persona la próxima vez. Si moviste la tarjeta equivocada, elige **Deshacer**, y todo vuelve a como estaba.

   ![El tablero después de mover a Ross Geller, con la línea de arriba que dice Ross Geller: Cada dos semanas. Próximo momento en 3 días, el botón Deshacer a su lado, y su tarjeta ahora en Cada dos semanas](/assets/images/blog/2026-12-09-keep-in-touch-board-moved.webp "Monica dice qué ha cambiado, y Deshacer está ahí mismo.")

Eso es todo. A partir de entonces, Ross se sugiere como cualquiera a quien elegiste un ritmo desde su página: en el panel, en el correo si lo pediste, y en su página.

## Qué hace un movimiento

- **Un movimiento conserva lo que ya registraste.** El día de tu último contacto sigue igual, y el próximo momento se vuelve a calcular a partir de él con el nuevo ritmo.
- **Un movimiento termina un aplazamiento.** Si habías aplazado a Rachel, moverla a otro ritmo vuelve a sugerirla según el nuevo calendario.
- **Mover a alguien a Aún sin decidir desactiva Mantener el contacto para esa persona.** Monica pregunta antes. Sus eventos de vida y su Último contacto se quedan como están.
- **Otro ritmo** reúne a las personas con las que mantienes el contacto cada cierto número de días que elijas, como cada 10 días. No admite tarjetas: el número de días se elige en la página de la persona, y el menú de la tarjeta lleva allí.
- **En un teléfono**, los botones sobre el tablero muestran una columna a la vez, y el filtro reduce todas las columnas a la vez.

Tu propio contacto no está en el tablero, ni tampoco los contactos archivados o parciales, por las mismas razones por las que no pueden tener un ritmo.

Las herramientas que conectes a Monica, mediante la API o el servidor MCP, también pueden leer el tablero: pueden listar las personas de una columna, y cuántas personas tiene cada columna.
