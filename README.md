<div align="center">

<img src="public/images/logo.svg" alt="" width="88" height="88">

# Laravel + Vue CRUD Starter

**A complete admin application to build on, not an empty skeleton.**<br>
Sign-in, roles, a product catalogue, an OAuth2 API and the tests that keep them working.<br>
Written so that people and AI coding agents can both change it safely.

[![CI](https://github.com/AnowarCST/laravel-vue-crud-starter/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/AnowarCST/laravel-vue-crud-starter/actions/workflows/ci.yml)
[![CodeQL](https://github.com/AnowarCST/laravel-vue-crud-starter/actions/workflows/codeql.yml/badge.svg?branch=main)](https://github.com/AnowarCST/laravel-vue-crud-starter/actions/workflows/codeql.yml)
[![License: MIT](https://img.shields.io/badge/license-MIT-2563eb)](LICENSE)
[![AGENTS.md](https://img.shields.io/badge/AI%20agents-AGENTS.md-7c3aed)](AGENTS.md)

![PHP 8.5](https://img.shields.io/badge/PHP-8.5-777bb4?logo=php&logoColor=white)
![Laravel 13](https://img.shields.io/badge/Laravel-13-ff2d20?logo=laravel&logoColor=white)
![Vue 3](https://img.shields.io/badge/Vue-3-42b883?logo=vuedotjs&logoColor=white)
![AdminLTE 4](https://img.shields.io/badge/AdminLTE-4-343a40)
![MySQL 9.7 LTS](https://img.shields.io/badge/MySQL-9.7%20LTS-4479a1?logo=mysql&logoColor=white)
![Larastan level 10](https://img.shields.io/badge/Larastan-level%2010-16a34a)

[**Quick start**](#quick-start-with-docker) ·
[**For AI agents**](#for-ai-agents) ·
[**Architecture**](ARCHITECTURE.md) ·
[**API**](docs/api/openapi.yaml) ·
[**Use this template**](https://github.com/AnowarCST/laravel-vue-crud-starter/generate)

</div>

![The dashboard: product, category, tag and user counts, the latest products and a low-stock list](docs/screenshots/dashboard.png)

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/products.png" alt="The products page: search, filters and sorting above a list of products with photo, SKU, category, tags, stock, status and price"></td>
    <td width="50%"><img src="docs/screenshots/product-form.png" alt="The form for updating a product, open in a dialog over the product list"></td>
  </tr>
  <tr>
    <td align="center"><b>Search, filter and sort</b>, kept in the URL</td>
    <td align="center"><b>Create and edit</b> in a dialog, with image upload</td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/api-docs.png" alt="The API documentation at /docs in Swagger UI"></td>
    <td width="50%"><img src="docs/screenshots/login.png" alt="The sign-in page"></td>
  </tr>
  <tr>
    <td align="center"><b>OpenAPI 3.1</b> in a self-hosted Swagger UI</td>
    <td align="center"><b>Sign-in</b> with required email verification</td>
  </tr>
</table>

## Why use it

Most admin projects start with the same weeks of work: sign-in, roles,
tables, forms, uploads, an API, Docker, CI. Here that work is done, and
automated checks guard it.

| You want | What is already here | What keeps it true |
| --- | --- | --- |
| **A pattern to copy** | Products, categories, tags and users all follow one structure: Form Request, policy, resource, controller, Vue page | A [nine-step guide](CONTRIBUTING.md#adding-a-crud-module) for adding your own module |
| **Safe defaults** | No default accounts, a nonce-based Content-Security-Policy, rate limits, re-encoded uploads, and passwords of 12 characters or more | Security tests, CodeQL and dependency audits in CI |
| **An API you can trust** | One response envelope and an OpenAPI 3.1 document | Tests fail if a route is undocumented or a response field changes |
| **Confidence to refactor** | PHPUnit feature tests and Playwright tests of the main user flows | Larastan at level 10, the maximum, with Pint, ESLint and Prettier |
| **A path to production** | A production image that runs as `www-data`, with read-only code | An opt-in CI job that builds and starts the image |

**A good fit for** internal tools, back offices, catalogue and inventory
admin panels, client projects, and learning how a tested Laravel and Vue
application fits together.

**Look elsewhere if** you need server-side rendering, multi-tenancy,
billing or a public storefront. None of these are included.

## For AI agents

If you are a coding agent, start here. This repository is set up so that you
can find the rules, copy a working example and prove that your change works.

**Read in this order**

1. [AGENTS.md](AGENTS.md): commands, conventions, security rules and the
   definition of done. It is the single source of truth; if this README
   disagrees with it, follow `AGENTS.md`.
2. The scoped file for the folder you will change:
   [resources/js/](resources/js/AGENTS.md),
   [tests/e2e/](tests/e2e/AGENTS.md) or [database/](database/AGENTS.md).
3. [ARCHITECTURE.md](ARCHITECTURE.md), when you need to know how the parts
   connect.

**Find the right file**

| Task | Copy this | Proof that it works |
| --- | --- | --- |
| Add a CRUD module | [Adding a CRUD module](CONTRIBUTING.md#adding-a-crud-module) | Feature tests for 200, 401, 403, 404 and 422 |
| Add or change an endpoint | [`ProductController`](app/Http/Controllers/Api/V1/ProductController.php), [`ProductRequest`](app/Http/Requests/Products/ProductRequest.php) | `OpenApiDocumentTest`, `ResponseFieldsTest` |
| Change who may do what | [`app/Policies/`](app/Policies) | A 403 test for a regular user |
| Add a page | [`CategoriesPage.vue`](resources/js/components/product/CategoriesPage.vue) | A Playwright test |
| Call the API from outside | [openapi.yaml](docs/api/openapi.yaml) | A personal access token from the Developer page, sent as `Authorization: Bearer <token>` |

**Know the limits**

- Run PHP in Docker (`docker compose exec -T app ...`), not on the host.
- Never seed accounts or passwords, weaken the Content-Security-Policy, or
  skip a test to get a green result.
- Do not run `migrate:fresh`, `db:wipe` or `docker compose down -v` on the
  development database.
- Report a check as passed only after you have run it.

**Why agents do well here:** mistakes show up as failing checks. A missing
API document entry, a renamed response field, an unprotected route, a type
error or a blocked inline script each fails an automated check, so an agent
can find and fix the problem before a person reviews the change.

Codex, Claude Code and Cursor each find their instructions automatically;
[docs/ai-assistants.md](docs/ai-assistants.md) shows which file each one
reads.

> [!TIP]
> **A first prompt to try:** "Read AGENTS.md and the 'Adding a CRUD module'
> section of CONTRIBUTING.md. Add a Suppliers module with a name, email and
> phone number, following the Categories module. Include the policy, OpenAPI
> entry, Vue page and tests, then run the definition of done and show me the
> results."

## What you can do with it

| Area | Included |
| --- | --- |
| **Accounts** | Sign in, register, verify email, reset and change password, edit profile |
| **Catalogue** | Products with SKU, price, stock level, status (active, draft, archived), tags and photo; categories and tags |
| **Dashboard** | Product, category, tag and user counts, latest products and a low-stock list |
| **Administration** | User management and two roles (admin and user), enforced by the API and reflected in the menu |
| **Developers** | OAuth2 clients and personal access tokens, with API documentation at `/docs` |

## How it fits together

```mermaid
flowchart LR
    B["Browser<br/>Vue 3 SPA"] -->|"session cookie + CSRF"| A
    C["API client<br/>or AI agent"] -->|"Bearer token"| A
    A["/api routes<br/>auth, verified, rate limit"] --> R["Form Request<br/>validation + policy"]
    R --> K["Controller<br/>+ Action"]
    K --> D[(MySQL)]
    K --> J["Resource<br/>success, data, message"]
```

| Folder | What you will find |
| --- | --- |
| [`app/`](app) | Controllers, Form Requests, policies, actions, resources and models |
| [`resources/js/`](resources/js) | The Vue application |
| [`database/`](database) | Migrations, factories and demo data |
| [`tests/`](tests) | PHPUnit tests, and Playwright tests in `tests/e2e/` |
| [`docs/`](docs) | API document, installation, testing, CI/CD and upgrading |
| [`docker/`](docker), [`deploy/`](deploy) | Development and production images, deployment templates |

[ARCHITECTURE.md](ARCHITECTURE.md) covers the request flow, authorization,
security layers and data model in detail.

## Quick start with Docker

Requirements: Docker Engine 24+ with Docker Compose v2.

```bash
git clone https://github.com/AnowarCST/laravel-vue-crud-starter.git
cd laravel-vue-crud-starter
cp .env.example .env
```

Edit `.env` and set **strong, different** values for `DB_PASSWORD` and
`DB_ROOT_PASSWORD` (for example with `openssl rand -base64 32`). On Linux,
also set `HOST_UID`/`HOST_GID` to the output of `id -u`/`id -g`.

```bash
docker compose up -d --build            # app, MySQL and Mailpit
# The first start installs the PHP dependencies. Wait until the app answers:
docker compose exec app sh -c 'until curl -so /dev/null http://127.0.0.1:8080/up; do sleep 3; done'
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose exec app php artisan passport:keys
docker compose exec app php artisan passport:client --personal --no-interaction
docker compose exec app php artisan storage:link
docker compose --profile dev run --rm node sh -c "npm ci && npm run build"
```

Open <http://localhost:8000>. Emails (verification, password reset) are
caught by Mailpit at <http://localhost:8025>. For hot reload, run the Vite
dev server instead of the build: `docker compose --profile dev up -d node`.

Optional demo data (6 categories, 8 tags and 14 products, no user
accounts): `docker compose exec app php artisan db:seed`.

Ports, the database client port, the Vite dev server, installing without
Docker and the production image are described in
[docs/installation.md](docs/installation.md).

## First admin account

There is no default account and no seeded password. Create the first
administrator interactively; the command asks for the email address, name
and password:

```bash
docker compose exec app php artisan app:create-admin
```

Accounts created this way are verified. Accounts that sign up through the
registration form are regular users and must verify their email address.

## Everyday commands

| Task | Command |
| --- | --- |
| Run the PHP tests | `docker compose exec app php artisan test` |
| PHP code style (Pint) | `docker compose exec app composer lint` (fix: `composer format`) |
| PHP static analysis (Larastan, level 10) | `docker compose exec app composer analyse` |
| JavaScript and Vue lint (ESLint) | `docker compose --profile dev run --rm node npm run lint` (fix: `npm run lint:fix`) |
| JavaScript and Vue formatting (Prettier) | `docker compose --profile dev run --rm node npm run format:check` (fix: `npm run format`) |
| Production build (Vite) | `docker compose --profile dev run --rm node npm run build` |
| Dependency audits | `docker compose exec app composer audit` and `docker compose --profile dev run --rm node npm audit` |

Tests use an in-memory SQLite database and never touch your MySQL data. With
Node 26 on your machine, you can run the `npm` commands directly. More
options, the OpenAPI lint and the ZAP scan are in
[docs/testing.md](docs/testing.md).

### End-to-end tests

The Playwright tests in `tests/e2e/` run in Chromium against a throwaway
stack (the production image, MySQL and Mailpit on ports 8080 and 8125),
never against your development database:

```bash
npm ci
tests/e2e/setup/start-stack.sh    # build the prod image, start the stack, create test accounts
tests/e2e/setup/run-tests.sh      # run the tests in the Playwright Docker image
tests/e2e/setup/stop-stack.sh     # remove the stack and its generated secrets
```

Requirements, options, rate limits and reports are described in
[docs/testing.md](docs/testing.md#end-to-end-tests).

## API documentation

[docs/api/openapi.yaml](docs/api/openapi.yaml) describes every `/api`
endpoint in OpenAPI 3.1. The app shows it in Swagger UI at `/docs` (for
example <http://localhost:8000/docs>) and serves the file at
`/docs/openapi.yaml`. The viewer is bundled by Vite and loads nothing from a
CDN.

- With `APP_ENV=local`, both pages are on and anyone who can reach the app
  can open them.
- In any other environment they are off and return 404. Set
  `API_DOCS_ENABLED=true` to turn them on; then only signed-in
  administrators with a verified email address can open them.
- `API_DOCS_ENABLED=false` turns them off everywhere, including local.

"Try it out" uses your signed-in session. To use a personal access token
instead, create one on the Developer page and enter it under **Authorize**.
`php artisan test` fails if an `/api` route is missing from the document.

## CI/CD

GitHub Actions runs the PHP and frontend checks
(`.github/workflows/ci.yml`) and CodeQL on every pull request and every push
to `main`. The slower workflows are opt-in: the production Docker build, the
end-to-end tests and the OWASP ZAP scan run when a maintainer adds the
`run-docker-build`, `run-e2e` or `run-zap` label to a pull request, when
started by hand from the **Actions** tab, or on every pull request when the
repository variable `RUN_DOCKER_BUILD`, `RUN_E2E` or `RUN_ZAP` is `true`.

`deploy/` has disabled, fully commented deployment templates: GitHub Actions
(GitHub Container Registry, optional SSH deploy), then AWS (CodeBuild, ECR,
ECS), then Azure (Azure Pipelines, Azure Container Registry). Nothing in
them runs until you enable it.

[docs/ci-cd.md](docs/ci-cd.md) explains when each workflow runs, how to turn
the opt-in ones on, which checks to require, and how to enable a template.

## Deployment

Build the production image:

```bash
docker build -f docker/Dockerfile --target prod -t laravel-vue-crud-starter:prod .
```

It contains the production Composer dependencies and the built assets, but no
Composer, Node or git. Apache runs as `www-data` on port 8080. Provide
configuration as environment variables, mount `storage/` on a persistent
volume, and run migrations yourself after a backup. Details are in
[docs/installation.md](docs/installation.md#production-image); go through the
[production checklist](SECURITY.md#production-checklist) before you go live.

## Upgrading

Upgrading an installation of the Laravel 8 / Vue 2 version involves breaking
changes. Follow the steps, including backup and rollback, in
[docs/upgrading.md](docs/upgrading.md).

## Security

Please report vulnerabilities privately, not in a public issue. See
[SECURITY.md](SECURITY.md) for how to report one and for the security
measures and production checklist.

## Contributing

Contributions are welcome. Please read:

- [CONTRIBUTING.md](CONTRIBUTING.md): development setup, commit conventions,
  the checks a pull request must pass, and how to add a CRUD module;
- [ARCHITECTURE.md](ARCHITECTURE.md): how the application is put together;
- [CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md): the Contributor Covenant 2.1,
  which everyone taking part agrees to follow;
- [docs/ai-assistants.md](docs/ai-assistants.md): instructions for AI coding
  assistants ([AGENTS.md](AGENTS.md), `CLAUDE.md`, `.cursor/rules/`).

## Images

The screenshots in `docs/screenshots` show the app with its demo data. The
logo (`public/images/logo.svg` and the favicons) and the product
illustrations (`public/images/products`) were made for this project and are
released under the MIT license with the rest of the code. Their sources are in
`resources/images`; see [resources/images/README.md](resources/images/README.md).

## License

The code is released under the [MIT license](LICENSE). The built assets and
the production image also contain third-party software under its own
licences (for example MIT, Apache-2.0 and SIL OFL 1.1); see
[THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md). `npm run build` writes
their licence texts to `public/build/licenses.txt`.
