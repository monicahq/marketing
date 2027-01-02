---
title: 'El código abierto debería ser más abierto en la era de la IA'
slug: open-source-should-be-more-open
date: 2027-01-01
author: 'Regis Freyd'
description: 'Algunos proyectos cierran o restringen ahora los pull requests externos por culpa del código generado con IA. Creemos que eso va contra la filosofía del código abierto, y esto es lo que haremos nosotros en Monica.'
card:
  description: 'Cerrar los pull requests externos va contra el open source. Esto haremos.'
---
En un momento en que contribuir al código abierto nunca había sido tan fácil, algunos proyectos están haciendo que contribuir sea más difícil que nunca.

Actualmente hay una tendencia en el mundo del código abierto: cerrar los pull requests externos o restringir mucho quién puede enviarlos. Hemos visto bastantes ejemplos en 2026:

- [tldraw](https://github.com/tldraw/tldraw/issues/7695) empezó a cerrar automáticamente los pull requests externos en enero de 2026 para hacer frente a la avalancha de código generado con IA, manteniendo abiertos los issues y las discusiones.
- [Ladybird](https://github.com/LadybirdBrowser/ladybird/blob/master/CONTRIBUTING.md) dejó por completo de aceptar pull requests externos y limita todos los cambios de código a los mantenedores del proyecto.
- [Ghostty](https://github.com/ghostty-org/ghostty/blob/main/CONTRIBUTING.md) introdujo un sistema de avales: los nuevos colaboradores deben ser aprobados por un mantenedor antes de poder enviar pull requests.
- [OpenAI's Codex](https://github.com/openai/codex/blob/main/docs/contributing.md), con cierta ironía, también dejó de aceptar contribuciones de código externas y anima a la comunidad a contribuir a través de issues.
- [Godot](https://godotengine.org/article/contribution-policy-2026/) anunció en junio de 2026 que prohibiría el código generado con IA en cantidades sustanciales, y que los nuevos colaboradores con tres PR fusionados o menos no podrán enviar nuevas funcionalidades ni grandes refactorizaciones sin la aprobación previa de un mantenedor.
- [curl](https://daniel.haxx.se/blog/2026/01/26/the-end-of-the-curl-bug-bounty/), aunque no cerró los PR externos, puso fin en enero de 2026 a su programa de bug bounty remunerado y expulsa a quienes envían contenido generado con IA de baja calidad.

Entiendo por qué los mantenedores de estos proyectos lo hacen. En este nuevo mundo de agentes, enviar código a un proyecto que te gusta es más fácil que nunca. Lo hemos visto en [nuestro propio repositorio](https://github.com/monicahq/monica/pulls): en las últimas semanas hemos pasado de unos pocos PR por semana a decenas al día.

Personalmente, me parece increíble. Demuestra lo apasionada que es la comunidad con el proyecto. Al fin y al cabo, es su proyecto.

Por supuesto, no todas las contribuciones son buenas. Algunas personas envían código que ni siquiera ellas mismas entienden. Generar un PR con un agente lleva unos minutos, pero revisarlo puede llevarle horas a un mantenedor. Y una vez fusionado el código, es el mantenedor quien tendrá que mantenerlo durante años. Para quienes mantienen proyectos de código abierto en su tiempo libre, este es un problema muy real.

Sé que esto supone una gran carga para los mantenedores. En cada PR tenemos que asegurarnos de que no introduzca complejidad innecesaria, problemas de seguridad, bugs, etc. Pero hay una buena noticia: tú también puedes poner a tus agentes a trabajar en este problema.

Estamos en una situación en la que necesitamos implantar algún tipo de software factory para automatizar este proceso. Ahora mismo, revisarlo todo nos lleva mucho tiempo a Alexis y a mí. Pero es un problema estupendo de tener. La mayoría de los proyectos de código abierto matarían por tener una audiencia tan apasionada.

Creo que cerrar los pull requests externos va contra toda la filosofía del código abierto. Algunos puristas dirían que el código abierto consiste en poder leer el código fuente. Por supuesto que sí. Pero no es solo eso. Todo el mundo del código abierto se ha construido en torno a personas que contribuyen. Esa es la belleza de publicar tu código para que el mundo lo vea.

Hay un enorme orgullo en saber que has contribuido a una pequeña parte de un software que te gusta. Escribir un issue no da la misma sensación de pertenencia. Cerrar los PR externos elimina esa sensación de pertenencia. Si solo aceptas issues, tu proyecto se convertirá en un cementerio de ideas.

Además, aceptar pull requests externos no significa que tengas que fusionarlos todos. Puedes seguir siendo extremadamente exigente con la calidad del código que entra en tu proyecto. Puedes rechazar un PR porque no tiene sentido para tu proyecto. Eso está perfectamente bien. Mantener abiertas las contribuciones no significa bajar tus estándares.

Creo que una mejor manera de hacer las cosas es explicar claramente a la comunidad de qué trata el proyecto, cuál es su filosofía, cuáles son las reglas y qué no harás nunca, para que la comunidad entienda hacia dónde va el proyecto. Eso ayuda a la comunidad a entender cómo puede contribuir.

Después también puedes comunicar claramente tu hoja de ruta y preparar con antelación algunos issues importantes (aquí, issues = especificaciones). Si tu proyecto tiene buenos skills y un sistema de diseño razonable, los colaboradores pueden trabajar ellos mismos en esos grandes issues.

También creo que el papel del mantenedor de código abierto va a cambiar bastante en los próximos años. Hasta hace poco, uno de los mayores problemas de un proyecto de código abierto era encontrar personas con el tiempo y los conocimientos técnicos para escribir código. Mañana, escribir código probablemente será la parte más fácil de mantener un proyecto.

Como mantenedores, tendremos que dedicar más tiempo a pensar en qué queremos construir, por qué queremos construirlo, cómo queremos que encajen las cosas y qué no queremos en nuestro proyecto. También tendremos que dedicar más tiempo a construir las herramientas que permitan a la comunidad contribuir sin perder la calidad del proyecto.

Y creo que ese es un problema mucho más interesante de resolver que averiguar cómo escribir todo el código nosotros mismos.

En [Monica](/es/), esto es lo que queremos hacer en enero. Llevará algo de tiempo convertir estas ideas en una hoja de ruta y unos issues concretos, pero así vemos el mundo del mañana para los proyectos de código abierto.

La idea de fondo es dar a personas de todo el mundo los medios para ayudar a construir software que aporte valor al mundo. La gente quiere ayudar. Deja que gasten sus tokens, su tiempo y su atención en tus ideas.
