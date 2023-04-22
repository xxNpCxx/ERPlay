<?php

namespace App\Models;

use App\Http\Interfaces\CanBeTaskOwnerInterface;
use App\Http\Interfaces\TaskInterface;

abstract class Task implements TaskInterface
{
    private ?string $title;
    private ?string $description;
    private ?CanBeTaskOwnerInterface $owner = null;

    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getTitle(): string
    {
        return $this->title;
    }
    public function getOwner(): ?CanBeTaskOwnerInterface
    {
        return $this->owner;
    }
    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function create(): self
    {
        return $this;
    }


}
