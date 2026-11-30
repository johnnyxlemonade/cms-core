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

    public function areTagsShown(): bool
    {
        return $this->showTags;
    }
}
