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

namespace Lemonade\Cms\Routing\Locale;

/**
 * Defines the public locale registry contract
 */
interface PublicLocaleRegistryInterface
{
    /**
     * Returns an atomic language snapshot for one public locale resolution
     */
    public function snapshot(): PublicLocaleSnapshot;
}
