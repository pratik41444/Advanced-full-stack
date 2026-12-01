<form action="{{ isset($course) ? route('courses.update', $course) : route('courses.store') }}" method="POST">
    @csrf
    @isset($course)
        @method('PUT')
    @endisset

    <div class="form-grid">
        <div class="field field-full">
            <label for="name">Course name <span class="required-mark">*</span></label>
            <input id="name" class="input" type="text" name="name" value="{{ old('name', $course->name ?? '') }}" maxlength="255" required>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="field field-full">
            <label for="description">Description <span class="required-mark">*</span></label>
            <textarea id="description" class="input textarea" name="description" rows="4" maxlength="5000" required>{{ old('description', $course->description ?? '') }}</textarea>
            @error('description')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="duration">Duration <span class="required-mark">*</span></label>
            <div class="input-with-suffix"><input id="duration" class="input" type="number" name="duration" value="{{ old('duration', $course->duration ?? '') }}" min="1" max="520" required><span>weeks</span></div>
            @error('duration')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="fee">Course fee <span class="required-mark">*</span></label>
            <div class="input-with-prefix"><span>Rs.</span><input id="fee" class="input" type="number" name="fee" value="{{ old('fee', $course->fee ?? '') }}" min="0" max="99999999.99" step="0.01" required></div>
            @error('fee')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="difficulty">Difficulty <span class="required-mark">*</span></label>
            <select id="difficulty" class="input" name="difficulty" required>
                <option value="">Choose a level</option>
                @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
                    <option value="{{ $difficulty }}" @selected(old('difficulty', $course->difficulty ?? '') === $difficulty)>{{ $difficulty }}</option>
                @endforeach
            </select>
            @error('difficulty')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="field field-full">
            <label class="toggle-row" for="is_active">
                <span><strong>Course is active</strong><small>Active courses are currently available to students.</small></span>
                <input type="hidden" name="is_active" value="0">
                <input id="is_active" class="toggle-input" type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $course->is_active ?? true))>
            </label>
            @error('is_active')<p class="field-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="form-footer">
        <p><span class="required-mark">*</span> Required fields</p>
        <div class="form-actions">
            <a class="button button-quiet" href="{{ isset($course) ? route('courses.show', $course) : route('courses.index') }}">Cancel</a>
            <button class="button button-primary" type="submit">{{ isset($course) ? 'Save changes' : 'Create course' }}</button>
        </div>
    </div>
</form>
