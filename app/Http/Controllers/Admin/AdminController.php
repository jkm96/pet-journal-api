<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminLoginRequest;
use App\Http\Requests\AdminRegisterRequest;
use App\Services\Auth\AuthAdminService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * @var AuthAdminService
     */
    private $_adminService;

    public function __construct(AuthAdminService $adminService)
    {
        $this->_adminService = $adminService;
    }

    /**
     * @return Application|Factory|View|\Illuminate\Foundation\Application
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Register a new admin
     *
     * This endpoint lets you add a new admin into the storage
     * @param AdminRegisterRequest $request
     * @return JsonResponse
     */
    public function registerAdmin(AdminRegisterRequest $request)
    {
        return $this->_adminService->registerAdmin($request->validated());
    }

    /**
     * Login admin into the system
     *
     * This endpoint lets you sign in an admin into the system
     * Throws an error if the login credentials are incorrect
     * @param AdminLoginRequest $loginRequest
     * @return JsonResponse
     */
    public function loginAdmin(AdminLoginRequest $loginRequest)
    {
        return $this->_adminService->loginAdmin($loginRequest->validated());
    }

    /**
     * Login admin into the system
     *
     * This endpoint lets you sign in an admin into the system
     * Throws an error if the login credentials are incorrect
     * @return Application|Factory|View|\Illuminate\Foundation\Application
     */
    public function pulseAdminLoginPage()
    {
        return view('admin.pulse-login');
    }

    /**
     * Login admin into the system
     *
     * This endpoint lets you sign in an admin into the system
     * Throws an error if the login credentials are incorrect
     * @param Request $loginRequest
     * @return \Illuminate\Http\RedirectResponse
     */
    public function loginPulseAdmin(Request $loginRequest)
    {
        return $this->_adminService->loginPulseAdmin($loginRequest);
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function logoutPulseAdmin(Request $request)
    {
        return $this->_adminService->logoutPulseAdmin($request);
    }

    /**
     * Logout an admin
     *
     * This endpoint lets you sign out an admin from the system
     * @return JsonResponse
     */
    public function logoutAdmin()
    {
        return $this->_adminService->logoutAdmin();
    }
}
