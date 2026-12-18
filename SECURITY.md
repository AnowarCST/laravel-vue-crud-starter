# Security policy

## Supported versions

| Version | Supported |
| --- | --- |
| `main` (PHP 8.5, Laravel 13, Passport 13, Vue 3, Vite) | Yes |
| Releases built on Laravel 8, Vue 2 or Laravel Mix | No. See [Upgrading from the Laravel 8 version](docs/upgrading.md#upgrading-from-the-laravel-8-version) |

Only the latest commit on `main` receives security fixes. This is a starter
template: once you fork it, keeping your copy patched is your responsibility.

### Minimum safe dependency versions

These are the lowest versions that contain fixes for recent critical or
high-severity advisories that affect this stack. `main` is above all of them.
If you maintain a fork, do not go below these versions.

| Component | Minimum version | Advisories fixed |
| --- | --- | --- |
| PHP | 8.5.12 (or 8.4.27, 8.3.36, 8.2.35) | CVE-2026-109618, CVE-2026-109619 ("PHP2Shell", unauthenticated remote code execution) |
| `laravel/framework` | 13.29.0 | CVE-2026-114509 (authentication bypass), CVE-2026-114508, CVE-2026-48019 |
| `laravel/passport` | 13.7.2 | CVE-2026-39976 (client credentials token treated as a user) |

PHP 8.1 and older are end of life and have no official fix for PHP2Shell.

## Reporting a vulnerability

Please **do not open a public issue, discussion or pull request** for a
security problem.

Report it privately through GitHub instead:
[**Report a vulnerability**](https://github.com/AnowarCST/laravel-vue-crud-starter/security/advisories/new)
(the **Security** tab, then **Report a vulnerability**).

Please include:

- the commit or version you tested,
- the steps to reproduce the problem, or a proof of concept,
- what an attacker could do with it.

What happens next:

1. We acknowledge your report within 7 days.
2. We confirm the problem and agree on its severity with you.
3. We prepare a fix in a private security advisory. You are welcome to review
   it.
4. We publish the fix and the advisory at the same time and credit you, unless
   you prefer to stay anonymous.

### Scope

In scope: the code in this repository, its default configuration, the Docker
images built from `docker/Dockerfile`, and the GitHub Actions workflows.

Out of scope: vulnerabilities in Laravel, Passport, Vue, PHP or other
dependencies (report those to the project concerned), problems that need an
already compromised server or administrator account, and findings from
automated scanners without a demonstrated impact.

## How the application protects itself

### Accounts

- There is no default administrator. Create one interactively:

  ```bash
  docker compose exec app php artisan app:create-admin
  ```

  The password is typed at a prompt and is never accepted as a command-line
  argument, so it does not end up in shell history or process lists.
- Self-registration always creates a regular user. A role sent in the request
  is ignored.
- Self-registered users must verify their email address before they can use
  the dashboard or the API. Changing the email address on the profile page
  requires verifying the new one. Accounts created by an administrator or
  with `app:create-admin` are verified automatically. If a user mistypes a new
  address, an administrator can correct it on the Users page, and the user can
  then request a new verification link.
- Passwords must be at least 12 characters (and at most 72 bytes, the bcrypt
  limit).
- Changing a password revokes the user's OAuth access and refresh tokens,
  makes the `laravel_token` API cookies issued before the change invalid,
  and signs out their other browser sessions. The browser that changed its
  own password on the Profile page stays signed in, under a new session id
  and with a new API cookie, until that session expires. Its "Remember me"
  cookie stops working, because the change rotates the remember token, so
  after the session expires it has to sign in again.

### Authorization

- Only administrators can list, create, update or delete accounts.
  Administrators cannot change their own role or delete their own account.
- Only administrators can delete products, categories and tags.

### Uploads

- Only JPEG, PNG and WebP images are accepted (5 MB and 4096 x 4096 pixels at
  most). Type, extension and content are checked on the server.
- Every image is decoded and re-encoded on the server, in the same format.
  This removes metadata such as EXIF and GPS data, and anything hidden inside
  or appended to the file. Files that cannot be decoded as images are
  rejected.
- Files get random, server-generated names and are stored on the `public`
  disk (`storage/app/public/uploads`). They are served through the
  `public/storage` symlink created by `php artisan storage:link`.
- Apache never executes anything from the upload directories (PHP engine
  off). Script, HTML, SVG and JavaScript files there are denied, and every
  response carries `X-Content-Type-Options: nosniff`, so an uploaded file
  cannot be sniffed as HTML.

### HTTP

- Every response carries a Content-Security-Policy with a per-request nonce,
  plus `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`,
  `Permissions-Policy` and `Cross-Origin-Opener-Policy`. HSTS is added on
  HTTPS requests. Apache also hides its version (`ServerTokens Prod`,
  `ServerSignature Off`) and disables `TRACE`.
- CORS allows only `APP_URL` and the origins listed in `CORS_ALLOWED_ORIGINS`.
- Behind a load balancer or reverse proxy, set `TRUSTED_PROXIES` to its
  address or CIDR only.
- Rate limits apply to login (10 per minute per IP, and a lockout after 5
  failures per email and IP), registration (5 per minute per IP), password
  reset (5 per minute per IP and 10 per hour per email) and the API (60 per
  minute per user or IP).

### Secrets

- `.env` is never committed or copied into Docker images (the build context
  excludes `.env*`). `.env.example` contains empty placeholders only.
- Generate long random values for `DB_PASSWORD` and `DB_ROOT_PASSWORD`, for
  example with `openssl rand -base64 32`. `docker compose` refuses to start
  while they are empty. The application connects as `DB_USERNAME`, never as
  `root`.
- `APP_KEY` encrypts sessions and cookies. Generate it once with
  `php artisan key:generate`. To rotate it, move the old key to
  `APP_PREVIOUS_KEYS`, set a new `APP_KEY` and deploy. Remove the old key once
  every user has signed in again.
- Passport keys (`storage/oauth-*.key`, ignored by git) sign access tokens.
  In production, provide them through `PASSPORT_PRIVATE_KEY` and
  `PASSPORT_PUBLIC_KEY` or a mounted secret. Rotating them
  (`php artisan passport:keys --force`) signs everyone out of the API, so
  plan it as a forced logout. Rotate them immediately if a key may have
  leaked.

### Containers

- Base images are pinned to exact versions and updated by Dependabot.
- The production image (`docker/Dockerfile`, target `prod`) has no Composer,
  Node.js, git or development dependencies, and no tests, repository
  documentation or AI assistant instructions (`.dockerignore`). Application
  code is owned by root and read-only. Only `storage/` and `bootstrap/cache/`
  are writable by `www-data`.
- Apache runs entirely as `www-data` on port 8080. Only `public/` is served;
  `vendor/`, `storage/`, dotfiles and backup or configuration file types are
  denied.
- `docker-compose.yml` publishes ports on `127.0.0.1` only, does not publish
  MySQL (opt in with `docker-compose.db-port.yml`), drops Linux capabilities
  and sets `no-new-privileges`.
- PHP runs with `expose_php`, `display_errors` and session upload progress
  turned off.
- OPcache in production does not re-check file timestamps, so code changes
  need a new image.

## Dependency and code checks

- Every pull request runs `composer validate --strict`, `composer audit`,
  `npm audit --audit-level=moderate`, Pint, Larastan (level 10), ESLint,
  Prettier, the PHPUnit suite and a production build of the frontend
  (`.github/workflows/ci.yml`).
- The production Docker build with an `/up` smoke test
  (`.github/workflows/docker.yml`), the end-to-end tests and the OWASP ZAP
  scan are opt-in; see [docs/ci-cd.md](docs/ci-cd.md).
- CodeQL (`.github/workflows/codeql.yml`) analyses the JavaScript code and
  the GitHub Actions workflows on every pull request and weekly.
- Dependabot proposes weekly updates for Composer, npm, Docker images and
  GitHub Actions. Third-party GitHub Actions are pinned to full commit SHAs.
- Locally: `composer audit` and `npm audit` (or `npm run audit:security`).

## Production checklist

- [ ] `APP_ENV=production`, `APP_DEBUG=false`, `LOG_LEVEL=warning` or higher.
- [ ] A unique `APP_KEY`, strong database passwords, and Passport keys
      provided as secrets.
- [ ] HTTPS in front of the application, `APP_URL` starting with `https://`,
      and `SESSION_SECURE_COOKIE=true`.
- [ ] `TRUSTED_PROXIES` set to your proxy only, and `CORS_ALLOWED_ORIGINS`
      as short as possible.
- [ ] Configuration cached. The production image runs `php artisan optimize`
      on start; set `LARAVEL_OPTIMIZE=false` to skip it.
- [ ] `MAIL_*` pointing to a real mail server, so verification and password
      reset emails are delivered.
- [ ] PHP, `laravel/framework` and `laravel/passport` at or above the minimum
      versions listed above.
- [ ] A database backup taken before `php artisan migrate --force`.
- [ ] At least one administrator created with `php artisan app:create-admin`,
      and no test accounts left.
- [ ] The database port not reachable from the internet.
- [ ] CI green, including `composer audit` and `npm audit`.
