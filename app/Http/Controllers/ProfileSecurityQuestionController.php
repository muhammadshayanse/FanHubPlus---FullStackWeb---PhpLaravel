<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProfileSecurityQuestionController extends Controller
{
    private const KEYS = ['pet_name', 'favorite_teacher', 'first_school', 'childhood_friend', 'birth_city'];

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $rules = [
            'security_question_1' => ['required', 'string', 'in:'.implode(',', self::KEYS), 'different:security_question_2'],
            'security_answer_1' => ['required', 'string', 'max:255'],
            'security_question_2' => ['required', 'string', 'in:'.implode(',', self::KEYS)],
            'security_answer_2' => ['required', 'string', 'max:255'],
        ];

        if ($user->password !== null) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        $validated = $request->validateWithBag('securityQuestions', $rules, [
            'current_password.current_password' => 'The current password is incorrect.',
            'security_question_1.different' => 'Choose two different recovery questions.',
        ]);

        try {
            DB::transaction(function () use ($user, $validated): void {
                $user->securityQuestions()->delete();

                foreach ([1, 2] as $index) {
                    $user->securityQuestions()->create([
                        'question_key' => $validated["security_question_{$index}"],
                        'answer_hash' => Hash::make(Str::lower(trim($validated["security_answer_{$index}"]))),
                    ]);
                }
            });
        } catch (\Throwable $exception) {
            report($exception);
            return back()->withErrors([
                'security_questions' => 'Recovery options could not be saved. Please try again.',
            ], 'securityQuestions');
        }

        return back()->with('status', 'recovery-options-updated');
    }
}
