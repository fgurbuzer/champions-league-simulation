@extends('layouts.app')

@section('content')
    <section class="landing-page">
        <nav class="landing-page--navbar navbar navbar-light bg-light justify-content-between">
            <div class="landing-container">
                <a href="/" class="navbar-brand">
                    <img src="/images/website-logo.webp" width="96">
                </a>
            </div>
        </nav>
        <div class="container">
            <h2>Email Verification</h2>
            <p>Please enter the verification code sent to your email.</p>

            @if(session('message'))
                <div class="alert alert-success">{{ session('message') }}</div>
            @endif

            <form method="POST" action="{{ route('verify.email') }}">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email"  class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                    @error('email')
                    <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Verification Code</label>
                    <input type="text" name="verification_code" class="form-control @error('verification_code') is-invalid @enderror" value="{{ old('verification_code') }}" required>
                    @error('verification_code')
                    <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Verify</button>
            </form>
        </div>
    </section>

@endsection
