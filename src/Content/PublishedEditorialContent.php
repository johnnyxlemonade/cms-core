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
 * Carries the localized editorial payload of standard published CMS content
 */
final readonly class PublishedEditorialContent
{
    /**
     * @param list<string> $tags
     */
    public function __construct(
        private string $title,
        private ?string $summary,
        private ?string $content,
        private ?string $authorName,
        private array $tags,
    ) {}

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSummary(): ?string
    {
        return $this->summary;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getAuthorName(): ?string
    {
        return $this->authorName;
    }

    /**
     * @return list<string>
     */
    public function getTags(): array
    {
        return $this->tags;
    }
}
