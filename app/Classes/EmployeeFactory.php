<?php

namespace App\Classes;

use App\Http\Interfaces\EmployeeInterface;

class EmployeeFactory
{
    public static function create(?EmployeeInterface $role): EmployeeInterface
    {
        return new $role;
    }
}
