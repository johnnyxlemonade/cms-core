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

namespace Lemonade\Cms\Http\Controller;

use Lemonade\Cms\Routing\Cms\PublicCmsRouteResolver;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Passes a public CMS path to the module-neutral resolver
 */
final readonly class PublicCmsRouteController
{
    /**
     * Receives the public CMS route resolver
     */
    public function __construct(
        private PublicCmsRouteResolver $resolver,
    ) {}

    /**
     * Passes the current URL to the public CMS route resolver
     */
    public function show(string $path, ServerRequestInterface $request): ResponseInterface
    {
        return $this->resolver->resolve();
    }
}
