<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Member;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    const STATUSES = ['Present', 'Late', 'Absent', 'Excused'];

    public function index(Request $request): View
    {
        $search = $request->query('q');
        $status = $request->query('status');

        $attendances = Attendance::with('member')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('event_name', 'ilike', "%{$search}%")
                        ->orWhereHas('member', function ($memberQuery) use ($search) {
                            $memberQuery->where('full_name', 'ilike', "%{$search}%");
                        });
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderByDesc('event_date')
            ->paginate(10)
            ->withQueryString();

        return view('attendances.index', [
            'attendances' => $attendances,
            'search' => $search,
            'status' => $status,
            'statuses' => self::STATUSES,
        ]);
    }

    public function create(): View
    {
        $members = Member::orderBy('full_name')->get();

        return view('attendances.create', [
            'members' => $members,
            'statuses' => self::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Attendance::create($this->validateAttendance($request));

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance record added successfully.');
    }

    public function show(Attendance $attendance): View
    {
        $attendance->load('member');

        return view('attendances.show', compact('attendance'));
    }

    public function edit(Attendance $attendance): View
    {
        $members = Member::orderBy('full_name')->get();

        return view('attendances.edit', [
            'attendance' => $attendance,
            'members' => $members,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, Attendance $attendance): RedirectResponse
    {
        $attendance->update($this->validateAttendance($request, $attendance));

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance record updated successfully.');
    }

    public function destroy(Attendance $attendance): RedirectResponse
    {
        Gate::authorize('delete-records');

        $attendance->delete();

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance record deleted successfully.');
    }

    private function validateAttendance(Request $request, ?Attendance $attendance = null): array
    {
        $eventName = $request->input('event_name');
        $eventDate = $request->input('event_date');

        return $request->validate([
            'member_id' => ['required', 'exists:members,id', Rule::unique('attendances')
                ->where(fn ($query) => $query
                    ->where('event_name', $eventName)
                    ->where('event_date', $eventDate))
                ->ignore($attendance)],
            'event_name' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
