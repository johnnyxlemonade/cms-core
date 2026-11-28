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

namespace Lemonade\Cms\Migrations;

use Lemonade\Framework\Database\Migration\MigrationInterface;
use Lemonade\Framework\Database\Schema\Blueprint\TableBlueprint;
use Lemonade\Framework\Database\Schema\Schema;

/**
 * Creates canonical CMS routes shared by content modules
 */
final readonly class CreateCoreCmsRoutes implements MigrationInterface
{
    /**
     * Returns the stable migration identifier
     */
    public static function identifier(): string
    {
        return '20260914170900_create_core_cms_routes';
    }

    /**
     * Creates the canonical route table
     */
    public function up(Schema $schema): void
    {
        $schema->create('cms_route', static function (TableBlueprint $table): void {
            $table->id()->comment('Interni identifikator kanonicke routy');
            $table->string('module_code', 100)->comment('Modul, ktery cilovy zaznam vlastni');
            $table->unsignedBigInteger('entity_id')->comment('Identifikator ciloveho zaznamu modulu');
            $table->string('locale', 10)->comment('Jazyk kanonicke routy');
            $table->string('path', 700)->comment('Kanonicka verejna cesta bez uvodniho lomitka');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['locale', 'path'], 'uq_cms_route_locale_path');
            $table->unique(['module_code', 'entity_id', 'locale'], 'uq_cms_route_target');
            $table->engine('InnoDB');
            $table->charset('utf8mb4');
            $table->comment('Lemonade / kanonicke CMS routy');
        }, ifNotExists: true);
    }
}
