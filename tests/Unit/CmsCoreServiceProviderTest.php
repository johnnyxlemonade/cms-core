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

namespace Lemonade\Cms\Tests\Unit;

use Lemonade\Cms\CmsCoreServiceProvider;
use Lemonade\Cms\Http\Controller\PublicCmsRouteController;
use Lemonade\Cms\Routing\Cms\CmsRouteRepositoryInterface;
use Lemonade\Cms\Routing\Cms\CmsRouteReservationService;
use Lemonade\Cms\Routing\Cms\PublicCmsRouteRegistrar;
use Lemonade\Cms\Routing\Cms\PublicCmsRouteResolver;
use Lemonade\Cms\Routing\Locale\PublicLocaleResolution;
use Lemonade\Cms\Routing\Locale\PublicLocaleResolver;
use Lemonade\Cms\Routing\Locale\PublicLocaleRoutingMiddleware;
use Lemonade\Framework\Container\Container;
use PHPUnit\Framework\TestCase;

/**
 * Verifies reusable CMS runtime registration without a host adapter
 */
final class CmsCoreServiceProviderTest extends TestCase
{
    /**
     * Verifies CMS runtime registration without host routes or adapters
     */
    public function testItRegistersReusableCmsRuntimeWithoutHostPortBindings(): void
    {
        $container = new Container();

        (new CmsCoreServiceProvider())->register($container);

        self::assertTrue($container->isBound(CmsRouteRepositoryInterface::class));
        self::assertFalse($container->isBound(CmsRouteReservationService::class));
        self::assertTrue($container->isBound(PublicLocaleResolver::class));
        self::assertTrue($container->isBound(PublicLocaleResolution::class));
        self::assertTrue($container->isBound(PublicLocaleRoutingMiddleware::class));
        self::assertTrue($container->isBound(PublicCmsRouteResolver::class));
        self::assertTrue($container->isBound(PublicCmsRouteController::class));
        self::assertFalse($container->isBound(PublicCmsRouteRegistrar::class));
    }
}
