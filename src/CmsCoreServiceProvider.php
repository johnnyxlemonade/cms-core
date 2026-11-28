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

namespace Lemonade\Cms;

use Lemonade\Cms\Http\Controller\PublicCmsAttachmentDownloadController;
use Lemonade\Cms\Http\Controller\PublicCmsRouteController;
use Lemonade\Cms\Migrations\CreateCoreCmsRoutes;
use Lemonade\Cms\Routing\Cms\CmsRouteRepository;
use Lemonade\Cms\Routing\Cms\CmsRouteRepositoryInterface;
use Lemonade\Cms\Routing\Cms\PublicCmsAttachmentDownloadHandlerRegistry;
use Lemonade\Cms\Routing\Cms\PublicCmsRouteHandlerRegistry;
use Lemonade\Cms\Routing\Cms\PublicCmsRouteResolver;
use Lemonade\Cms\Routing\Locale\PublicLocaleResolution;
use Lemonade\Cms\Routing\Locale\PublicLocaleResolver;
use Lemonade\Cms\Routing\Locale\PublicLocaleRoutingMiddleware;
use Lemonade\Framework\Container\ContainerBuilderInterface;
use Lemonade\Framework\Container\ContainerInterface;
use Lemonade\Framework\Core\BootableServiceProviderInterface;
use Lemonade\Framework\Core\ServiceProviderInterface;
use Lemonade\Framework\Database\Migration\MigrationRegistry;
use Lemonade\Framework\Http\Middleware\MiddlewareStack;

/**
 * Registers reusable CMS routing without a host adapter
 */
final readonly class CmsCoreServiceProvider implements ServiceProviderInterface, BootableServiceProviderInterface
{
    /**
     * Registers the CMS runtime and migration without activating host routes
     */
    public function register(ContainerBuilderInterface $container): void
    {
        $container->transient(CmsRouteRepositoryInterface::class, CmsRouteRepository::class);
        $container->scoped(PublicLocaleResolver::class, PublicLocaleResolver::class);
        $container->scoped(
            PublicLocaleResolution::class,
            static fn(ContainerInterface $container): PublicLocaleResolution => $container->get(PublicLocaleResolver::class)->resolve(),
        );
        $container->scoped(PublicLocaleRoutingMiddleware::class, PublicLocaleRoutingMiddleware::class);
        $container->singleton(PublicCmsRouteHandlerRegistry::class, PublicCmsRouteHandlerRegistry::class);
        $container->singleton(PublicCmsAttachmentDownloadHandlerRegistry::class, PublicCmsAttachmentDownloadHandlerRegistry::class);
        $container->scoped(PublicCmsRouteResolver::class, PublicCmsRouteResolver::class);
        $container->scoped(PublicCmsRouteController::class, PublicCmsRouteController::class);
        $container->scoped(PublicCmsAttachmentDownloadController::class, PublicCmsAttachmentDownloadController::class);
    }

    /**
     * Connects CMS middleware and the core migration after registration
     */
    public function boot(ContainerInterface $container): void
    {
        if (method_exists($container, 'isBound') && $container->isBound(MiddlewareStack::class)) {
            $container->get(MiddlewareStack::class)->prepend(PublicLocaleRoutingMiddleware::class);
        }

        if (method_exists($container, 'isBound') && $container->isBound(MigrationRegistry::class)) {
            $container->get(MigrationRegistry::class)->register(CreateCoreCmsRoutes::class);
        }
    }
}
