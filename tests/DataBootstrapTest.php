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

    public function testDefaultsExistEvenWithoutDatabaseCandidates(): void
    {
        // Start without CLI globals that would otherwise trigger the scan.
        $code = <<<'CODE'
            unset($argv, $argc);
            require 'vendor/autoload.php';
            echo json_encode(defined('TINA4_DATABASE_TYPES'));
            CODE;
        $this->assertTrue($this->runBootstrap($code));
    }

    public function testApplicationCanSupplyItsOwnDatabaseTypesBeforeAutoload(): void
    {
        // The PHPUnit bootstrap has already loaded core and defined the constant.
        $code = <<<'CODE'
            define('TINA4_DATABASE_TYPES', [PDO::class]);
            $DBA = new PDO('sqlite::memory:');
            require 'vendor/autoload.php';
            $data = new Tina4\Data();
            echo json_encode([TINA4_DATABASE_TYPES, $data->DBA === $DBA]);
            CODE;
        $this->assertSame([[PDO::class], true], $this->runBootstrap($code));
    }

    private function runBootstrap(string $code): mixed
    {
        $command = escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($code);
        exec('cd ' . escapeshellarg(dirname(__DIR__)) . ' && ' . $command . ' 2>&1', $output, $status);
        $this->assertSame(0, $status, implode("\n", $output));
        return json_decode(implode("\n", $output), true, 512, JSON_THROW_ON_ERROR);
    }
}
