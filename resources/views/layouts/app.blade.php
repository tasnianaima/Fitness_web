<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Fitness')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Grey+Qo&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Inter',sans-serif;
        }

        body{
            background:#0f0f0f;
            color:#fff;
            line-height:1.6;
        }

        a{
            text-decoration:none;
            color:inherit;
        }

        ul{
            list-style:none;
        }

        img{
            max-width:100%;
            display:block;
        }

        button{
            font-family:'Inter',sans-serif;
        }

        .container{
            width:85%;
            max-width:1200px;
            margin:auto;
        }

        .btn-primary{
            background:#E6533C;
            color:#fff;
            border:none;
            padding:14px 28px;
            border-radius:30px;
            cursor:pointer;
            font-size:16px;
            font-weight:600;
            display:inline-block;
        }

        .btn-primary:hover{
            opacity:0.92;
        }

        .btn-secondary{
            background:transparent;
            color:#fff;
            border:1px solid rgba(255,255,255,0.25);
            padding:14px 28px;
            border-radius:30px;
            cursor:pointer;
            font-size:16px;
            font-weight:600;
            display:inline-block;
        }

        .site-header{
            background:#0f0f0f;
            padding-top:25px;
            padding-bottom:10px;
            position:relative;
            z-index:1000;
        }

        .navbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:10px 0;
            gap:20px;
        }

        .logo{
            font-size:34px;
            font-weight:800;
            color:#E6533C;
        }

        .nav-right{
            display:flex;
            align-items:center;
            gap:26px;
        }

        .nav-links{
            display:flex;
            gap:28px;
            align-items:center;
        }

        .nav-links a{
            color:#fff;
            transition:0.3s;
            font-size:16px;
            font-weight:500;
        }

        .nav-links a:hover,
        .nav-links a.active-link{
            color:#E6533C;
        }

        .nav-join-btn{
            padding:12px 24px;
            white-space:nowrap;
        }

        .profile-dropdown{
            position:relative;
        }

        .profile-toggle{
            display:flex;
            align-items:center;
            gap:12px;
            background:#191919;
            border:1px solid rgba(255,255,255,0.08);
            color:#fff;
            padding:8px 14px;
            border-radius:30px;
            cursor:pointer;
            min-width:220px;
        }

        .profile-toggle:hover{
            border-color:rgba(230,83,60,0.5);
        }

        .user-avatar{
            width:42px;
            height:42px;
            border-radius:50%;
            background:#E6533C;
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:700;
            font-size:16px;
            flex-shrink:0;
        }

        .user-meta{
            display:flex;
            flex-direction:column;
            align-items:flex-start;
            line-height:1.2;
            flex:1;
        }

        .user-meta-label{
            font-size:12px;
            color:rgba(255,255,255,0.6);
        }

        .user-meta strong{
            font-size:14px;
            color:#fff;
            max-width:120px;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }

        .dropdown-icon{
            font-size:13px;
            color:rgba(255,255,255,0.7);
        }

        .dropdown-menu{
            position:absolute;
            top:calc(100% + 12px);
            right:0;
            width:220px;
            background:#191919;
            border:1px solid rgba(255,255,255,0.08);
            border-radius:18px;
            padding:10px;
            box-shadow:0 18px 45px rgba(0,0,0,0.35);
            display:none;
        }

        .dropdown-menu.show{
            display:block;
        }

        .dropdown-item{
            width:100%;
            display:flex;
            align-items:center;
            gap:12px;
            padding:12px 14px;
            border-radius:12px;
            color:#fff;
            background:transparent;
            border:none;
            text-align:left;
            cursor:pointer;
            font-size:15px;
        }

        .dropdown-item:hover{
            background:rgba(255,255,255,0.06);
            color:#E6533C;
        }

        .logout-item{
            appearance:none;
        }

        .flash-message{
            width:85%;
            max-width:1200px;
            margin:18px auto 0;
            padding:14px 18px;
            border-radius:14px;
            font-size:15px;
        }

        .flash-success{
            background:rgba(40, 167, 69, 0.14);
            border:1px solid rgba(40, 167, 69, 0.32);
            color:#9be7ac;
        }

        .flash-error{
            background:rgba(255, 77, 79, 0.14);
            border:1px solid rgba(255, 77, 79, 0.32);
            color:#ffaaaa;
        }

        .site-footer{
            padding:30px 0;
            border-top:1px solid rgba(255,255,255,0.08);
            text-align:center;
            color:rgba(255,255,255,0.6);
            margin-top:60px;
            background:#0f0f0f;
        }

        @media(max-width:900px){
            .navbar{
                flex-direction:column;
                gap:20px;
            }

            .nav-right{
                flex-direction:column;
                width:100%;
            }

            .nav-links{
                flex-wrap:wrap;
                justify-content:center;
            }

            .profile-toggle{
                min-width:100%;
                justify-content:flex-start;
            }

            .dropdown-menu{
                left:0;
                right:auto;
                width:100%;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    @include('partials.navbar')

    @if(session('success'))
        <div class="flash-message flash-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="flash-message flash-error">
            {{ session('error') }}
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.getElementById('profileToggle');
            const dropdown = document.getElementById('profileDropdown');

            if (toggle && dropdown) {
                toggle.addEventListener('click', function (e) {
                    e.stopPropagation();
                    dropdown.classList.toggle('show');
                });

                document.addEventListener('click', function (e) {
                    if (!dropdown.contains(e.target) && !toggle.contains(e.target)) {
                        dropdown.classList.remove('show');
                    }
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>