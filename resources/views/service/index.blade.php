@extends('layouts.app')

@section('title', 'Services - Fitness')

@push('styles')
<style>
    .service-page{
        padding-bottom: 60px;
    }

    .service-hero{
        padding: 70px 0 80px;
    }

    .hero{
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        align-items: center;
    }

    .hero-text h1{
        font-size: 60px;
        line-height: 1.2;
        margin-bottom: 20px;
    }

    .hero-text p{
        color: rgba(255,255,255,0.7);
        font-size: 17px;
        line-height: 1.8;
        margin-bottom: 28px;
    }

    .hero-btns{
        display: flex;
        gap: 18px;
        flex-wrap: wrap;
    }

    .hero-image{
        position: relative;
    }

    .hero-image img{
        width: 100%;
        max-width: 480px;
        display: block;
        margin-left: auto;
        border-radius: 22px;
    }

    .floating-card{
        position: absolute;
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 16px;
        padding: 18px 20px;
        color: #fff;
    }

    .floating-card h3{
        font-size: 28px;
        margin-bottom: 5px;
    }

    .floating-card p{
        color: rgba(255,255,255,0.7);
        font-size: 14px;
        margin: 0;
    }

    .card-one{
        top: 20px;
        right: -20px;
    }

    .card-two{
        bottom: 20px;
        left: 20px;
    }

    .section{
        padding: 90px 0;
    }

    .section-title{
        text-align: center;
        margin-bottom: 16px;
        font-size: 42px;
        font-weight: 800;
    }

    .section-subtitle{
        text-align: center;
        color: rgba(255,255,255,0.7);
        max-width: 700px;
        margin: 0 auto 50px;
        line-height: 1.8;
    }

    .service-grid{
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 26px;
    }

    .service-card{
        background: #1b1b1b;
        border-radius: 22px;
        padding: 30px 24px;
        transition: 0.3s;
        border: 1px solid rgba(255,255,255,0.06);
    }

    .service-card:hover{
        transform: translateY(-8px);
        border-color: rgba(230, 83, 60, 0.5);
    }

    .service-icon{
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: rgba(230, 83, 60, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #E6533C;
        font-size: 28px;
        margin-bottom: 22px;
    }

    .service-card h3{
        font-size: 24px;
        margin-bottom: 14px;
    }

    .service-card p{
        color: rgba(255,255,255,0.68);
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .service-card a{
        color: #E6533C;
        font-weight: 700;
    }

    .plan-area{
        background: #181818;
        border-radius: 28px;
        padding-left: 25px;
        padding-right: 25px;
    }

    .plan-grid{
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 26px;
    }

    .plan-card{
        background: #111111;
        border-radius: 22px;
        padding: 35px 28px;
        border: 1px solid rgba(255,255,255,0.06);
    }

    .plan-card.popular{
        border: 1px solid #E6533C;
        transform: scale(1.03);
    }

    .plan-badge{
        display: inline-block;
        background: #E6533C;
        color: #fff;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 13px;
        margin-bottom: 16px;
    }

    .plan-card h3{
        font-size: 26px;
        margin-bottom: 10px;
    }

    .price{
        font-size: 42px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .price span{
        font-size: 16px;
        color: rgba(255,255,255,0.6);
        font-weight: 400;
    }

    .plan-card ul{
        margin-bottom: 28px;
        padding-left: 0;
        list-style: none;
    }

    .plan-card ul li{
        color: rgba(255,255,255,0.75);
        margin-bottom: 12px;
    }

    .plan-card ul li i{
        color: #E6533C;
        margin-right: 10px;
    }

    .stats-grid{
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }

    .stat-box{
        background: #1b1b1b;
        padding: 30px 20px;
        text-align: center;
        border-radius: 18px;
    }

    .stat-box h2{
        font-size: 38px;
        color: #E6533C;
        margin-bottom: 8px;
    }

    .stat-box p{
        color: rgba(255,255,255,0.7);
        margin: 0;
    }

    .cta-box{
        background: linear-gradient(90deg, #E6533C, #ff7a59);
        border-radius: 28px;
        padding: 55px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .cta-box h2{
        font-size: 40px;
        margin-bottom: 12px;
    }

    .cta-box p{
        max-width: 620px;
        line-height: 1.8;
        color: rgba(255,255,255,0.9);
        margin: 0;
    }

    .cta-box .btn-outline{
        border-color: rgba(255,255,255,0.6);
    }

    @media screen and (max-width: 992px){
        .hero,
        .service-grid,
        .plan-grid,
        .stats-grid{
            grid-template-columns: 1fr 1fr;
        }

        .hero-text h1{
            font-size: 46px;
        }
    }

    @media screen and (max-width: 768px){
        .hero,
        .service-grid,
        .plan-grid,
        .stats-grid{
            grid-template-columns: 1fr;
        }

        .hero-text h1{
            font-size: 38px;
        }

        .section-title{
            font-size: 34px;
        }

        .cta-box h2{
            font-size: 30px;
        }

        .card-one,
        .card-two{
            position: static;
            margin-top: 16px;
        }

        .hero-image img{
            margin: auto;
        }
    }
</style>
@endpush

@section('content')
<div class="service-page">
    <section class="service-hero">
        <div class="container">
            <div class="hero">
                <div class="hero-text">
                    <h1>Professional Fitness Services For Your Best Body</h1>
                    <p>
                        Transform your health with our personalized training programs, expert coaching, group workouts, and body improvement plans designed for every fitness level.
                    </p>

                    <div class="hero-btns">
                        <a href="#" class="btn-primary">Start Training</a>
                        <a href="{{ url('/') }}" class="btn-secondary">Back To Home</a>
                    </div>
                </div>

                <div class="hero-image">
                    <img src="{{ asset('images/trainer1.png') }}" alt="Trainer">

                    <div class="floating-card card-one">
                        <h3>120+</h3>
                        <p>Expert Trainers</p>
                    </div>

                    <div class="floating-card card-two">
                        <h3>2K+</h3>
                        <p>Active Members</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="section-title">Our Best Services</h2>
            <p class="section-subtitle">
                Explore our premium fitness services designed to help you build strength, lose fat, improve flexibility, and stay motivated every day.
            </p>

            <div class="service-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-dumbbell"></i>
                    </div>
                    <h3>Personal Training</h3>
                    <p>
                        Get one-on-one coaching with a certified trainer who will build a custom workout routine just for your body and goals.
                    </p>
                    <a href="#">Learn More</a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <h3>Cardio Program</h3>
                    <p>
                        Improve stamina, burn calories, and keep your heart healthy with our guided cardio and endurance-focused sessions.
                    </p>
                    <a href="#">Learn More</a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-apple-whole"></i>
                    </div>
                    <h3>Nutrition Plan</h3>
                    <p>
                        Follow smart meal strategies and custom diet plans that support muscle gain, fat loss, and better daily energy.
                    </p>
                    <a href="#">Learn More</a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-people-group"></i>
                    </div>
                    <h3>Group Classes</h3>
                    <p>
                        Stay motivated with energetic group workouts including HIIT, yoga, strength training, and body conditioning.
                    </p>
                    <a href="#">Learn More</a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-weight-scale"></i>
                    </div>
                    <h3>Weight Loss Program</h3>
                    <p>
                        Burn fat effectively through planned exercises, weekly progress tracking, and expert support from our coaches.
                    </p>
                    <a href="#">Learn More</a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-person-running"></i>
                    </div>
                    <h3>Body Building</h3>
                    <p>
                        Build muscle mass and increase strength with progressive training systems, recovery guidance, and performance tips.
                    </p>
                    <a href="#">Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container plan-area">
            <h2 class="section-title">Membership Plans</h2>
            <p class="section-subtitle">
                Choose the package that fits your routine and start building a stronger, healthier lifestyle today.
            </p>

            <div class="plan-grid">
                <div class="plan-card">
                    <h3>Basic Plan</h3>
                    <div class="price">$25 <span>/ month</span></div>
                    <ul>
                        <li><i class="fa-solid fa-check"></i>Gym Access</li>
                        <li><i class="fa-solid fa-check"></i>Basic Workout Plan</li>
                        <li><i class="fa-solid fa-check"></i>Locker Facility</li>
                        <li><i class="fa-solid fa-check"></i>Free Consultation</li>
                    </ul>
                    <button class="btn-primary">Choose Plan</button>
                </div>

                <div class="plan-card popular">
                    <span class="plan-badge">Popular</span>
                    <h3>Standard Plan</h3>
                    <div class="price">$49 <span>/ month</span></div>
                    <ul>
                        <li><i class="fa-solid fa-check"></i>All Basic Features</li>
                        <li><i class="fa-solid fa-check"></i>Group Classes</li>
                        <li><i class="fa-solid fa-check"></i>Diet Chart</li>
                        <li><i class="fa-solid fa-check"></i>Weekly Trainer Support</li>
                    </ul>
                    <button class="btn-primary">Choose Plan</button>
                </div>

                <div class="plan-card">
                    <h3>Premium Plan</h3>
                    <div class="price">$79 <span>/ month</span></div>
                    <ul>
                        <li><i class="fa-solid fa-check"></i>All Standard Features</li>
                        <li><i class="fa-solid fa-check"></i>Personal Trainer</li>
                        <li><i class="fa-solid fa-check"></i>Custom Meal Plan</li>
                        <li><i class="fa-solid fa-check"></i>Priority Support</li>
                    </ul>
                    <button class="btn-primary">Choose Plan</button>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="section-title">Why Choose Us</h2>
            <p class="section-subtitle">
                We combine expert training, personalized support, and a motivating environment to help you get real fitness results.
            </p>

            <div class="stats-grid">
                <div class="stat-box">
                    <h2>10+</h2>
                    <p>Years Experience</p>
                </div>
                <div class="stat-box">
                    <h2>120+</h2>
                    <p>Certified Trainers</p>
                </div>
                <div class="stat-box">
                    <h2>2K+</h2>
                    <p>Happy Members</p>
                </div>
                <div class="stat-box">
                    <h2>98%</h2>
                    <p>Success Rate</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="cta-box">
                <div>
                    <h2>Ready To Transform Your Body?</h2>
                    <p>
                        Join our fitness community today and get expert guidance, customized workout plans, and the motivation you need to achieve your dream body.
                    </p>
                </div>

                <div class="hero-btns">
                    <a href="#" class="btn-primary">Join Now</a>
                    <a href="{{ url('/') }}" class="btn-secondary">Explore Home</a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection