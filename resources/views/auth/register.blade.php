@extends('layouts.app')

@section('title', 'Register - Fitness')

@push('styles')
<style>
    .auth-page{
        min-height: calc(100vh - 160px);
        display:flex;
        align-items:center;
        padding:60px 0;
    }

    .auth-wrapper{
        width:100%;
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:32px;
        align-items:center;
    }

    .auth-left{
        padding-right:20px;
    }

    .auth-left h1{
        font-size:56px;
        line-height:1.15;
        margin-bottom:18px;
    }

    .auth-left p{
        color:rgba(255,255,255,0.72);
        font-size:17px;
        line-height:1.9;
        max-width:540px;
        margin-bottom:24px;
    }

    .auth-feature-list{
        display:grid;
        gap:14px;
    }

    .auth-feature{
        display:flex;
        align-items:center;
        gap:12px;
        color:rgba(255,255,255,0.86);
    }

    .auth-feature i{
        color:#E6533C;
        font-size:18px;
    }

    .auth-card{
        background:#191919;
        border:1px solid rgba(255,255,255,0.07);
        border-radius:28px;
        padding:36px;
        box-shadow:0 20px 50px rgba(0,0,0,0.25);
    }

    .auth-card h2{
        font-size:34px;
        margin-bottom:10px;
    }

    .auth-card p{
        color:rgba(255,255,255,0.68);
        margin-bottom:26px;
    }

    .auth-form-group{
        margin-bottom:18px;
    }

    .auth-form-group label{
        display:block;
        margin-bottom:8px;
        font-size:14px;
        color:rgba(255,255,255,0.86);
    }

    .auth-form-group input{
        width:100%;
        padding:15px 16px;
        border:none;
        outline:none;
        border-radius:14px;
        background:#111111;
        color:#fff;
        border:1px solid rgba(255,255,255,0.07);
    }

    .auth-form-group input.is-invalid{
        border:1px solid #ff4d4f;
    }

    .text-danger{
        color:#ff6b6b;
        font-size:13px;
        margin-top:6px;
        display:block;
    }

    .alert-success{
        background:rgba(40, 167, 69, 0.15);
        border:1px solid rgba(40, 167, 69, 0.35);
        color:#9be7ac;
        padding:12px 14px;
        border-radius:12px;
        margin-bottom:18px;
    }

    .alert-danger{
        background:rgba(255, 77, 79, 0.15);
        border:1px solid rgba(255, 77, 79, 0.35);
        color:#ff9b9b;
        padding:12px 14px;
        border-radius:12px;
        margin-bottom:18px;
    }

    .auth-check{
        display:flex;
        align-items:flex-start;
        gap:10px;
        color:rgba(255,255,255,0.75);
        font-size:14px;
        margin:10px 0 24px;
    }

    .auth-check a{
        color:#E6533C;
    }

    .auth-submit{
        width:100%;
        text-align:center;
    }

    .auth-bottom{
        margin-top:20px;
        text-align:center;
        color:rgba(255,255,255,0.72);
    }

    .auth-bottom a{
        color:#E6533C;
        font-weight:600;
    }

    @media(max-width:992px){
        .auth-wrapper{
            grid-template-columns:1fr;
        }

        .auth-left h1{
            font-size:42px;
        }
    }

    @media(max-width:768px){
        .auth-card{
            padding:26px;
        }

        .auth-left h1{
            font-size:34px;
        }
    }
</style>
@endpush

@section('content')
<section class="auth-page">
    <div class="container">
        <div class="auth-wrapper">
            <div class="auth-left">
                <h1>Create Your Fitness Account Today</h1>
                <p>
                    Join our fitness platform and start your transformation with expert trainers, personalized programs, and a motivating community.
                </p>

                <div class="auth-feature-list">
                    <div class="auth-feature">
                        <i class="fa-solid fa-check"></i>
                        <span>Personalized workout plans</span>
                    </div>
                    <div class="auth-feature">
                        <i class="fa-solid fa-check"></i>
                        <span>Nutrition and body progress support</span>
                    </div>
                    <div class="auth-feature">
                        <i class="fa-solid fa-check"></i>
                        <span>Easy access to classes and memberships</span>
                    </div>
                </div>
            </div>

            <div class="auth-card">
                <h2>Register</h2>
                <p>Create your account and begin your journey.</p>

                @if(session('success'))
                    <div class="alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert-danger">
                        Please fix the errors below.
                    </div>
                @endif

                <form action="{{ url('/register') }}" method="POST">
                    @csrf

                    <div class="auth-form-group">
                        <label for="name">Full Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter your full name"
                            value="{{ old('name') }}"
                            class="@error('name') is-invalid @enderror"
                        >
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="auth-form-group">
                        <label for="email">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            value="{{ old('email') }}"
                            class="@error('email') is-invalid @enderror"
                        >
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="auth-form-group">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Create password"
                            class="@error('password') is-invalid @enderror"
                        >
                        @error('password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="auth-form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Confirm password"
                        >
                    </div>

                    <label class="auth-check">
                        <input type="checkbox" required>
                        <span>I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>.</span>
                    </label>

                    <button type="submit" class="btn-primary auth-submit">Create Account</button>
                </form>

                <div class="auth-bottom">
                    Already have an account?
                    <a href="{{ url('/login') }}">Login</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection