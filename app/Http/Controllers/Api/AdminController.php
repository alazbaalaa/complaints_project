<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\AgencyRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Http\Requests\Admin\CreateEmployeeRequest;
use App\Http\Responses\ApiResponse;

class AdminController extends Controller
{
    protected $agencyRepo;
    protected $userRepo;

    public function __construct(AgencyRepositoryInterface $agencyRepo, UserRepositoryInterface $userRepo)
    {
        $this->agencyRepo = $agencyRepo;
        $this->userRepo = $userRepo;
    }

    // POST /api/admin/employees
    public function createEmployee(CreateEmployeeRequest $request)
    {
        $data = $request->validated();
        $data['password'] = bcrypt($data['password']);
        $data['is_active'] = true;

        $user = $this->userRepo->create($data);
        // assign role (spatie)
        if (method_exists($user, 'assignRole')) {
            $user->assignRole('employee');
        }

        return ApiResponse::created('Employee created', $user);
    }

    // GET /api/admin/agencies
    public function listAgencies()
    {
        $list = $this->agencyRepo->all();
        return ApiResponse::success($list, 'Agencies list');
    }
}
