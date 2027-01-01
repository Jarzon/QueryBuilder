<?php
declare(strict_types=1);

namespace Jarzon\QueryBuilder\Tests;

use PHPUnit\Framework\TestCase;
use \Jarzon\QueryBuilder\Tests\Mocks\PdoMock;
use \Jarzon\QueryBuilder\Builder as QB;
use \Jarzon\QueryBuilder\Tests\Mocks\EntityMock;

class DeleteTest extends TestCase
{
    public function testSimple()
    {
        QB::setPDO(new PdoMock());

        $users = new EntityMock();

        $query = QB::delete($users)
            ->where($users->name, '=', 'test');

        $this->assertEquals("DELETE FROM users WHERE name = :name", $query->getSql());
    }

    public function testWhereWithRawColumn()
    {
        QB::setPDO(new PdoMock());

        $users = new EntityMock();

        $query = QB::delete($users)
            ->where($users->created->dateAdd('30 DAY')->dateDiff($users->currentDate)->getOutput(), '<=', 0)
            ->whereRaw($users->id, '=', '-1');

        $query->exec();

        $this->assertEquals(
            "DELETE FROM users WHERE DATEDIFF(created + INTERVAL 30 DAY, CURRENT_DATE) <= :raw AND id = -1",
            $query->getSql()
        );
        $this->assertEquals([':raw' => 0], $query->getLastStatement()->params);
    }

    public function testMultipleWhereWithRawColumn()
    {
        QB::setPDO(new PdoMock());

        $users = new EntityMock();

        $query = QB::delete($users)
            ->where($users->id->getOutput(), '>', 1)
            ->where($users->id->getOutput(), '<', 10)
            ->whereRaw($users->number->getOutput(), '=', 5);

        $query->exec();

        $this->assertEquals("DELETE FROM users WHERE id > :raw AND id < :raw1 AND number = 5", $query->getSql());
        $this->assertEquals([':raw' => 1, ':raw1' => 10], $query->getLastStatement()->params);
    }
}
