<?php

namespace App\Services;

use App\Repositories\Interfaces\AddressRepositoryInterface;

class AddressService
{
    protected $addresses;

    public function __construct(AddressRepositoryInterface $addresses)
    {
        $this->addresses = $addresses;
    }

    public function create(array $data)
    {
        return $this->addresses->create($data);
    }
}
