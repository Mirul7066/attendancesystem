<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('user'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var User $editedUser */
        $editedUser = $this->route('user');
        $isEditingSelf = $editedUser->is($this->user());

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($editedUser)],
            'employee_id' => ['nullable', 'string', 'max:50', Rule::unique(User::class)->ignore($editedUser)],
            'role' => [
                'required',
                Rule::in(StoreUserRequest::assignableRoles($this->user())),
                Rule::prohibitedIf($isEditingSelf && $this->input('role') !== $editedUser->role->value),
            ],
            'is_active' => [
                'boolean',
                Rule::prohibitedIf($isEditingSelf && ! $this->boolean('is_active')),
            ],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'role.prohibited' => 'You cannot change your own role.',
            'is_active.prohibited' => 'You cannot deactivate your own account.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }
}
