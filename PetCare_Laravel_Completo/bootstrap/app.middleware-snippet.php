// Agregar dentro de ->withMiddleware(function (Middleware $middleware) { ... } en bootstrap/app.php:
$middleware->alias(['role' => \App\Http\Middleware\RoleMiddleware::class]);
// Asegúrese de importar: use Illuminate\Foundation\Configuration\Middleware;
