# KeiCMS

KeiCMS is a privately developed, proprietary PHP foundation for websites that
need document rendering, member authentication, API endpoints and messaging
integrations. It supplies the common runtime; each website provides its own
content, configuration, public assets and front controller.

This public repository does not include the KeiCMS runtime source, dependencies,
dependency manifests or setup files needed to install and run it. Access to
the private project must be arranged separately with the copyright holder;
see [License](#license). The setup and testing instructions below apply to an
authorized private checkout, not this public repository.

The repository ignores a sibling `keicms/` directory, dependency directories,
environment files (except `.env.example`) and logs to help prevent accidental
commits. Git ignore rules do not protect files that are already tracked or
explicitly force-added; review everything before publishing.

> **Project status:** KeiCMS is a foundation, not a complete website or a
> security certification. Auth0 is experimental and must remain disabled in
> production until independently reviewed and validated for the intended
> deployment.

<img src="assets/images/social-preview.png" alt="" />

## Contents

- [Features](#features)
- [How it fits together](#how-it-fits-together)
- [Requirements](#requirements)
- [Getting started](#getting-started)
- [Configuration](#configuration)
- [Website integration](#website-integration)
  - [Website directory setup](#website-directory-setup)
- [Authentication and integrations](#authentication-and-integrations)
- [Roadmap](#roadmap)
- [Testing](#testing)
- [Support and security](#support-and-security)
- [License](#license)

## Features

- Shared document rendering, layouts, metadata and asset discovery.
- API dispatch for core endpoints and optional legacy integration.
- Member authentication with password sign-in, MFA challenges and optional
  remembered-device restoration.
- SMTP email and SMS provider integrations.
- Staged Auth0 integration.

Applications remain responsible for their own content and deployment, as
well as workflows not supplied by KeiCMS, such as registration, account
recovery and MFA enrollment.

## How it fits together

KeiCMS runs alongside a separate website rather than acting as its public
directory. A site's front controller loads the shared runtime, which
initializes configuration and dependencies before dispatching document or
API requests. Site-specific content, assets and server routing remain the
website's responsibility.

Database schemas and migrations are maintained separately and are not
included in a standard repository checkout.

## Requirements

- PHP **8.4.1 or later** with the extensions specified in the private
  checkout's `composer.json`.
- Composer 2 and the locked PHP dependencies.
- A local MySQL-compatible database and the separately maintained schemas
  needed by the selected features.
- A separately configured website and an HTTPS-capable web server.
- Argon2id support in PHP when using password authentication.
- Git and Node.js 24 for development and repository checks; Node.js is
  not required to serve the PHP application.

Use maintained runtime versions and verify the platform requirements of the
locked dependencies before deployment.

## Getting started

Use of this project requires permission from the copyright holder; see
[License](#license).

1. Prepare a separate website directory and configure a supported PHP
   runtime and HTTPS web server.
2. From the KeiCMS directory, install the locked dependencies and check the
   production platform requirements:

   ```sh
   composer install --no-dev --no-interaction --prefer-dist
   composer check-platform-reqs --no-dev
   ```

3. Configure the environment using `.env.example` as a reference. 
   Supply real values through a protected environment or secret-management
   system; do not commit them.
4. Obtain and apply the separately maintained schemas appropriate to the
   selected features. A checkout alone cannot initialize the database.
5. Configure the site's front controller, content and web-server routing,
   then run the checks below against the intended deployment.

For existing installations, use a reviewed migration and rollback plan.
Do not apply a fresh schema over existing data.

## Configuration

Configuration depends on the website and enabled integrations. The
environment example documents the available settings. Configure only the
services your application needs, including the application domain, database,
authentication mode and any messaging provider.

Member authentication defaults to `none`, which disables sign-in and treats
visitors as anonymous. Password mode must be explicitly configured. The
experimental Auth0 mode should remain disabled in production until its
review and validation gates are complete.

Keep configuration, credentials, encryption keys, database exports, logs and
backups out of version control and outside the public document root. Protect
and back up keys separately: losing or changing them without a reviewed
migration can make existing protected data inaccessible.

## Website integration

The website supplies a front controller that defines the KeiCMS and public
directory locations and loads the shared runtime. It also supplies site
configuration, page content, assets and web-server rules for document and
API requests. KeiCMS uses the site's configuration for metadata and other
rendering options.

### Website directory setup

Copy `example.com/` and rename the copy for your site. Place it alongside
the authorized `keicms/` directory, and configure the web server to use
the site's `public/` directory as its document root.

Put public assets in `public/assets/`. For each page, put the content that
would normally go inside the `<body>` element in a page file in the relevant
site's `html/` directory, such as `public/www/html/`. These page files contain
the body content rather than a complete HTML document. The example includes
home (`index.html`) and About (`about.html`) pages.

Place stylesheets in `public/assets/css/` and JavaScript in
`public/assets/js/`, separately from the page files. KeiCMS loads these files
independently before or after displaying the page HTML. Put styles shared by
pages in `shared.css` and page-specific styles in the matching file, such as
`index.css` or `about.css`.

The site uses `public/assets/images/logo.png` as its default favicon.

```text
example.com/                    # Rename to your site's domain
|-- maintenance.html            # Standalone fallback outside the document root
`-- public/                     # Web server document root
    |-- index.php               # Front controller
    |-- assets/
    |   |-- css/
    |   |   |-- shared.css
    |   |   |-- index.css
    |   |   `-- about.css
    |   |-- images/
    |   `-- js/
    |-- www/
    |   `-- html/
    |       |-- index.html
    |       `-- about.html
    `-- subdomain/
        `-- html/               # Subdomain pages
```

Customize `maintenance.html` for the standalone maintenance page. When the
KeiCMS bootstrap is unavailable, `public/index.php` returns HTTP 503 and
includes this file. Keep it alongside `public/`, outside the document root,
and keep its styles self-contained so the fallback does not depend on KeiCMS.

The included site files contain site-specific branding, links and web-server
rules. Review and adapt the page content, assets, maintenance page, `.htaccess`,
`robots.txt` and `sitemap.xml` for your site before deployment. In particular,
the example `.htaccess` uses a placeholder host and references additional
files that are not included in this checkout.

Treat included page content as trusted application code. Expose only
intended public entry points and assets; deny direct web access to source,
configuration, content templates and other non-public files. Verify routing
and access restrictions on the actual web server.

## Authentication and integrations

Password authentication provides session-based member sign-in and MFA
challenges. Applications must provide and validate the surrounding
provisioning, enrollment, recovery and administrative workflows.

Auth0 is a staged integration, not a production-approved feature. It requires
additional configuration and separately maintained schemas. Local tests do
not establish that provider configuration or a deployed authentication
flow is secure.

Email and SMS integrations depend on separately configured providers.
Validate delivery and failure handling with the intended provider before
relying on them.

## Roadmap

- [ ] Add more detailed release notes to [CHANGELOG.md](CHANGELOG.md).

## Testing

Run the following from the KeiCMS directory after installing dependencies:

```sh
composer validate --strict
composer check-platform-reqs --no-dev
composer run-script check:repo
composer run-script test:tooling
composer run-script test
composer audit --locked --no-dev
```

The automated checks use local fixtures and do not replace validation of a
live server or external provider. Use only a separately provisioned,
disposable database for integration testing; never use production data.

## Support and security

For suspected vulnerabilities, follow the private reporting instructions in
[SECURITY.md](SECURITY.md). Do not publish sensitive details, credentials,
personal data or vault contents in an issue report.

See [CONTRIBUTING.md](CONTRIBUTING.md) for development and contribution
guidance. Contributions do not grant rights to redistribute the project.

## License

KeiCMS is proprietary and is not open source. Use, copying, modification
and redistribution require prior written permission, except as required by
applicable law. See [LICENSE](LICENSE) for the full terms and contact
information. Third-party components remain subject to their own licenses.

---

| Developed by | Keirran Blackley |
|---|---|
| <img src="https://keirranblackley.com/assets/images/logo.png" width="50%" alt="" /> | <a href="https://github.com/KeiBlackley" target="_blank">KeiBlackley</a><br/><br/>contact@keirranblackley.com<br/><br/><a href="https://keirranblackley.com" target="_blank">keirranblackley.com</a> |