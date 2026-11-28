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

use Attribute;

/**
 * Maps a domain value to a translation column
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
final readonly class CmsLocalized
{
    /**
     * Receives the column name and optional decimal precision
     */
    public function __construct(
        private string $column,
        private ?int $decimalScale = null,
    ) {}

    /**
     * Returns mapped translation column
     */
    public function getColumn(): string
    {
        return $this->column;
    }

    /**
     * Returns decimal precision when configured
     */
    public function getDecimalScale(): ?int
    {
        return $this->decimalScale;
    }
}
