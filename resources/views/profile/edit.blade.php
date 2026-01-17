@extends('layouts.dashboard')

@section('title', 'Meu Perfil')

@push('styles')
    <style>
        .profile-container {
            padding-left: 280px;
            box-sizing: border-box;
            display: flex;
            justify-content: flex-start;
            width: 100%;
            min-height: 100vh;
        }

        .profile-wrapper {
            width: 100%;
            max-width: 1200px;
            padding: 40px 40px;
            box-sizing: border-box;
        }

        .profile-header {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 40px;
            text-align: center;
        }

        .profile-title {
            font-size: 32px;
            font-weight: 700;
            color: var(--color-dark);
            margin: 0;
        }

        .profile-section {
            background: white;
            border-radius: 12px;
            padding: 36px;
            margin-bottom: 28px;
            border: 1px solid var(--color-gray-200);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .section-header {
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 2px solid var(--color-gray-100);
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--color-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title i {
            color: var(--color-primary);
            font-size: 22px;
        }

        .section-description {
            font-size: 14px;
            color: var(--color-gray-600);
            margin: 8px 0 0 0;
        }

        .form-section {
            display: grid;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-label {
            font-weight: 600;
            color: var(--color-gray-700);
            font-size: 14px;
        }

        .form-control {
            padding: 12px 16px;
            border: 1px solid var(--color-gray-300);
            border-radius: 8px;
            font-size: 14px;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(147, 112, 219, 0.1);
            outline: none;
        }

        .form-error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 4px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--color-gray-200);
        }

        .btn-save {
            background: var(--color-primary);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            font-size: 14px;
        }

        .btn-save:hover {
            background: var(--color-primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(147, 112, 219, 0.3);
        }

        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            font-size: 14px;
        }

        .btn-delete:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }

        .status-message {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 16px;
        }

        .status-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .verification-section {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 14px;
            color: #856404;
            margin: 16px 0;
        }

        .verification-section a {
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .verification-section a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .profile-container {
                padding-left: 0;
            }

            .profile-section {
                padding: 20px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn-save,
            .btn-delete {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    <div class="profile-container">
        <div class="profile-wrapper">
            <div class="profile-header">
                <h1 class="fw-bold text-dark" style="font-size: 3rem; margin-bottom: 10px; text-align: center;">
                    <i class="fas fa-user" style="margin-right: 12px; color: var(--color-primary);"></i>
                    Meu Perfil
                </h1>
            </div>

        @if (session('status') === 'profile-updated')
            <div class="status-message status-success">
                <i class="fas fa-check-circle me-2"></i>
                Perfil atualizado com sucesso!
            </div>
        @endif

        <!-- Update Profile Information -->
        <div class="profile-section">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-info-circle"></i>
                    Informações do Perfil
                </h2>
                <p class="section-description">Atualize suas informações pessoais e endereço de e-mail</p>
            </div>
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- Update Password -->
        <div class="profile-section">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-lock"></i>
                    Alterar Senha
                </h2>
                <p class="section-description">Mantenha sua conta segura com uma senha forte</p>
            </div>
            @include('profile.partials.update-password-form')
        </div>

        <!-- Delete Account -->
        <div class="profile-section">
            <div class="section-header">
                <h2 class="section-title" style="color: #dc3545;">
                    <i class="fas fa-exclamation-triangle"></i>
                    Deletar Conta
                </h2>
                <p class="section-description">Remova sua conta permanentemente</p>
            </div>
            @include('profile.partials.delete-user-form')
        </div>
        </div>
    </div>
@endsection
