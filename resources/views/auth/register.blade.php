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

            <h1>Registro seguro de usuarios académicos</h1>

            <p>
                Crea una cuenta para acceder al sistema académico con protección
                de sesiones y almacenamiento seguro en MySQL.
            </p>

            <div class="quote">
                Plataforma moderna para gestionar usuarios registrados.
            </div>

            <small>© {{ date('Y') }} AppLogin — Desarrollado por Pedro Taboada</small>
        </div>

        <div class="auth-right">
            <div class="form-card">
                <span class="overline">REGISTRO DE ACCESO</span>
                <h2>Crear cuenta</h2>
                <p>Completa tus datos para registrarte.</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <label>Nombre</label>
                    <input type="text" name="name" class="form-control" required>

                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>

                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>

                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>

                    <button class="btn-main" type="submit">REGISTER</button>

                    <div class="auth-links">
                        <a href="{{ route('login') }}">LOGIN</a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection