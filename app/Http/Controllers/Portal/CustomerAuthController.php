<?php

namespace App\Http\Controllers\Portal;

class CustomerAuthController extends AuthController
{
    protected string $guard = 'customer';
}
