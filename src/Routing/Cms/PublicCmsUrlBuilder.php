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

namespace Lemonade\Cms\Routing\Cms;

use Lemonade\Cms\Routing\Locale\PublicLocaleResolution;

/**
 * Builds localized public URLs from canonical CMS paths
 */
final readonly class PublicCmsUrlBuilder
{
    /**
     * Prefixes the path only for a nondefault locale
     */
    public function build(PublicLocaleResolution $resolution, string $locale, string $path): string
    {
        $path = trim($path, '/');
        $prefix = $locale === $resolution->getDefaultLocale() ? '' : '/' . $locale;

        return $prefix . ($path === '' ? '/' : '/' . $path);
    }
}
