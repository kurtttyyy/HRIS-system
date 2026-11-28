<?php

namespace App\Support;

use App\Models\User;
use Carbon\Carbon;

class ReportPeriod
{
    public static function employeeJoinedIn(User $user, Carbon $start, Carbon $end): bool
    {
        return self::employeeJoinDate($user)?->betweenIncluded($start, $end) ?? false;
    }

    public static function employeeJoinDate(User $user): ?Carbon
    {
        $dates = [
            $user->employee?->getAttributes()['employement_date'] ?? null,
            $user->applicant?->getAttributes()['date_hired'] ?? null,
            $user->getAttributes()['created_at'] ?? null,
        ];

        foreach ($dates as $date) {
            if (!$date) {
                continue;
            }

            try {
                return Carbon::parse($date);
            } catch (\Carbon\Exceptions\InvalidFormatException) {
                continue;
            }
        }

        return null;
    }
}
