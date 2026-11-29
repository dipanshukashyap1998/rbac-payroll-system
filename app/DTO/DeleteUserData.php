<?php

namespace App\DTO;

readonly class DeleteUserData
{
    public function __construct(public int $actorId, public int $userId) {}
}
