<?php

namespace App\Repositories\Interfaces;

interface ComplaintRepositoryInterface
{
    public function create(array $data);
    public function findByUuid($uuid);
    public function findByUser($userId);
    public function updateStatus($id, $status);
    public function lock($id, $userId);
    public function unlock($id);
}
