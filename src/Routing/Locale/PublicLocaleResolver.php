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

namespace Lemonade\Cms\Routing\Locale;

use Psr\Http\Message\ServerRequestInterface;

/**
 * Resolves the locale and canonical form of a public CMS path
 */
final class PublicLocaleResolver
{
    private ?PublicLocaleResolution $resolution = null;

    /**
     * Receives the registry of known and enabled locales
     */
    public function __construct(
        private readonly PublicLocaleRegistryInterface $locales,
        private readonly ServerRequestInterface $request,
    ) {}

    /**
     * Chooses a route, canonical redirect or not found result
     */
    public function resolve(): PublicLocaleResolution
    {
        return $this->resolution ??= $this->resolveRequestPath($this->request->getUri()->getPath());
    }

    /**
     * Resolves canonical state from the current path and one atomic snapshot
     */
    private function resolveRequestPath(string $requestPath): PublicLocaleResolution
    {
        $snapshot = $this->locales->snapshot();
        $path = trim($requestPath, '/');
        $segments = $path === '' ? [] : explode('/', $path);
        $first = $segments[0] ?? null;
        $default = $snapshot->getDefaultLocale();

        if ($first === $default) {
            array_shift($segments);

            return PublicLocaleResolution::redirect($default, '/' . implode('/', $segments));
        }
        if ($first !== null && $snapshot->isEnabledNonDefault($first)) {
            array_shift($segments);

            return PublicLocaleResolution::route($default, $first, implode('/', $segments));
        }
        if ($first !== null && $snapshot->isKnownLocale($first)) {
            return PublicLocaleResolution::notFound($default);
        }

        return PublicLocaleResolution::route($default, $default, $path);
    }
}
