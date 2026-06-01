
@extends('layouts.app')

@section('content')
<div class="dash-page">

    <section class="dash-hero">
        <span>PANEL INSTITUCIONAL</span>
        <h1>Bienvenido, {{ Auth::user()->name }}</h1>
        <p>
            Sistema web de autenticación desarrollado con Laravel, MySQL,
            sesiones protegidas y Google OAuth.
        </p>
    </section>

    <section class="dash-stats">
        <div class="dash-card">
            <span>ESTADO</span>
            <h3>Activo</h3>
            <p>Sesión iniciada correctamente.</p>
        </div>

        <div class="dash-card">
            <span>USUARIOS</span>
            <h3>Registro</h3>
            <p>Gestión de cuentas de usuario.</p>
        </div>

        <div class="dash-card">
            <span>OAUTH</span>
            <h3>Google</h3>
            <p>Inicio de sesión con Google.</p>
        </div>

        <div class="dash-card">
            <span>BASE DE DATOS</span>
            <h3>MySQL</h3>
            <p>Usuarios y sesiones almacenados.</p>
        </div>
    </section>

    <section class="dash-main">
        <div class="dash-summary">
            <h2>Resumen del sistema</h2>

            <div class="dash-item">
                <h4>Autenticación segura</h4>
                <p>Permite iniciar sesión mediante correo y contraseña protegida.</p>
            </div>

            <div class="dash-item">
                <h4>Registro de usuarios</h4>
                <p>Guarda nuevos usuarios en la base de datos MySQL.</p>
            </div>

            <div class="dash-item">
                <h4>Google OAuth</h4>
                <p>Permite el acceso mediante una cuenta de Google usando Laravel Socialite.</p>
            </div>

            <div class="dash-item">
                <h4>Protección de rutas</h4>
                <p>Evita accesos no autorizados mediante middleware de Laravel.</p>
            </div>
        </div>

        <aside class="dash-user">
            <div class="dash-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <h3>Usuario actual</h3>

            <span>NOMBRE</span>
            <p>{{ Auth::user()->name }}</p>

            <span>CORREO</span>
            <p>{{ Auth::user()->email }}</p>

            <div class="dash-session">
                Sesión activa y protegida correctamente.
            </div>
            <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn-logout">
        Cerrar Sesión
    </button>
</form>
        </aside>
    </section>
<section class="dash-tech">
    <h2>Información técnica del proyecto</h2>

    <div class="dash-tech-grid">
        <div>
            <span>FRAMEWORK</span>
            <p>Laravel 12</p>
        </div>

        <div>
            <span>BASE DE DATOS</span>
            <p>MySQL / HeidiSQL</p>
        </div>

        <div>
            <span>AUTENTICACIÓN</span>
            <p>Laravel UI + Google Socialite</p>
        </div>
    </div>
</section>
</div>
@endsection