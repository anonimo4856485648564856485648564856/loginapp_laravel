<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
body{
    min-height:100vh;
    background:#d8d2cf;
    font-family: Georgia, serif;
}

.navbar{
    display:none;
}

.auth-wrapper{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:30px;
}

.auth-box{
    width:100%;
    max-width:1180px;
    min-height:680px;
    display:grid;
    grid-template-columns:1fr 1fr;
    background:#f4f1ef;
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 25px 70px rgba(0,0,0,.25);
}

.auth-left{
    background:linear-gradient(180deg,#a63a3a,#8f2f31);
    color:white;
    padding:55px;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.brand{
    display:flex;
    align-items:center;
    gap:15px;
}

.brand-circle{
    width:55px;
    height:55px;
    border:2px solid rgba(255,255,255,.6);
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:28px;
}

.brand h3{
    margin:0;
    font-weight:bold;
    letter-spacing:1px;
}

.brand span{
    font-size:12px;
    letter-spacing:3px;
}

.auth-left h1{
    font-size:46px;
    line-height:1.15;
    font-weight:bold;
    max-width:460px;
}

.auth-left p{
    font-size:16px;
    line-height:1.7;
    max-width:480px;
}

.quote{
    border-left:4px solid #e7b36b;
    padding-left:20px;
    font-style:italic;
    font-size:16px;
}

.auth-right{
    display:flex;
    justify-content:center;
    align-items:center;
    padding:55px;
}

.form-card{
    width:100%;
    max-width:420px;
    background:rgba(255,255,255,.65);
    border:1px solid rgba(160,130,80,.35);
    border-radius:14px;
    padding:35px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

.overline{
    display:block;
    text-align:center;
    color:#9b2f32;
    font-weight:bold;
    letter-spacing:5px;
    font-size:12px;
}

.form-card h2{
    text-align:center;
    font-size:36px;
    font-weight:bold;
    color:#3b3b3b;
    margin-top:10px;
}

.form-card p{
    text-align:center;
    color:#777;
    margin-bottom:25px;
}

.form-card label{
    font-size:13px;
    color:#777;
    margin-top:12px;
    margin-bottom:5px;
}

.form-control{
    border-radius:6px;
    padding:12px;
    background:#222b3a;
    color:white;
    border:1px solid #c9b56b;
}

.form-control:focus{
    background:#222b3a;
    color:white;
    border-color:#a63a3a;
    box-shadow:0 0 0 .15rem rgba(166,58,58,.25);
}

.btn-main{
    width:100%;
    margin-top:22px;
    background:#a63a3a;
    color:white;
    border:none;
    padding:13px;
    border-radius:6px;
    font-weight:bold;
    letter-spacing:1px;
}

.btn-main:hover{
    background:#842629;
}

.btn-google{
    display:block;
    width:100%;
    text-align:center;
    background:white;
    color:#333;
    border:1px solid #ddd;
    padding:12px;
    border-radius:6px;
    text-decoration:none;
    font-weight:bold;
}

.auth-links{
    text-align:center;
    margin-top:18px;
}

.auth-links a{
    color:#4a4a4a;
    font-weight:bold;
    text-decoration:none;
    letter-spacing:1px;
}

@media(max-width:900px){
    .auth-box{
        grid-template-columns:1fr;
    }

    .auth-left{
        display:none;
    }
}
.dash-page{
    max-width:1120px;
    margin:0 auto;
    padding:35px 20px;
    font-family:Georgia, serif;
}

.dash-hero{
    background:linear-gradient(135deg,#f4001e,#ff4b55);
    color:white;
    padding:38px 50px;
    border-radius:12px;
    box-shadow:0 18px 35px rgba(244,0,30,.22);
}

.dash-hero span{
    font-size:12px;
    letter-spacing:6px;
    font-weight:bold;
    opacity:.8;
}

.dash-hero h1{
    font-size:48px;
    font-weight:bold;
    margin:15px 0;
}

.dash-hero p{
    font-size:16px;
    margin:0;
}

.dash-stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:24px;
    margin:35px 0 28px;
}

.dash-card{
    background:white;
    padding:22px;
    border-radius:10px;
    box-shadow:0 12px 25px rgba(0,0,0,.08);
}

.dash-card span{
    font-size:11px;
    letter-spacing:3px;
    color:#d7cfd2;
    font-weight:bold;
}

.dash-card h3{
    color:#e82f45;
    font-size:30px;
    font-weight:bold;
    margin:10px 0 8px;
}

.dash-card p{
    color:#9b9398;
    font-size:14px;
    margin:0;
}

.dash-main{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:28px;
}

.dash-summary{
    background:white;
    padding:32px 36px;
    border-radius:10px;
    box-shadow:0 12px 25px rgba(0,0,0,.07);
}

.dash-summary h2{
    color:#4e4d63;
    font-size:32px;
    font-weight:bold;
    margin-bottom:25px;
}

.dash-item{
    border-left:4px solid #e82f45;
    padding-left:18px;
    margin-bottom:22px;
}

.dash-item h4{
    color:#e82f45;
    font-size:19px;
    font-weight:bold;
    margin-bottom:4px;
}

.dash-item p{
    color:#8d8790;
    font-size:14px;
    margin:0;
}

.dash-user{
    background:linear-gradient(135deg,#f4001e,#ff3f4c);
    color:white;
    padding:34px;
    border-radius:12px;
    box-shadow:0 18px 35px rgba(244,0,30,.25);
}

.dash-avatar{
    width:78px;
    height:78px;
    border:2px solid rgba(255,255,255,.8);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:34px;
    font-weight:bold;
    margin-bottom:28px;
}

.dash-user h3{
    font-size:28px;
    font-weight:bold;
    margin-bottom:25px;
}

.dash-user span{
    display:block;
    font-size:11px;
    letter-spacing:2px;
    font-weight:bold;
    opacity:.85;
    margin-top:15px;
}

.dash-user p{
    font-weight:bold;
    margin:5px 0;
}

.dash-session{
    margin-top:24px;
    border-left:4px solid #ffd27a;
    padding-left:14px;
    font-size:14px;
    font-weight:bold;
}

body{
    background:#e8e1dc;
}

@media(max-width:900px){
    .dash-stats,
    .dash-main{
        grid-template-columns:1fr;
    }

    .dash-hero h1{
        font-size:36px;
    }
}
.dash-tech{
    background:white;
    margin-top:28px;
    padding:32px 36px;
    border-radius:10px;
    box-shadow:0 12px 25px rgba(0,0,0,.07);
}

.dash-tech h2{
    color:#4e4d63;
    font-size:30px;
    font-weight:bold;
    margin-bottom:25px;
}

.dash-tech-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:35px;
}

.dash-tech-grid span{
    font-size:11px;
    letter-spacing:3px;
    color:#d7cfd2;
    font-weight:bold;
}

.dash-tech-grid p{
    color:#e82f45;
    font-size:18px;
    font-weight:bold;
    margin-top:8px;
}

@media(max-width:900px){
    .dash-tech-grid{
        grid-template-columns:1fr;
    }
}
.btn-logout{
    width:100%;
    margin-top:25px;
    background:white;
    color:#e82f45;
    border:none;
    padding:12px;
    border-radius:8px;
    font-weight:bold;
    font-size:15px;
    transition:.3s;
}

.btn-logout:hover{
    background:#f5f5f5;
    transform:translateY(-2px);
}
</style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
</html>
