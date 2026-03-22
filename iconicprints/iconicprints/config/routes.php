<?php
/**
 * Routes configuration.
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * It's loaded within the context of `Application::routes()` method which
 * receives a `RouteBuilder` instance `$routes` as method argument.
 */
use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    // ======================
    // ADMIN PREFIX
    // ======================
    $routes->prefix('Admin', function (RouteBuilder $builder) {
        // Auth (admin)
        $builder->connect('/login',  ['controller' => 'Auth', 'action' => 'login']);
        $builder->connect('/logout', ['controller' => 'Auth', 'action' => 'logout']);

        // Dashboard without Admin prefix
        $builder->connect('/', [
            'prefix' => null,
            'controller' => 'Dashboard',
            'action' => 'index'
        ]);
        $builder->connect('/dashboard', ['controller' => 'Dashboard', 'action' => 'index']);


        $builder->fallbacks(DashedRoute::class);
    });

    // ======================
    // PUBLIC ROUTES
    // ======================
    $routes->scope('/', function (RouteBuilder $builder): void {
        // Home page
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);

        // CMS pages by slug
        $builder->connect(
            '/pages/{slug}',
            ['controller' => 'Pages', 'action' => 'view']
        )->setPatterns(['slug' => '[a-z0-9\-]+'])->setPass(['slug']);

        // ======================
        // AUTH (Unified)
        // ======================
        $builder->connect('/login',          ['controller' => 'Auth', 'action' => 'login']);
        $builder->connect('/logout',         ['controller' => 'Auth', 'action' => 'logout']);
        $builder->connect('/register',       ['controller' => 'Auth', 'action' => 'register']);
        $builder->connect('/forgot-password',['controller' => 'Auth', 'action' => 'forgetPassword']);
        $builder->connect('/reset-password', ['controller' => 'Auth', 'action' => 'resetPassword']);

        // ======================
        // PRODUCTS
        // ======================
        $builder->connect('/products', ['controller' => 'Products', 'action' => 'catalogue']);
        $builder->connect('/products/catalogue', ['controller' => 'Products', 'action' => 'catalogue']);
        $builder->connect('/products/flags', ['controller' => 'Products', 'action' => 'flags']);
        $builder->connect('/products/billboards', ['controller' => 'Products', 'action' => 'billboards']);
        $builder->connect('/products/*', ['controller' => 'Products', 'action' => 'view']);

        // ======================
        // CART
        // ======================
        $builder->connect('/cart', ['controller' => 'Cart', 'action' => 'index']);
        $builder->connect('/cart/add/{id}', ['controller' => 'Cart', 'action' => 'add'])
            ->setPatterns(['id' => '\d+'])->setPass(['id'])->setMethods(['POST']);
        $builder->connect('/cart/inc/{id}', ['controller' => 'Cart', 'action' => 'inc'])
            ->setPatterns(['id' => '\d+'])->setPass(['id'])->setMethods(['POST']);
        $builder->connect('/cart/dec/{id}', ['controller' => 'Cart', 'action' => 'dec'])
            ->setPatterns(['id' => '\d+'])->setPass(['id'])->setMethods(['POST']);
        $builder->connect('/cart/remove/{id}', ['controller' => 'Cart', 'action' => 'remove'])
            ->setPatterns(['id' => '\d+'])->setPass(['id'])->setMethods(['POST']);
        $builder->connect('/cart/clear', ['controller' => 'Cart', 'action' => 'clear']);

        // ======================
        // CHECKOUT
        // ======================
        $builder->connect('/checkout', ['controller' => 'Cart', 'action' => 'checkout']);
        $builder->connect('/thank-you', ['controller' => 'Cart', 'action' => 'thankyou']);
        $builder->connect('/thank-you/{id}', ['controller' => 'Cart', 'action' => 'thankyou'])
            ->setPatterns(['id' => '\d+'])->setPass(['id']);

        // ======================
        // CUSTOMERS (Legacy login kept for backward compatibility)
        // ======================
        $builder->connect('/customers/login',    ['controller' => 'Customers', 'action' => 'login']);
        $builder->connect('/customers/register', ['controller' => 'Customers', 'action' => 'register']);
        $builder->connect('/customers/logout',   ['controller' => 'Customers', 'action' => 'logout']);
        $builder->connect('/customers/profile',  ['controller' => 'Customers', 'action' => 'profile']);

        // ======================
        // FALLBACKS
        // ======================
        $builder->fallbacks(DashedRoute::class);
    });
};
