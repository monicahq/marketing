---
title: 'Ahora puedes escribir cumpleaños en el calendario chino, coreano, hebreo, islámico o persa'
slug: birthdays-in-other-calendars
date: 2026-12-18
author: 'Regis Freyd'
description: 'Guarda un cumpleaños o un aniversario en el calendario en el que se celebra. Monica calcula cada año el día gregoriano en que cae y te avisa ese día.'
category: feature
icon: calendar
screenshot:
  src: /assets/images/blog/2026-12-18-birthdays-in-other-calendars-preview.webp
  alt: 'La sección Datos personales en modo edición, con el cumpleaños en el año 1969, tercer mes, día 6, la lista Calendario en Calendario chino, y la línea Next on 12/04/2027 bajo la fecha'
  caption: 'Elige el calendario, escribe la fecha como lo hace tu familia, y Monica te dice el próximo día en que cae.'
pullRequest: 8321
docs: https://my.monicahq.com/docs/en/people/keep-a-date-in-another-calendar
related: [smart-lists]
---
Mucha gente celebra su cumpleaños en un día de otro calendario. Digamos que la familia de Monica Geller celebra el suyo a la manera china: el sexto día del tercer mes. En el calendario gregoriano, ese día cambia cada año. Este año cayó en abril, el año que viene será el 12 de abril, y al siguiente en otro día.

Hasta ahora, Monica solo podía guardar una fecha gregoriana. Así que tenías dos malas opciones. Escribir el día gregoriano en que nació, y Monica te avisaba el día equivocado cada año. O buscar cada año el día correcto en una tabla de conversión, cambiar el cumpleaños a mano y esperar no olvidarlo. Lo mismo pasaba con un cumpleaños hebreo, el aniversario de una muerte en el calendario hebreo, un cumpleaños hijri o uno persa.

## Por qué lo hicimos

Es una de las funciones que más tiempo llevan pidiendo. Las peticiones llegaban una y otra vez, de familias que celebran el cumpleaños lunar de una abuela, de personas que viven con el calendario gregoriano en el trabajo y con el hijri o el hebreo en casa, y de personas en Irán y Afganistán, donde el calendario persa es el de todos los días.

Monica existe para ayudarte a recordar lo que importa de las personas que quieres. Un cumpleaños recordado el día equivocado no está recordado. Si tu familia guarda una fecha en su propio calendario, Monica debería guardarla así también.

## Cómo escribir una fecha en otro calendario

1. Abre tu bóveda. En su panel, elige **Personas** en la barra lateral.

2. Abre a la persona cuyo cumpleaños quieres cambiar, por ejemplo Monica Geller.

3. En **Datos personales**, elige **Editar**.

4. Bajo **Cumpleaños**, elige **Usar otro calendario** y luego selecciona el calendario en la lista **Calendario**, por ejemplo **Calendario chino**.

5. Escribe el año tal como ese calendario lo numera y luego elige el mes y el día. Si no sabes el año, marca **No sé el año**: el mes y el día bastan. La línea bajo la fecha dice cuándo cae la próxima vez.

6. Elige **Guardar esta sección**.

   ![La cabecera de la página de Monica Geller, con Birthday, Day 6 of the third month, 1969 (Chinese calendar), next on 12/04/2027 y 57 years old bajo su nombre](/assets/images/blog/2026-12-18-birthdays-in-other-calendars-header.webp "La página muestra la fecha tal como la escribiste, su calendario y el próximo día en que cae.")

Lo mismo funciona para cualquier fecha que vuelve cada año: un aniversario de boda, o cualquier campo de fecha recurrente de tus plantillas. Para volver atrás, elige **Calendario gregoriano** en la misma lista. Una fecha que ya introdujiste conserva su día cuando cambias su calendario.

## Por qué funciona bien en Monica

**Seis calendarios, calculados por la propia Monica.**

| Calendario | Se usa para | Años que cubre Monica |
| --- | --- | --- |
| Calendario chino | Año Nuevo lunar, cumpleaños y fiestas chinas | 1901 a 2099 |
| Calendario coreano | Seollal, Chuseok, cumpleaños coreanos | 1900 a 2049 |
| Calendario hebreo | Cumpleaños judíos, aniversarios de bar y bat mitzvá, yahrzeits | 5660 a 5861 |
| Calendario islámico (civil) | Fechas islámicas calculadas con una regla fija | 1317 a 1524 |
| Calendario islámico (Umm al-Qura) | El calendario que publica Arabia Saudí | 1365 a 1500 |
| Calendario persa | Cumpleaños iraníes y afganos, Nowruz | 1278 a 1479 |

Monica calcula los días a partir de las tablas que publican las autoridades de cada calendario, como el Hong Kong Observatory para el calendario chino. Nunca consulta un servicio externo, así que nadie más se entera de quién guardas el cumpleaños.

**Los avisos llegan el día correcto, cada año.** Un aviso sobre una fecha de otro calendario llega el día gregoriano en que la fecha cae ese año, y su correo da la fecha en ambos calendarios. Puede llegar una vez, o cada año.

**Los días que no existen todos los años se tratan como lo hace cada calendario.** Un cumpleaños chino o coreano en un mes intercalar vuelve, en los años sin uno, en el mes ordinario del mismo nombre. Una fecha hebrea en Adar sigue a Adar I o Adar II en un año bisiesto. Un día 30 cae el 29 en un mes que solo tiene 29 días.

**La edad sigue siendo fiel.** La edad bajo un nombre cuenta siempre años gregorianos, para que coincida con los documentos de identidad. La línea que anuncia un cumpleaños cuenta los años en el calendario propio de la fecha, y lo dice, porque un año lunar es más corto: alguien nacido el 1 de Ramadán de 1414 tiene 32 años, y cumple 34 años hijri en su próximo cumpleaños.

**Las listas inteligentes también encuentran estas fechas.** Una lista inteligente de las personas cuyo cumpleaños es hoy, este mes o en los próximos días incluye las escritas en otro calendario.

**El calendario va a todas partes adonde van tus datos.** El calendario de tu teléfono muestra el cumpleaños el día correcto cada año. La agenda de contactos de tu teléfono recibe la fecha gregoriana que entiende, mientras Monica conserva la original, así que un teléfono no puede convertir un cumpleaños lunar en uno gregoriano al devolverlo. Las exportaciones e importaciones de cuenta, la API y los asistentes conectados mediante MCP también conservan el calendario, y tres nuevos endpoints permiten a las aplicaciones listar los calendarios, los meses de un año y los días en que vuelve una fecha.

**Se lee con naturalidad en tu idioma.** Los nombres de los calendarios y los meses están traducidos, y el control se muestra de derecha a izquierda en árabe y otros idiomas que se escriben de derecha a izquierda.

![La misma sección Datos personales en árabe, dispuesta de derecha a izquierda, con el calendario chino elegido](/assets/images/blog/2026-12-18-birthdays-in-other-calendars-rtl.webp "El mismo control en árabe, dispuesto de derecha a izquierda.")

## Qué tener en cuenta

- **Un día hebreo o islámico empieza al ponerse el sol.** Monica da el día gregoriano que la fecha cubre a la luz del día, así que una celebración que empieza la noche anterior comienza la noche previa.
- **Los meses islámicos suelen empezar cuando se ve la luna nueva**, lo que depende de dónde estés. Los dos calendarios islámicos de Monica se calculan por adelantado, así que una comunidad que espera a la luna puede diferir en uno o dos días. Elige el que sigue tu familia. En caso de duda, Umm al-Qura es el más ampliamente publicado.
- **Las fechas que ocurren una sola vez siguen siendo gregorianas**, como la fecha de un evento de vida.
- **Los avisos sobre estas fechas llegan una vez o cada año.** No se ofrecen avisos semanales ni mensuales para ellas.
- **Quien celebra en dos calendarios** puede tener la segunda fecha en otro campo de fecha, cada uno con su propio aviso.
