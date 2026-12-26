<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Member;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalMembers = class_exists(Member::class) ? Member::count() : 0;
        $activeMembers = class_exists(Member::class)
            ? Member::where('status', 'Active')->count()
            : 0;

        $attendances = class_exists(Attendance::class) ? Attendance::all() : collect();
        $byEvent = $attendances->countBy('event_name');

        return view('dashboard', [
            'totalUsers' => User::count(),
            'totalMembers' => $totalMembers,
            'activeMembers' => $activeMembers,
            'totalEvents' => $byEvent->count(),
            'totalAttendance' => $attendances->count(),
            'chartLabels' => $byEvent->keys()->values(),
            'chartData' => $byEvent->values(),
        ]);
    }
}
