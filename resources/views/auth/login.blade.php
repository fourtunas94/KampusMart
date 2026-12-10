@extends('layouts.auth')
@section('title', 'Masuk')

@section('content')
<div class="w-full max-w-xl rounded-3xl border border-white/70 bg-white p-5 shadow-xl sm:p-8">
    @include('auth.partials.login-form')
</div>
@endsection
