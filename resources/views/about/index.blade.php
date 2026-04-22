@extends('layouts.app')

@section('title', 'About - Fitness')

@push('styles')
<style>
    .about-page{
        padding-bottom: 60px;
    }

    .about-hero{
        padding: 80px 0 60px;
    }

    .about-hero-wrap{
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 40px;
        align-items: center;
    }

    .about-hero-text h1{
        font-size: 58px;
        line-height: 1.15;
        margin-bottom: 18px;
        font-weight: 800;
    }

    .about-hero-text p{
        color: rgba(255,255,255,0.72);
        font-size: 17px;
        line-height: 1.9;
        margin-bottom: 26px;
        max-width: 620px;
    }

    .about-hero-actions{
        display: flex;
        gap: 18px;
        flex-wrap: wrap;
    }

    .about-hero-image{
        position: relative;
    }

    .about-hero-image img{
        width: 100%;
        max-width: 500px;
        margin-left: auto;
        border-radius: 24px;
        display: block;
        object-fit: cover;
    }

    .about-badge{
        position: absolute;
        bottom: 20px;
        left: 0;
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.12);
        backdrop-filter: blur(10px);
        border-radius: 18px;
        padding: 18px 22px;
    }

    .about-badge h3{
        font-size: 30px;
        margin-bottom: 4px;
    }

    .about-badge p{
        color: rgba(255,255,255,0.72);
        margin: 0;
    }

    .section{
        padding: 90px 0;
    }

    .section-title{
        font-size: 42px;
        font-weight: 800;
        text-align: center;
        margin-bottom: 16px;
    }

    .section-subtitle{
        text-align: center;
        color: rgba(255,255,255,0.7);
        max-width: 760px;
        margin: 0 auto 50px;
        line-height: 1.8;
    }

    .about-story{
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 28px;
        align-items: center;
    }

    .story-card{
        background: #191919;
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 24px;
        padding: 34px;
    }

    .story-card h2{
        font-size: 36px;
        margin-bottom: 16px;
    }

    .story-card p{
        color: rgba(255,255,255,0.72);
        line-height: 1.9;
        margin-bottom: 16px;
    }

    .story-image img{
        width: 100%;
        height: 420px;
        object-fit: cover;
        border-radius: 24px;
    }

    .values-grid{
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .value-card{
        background: #191919;
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 24px;
        padding: 30px 24px;
        transition: 0.3s;
    }

    .value-card:hover{
        transform: translateY(-6px);
        border-color: rgba(230,83,60,0.45);
    }

    .value-icon{
        width: 68px;
        height: 68px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(230,83,60,0.14);
        color: #E6533C;
        font-size: 28px;
        margin-bottom: 18px;
    }

    .value-card h3{
        font-size: 24px;
        margin-bottom: 10px;
    }

    .value-card p{
        color: rgba(255,255,255,0.7);
        line-height: 1.8;
    }

    .stats-grid{
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }

    .stat-card{
        background: #191919;
        border-radius: 22px;
        padding: 30px 20px;
        text-align: center;
    }

    .stat-card h2{
        font-size: 40px;
        color: #E6533C;
        margin-bottom: 8px;
    }

    .stat-card p{
        color: rgba(255,255,255,0.72);
        margin: 0;
    }

    .team-preview{
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .team-preview-card{
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        min-height: 340px;
    }

    .team-preview-card img{
        width: 100%;
        height: 340px;
        object-fit: cover;
    }

    .team-preview-info{
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        padding: 18px;
        background: linear-gradient(180deg, transparent, rgba(0,0,0,0.88));
    }

    .team-preview-info p{
        color: rgba(255,255,255,0.72);
        margin: 0;
    }

    .cta-box{
        background: linear-gradient(90deg, #E6533C, #ff7a59);
        border-radius: 28px;
        padding: 50px 36px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 22px;
        flex-wrap: wrap;
    }

    .cta-box h2{
        font-size: 40px;
        margin-bottom: 10px;
    }

    .cta-box p{
        max-width: 640px;
        color: rgba(255,255,255,0.92);
        margin: 0;
        line-height: 1.8;
    }

    @media(max-width: 992px){
        .about-hero-wrap,
        .about-story,
        .values-grid,
        .stats-grid,
        .team-preview{
            grid-template-columns: 1fr 1fr;
        }

        .about-hero-text h1{
            font-size: 46px;
        }
    }

    @media(max-width: 768px){
        .about-hero-wrap,
        .about-story,
        .values-grid,
        .stats-grid,
        .team-preview{
            grid-template-columns: 1fr;
        }

        .about-hero-text h1{
            font-size: 36px;
        }

        .section-title,
        .story-card h2,
        .cta-box h2{
            font-size: 30px;
        }

        .about-badge{
            position: static;
            margin-top: 16px;
        }
    }
</style>
@endpush

@section('content')
<div class="about-page">
    <section class="about-hero">
        <div class="container">
            <div class="about-hero-wrap">
                <div class="about-hero-text">
                    <h1>About Our Fitness Journey</h1>
                    <p>
                        We are passionate about helping people transform their bodies, improve their health, and build confidence through expert fitness guidance, smart nutrition, and a motivating community.
                    </p>
                    <p>
                        Our mission is to make fitness simple, powerful, and accessible for everyone, whether you are just starting or already committed to your goals.
                    </p>

                    <div class="about-hero-actions">
                        <a href="{{ url('/service') }}" class="btn-primary">Explore Services</a>
                        <a href="{{ url('/contact') }}" class="btn-secondary">Contact Us</a>
                    </div>
                </div>

                <div class="about-hero-image">
                    <img src="{{ asset('images/trainer2.png') }}" alt="About Fitness">
                    <div class="about-badge">
                        <h3>10+</h3>
                        <p>Years of Experience</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="about-story">
                <div class="story-card">
                    <h2>Who We Are</h2>
                    <p>
                        We are a team of fitness professionals, personal trainers, and health mentors dedicated to creating a stronger and healthier lifestyle for our members.
                    </p>
                    <p>
                        From beginner-friendly programs to advanced body transformation plans, we build every experience around real progress, expert support, and lasting results.
                    </p>
                    <p>
                        Our focus is not only on workouts, but also on discipline, consistency, recovery, and the mindset that drives long-term success.
                    </p>
                </div>

                <div class="story-image">
                    <img src="{{ asset('images/run.jpg') }}" alt="Fitness Story">
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="section-title">Our Core Values</h2>
            <p class="section-subtitle">
                We believe fitness is more than exercise. It is discipline, energy, health, and a strong support system that helps you become your best self.
            </p>

            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fa-solid fa-dumbbell"></i>
                    </div>
                    <h3>Strength</h3>
                    <p>
                        We build physical and mental strength through structured training and consistent support.
                    </p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <h3>Health</h3>
                    <p>
                        We focus on overall wellness through exercise, recovery, and better daily habits.
                    </p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <i class="fa-solid fa-people-group"></i>
                    </div>
                    <h3>Community</h3>
                    <p>
                        We create a motivating environment where every member feels supported and inspired.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="section-title">Our Achievement</h2>
            <p class="section-subtitle">
                We are proud of the results we have created with our members through dedication, coaching, and smart fitness strategies.
            </p>

            <div class="stats-grid">
                <div class="stat-card">
                    <h2>10+</h2>
                    <p>Years Experience</p>
                </div>
                <div class="stat-card">
                    <h2>120+</h2>
                    <p>Expert Trainers</p>
                </div>
                <div class="stat-card">
                    <h2>2K+</h2>
                    <p>Happy Members</p>
                </div>
                <div class="stat-card">
                    <h2>98%</h2>
                    <p>Client Satisfaction</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="section-title">Meet The Experts</h2>
            <p class="section-subtitle">
                Our experienced team works every day to inspire, train, and support people at every stage of their fitness journey.
            </p>

            <div class="team-preview">
                <div class="team-preview-card">
                    <img src="{{ asset('images/trainer1.png') }}" alt="Trainer 1">
                    <div class="team-preview-info">
                        <h3>Jerome Bell</h3>
                        <p>Strength Coach</p>
                    </div>
                </div>

                <div class="team-preview-card">
                    <img src="{{ asset('images/trainer4.png') }}" alt="Trainer 2">
                    <div class="team-preview-info">
                        <h3>Dianne Russell</h3>
                        <p>Yoga Specialist</p>
                    </div>
                </div>

                <div class="team-preview-card">
                    <img src="{{ asset('images/trainer5.png') }}" alt="Trainer 3">
                    <div class="team-preview-info">
                        <h3>Cody Fisher</h3>
                        <p>Nutrition Coach</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="cta-box">
                <div>
                    <h2>Start Your Fitness Story With Us</h2>
                    <p>
                        Join our fitness family and take the next step toward a stronger body, a healthier lifestyle, and more confidence every single day.
                    </p>
                </div>

                <div>
                    <a href="{{ url('/contact') }}" class="btn-secondary">Get In Touch</a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection