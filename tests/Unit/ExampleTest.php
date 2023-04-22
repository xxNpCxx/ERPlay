<?php

namespace Tests\Unit;

use App\Classes\EmployeeFactory;
use App\Classes\Roles\Developer;
use App\Http\Interfaces\EmployeeInterface;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     * @deprecated should be deleted
     */
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }

    public function test_employee_can_be_created()
    {
        $developer = new Developer();
        $employee = EmployeeFactory::create(new Developer());
        $this->assertInstanceOf($developer::class, $employee);
        $this->assertInstanceOf(EmployeeInterface::class, $employee);
    }
}
