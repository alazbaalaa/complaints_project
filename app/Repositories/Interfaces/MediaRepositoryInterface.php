<?php

namespace App\Repositories\Interfaces;

interface MediaRepositoryInterface
{
    public function create(array $data);
    public function findByComplaint($complaintId);
}
