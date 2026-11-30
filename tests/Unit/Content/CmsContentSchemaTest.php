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

namespace Lemonade\Cms\Tests\Unit\Content;

use Lemonade\Cms\Content\CmsContentSchema;
use Lemonade\Framework\Database\Connection\DatabaseConfig;
use Lemonade\Framework\Database\DatabaseDriverInterface;
use Lemonade\Framework\Database\Driver\Mysql\MysqlIdentifierEscaper;
use Lemonade\Framework\Database\Driver\Mysql\MysqlSchemaGrammar;
use Lemonade\Framework\Database\Driver\Mysql\MysqlSqlEscaper;
use Lemonade\Framework\Database\Schema\Blueprint\TableBlueprint;
use Lemonade\Framework\Database\Schema\Schema;
use Lemonade\Framework\Database\Schema\SchemaCompiler;
use PHPUnit\Framework\TestCase;

/**
 * Verifies the shared CMS schema on a fresh installation
 */
final class CmsContentSchemaTest extends TestCase
{
    public function testSchemaContainsContentOwnershipPublicationAndTags(): void
    {
        $statements = [];
        $driver = self::createStub(DatabaseDriverInterface::class);
        $driver->method('query')->willReturnCallback(static function (string $statement) use (&$statements): bool {
            $statements[] = $statement;

            return true;
        });
        $config = DatabaseConfig::fromArray(['driver' => 'mysql']);
        $escaper = new MysqlIdentifierEscaper('');
        $schema = new Schema(new SchemaCompiler(new MysqlSchemaGrammar(new MysqlSqlEscaper($escaper), $config)), $driver);
        $schema->create('cms_example', static function (TableBlueprint $table): void {
            CmsContentSchema::root($table, 'cms_example');
            $table->decimal('price', 15, 2)->nullable();
        });
        $schema->create('cms_example_translation', static function (TableBlueprint $table): void {
            CmsContentSchema::translation($table, 'cms_example', 'item_id');
            $table->string('location', 255)->nullable();
        });
        $schema->create('cms_example_translation_tag', static function (TableBlueprint $table): void {
            CmsContentSchema::tags($table, 'cms_example', 'cms_example_translation');
        });

        self::assertCount(3, $statements);
        self::assertStringContainsString('`owner_id` BIGINT UNSIGNED NULL', $statements[0]);
        foreach (\Lemonade\Cms\Content\CmsContentInput::DISPLAY_DEFAULTS as $column => $default) {
            self::assertStringContainsString(sprintf('`%s` TINYINT(1) NOT NULL DEFAULT %d', $column, $default), $statements[0]);
        }
        self::assertStringContainsString('`price` DECIMAL(15,2) NULL', $statements[0]);
        self::assertStringContainsString('`location` VARCHAR(255) NULL', $statements[1]);
        self::assertStringContainsString('`keywords` VARCHAR(180) NULL', $statements[1]);
        self::assertStringContainsString('`publication_state`', $statements[1]);
        self::assertStringContainsString('UNIQUE KEY `uq_cms_example_translation_locale` (`item_id`, `locale`)', $statements[1]);
        self::assertStringContainsString('CONSTRAINT `fk_cms_example_translation_item` FOREIGN KEY (`item_id`)', $statements[1]);
        self::assertStringContainsString('UNIQUE KEY `uq_cms_example_translation_tag_name` (`translation_id`, `name`)', $statements[2]);
    }

    /**
     * Verifies that Content Types can omit unused body columns on a new installation
     */
    public function testTranslationCanOmitSystemBodyColumns(): void
    {
        $statements = [];
        $driver = self::createStub(DatabaseDriverInterface::class);
        $driver->method('query')->willReturnCallback(static function (string $statement) use (&$statements): bool {
            $statements[] = $statement;
            return true;
        });
        $config = DatabaseConfig::fromArray(['driver' => 'mysql']);
        $escaper = new MysqlIdentifierEscaper('');
        $schema = new Schema(new SchemaCompiler(new MysqlSchemaGrammar(new MysqlSqlEscaper($escaper), $config)), $driver);

        $schema->create('cms_without_body_translation', static function (TableBlueprint $table): void {
            CmsContentSchema::translation($table, 'cms_without_body', 'item_id', hasBodyColumns: false);
        });

        self::assertCount(1, $statements);
        self::assertStringNotContainsString('`summary`', $statements[0]);
        self::assertStringNotContainsString('`content`', $statements[0]);
        self::assertStringContainsString('`title`', $statements[0]);
        self::assertStringContainsString('`keywords` VARCHAR(180) NULL', $statements[0]);
    }
}
