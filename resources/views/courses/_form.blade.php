<form action="{{ isset($course) ? route('courses.update', $course) : route('courses.store') }}" method="POST">
    @csrf
    @isset($course)
        @method('PUT')
    @endisset

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label class="mb-2 block text-sm font-medium text-gray-700" for="name">Course name <span class="text-red-600">*</span></label>
            <input id="name" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" type="text" name="name" value="{{ old('name', $course->name ?? '') }}" maxlength="255" required>
            @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label class="mb-2 block text-sm font-medium text-gray-700" for="description">Description <span class="text-red-600">*</span></label>
            <textarea id="description" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" name="description" rows="4" maxlength="5000" required>{{ old('description', $course->description ?? '') }}</textarea>
            @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700" for="duration">Duration <span class="text-red-600">*</span></label>
            <input id="duration" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" type="number" name="duration" value="{{ old('duration', $course->duration ?? '') }}" min="1" max="520" required>
            @error('duration')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700" for="fee">Course fee <span class="text-red-600">*</span></label>
            <input id="fee" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" type="number" name="fee" value="{{ old('fee', $course->fee ?? '') }}" min="0" max="99999999.99" step="0.01" required>
            @error('fee')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700" for="difficulty">Difficulty <span class="text-red-600">*</span></label>
            <select id="difficulty" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" name="difficulty" required>
                <option value="">Choose a level</option>
                @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
                    <option value="{{ $difficulty }}" @selected(old('difficulty', $course->difficulty ?? '') === $difficulty)>{{ $difficulty }}</option>
                @endforeach
            </select>
            @error('difficulty')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label class="flex items-center justify-between gap-4 rounded-md border border-gray-200 px-3 py-3" for="is_active">
                <span><strong class="block text-sm text-gray-800">Course is active</strong><small class="text-gray-500">Active courses are currently available to students.</small></span>
                <input type="hidden" name="is_active" value="0">
                <input id="is_active" class="h-4 w-4 rounded border-gray-300 text-blue-600" type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $course->is_active ?? true))>
            </label>
            @error('is_active')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="mt-6 flex flex-col gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-gray-500"><span class="text-red-600">*</span> Required fields</p>
        <div class="flex gap-3">
            <a class="inline-flex items-center justify-center rounded-md border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50" href="{{ isset($course) ? route('courses.show', $course) : route('courses.index') }}">Cancel</a>
            <button class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700" type="submit">{{ isset($course) ? 'Save changes' : 'Create course' }}</button>
        </div>
    </div>
</form>
