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
 * Carries the SEO metadata of a published CMS projection
 */
final readonly class PublishedSeo
{
    public function __construct(
        private ?string $pageTitle,
        private ?string $metaDescription,
        private ?string $keywords,
    ) {}

    public function getPageTitle(): ?string
    {
        return $this->pageTitle;
    }

    public function getMetaDescription(): ?string
    {
        return $this->metaDescription;
    }

    public function getKeywords(): ?string
    {
        return $this->keywords;
    }
}
