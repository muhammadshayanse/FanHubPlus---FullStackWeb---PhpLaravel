<header class="fh-profile-card__heading">
    <span class="fh-profile-card__icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3 5 6v5c0 4.5 2.9 8.1 7 10 4.1-1.9 7-5.5 7-10V6l-7-3Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-3-3v6"/></svg></span>
    <div><h2 id="recovery-options-title">Recovery options</h2><p class="fh-profile-card__intro">Set two private questions to recover a forgotten password, email address, or mobile number. Answers are stored securely and never shown again.</p></div>
</header>

@if (session('status') === 'recovery-options-updated')
    <div class="fh-profile-status" role="status" aria-live="polite">Recovery questions saved successfully.</div>
@endif
@if ($errors->securityQuestions->has('security_questions'))
    <p class="fh-profile-error" role="alert">{{ $errors->securityQuestions->first('security_questions') }}</p>
@endif
@if ($hasRecoveryQuestions)
    <p class="fh-profile-help mb-4">Two recovery questions are set. To replace them, choose two new questions and answers below.</p>
@else
    <p class="fh-profile-help mb-4">No recovery questions are set. Add two now to enable password and account detail recovery.</p>
@endif

<form method="post" action="{{ route('profile.recovery-options.update') }}" class="space-y-4">
    @csrf
    @method('put')

    @if ($user->password !== null)
        <div class="fh-profile-field">
            <label for="recovery-current-password" class="fh-profile-label">Current password</label>
            <input id="recovery-current-password" name="current_password" type="password" class="fh-profile-input" autocomplete="current-password" required>
            @if ($errors->securityQuestions->has('current_password'))<p class="fh-profile-error" role="alert">{{ $errors->securityQuestions->first('current_password') }}</p>@endif
        </div>
    @endif

    @foreach ([1, 2] as $index)
        <div class="fh-profile-grid">
            <div class="fh-profile-field">
                <label for="security_question_{{ $index }}" class="fh-profile-label">Recovery question {{ $index }}</label>
                <select id="security_question_{{ $index }}" name="security_question_{{ $index }}" class="fh-profile-input" required>
                    <option value="">Choose a question</option>
                    @foreach ($securityQuestionOptions as $key => $label)
                        <option value="{{ $key }}" @selected(old("security_question_{$index}", $savedSecurityQuestions[$index - 1] ?? null) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @if ($errors->securityQuestions->has("security_question_{$index}"))<p class="fh-profile-error" role="alert">{{ $errors->securityQuestions->first("security_question_{$index}") }}</p>@endif
            </div>
            <div class="fh-profile-field">
                <label for="security_answer_{{ $index }}" class="fh-profile-label">Answer {{ $index }}</label>
                <input id="security_answer_{{ $index }}" name="security_answer_{{ $index }}" type="password" class="fh-profile-input" autocomplete="off" required maxlength="255" placeholder="Enter a new answer">
                @if ($errors->securityQuestions->has("security_answer_{$index}"))<p class="fh-profile-error" role="alert">{{ $errors->securityQuestions->first("security_answer_{$index}") }}</p>@endif
            </div>
        </div>
    @endforeach

    <p class="fh-profile-help">Choose answers you can remember. Answers are matched without case or leading or trailing spaces.</p>
    <div class="fh-profile-actions"><button type="submit" class="fh-profile-button">Save recovery options</button></div>
</form>
