<?php

use PHPUnit\Framework\TestCase;

class DataBootstrapTest extends TestCase
{
    public function testCoreProvidesDatabaseTypesWithoutRunningInitialize(): void
    {
        $this->assertNotContains(realpath(__DIR__ . '/../Tina4/Initialize.php'), get_included_files());
        $this->assertEqualsCanonicalizing([
            Tina4\DataMySQL::class, Tina4\DataFirebird::class, Tina4\DataSQLite3::class,
            Tina4\DataMongoDb::class, Tina4\DataPostgresql::class, Tina4\DataMSSQL::class,
        ], TINA4_DATABASE_TYPES);
    }

    public function testApplicationCanSupplyItsOwnDatabaseTypesBeforeAutoload(): void
    {
        // The PHPUnit bootstrap has already loaded core and defined the constant.
        $code = <<<'CODE'
            define('TINA4_DATABASE_TYPES', [PDO::class]);
            $DBA = new PDO('sqlite::memory:');
            require $argv[1];
            $data = new Tina4\Data();
            echo json_encode([TINA4_DATABASE_TYPES, $data->DBA === $DBA]);
            CODE;
        exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($code) . ' '
            . escapeshellarg(__DIR__ . '/../vendor/autoload.php') . ' 2>&1', $output, $status);
        $this->assertSame(0, $status, implode("\n", $output));
        $this->assertSame([[PDO::class], true], json_decode(implode("\n", $output), true));
    }
}
