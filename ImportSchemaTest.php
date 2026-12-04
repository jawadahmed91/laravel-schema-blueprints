<?php

declare(strict_types=1);

namespace LaravelExamples\SchemaBlueprints\Tests;

use LaravelExamples\SchemaBlueprints\ImportSchema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Builder;
use PHPUnit\Framework\TestCase;

final class ImportSchemaTest extends TestCase
{
    private \Illuminate\Database\Connection $db;

    protected function setUp(): void
    {
        $manager = new \Illuminate\Database\Capsule\Manager();
        $manager->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
        $this->db = $manager->getConnection();
        $this->db->getPdo()->exec("CREATE TABLE sample_seed (id INTEGER PRIMARY KEY)");
    }

    public function test_builds_and_removes_the_table(): void
    {
        $builder = $this->db->getSchemaBuilder();
        $migration = new ImportSchema();
        $migration->up($builder);
        self::assertTrue($builder->hasColumns('import_batches', ['id', 'source', 'external_id']));
        $migration->down($builder);
        self::assertFalse($builder->hasTable('import_batches'));
    }
}
