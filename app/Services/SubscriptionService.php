<?php

namespace App\Services;

use App\Models\Subscription;

class SubscriptionService
{
    public function subscribe($company, $plan)
    {
        $start = now();
        $end = now()->addDays($plan->duration_days);

        return Subscription::create([
            'company_id' => $company->id,
            'plan_id' => $plan->id,
            'start_date' => $start,
            'end_date' => $end,
            'status' => 'active'
        ]);
    }
}
