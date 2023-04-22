<?php

namespace App\Http\Interfaces;

interface TaskCreatorInterface
{
    public function createTask(TaskInterface $taskType): TaskInterface;
}
