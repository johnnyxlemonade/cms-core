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
 * Supplies a dynamic canonical route base for one content module
 */
interface CmsCanonicalRouteBaseProvider
{
    /**
     * Returns the route base resolved from values prepared for the current save
     */
    public function getPreparedPath(): ?string;

    /**
     * Finds the route base from currently stored values
     */
    public function findStoredPath(int $id, string $locale): ?string;
}
