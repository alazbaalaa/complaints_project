<?php

namespace App\Services;

use App\Repositories\Interfaces\ComplaintTypeRepositoryInterface;

class ComplaintTypeService
{
    protected $types;

    public function __construct(ComplaintTypeRepositoryInterface $types)
    {
        $this->types = $types;
    }

    public function all()
    {
        return $this->types->all();
    }
}
