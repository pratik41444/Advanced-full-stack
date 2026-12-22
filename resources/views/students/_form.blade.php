<form action="{{ isset($student) ? route('students.update', $student) : route('students.store') }}" method="POST">
    @csrf
    @isset($student)
        @method('PUT')
    @endisset

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700" for="name">Full name <span class="text-red-600">*</span></label>
            <input id="name" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" type="text" name="name" value="{{ old('name', $student->name ?? '') }}" maxlength="255" autocomplete="name" required>
            @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700" for="email">Email address <span class="text-red-600">*</span></label>
            <input id="email" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" type="email" name="email" value="{{ old('email', $student->email ?? '') }}" maxlength="255" autocomplete="email" required>
            @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700" for="phone">Phone number <span class="text-red-600">*</span></label>
            <input id="phone" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" type="tel" name="phone" value="{{ old('phone', $student->phone ?? '') }}" maxlength="20" autocomplete="tel" required>
            @error('phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700" for="date_of_birth">Date of birth <span class="text-xs text-gray-400">Optional</span></label>
            <input id="date_of_birth" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" type="date" name="date_of_birth" value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth?->format('Y-m-d') : '') }}" max="{{ now()->subDay()->toDateString() }}">
            @error('date_of_birth')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label class="mb-2 block text-sm font-medium text-gray-700" for="address">Address <span class="text-xs text-gray-400">Optional</span></label>
            <textarea id="address" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" name="address" rows="3" maxlength="500" autocomplete="street-address">{{ old('address', $student->address ?? '') }}</textarea>
            @error('address')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="mt-6 flex flex-col gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-gray-500"><span class="text-red-600">*</span> Required fields</p>
        <div class="flex gap-3">
            <a class="inline-flex items-center justify-center rounded-md border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50" href="{{ isset($student) ? route('students.show', $student) : route('students.index') }}">Cancel</a>
            <button class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700" type="submit">{{ isset($student) ? 'Save changes' : 'Add student' }}</button>
        </div>
    </div>
</form>
