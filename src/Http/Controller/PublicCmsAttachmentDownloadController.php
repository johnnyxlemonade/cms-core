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

use Lemonade\Cms\Routing\Cms\PublicCmsAttachmentDownloadHandlerRegistry;
use Lemonade\Framework\Container\ContainerInterface;
use Lemonade\Framework\Http\HttpStatus;
use Lemonade\Framework\Http\Response\Responses;
use Psr\Http\Message\ResponseInterface;

/**
 * Dispatches public attachment downloads into the host request scope
 */
final readonly class PublicCmsAttachmentDownloadController
{
    /**
     * Receives the host handler factory, request scope and not found response
     */
    public function __construct(
        private PublicCmsAttachmentDownloadHandlerRegistry $handlers,
        private ContainerInterface $container,
        private Responses $responses,
    ) {}

    /**
     * Downloads a host-authorized attachment or hides its existence
     */
    public function download(int $fileId): ResponseInterface
    {
        return $this->handlers->handler($this->container)?->downloadAttachment($fileId)
            ?? $this->responses->text('', HttpStatus::NOT_FOUND->value);
    }
}
