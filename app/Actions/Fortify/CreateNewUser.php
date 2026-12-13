<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'full_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'max:255', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => $this->passwordRules(),
            'password_confirmation' => ['required', 'string', 'same:password'],
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature()
                ? ['required', 'accepted']
                : [],
        ], [
            'username.alpha_dash' => 'The username may only contain letters, numbers, dashes and underscores.',
            'password_confirmation.same' => 'The password confirmation does not match.',
            'terms.accepted' => 'You must accept the Terms of Service and Privacy Policy.',
        ])->validate();

        // Public sign-ups are always customers; staff accounts are created by an admin.
        return User::create([
            'full_name' => $input['full_name'],
            'username' => $input['username'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'role' => User::ROLE_CUSTOMER,
        ]);
    }
}
