---
title: 'Open source should be more open in the age of AI'
slug: open-source-should-be-more-open
date: 2027-01-01
author: 'Regis Freyd'
description: 'Some projects now close or restrict external pull requests because of AI-generated code. We think that goes against the philosophy of open source, and here is what we will do at Monica instead.'
card:
  description: 'Closing external pull requests goes against the philosophy of open source. Here is what we will do instead.'
---
At a time when contributing to open source has never been easier, some projects are making it harder than ever to contribute.

There is currently a trend in the open source world: closing external pull requests or heavily restricting who can submit them. We've seen quite a few examples of this in 2026:

- [tldraw](https://github.com/tldraw/tldraw/issues/7695) started automatically closing external pull requests in January 2026 to deal with the influx of AI-generated code, while keeping issues and discussions open.
- [Ladybird](https://github.com/LadybirdBrowser/ladybird/blob/master/CONTRIBUTING.md) completely stopped accepting external pull requests, restricting all code changes to project maintainers.
- [Ghostty](https://github.com/ghostty-org/ghostty/blob/main/CONTRIBUTING.md) introduced a vouch system where new contributors need to be approved by a maintainer before they can submit pull requests.
- [OpenAI's Codex](https://github.com/openai/codex/blob/main/docs/contributing.md), somewhat ironically, also stopped accepting external code contributions, encouraging the community to contribute through issues instead.
- [Godot](https://godotengine.org/article/contribution-policy-2026/) announced in June 2026 that it would prohibit substantial AI-generated code and restrict new contributors with three or fewer merged PRs from submitting new features or large refactorings without prior approval from a maintainer.
- [curl](https://daniel.haxx.se/blog/2026/01/26/the-end-of-the-curl-bug-bounty/), while not closing external PRs, ended its paid bug bounty program in January 2026 and bans people who submit low-quality AI-generated content.

I understand why project maintainers do this. In this new world of agents, it's easier than ever to submit code to a project you love. We've seen it in [our own repository](https://github.com/monicahq/monica/pulls): we've gone from a few PRs per week to dozens a day over the last few weeks.

Personally, I think it's amazing. It shows how passionate the community is about the project. It's a project for them anyway.

Of course, not all contributions are good. Some people submit code they don't even understand themselves. It takes a few minutes for someone to generate a PR with an agent, but it can take a maintainer hours to review it. And once the code is merged, it's the maintainer who will have to maintain it for years to come. For people who maintain open source projects in their spare time, this is a very real problem.

I know it puts a lot of burden on project maintainers. For each PR, we need to make sure it doesn't introduce unnecessary complexity, security issues, bugs, etc. But there's good news: you can point your agents at this problem too.

We are in a situation where we need to implement some sort of software factory to automate this process. Currently, it takes a lot of time for Alexis and me to review everything. But it's such a great problem to have. Most open source projects would kill to have such a passionate audience.

I believe that closing external pull requests goes against the entire philosophy of open source. Some purists would say that open source is about the ability to read the source code. Of course it is. But it's not just that. The entire OSS world has been built around people contributing. That's the beauty of publishing your code for the world to see.

There is such a sense of pride in knowing that you've contributed to a small part of a piece of software that you like. Writing an issue doesn't provide the same sense of ownership. Closing external PRs removes this feeling of ownership. If you only accept issues, your project will become a cemetery of ideas.

Also, just because you accept external pull requests doesn't mean you have to merge them. You can still be extremely demanding about the quality of the code that goes into your project. You can refuse a PR because it doesn't make sense for your project. That's perfectly fine. Keeping contributions open doesn't mean lowering your standards.

I think a better way of doing things is to clearly explain to the community what the project is all about, what its philosophy is, what the rules are, and what you will never do, so the community understands where the project is going. That helps the community understand how it can contribute.

Then you can also clearly communicate your roadmap and prepare some important issues in advance (issues = specs here). If your project has good enough skills and a decent enough design system, contributors can work on those big issues themselves.

I also think that the role of an open source maintainer is going to change quite a bit in the coming years. Until recently, one of the biggest problems for an open source project was finding people who had the time and the technical knowledge to write code. Tomorrow, writing code will probably be the easiest part of maintaining a project.

As maintainers, we will have to spend more time thinking about what we want to build, why we want to build it, how we want things to work together, and what we don't want in our project. We will also have to spend more time building the tools that will allow the community to contribute while maintaining the quality of the project.

And I think that's a much more interesting problem to solve than figuring out how to write all the code ourselves.

At [Monica](/en/), this is what we want to do in January. It will take a bit of time to turn those ideas into a concrete roadmap and issues, but this is how we see the world of tomorrow for open source projects.

The entire idea is to empower people around the world to help build software that will add value to the world. People want to help. Let them spend their tokens, time, and attention on your ideas.
