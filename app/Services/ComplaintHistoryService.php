<?php

namespace App\Services;

use App\Repositories\Interfaces\ComplaintHistoryRepositoryInterface;

class ComplaintHistoryService
{
    protected $history;

    public function __construct(ComplaintHistoryRepositoryInterface $history)
    {
        $this->history = $history;
    }

    public function getByComplaint($complaintId)
    {
        return $this->history->getByComplaint($complaintId);
    }
}
