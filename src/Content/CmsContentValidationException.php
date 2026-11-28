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

use DomainException;

/**
 * Carries validation translation keys indexed by content field
 */
final class CmsContentValidationException extends DomainException
{
    /**
     * Preserves field errors and the first error as exception message
     *
     * @param array<string,string> $errors
     */
    public function __construct(private readonly array $errors)
    {
        parent::__construct(array_values($errors)[0] ?? 'admin.cms_validation.invalid');
    }

    /**
     * Returns translation keys indexed by transport field names
     *
     * @return array<string,string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
