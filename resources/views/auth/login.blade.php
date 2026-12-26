@extends('layouts.guest')

@section('title', 'Sign In')

@section('content')
<div class="grid lg:grid-cols-12 rounded-3xl overflow-hidden shadow-2xl border border-white/10 bg-white">
    <!-- Left Branding Panel -->
    <div class="lg:col-span-5 bg-gradient-to-br from-indigo-600 via-indigo-700 to-slate-900 text-white p-8 sm:p-10 flex flex-col justify-between">
        <div>
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 backdrop-blur border border-white/20">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                    </svg>
                </div>
                <div>
                    <div class="text-xl font-bold tracking-tight">Olasync SMS</div>
                    <div class="text-xs text-indigo-200">Student Management System</div>
                </div>
            </div>

            <h2 class="mt-10 text-2xl sm:text-3xl font-bold leading-snug">
                Smart campus administration, attendance &amp; academics.
            </h2>
            <p class="mt-3 text-sm text-indigo-100/85 leading-relaxed">
                Manage student profiles, daily attendance sheets, exam marks, printable report cards, and fee invoicing across dedicated role dashboards.
            </p>

            <ul class="mt-8 space-y-3 text-sm text-indigo-100">
                <li class="flex items-center gap-2.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    Student registration &amp; detailed academic profiles
                </li>
                <li class="flex items-center gap-2.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    One-click bulk attendance &amp; monthly matrix reports
                </li>
                <li class="flex items-center gap-2.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    Automated grading, GPA &amp; printable transcripts
                </li>
                <li class="flex items-center gap-2.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    Fee structures, partial payments &amp; receipts
                </li>
            </ul>
        </div>

        <div class="mt-10 pt-6 border-t border-white/15 text-xs text-indigo-200/80">
            Academic Session 2026–2027 &bull; Powered by Laravel 12
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Sign in to your account</h1>
            <p class="mt-1 text-sm text-slate-500">Enter your credentials or pick a demo role below to explore.</p>
        </div>

        @if(session('success'))
            <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="mt-6 space-y-5">
            @csrf
            <div>
                <label for="email" class="form-label">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="you@olasync.edu" class="form-input py-2.5">
            </div>

            <div>
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password" required placeholder="••••••••" class="form-input py-2.5">
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    Remember me
                </label>
                <a href="{{ route('register') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">New student? Register</a>
            </div>

            <button type="submit" class="btn-primary w-full py-2.5 text-base">Sign In</button>
        </form>

        <!-- Quick Demo Accounts -->
        <div class="mt-8 pt-6 border-t border-slate-200">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Quick Demo Sign-In (Password: <code class="text-slate-700">password</code>)</div>
            <div class="grid sm:grid-cols-3 gap-2.5">
                <button type="button" onclick="fillDemo('admin@olasync.edu')" class="rounded-xl border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 p-3 text-left transition">
                    <div class="text-xs font-bold text-indigo-700">Admin</div>
                    <div class="text-[11px] text-indigo-600/80 truncate">admin@olasync.edu</div>
                </button>
                <button type="button" onclick="fillDemo('teacher@olasync.edu')" class="rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 p-3 text-left transition">
                    <div class="text-xs font-bold text-emerald-700">Teacher</div>
                    <div class="text-[11px] text-emerald-600/80 truncate">teacher@olasync.edu</div>
                </button>
                <button type="button" onclick="fillDemo('student@olasync.edu')" class="rounded-xl border border-sky-200 bg-sky-50 hover:bg-sky-100 p-3 text-left transition">
                    <div class="text-xs font-bold text-sky-700">Student</div>
                    <div class="text-[11px] text-sky-600/80 truncate">student@olasync.edu</div>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fillDemo(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }
</script>
@endpush
