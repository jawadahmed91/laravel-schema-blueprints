<?php

declare(strict_types=1);

namespace LaravelExamples\SchemaBlueprints;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Builder;

final class ImportSchema
{
    public function up(Builder $schema): void
    {
        $schema->create('import_batches', static function (Blueprint $table): void {
            $table->id();
            $table->string('source', 64);
            $table->string('external_id', 128);
            $table->unique(['source', 'external_id']);
        });
    }

    public function down(Builder $schema): void
    {
        $schema->dropIfExists('import_batches');
    }
}
