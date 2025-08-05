@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>📧 Verify Your Email Address</h2>
    @if (session('message'))
        <div class="alert alert-success mt-3">{{ session('message') }}</div>
    @endif

    <p class="mt-4">Before continuing, please check your email for a verification link.</p>
    <p>If you didn’t receive it, click the button below:</p>

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button class="btn btn-primary">🔁 Resend Verification Email</button>
    </form>
</div>
@endsection
