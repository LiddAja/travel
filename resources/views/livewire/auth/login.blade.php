<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}; ?>

<div style="
    min-height: 100vh;
    background: #0a0a0a;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 1rem;
    font-family: 'Barlow', 'Segoe UI', sans-serif;
">

    {{-- Fonts & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <div style="width: 100%; max-width: 420px;">

        {{-- BRAND --}}
        <div style="text-align: center; margin-bottom: 2rem;">
            <a href="{{ route('home') }}" style="text-decoration: none;">
                <div style="
                    font-family: 'Barlow Condensed', sans-serif;
                    font-weight: 800;
                    font-size: 2rem;
                    color: #f5f5f5;
                    letter-spacing: 1px;
                    display: inline-flex;
                    align-items: center;
                    gap: .5rem;
                ">
                    <span style="
                        width: 40px; height: 40px;
                        background: rgba(255,107,0,.15);
                        border: 2px solid #FF6B00;
                        border-radius: 8px;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 1.2rem;
                    ">🧭</span>
                    BINTANG <span style="color:#FF6B00;">PELANGI</span>
                </div>
            </a>
            <p style="color: #9a9a9a; font-size: .875rem; margin-top: .5rem;">
                Masuk untuk melanjutkan perjalanan Anda
            </p>
        </div>

        {{-- CARD --}}
        <div style="
            background: #141414;
            border: 1px solid rgba(255,255,255,0.08);
            border-top: 3px solid #FF6B00;
            border-radius: 10px;
            padding: 2rem;
        ">
            <h2 style="
                font-family: 'Barlow Condensed', sans-serif;
                font-weight: 800;
                font-size: 1.5rem;
                color: #f5f5f5;
                margin-bottom: 1.5rem;
            ">MASUK AKUN</h2>

            {{-- Session Status --}}
            <x-auth-session-status class="text-center" :status="session('status')" />

            <form wire:submit="login" style="display: flex; flex-direction: column; gap: 1.1rem;">

                {{-- Email --}}
                <div>
                    <label for="email" style="
                        display: block;
                        font-size: .8rem;
                        font-weight: 700;
                        color: #9a9a9a;
                        margin-bottom: .4rem;
                        text-transform: uppercase;
                        letter-spacing: .5px;
                    ">Email</label>
                    <div style="position: relative;">
                        <span style="
                            position: absolute; left: .75rem; top: 50%;
                            transform: translateY(-50%);
                            color: #FF6B00; font-size: .95rem; pointer-events: none;
                        "><i class="bi bi-envelope"></i></span>
                        <input
                            wire:model="email"
                            id="email"
                            type="email"
                            name="email"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="email@example.com"
                            style="
                                width: 100%;
                                background: #1e1e1e;
                                border: 1px solid rgba(255,255,255,0.1);
                                border-radius: 6px;
                                color: #f5f5f5;
                                padding: .65rem .75rem .65rem 2.2rem;
                                font-size: .95rem;
                                font-family: inherit;
                                outline: none;
                                transition: border-color .2s, box-shadow .2s;
                            "
                            onfocus="this.style.borderColor='#FF6B00';this.style.boxShadow='0 0 0 3px rgba(255,107,0,0.15)'"
                            onblur="this.style.borderColor='rgba(255,255,255,0.1)';this.style.boxShadow='none'"
                        >
                    </div>
                    @error('email')
                        <p style="color: #ef4444; font-size: .78rem; margin-top: .35rem;">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: .4rem;">
                        <label for="password" style="
                            font-size: .8rem;
                            font-weight: 700;
                            color: #9a9a9a;
                            text-transform: uppercase;
                            letter-spacing: .5px;
                        ">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               wire:navigate
                               style="font-size: .78rem; color: #FF6B00; text-decoration: none; font-weight: 600;">
                                Lupa password?
                            </a>
                        @endif
                    </div>
                    <div style="position: relative;">
                        <span style="
                            position: absolute; left: .75rem; top: 50%;
                            transform: translateY(-50%);
                            color: #FF6B00; font-size: .95rem; pointer-events: none;
                        "><i class="bi bi-lock"></i></span>
                        <input
                            wire:model="password"
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Password Anda"
                            style="
                                width: 100%;
                                background: #1e1e1e;
                                border: 1px solid rgba(255,255,255,0.1);
                                border-radius: 6px;
                                color: #f5f5f5;
                                padding: .65rem .75rem .65rem 2.2rem;
                                font-size: .95rem;
                                font-family: inherit;
                                outline: none;
                                transition: border-color .2s, box-shadow .2s;
                            "
                            onfocus="this.style.borderColor='#FF6B00';this.style.boxShadow='0 0 0 3px rgba(255,107,0,0.15)'"
                            onblur="this.style.borderColor='rgba(255,255,255,0.1)';this.style.boxShadow='none'"
                        >
                    </div>
                    @error('password')
                        <p style="color: #ef4444; font-size: .78rem; margin-top: .35rem;">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <label style="
                    display: flex;
                    align-items: center;
                    gap: .6rem;
                    cursor: pointer;
                    font-size: .875rem;
                    color: #9a9a9a;
                    user-select: none;
                ">
                    <input
                        wire:model="remember"
                        type="checkbox"
                        id="remember"
                        style="
                            width: 16px; height: 16px;
                            accent-color: #FF6B00;
                            cursor: pointer;
                            border-radius: 3px;
                        "
                    >
                    Ingat saya di perangkat ini
                </label>

                {{-- Submit --}}
                <button
                    type="submit"
                    style="
                        width: 100%;
                        background: #FF6B00;
                        color: #fff;
                        border: none;
                        border-radius: 6px;
                        padding: .75rem;
                        font-family: 'Barlow Condensed', sans-serif;
                        font-weight: 800;
                        font-size: 1.05rem;
                        letter-spacing: .5px;
                        cursor: pointer;
                        margin-top: .25rem;
                        transition: background .2s;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        gap: .5rem;
                    "
                    onmouseover="this.style.background='#FF8C35'"
                    onmouseout="this.style.background='#FF6B00'"
                >
                    <span wire:loading.remove wire:target="login">
                        <i class="bi bi-box-arrow-in-right"></i> MASUK
                    </span>
                    <span wire:loading wire:target="login">
                        <i class="bi bi-arrow-repeat"></i> Memproses...
                    </span>
                </button>

            </form>
        </div>

        {{-- Register link --}}
        <p style="text-align: center; margin-top: 1.25rem; font-size: .875rem; color: #9a9a9a;">
            Belum punya akun?
            <a href="{{ route('register') }}"
               wire:navigate
               style="color: #FF6B00; font-weight: 600; text-decoration: none;">
                Daftar sekarang
            </a>
        </p>

        {{-- Back to home --}}
        <p style="text-align: center; margin-top: .5rem;">
            <a href="{{ route('home') }}"
               wire:navigate
               style="color: #555; font-size: .8rem; text-decoration: none;">
                <i class="bi bi-arrow-left" style="margin-right: .25rem;"></i>Kembali ke Beranda
            </a>
        </p>

    </div>
</div>