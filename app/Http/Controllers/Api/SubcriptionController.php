<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    protected $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id'
        ]);

        $user = auth()->user();
        $company = $user->company;
        $plan = Plan::findOrFail($request->plan_id);

        $subscription = $this->subscriptionService->subscribe($company, $plan);

        return response()->json([
            'message' => 'Subscribed successfully',
            'data' => $subscription
        ], 201);
    }
}

