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
 * Identifies localized public CMS content and exposes its SEO metadata
 */
interface PublishedContentInterface
{
    public function getId(): int;

    public function getTitle(): string;

    public function getLocale(): string;

    /**
     * Returns the canonical public URL, or null for content without a route
     */
    public function getPublicUrl(): ?string;

    public function getPageTitle(): ?string;

    public function getMetaDescription(): ?string;

    public function getKeywords(): ?string;
}
