@extends('layouts.public')
@section('title', 'ABC Apartement • Lupa Password')
@section('nav_subtitle', 'Reset Password')

@section('nav_mobile')
  <div class="grid gap-2 text-sm font-semibold text-slate-700">
    <a class="px-3 py-2 rounded-xl hover:bg-slate-100" href="{{ route('public.beranda') }}">Beranda</a>
    <a class="px-3 py-2 rounded-xl hover:bg-slate-100" href="{{ route('public.buat') }}">Buat Pengaduan</a>
  </div>
@endsection

@section('content')
<main class="page-pad">
  <div class="mx-auto max-w-[900px] px-4 sm:px-6 lg:px-10 py-10">
    <div class="rounded-[34px] border border-slate-200 bg-white shadow-sm p-6 sm:p-8">
      <div class="text-center">
        <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900">Lupa Password</h1>
        <p class="mt-1 text-slate-600">
          Masukkan email admin. Kami akan kirim link reset password ke email tersebut.
        </p>
      </div>

      @if (session('status'))
        <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
          {{ session('status') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
          {{ $errors->first() }}
        </div>
      @endif

      <div class="mt-8 max-w-[520px] mx-auto">
        <div class="rounded-3xl border border-slate-200 bg-white p-6">
          <form method="POST" action="{{ route('password.email') }}" class="grid gap-4">
            @csrf

            <div>
              <label class="text-sm text-slate-700">Email</label>
              <input
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3.5 outline-none focus:ring-2 focus:ring-sky-200"
                placeholder="admin@abcproperti.id"
              />
              @error('email')
                <div class="mt-2 text-xs text-rose-600">{{ $message }}</div>
              @enderror
            </div>

            <button type="submit"
              class="w-full px-5 py-4 rounded-2xl bg-sky-600 hover:bg-sky-700 text-white font-semibold shadow-sm">
              Kirim Link Reset
            </button>

            <div class="text-center text-sm text-slate-600">
              <a href="{{ route('login') }}" class="text-sky-700 hover:underline font-semibold">
                Kembali ke Login
              </a>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</main>
@endsection
