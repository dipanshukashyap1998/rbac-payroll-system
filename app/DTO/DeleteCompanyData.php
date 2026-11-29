<?php

namespace App\DTO;

readonly class DeleteCompanyData
{
    public function __construct(public int $actorId, public int $companyId) {}
}
