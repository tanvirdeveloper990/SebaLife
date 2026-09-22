<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\HealthPointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

/** The logged-in customer's own purchase history, with each purchase's monthly point schedule. */
class PurchaseController extends Controller
{
    public function index(HealthPointService $service): JsonResponse
    {
        $customer = Auth::guard('customer')->user();
        $service->processDue($customer); // keep "credited" flags fresh before we show the schedule

        $purchases = $customer->purchases()->with('package:id,name,theme', 'creditSchedules')->latest('purchased_at')->get();

        return response()->json(['purchases' => $purchases]);
    }
}
