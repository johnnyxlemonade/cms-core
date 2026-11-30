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

namespace Lemonade\Cms\Content;

use DateTimeImmutable;

/**
 * Carries publication and translation update times of public CMS content
 */
final readonly class PublishedPublication
{
    public function __construct(
        private DateTimeImmutable $publishedAt,
        private DateTimeImmutable $updatedAt,
    ) {}

    public function getPublishedAt(): DateTimeImmutable
    {
        return $this->publishedAt;
    }

    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
