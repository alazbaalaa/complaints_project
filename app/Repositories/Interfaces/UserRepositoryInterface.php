<?php

namespace App\Repositories\Interfaces;

interface UserRepositoryInterface
{
    public function findByEmail(string $email);
    public function findByPhone(string $phone);
    public function findById($id);
    public function create(array $data);
    public function update($id, array $data);
    public function all();
}
