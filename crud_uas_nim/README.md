<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## UAS Modul Pembelajaran

This Laravel 12 application provides a public module catalogue and an authenticated admin area with CRUD, uploads, validation, and PDF export.

### Local setup

Requirements: PHP 8.3+, Composer, Node.js 24, and MySQL.

1. Copy `.env.example` to `.env` and create the `db_uas_nim` MySQL database.
2. Set a private `ADMIN_PASSWORD` in `.env`; do not commit `.env`.
3. Run `composer install`, `npm ci`, and `php artisan key:generate`.
4. Run `php artisan migrate --seed` and `php artisan storage:link`.
5. Start the app with `php artisan serve`; build assets with `npm run build`.

The local upload disk defaults to `public`. The seeder requires `ADMIN_PASSWORD` and creates or updates the admin account from the environment.

### Wasmer Edge deployment

The Wasmer configuration provisions a managed MySQL database in the `fr-roub1` region and a persistent volume for public uploads on the first deployment. Laravel reads Wasmer's `DB_NAME` value as a fallback for `DB_DATABASE`; `DB_HOST`, `DB_PORT`, `DB_USERNAME`, and `DB_PASSWORD` are injected by Wasmer. A post-deployment job runs database migrations and the production seeder against MySQL. The `.wasmerignore` file excludes `.env` files, the local SQLite database, and local uploads from the package.

From this project directory, install and log in with the Wasmer CLI, then run `wasmer deploy`. Before deployment, add `APP_KEY`, `ADMIN_PASSWORD`, and the final `APP_URL` as secrets in Wasmer. Do not put these secrets in `app.yaml`, `wasmer.toml`, or Git.

Production seeding creates or updates the admin and skips local demo modules because a new upload volume starts empty. The Wasmer database is new and does not copy data from the local MySQL database. Uploaded files are stored in the persistent volume and served from `/storage`.

Wasmer's PHP package is WebAssembly-based. Verify the deployment URL, database connection, login, module CRUD/uploads, and PDF export after deployment before relying on it for submission.

### Vercel Container deployment

This project is a Laravel backend, not a static Vite site. The `Dockerfile` builds the Vite assets and serves Laravel through Apache/PHP. Vercel's Container Runtime is currently in beta. In Vercel Project Settings, set the Root Directory to `crud_uas_nim` and the Framework Preset to **Container**. Do not set the build command to `vite build`; the Dockerfile runs `npm ci` and `npm run build`.

Configure these values in Vercel Environment Variables, not in this repository:

- `APP_ENV=production`, `APP_DEBUG=false`, a generated `APP_KEY`, and the deployed `APP_URL`
- External MySQL connection: `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`
- `SESSION_DRIVER=database`, `CACHE_STORE=database`, and `LOG_CHANNEL=stderr`
- Cloudflare R2 uploads: `UPLOAD_DISK=s3`, `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION=auto`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_URL`, and `AWS_USE_PATH_STYLE_ENDPOINT=true`
- `ADMIN_USERNAME` and a strong `ADMIN_PASSWORD` before running the seeder

`AWS_URL` must be the public R2 custom domain for public module images and downloads. Run `php artisan migrate --force` against the external MySQL database before serving traffic, then seed an admin only after setting the admin environment values. Uploaded files must use R2 because container-local storage is temporary.

For Vercel's container setup, see [Container Runtime](https://vercel.com/docs/functions/runtimes/container) and [Root Directory settings](https://vercel.com/docs/builds/configure-a-build#root-directory).

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
