@extends('layouts.app')

@section('title', 'My Profile - Fitness')

@push('styles')
<style>
    .profile-page{
        padding:60px 0;
    }

    .profile-wrapper{
        max-width:1000px;
        margin:0 auto;
    }

    .profile-hero{
        background:linear-gradient(135deg, #1a1a1a, #111111);
        border:1px solid rgba(255,255,255,0.08);
        border-radius:30px;
        padding:36px;
        display:flex;
        align-items:center;
        gap:24px;
        margin-bottom:28px;
        box-shadow:0 20px 50px rgba(0,0,0,0.25);
    }

    .profile-avatar{
        width:90px;
        height:90px;
        border-radius:50%;
        background:#E6533C;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:32px;
        font-weight:800;
        color:#fff;
        flex-shrink:0;
    }

    .profile-hero-text h1{
        font-size:34px;
        margin-bottom:8px;
    }

    .profile-hero-text p{
        color:rgba(255,255,255,0.68);
        font-size:16px;
    }

    .profile-grid{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:24px;
        margin-bottom:24px;
    }

    .profile-card{
        background:#191919;
        border:1px solid rgba(255,255,255,0.07);
        border-radius:24px;
        padding:28px;
        box-shadow:0 16px 40px rgba(0,0,0,0.2);
    }

    .profile-card h3{
        font-size:24px;
        margin-bottom:18px;
    }

    .profile-info-list{
        display:grid;
        gap:16px;
    }

    .profile-info-item{
        padding:14px 16px;
        background:#111111;
        border:1px solid rgba(255,255,255,0.06);
        border-radius:16px;
    }

    .profile-info-item span{
        display:block;
        font-size:13px;
        color:rgba(255,255,255,0.6);
        margin-bottom:6px;
    }

    .profile-info-item strong{
        font-size:16px;
        color:#fff;
        word-break:break-word;
    }

    .profile-actions{
        display:flex;
        flex-direction:column;
        gap:14px;
        margin-top:10px;
    }

    .profile-btn{
        width:100%;
        text-align:center;
    }

    .profile-note{
        color:rgba(255,255,255,0.65);
        font-size:14px;
        line-height:1.8;
        margin-top:12px;
    }

    .bmi-card{
        background:#191919;
        border:1px solid rgba(255,255,255,0.07);
        border-radius:24px;
        padding:28px;
        box-shadow:0 16px 40px rgba(0,0,0,0.2);
    }

    .bmi-card h3{
        font-size:24px;
        margin-bottom:18px;
    }

    .bmi-table-wrapper{
        overflow-x:auto;
    }

    .bmi-table{
        width:100%;
        border-collapse:collapse;
    }

    .bmi-table th,
    .bmi-table td{
        padding:14px 12px;
        text-align:left;
        border-bottom:1px solid rgba(255,255,255,0.08);
    }

    .bmi-table th{
        color:#E6533C;
        font-size:14px;
        font-weight:700;
    }

    .bmi-table td{
        color:rgba(255,255,255,0.86);
        font-size:14px;
    }

    .bmi-badge{
        display:inline-block;
        padding:6px 12px;
        border-radius:30px;
        font-size:12px;
        font-weight:600;
        background:rgba(230,83,60,0.15);
        color:#ff9d8d;
    }

    .empty-bmi{
        padding:18px;
        border-radius:16px;
        background:#111111;
        border:1px solid rgba(255,255,255,0.06);
        color:rgba(255,255,255,0.65);
    }

    @media(max-width:768px){
        .profile-hero{
            flex-direction:column;
            text-align:center;
        }

        .profile-grid{
            grid-template-columns:1fr;
        }

        .profile-hero-text h1{
            font-size:28px;
        }
    }
</style>
@endpush

@section('content')
<section class="profile-page">
    <div class="container">
        <div class="profile-wrapper">
            <div class="profile-hero">
                <div class="profile-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="profile-hero-text">
                    <h1>{{ $user->name }}</h1>
                    <p>Welcome to your fitness profile dashboard.</p>
                </div>
            </div>

            <div class="profile-grid">
                <div class="profile-card">
                    <h3>Account Information</h3>

                    <div class="profile-info-list">
                        <div class="profile-info-item">
                            <span>Full Name</span>
                            <strong>{{ $user->name }}</strong>
                        </div>

                        <div class="profile-info-item">
                            <span>Email Address</span>
                            <strong>{{ $user->email }}</strong>
                        </div>

                        <div class="profile-info-item">
                            <span>Member Since</span>
                            <strong>{{ $user->created_at ? $user->created_at->format('d M Y') : 'N/A' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="profile-card">
                    <h3>Quick Actions</h3>

                    <div class="profile-actions">
                        <a href="{{ url('/') }}" class="btn-primary profile-btn">Go To Home</a>
                    </div>

                    <p class="profile-note">
                        Below you can see your BMI history saved from your calculator submissions.
                    </p>
                </div>
            </div>

            <div class="bmi-card">
                <h3>My BMI History</h3>

                @if($bmis->count() > 0)
                    <div class="bmi-table-wrapper">
                        <table class="bmi-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Height (cm)</th>
                                    <th>Weight (kg)</th>
                                    <th>BMI</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bmis as $index => $bmi)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $bmi->height }}</td>
                                        <td>{{ $bmi->weight }}</td>
                                        <td>{{ $bmi->bmi }}</td>
                                        <td>
                                            <span class="bmi-badge">{{ $bmi->status }}</span>
                                        </td>
                                        <td>{{ $bmi->created_at ? $bmi->created_at->format('d M Y, h:i A') : 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-bmi">
                        No BMI records found yet.
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection