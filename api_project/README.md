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


API endpoints added for React frontend integration

- POST /api/register -> AuthController@register
- POST /api/login -> AuthController@login
- POST /api/logout -> AuthController@logout (auth:sanctum)

- GET /api/users -> UserController@index (auth:sanctum)
- GET /api/users/{id} -> UserController@show (auth:sanctum)
- PATCH /api/users/{id} -> UserController@update (auth:sanctum)
- DELETE /api/users/{id} -> UserController@destroy (auth:sanctum)

- GET /api/showticket -> TicketController@index (auth:sanctum)
- GET /api/show/{id} -> TicketController@show (auth:sanctum)
- POST /api/createticket -> TicketController@store (auth:sanctum)
- PATCH /api/updateticket/{id} -> TicketController@update (auth:sanctum)
- DELETE /api/deleteticket/{id} -> TicketController@destroy (auth:sanctum)
- POST /api/assignticket -> TicketController@assign (auth:sanctum)

Notes:
- Tickets now include a `priority` column (unsigned tiny integer): 1 = high, 2 = medium, 3 = low (default 3). Include `priority` in create/update payloads if you want to set it.
- Controllers use simple `$request->validate(...)` calls and return plain JSON arrays to keep the code easy to read for learners (no API Resource classes).
- Authentication uses Sanctum personal access tokens (frontend should send Authorization: Bearer <token> header after login/register).

Admin role and permissions:
- Users have a `role` column (default `user`). Admin users have `role = 'admin'`.
- Admins can: list all users, view/update/delete any user, list all tickets, create/update/delete any ticket, and assign tickets to users.
- Regular users can: view/update their own profile and view/modify tickets assigned to them; they cannot assign tickets or delete other users/tickets.

How to promote a user to admin (quick tinker):
```powershell
php artisan tinker
>>> $u = App\Models\User::where('email', 'you@example.test')->first();
>>> $u->role = 'admin';
>>> $u->save();
```

Or update via database directly or use `PATCH /api/users/{id}` as an existing admin.

Quick setup:

1. Install composer dependencies: `composer install`
2. Ensure `.env` is configured for DB and app URL
3. Run migrations: `php artisan migrate`
4. Start the server: `php artisan serve`

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
