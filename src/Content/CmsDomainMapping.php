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

use InvalidArgumentException;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionProperty;

/**
 * Maps explicit domain attributes to relational column values
 *
 * @template T of object
 */
final readonly class CmsDomainMapping
{
    /**
     * Receives the one explicitly mapped domain class
     *
     * @param class-string<T> $dataClass
     */
    public function __construct(private string $dataClass) {}

    /**
     * Returns validated columns from explicitly mapped domain properties
     *
     * @return array{root:array<string,string>,localized:array<string,string>}
     */
    public function columns(): array
    {
        $columns = ['root' => [], 'localized' => []];
        foreach ($this->properties() as $property) {
            $root = $property->getAttributes(CmsRoot::class);
            $localized = $property->getAttributes(CmsLocalized::class);
            if (count($root) + count($localized) !== 1) {
                throw new InvalidArgumentException('Each CMS domain property must have exactly one column mapping.');
            }
            $scope = $root !== [] ? 'root' : 'localized';
            $mapping = ($root[0] ?? $localized[0])->newInstance();
            $type = $property->getType();
            if (!$type instanceof ReflectionNamedType || !in_array($type->getName(), ['string', 'int', 'bool'], true)) {
                throw new InvalidArgumentException('CMS domain properties must use supported scalar types.');
            }
            $reserved = $scope === 'root'
                ? ['id', 'created_by', 'updated_by', 'deleted_by', 'owner_id', ...array_keys(CmsContentInput::DISPLAY_DEFAULTS), 'deleted_at', 'created_at', 'updated_at']
                : ['id', 'locale', 'title', 'page_title', 'summary', 'content', 'meta_description', 'keywords', 'publication_state', 'published_at', 'created_at', 'updated_at'];
            if (preg_match('/^[a-z][a-z0-9_]*$/D', $mapping->getColumn()) !== 1
                || in_array($mapping->getColumn(), $reserved, true)
                || in_array($mapping->getColumn(), $columns[$scope], true)
            ) {
                throw new InvalidArgumentException('CMS domain column mapping is invalid or duplicated.');
            }
            $columns[$scope][$property->getName()] = $mapping->getColumn();
        }

        return $columns;
    }

    /**
     * Returns normalized root and translation column values
     *
     * @param T $data
     * @return array{root:array<string,int|string|null>,localized:array<string,int|string|null>}
     */
    public function values(object $data): array
    {
        if (!$data instanceof $this->dataClass) {
            throw new InvalidArgumentException('CMS domain data has an unexpected class.');
        }

        $columns = $this->columns();
        $values = ['root' => [], 'localized' => []];
        foreach ($this->properties() as $property) {
            $scope = array_key_exists($property->getName(), $columns['root']) ? 'root' : 'localized';
            $mapping = $property->getAttributes($scope === 'root' ? CmsRoot::class : CmsLocalized::class)[0]->newInstance();
            $type = $property->getType();
            if (!$type instanceof ReflectionNamedType) {
                throw new InvalidArgumentException('CMS domain property type is invalid.');
            }
            $values[$scope][$mapping->getColumn()] = $this->normalize(
                $property->getValue($data),
                $type->getName(),
                $mapping->getDecimalScale(),
            );
        }

        return $values;
    }

    /**
     * Compares mapped domain values with stored database rows
     *
     * @param T $data
     * @param array<string,mixed> $root
     * @param array<string,mixed>|null $localized
     * @return array{root:bool,localized:bool}
     */
    public function changes(object $data, array $root, ?array $localized): array
    {
        $values = $this->values($data);
        $changes = ['root' => false, 'localized' => false];
        foreach ($this->properties() as $property) {
            $rootAttribute = $property->getAttributes(CmsRoot::class);
            $scope = $rootAttribute !== [] ? 'root' : 'localized';
            $mapping = ($rootAttribute[0] ?? $property->getAttributes(CmsLocalized::class)[0])->newInstance();
            $row = $scope === 'root' ? $root : $localized;
            if ($row === null) {
                $changes[$scope] = true;
                continue;
            }
            if (!array_key_exists($mapping->getColumn(), $row)) {
                throw new InvalidArgumentException('CMS domain column is missing from the database row.');
            }
            $type = $property->getType();
            if (!$type instanceof ReflectionNamedType) {
                throw new InvalidArgumentException('CMS domain property type is invalid.');
            }
            $stored = $this->normalize($row[$mapping->getColumn()], $type->getName(), $mapping->getDecimalScale());
            if ($values[$scope][$mapping->getColumn()] !== $stored) {
                $changes[$scope] = true;
            }
        }

        return $changes;
    }

    /**
     * Includes public properties and explicitly mapped private properties
     *
     * @return list<ReflectionProperty>
     */
    private function properties(): array
    {
        return array_values(array_filter(
            (new ReflectionClass($this->dataClass))->getProperties(),
            static fn(ReflectionProperty $property): bool => $property->isPublic()
                || $property->getAttributes(CmsRoot::class) !== []
                || $property->getAttributes(CmsLocalized::class) !== [],
        ));
    }

    /**
     * Normalizes database and PHP values without floating point conversion
     */
    private function normalize(mixed $value, string $type, ?int $decimalScale): int|string|null
    {
        if ($value === null) {
            return null;
        }
        if ($decimalScale !== null) {
            if ($type !== 'string' || $decimalScale < 0 || !is_string($value)
                || preg_match('/^(-?)([0-9]+)(?:\.([0-9]+))?$/D', $value, $matches) !== 1
                || strlen($matches[3] ?? '') > $decimalScale
            ) {
                throw new InvalidArgumentException('CMS decimal value is invalid.');
            }
            $whole = ltrim($matches[2], '0');
            $whole = $whole === '' ? '0' : $whole;
            $fraction = str_pad($matches[3] ?? '', $decimalScale, '0');
            $sign = $matches[1] === '-' && ($whole !== '0' || trim($fraction, '0') !== '') ? '-' : '';

            return $sign . $whole . ($decimalScale === 0 ? '' : '.' . $fraction);
        }
        if ($type === 'bool') {
            return (int) (bool) $value;
        }
        if ($type === 'int') {
            return (int) $value;
        }

        return (string) $value;
    }
}
