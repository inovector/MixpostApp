<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="./art/logo-dark.svg" />
  <img src="./art/logo.svg" alt="Mixpost" width="220" />
</picture>

<h1>The app that installs Mixpost Lite</h1>

<p>A Laravel application with <strong>Mixpost Lite</strong> already required and configured,<br />so you can install it on your own server with one Composer command.</p>

**[Mixpost Lite source code](https://github.com/inovector/mixpost)** · [Documentation](https://docs.mixpost.app/lite/)

</div>

<br />

> [!IMPORTANT]
> **This repository is not the Mixpost source code.** It holds only the empty application around it: the Laravel files, the configuration and the dependencies. Mixpost Lite itself is the [`inovector/mixpost`](https://github.com/inovector/mixpost) package, which Composer installs into `vendor/`.
>
> To report a bug, ask a question or suggest a feature, open an issue in [inovector/mixpost](https://github.com/inovector/mixpost/issues), not here.

## What Mixpost Lite is

Mixpost Lite is the free, open source edition of Mixpost, a self-hosted tool to schedule and publish social media posts. It publishes to Facebook, X, Mastodon, Bluesky and Pixelfed, and your accounts, posts and media stay on your server.

See what it does in the [inovector/mixpost](https://github.com/inovector/mixpost) repository.

## Which way to install

| You want to | Use |
|---|---|
| Run Mixpost on a server, the quickest way | [Docker](https://docs.mixpost.app/lite/installation/docker/). You don't need this repository |
| Run Mixpost as its own PHP application | **This repository**, with the [manual install guide](https://docs.mixpost.app/lite/installation/manual/) |
| Add Mixpost to a Laravel app you already have | The [`inovector/mixpost`](https://docs.mixpost.app/lite/installation/laravel-package/) package |

## Update

Mixpost Lite updates through Composer, like any other package of this application:

```shell
composer update inovector/mixpost
```

The [update guide](https://docs.mixpost.app/lite/updating/) lists the commands to run after it.

## Community

Ask questions and talk with other Mixpost users on [Discord](https://mixpost.app/discord) or in the [Facebook group](https://www.facebook.com/groups/getmixpost).

## Need more?

[Mixpost Pro](https://mixpost.app/self-hosted?utm_source=github&utm_medium=readme&utm_campaign=upgrade_pro&utm_content=mixpostapp) is the full-featured edition you host yourself, with 12 networks, team workspaces, approvals, the AI Assistant and advanced analytics. If you would rather not run a server, [Mixpost Cloud](https://mixpost.app/pricing?utm_source=github&utm_medium=readme&utm_campaign=try_cloud&utm_content=mixpostapp) is hosted by us.

## License

Mixpost Lite is open source software licensed under the [GNU Affero General Public License v3.0](https://github.com/inovector/mixpost/blob/main/LICENSE.md). Mixpost is built and maintained by [Inovector](https://inovector.com).
