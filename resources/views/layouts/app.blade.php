@extends('laravel-usp-theme::master')

@section('title')
    CDD - Biblioteca Florestan Fernandes
@endsection

@section('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Detalhe moderno do termo CDD (T-008) — escopo restrito ao modal. */
        .cdd-detail-modal .modal-dialog {
            max-width: 780px;
        }

        .cdd-detail-modal .modal-content {
            border: 0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(15, 23, 42, .22);
        }

        .cdd-detail-inner {
            position: relative;
            background: #fff;
            color: #1f2937;
        }

        .cdd-detail-close {
            position: absolute;
            top: 14px;
            right: 20px;
            z-index: 2;
            width: 36px;
            height: 36px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: #9ca3af;
            font-size: 1.75rem;
            line-height: 1;
            cursor: pointer;
        }

        .cdd-detail-close:hover {
            background: #f3f4f6;
            color: #374151;
        }

        .cdd-detail-close:focus {
            background: #f3f4f6;
            color: #374151;
            outline: 2px solid #2563eb;
            outline-offset: 2px;
        }

        .cdd-detail-header {
            padding: 28px 32px 0;
        }

        .cdd-detail-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #eaf2ff;
            color: #1d4ed8;
            font-size: .8125rem;
            font-weight: 600;
        }

        .cdd-detail-heading {
            padding: 16px 32px 0;
        }

        .cdd-detail-title {
            margin: 0;
            color: #111827;
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.12;
            letter-spacing: .01em;
            overflow-wrap: anywhere;
        }

        .cdd-detail-period {
            margin: 6px 0 0;
            color: #6b7280;
            font-size: 1rem;
        }

        .cdd-detail-divider {
            margin: 24px 0 0;
            border-top: 1px solid #e5e7eb;
        }

        .cdd-detail-body {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 190px;
            gap: 32px;
            padding: 24px 32px 8px;
        }

        .cdd-detail-section + .cdd-detail-section {
            margin-top: 24px;
        }

        .cdd-detail-section-label,
        .cdd-detail-cdd-label {
            margin-bottom: 10px;
            color: #6b7280;
            font-size: .8125rem;
            font-weight: 600;
        }

        .cdd-detail-status {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .cdd-detail-status-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border: 1px solid #fed7aa;
            border-radius: 999px;
            background: #fff7ed;
            color: #9a3412;
            font-size: .8125rem;
            font-weight: 600;
        }

        .cdd-detail-status-chip.is-ok {
            border-color: #a7f3d0;
            background: #ecfdf5;
            color: #047857;
        }

        .cdd-detail-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .cdd-detail-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .cdd-detail-list-item {
            padding: 10px 14px;
            border-radius: 8px;
            background: #f3f4f6;
            color: #374151;
            font-size: .9rem;
            overflow-wrap: anywhere;
        }

        .cdd-detail-cdd-card {
            align-self: start;
            padding: 16px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #fff;
        }

        .cdd-detail-cdd-values {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .cdd-detail-cdd-value {
            display: block;
            color: #1e3a8a;
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .cdd-detail-obs-text {
            margin: 0;
            color: #374151;
            line-height: 1.6;
        }

        .cdd-detail-empty {
            color: #9ca3af;
            font-size: .9rem;
            font-style: italic;
        }

        .cdd-detail-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 24px;
            margin-top: 24px;
            padding: 18px 32px;
            border-top: 1px solid #e5e7eb;
            background: #f9fafb;
            color: #6b7280;
            font-size: .8125rem;
        }

        .cdd-detail-footer strong {
            color: #374151;
            font-weight: 600;
        }

        .cdd-detail-footer-origin {
            margin-left: auto;
        }

        .cdd-detail-error {
            padding: 40px 32px;
            color: #b91c1c;
        }

        /* Botão "Sair": mantém fundo e contraste no estado de clique (:active),
           evitando que o texto branco fique invisível sobre fundo transparente. */
        #skin_login_bar .login_logout_link:active {
            background-color: var(--fflch-blue-800, #041f52);
            color: #fff;
        }

        @media (max-width: 767.98px) {
            .cdd-detail-header,
            .cdd-detail-heading,
            .cdd-detail-footer {
                padding-left: 20px;
                padding-right: 20px;
            }

            .cdd-detail-body {
                grid-template-columns: 1fr;
                gap: 24px;
                padding: 20px 20px 8px;
            }

            .cdd-detail-title {
                font-size: 1.6rem;
            }

            .cdd-detail-footer {
                gap: 10px;
            }

            .cdd-detail-footer-origin {
                margin-left: 0;
            }
        }
    </style>
@endsection

@section('header')
    <!-- Header Statistics Dashboard -->
    <div class="d-none d-lg-flex align-items-center ms-auto me-3 gap-3">
        <div class="header-stat-card">
            <i class="fa fa-book text-primary"></i>
            <div class="stat-content">
                <span class="stat-number">{{ $stats['total_termos'] ?? 0 }}</span>
                <span class="stat-label">Termos</span>
            </div>
        </div>
        @can('admin')
        <div class="header-stat-card">
            <i class="fa fa-users text-primary"></i>
            <div class="stat-content">
                <span class="stat-number">{{ $stats['total_users'] ?? 0 }}</span>
                <span class="stat-label">Usuários</span>
            </div>
        </div>
        <div class="header-stat-card">
            <i class="fa fa-user-shield text-primary"></i>
            <div class="stat-content">
                <span class="stat-number">{{ $stats['total_grupos'] ?? 0 }}</span>
                <span class="stat-label">Grupos</span>
            </div>
        </div>
        <div class="header-stat-card">
            <i class="fa fa-key text-primary"></i>
            <div class="stat-content">
                <span class="stat-number">{{ $stats['total_acessos'] ?? 0 }}</span>
                <span class="stat-label">Acessos</span>
            </div>
        </div>
        @endcan
    </div>
@endsection

@auth
@section('user_info')
    <div class="d-flex align-items-center">
        <img src="{{ asset('images/perfil/sem-foto.jpg') }}" class="rounded-circle" width="32" height="32" alt="Avatar">
        <span class="ms-2">{{ Auth::user()->name }}</span>
    </div>
@endsection
@endauth

@section('content')
    @yield('conteudo')
@endsection

@section('footer')
    Copyright © {{ date('Y') }} <a href="javascript:void(0);" class="text-primary"> - CDD - Biblioteca Florestan Fernandes - </a>. Todos os direitos reservados
@endsection

@section('javascripts_bottom')
    @parent
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection
