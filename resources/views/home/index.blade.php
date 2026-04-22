@extends('layouts.app')

@section('title', 'Home - Fitness')

@push('styles')
<style>
    .hero{
        display:grid;
        grid-template-columns:1.1fr 0.9fr;
        gap:40px;
        align-items:center;
        padding:70px 0 40px;
    }

    .hero h1{
        font-size:68px;
        line-height:1.1;
        margin-bottom:20px;
        font-weight:800;
    }

    .hero h1 span{
        font-family:"Grey Qo", cursive;
        font-weight:400;
    }

    .hero p{
        color:rgba(255,255,255,0.7);
        max-width:580px;
        margin-bottom:30px;
    }

    .hero-buttons{
        display:flex;
        gap:18px;
        flex-wrap:wrap;
    }

    .hero-image{
        position:relative;
        display:flex;
        justify-content:center;
    }

    .hero-image img{
        max-height:650px;
        object-fit:contain;
    }

    .glass-card{
        position:absolute;
        background:rgba(255,255,255,0.08);
        border:1px solid rgba(255,255,255,0.12);
        backdrop-filter:blur(10px);
        border-radius:18px;
        padding:16px 20px;
        min-width:170px;
    }

    .glass-card h3{
        font-size:28px;
        margin-bottom:4px;
    }

    .glass-card p{
        font-size:14px;
        color:rgba(255,255,255,0.72);
        margin:0;
    }

    .card-top{
        top:90px;
        right:0;
    }

    .card-bottom{
        bottom:80px;
        left:0;
    }

    .habits,
    .programs,
    .bmi,
    .team,
    .cta{
        padding:90px 0;
    }

    .section-title{
        font-size:42px;
        font-weight:800;
        text-align:center;
        margin-bottom:15px;
    }

    .section-subtitle{
        color:rgba(255,255,255,0.7);
        text-align:center;
        max-width:700px;
        margin:0 auto 50px;
    }

    .habit-grid{
        display:grid;
        grid-template-columns:repeat(4,1fr);
        gap:25px;
    }

    .habit-card{
        background:#191919;
        text-align:center;
        padding:25px 20px;
        border-radius:22px;
        border:1px solid rgba(255,255,255,0.05);
    }

    .habit-card img{
        width:160px;
        height:160px;
        object-fit:cover;
        border-radius:50%;
        margin:0 auto 20px;
    }

    .habit-card h3{
        margin-bottom:10px;
        font-size:22px;
    }

    .habit-card p{
        color:rgba(255,255,255,0.65);
        font-size:15px;
    }

    .program-box{
        background:#1a1a1a;
        border-radius:28px;
        padding:35px;
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:30px;
        align-items:center;
    }

    .program-box h2{
        font-size:42px;
        margin-bottom:18px;
    }

    .program-box p{
        color:rgba(255,255,255,0.7);
        margin-bottom:20px;
    }

    .program-box img{
        width:100%;
        height:320px;
        object-fit:cover;
        border-radius:20px;
    }

    .bmi-wrapper{
        background:#191919;
        border-radius:28px;
        padding:35px;
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:30px;
    }

    table{
        width:100%;
        border-collapse:collapse;
        margin-top:20px;
    }

    table th,
    table td{
        border:1px solid rgba(255,255,255,0.08);
        padding:14px;
        text-align:left;
    }

    table th{
        color:#fff;
    }

    table td{
        color:rgba(255,255,255,0.75);
    }

    .form-grid{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:15px;
        margin-top:20px;
    }

    .form-grid input,
    .form-grid select{
        width:100%;
        padding:14px;
        border:none;
        outline:none;
        background:#2a2a2a;
        color:#fff;
        border-radius:12px;
    }

    .full-width{
        grid-column:1 / -1;
    }

    .bmi-submit{
        margin-top:20px;
    }

    .bmi-submit button.loading{
        opacity:0.7;
        pointer-events:none;
    }

    #bmiResult{
        margin-top:20px;
        background:rgba(230,83,60,0.1);
        border:1px solid rgba(230,83,60,0.3);
        padding:18px;
        border-radius:14px;
        display:none;
    }

    #bmiError{
        color:#ff7b7b;
        margin-top:12px;
        font-size:14px;
    }

    .bmi-login-note{
        margin-top:18px;
        color:rgba(255,255,255,0.72);
        font-size:14px;
    }

    .bmi-login-note a{
        color:#E6533C;
        font-weight:600;
    }

    .team-grid{
        display:grid;
        grid-template-columns:repeat(3,1fr);
        gap:24px;
    }

    .team-card{
        position:relative;
        overflow:hidden;
        border-radius:22px;
        min-height:320px;
    }

    .team-card img{
        width:100%;
        height:320px;
        object-fit:cover;
    }

    .team-info{
        position:absolute;
        left:0;
        right:0;
        bottom:0;
        padding:18px;
        background:linear-gradient(180deg, transparent, rgba(0,0,0,0.88));
    }

    .team-info p{
        color:rgba(255,255,255,0.72);
        font-size:14px;
    }

    .cta-box{
        background:linear-gradient(90deg,#E6533C,#ff7f5f);
        border-radius:28px;
        padding:50px 35px;
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:25px;
        flex-wrap:wrap;
    }

    .cta-box h2{
        font-size:42px;
        margin-bottom:10px;
    }

    .cta-box p{
        max-width:650px;
        color:rgba(255,255,255,0.9);
    }

    .register-popup{
        display:none;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,0.75);
        justify-content:center;
        align-items:center;
        z-index:999;
    }

    .register-card{
        background:#1e1e1e;
        padding:30px;
        border-radius:18px;
        width:90%;
        max-width:380px;
    }

    .register-card h2{
        margin-bottom:20px;
    }

    .register-card input{
        width:100%;
        padding:14px;
        margin-bottom:12px;
        border:none;
        border-radius:10px;
        background:#2b2b2b;
        color:#fff;
    }

    #msg{
        margin-top:12px;
        color:lightgreen;
    }

    .toast-container{
        position:fixed;
        top:24px;
        right:24px;
        z-index:3000;
        display:flex;
        flex-direction:column;
        gap:12px;
    }

    .toast{
        min-width:280px;
        max-width:360px;
        padding:14px 16px;
        border-radius:14px;
        color:#fff;
        box-shadow:0 14px 30px rgba(0,0,0,0.28);
        border:1px solid rgba(255,255,255,0.08);
        background:#1f1f1f;
        opacity:0;
        transform:translateY(-10px);
        transition:all 0.25s ease;
    }

    .toast.show{
        opacity:1;
        transform:translateY(0);
    }

    .toast.success{
        border-color:rgba(40,167,69,0.35);
        background:linear-gradient(135deg, rgba(40,167,69,0.95), rgba(26,127,55,0.95));
    }

    .toast.error{
        border-color:rgba(255,77,79,0.35);
        background:linear-gradient(135deg, rgba(220,53,69,0.95), rgba(160,35,48,0.95));
    }

    .toast-title{
        font-weight:700;
        margin-bottom:4px;
    }

    .toast-text{
        font-size:14px;
        opacity:0.95;
    }

    @media(max-width:992px){
        .hero,
        .program-box,
        .bmi-wrapper,
        .habit-grid,
        .team-grid{
            grid-template-columns:1fr 1fr;
        }

        .hero h1{
            font-size:52px;
        }
    }

    @media(max-width:768px){
        .hero,
        .program-box,
        .bmi-wrapper,
        .habit-grid,
        .team-grid,
        .form-grid{
            grid-template-columns:1fr;
        }

        .hero h1{
            font-size:40px;
        }

        .section-title,
        .program-box h2,
        .cta-box h2{
            font-size:32px;
        }

        .glass-card{
            position:static;
            margin-top:15px;
        }

        .toast-container{
            top:16px;
            right:16px;
            left:16px;
        }

        .toast{
            min-width:auto;
            max-width:none;
        }
    }
</style>
@endpush

@section('content')
<div class="toast-container" id="toastContainer"></div>

<section>
    <div class="container">
        <div class="hero">
            <div>
                <h1>Get body in <span>shape</span> & stay healthy</h1>
                <p>
                    A huge selection of health and fitness content, healthy recipes, expert training programs, and transformation stories to help you stay fit every day.
                </p>

                <div class="hero-buttons">
                    @guest
                        <button class="btn-primary" onclick="openForm()">Join Club Now</button>
                    @else
                        <a href="{{ route('profile') }}" class="btn-primary">My Profile</a>
                    @endguest

                    <a href="{{ url('/service') }}" class="btn-secondary">View Services</a>
                </div>
            </div>

            <div class="hero-image">
                <img src="{{ asset('images/Images 2.png') }}" alt="Fitness Hero">

                <div class="glass-card card-top">
                    <h3>500+</h3>
                    <p>Free Workout Videos</p>
                </div>

                <div class="glass-card card-bottom">
                    <h3>350+</h3>
                    <p>Video Tutorials</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="habits">
    <div class="container">
        <h2 class="section-title">Change Your Habits</h2>
        <p class="section-subtitle">
            We believe fitness should be accessible to everyone, everywhere, regardless of income or access to a gym.
        </p>

        <div class="habit-grid">
            <div class="habit-card">
                <img src="{{ asset('images/image 3.png') }}" alt="Movement">
                <h3>Movement</h3>
                <p>Improve your body with daily movement and smart activity planning.</p>
            </div>

            <div class="habit-card">
                <img src="{{ asset('images/image 2.png') }}" alt="Time">
                <h3>Time</h3>
                <p>Build routines that fit your schedule and make progress every day.</p>
            </div>

            <div class="habit-card">
                <img src="{{ asset('images/image 4.png') }}" alt="Practice">
                <h3>Practice</h3>
                <p>Consistency and focused training help you reach better results faster.</p>
            </div>

            <div class="habit-card">
                <img src="{{ asset('images/image 5.png') }}" alt="Weight Loss">
                <h3>Weight Loss</h3>
                <p>Burn fat and stay strong with our guided fitness and diet approach.</p>
            </div>
        </div>
    </div>
</section>

<section class="programs">
    <div class="container">
        <div class="program-box">
            <div>
                <h2>Run an Extra Mile Easily</h2>
                <p>
                    We help you stay motivated with structured workout plans, cardio training, and coaching support to make every step easier and more effective.
                </p>
                <a href="{{ url('/service') }}" class="btn-primary">Join Now</a>
            </div>

            <div>
                <img src="{{ asset('images/run.jpg') }}" alt="Run Image">
            </div>
        </div>
    </div>
</section>

<section class="bmi">
    <div class="container">
        <h2 class="section-title">BMI Calculator</h2>
        <p class="section-subtitle">
            Enter your height and weight to quickly calculate your Body Mass Index.
        </p>

        <div class="bmi-wrapper">
            <div>
                <h3>BMI Calculator Chart</h3>

                <table>
                    <thead>
                        <tr>
                            <th>BMI</th>
                            <th>Weight Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Below 18.5</td>
                            <td>Underweight</td>
                        </tr>
                        <tr>
                            <td>18.5 - 24.9</td>
                            <td>Healthy</td>
                        </tr>
                        <tr>
                            <td>25.0 - 29.9</td>
                            <td>Overweight</td>
                        </tr>
                        <tr>
                            <td>30.0 and Above</td>
                            <td>Obese</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div>
                <h3>Calculate your BMI</h3>
                <p style="color: rgba(255,255,255,0.7); margin-top:10px;">
                    Use the calculator to understand your health status better.
                </p>

                <form action="{{ route('bmi.store') }}" method="POST" id="bmiForm">
                    @csrf

                    <div class="form-grid">
                        <input type="number" name="height" id="height" step="0.01" placeholder="Height / cm" required>
                        <input type="number" name="weight" id="weight" step="0.01" placeholder="Weight / kg" required>
                        <input type="number" id="age" placeholder="Age">
                        <input type="text" id="sex" placeholder="Sex">
                        <select id="activity" class="full-width">
                            <option value="">Select an activity factor</option>
                            <option value="1.2">Sedentary</option>
                            <option value="1.375">Lightly Active</option>
                            <option value="1.55">Moderately Active</option>
                            <option value="1.725">Very Active</option>
                        </select>
                    </div>

                    <div class="bmi-submit">
                        @auth
                            <button type="submit" class="btn-primary" id="bmiBtn">Calculate & Save</button>
                        @else
                            <button type="button" class="btn-primary" id="bmiBtn">Calculate BMI</button>
                        @endauth
                    </div>
                </form>

                @guest
                    <p class="bmi-login-note">
                        To save your BMI history to your profile, please <a href="{{ url('/login') }}">login</a>.
                    </p>
                @endguest

                <div id="bmiError"></div>

                <div id="bmiResult">
                    <p><strong>Your BMI:</strong> <span id="bmiValue"></span></p>
                    <p><strong>Status:</strong> <span id="bmiStatus"></span></p>
                    <p><strong>Advice:</strong> <span id="bmiAdvice"></span></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="team">
    <div class="container">
        <h2 class="section-title">Meet Our Team</h2>
        <p class="section-subtitle">
            Our certified trainers are here to guide, motivate, and transform your fitness journey.
        </p>

        <div class="team-grid">
            <div class="team-card">
                <img src="{{ asset('images/trainer1.png') }}" alt="Trainer 1">
                <div class="team-info">
                    <h3>Jerome Bell</h3>
                    <p>Strength Trainer</p>
                </div>
            </div>

            <div class="team-card">
                <img src="{{ asset('images/trainer2.png') }}" alt="Trainer 2">
                <div class="team-info">
                    <h3>Cameron Williamson</h3>
                    <p>Cardio Expert</p>
                </div>
            </div>

            <div class="team-card">
                <img src="{{ asset('images/trainer3.png') }}" alt="Trainer 3">
                <div class="team-info">
                    <h3>Darrell Steward</h3>
                    <p>Body Coach</p>
                </div>
            </div>

            <div class="team-card">
                <img src="{{ asset('images/trainer4.png') }}" alt="Trainer 4">
                <div class="team-info">
                    <h3>Dianne Russell</h3>
                    <p>Yoga Trainer</p>
                </div>
            </div>

            <div class="team-card">
                <img src="{{ asset('images/trainer5.png') }}" alt="Trainer 5">
                <div class="team-info">
                    <h3>Cody Fisher</h3>
                    <p>Nutrition Coach</p>
                </div>
            </div>

            <div class="team-card">
                <img src="{{ asset('images/trainer6.png') }}" alt="Trainer 6">
                <div class="team-info">
                    <h3>Jerome Bell</h3>
                    <p>Fitness Instructor</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta">
    <div class="container">
        <div class="cta-box">
            <div>
                <h2>Ready to start your journey?</h2>
                <p>
                    Join our gym today and get access to the best workout plans, premium support, and expert fitness guidance.
                </p>
            </div>

            <div>
                @guest
                    <button class="btn-secondary" onclick="openForm()">Join Today</button>
                @else
                    <a href="{{ route('profile') }}" class="btn-secondary">View Profile</a>
                @endguest
            </div>
        </div>
    </div>
</section>

<div id="registerPopup" class="register-popup">
    <div class="register-card">
        <h2>Register</h2>

        <form id="registerForm">
            <input id="name" type="text" placeholder="Name" required>
            <input id="email" type="email" placeholder="Email" required>
            <input id="password" type="password" placeholder="Password" required>
            <button type="submit" class="btn-primary" style="width:100%;">Submit</button>
        </form>

        <button onclick="closeForm()" class="btn-secondary" style="width:100%; margin-top:12px;">Close</button>
        <p id="msg"></p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openForm() {
        document.getElementById('registerPopup').style.display = 'flex';
    }

    function closeForm() {
        document.getElementById('registerPopup').style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', function () {
        const bmiForm = document.getElementById('bmiForm');
        const bmiBtn = document.getElementById('bmiBtn');
        const bmiResult = document.getElementById('bmiResult');
        const bmiValue = document.getElementById('bmiValue');
        const bmiStatus = document.getElementById('bmiStatus');
        const bmiAdvice = document.getElementById('bmiAdvice');
        const bmiError = document.getElementById('bmiError');
        const toastContainer = document.getElementById('toastContainer');

        function showToast(type, title, text) {
            const toast = document.createElement('div');
            toast.className = 'toast ' + type;
            toast.innerHTML = `
                <div class="toast-title">${title}</div>
                <div class="toast-text">${text}</div>
            `;

            toastContainer.appendChild(toast);

            requestAnimationFrame(() => {
                toast.classList.add('show');
            });

            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    toast.remove();
                }, 250);
            }, 3000);
        }

        function calculateBmi() {
            const height = parseFloat(document.getElementById('height').value);
            const weight = parseFloat(document.getElementById('weight').value);

            bmiError.textContent = '';
            bmiResult.style.display = 'none';

            if (!height || !weight || height <= 0 || weight <= 0) {
                bmiError.textContent = 'Please enter valid height and weight.';
                return null;
            }

            const heightMeter = height / 100;
            const bmi = weight / (heightMeter * heightMeter);

            let status = '';
            let advice = '';

            if (bmi < 18.5) {
                status = 'Underweight';
                advice = 'You may need a balanced diet and strength-focused training.';
            } else if (bmi <= 24.9) {
                status = 'Healthy';
                advice = 'Great job. Keep maintaining your healthy routine.';
            } else if (bmi <= 29.9) {
                status = 'Overweight';
                advice = 'A workout and meal plan can help improve your BMI.';
            } else {
                status = 'Obese';
                advice = 'Consult a trainer or doctor for a structured health plan.';
            }

            bmiValue.textContent = bmi.toFixed(2);
            bmiStatus.textContent = status;
            bmiAdvice.textContent = advice;
            bmiResult.style.display = 'block';

            return { height, weight };
        }

        @auth
        if (bmiForm) {
            bmiForm.addEventListener('submit', async function (e) {
                e.preventDefault();

                const result = calculateBmi();

                if (!result) {
                    showToast('error', 'BMI Error', 'Please enter valid height and weight.');
                    return;
                }

                const originalText = bmiBtn.textContent;
                bmiBtn.disabled = true;
                bmiBtn.classList.add('loading');
                bmiBtn.textContent = 'Saving...';

                try {
                    const formData = new FormData();
                    formData.append('_token', document.querySelector('input[name="_token"]').value);
                    formData.append('height', result.height);
                    formData.append('weight', result.weight);

                    const response = await fetch("{{ route('bmi.store') }}", {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    });

                    const contentType = response.headers.get('content-type') || '';

                    if (!contentType.includes('application/json')) {
                        throw new Error('Server returned HTML instead of JSON. Check login and route setup.');
                    }

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Unable to save BMI.');
                    }

                    showToast('success', 'BMI Saved', data.message || 'BMI saved successfully.');
                } catch (error) {
                    showToast('error', 'Save Failed', error.message);
                } finally {
                    bmiBtn.disabled = false;
                    bmiBtn.classList.remove('loading');
                    bmiBtn.textContent = originalText;
                }
            });
        }
        @else
        if (bmiBtn) {
            bmiBtn.addEventListener('click', function () {
                const result = calculateBmi();

                if (!result) {
                    showToast('error', 'BMI Error', 'Please enter valid height and weight.');
                    return;
                }

                showToast('success', 'BMI Calculated', 'Login to save this BMI in your profile history.');
            });
        }
        @endauth

        const registerForm = document.getElementById('registerForm');
        const msg = document.getElementById('msg');

        if (registerForm) {
            registerForm.addEventListener('submit', function(e) {
                e.preventDefault();
                msg.textContent = 'Registration successful!';
                registerForm.reset();

                setTimeout(() => {
                    closeForm();
                    msg.textContent = '';
                }, 1500);
            });
        }
    });
</script>
@endpush