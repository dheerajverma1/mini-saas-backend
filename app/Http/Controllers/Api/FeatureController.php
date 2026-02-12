<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class FeatureController extends Controller
{
    public function index()
    {
        $company = auth()->user()->company;

        $subscription = $company->subscriptions()
            ->where('status', 'active')
            ->latest()
            ->first();

        if (!$subscription || now()->gt($subscription->end_date)) {

            if ($subscription) {
                $subscription->update(['status' => 'expired']);
            }

            return response()->json([
                'error' => 'Subscription expired'
            ], 403);
        }

        return response()->json([
            'features' => [
                'user_management',
                'reports',
                'analytics'
            ]
        ]);
    }
}
