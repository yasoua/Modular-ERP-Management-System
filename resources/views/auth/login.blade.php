@extends('layout.master2')

@section('content')
    <div class="page-content d-flex align-items-center justify-content-center">

        <div class="row  mx-0 auth-page">
            <div class="col-12 mx-auto">
                <div class="card">
                    <div class="row">
                        <div class="col-md-4 pe-md-0">

                            </div>
                        </div>
                        <div class="col-md-12 ps-md-0">
                            <div class="auth-form-wrapper px-4 py-5 ">
                                {{--<div class="d-flex justify-content-center ">
                                    <img src="{{ asset('assets/images/chur.PNG') }}" srcset="{{ asset('assets/images/churc.PNG') }} 4x">
                                </div>--}}
                                <p class="fw-bolder fs-4 mb-0 d-flex justify-content-center   text-black">وزارة التربية</p>
                                <p class="fw-bolder fs-4 d-flex justify-content-center mt-0 mb-6  text-black">مديرية تربية الحمدانية</p>
                                {{--                                <div class="d-flex justify-content-center">{{ __('تسجيل الدخول') }}</div>--}}
                                <form class="forms-sample text-end" method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="mb-3 px-3">
                                        <label for="userEmail" class="form-label">البريد الالكتروني</label>
                                        <input id="email" type="email" class="form-control text-end @error('email') is-invalid @enderror" id="userEmail" placeholder="يرجى ادخال البريد الابلكتروني"  name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                        @error('email')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>يرجى ادخال بريد الكتروني صالح</strong>
                                    </span>
                                        @enderror

                                    </div>
                                    <div class="mb-3 px-3">
                                        <label for="userPassword" class="form-label">كلمة المرور</label>
                                        <input type="password" class="form-control text-end @error('password') is-invalid @enderror" id="Password" placeholder="يرجى ادخال كلمة السر" name="password" required autocomplete="current-password">
                                        @error('password')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>يرجى ادخال كلمة المرور الصحيحة</strong>
                                        </span>
                                        @enderror
                                    </div>

                                    {{--<div class="row mb-3">
                                        <div class="col-md-6 offset-md-4">
                                            <div class="form-check">
                                                <label class="form-check-label" for="remember">
                                                    {{ __('تذكر في المرة القادمة') }}
                                                </label>
                                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                            </div>
                                        </div>
                                    </div>--}}

                                    <div class="d-flex justify-content-center">
{{--
                                            <div class="col-md-8 offset-md-4">
--}}
                                                <button type="submit" class="btn btn-primary">
                                                    {{ __('تسجيل الدخول') }}
                                                </button>
                                               {{-- @if (Route::has('password.request'))
                                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                                        {{ __('Forgot Your Password?') }}
                                                    </a>
                                                @endif--}}
{{--
                                            </div>
--}}
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

{{--
    <div class="container mt-7">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">

                    <div >{{ __('تسجيل الدخول') }}</div>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>
                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
--}}
@endsection
