<?php

namespace App\Http\Interfaces;

interface SetOwnerInterface
{
    public function setOwner(?TaskCreatorInterface $owner): self;
}
