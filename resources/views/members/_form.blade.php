@csrf

@foreach (['student_id' => 'Student ID', 'full_name' => 'Full Name', 'email' => 'Email', 'course' => 'Course', 'year_level' => 'Year Level (1 to 5)'] as $field => $label)
    <div class="mb-4">
        <label for="{{ $field }}" class="block">{{ $label }}</label>
        <input type="text" name="{{ $field }}" id="{{ $field }}" value="{{ old($field, $member->$field ?? '') }}" class="w-full rounded-lg border-gray-300">
        @error($field) <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
@endforeach

@foreach (['position' => ['Member', 'Officer', 'Treasurer', 'Secretary', 'Vice President', 'President'], 'status' => ['Active', 'Inactive']] as $field => $options)
    <div class="mb-4">
        <label for="{{ $field }}" class="block">{{ ucfirst($field) }}</label>
        <select name="{{ $field }}" id="{{ $field }}" class="w-full rounded-lg border-gray-300">
            @foreach ($options as $option)
                <option value="{{ $option }}" @selected(old($field, $member->$field ?? '') === $option)>{{ $option }}</option>
            @endforeach
        </select>
        @error($field) <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
@endforeach

<button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Save</button>
<a href="{{ route('members.index') }}" class="ml-2 text-gray-600">Cancel</a>