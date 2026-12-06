<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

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

## Architecture Notes (laravel-inertia)

### Stack

- Laravel 12 + Inertia.js + Vue 3 + Vite
- Auth: Laravel Breeze (stack Vue) — tampilan default, jangan dimodifikasi
- Styling: dua dunia (lihat di bawah), MySQL (`laravel_inertia`)

### Cara menjalankan

Untuk membuat skema melalui phpMyAdmin, buka tab **Import** tanpa memilih database,
lalu impor `database/laravel_inertia.sql`. File tersebut membuat database `laravel_inertia`
beserta tabel yang diperlukan. Pastikan konfigurasi MySQL di `.env` sesuai dengan server lokal.

```bash
composer install
npm install
php artisan migrate
php artisan db:seed        # data demo: admin@laravel-inertia.test / password
npm run build              # atau: npm run dev
php artisan serve
```

### Dual-World CSS Pattern (Bootstrap vs Tailwind)

Project ini punya dua ekosistem styling yang sengaja dipisah agar tidak saling menimpa:

| Dunia | Halaman | CSS | Navigasi keluar-masuk |
|---|---|---|---|
| **Bootstrap world** | `/posts`, `/posts/create`, `/posts/{id}/edit` | `resources/sass/post.scss` (kompile Bootstrap 5 SCSS) + Bootstrap JS di-import on-demand di `resources/js/Layouts/App.vue` | hard link `<a href>` — BUKAN `<Link>` Inertia |
| **Tailwind world** | `/` (landing), `/login`, `/register`, `/profile`, dst. | `resources/css/app.css` (Tailwind, preflight aktif) | Inertia `<Link>` biasa |

### Alur Auth (login → /posts)

- Halaman utama aplikasi adalah **`/posts`** (CRUD Post, butuh login — route di-gembok middleware `auth`). Route `/dashboard` Breeze sudah dihapus; `/dashboard` hanya tersisa sebagai redirect safety-net ke `/posts`.
- Setelah login/register sukses, server merespons dengan `Inertia::location('/posts')` (HTTP 409 + header `X-Inertia-Location`) — ini memaksa **full page reload**, bukan Inertia SPA visit, supaya Blade me-render flag `useBootstrap` dan Bootstrap CSS ke-load. Kalau kamu mengubah redirect ini menjadi `redirect('/posts')` biasa, `/posts` akan tampil tanpa styling Bootstrap.

Mekanisme isolasi:

1. `vite.config.js` mendaftarkan 3 entry point: `resources/css/app.css`, `resources/sass/post.scss`, `resources/js/app.js`.
2. `resources/views/app.blade.php` me-load CSS secara kondisional berdasarkan flag `$useBootstrap` yang dikirim controller lewat `withViewData()`.
3. Perpindahan antar-dunia WAJIB full page load (`<a href>`), karena Inertia `<Link>` hanya mengganti komponen SPA tanpa reload `<head>` — kalau lewat `<Link>`, CSS dunia asal akan tertinggal dan menimpa komponen dunia tujuan.

### Menambah halaman baru

- Halaman baru default pakai Tailwind — tidak perlu konfigurasi apa-apa.
- Kalau halaman baru terpaksa butuh Bootstrap (mis. perlu konsisten dengan halaman Post lama), set di controller-nya:

```php
return Inertia::render('HalamanBaru')->withViewData(['useBootstrap' => true]);
```

dan pastikan link menuju/dari halaman itu memakai `<a href>`, bukan `<Link>`.
