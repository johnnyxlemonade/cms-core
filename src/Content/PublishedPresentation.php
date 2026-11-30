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
 * Defines the public editorial and presentation policy of published content
 */
final readonly class PublishedPresentation
{
    private const int WORDS_PER_MINUTE = 200;

    public function __construct(
        private bool $recommended,
        private bool $showAuthor,
        private bool $sharingEnabled,
        private bool $showPublishedAt,
        private bool $showThumbnail,
        private bool $showReadingTime,
        private bool $showTags,
    ) {}

    public function isRecommended(): bool
    {
        return $this->recommended;
    }

    public function isAuthorShown(): bool
    {
        return $this->showAuthor;
    }

    public function isSharingEnabled(): bool
    {
        return $this->sharingEnabled;
    }

    public function isPublishedAtShown(): bool
    {
        return $this->showPublishedAt;
    }

    public function isThumbnailShown(): bool
    {
        return $this->showThumbnail;
    }

    public function isReadingTimeShown(): bool
    {
        return $this->showReadingTime;
    }

    /**
     * Estimates reading time for the displayed HTML, or returns null when hidden or empty
     */
    public function readingTimeInMinutes(string $contentHtml): ?int
    {
        if (!$this->showReadingTime) {
            return null;
        }

        $text = html_entity_decode(strip_tags(str_replace('<', ' <', $contentHtml)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $words = preg_match_all('/[\p{L}\p{N}][\p{L}\p{M}\p{N}]*/u', $text);

        return $words > 0 ? (int) ceil($words / self::WORDS_PER_MINUTE) : null;
    }

    public function areTagsShown(): bool
    {
        return $this->showTags;
    }
}
