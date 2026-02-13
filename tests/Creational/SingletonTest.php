<?php

namespace Tests\Creational;

use App\Patterns\Creational\Singleton\DatabaseConnection;
use PHPUnit\Framework\TestCase;

class SingletonTest extends TestCase
{
    protected function setUp(): void
    {
        DatabaseConnection::resetInstances();
    }

    public function testGetInstanceReturnsSameObject(): void
    {
        $conn1 = DatabaseConnection::getInstance('localhost', 'test_db');
        $conn2 = DatabaseConnection::getInstance('localhost', 'test_db');

        $this->assertSame($conn1, $conn2);
    }

    public function testDifferentParamsCreateDifferentInstances(): void
    {
        $conn1 = DatabaseConnection::getInstance('localhost', 'db_one');
        $conn2 = DatabaseConnection::getInstance('localhost', 'db_two');

        $this->assertNotSame($conn1, $conn2);
        $this->assertEquals(2, DatabaseConnection::getInstanceCount());
    }

    public function testMaxConnectionsLimit(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $this->assertNotNull(DatabaseConnection::getInstance("host_$i", "db_$i"));
        }

        $this->assertNull(DatabaseConnection::getInstance('host_11', 'db_11'));
        $this->assertEquals(10, DatabaseConnection::getInstanceCount());
    }

    public function testResetInstances(): void
    {
        DatabaseConnection::getInstance('localhost', 'test_db');
        $this->assertEquals(1, DatabaseConnection::getInstanceCount());

        DatabaseConnection::resetInstances();
        $this->assertEquals(0, DatabaseConnection::getInstanceCount());
    }

    public function testWakeupThrowsException(): void
    {
        $conn = DatabaseConnection::getInstance('localhost', 'test_db');

        $this->expectException(\Exception::class);
        $conn->__wakeup();
    }
}