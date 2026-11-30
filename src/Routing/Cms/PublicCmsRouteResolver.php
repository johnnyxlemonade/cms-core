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

namespace Lemonade\Cms\Routing\Cms;

use Lemonade\Cms\Http\Controller\PublicCmsRouteController;
use Lemonade\Cms\Routing\Locale\PublicLocaleResolution;
use Lemonade\Cms\Routing\Module\PublicModuleStateResolverInterface;
use Lemonade\Framework\Container\ContainerInterface;
use Lemonade\Framework\Http\Exception\NotFoundHttpException;
use Lemonade\Framework\Http\HttpStatus;
use Lemonade\Framework\Routing\Exception\RouteNotFoundException;
use Lemonade\Framework\Routing\RouteMatch;
use Lemonade\Framework\Routing\Router;
use Lemonade\Framework\Routing\RouteRequestAttributes;
use Lemonade\Framework\View\ViewRendererInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Resolves a public CMS path to its active module handler
 */
final class PublicCmsRouteResolver
{
    private bool $lookedUp = false;

    private ?CmsRoute $route = null;

    /**
     * Receives locale resolution, canonical routes and module handlers
     */
    public function __construct(
        private readonly PublicLocaleResolution             $locale,
        private readonly CmsRouteRepositoryInterface        $routes,
        private readonly PublicModuleStateResolverInterface $modules,
        private readonly PublicCmsRouteHandlerRegistry      $handlers,
        private readonly ResponseFactoryInterface           $responses,
        private readonly ViewRendererInterface              $views,
        private readonly ServerRequestInterface             $request,
        private readonly ContainerInterface                 $container,
        private readonly ?Router                            $router = null,
    ) {}

    /**
     * Returns a redirect, handler response or not found result
     */
    public function resolve(): ResponseInterface
    {
        $locale = $this->locale;
        $redirectTo = $locale->getRedirectTo();
        if ($redirectTo !== null) {
            $queryString = $this->request->getUri()->getQuery();
            $location = $queryString === '' ? $redirectTo : $redirectTo . '?' . $queryString;

            return $this->responses->createResponse(HttpStatus::MOVED_PERMANENTLY->value)->withHeader('Location', $location);
        }
        $route = $this->lookup();
        if ($route === null) {
            return $this->notFound();
        }

        $handler = $this->handlers->handlerFor($route->getModuleCode(), $this->container);
        if ($handler === null) {
            return $this->notFound();
        }

        return $handler->handle($route->getEntityId(), $locale, $route, $this->views) ?? $this->notFound();
    }

    /**
     * Returns the canonical CMS target for this request, including before the handler runs
     */
    public function currentRoute(): ?CmsRoute
    {
        if ($this->lookedUp) {
            return $this->route;
        }

        $path = $this->locale->getPath();
        if ($path === null || $path === '') {
            return null;
        }

        $match = $this->request->getAttribute(RouteRequestAttributes::MATCH);
        if (!$match instanceof RouteMatch) {
            // Before HTTP dispatch, ask the same router which action owns the public path.
            $dispatchPath = $this->request->getAttribute(RouteRequestAttributes::DISPATCH_PATH);
            try {
                $match = $this->router?->match($this->request, is_string($dispatchPath) ? $dispatchPath : '/' . $path);
            } catch (RouteNotFoundException) {
                return null;
            }
        }

        return $match?->controller() === PublicCmsRouteController::class ? $this->lookup() : null;
    }

    private function lookup(): ?CmsRoute
    {
        if (!$this->lookedUp) {
            $language = $this->locale->getLocale();
            $path = $this->locale->getPath();
            $route = $language !== null && $path !== null && $path !== ''
                ? $this->routes->find($language, $path)
                : null;
            $this->route = $route !== null && $this->modules->isDiscoveredInstalledAndEnabled($route->getModuleCode())
                ? $route
                : null;
            $this->lookedUp = true;
        }

        return $this->route;
    }

    /**
     * Creates a response for an invalid or unavailable CMS route
     */
    private function notFound(): never
    {
        throw NotFoundHttpException::create();
    }
}
