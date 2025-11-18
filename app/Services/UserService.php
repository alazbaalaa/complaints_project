<?php

namespace App\Services;

use App\Repositories\Interfaces\UserRepositoryInterface;

class UserService
{
    protected $users;

    public function __construct(UserRepositoryInterface $users)
    {
        $this->users = $users;
    }

    public function getAll()
    {
        return $this->users->all();
    }

    public function find($id)
    {
        return $this->users->findById($id);
    }
}
