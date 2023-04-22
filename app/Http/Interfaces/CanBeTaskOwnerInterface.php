<?php

namespace App\Http\Interfaces;

interface CanBeTaskOwnerInterface
{
    public function getOwner(): CanBeTaskOwnerInterface;
}
