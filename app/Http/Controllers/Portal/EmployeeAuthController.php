<?php

namespace App\Http\Controllers\Portal;

class EmployeeAuthController extends AuthController
{
    protected string $guard = 'employee';
}
