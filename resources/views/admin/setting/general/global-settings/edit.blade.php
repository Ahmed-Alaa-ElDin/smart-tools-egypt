@extends('layouts.admin.admin', ['activeSection' => 'Site Control', 'activePage' => '', 'titlePage' => __('admin/sitePages.Global Settings')])

@push('css')
    <style>
        .gs-page {
            --gs-primary: #ba0024;
            --gs-primary-dark: #95001d;
            --gs-primary-soft: #fef2f2;
            --gs-success: #4caf50;
            --gs-success-dark: #3d8c40;
            --gs-surface: #ffffff;
            --gs-border: #e5e7eb;
            --gs-input-border: #d1d5db;
            --gs-text: #0f172a;
            --gs-label: #334155;
            --gs-muted: #64748b;
            --gs-radius: 14px;
            --gs-shadow: 0 1px 3px rgba(15, 23, 42, 0.06), 0 1px 2px rgba(15, 23, 42, 0.04);
            color: var(--gs-text);
            text-align: start;
        }

        html[dir="rtl"] .gs-page {
            font-family: 'Cairo', sans-serif;
        }

        html[dir="ltr"] .gs-page {
            font-family: 'Lato', sans-serif;
        }

        html[dir="rtl"] .gs-dir-icon {
            transform: scaleX(-1);
        }

        /* Header Card */
        .gs-header {
            background: linear-gradient(135deg, #ba0024 0%, #8f001c 100%);
            border-radius: var(--gs-radius);
            padding: 1.35rem 1.5rem;
            color: #ffffff;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            box-shadow: 0 8px 20px -6px rgba(186, 0, 36, 0.35);
            margin-bottom: 1.25rem;
        }

        .gs-header-main {
            display: flex;
            align-items: center;
            gap: 1rem;
            min-width: 0;
        }

        .gs-header-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.24);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .gs-header-icon .material-icons {
            font-size: 26px;
            color: #ffffff;
        }

        .gs-header-title {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
            line-height: 1.3;
            color: #ffffff;
        }

        .gs-header-subtitle {
            margin: 0.2rem 0 0;
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.45;
        }

        .gs-header-back {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.55rem 1rem;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 700;
            text-decoration: none;
            transition: background-color 0.15s ease, transform 0.15s ease;
            flex-shrink: 0;
        }

        .gs-header-back:hover,
        .gs-header-back:focus {
            background: rgba(255, 255, 255, 0.26);
            color: #ffffff;
            text-decoration: none;
        }

        .gs-header-back .material-icons {
            font-size: 18px;
        }

        /* Quick Section Navigation Pills */
        .gs-nav-pills {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            overflow-x: auto;
            padding: 0.25rem 0.1rem 0.75rem;
            margin-bottom: 0.75rem;
            scrollbar-width: thin;
        }

        .gs-nav-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 0.9rem;
            border-radius: 999px;
            background: var(--gs-surface);
            border: 1px solid var(--gs-border);
            color: var(--gs-label);
            font-size: 0.82rem;
            font-weight: 700;
            white-space: nowrap;
            text-decoration: none;
            box-shadow: var(--gs-shadow);
            transition: all 0.15s ease;
        }

        .gs-nav-pill .material-icons {
            font-size: 17px;
            color: var(--gs-muted);
            transition: color 0.15s ease;
        }

        .gs-nav-pill:hover,
        .gs-nav-pill:focus {
            border-color: rgba(186, 0, 36, 0.35);
            color: var(--gs-primary);
            background: #fff8f8;
            text-decoration: none;
        }

        .gs-nav-pill:hover .material-icons,
        .gs-nav-pill:focus .material-icons {
            color: var(--gs-primary);
        }

        .gs-nav-pill.is-active {
            background: var(--gs-primary);
            border-color: var(--gs-primary);
            color: #ffffff;
        }

        .gs-nav-pill.is-active .material-icons {
            color: #ffffff;
        }

        /* Validation Summary Banner */
        .gs-alert-danger {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.95rem 1.15rem;
            border-radius: 12px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            margin-bottom: 1.25rem;
            font-size: 0.88rem;
            font-weight: 600;
        }

        .gs-alert-danger .material-icons {
            font-size: 20px;
            color: #dc2626;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* Layout Grids */
        .gs-stack {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .gs-grid-2 {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 1.25rem;
        }

        @media (min-width: 992px) {
            .gs-grid-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        .gs-fields-2 {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 1rem;
        }

        @media (min-width: 576px) {
            .gs-fields-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        .gs-fields-3 {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 1rem;
        }

        @media (min-width: 640px) {
            .gs-fields-3 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 992px) {
            .gs-fields-3 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        .gs-offer-fields {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 1rem;
        }

        @media (min-width: 640px) {
            .gs-offer-fields {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 992px) {
            .gs-offer-fields {
                grid-template-columns: minmax(0, 1.35fr) minmax(0, 1.35fr) minmax(0, 1fr);
            }
        }

        /* Section Cards */
        .gs-card {
            background: var(--gs-surface);
            border: 1px solid var(--gs-border);
            border-radius: var(--gs-radius);
            box-shadow: var(--gs-shadow);
            overflow: hidden;
            scroll-margin-top: 90px;
        }

        .gs-card-header {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 1.1rem 1.35rem;
            border-bottom: 1px solid #f1f5f9;
            background: #fcfcfd;
        }

        .gs-card-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .gs-card-icon .material-icons {
            font-size: 21px;
        }

        .gs-icon-blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .gs-icon-amber {
            background: #fffbeb;
            color: #d97706;
        }

        .gs-icon-crimson {
            background: #fef2f2;
            color: #ba0024;
        }

        .gs-icon-emerald {
            background: #ecfdf5;
            color: #059669;
        }

        .gs-icon-indigo {
            background: #eef2ff;
            color: #4f46e5;
        }

        .gs-card-title {
            margin: 0;
            font-size: 1.02rem;
            font-weight: 700;
            color: var(--gs-text);
            line-height: 1.3;
        }

        .gs-card-desc {
            margin: 0.15rem 0 0;
            font-size: 0.8rem;
            color: var(--gs-muted);
            line-height: 1.4;
        }

        .gs-card-body {
            padding: 1.25rem 1.35rem;
        }

        /* Form Fields */
        .gs-field {
            display: flex;
            flex-direction: column;
        }

        .gs-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.45rem;
            font-size: 0.83rem;
            font-weight: 700;
            color: var(--gs-label);
            text-align: start;
        }

        .gs-lang-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.1rem 0.45rem;
            border-radius: 6px;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            line-height: 1.3;
        }

        .gs-lang-ar {
            background: #fef2f2;
            color: #ba0024;
            border: 1px solid #fecaca;
        }

        .gs-lang-en {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .gs-input-group {
            display: flex;
            align-items: stretch;
            border: 1px solid var(--gs-input-border);
            border-radius: 10px;
            background: #ffffff;
            overflow: hidden;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .gs-input-group:focus-within {
            border-color: var(--gs-primary);
            box-shadow: 0 0 0 3px rgba(186, 0, 36, 0.12);
        }

        .gs-input-group.gs-input-error {
            border-color: #dc2626;
        }

        .gs-input-group.gs-input-error:focus-within {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
        }

        .gs-input {
            background: transparent;
            background-image: none;
            border: 0;
            box-shadow: none;
            padding: 0.625rem 0.85rem;
            font-size: 0.9rem;
            line-height: 1.4;
            color: var(--gs-text);
            min-width: 0;
            width: 100%;
            outline: none;
        }

        .gs-input:focus {
            outline: none;
            box-shadow: none;
            background-image: none;
        }

        .gs-input-ltr {
            direction: ltr;
            unicode-bidi: isolate;
            text-align: start;
        }

        html[dir="rtl"] .gs-input-ltr {
            text-align: left;
        }

        .gs-addon {
            background: #f8fafc;
            color: #475569;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0 0.75rem;
            display: inline-flex;
            align-items: center;
            border-inline-start: 1px solid var(--gs-border);
            white-space: nowrap;
            user-select: none;
            flex-shrink: 0;
        }

        .gs-prefix-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            flex-shrink: 0;
            background: #f8fafc;
            border-inline-end: 1px solid var(--gs-border);
        }

        .gs-prefix-icon svg {
            width: 18px;
            height: 18px;
            display: block;
        }

        .gs-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            width: 100%;
            border: 1px solid var(--gs-input-border);
            border-radius: 10px;
            background-color: #ffffff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-size: 16px 16px;
            padding: 0.625rem 0.85rem;
            padding-inline-end: 2.5rem;
            font-size: 0.9rem;
            line-height: 1.4;
            color: var(--gs-text);
            cursor: pointer;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        html[dir="ltr"] .gs-select {
            background-position: right 0.75rem center;
        }

        html[dir="rtl"] .gs-select {
            background-position: left 0.75rem center;
        }

        .gs-select:focus {
            outline: none;
            border-color: var(--gs-primary);
            box-shadow: 0 0 0 3px rgba(186, 0, 36, 0.12);
        }

        .gs-select.gs-input-error {
            border-color: #dc2626;
        }

        .gs-hint {
            margin: 0.4rem 0 0;
            font-size: 0.76rem;
            color: var(--gs-muted);
            line-height: 1.4;
        }

        .gs-error-msg {
            margin: 0.4rem 0 0;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.78rem;
            font-weight: 600;
            color: #dc2626;
            line-height: 1.35;
        }

        .gs-error-msg .material-icons {
            font-size: 15px;
            flex-shrink: 0;
        }

        /* Toggle Switch Box */
        .gs-toggle-box {
            margin-top: 1.15rem;
            padding: 0.95rem 1.1rem;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid var(--gs-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .gs-toggle-text {
            display: flex;
            flex-direction: column;
            gap: 0.15rem;
            cursor: pointer;
            margin: 0;
        }

        .gs-toggle-title {
            font-size: 0.87rem;
            font-weight: 700;
            color: var(--gs-text);
        }

        .gs-toggle-hint {
            font-size: 0.77rem;
            color: var(--gs-muted);
        }

        .gs-switch {
            position: relative;
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
            cursor: pointer;
            margin: 0;
        }

        .gs-switch-input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .gs-switch-track {
            position: relative;
            width: 46px;
            height: 26px;
            border-radius: 999px;
            background: #cbd5e1;
            transition: background-color 0.2s ease, box-shadow 0.2s ease;
            display: inline-block;
        }

        .gs-switch-thumb {
            position: absolute;
            top: 3px;
            width: 20px;
            height: 20px;
            border-radius: 999px;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.25);
            transition: transform 0.2s ease;
        }

        html[dir="ltr"] .gs-switch-thumb {
            left: 3px;
        }

        html[dir="rtl"] .gs-switch-thumb {
            right: 3px;
        }

        .gs-switch-input:checked + .gs-switch-track {
            background: var(--gs-primary);
        }

        .gs-switch-input:focus-visible + .gs-switch-track {
            box-shadow: 0 0 0 3px rgba(186, 0, 36, 0.2);
        }

        html[dir="ltr"] .gs-switch-input:checked + .gs-switch-track .gs-switch-thumb {
            transform: translateX(20px);
        }

        html[dir="rtl"] .gs-switch-input:checked + .gs-switch-track .gs-switch-thumb {
            transform: translateX(-20px);
        }

        /* Special Offers Sub-Blocks */
        .gs-offers-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .gs-offer-block {
            border: 1px solid var(--gs-border);
            border-radius: 12px;
            padding: 1.1rem 1.15rem;
            background: #f9fafb;
        }

        .gs-offer-title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 0 0 0.9rem;
            font-size: 0.93rem;
            font-weight: 700;
            color: var(--gs-text);
        }

        .gs-offer-title .material-icons {
            font-size: 19px;
            color: var(--gs-primary);
        }

        /* Sticky Footer Action Bar */
        .gs-sticky-actions {
            position: sticky;
            bottom: 14px;
            z-index: 20;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border: 1px solid var(--gs-border);
            border-radius: var(--gs-radius);
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.12);
            padding: 0.9rem 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .gs-sticky-hint {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.82rem;
            color: var(--gs-muted);
            font-weight: 600;
        }

        .gs-sticky-hint .material-icons {
            font-size: 18px;
            color: var(--gs-muted);
        }

        .gs-actions-group {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            margin-inline-start: auto;
        }

        .gs-btn-cancel {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.6rem 1.15rem;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #334155;
            font-size: 0.86rem;
            font-weight: 700;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .gs-btn-cancel:hover,
        .gs-btn-cancel:focus {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #0f172a;
            text-decoration: none;
        }

        .gs-btn-submit {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.62rem 1.4rem;
            border-radius: 10px;
            border: 0;
            background: var(--gs-success);
            color: #ffffff;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px -2px rgba(76, 175, 80, 0.35);
            transition: background-color 0.15s ease, transform 0.15s ease;
        }

        .gs-btn-submit:hover,
        .gs-btn-submit:focus {
            background: var(--gs-success-dark);
            outline: none;
        }

        .gs-btn-submit .material-icons,
        .gs-btn-cancel .material-icons {
            font-size: 18px;
        }
    </style>
@endpush

@section('content')
    <div class="content">
        <div class="container-fluid gs-page">
            {{-- Breadcrumb --}}
            <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb text-sm">
                    <li class="breadcrumb-item hover:text-primary">
                        <a href="{{ route('admin.dashboard') }}">
                            {{ __('admin/sitePages.Dashboard') }}
                        </a>
                    </li>

                    <li class="breadcrumb-item hover:text-primary">
                        <a href="{{ route('admin.setting.general') }}">
                            {{ __('admin/sitePages.General Settings') }}
                        </a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">
                        {{ __('admin/sitePages.Global Settings') }}
                    </li>
                </ol>
            </nav>

            {{-- Page Header Card --}}
            <div class="gs-header">
                <div class="gs-header-main">
                    <div class="gs-header-icon">
                        <span class="material-icons">settings</span>
                    </div>
                    <div>
                        <h1 class="gs-header-title">{{ __('admin/sitePages.Global Settings') }}</h1>
                        <p class="gs-header-subtitle">
                            {{ __('admin/sitePages.Here you can edit the global settings of the website') }}
                        </p>
                    </div>
                </div>

                <a href="{{ route('admin.setting.general') }}" class="gs-header-back">
                    <span class="material-icons gs-dir-icon">arrow_back</span>
                    <span>{{ __('admin/usersPages.Back') }}</span>
                </a>
            </div>

            {{-- Quick Section Navigation --}}
            <nav class="gs-nav-pills" aria-label="{{ __('admin/sitePages.Global Settings') }}">
                <a href="#section-pagination" class="gs-nav-pill is-active">
                    <span class="material-icons">view_list</span>
                    <span>{{ __('admin/sitePages.Pagination') }}</span>
                </a>
                <a href="#section-points" class="gs-nav-pill">
                    <span class="material-icons">stars</span>
                    <span>{{ __('admin/sitePages.Points') }}</span>
                </a>
                <a href="#section-orders" class="gs-nav-pill">
                    <span class="material-icons">local_shipping</span>
                    <span>{{ __('admin/sitePages.Orders, Shipping & Returns') }}</span>
                </a>
                <a href="#section-offers" class="gs-nav-pill">
                    <span class="material-icons">local_offer</span>
                    <span>{{ __('admin/sitePages.Special Offers') }}</span>
                </a>
                <a href="#section-contact" class="gs-nav-pill">
                    <span class="material-icons">forum</span>
                    <span>{{ __('admin/sitePages.Contact Information') }}</span>
                </a>
            </nav>

            {{-- Validation Errors Summary --}}
            @if ($errors->any())
                <div class="gs-alert-danger" role="alert">
                    <span class="material-icons">error_outline</span>
                    <div>{{ __('admin/sitePages.Please review the highlighted fields below') }}</div>
                </div>
            @endif

            {{-- Global Settings Form --}}
            <form action="{{ route('admin.setting.general.global-settings.update') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="gs-stack">
                    {{-- Row 1: Pagination & Points --}}
                    <div class="gs-grid-2">
                        {{-- Pagination Card --}}
                        <section id="section-pagination" class="gs-card">
                            <div class="gs-card-header">
                                <div class="gs-card-icon gs-icon-blue">
                                    <span class="material-icons">view_list</span>
                                </div>
                                <div>
                                    <h2 class="gs-card-title">{{ __('admin/sitePages.Pagination') }}</h2>
                                    <p class="gs-card-desc">{{ __('admin/sitePages.Pagination Description') }}</p>
                                </div>
                            </div>

                            <div class="gs-card-body">
                                <div class="gs-fields-2">
                                    {{-- Admin Pagination --}}
                                    <div class="gs-field">
                                        <label for="back_pagination" class="gs-label">
                                            <span>{{ __('admin/sitePages.Admin Pagination') }}</span>
                                        </label>
                                        <select name="back_pagination" id="back_pagination"
                                            class="gs-select @error('back_pagination') gs-input-error @enderror">
                                            @foreach ([5, 10, 25, 50, 100] as $option)
                                                <option value="{{ $option }}" @selected(old('back_pagination', $settings->back_pagination) == $option)>
                                                    {{ $option }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('back_pagination')
                                            <p class="gs-error-msg">
                                                <span class="material-icons">error_outline</span>
                                                <span>{{ $message }}</span>
                                            </p>
                                        @enderror
                                    </div>

                                    {{-- Front Pagination --}}
                                    <div class="gs-field">
                                        <label for="front_pagination" class="gs-label">
                                            <span>{{ __('admin/sitePages.User Pagination') }}</span>
                                        </label>
                                        <div class="gs-input-group @error('front_pagination') gs-input-error @enderror">
                                            <input type="number" name="front_pagination" id="front_pagination"
                                                min="1" dir="ltr" class="gs-input gs-input-ltr"
                                                value="{{ old('front_pagination', $settings->front_pagination) }}">
                                            <span class="gs-addon">{{ __('admin/sitePages.Unit Items') }}</span>
                                        </div>
                                        @error('front_pagination')
                                            <p class="gs-error-msg">
                                                <span class="material-icons">error_outline</span>
                                                <span>{{ $message }}</span>
                                            </p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </section>

                        {{-- Points Card --}}
                        <section id="section-points" class="gs-card">
                            <div class="gs-card-header">
                                <div class="gs-card-icon gs-icon-amber">
                                    <span class="material-icons">stars</span>
                                </div>
                                <div>
                                    <h2 class="gs-card-title">{{ __('admin/sitePages.Points') }}</h2>
                                    <p class="gs-card-desc">{{ __('admin/sitePages.Points Description') }}</p>
                                </div>
                            </div>

                            <div class="gs-card-body">
                                <div class="gs-fields-2">
                                    {{-- Points Conversion Rate --}}
                                    <div class="gs-field">
                                        <label for="points_conversion_rate" class="gs-label">
                                            <span>{{ __('admin/sitePages.Points Conversion Rate') }}</span>
                                        </label>
                                        <div class="gs-input-group @error('points_conversion_rate') gs-input-error @enderror">
                                            <input type="number" name="points_conversion_rate" id="points_conversion_rate"
                                                dir="ltr" step="0.01" min="0" class="gs-input gs-input-ltr"
                                                value="{{ old('points_conversion_rate', $settings->points_conversion_rate) }}">
                                            <span class="gs-addon">{{ __('admin/sitePages.Unit EGP') }}</span>
                                        </div>
                                        @error('points_conversion_rate')
                                            <p class="gs-error-msg">
                                                <span class="material-icons">error_outline</span>
                                                <span>{{ $message }}</span>
                                            </p>
                                        @enderror
                                    </div>

                                    {{-- Points Expiry --}}
                                    <div class="gs-field">
                                        <label for="points_expiry" class="gs-label">
                                            <span>{{ __('admin/sitePages.Points Expiry') }}</span>
                                        </label>
                                        <div class="gs-input-group @error('points_expiry') gs-input-error @enderror">
                                            <input type="number" name="points_expiry" id="points_expiry"
                                                min="0" dir="ltr" class="gs-input gs-input-ltr"
                                                value="{{ old('points_expiry', $settings->points_expiry) }}">
                                            <span class="gs-addon">{{ __('admin/sitePages.Unit Days') }}</span>
                                        </div>
                                        @error('points_expiry')
                                            <p class="gs-error-msg">
                                                <span class="material-icons">error_outline</span>
                                                <span>{{ $message }}</span>
                                            </p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- Row 2: Orders, Shipping & Returns --}}
                    <section id="section-orders" class="gs-card">
                        <div class="gs-card-header">
                            <div class="gs-card-icon gs-icon-crimson">
                                <span class="material-icons">local_shipping</span>
                            </div>
                            <div>
                                <h2 class="gs-card-title">{{ __('admin/sitePages.Orders, Shipping & Returns') }}</h2>
                                <p class="gs-card-desc">{{ __('admin/sitePages.Orders Policies Description') }}</p>
                            </div>
                        </div>

                        <div class="gs-card-body">
                            <div class="gs-fields-3">
                                {{-- Return Period --}}
                                <div class="gs-field">
                                    <label for="return_period" class="gs-label">
                                        <span>{{ __('admin/sitePages.Return Period') }}</span>
                                    </label>
                                    <div class="gs-input-group @error('return_period') gs-input-error @enderror">
                                        <input type="number" name="return_period" id="return_period"
                                            min="0" dir="ltr" class="gs-input gs-input-ltr"
                                            value="{{ old('return_period', $settings->return_period) }}">
                                        <span class="gs-addon">{{ __('admin/sitePages.Unit Days') }}</span>
                                    </div>
                                    @error('return_period')
                                        <p class="gs-error-msg">
                                            <span class="material-icons">error_outline</span>
                                            <span>{{ $message }}</span>
                                        </p>
                                    @enderror
                                </div>

                                {{-- Allow To Open Package Price --}}
                                <div class="gs-field">
                                    <label for="allow_to_open_package_price" class="gs-label">
                                        <span>{{ __('admin/sitePages.Allow To Open Package Price') }}</span>
                                    </label>
                                    <div class="gs-input-group @error('allow_to_open_package_price') gs-input-error @enderror">
                                        <input type="number" name="allow_to_open_package_price"
                                            id="allow_to_open_package_price" step="0.01" min="0" dir="ltr"
                                            class="gs-input gs-input-ltr"
                                            value="{{ old('allow_to_open_package_price', $settings->allow_to_open_package_price) }}">
                                        <span class="gs-addon">{{ __('admin/sitePages.Unit EGP') }}</span>
                                    </div>
                                    @error('allow_to_open_package_price')
                                        <p class="gs-error-msg">
                                            <span class="material-icons">error_outline</span>
                                            <span>{{ $message }}</span>
                                        </p>
                                    @enderror
                                </div>

                                {{-- Minimum Order Amount --}}
                                <div class="gs-field">
                                    <label for="minimum_order_amount" class="gs-label">
                                        <span>{{ __('admin/sitePages.Minimum order amount (EGP)') }}</span>
                                    </label>
                                    <div class="gs-input-group @error('minimum_order_amount') gs-input-error @enderror">
                                        <input type="number" name="minimum_order_amount" id="minimum_order_amount"
                                            min="0" max="99999999.99" step="0.01" required dir="ltr"
                                            class="gs-input gs-input-ltr"
                                            value="{{ old('minimum_order_amount', $settings->minimum_order_amount ?? 0) }}"
                                            aria-describedby="minimum-order-help">
                                        <span class="gs-addon">{{ __('admin/sitePages.Unit EGP') }}</span>
                                    </div>
                                    <p id="minimum-order-help" class="gs-hint">
                                        {{ __('admin/sitePages.Set the amount to 0 to disable the minimum.') }}
                                    </p>
                                    @error('minimum_order_amount')
                                        <p class="gs-error-msg">
                                            <span class="material-icons">error_outline</span>
                                            <span>{{ $message }}</span>
                                        </p>
                                    @enderror
                                </div>
                            </div>

                            {{-- Include Shipping in Minimum Order Toggle --}}
                            <div class="gs-toggle-box">
                                <label for="minimum_order_include_shipping" class="gs-toggle-text">
                                    <span class="gs-toggle-title">
                                        {{ __('admin/sitePages.Include shipping fees in the minimum order amount') }}
                                    </span>
                                    <span class="gs-toggle-hint">
                                        {{ __('admin/sitePages.Minimum Order Shipping Hint') }}
                                    </span>
                                </label>

                                <div>
                                    <input type="hidden" name="minimum_order_include_shipping" value="0">
                                    <label class="gs-switch" for="minimum_order_include_shipping">
                                        <input type="checkbox" name="minimum_order_include_shipping"
                                            id="minimum_order_include_shipping" value="1"
                                            class="gs-switch-input"
                                            @checked(old('minimum_order_include_shipping', $settings->minimum_order_include_shipping ?? false))>
                                        <span class="gs-switch-track">
                                            <span class="gs-switch-thumb"></span>
                                        </span>
                                    </label>
                                </div>
                            </div>
                            @error('minimum_order_include_shipping')
                                <p class="gs-error-msg">
                                    <span class="material-icons">error_outline</span>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>
                    </section>

                    {{-- Row 3: Special Offers --}}
                    <section id="section-offers" class="gs-card">
                        <div class="gs-card-header">
                            <div class="gs-card-icon gs-icon-emerald">
                                <span class="material-icons">local_offer</span>
                            </div>
                            <div>
                                <h2 class="gs-card-title">{{ __('admin/sitePages.Special Offers') }}</h2>
                                <p class="gs-card-desc">{{ __('admin/sitePages.Special Offers Description') }}</p>
                            </div>
                        </div>

                        <div class="gs-card-body">
                            <div class="gs-offers-list">
                                {{-- Last Box Offers --}}
                                <div class="gs-offer-block">
                                    <h3 class="gs-offer-title">
                                        <span class="material-icons">inventory_2</span>
                                        <span>{{ __('admin/sitePages.Last Box Offers') }}</span>
                                    </h3>

                                    <div class="gs-offer-fields">
                                        <div class="gs-field">
                                            <label for="last_box_name_ar" class="gs-label">
                                                <span>{{ __('admin/sitePages.Name (Ar)') }}</span>
                                                <span class="gs-lang-badge gs-lang-ar">{{ __('admin/sitePages.Arabic') }}</span>
                                            </label>
                                            <div class="gs-input-group @error('last_box_name_ar') gs-input-error @enderror">
                                                <input type="text" name="last_box_name_ar" id="last_box_name_ar"
                                                    dir="rtl" class="gs-input"
                                                    value="{{ old('last_box_name_ar', $settings->getTranslation('last_box_name', 'ar')) }}">
                                            </div>
                                            @error('last_box_name_ar')
                                                <p class="gs-error-msg">
                                                    <span class="material-icons">error_outline</span>
                                                    <span>{{ $message }}</span>
                                                </p>
                                            @enderror
                                        </div>

                                        <div class="gs-field">
                                            <label for="last_box_name_en" class="gs-label">
                                                <span>{{ __('admin/sitePages.Name (En)') }}</span>
                                                <span class="gs-lang-badge gs-lang-en">{{ __('admin/sitePages.English') }}</span>
                                            </label>
                                            <div class="gs-input-group @error('last_box_name_en') gs-input-error @enderror">
                                                <input type="text" name="last_box_name_en" id="last_box_name_en"
                                                    dir="ltr" class="gs-input gs-input-ltr"
                                                    value="{{ old('last_box_name_en', $settings->getTranslation('last_box_name', 'en')) }}">
                                            </div>
                                            @error('last_box_name_en')
                                                <p class="gs-error-msg">
                                                    <span class="material-icons">error_outline</span>
                                                    <span>{{ $message }}</span>
                                                </p>
                                            @enderror
                                        </div>

                                        <div class="gs-field">
                                            <label for="last_box_quantity" class="gs-label">
                                                <span>{{ __('admin/sitePages.Last Box Quantity') }}</span>
                                            </label>
                                            <div class="gs-input-group @error('last_box_quantity') gs-input-error @enderror">
                                                <input type="number" name="last_box_quantity" id="last_box_quantity"
                                                    min="0" dir="ltr" class="gs-input gs-input-ltr"
                                                    value="{{ old('last_box_quantity', $settings->last_box_quantity) }}">
                                                <span class="gs-addon">{{ __('admin/sitePages.Unit Pcs') }}</span>
                                            </div>
                                            @error('last_box_quantity')
                                                <p class="gs-error-msg">
                                                    <span class="material-icons">error_outline</span>
                                                    <span>{{ $message }}</span>
                                                </p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- New Arrival Offers --}}
                                <div class="gs-offer-block">
                                    <h3 class="gs-offer-title">
                                        <span class="material-icons">fiber_new</span>
                                        <span>{{ __('admin/sitePages.New Arrival Offers') }}</span>
                                    </h3>

                                    <div class="gs-offer-fields">
                                        <div class="gs-field">
                                            <label for="new_arrival_name_ar" class="gs-label">
                                                <span>{{ __('admin/sitePages.Name (Ar)') }}</span>
                                                <span class="gs-lang-badge gs-lang-ar">{{ __('admin/sitePages.Arabic') }}</span>
                                            </label>
                                            <div class="gs-input-group @error('new_arrival_name_ar') gs-input-error @enderror">
                                                <input type="text" name="new_arrival_name_ar" id="new_arrival_name_ar"
                                                    dir="rtl" class="gs-input"
                                                    value="{{ old('new_arrival_name_ar', $settings->getTranslation('new_arrival_name', 'ar')) }}">
                                            </div>
                                            @error('new_arrival_name_ar')
                                                <p class="gs-error-msg">
                                                    <span class="material-icons">error_outline</span>
                                                    <span>{{ $message }}</span>
                                                </p>
                                            @enderror
                                        </div>

                                        <div class="gs-field">
                                            <label for="new_arrival_name_en" class="gs-label">
                                                <span>{{ __('admin/sitePages.Name (En)') }}</span>
                                                <span class="gs-lang-badge gs-lang-en">{{ __('admin/sitePages.English') }}</span>
                                            </label>
                                            <div class="gs-input-group @error('new_arrival_name_en') gs-input-error @enderror">
                                                <input type="text" name="new_arrival_name_en" id="new_arrival_name_en"
                                                    dir="ltr" class="gs-input gs-input-ltr"
                                                    value="{{ old('new_arrival_name_en', $settings->getTranslation('new_arrival_name', 'en')) }}">
                                            </div>
                                            @error('new_arrival_name_en')
                                                <p class="gs-error-msg">
                                                    <span class="material-icons">error_outline</span>
                                                    <span>{{ $message }}</span>
                                                </p>
                                            @enderror
                                        </div>

                                        <div class="gs-field">
                                            <label for="new_arrival_period" class="gs-label">
                                                <span>{{ __('admin/sitePages.New Arrival Period') }}</span>
                                            </label>
                                            <div class="gs-input-group @error('new_arrival_period') gs-input-error @enderror">
                                                <input type="number" name="new_arrival_period" id="new_arrival_period"
                                                    min="0" dir="ltr" class="gs-input gs-input-ltr"
                                                    value="{{ old('new_arrival_period', $settings->new_arrival_period) }}">
                                                <span class="gs-addon">{{ __('admin/sitePages.Unit Days') }}</span>
                                            </div>
                                            @error('new_arrival_period')
                                                <p class="gs-error-msg">
                                                    <span class="material-icons">error_outline</span>
                                                    <span>{{ $message }}</span>
                                                </p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- Max Price Offers --}}
                                <div class="gs-offer-block">
                                    <h3 class="gs-offer-title">
                                        <span class="material-icons">sell</span>
                                        <span>{{ __('admin/sitePages.Max Price Offers') }}</span>
                                    </h3>

                                    <div class="gs-offer-fields">
                                        <div class="gs-field">
                                            <label for="max_price_offer_name_ar" class="gs-label">
                                                <span>{{ __('admin/sitePages.Name (Ar)') }}</span>
                                                <span class="gs-lang-badge gs-lang-ar">{{ __('admin/sitePages.Arabic') }}</span>
                                            </label>
                                            <div class="gs-input-group @error('max_price_offer_name_ar') gs-input-error @enderror">
                                                <input type="text" name="max_price_offer_name_ar"
                                                    id="max_price_offer_name_ar" dir="rtl" class="gs-input"
                                                    value="{{ old('max_price_offer_name_ar', $settings->getTranslation('max_price_offer_name', 'ar')) }}">
                                            </div>
                                            @error('max_price_offer_name_ar')
                                                <p class="gs-error-msg">
                                                    <span class="material-icons">error_outline</span>
                                                    <span>{{ $message }}</span>
                                                </p>
                                            @enderror
                                        </div>

                                        <div class="gs-field">
                                            <label for="max_price_offer_name_en" class="gs-label">
                                                <span>{{ __('admin/sitePages.Name (En)') }}</span>
                                                <span class="gs-lang-badge gs-lang-en">{{ __('admin/sitePages.English') }}</span>
                                            </label>
                                            <div class="gs-input-group @error('max_price_offer_name_en') gs-input-error @enderror">
                                                <input type="text" name="max_price_offer_name_en"
                                                    id="max_price_offer_name_en" dir="ltr" class="gs-input gs-input-ltr"
                                                    value="{{ old('max_price_offer_name_en', $settings->getTranslation('max_price_offer_name', 'en')) }}">
                                            </div>
                                            @error('max_price_offer_name_en')
                                                <p class="gs-error-msg">
                                                    <span class="material-icons">error_outline</span>
                                                    <span>{{ $message }}</span>
                                                </p>
                                            @enderror
                                        </div>

                                        <div class="gs-field">
                                            <label for="max_price_offer" class="gs-label">
                                                <span>{{ __('admin/sitePages.Max Price') }}</span>
                                            </label>
                                            <div class="gs-input-group @error('max_price_offer') gs-input-error @enderror">
                                                <input type="number" name="max_price_offer" id="max_price_offer"
                                                    step="0.01" min="0" dir="ltr" class="gs-input gs-input-ltr"
                                                    value="{{ old('max_price_offer', $settings->max_price_offer) }}">
                                                <span class="gs-addon">{{ __('admin/sitePages.Unit EGP') }}</span>
                                            </div>
                                            @error('max_price_offer')
                                                <p class="gs-error-msg">
                                                    <span class="material-icons">error_outline</span>
                                                    <span>{{ $message }}</span>
                                                </p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Row 4: Contact Information --}}
                    <section id="section-contact" class="gs-card">
                        <div class="gs-card-header">
                            <div class="gs-card-icon gs-icon-indigo">
                                <span class="material-icons">forum</span>
                            </div>
                            <div>
                                <h2 class="gs-card-title">{{ __('admin/sitePages.Contact Information') }}</h2>
                                <p class="gs-card-desc">{{ __('admin/sitePages.Contact Information Description') }}</p>
                            </div>
                        </div>

                        <div class="gs-card-body">
                            <div class="gs-fields-3">
                                {{-- Whatsapp Number --}}
                                <div class="gs-field">
                                    <label for="whatsapp_number" class="gs-label">
                                        <span>{{ __('admin/sitePages.Whatsapp Number') }}</span>
                                    </label>
                                    <div class="gs-input-group @error('whatsapp_number') gs-input-error @enderror">
                                        <span class="gs-prefix-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="#25d366">
                                                <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m5.79 14.07c-.24.68-1.42 1.3-1.97 1.38-.52.08-1.18.11-1.91-.12-.44-.14-1.01-.33-1.74-.64-3.07-1.33-5.07-4.42-5.22-4.63-.15-.2-1.24-1.65-1.24-3.15 0-1.5.78-2.24 1.06-2.54.28-.3.61-.38.81-.38.2 0 .4 0 .58.01.19.01.44-.07.69.53.25.61.86 2.11.94 2.26.07.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.53-.15.15-.31.32-.13.62.18.3.78 1.29 1.68 2.09 1.15 1.02 2.12 1.34 2.42 1.49.3.15.48.13.66-.08.18-.2.75-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.78.84 2.08.99.3.15.51.23.58.35.08.13.08.73-.17 1.41Z"/>
                                            </svg>
                                        </span>
                                        <input type="text" name="whatsapp_number" id="whatsapp_number"
                                            dir="ltr" class="gs-input gs-input-ltr"
                                            value="{{ old('whatsapp_number', $settings->whatsapp_number) }}">
                                    </div>
                                    @error('whatsapp_number')
                                        <p class="gs-error-msg">
                                            <span class="material-icons">error_outline</span>
                                            <span>{{ $message }}</span>
                                        </p>
                                    @enderror
                                </div>

                                {{-- Whatsapp Group Invitation Code --}}
                                <div class="gs-field">
                                    <label for="whatsapp_group_invitation_code" class="gs-label">
                                        <span>{{ __('admin/sitePages.Whatsapp Group Invitation Code') }}</span>
                                    </label>
                                    <div class="gs-input-group @error('whatsapp_group_invitation_code') gs-input-error @enderror">
                                        <span class="gs-prefix-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="#1a9447">
                                                <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3Zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3Zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5Zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5Z"/>
                                            </svg>
                                        </span>
                                        <input type="text" name="whatsapp_group_invitation_code"
                                            id="whatsapp_group_invitation_code" dir="ltr" class="gs-input gs-input-ltr"
                                            value="{{ old('whatsapp_group_invitation_code', $settings->whatsapp_group_invitation_code) }}">
                                    </div>
                                    @error('whatsapp_group_invitation_code')
                                        <p class="gs-error-msg">
                                            <span class="material-icons">error_outline</span>
                                            <span>{{ $message }}</span>
                                        </p>
                                    @enderror
                                </div>

                                {{-- Facebook Page Name --}}
                                <div class="gs-field">
                                    <label for="facebook_page_name" class="gs-label">
                                        <span>{{ __('admin/sitePages.Facebook Page Name') }}</span>
                                    </label>
                                    <div class="gs-input-group @error('facebook_page_name') gs-input-error @enderror">
                                        <span class="gs-prefix-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="#1877f2">
                                                <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95Z"/>
                                            </svg>
                                        </span>
                                        <input type="text" name="facebook_page_name" id="facebook_page_name"
                                            dir="ltr" class="gs-input gs-input-ltr"
                                            value="{{ old('facebook_page_name', $settings->facebook_page_name) }}">
                                    </div>
                                    @error('facebook_page_name')
                                        <p class="gs-error-msg">
                                            <span class="material-icons">error_outline</span>
                                            <span>{{ $message }}</span>
                                        </p>
                                    @enderror
                                </div>

                                {{-- Instagram Page Name --}}
                                <div class="gs-field">
                                    <label for="instagram_page_name" class="gs-label">
                                        <span>{{ __('admin/sitePages.Instagram Page Name') }}</span>
                                    </label>
                                    <div class="gs-input-group @error('instagram_page_name') gs-input-error @enderror">
                                        <span class="gs-prefix-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="#e1306c">
                                                <path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3Z"/>
                                            </svg>
                                        </span>
                                        <input type="text" name="instagram_page_name" id="instagram_page_name"
                                            dir="ltr" class="gs-input gs-input-ltr"
                                            value="{{ old('instagram_page_name', $settings->instagram_page_name) }}">
                                    </div>
                                    @error('instagram_page_name')
                                        <p class="gs-error-msg">
                                            <span class="material-icons">error_outline</span>
                                            <span>{{ $message }}</span>
                                        </p>
                                    @enderror
                                </div>

                                {{-- YouTube Channel Name --}}
                                <div class="gs-field">
                                    <label for="youtube_channel_name" class="gs-label">
                                        <span>{{ __('admin/sitePages.Youtube Channel Name') }}</span>
                                    </label>
                                    <div class="gs-input-group @error('youtube_channel_name') gs-input-error @enderror">
                                        <span class="gs-prefix-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="#ff0000">
                                                <path d="M10 15l5.19-3L10 9v6m11.56-7.83c.13.47.22 1.1.28 1.9.07.8.1 1.49.1 2.09L22 12c0 2.19-.16 3.8-.44 4.83-.25.9-.83 1.48-1.73 1.73-.47.13-1.33.22-2.65.28-1.3.07-2.49.1-3.59.1L12 19c-4.19 0-6.8-.16-7.83-.44-.9-.25-1.48-.83-1.73-1.73-.13-.47-.22-1.1-.28-1.9-.07-.8-.1-1.49-.1-2.09L2 12c0-2.19.16-3.8.44-4.83.25-.9.83-1.48 1.73-1.73.47-.13 1.33-.22 2.65-.28 1.3-.07 2.49-.1 3.59-.1L12 5c4.19 0 6.8.16 7.83.44.9.25 1.48.83 1.73 1.73Z"/>
                                            </svg>
                                        </span>
                                        <input type="text" name="youtube_channel_name" id="youtube_channel_name"
                                            dir="ltr" class="gs-input gs-input-ltr"
                                            value="{{ old('youtube_channel_name', $settings->youtube_channel_name) }}">
                                    </div>
                                    @error('youtube_channel_name')
                                        <p class="gs-error-msg">
                                            <span class="material-icons">error_outline</span>
                                            <span>{{ $message }}</span>
                                        </p>
                                    @enderror
                                </div>

                                {{-- TikTok Page Name --}}
                                <div class="gs-field">
                                    <label for="tiktok_page_name" class="gs-label">
                                        <span>{{ __('admin/sitePages.TikTok Page Name') }}</span>
                                    </label>
                                    <div class="gs-input-group @error('tiktok_page_name') gs-input-error @enderror">
                                        <span class="gs-prefix-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="#111827">
                                                <path d="M16.6 5.82s.51.5 0 0A4.278 4.278 0 0 1 15.54 3h-3.09v12.4a2.592 2.592 0 0 1-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64 0 3.33 2.76 5.7 5.69 5.7 3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3s-1.88.09-3.24-1.48Z"/>
                                            </svg>
                                        </span>
                                        <input type="text" name="tiktok_page_name" id="tiktok_page_name"
                                            dir="ltr" class="gs-input gs-input-ltr"
                                            value="{{ old('tiktok_page_name', $settings->tiktok_page_name) }}">
                                    </div>
                                    @error('tiktok_page_name')
                                        <p class="gs-error-msg">
                                            <span class="material-icons">error_outline</span>
                                            <span>{{ $message }}</span>
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Sticky Bottom Action Bar --}}
                    <div class="gs-sticky-actions">
                        <span class="gs-sticky-hint">
                            <span class="material-icons">info_outline</span>
                            <span>{{ __('admin/sitePages.Review your changes before saving') }}</span>
                        </span>

                        <div class="gs-actions-group">
                            <a href="{{ route('admin.setting.general') }}" class="gs-btn-cancel">
                                <span class="material-icons gs-dir-icon">arrow_back</span>
                                <span>{{ __('admin/usersPages.Back') }}</span>
                            </a>

                            <button type="submit" class="gs-btn-submit">
                                <span class="material-icons">save</span>
                                <span>{{ __('admin/usersPages.Update') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pills = document.querySelectorAll('.gs-nav-pill');
            pills.forEach(function(pill) {
                pill.addEventListener('click', function(e) {
                    const targetId = this.getAttribute('href');
                    const targetEl = targetId ? document.querySelector(targetId) : null;
                    if (!targetEl) return;

                    e.preventDefault();
                    pills.forEach(function(item) {
                        item.classList.remove('is-active');
                    });
                    this.classList.add('is-active');

                    const topOffset = targetEl.getBoundingClientRect().top + window.pageYOffset - 85;
                    window.scrollTo({
                        top: topOffset,
                        behavior: 'smooth'
                    });
                });
            });
        });
    </script>
@endpush
