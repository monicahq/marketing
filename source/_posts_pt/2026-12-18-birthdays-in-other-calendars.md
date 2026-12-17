---
title: 'Agora você pode escrever aniversários no calendário chinês, coreano, hebraico, islâmico ou persa'
slug: birthdays-in-other-calendars
date: 2026-12-18
author: 'Regis Freyd'
description: 'Guarde um aniversário ou uma data de lembrança no calendário em que ela é celebrada. A Monica calcula todo ano o dia gregoriano em que ela cai e lembra você nesse dia.'
category: feature
icon: calendar
screenshot:
  src: /assets/images/blog/2026-12-18-birthdays-in-other-calendars-preview.webp
  alt: 'A seção Dados pessoais em modo de edição, com o aniversário no ano 1969, terceiro mês, dia 6, a lista Calendário em Calendário chinês, e a linha Next on 12/04/2027 abaixo da data'
  caption: 'Escolha o calendário, escreva a data como a sua família faz, e a Monica diz o próximo dia em que ela cai.'
pullRequest: 8321
docs: https://my.monicahq.com/docs/en/people/keep-a-date-in-another-calendar
related: [smart-lists]
---
Muita gente comemora o aniversário em um dia de outro calendário. Digamos que a família de Monica Geller comemore o dela à maneira chinesa: o sexto dia do terceiro mês. No calendário gregoriano, esse dia muda todo ano. Neste ano foi em abril, no ano que vem será em 12 de abril, e no seguinte em outro dia.

Até agora, a Monica só podia guardar uma data gregoriana. Então você tinha duas opções ruins. Escrever o dia gregoriano em que ela nasceu, e a Monica lembrava você no dia errado todo ano. Ou procurar o dia certo a cada ano em uma tabela de conversão, mudar o aniversário à mão e torcer para não esquecer. O mesmo valia para um aniversário hebraico, a data de falecimento no calendário hebraico, um aniversário hijri ou um persa.

## Por que criamos isso

Esta é uma das funções que as pessoas pedem há mais tempo. Os pedidos chegavam sem parar, de famílias que comemoram o aniversário lunar de uma avó, de pessoas que vivem com o calendário gregoriano no trabalho e com o hijri ou o hebraico em casa, e de pessoas no Irã e no Afeganistão, onde o calendário persa é o do dia a dia.

A Monica existe para ajudar você a lembrar o que importa sobre as pessoas que você ama. Um aniversário lembrado no dia errado não foi lembrado. Se a sua família guarda uma data no próprio calendário, a Monica deve guardá-la assim também.

## Como escrever uma data em outro calendário

1. Abra o seu cofre. No painel dele, escolha **Pessoas** na barra lateral.

2. Abra a pessoa cujo aniversário você quer mudar, por exemplo Monica Geller.

3. Em **Dados pessoais**, escolha **Editar**.

4. Em **Aniversário**, escolha **Usar outro calendário** e depois selecione o calendário na lista **Calendário**, por exemplo **Calendário chinês**.

5. Digite o ano como esse calendário o numera e depois escolha o mês e o dia. Se você não sabe o ano, marque **Não sei o ano**: o mês e o dia bastam. A linha abaixo da data diz quando ela cai da próxima vez.

6. Escolha **Salvar esta seção**.

   ![O cabeçalho da página de Monica Geller, com Birthday, Day 6 of the third month, 1969 (Chinese calendar), next on 12/04/2027 e 57 years old abaixo do nome dela](/assets/images/blog/2026-12-18-birthdays-in-other-calendars-header.webp "A página mostra a data como você a escreveu, o calendário dela e o próximo dia em que ela cai.")

O mesmo vale para qualquer data que volta todo ano: um aniversário de casamento, ou qualquer campo de data recorrente dos seus modelos. Para voltar atrás, escolha **Calendário gregoriano** na mesma lista. Uma data que você já digitou mantém o dia quando você muda o calendário dela.

## Por que funciona bem na Monica

**Seis calendários, calculados pela própria Monica.**

| Calendário | Usado para | Anos que a Monica cobre |
| --- | --- | --- |
| Calendário chinês | Ano Novo lunar, aniversários e festas chinesas | 1901 a 2099 |
| Calendário coreano | Seollal, Chuseok, aniversários coreanos | 1900 a 2049 |
| Calendário hebraico | Aniversários judaicos, aniversários de bar e bat mitzvá, yahrzeits | 5660 a 5861 |
| Calendário islâmico (civil) | Datas islâmicas calculadas por uma regra fixa | 1317 a 1524 |
| Calendário islâmico (Umm al-Qura) | O calendário que a Arábia Saudita publica | 1365 a 1500 |
| Calendário persa | Aniversários iranianos e afegãos, Nowruz | 1278 a 1479 |

A Monica calcula os dias a partir das tabelas que as autoridades de cada calendário publicam, como o Hong Kong Observatory para o calendário chinês. Ela nunca consulta um serviço externo, então ninguém mais fica sabendo de quem você guarda o aniversário.

**Os lembretes chegam no dia certo, todo ano.** Um lembrete sobre uma data em outro calendário chega no dia gregoriano em que a data cai naquele ano, e o e-mail dele traz a data nos dois calendários. Ele pode chegar uma vez ou todo ano.

**Os dias que não existem todo ano são tratados como cada calendário faz.** Um aniversário chinês ou coreano em um mês intercalar volta, nos anos sem um, no mês comum de mesmo nome. Uma data hebraica em Adar segue o Adar I ou o Adar II em um ano bissexto. Um dia 30 cai no dia 29 em um mês que só tem 29 dias.

**A idade continua honesta.** A idade abaixo de um nome conta sempre anos gregorianos, para bater com os documentos de identidade. A linha que anuncia um aniversário conta os anos no calendário da própria data, e diz isso, porque um ano lunar é mais curto: quem nasceu em 1 de Ramadã de 1414 tem 32 anos, e faz 34 anos hijri no próximo aniversário.

**As listas inteligentes também encontram essas datas.** Uma lista inteligente das pessoas que fazem aniversário hoje, neste mês ou nos próximos dias inclui as que foram escritas em outro calendário.

**O calendário vai a todo lugar aonde vão os seus dados.** A agenda do seu celular mostra o aniversário no dia certo todo ano. A lista de contatos do seu celular recebe a data gregoriana que ele entende, enquanto a Monica guarda a original, então um celular não consegue transformar um aniversário lunar em gregoriano ao enviá-lo de volta. As exportações e importações da conta, a API e os assistentes conectados por MCP também mantêm o calendário, e três novos endpoints permitem que aplicativos listem os calendários, os meses de um ano e os dias em que uma data volta.

**Fica natural no seu idioma.** Os nomes dos calendários e dos meses estão traduzidos, e o controle é disposto da direita para a esquerda em árabe e em outros idiomas escritos da direita para a esquerda.

![A mesma seção Dados pessoais em árabe, disposta da direita para a esquerda, com o calendário chinês escolhido](/assets/images/blog/2026-12-18-birthdays-in-other-calendars-rtl.webp "O mesmo controle em árabe, disposto da direita para a esquerda.")

## O que ter em mente

- **Um dia hebraico ou islâmico começa ao pôr do sol.** A Monica dá o dia gregoriano que a data cobre à luz do dia, então uma celebração que começa na noite anterior começa na noite anterior.
- **Os meses islâmicos costumam começar quando a lua nova é vista**, o que depende de onde você está. Os dois calendários islâmicos da Monica são calculados com antecedência, então uma comunidade que espera pela lua pode ficar um ou dois dias de diferença. Escolha o que a sua família segue. Na dúvida, o Umm al-Qura é o mais amplamente publicado.
- **Datas que acontecem uma só vez continuam gregorianas**, como a data de um evento de vida.
- **Os lembretes sobre essas datas chegam uma vez ou todo ano.** Lembretes semanais e mensais não são oferecidos para elas.
- **Quem comemora em dois calendários** pode ter a segunda data em outro campo de data, cada um com o seu próprio lembrete.
