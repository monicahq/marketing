---
title: 'Agora você pode mostrar o Gravatar dos contatos que não têm foto'
slug: gravatar-for-contacts
date: 2026-12-17
author: 'Regis Freyd'
description: 'Ative uma única configuração, e uma pessoa sem foto mostra a imagem que escolheu em gravatar.com no lugar das iniciais. Ela fica desativada até você ativar, e o Gravatar nunca sabe quem está olhando.'
category: feature
icon: profile
screenshot:
  src: /assets/images/blog/2026-12-17-gravatar-for-contacts-preview.webp
  alt: 'A tela Preferências, com Links definido como Nomes legíveis, e depois Usar o Gravatar para contatos sem foto com sua descrição, seu botão de ajuda e seu interruptor ligado'
  caption: 'Um interruptor em Preferências, logo abaixo de Links.'
pullRequest: 8308
docs: https://my.monicahq.com/docs/en/your-account-and-security/preferences
---
Até agora, uma pessoa para quem você não tinha dado uma foto aparecia sempre com as iniciais. Rachel Green era um RG em um círculo cinza, na lista, na página dela, na busca e no painel, embora Rachel já tivesse escolhido há muito tempo uma imagem sua para o endereço de e-mail.

Muita gente já tem essa imagem. Ela vive no [Gravatar](https://gravatar.com), um serviço gratuito em que alguém associa uma imagem a um endereço de e-mail, e muitos sites a usam para mostrar um rosto ao lado de um nome. A Monica agora pode fazer o mesmo. Ative uma única configuração, e um contato sem foto mostra a imagem que escolheu no Gravatar, em todo lugar onde a Monica o desenha. Uma pessoa sem Gravatar mantém as iniciais.

Três coisas continuam como eram:

- **Uma foto que você envia sempre vem primeiro.** Ativar a configuração nunca substitui uma imagem que você escolheu.
- **Ela fica desativada até você ativar.** Nada muda para você a menos que você peça.
- **O Gravatar nunca sabe quem está olhando.** A Monica pergunta ao Gravatar por conta própria, do seu próprio servidor, e não do seu navegador. O Gravatar recebe uma forma embaralhada do endereço de e-mail, que ele não consegue transformar de volta no endereço. Ele nunca recebe o endereço em si, o nome da pessoa, o seu nome ou o seu endereço IP.

## Como mostrar o Gravatar dos seus contatos

1. Abra o seu cofre. No painel dele, abra o menu da sua conta, aquele com as suas iniciais no canto superior direito.

   ![A barra superior do painel, com o sino, o botão de tema e o menu da conta mostrando as iniciais MG](/assets/images/blog/2026-12-17-gravatar-for-contacts-topbar.webp "O menu da sua conta fica no fim da barra superior.")

2. Escolha **Configurações da conta**.

3. Na barra lateral, em **Você**, escolha **Preferências**.

   ![A barra lateral das configurações, com Preferências selecionado entre Segurança e acessos e Notificações](/assets/images/blog/2026-12-17-gravatar-for-contacts-sidebar.webp "Preferências fica no primeiro grupo da barra lateral das configurações.")

4. Em **Links**, ative **Usar o Gravatar para contatos sem foto**. A configuração é salva assim que você aciona o interruptor, e acompanha você em todos os dispositivos em que entrar. O **?** ao lado do interruptor explica o que é o Gravatar.

Volte ao seu cofre. Quem tem uma imagem no Gravatar agora a mostra no lugar das iniciais, nas listas, na página da pessoa, na busca e no painel.

## O que a configuração faz

- **A Monica tenta todos os endereços.** Se Rachel tem vários endereços de e-mail, a Monica os tenta na ordem em que a página dela os mostra, e usa o primeiro que tiver uma imagem.
- **Um endereço sensível nunca é enviado.** Um endereço de e-mail que você marcou como sensível não vai para o Gravatar, seja qual for a configuração.
- **As páginas nunca esperam o Gravatar.** Uma página desenha as iniciais na hora, e a imagem toma o lugar delas quando chega, de modo que uma lista longa carrega tão rápido quanto antes.
- **A Monica lembra a resposta por até uma semana**, de modo que o Gravatar é consultado raramente.
- **A imagem só é mostrada.** Ela não é salva como a foto da pessoa, e não faz parte de uma exportação nem do que o seu telefone sincroniza.

## Para as ferramentas que você conecta à Monica

A configuração pode ser lida e alterada pela API, e por um assistente por meio de duas novas ferramentas do servidor MCP, uma para ler a sua conta e outra para atualizar as suas preferências.

Uma mudança na API pede um aviso. Buscar a imagem de um contato agora sempre responde com uma imagem: a foto dele, senão o Gravatar, senão as iniciais desenhadas como SVG. Ela não responde mais 404 para um contato sem foto, e um cabeçalho `X-Avatar-Source` diz qual das três você recebeu. Todo contato que a API devolve também traz `avatar_url`, o endereço dessa imagem. Se a sua integração tratava um 404 como "sem foto", ela precisa de uma pequena mudança.
