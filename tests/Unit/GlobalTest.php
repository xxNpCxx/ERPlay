<?php

namespace Tests\Unit;

use App\Classes\EmployeeFactory;
use App\Classes\Roles\DeletedUser;
use App\Classes\Roles\SimpleUser;
use App\Classes\SimpleTask;
use App\Classes\TaskFactory;
use App\Http\Interfaces\EmployeeInterface;
use App\Http\Interfaces\TaskInterface;
use App\Models\DeveloperTask;
use PHPUnit\Framework\TestCase;

class GlobalTest extends TestCase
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
        $employee = EmployeeFactory::create(new DeletedUser());
        $this->assertInstanceOf(EmployeeInterface::class, $employee);
    }


    public function test_task_can_be_created()
    {
        $task = TaskFactory::create(taskType: new DeveloperTask());
        $this->assertInstanceOf(TaskInterface::class, $task);
        $this->assertInstanceOf(DeveloperTask::class, $task);
    }

    public function test_simple_task_can_be_created_by_simple_user()
    {
        $simpleUser = EmployeeFactory::create(new SimpleUser());
        $task = (new SimpleTask())
            ->setOwner($simpleUser)
            ->setTitle('Задачка номер 1')
            ->setDescription('Тут вот описание. -) ');

        $this->assertEquals('Задачка номер 1', $task->getTitle());
        $this->assertEquals('Тут вот описание. -) ', $task->getDescription());
        $this->assertSame($simpleUser, $task->getOwner());
    }


    public function test_t1(){

        $task = new SimpleTask();
        $task->
    }

}
