<?php

namespace App\Policies;

use App\Models\PhoneReport;
use App\Models\User;

class PhoneReportPolicy
{
    public function view(User $user, PhoneReport $report): bool
    {
        return (int) $user->id === (int) $report->user_id;
    }
}
