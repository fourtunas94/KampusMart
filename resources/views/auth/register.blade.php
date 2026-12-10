@extends('layouts.auth')
@section('title', 'Daftar')

@section('content')
<div class="w-full max-w-xl rounded-3xl border border-white/70 bg-white p-5 shadow-xl sm:p-8">
    @include('auth.partials.register-form')
</div>
@endsection
