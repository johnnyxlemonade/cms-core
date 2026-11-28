<?php

declare(strict_types=1);

/*
 * This file is part of the Lemonade Framework.
 *
 * (c) Jan Mudrak <honzamudrak@gmail.com>
 *
 * This source file is licensed under the Apache License, Version 2.0.
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Lemonade\Cms\Tests\Unit\Routing;

use Lemonade\Cms\Routing\Cms\PublicCmsApiEndpointProvider;
use Lemonade\Cms\Routing\Cms\PublicCmsRouteRegistrar;
use Lemonade\Framework\Api\Endpoint\ApiEndpointRegistrar;
use Lemonade\Framework\Api\Endpoint\ApiEndpointRegistry;
use Lemonade\Framework\Routing\ControllerAction;
use Lemonade\Framework\Routing\Router;
use Nyholm\Psr7\ServerRequest;
use PHPUnit\Framework\TestCase;

/**
 * Verifies that the CMS fallback follows concrete host routes
 */
final class PublicCmsRouteRegistrarTest extends TestCase
{
    public function testItRegistersTheCmsFallbackAfterConcreteRoutes(): void
    {
        $router = new Router();
        $router->getNamed('frontend.home', '/', ControllerAction::for('Example\\Controllers\\HomeController', 'index'));
        $router->getNamed('api.health', '/api/health', ControllerAction::for('Example\\Controllers\\HealthController', 'index'));
        $router->getNamed('admin.module', '/admin/{module}', ControllerAction::for('Example\\Controllers\\AdminController', 'index'));
        $endpoints = new ApiEndpointRegistry();
        (new PublicCmsApiEndpointProvider())->register($endpoints);
        (new ApiEndpointRegistrar($router, $endpoints))->registerRoutes('/api');

        (new PublicCmsRouteRegistrar())->registerRoutes($router);

        self::assertSame('Example\\Controllers\\HomeController', $router->match(new ServerRequest('GET', '/'))->controller());
        self::assertSame('Example\\Controllers\\HealthController', $router->match(new ServerRequest('GET', '/api/health'))->controller());
        self::assertSame('Example\\Controllers\\AdminController', $router->match(new ServerRequest('GET', '/admin/news'))->controller());
        self::assertSame('Lemonade\\Cms\\Http\\Controller\\PublicCmsAttachmentDownloadController', $router->match(new ServerRequest('GET', '/api/file/download/14'))->controller());
        self::assertSame('Lemonade\\Cms\\Http\\Controller\\PublicCmsRouteController', $router->match(new ServerRequest('GET', '/files/14/download'))->controller());
        self::assertSame('Lemonade\\Cms\\Http\\Controller\\PublicCmsRouteController', $router->match(new ServerRequest('GET', '/test'))->controller());
        self::assertSame(10000, (new PublicCmsRouteRegistrar())->priority());
    }
}
