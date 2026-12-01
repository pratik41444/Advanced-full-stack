<form action="{{ isset($student) ? route('students.update', $student) : route('students.store') }}" method="POST">
    @csrf
    @isset($student)
        @method('PUT')
    @endisset

    <div class="form-grid">
        <div class="field">
            <label for="name">Full name <span class="required-mark">*</span></label>
            <input id="name" class="input" type="text" name="name" value="{{ old('name', $student->name ?? '') }}" maxlength="255" autocomplete="name" required>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="email">Email address <span class="required-mark">*</span></label>
            <input id="email" class="input" type="email" name="email" value="{{ old('email', $student->email ?? '') }}" maxlength="255" autocomplete="email" required>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="phone">Phone number <span class="required-mark">*</span></label>
            <input id="phone" class="input" type="tel" name="phone" value="{{ old('phone', $student->phone ?? '') }}" maxlength="20" autocomplete="tel" required>
            @error('phone')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="date_of_birth">Date of birth <span class="optional-mark">Optional</span></label>
            <input id="date_of_birth" class="input" type="date" name="date_of_birth" value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth?->format('Y-m-d') : '') }}" max="{{ now()->subDay()->toDateString() }}">
            @error('date_of_birth')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="field field-full">
            <label for="address">Address <span class="optional-mark">Optional</span></label>
            <textarea id="address" class="input textarea" name="address" rows="3" maxlength="500" autocomplete="street-address">{{ old('address', $student->address ?? '') }}</textarea>
            @error('address')<p class="field-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="form-footer">
        <p><span class="required-mark">*</span> Required fields</p>
        <div class="form-actions">
            <a class="button button-quiet" href="{{ isset($student) ? route('students.show', $student) : route('students.index') }}">Cancel</a>
            <button class="button button-primary" type="submit">{{ isset($student) ? 'Save changes' : 'Add student' }}</button>
        </div>
    </div>
</form>
