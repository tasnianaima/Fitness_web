@extends('layouts.app')

@section('title', 'Contact - Fitness')

@push('styles')
<style>
    .contact-page{
        padding-bottom: 60px;
    }

    .contact-hero{
        text-align: center;
        padding: 80px 0 20px;
    }

    .contact-hero h1{
        font-size: 58px;
        font-weight: 800;
        margin-bottom: 16px;
    }

    .contact-hero p{
        max-width: 720px;
        margin: 0 auto;
        color: rgba(255,255,255,0.72);
        font-size: 17px;
    }

    .contact-section{
        padding: 90px 0;
    }

    .contact-wrapper{
        display: grid;
        grid-template-columns: 1fr 1.1fr;
        gap: 30px;
        align-items: stretch;
    }

    .contact-info,
    .contact-form-box{
        background: #191919;
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 26px;
        padding: 35px;
    }

    .section-title{
        font-size: 34px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .section-text{
        color: rgba(255,255,255,0.68);
        margin-bottom: 28px;
    }

    .info-card{
        display: flex;
        gap: 16px;
        align-items: flex-start;
        background: #111111;
        border-radius: 18px;
        padding: 18px;
        margin-bottom: 16px;
    }

    .info-icon{
        width: 52px;
        height: 52px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(230,83,60,0.12);
        color: #E6533C;
        font-size: 20px;
        flex-shrink: 0;
    }

    .info-card h4{
        font-size: 18px;
        margin-bottom: 4px;
    }

    .info-card p{
        color: rgba(255,255,255,0.68);
        font-size: 15px;
        margin: 0;
    }

    .hours-box{
        margin-top: 26px;
        background: linear-gradient(135deg, rgba(230,83,60,0.16), rgba(255,255,255,0.04));
        border: 1px solid rgba(230,83,60,0.2);
        border-radius: 20px;
        padding: 22px;
    }

    .hours-box h4{
        margin-bottom: 10px;
        font-size: 20px;
    }

    .hours-box p{
        color: rgba(255,255,255,0.78);
        margin-bottom: 6px;
    }

    .form-grid{
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .form-group.full{
        grid-column: 1 / -1;
    }

    .contact-form-box input,
    .contact-form-box textarea{
        width: 100%;
        padding: 15px 16px;
        border: none;
        outline: none;
        border-radius: 14px;
        background: #111111;
        color: #fff;
        border: 1px solid rgba(255,255,255,0.06);
    }

    .contact-form-box textarea{
        min-height: 160px;
        resize: vertical;
    }

    .contact-form-box label{
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        color: rgba(255,255,255,0.85);
    }

    .contact-form-box button{
        margin-top: 20px;
    }

    .map-section{
        padding: 0 0 90px;
    }

    .map-box{
        background: #191919;
        border-radius: 26px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.06);
    }

    .map-header{
        padding: 26px 30px;
    }

    .map-header h3{
        font-size: 28px;
        margin-bottom: 8px;
    }

    .map-header p{
        color: rgba(255,255,255,0.68);
        margin: 0;
    }

    .map-frame{
        width: 100%;
        height: 380px;
        border: 0;
        display: block;
    }

    .cta-section{
        padding: 0 0 90px;
    }

    .cta-box{
        background: linear-gradient(90deg,#E6533C,#ff7f5f);
        border-radius: 28px;
        padding: 48px 34px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .cta-box h2{
        font-size: 40px;
        margin-bottom: 10px;
    }

    .cta-box p{
        max-width: 620px;
        color: rgba(255,255,255,0.92);
        margin: 0;
    }

    @media(max-width:992px){
        .contact-wrapper{
            grid-template-columns:1fr;
        }

        .contact-hero h1{
            font-size:44px;
        }
    }

    @media(max-width:768px){
        .form-grid{
            grid-template-columns:1fr;
        }

        .contact-hero h1{
            font-size:34px;
        }

        .cta-box h2{
            font-size:30px;
        }
    }
</style>
@endpush

@section('content')
<div class="contact-page">
    <section class="contact-hero">
        <div class="container">
            <h1>Contact Our Fitness Team</h1>
            <p>
                Have questions about membership, personal training, or diet plans? Reach out to us and our team will help you start your fitness journey.
            </p>
        </div>
    </section>

    <section class="contact-section">
        <div class="container">
            <div class="contact-wrapper">
                <div class="contact-info">
                    <h2 class="section-title">Get In Touch</h2>
                    <p class="section-text">
                        We are always ready to help you with gym membership, training schedules, service details, and support.
                    </p>

                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h4>Address</h4>
                            <p>123 Fitness Street, Downtown Gym Center, City</p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h4>Phone</h4>
                            <p>+880 1234 567 890</p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h4>Email</h4>
                            <p>support@fitness.com</p>
                        </div>
                    </div>

                    <div class="hours-box">
                        <h4>Opening Hours</h4>
                        <p>Monday - Friday: 6:00 AM - 10:00 PM</p>
                        <p>Saturday: 7:00 AM - 9:00 PM</p>
                        <p>Sunday: 8:00 AM - 8:00 PM</p>
                    </div>
                </div>

                <div class="contact-form-box">
                    <h2 class="section-title">Send Message</h2>
                    <p class="section-text">
                        Fill out the form below and we will get back to you as soon as possible.
                    </p>

                    <form>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" placeholder="Enter first name">
                            </div>

                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" placeholder="Enter last name">
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" placeholder="Enter email address">
                            </div>

                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" placeholder="Enter phone number">
                            </div>

                            <div class="form-group full">
                                <label>Subject</label>
                                <input type="text" placeholder="Enter message subject">
                            </div>

                            <div class="form-group full">
                                <label>Message</label>
                                <textarea placeholder="Write your message here"></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="map-section">
        <div class="container">
            <div class="map-box">
                <div class="map-header">
                    <h3>Find Us On Map</h3>
                    <p>Visit our fitness center and meet our professional trainers directly.</p>
                </div>

                <iframe
                    class="map-frame"
                    src="https://www.google.com/maps?q=dhaka&output=embed"
                    allowfullscreen=""
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="cta-box">
                <div>
                    <h2>Ready To Join Our Gym?</h2>
                    <p>
                        Contact us today and start your training with expert coaches, modern equipment, and the best fitness support.
                    </p>
                </div>

                <div>
                    <a href="{{ url('/service') }}" class="btn-secondary">Explore Services</a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection