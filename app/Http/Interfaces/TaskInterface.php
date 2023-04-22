<?php

namespace App\Http\Interfaces;

interface TaskInterface
{
    public function setTitle(string $title): ?TaskInterface;
    public function setDescription(string $description): ?TaskInterface;
    public function setOwner(TaskCreatorInterface $owner): ?TaskInterface;

    public function getOwner(): ?CanBeTaskOwnerInterface;
    public function getTitle(): ?string;
    public function getDescription(): ?string;


}
