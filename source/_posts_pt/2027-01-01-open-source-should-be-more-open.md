---
title: 'O open source deveria ser mais aberto na era da IA'
slug: open-source-should-be-more-open
date: 2027-01-01
author: 'Regis Freyd'
description: 'Alguns projetos fecham ou restringem agora os pull requests externos por causa do código gerado por IA. Achamos que isso vai contra a filosofia do open source, e é isto que vamos fazer em vez disso no Monica.'
card:
  description: 'Fechar pull requests externos vai contra a filosofia do open source. Eis o que vamos fazer.'
---
Numa altura em que contribuir para o open source nunca foi tão fácil, alguns projetos estão a tornar a contribuição mais difícil do que nunca.

Existe atualmente uma tendência no mundo do open source: fechar os pull requests externos ou restringir bastante quem os pode submeter. Vimos vários exemplos disso em 2026:

- O [tldraw](https://github.com/tldraw/tldraw/issues/7695) começou a fechar automaticamente os pull requests externos em janeiro de 2026 para lidar com a enxurrada de código gerado por IA, mantendo abertos os issues e as discussões.
- O [Ladybird](https://github.com/LadybirdBrowser/ladybird/blob/master/CONTRIBUTING.md) deixou por completo de aceitar pull requests externos e limita todas as alterações de código aos mantenedores do projeto.
- O [Ghostty](https://github.com/ghostty-org/ghostty/blob/main/CONTRIBUTING.md) introduziu um sistema de aval: os novos contribuidores têm de ser aprovados por um mantenedor antes de poderem submeter pull requests.
- O [OpenAI's Codex](https://github.com/openai/codex/blob/main/docs/contributing.md), com alguma ironia, também deixou de aceitar contribuições de código externas e incentiva a comunidade a contribuir através de issues.
- O [Godot](https://godotengine.org/article/contribution-policy-2026/) anunciou em junho de 2026 que iria proibir código gerado por IA em quantidade substancial, e que os novos contribuidores com três PRs integrados ou menos não poderão submeter novas funcionalidades nem grandes refatorações sem aprovação prévia de um mantenedor.
- O [curl](https://daniel.haxx.se/blog/2026/01/26/the-end-of-the-curl-bug-bounty/), embora não tenha fechado os PRs externos, pôs fim em janeiro de 2026 ao seu programa de bug bounty pago e bane quem submete conteúdo gerado por IA de baixa qualidade.

Percebo porque é que os mantenedores destes projetos o fazem. Neste novo mundo de agentes, submeter código a um projeto de que se gosta é mais fácil do que nunca. Vimo-lo no [nosso próprio repositório](https://github.com/monicahq/monica/pulls): nas últimas semanas passámos de alguns PRs por semana para dezenas por dia.

Pessoalmente, acho isso fantástico. Mostra o quão apaixonada é a comunidade pelo projeto. De qualquer forma, é o projeto deles.

Claro que nem todas as contribuições são boas. Algumas pessoas submetem código que nem elas próprias percebem. Gerar um PR com um agente demora uns minutos, mas um mantenedor pode levar horas a revê-lo. E, depois de o código ser integrado, é o mantenedor quem terá de o manter durante anos. Para quem mantém projetos open source no seu tempo livre, este é um problema muito real.

Sei que isto coloca um grande peso sobre os mantenedores. Em cada PR, temos de garantir que não introduz complexidade desnecessária, problemas de segurança, bugs, etc. Mas há uma boa notícia: vocês também podem apontar os vossos agentes a este problema.

Estamos numa situação em que precisamos de implementar uma espécie de software factory para automatizar este processo. Neste momento, o Alexis e eu gastamos muito tempo a rever tudo. Mas é um problema tão bom de se ter. A maioria dos projetos open source mataria por ter uma audiência tão apaixonada.

Acredito que fechar os pull requests externos vai contra toda a filosofia do open source. Alguns puristas diriam que o open source é poder ler o código-fonte. Claro que é. Mas não é só isso. Todo o mundo do open source foi construído em torno de pessoas que contribuem. Essa é a beleza de publicar o código para o mundo ver.

Há um grande orgulho em saber que se contribuiu para uma pequena parte de um software de que se gosta. Escrever um issue não dá o mesmo sentimento de pertença. Fechar os PRs externos elimina esse sentimento de pertença. Se só aceitarem issues, o vosso projeto tornar-se-á um cemitério de ideias.

Além disso, aceitar pull requests externos não significa que tenham de os integrar todos. Podem continuar a ser extremamente exigentes quanto à qualidade do código que entra no vosso projeto. Podem recusar um PR porque não faz sentido para o vosso projeto. Isso está perfeitamente bem. Manter as contribuições abertas não significa baixar os padrões.

Acho que uma forma melhor de fazer as coisas é explicar claramente à comunidade do que trata o projeto, qual é a sua filosofia, quais são as regras e o que nunca farão, para que a comunidade perceba para onde o projeto caminha. Isso ajuda a comunidade a perceber como pode contribuir.

Depois, também podem comunicar claramente o vosso roadmap e preparar antecipadamente alguns issues importantes (aqui, issues = especificações). Se o vosso projeto tiver bons skills e um design system razoável, os contribuidores podem trabalhar eles próprios nesses grandes issues.

Também acho que o papel do mantenedor de open source vai mudar bastante nos próximos anos. Até há pouco tempo, um dos maiores problemas de um projeto open source era encontrar pessoas com tempo e conhecimentos técnicos para escrever código. Amanhã, escrever código será provavelmente a parte mais fácil de manter um projeto.

Como mantenedores, teremos de gastar mais tempo a pensar no que queremos construir, porque o queremos construir, como queremos que as coisas funcionem em conjunto e o que não queremos no nosso projeto. Teremos também de gastar mais tempo a construir as ferramentas que permitirão à comunidade contribuir mantendo a qualidade do projeto.

E acho que esse é um problema muito mais interessante de resolver do que descobrir como escrever todo o código nós próprios.

No [Monica](/pt/), é isto que queremos fazer em janeiro. Vai levar algum tempo a transformar estas ideias num roadmap e em issues concretos, mas é assim que vemos o mundo de amanhã para os projetos open source.

A ideia de fundo é dar a pessoas de todo o mundo os meios para ajudar a construir software que acrescente valor ao mundo. As pessoas querem ajudar. Deixem que gastem os seus tokens, o seu tempo e a sua atenção nas vossas ideias.
