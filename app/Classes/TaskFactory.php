<?php

namespace App\Classes;


use App\Http\Interfaces\TaskCreatorInterface;
use App\Http\Interfaces\TaskInterface;

class TaskFactory
{
    public static function create(TaskInterface $taskType, ?TaskCreatorInterface $owner = null): TaskInterface
    {
        return $taskType->create();
    }
}
