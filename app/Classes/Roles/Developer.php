<?php

namespace App\Classes\Roles;

use App\Classes\Employee;
use App\Http\Interfaces\TaskCreatorInterface;
use App\Http\Interfaces\TaskInterface;
use App\Models\DeveloperTask;

class Developer extends Employee implements TaskCreatorInterface
{
    public function createTask(TaskInterface $task): TaskInterface
    {
        $task->setOwner($this)
            ->setTitle('Задачка номер 1')
            ->setDescription('Тут вот описание. -) ');

        return $task;
    }

}
