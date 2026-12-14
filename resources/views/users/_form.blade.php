@php
    $inputClass = 'mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm';
    $isEdit = isset($user);
@endphp

@foreach ([['name', 'Full name', 'text'], ['email', 'Email', 'email'], ['employee_id', 'Employee ID (optional)', 'text']] as [$field, $label, $type])
    <div>
        <label for="{{ $field }}" class="block text-sm font-medium">{{ $label }}</label>
        <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $user->{$field} ?? '') }}" class="{{ $inputClass }}" @required($field !== 'employee_id')>
        @error($field)
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
@endforeach

<div>
    <label for="role" class="block text-sm font-medium">Role</label>
    <select id="role" name="role" class="{{ $inputClass }}">
        @foreach ($roles as $role)
            <option value="{{ $role->value }}" @selected(old('role', $user->role->value ?? 'staff') === $role->value)>{{ $role->label() }}</option>
        @endforeach
    </select>
    @error('role')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="password" class="block text-sm font-medium">Password{{ $isEdit ? ' (leave blank to keep current)' : '' }}</label>
    <input id="password" name="password" type="password" autocomplete="new-password" class="{{ $inputClass }}" @required(! $isEdit)>
    @error('password')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="password_confirmation" class="block text-sm font-medium">Confirm password</label>
    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="{{ $inputClass }}" @required(! $isEdit)>
</div>

@if ($isEdit)
    <div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300" @checked(old('is_active', $user->is_active))>
            Account active (inactive users cannot log in)
        </label>
        @error('is_active')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
@endif
