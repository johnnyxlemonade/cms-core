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
 * Connects CMS lifecycle to transactions, audit and local users
 */
interface CmsContentRuntime
{
    /**
     * Runs a mutation and its audit in one transaction
     *
     * @template T
     * @param callable(CmsContentEvents):T $mutation
     * @return T
     */
    public function execute(int $actorUserId, callable $mutation): mixed;

    /**
     * Reports whether a new translation may be created for a locale
     */
    public function isEnabledLocale(string $locale): bool;

    /**
     * Reports whether ownership may be transferred to a user
     */
    public function ownerExists(int $userId): bool;
}
