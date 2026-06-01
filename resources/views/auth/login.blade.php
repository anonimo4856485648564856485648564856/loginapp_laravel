@extends('layouts.app')

@section('content')
<div class="auth-wrapper">
    <div class="auth-box">

        <div class="auth-left">
            <div class="brand">
                <div class="brand-circle">A</div>
                <div>
                    <h3>APPLOGIN</h3>
                    <span>AUTHENTICATION SYSTEM</span>
                </div>
            </div>

            <h1>Acceso seguro a la plataforma académica</h1>

            <p>
                Sistema web desarrollado con Laravel, MySQL, sesiones protegidas
                y autenticación mediante Google OAuth.
            </p>

            <div class="quote">
                Seguridad, organización y control de acceso para usuarios registrados.
            </div>

            <small>© {{ date('Y') }} AppLogin — Desarrollado por Pedro Taboada</small>
        </div>

        <div class="auth-right">
            <div class="form-card">
                <span class="overline">PORTAL DE ACCESO</span>
                <h2>Bienvenido</h2>
                <p>Ingresa tus credenciales para continuar.</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required autofocus>

                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>

                    <button class="btn-main" type="submit">LOGIN</button>

                    <a href="{{ route('login.google') }}" class="btn-google mt-3">
                        Continuar con Google
                    </a>

                    <div class="auth-links">
                        <a href="{{ route('register') }}">REGISTER</a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection