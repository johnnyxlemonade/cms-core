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

namespace Lemonade\Cms\Tests\Unit\Http;

use Lemonade\Cms\Http\Controller\PublicCmsAttachmentDownloadController;
use Lemonade\Cms\Routing\Cms\PublicCmsAttachmentDownloadHandlerInterface;
use Lemonade\Cms\Routing\Cms\PublicCmsAttachmentDownloadHandlerRegistry;
use Lemonade\Framework\Container\Container;
use Lemonade\Framework\Container\ContainerInterface;
use Lemonade\Framework\Core\Http\ResponseBuilder;
use Lemonade\Framework\Http\Response\Responses;
use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;

/**
 * Verifies host-controlled public attachment downloads
 */
final class PublicCmsAttachmentDownloadControllerTest extends TestCase
{
    /**
     * Verifies file identity is passed to the registered host handler
     */
    public function testItDispatchesPublicAttachmentToConfiguredHostHandler(): void
    {
        $registry = new PublicCmsAttachmentDownloadHandlerRegistry();
        $registry->registerFactory(
            static fn(ContainerInterface $container): PublicCmsAttachmentDownloadHandlerInterface => new RecordingAttachmentDownloadHandler(),
        );

        $response = $this->controller($registry)->download(14);

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('14', (string) $response->getBody());
    }

    /**
     * Verifies a safe not found response without a host handler
     */
    public function testItReturns404WithoutHostHandler(): void
    {
        $response = $this->controller(new PublicCmsAttachmentDownloadHandlerRegistry())->download(14);

        self::assertSame(404, $response->getStatusCode());
        self::assertSame('', (string) $response->getBody());
    }

    /**
     * Creates a controller with request scoped container and response factory
     */
    private function controller(PublicCmsAttachmentDownloadHandlerRegistry $registry): PublicCmsAttachmentDownloadController
    {
        $factory = new Psr17Factory();

        return new PublicCmsAttachmentDownloadController(
            $registry,
            new Container(),
            new Responses(new ResponseBuilder($factory, $factory)),
        );
    }
}

/**
 * Returns a public attachment response for a file identity
 */
final readonly class RecordingAttachmentDownloadHandler implements PublicCmsAttachmentDownloadHandlerInterface
{
    /**
     * Returns the file identity in a test HTTP response
     */
    public function downloadAttachment(int $fileId): ResponseInterface
    {
        return new Response(body: (string) $fileId);
    }
}
