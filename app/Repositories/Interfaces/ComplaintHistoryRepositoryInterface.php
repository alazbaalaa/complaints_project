<?php

namespace App\Repositories\Interfaces;

interface ComplaintHistoryRepositoryInterface
{
    public function create(array $data);
    public function getByComplaint($complaintId);
}
