<?php

namespace App\Livewire\Auth;

use App\Services\AuditService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    protected array $rules = [
        'email' => 'required|email|max:160',
        'password' => 'required|string|max:160',
    ];

    public function login(AuditService $audit)
    {
        $this->validate();

        $throttleKey = Str::transliterate(Str::lower(trim($this->email)) . '|' . request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $audit->log('auth.rate_limited', 'auth', 'login_blocked', null, null, ['email' => $this->email, 'retry_after' => $seconds]);

            throw ValidationException::withMessages([
                'email' => "Muitas tentativas de acesso. Aguarde {$seconds} segundos e tente novamente.",
            ]);
        }

        if (!Auth::attempt(['email' => trim($this->email), 'password' => $this->password, 'active' => true], $this->remember)) {
            RateLimiter::hit($throttleKey, 60);
            $audit->log('auth.failed', 'auth', 'login_failed', null, null, ['email' => $this->email]);

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $user = Auth::user();
        if (!$user || !$user->isActiveAccount()) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => 'Esta conta está suspensa ou desativada.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $user->update(['last_login_at' => now()]);
        $audit->log('auth.login', 'auth', 'login_success', $user, null, ['email' => $user->email], $user->id, null, $user);

        session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function render()
    {
        return view('livewire.auth.login')->layout('layouts.guest');
    }
}
