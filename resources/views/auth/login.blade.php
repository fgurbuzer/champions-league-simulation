@extends('layouts.login')

@section('content')

    <section class="landing-page">
        <nav class="landing-page--navbar navbar navbar-light bg-light justify-content-between">
            <div class="landing-container">
                <a href="/" class="navbar-brand">
                    <img src="/images/website-logo.svg" width="96">
                </a>
            </div>
        </nav>
        <login-item></login-item>
    </section>



 {{--  <div class="container">

        <div class="row ">

            <div class="col-12 bg-white">
                <form method="POST" class="mt-5" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email" class="col-form-label text-md-right">{{ __('E-mail address*') }}</label>

                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                        @error('email')
                        <span class="invalid-feedback" role="alert">
                                     <strong>{{ $message }}</strong>
                                </span>
                        @enderror

                    </div>

                    <div class="form-group">
                        <label for="password" class="col-form-label text-md-right">{{ __('Password*') }}</label>

                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                        @error('password')
                        <span class="invalid-feedback" role="alert">
                                     <strong>{{ $message }}</strong>
                                </span>
                        @enderror

                    </div>



                    <div class="form-group mb-0 action-cont">
                        <div class="row">
                            <div class="col-6 d-flex align-items-center">
                                <v-btn depressed dark type="submit" color="blue">
                                    {{ __('Sign in') }}
                                </v-btn>
                            </div>
                            <div class="col-6 d-flex align-items-center justify-content-between">

                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> {{ __('Remember Me') }}
                                    </label>
                                </div>

                            </div>

                        </div>
                        <div class="row action-second-cont">
                            <div class="col-12">
                                @if (Route::has('password.request'))
                                    <v-btn plain class="text-capitalize" href="{{ route('password.request') }}">
                                        {{ __('Forgotten Password?') }}
                                    </v-btn>
                                @endif
                            </div>

                        </div>
                        <div class="row action-second-cont">
                            <div class="col-12">
                                <v-btn plain color="info" class="text-capitalize" href="/selfregister">
                                    Don't have an account? Register!
                                </v-btn>
                            </div>

                        </div>




                    </div>

                </form>
            </div>


        </div>


    </div>--}}
@endsection




