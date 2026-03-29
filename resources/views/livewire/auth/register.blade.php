<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register(): void
    {
        $validated = $this->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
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

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <div style="width: 100%; max-width: 440px;">

        {{-- LOGO / BRAND --}}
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
                    BINTANG <span style="color: #FF6B00;">PELANGI</span>
                </div>
            </a>
            <p style="color: #9a9a9a; font-size: .875rem; margin-top: .5rem;">
                Buat akun baru untuk mulai pesan tiket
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
            ">Daftar Akun</h2>

            {{-- Session Status --}}
            <x-auth-session-status class="text-center" :status="session('status')" />

            <form wire:submit="register" style="display: flex; flex-direction: column; gap: 1.1rem;">

                {{-- Name --}}
                <div>
                    <label for="name" style="
                        display: block;
                        font-size: .8rem;
                        font-weight: 600;
                        color: #9a9a9a;
                        margin-bottom: .4rem;
                        text-transform: uppercase;
                        letter-spacing: .5px;
                    ">Nama Lengkap</label>
                    <div style="position: relative;">
                        <span style="
                            position: absolute; left: .75rem; top: 50%; transform: translateY(-50%);
                            color: #FF6B00; font-size: .95rem; pointer-events: none;
                        "><i class="bi bi-person"></i></span>
                        <input
                            wire:model="name"
                            id="name"
                            type="text"
                            name="name"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Nama lengkap Anda"
                            style="
                                width: 100%;
                                background: #1e1e1e;
                                border: 1px solid rgba(255,255,255,0.1);
                                border-radius: 6px;
                                color: #f5f5f5;
                                padding: .65rem .75rem .65rem 2.2rem;
                                font-size: .95rem;
                                outline: none;
                                transition: border-color .2s, box-shadow .2s;
                            "
                            onfocus="this.style.borderColor='#FF6B00';this.style.boxShadow='0 0 0 3px rgba(255,107,0,0.15)'"
                            onblur="this.style.borderColor='rgba(255,255,255,0.1)';this.style.boxShadow='none'"
                        >
                    </div>
                    @error('name')
                        <p style="color: #ef4444; font-size: .78rem; margin-top: .3rem;">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" style="
                        display: block;
                        font-size: .8rem;
                        font-weight: 600;
                        color: #9a9a9a;
                        margin-bottom: .4rem;
                        text-transform: uppercase;
                        letter-spacing: .5px;
                    ">Email</label>
                    <div style="position: relative;">
                        <span style="
                            position: absolute; left: .75rem; top: 50%; transform: translateY(-50%);
                            color: #FF6B00; font-size: .95rem; pointer-events: none;
                        "><i class="bi bi-envelope"></i></span>
                        <input
                            wire:model="email"
                            id="email"
                            type="email"
                            name="email"
                            required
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
                                outline: none;
                                transition: border-color .2s, box-shadow .2s;
                            "
                            onfocus="this.style.borderColor='#FF6B00';this.style.boxShadow='0 0 0 3px rgba(255,107,0,0.15)'"
                            onblur="this.style.borderColor='rgba(255,255,255,0.1)';this.style.boxShadow='none'"
                        >
                    </div>
                    @error('email')
                        <p style="color: #ef4444; font-size: .78rem; margin-top: .3rem;">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" style="
                        display: block;
                        font-size: .8rem;
                        font-weight: 600;
                        color: #9a9a9a;
                        margin-bottom: .4rem;
                        text-transform: uppercase;
                        letter-spacing: .5px;
                    ">Password</label>
                    <div style="position: relative;">
                        <span style="
                            position: absolute; left: .75rem; top: 50%; transform: translateY(-50%);
                            color: #FF6B00; font-size: .95rem; pointer-events: none;
                        "><i class="bi bi-lock"></i></span>
                        <input
                            wire:model="password"
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Buat password"
                            style="
                                width: 100%;
                                background: #1e1e1e;
                                border: 1px solid rgba(255,255,255,0.1);
                                border-radius: 6px;
                                color: #f5f5f5;
                                padding: .65rem .75rem .65rem 2.2rem;
                                font-size: .95rem;
                                outline: none;
                                transition: border-color .2s, box-shadow .2s;
                            "
                            onfocus="this.style.borderColor='#FF6B00';this.style.boxShadow='0 0 0 3px rgba(255,107,0,0.15)'"
                            onblur="this.style.borderColor='rgba(255,255,255,0.1)';this.style.boxShadow='none'"
                        >
                    </div>
                    @error('password')
                        <p style="color: #ef4444; font-size: .78rem; margin-top: .3rem;">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label for="password_confirmation" style="
                        display: block;
                        font-size: .8rem;
                        font-weight: 600;
                        color: #9a9a9a;
                        margin-bottom: .4rem;
                        text-transform: uppercase;
                        letter-spacing: .5px;
                    ">Konfirmasi Password</label>
                    <div style="position: relative;">
                        <span style="
                            position: absolute; left: .75rem; top: 50%; transform: translateY(-50%);
                            color: #FF6B00; font-size: .95rem; pointer-events: none;
                        "><i class="bi bi-lock-fill"></i></span>
                        <input
                            wire:model="password_confirmation"
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi password"
                            style="
                                width: 100%;
                                background: #1e1e1e;
                                border: 1px solid rgba(255,255,255,0.1);
                                border-radius: 6px;
                                color: #f5f5f5;
                                padding: .65rem .75rem .65rem 2.2rem;
                                font-size: .95rem;
                                outline: none;
                                transition: border-color .2s, box-shadow .2s;
                            "
                            onfocus="this.style.borderColor='#FF6B00';this.style.boxShadow='0 0 0 3px rgba(255,107,0,0.15)'"
                            onblur="this.style.borderColor='rgba(255,255,255,0.1)';this.style.boxShadow='none'"
                        >
                    </div>
                    @error('password_confirmation')
                        <p style="color: #ef4444; font-size: .78rem; margin-top: .3rem;">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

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
                        margin-top: .5rem;
                        transition: background .2s;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        gap: .5rem;
                    "
                    onmouseover="this.style.background='#FF8C35'"
                    onmouseout="this.style.background='#FF6B00'"
                >
                    <span wire:loading.remove wire:target="register">
                        <i class="bi bi-person-plus-fill"></i> BUAT AKUN
                    </span>
                    <span wire:loading wire:target="register">
                        <i class="bi bi-arrow-repeat"></i> Memproses...
                    </span>
                </button>

            </form>
        </div>

        {{-- Login Link --}}
        <p style="text-align: center; margin-top: 1.25rem; font-size: .875rem; color: #9a9a9a;">
            Sudah punya akun?
            <a href="{{ route('login') }}"
               style="color: #FF6B00; font-weight: 600; text-decoration: none;"
               wire:navigate>
                Masuk di sini
            </a>
        </p>

        {{-- Back to home --}}
        <p style="text-align: center; margin-top: .5rem;">
            <a href="{{ route('home') }}"
               style="color: #666; font-size: .8rem; text-decoration: none;"
               wire:navigate>
                <i class="bi bi-arrow-left" style="margin-right: .25rem;"></i>Kembali ke Beranda
            </a>
        </p>

    </div>
</div>