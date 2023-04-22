<?php

namespace App\Classes\Roles;

use App\Classes\Employee;
use App\Http\Interfaces\CanBeTaskOwnerInterface;
use App\Http\Interfaces\TaskCreatorInterface;
use App\Http\Interfaces\TaskInterface;
use App\Models\DeveloperTask;

class SimpleUser extends Employee implements TaskCreatorInterface,CanBeTaskOwnerInterface
{

    public function createTask(TaskInterface $task): TaskInterface
    {
        return $task;
    }

    public function getOwner(): CanBeTaskOwnerInterface
    {
        return $this;
    }

}
