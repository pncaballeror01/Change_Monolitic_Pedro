@extends('layouts.public')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <h2 class="fw-bold mb-4 text-dark border-bottom pb-2">Mi Perfil</h2>

                <div class="card shadow-sm border-0 mb-4 rounded-3">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Información del Perfil</h4>
                        <p class="text-muted small mb-4">Actualiza tu nombre y correo electrónico.</p>

                        {{-- formulario --}}
                        <div class="bootstrap-form-wrapper">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>
                </div>

                {{-- CAMBIAR CONTRASEÑA --}}
                <div class="card shadow-sm border-0 mb-4 rounded-3">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Cambiar Contraseña</h4>
                        <p class="text-muted small mb-4">Asegúrate de usar una contraseña larga y segura.</p>

                        <div class="bootstrap-form-wrapper">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>
                </div>

                {{-- BORRAR CUENTA --}}
                <div class="card shadow-sm border-0 mb-4 rounded-3 bg-danger bg-opacity-10">
                    <div class="card-body p-4">
                        <h4 class="fw-bold text-danger mb-3">Zona de Peligro</h4>
                        <p class="text-muted small mb-4">Una vez que borres tu cuenta, no hay vuelta atrás.</p>

                        <div class="bootstrap-form-wrapper">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <style>
        .bootstrap-form-wrapper input[type="text"],
        .bootstrap-form-wrapper input[type="email"],
        .bootstrap-form-wrapper input[type="password"] {
            display: block;
            width: 100%;
            padding: .375rem .75rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: #212529;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: .25rem;
            margin-bottom: 1rem;
        }
        .bootstrap-form-wrapper button {
            background-color: #333;
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            border: none;
            font-weight: bold;
        }
        .bootstrap-form-wrapper label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }
    </style>
@endsection
