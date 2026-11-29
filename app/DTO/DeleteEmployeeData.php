<?php

namespace App\DTO;

readonly class DeleteEmployeeData
{
    public function __construct(public int $actorId, public int $employeeId) {}
}
