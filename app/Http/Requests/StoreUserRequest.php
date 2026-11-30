<?php

namespace App\Http\Requests;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', User::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)],
            'employee_id' => ['nullable', 'string', 'max:50', Rule::unique(User::class)],
            'role' => ['required', Rule::in(self::assignableRoles($this->user()))],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }

    /**
     * Get the role values the given user may assign. HR may only assign the staff role.
     *
     * @return list<string>
     */
    public static function assignableRoles(User $user): array
    {
        return $user->isAdmin()
            ? array_column(Role::cases(), 'value')
            : [Role::Staff->value];
    }
}
