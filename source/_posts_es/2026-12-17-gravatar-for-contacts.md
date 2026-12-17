---
title: 'Ahora puedes mostrar el Gravatar de los contactos que no tienen foto'
slug: gravatar-for-contacts
date: 2026-12-17
author: 'Regis Freyd'
description: 'Activa un solo ajuste, y una persona sin foto muestra la imagen que eligió en gravatar.com en lugar de sus iniciales. Está desactivado hasta que lo actives, y Gravatar nunca sabe quién está mirando.'
category: feature
icon: profile
screenshot:
  src: /assets/images/blog/2026-12-17-gravatar-for-contacts-preview.webp
  alt: 'La pantalla Preferencias, con Enlaces en Nombres legibles, y debajo Usar Gravatar para los contactos sin foto con su descripción, su botón de ayuda y su interruptor activado'
  caption: 'Un interruptor en Preferencias, justo debajo de Enlaces.'
pullRequest: 8308
docs: https://my.monicahq.com/docs/en/your-account-and-security/preferences
---
Hasta ahora, una persona a la que no habías puesto una foto aparecía siempre con sus iniciales. Rachel Green era una RG en un círculo gris, en la lista, en su página, en la búsqueda y en el panel, aunque Rachel hubiera elegido hacía tiempo una imagen suya para su dirección de correo.

Mucha gente ya tiene esa imagen. Vive en [Gravatar](https://gravatar.com), un servicio gratuito donde alguien asocia una imagen a una dirección de correo, y muchos sitios web la usan para mostrar una cara junto a un nombre. Monica ahora puede hacer lo mismo. Activa un solo ajuste, y un contacto sin foto muestra la imagen que eligió en Gravatar, en todos los lugares donde Monica lo dibuja. Una persona sin Gravatar conserva sus iniciales.

Tres cosas siguen como estaban:

- **Una foto que subes tiene siempre prioridad.** Activar el ajuste nunca sustituye una imagen que hayas elegido.
- **Está desactivado hasta que lo actives.** Nada cambia para ti a menos que lo pidas.
- **Gravatar nunca sabe quién está mirando.** Monica pregunta a Gravatar ella misma, desde su propio servidor, y no desde tu navegador. Gravatar recibe una forma codificada de la dirección de correo, que no puede convertir de nuevo en la dirección. Nunca recibe la dirección en sí, ni el nombre de la persona, ni el tuyo, ni tu dirección IP.

## Cómo mostrar el Gravatar de tus contactos

1. Abre tu bóveda. En su panel, abre el menú de tu cuenta, el de tus iniciales en la esquina superior derecha.

   ![La barra superior del panel, con la campana, el botón del tema y el menú de la cuenta que muestra las iniciales MG](/assets/images/blog/2026-12-17-gravatar-for-contacts-topbar.webp "El menú de tu cuenta está al final de la barra superior.")

2. Elige **Ajustes de la cuenta**.

3. En la barra lateral, bajo **Usted**, elige **Preferencias**.

   ![La barra lateral de los ajustes, con Preferencias seleccionado entre Seguridad y acceso y Notificaciones](/assets/images/blog/2026-12-17-gravatar-for-contacts-sidebar.webp "Preferencias está en el primer grupo de la barra lateral de los ajustes.")

4. En **Enlaces**, activa **Usar Gravatar para los contactos sin foto**. El ajuste se guarda en cuanto accionas el interruptor, y te sigue a cada dispositivo desde el que inicies sesión. El **?** junto al interruptor explica qué es Gravatar.

Vuelve a tu bóveda. Cualquiera que tenga una imagen en Gravatar la muestra ahora en lugar de sus iniciales, en las listas, en su página, en la búsqueda y en el panel.

## Qué hace el ajuste

- **Monica prueba todas las direcciones.** Si Rachel tiene varias direcciones de correo, Monica las prueba en el orden en que las muestra su página, y usa la primera que tenga una imagen.
- **Una dirección sensible nunca se envía.** Una dirección de correo que hayas marcado como sensible no va a Gravatar, diga lo que diga el ajuste.
- **Las páginas nunca esperan a Gravatar.** Una página dibuja las iniciales de inmediato, y la imagen ocupa su lugar cuando llega, así que una lista larga carga igual de rápido que antes.
- **Monica recuerda la respuesta hasta una semana**, así que a Gravatar se le pregunta pocas veces.
- **La imagen solo se muestra.** No se guarda como foto de la persona, y no forma parte de una exportación ni de lo que sincroniza tu teléfono.

## Para las herramientas que conectas a Monica

El ajuste se puede leer y cambiar a través de la API, y mediante un asistente con dos herramientas nuevas del servidor MCP, una para leer tu cuenta y otra para actualizar tus preferencias.

Un cambio en la API necesita una advertencia. Obtener la imagen de un contacto ahora responde siempre con una imagen: su foto, si no su Gravatar, si no sus iniciales dibujadas como SVG. Ya no responde 404 para un contacto sin foto, y una cabecera `X-Avatar-Source` indica cuál de las tres has recibido. Cada contacto que devuelve la API lleva además `avatar_url`, la dirección de esa imagen. Si tu integración trataba un 404 como «sin foto», necesita un pequeño cambio.
