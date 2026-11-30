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

/**
 * Identifies one localized routed public CMS projection
 */
final readonly class PublishedIdentity
{
    public function __construct(
        private int $id,
        private string $locale,
        private string $publicUrl,
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getLocale(): string
    {
        return $this->locale;
    }

    public function getPublicUrl(): string
    {
        return $this->publicUrl;
    }
}
