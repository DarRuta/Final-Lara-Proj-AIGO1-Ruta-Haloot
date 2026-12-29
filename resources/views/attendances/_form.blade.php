@csrf

<div class="mb-4">
    <label for="member_id" class="block">Member</label>
    <select name="member_id" id="member_id" class="w-full rounded-lg border-gray-300">
        <option value="">Select a member</option>
        @foreach ($members as $member)
            <option value="{{ $member->id }}" @selected(old('member_id', $attendance->member_id ?? '') == $member->id)>
                {{ $member->full_name }} ({{ $member->student_id }})
            </option>
        @endforeach
    </select>
    @error('member_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label for="event_name" class="block">Event Name</label>
    <input type="text" name="event_name" id="event_name" value="{{ old('event_name', $attendance->event_name ?? '') }}" class="w-full rounded-lg border-gray-300">
    @error('event_name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label for="event_date" class="block">Event Date</label>
    <input type="date" name="event_date" id="event_date" value="{{ old('event_date', isset($attendance) ? $attendance->event_date->format('Y-m-d') : now()->toDateString()) }}" class="w-full rounded-lg border-gray-300">
    @error('event_date') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label for="status" class="block">Status</label>
    <select name="status" id="status" class="w-full rounded-lg border-gray-300">
        @foreach ($statuses as $status)
            <option value="{{ $status }}" @selected(old('status', $attendance->status ?? 'Present') === $status)>{{ $status }}</option>
        @endforeach
    </select>
    @error('status') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label for="remarks" class="block">Remarks</label>
    <textarea name="remarks" id="remarks" rows="4" class="w-full rounded-lg border-gray-300">{{ old('remarks', $attendance->remarks ?? '') }}</textarea>
    @error('remarks') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Save</button>
<a href="{{ route('attendances.index') }}" class="ml-2 text-gray-600">Cancel</a>
