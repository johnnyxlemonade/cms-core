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

/**
 * Checks public availability of the CMS entity owning an attachment
 */
interface PublicCmsAttachmentAccessInterface
{
    /**
     * Reports whether an entity is public in at least one enabled locale
     */
    public function isPublicAttachmentOwner(int $entityId): bool;
}
