<?php
declare(strict_types=1);

// PHP built-in server: let real files (css/js) be served directly.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (is_file($file) && realpath($file) !== __FILE__) return false;
}

require __DIR__ . '/../src/Support/autoload.php';

use App\Controllers\{AuthController, EventController, HomeController, RegistrationController, SchoolController, UserController};
use App\Controllers\Api\{DashboardApiController, EventApiController, RegistrationApiController};
use App\Support\{ErrorHandler, Security, Url, View};

ErrorHandler::register();
Security::headers();
Security::startSession();

$path = Url::path();   // request path without the sub-folder prefix

match ($path) {
    '/'                          => (new HomeController())->index(),

    // Authentication
    '/login.php'                 => (new AuthController())->loginForm(),
    '/process-login.php'         => (new AuthController())->login(),
    '/signup.php'                => (new AuthController())->signupForm(),
    '/process-signup.php'        => (new AuthController())->signup(),
    '/logout.php'                => (new AuthController())->logout(),

    // Schools
    '/schools.php'               => (new SchoolController())->index(),
    '/school-show.php'           => (new SchoolController())->show(),
    '/school-form.php'           => (new SchoolController())->form(),
    '/school-save.php'           => (new SchoolController())->save(),
    '/school-delete.php'         => (new SchoolController())->delete(),

    // Events
    '/events.php'                => (new EventController())->index(),
    '/event-show.php'            => (new EventController())->show(),
    '/event-form.php'            => (new EventController())->form(),
    '/event-save.php'            => (new EventController())->save(),
    '/event-delete.php'          => (new EventController())->delete(),

    // Race registrations
    '/registrations.php'         => (new RegistrationController())->index(),
    '/registration-form.php'     => (new RegistrationController())->form(),
    '/registration-save.php'     => (new RegistrationController())->save(),
    '/registration-delete.php'   => (new RegistrationController())->delete(),

    // Users (admin)
    '/users.php'                 => (new UserController())->index(),
    '/user-form.php'             => (new UserController())->form(),
    '/user-save.php'             => (new UserController())->save(),
    '/user-delete.php'           => (new UserController())->delete(),

    // JSON API
    '/api/events'                => (new EventApiController())->index(),
    '/api/registrations'         => (new RegistrationApiController())->index(),
    '/api/registrations/create'  => (new RegistrationApiController())->create(),
    '/api/registrations/status'  => (new RegistrationApiController())->status(),
    '/api/registrations/delete'  => (new RegistrationApiController())->delete(),
    '/api/dashboard'             => (new DashboardApiController())->index(),

    default => (function (): void {
        http_response_code(404);
        View::render('errors/404', ['title' => 'Not found']);
    })(),
};
