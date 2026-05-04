@extends('layouts.app')

@section('title', 'Taxi DUE - Votre taxi à Villerupt et Thionville')

@section('styles')
    <style>
        /* Réduire la marge entre header et photo */
        .hero {
            padding-top: 1rem;
        }

        /* Mobile: image au-dessus des boutons */
        @media (max-width: 768px) {
            .hero__content .hero__image-wrapper {
                display: block !important;
            }

            .hero__illustration .hero__image-wrapper {
                display: none !important;
            }
        }

        /* Desktop: image à côté */
        @media (min-width: 769px) {
            .hero__content .hero__image-wrapper {
                display: none !important;
            }

            .hero__illustration .hero__image-wrapper {
                display: block !important;
            }
        }

        /* Premium Content Cards Section */
        .premium-cards {
            padding: 4rem 1rem 2rem 1rem;
            background-color: var(--bg-color);
            display: flex;
            flex-direction: column;
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .premium-card {
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(0, 0, 0, 0.06);
            color: #1a202c;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        html.dark .premium-card {
            background: var(--color-bg-light);
            border: 1px solid var(--color-border);
            color: #f1f5f9;
        }

        .premium-card__content {
            padding: 2rem;
            flex-grow: 1;
        }

        .premium-card__title {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.3;
            color: #1a202c;
        }

        html.dark .premium-card__title {
            color: #f8fafc;
        }

        .premium-card__text {
            font-size: 1.05rem;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .premium-card__list {
            list-style-type: none;
            padding-left: 0;
            margin-bottom: 1rem;
        }

        .premium-card__list li {
            margin-bottom: 0.5rem;
            position: relative;
            padding-left: 1.5rem;
            font-weight: 500;
        }

        .premium-card__list li::before {
            content: "•";
            position: absolute;
            left: 0.5rem;
            color: #64748b;
            font-weight: bold;
        }

        .premium-card__highlight {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            background: rgba(0, 0, 0, 0.03);
            padding: 1rem;
            border-radius: 12px;
            margin-top: 1.5rem;
            font-weight: 600;
        }

        html.dark .premium-card__highlight {
            background: rgba(255, 255, 255, 0.04);
        }

        .premium-card__image-container {
            width: 100%;
            position: relative;
        }

        .premium-card__image-container img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: cover;
        }

        .premium-card__actions {
            background: #ffffff;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: center;
            align-items: center;
            border-top: 1px solid #e2e8f0;
            margin-top: auto;
        }

        html.dark .premium-card__actions {
            background: #0f172a;
            border-top: 1px solid #334155;
        }

        .premium-card__action-grp {
            display: flex;
            gap: 1.5rem;
        }

        .premium-action-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            transition: opacity 0.2s;
            border: none;
            background: transparent;
            cursor: pointer;
        }

        .premium-action-btn:hover {
            opacity: 0.8;
        }

        .premium-action-btn--wa {
            color: #25D366;
        }

        .premium-action-btn--wa i {
            font-size: 1.2rem;
        }

        .premium-action-btn--call {
            color: #1e3a8a;
            flex-direction: column;
            gap: 0.2rem;
            font-size: 0.8rem;
        }

        html.dark .premium-action-btn--call {
            color: #60a5fa;
        }

        .premium-action-btn--call i {
            font-size: 1.3rem;
        }

        .premium-action-btn--call span {
            text-transform: uppercase;
        }

        .premium-action-btn--res {
            background: #dc2626;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 9999px;
            text-transform: uppercase;
        }

        .premium-action-btn--res:hover {
            background: #b91c1c;
        }

        /* Grid for desktop */
        @media (min-width: 768px) {
            .premium-cards {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 2rem;
                align-items: stretch;
            }
        }

        .thionville-prompt {
            padding: 2rem 1rem 0;
            position: relative;
        }

        .thionville-prompt__container {
            max-width: 1120px;
            margin: 0 auto;
        }

        .thionville-prompt__button {
            width: 100%;
            display: grid;
            grid-template-columns: 1.5fr 0.9fr;
            gap: 1.5rem;
            padding: 1.7rem;
            border: 1px solid rgba(220, 20, 60, 0.1);
            border-radius: 30px;
            background:
                radial-gradient(circle at top left, rgba(255, 122, 89, 0.18), transparent 28%),
                linear-gradient(135deg, #fff9f6 0%, #ffffff 52%, #fff1eb 100%);
            box-shadow: 0 24px 60px rgba(137, 21, 46, 0.1);
            cursor: pointer;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            text-align: left;
            overflow: hidden;
            position: relative;
        }

        .thionville-prompt__button::before {
            content: "";
            position: absolute;
            inset: auto -40px -40px auto;
            width: 180px;
            height: 180px;
            border-radius: 999px;
            background: radial-gradient(circle, rgba(220, 20, 60, 0.12) 0%, rgba(220, 20, 60, 0) 70%);
        }

        .thionville-prompt__button:hover {
            transform: translateY(-5px);
            box-shadow: 0 32px 70px rgba(137, 21, 46, 0.16);
            border-color: rgba(220, 20, 60, 0.2);
        }

        .thionville-prompt__content {
            display: flex;
            align-items: flex-start;
            gap: 1.15rem;
            position: relative;
            z-index: 1;
        }

        .thionville-prompt__badge {
            width: 68px;
            height: 68px;
            border-radius: 22px;
            background: linear-gradient(135deg, #b31237 0%, #ff7a59 100%);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
            box-shadow: 0 18px 32px rgba(220, 20, 60, 0.24);
        }

        .thionville-prompt__eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #b31237;
            margin-bottom: 0.65rem;
        }

        .thionville-prompt__title {
            display: block;
            font-size: clamp(1.5rem, 2.6vw, 2rem);
            font-weight: 900;
            color: #111827;
            margin-bottom: 0.55rem;
            line-height: 1.08;
        }

        .thionville-prompt__text {
            margin: 0;
            color: #475569;
            font-size: 1rem;
            line-height: 1.72;
            max-width: 58ch;
        }

        .thionville-prompt__side {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.15rem;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(148, 163, 184, 0.18);
            backdrop-filter: blur(10px);
        }

        .thionville-prompt__mini {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .thionville-prompt__mini-logo {
            width: 58px;
            height: 58px;
            object-fit: contain;
            padding: 0.5rem;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        }

        .thionville-prompt__mini-label {
            display: block;
            font-size: 0.78rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-weight: 800;
            margin-bottom: 0.25rem;
        }

        .thionville-prompt__mini-title {
            display: block;
            color: #0f172a;
            font-size: 1.05rem;
            font-weight: 800;
        }

        .thionville-prompt__chips {
            display: flex;
            flex-wrap: wrap;
            gap: 0.55rem;
        }

        .thionville-prompt__chip {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.5rem 0.8rem;
            border-radius: 999px;
            background: #fff;
            border: 1px solid rgba(220, 20, 60, 0.1);
            color: #7c2d12;
            font-size: 0.84rem;
            font-weight: 700;
        }

        .thionville-prompt__cta {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            width: 100%;
            padding: 0.95rem 1.1rem;
            border-radius: 18px;
            background: linear-gradient(135deg, #b31237 0%, #ff7a59 100%);
            color: #fff;
            font-weight: 800;
            box-shadow: 0 16px 30px rgba(220, 20, 60, 0.2);
        }

        .thionville-modal {
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at top, rgba(255, 122, 89, 0.14), transparent 25%),
                rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(12px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            z-index: 10050;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        .thionville-modal.is-open {
            display: flex;
        }

        .thionville-modal__card {
            position: relative;
            width: min(100%, 900px);
            max-height: calc(100vh - 3rem);
            border-radius: 34px;
            overflow: hidden;
            background:
                radial-gradient(circle at top right, rgba(255, 122, 89, 0.25), transparent 28%),
                linear-gradient(140deg, #fffaf7 0%, #ffffff 58%, #fff1eb 100%);
            border: 1px solid rgba(220, 20, 60, 0.14);
            box-shadow: 0 34px 90px rgba(15, 23, 42, 0.32);
        }

        .thionville-modal__inner {
            display: grid;
            grid-template-columns: 290px 1fr;
        }

        .thionville-modal__brand {
            position: relative;
            padding: 2.2rem 1.6rem;
            background: linear-gradient(180deg, #fff1eb 0%, #ffe4da 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .thionville-modal__brand::before {
            content: "";
            position: absolute;
            inset: auto auto -60px -40px;
            width: 180px;
            height: 180px;
            border-radius: 999px;
            background: radial-gradient(circle, rgba(179, 18, 55, 0.16) 0%, rgba(179, 18, 55, 0) 72%);
        }

        .thionville-modal__logo-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .thionville-modal__logo-frame {
            width: 158px;
            height: 158px;
            border-radius: 34px;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 24px 48px rgba(179, 18, 55, 0.14);
        }

        .thionville-modal__logo {
            width: 112px;
            height: 112px;
            object-fit: contain;
        }

        .thionville-modal__brand-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.5rem 0.85rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.78);
            color: #7f1d1d;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .thionville-modal__brand-name {
            font-size: 1.2rem;
            font-weight: 900;
            color: #7f1d1d;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .thionville-modal__brand-text {
            margin: 0;
            color: #7c2d12;
            line-height: 1.7;
            font-size: 0.96rem;
            max-width: 22ch;
        }

        .thionville-modal__content {
            padding: 2.5rem;
        }

        .thionville-modal__close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 44px;
            height: 44px;
            border: none;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.96);
            color: #334155;
            font-size: 1.1rem;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
        }

        .thionville-modal__label {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            font-size: 0.78rem;
            font-weight: 900;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #b31237;
            margin-bottom: 1rem;
        }

        .thionville-modal__title {
            margin: 0 0 1rem;
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1.04;
            font-weight: 900;
            color: #111827;
            max-width: 12ch;
        }

        .thionville-modal__text {
            margin: 0 0 1rem;
            font-size: 1rem;
            line-height: 1.8;
            color: #475569;
            max-width: 58ch;
        }

        .thionville-modal__stats {
            display: flex;
            flex-wrap: wrap;
            gap: 0.85rem;
            margin: 1.5rem 0 0;
        }

        .thionville-modal__stat {
            padding: 0.8rem 0.95rem;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.74);
            border: 1px solid rgba(220, 20, 60, 0.08);
            color: #7c2d12;
            font-size: 0.9rem;
            font-weight: 800;
        }

        .thionville-modal__highlight {
            margin-top: 1.4rem;
            padding: 1rem 1.1rem;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(179, 18, 55, 0.08) 0%, rgba(255, 122, 89, 0.1) 100%);
            color: #7f1d1d;
            font-weight: 700;
            line-height: 1.6;
        }

        .thionville-modal__actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.85rem;
            margin-top: 1.8rem;
        }

        .thionville-modal__btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 170px;
            padding: 1rem 1.5rem;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 800;
            border: 1px solid transparent;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .thionville-modal__btn:hover {
            transform: translateY(-2px);
        }

        .thionville-modal__btn--yes {
            background: linear-gradient(135deg, #b31237 0%, #ff7a59 100%);
            color: #fff;
            box-shadow: 0 18px 28px rgba(220, 20, 60, 0.22);
        }

        .thionville-modal__btn--no {
            background: rgba(255, 255, 255, 0.74);
            border-color: rgba(148, 163, 184, 0.38);
            color: #334155;
        }

        @media (max-width: 900px) {
            .thionville-prompt__button {
                grid-template-columns: 1fr;
            }

            .thionville-modal__inner {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .thionville-prompt {
                padding-top: 1.4rem;
            }

            .thionville-prompt__button {
                padding: 1.2rem;
                border-radius: 24px;
            }

            .thionville-prompt__content {
                flex-direction: column;
            }

            .thionville-prompt__side {
                padding: 1rem;
            }

            .thionville-prompt__cta {
                padding: 0.9rem 1rem;
            }

            .thionville-modal__brand,
            .thionville-modal__content {
                padding: 1.5rem;
            }

            .thionville-modal__card {
                max-height: calc(100vh - 1.5rem);
            }

            .thionville-modal__content {
                overflow-y: auto;
            }

            .thionville-modal__logo-frame {
                width: 116px;
                height: 116px;
                border-radius: 28px;
            }

            .thionville-modal__logo {
                width: 84px;
                height: 84px;
            }

            .thionville-modal__title {
                max-width: none;
            }

            body.thionville-modal-open .mobile-action-bar {
                opacity: 0;
                pointer-events: none;
                transform: translateY(120%);
                transition: opacity 0.2s ease, transform 0.2s ease;
            }
        }
    </style>
@endsection

@section('content')
    <!-- Header -->
    <header class="header">
        <div class="header__container">
            <div class="header__logo">
                <span class="header__logo-text">TAXI<span class="header__logo-accent">DUE</span></span>
            </div>
            <nav class="header__nav">
                <ul class="header__nav-list">
                    <li class="header__nav-item"><a href="#accueil" class="header__nav-link">ACCUEIL</a></li>
                    <li class="header__nav-item"><a href="#services" class="header__nav-link">NOS SERVICES</a></li>
                    <li class="header__nav-item"><a href="#faq" class="header__nav-link">FAQ</a></li>
                    <li class="header__nav-item"><a href="#contact" class="header__nav-link">CONTACT</a></li>
                </ul>
            </nav>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <button id="themeToggle" class="theme-toggle" aria-label="Changer le thème" title="Mode Sombre">
                    <i class="fas fa-moon"></i>
                </button>
                <button class="header__cta btn btn--header"
                    onclick="document.getElementById('reservation').scrollIntoView({behavior: 'smooth'})">RÉSERVER</button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="accueil" class="hero">
        <div class="hero__container">
            <div class="hero__content">
                <div class="section-label animate-slide-up">VOTRE CHAUFFEUR PRIVÉ</div>
                <h1 class="hero__title animate-slide-up" style="font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 900; line-height: 1.1; margin-bottom: 1.5rem;">
                    Taxi de confiance à <br><span style="color: var(--color-secondary);">Villerupt & Thionville</span>
                </h1>
                <p class="hero__subtitle animate-slide-up" style="font-size: 1.2rem; color: var(--color-text-light); margin-bottom: 2.5rem; max-width: 600px;">
                    Disponible 24h/24 pour tous vos déplacements locaux, médicaux et transferts aéroports. Confort, ponctualité et sécurité garantis.
                </p>
                <div class="hero__image-wrapper animate-scale" style="margin-bottom: 2rem; display: block; border-radius: 30px; box-shadow: var(--shadow-lg);">
                    <img src="{{ asset('image/image2.png') }}" alt="Taxi DUE" class="hero__image" style="display: block;">
                </div>

                <div class="hero__buttons">
                    <button onclick="document.getElementById('reservation').scrollIntoView({behavior: 'smooth'})"
                        class="btn btn--hero btn--hero-primary">
                        <i class="fas fa-calendar-check" style="margin-right: 8px;"></i> RÉSERVER MAINTENANT
                    </button>
                    <a href="{{ route('estimation') }}" class="btn btn--hero btn--hero-secondary">
                        <i class="fas fa-calculator" style="margin-right: 8px;"></i> ESTIMER LE PRIX
                    </a>
                </div>

                <div class="hero__highlights">
                    <div class="hero__highlight">
                        <svg class="hero__highlight-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"
                                fill="currentColor" />
                        </svg>
                        <span class="hero__highlight-text">Plus de 100 clients satisfaits</span>
                    </div>
                    <div class="hero__highlight">
                        <svg class="hero__highlight-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"
                                fill="currentColor" />
                        </svg>
                        <span class="hero__highlight-text">Noté 5 étoiles sur Google</span>
                    </div>
                    <div class="hero__highlight">
                        <svg class="hero__highlight-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"
                                fill="currentColor" />
                        </svg>
                        <span class="hero__highlight-text">Chauffeur local, ponctuel & professionnel</span>
                    </div>
                </div>
            </div>
            <div class="hero__illustration">
                <div class="hero__image-wrapper" style="display: none;">
                    <img src="{{ asset('image/image2.png') }}" alt="Taxi DUE" class="hero__image" style="display: block;">
                </div>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="hero__scroll-indicator animate-slide-up" style="position: absolute; bottom: 2rem; left: 50%; transform: translateX(-50%); text-align: center; color: var(--color-text-light); opacity: 0.6; z-index: 5;">
            <p style="font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.3em; margin-bottom: 0.5rem;">Découvrir</p>
            <i class="fas fa-chevron-down animate-bounce" style="animation: bounce-indicator 2s infinite; font-size: 0.8rem;"></i>
        </div>
    </section>

    <style>
        @keyframes bounce-indicator {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-8px); }
            60% { transform: translateY(-4px); }
        }
    </style>


    <section class="thionville-prompt animate-slide-up" style="margin-top: -3rem; position: relative; z-index: 10;">
        <div class="thionville-prompt__container">
            <button type="button" class="thionville-prompt__button glass-panel" id="openThionvilleModal" style="border: none; padding: 2.5rem; border-radius: 40px;">
                <span class="thionville-prompt__content">
                    <span class="thionville-prompt__badge">
                        <i class="fas fa-location-dot"></i>
                    </span>
                    <span>
                        <span class="thionville-prompt__eyebrow">
                            <i class="fas fa-sparkles"></i>
                            Reservation dediee
                        </span>
                        <span class="thionville-prompt__title">Voulez-vous un taxi a Thionville ?</span>
                        <p class="thionville-prompt__text">Nous avons prepare un acces plus direct pour les clients de Thionville, avec une presentation Taxi Uno plus claire et plus adaptee a cette zone.</p>
                    </span>
                </span>
                <span class="thionville-prompt__side">
                    <span class="thionville-prompt__mini">
                        <img src="{{ asset('image/image8.png') }}" alt="Taxi Uno" class="thionville-prompt__mini-logo">
                        <span>
                            <span class="thionville-prompt__mini-label">Site recommande</span>
                            <span class="thionville-prompt__mini-title">Taxi Uno Thionville</span>
                        </span>
                    </span>
                    <span class="thionville-prompt__chips">
                        <span class="thionville-prompt__chip"><i class="fas fa-circle-check"></i> Thionville</span>
                        <span class="thionville-prompt__chip"><i class="fas fa-circle-check"></i> Redirection rapide</span>
                    </span>
                    <span class="thionville-prompt__cta">
                        Ouvrir la carte dediee
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </span>
            </button>
        </div>
    </section>

    <!-- Introduction Section -->
    <section class="intro" style="padding: 6rem 1rem;">
        <div class="intro__container" style="text-align: center;">
            <div class="section-label animate-slide-up">PROXIMITÉ & RÉATIVITÉ</div>
            <h2 class="intro__title animate-slide-up">Votre taxi local à Villerupt ou Thionville</h2>
            <p class="intro__text animate-slide-up" style="max-width: 800px; margin-left: auto; margin-right: auto;">Un service professionnel, rapide et économique pour vos déplacements quotidiens ou vos
                trajets longue distance. Découvrez la différence avec Taxi DUE.</p>
            <h3 class="intro__subtitle">Un service local au cœur de la Moselle</h3>
            <p class="intro__description">Nous desservons Thionville, Villerupt et les communes environnantes, ainsi que les
                trajets intercommunaux, notamment vers le Luxembourg. Notre expertise locale garantit un service adapté à
                vos besoins spécifiques.</p>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services" style="background-color: var(--color-bg-light); padding: 6rem 1rem;">
        <div class="services__container">
            <div style="text-align: center; margin-bottom: 4rem;">
                <div class="section-label animate-slide-up">NOS SERVICES</div>
                <h2 class="services__title animate-slide-up">Solutions de transport sur mesure</h2>
            </div>
            <div class="premium-cards" style="padding: 0; background-color: transparent;">
                <!-- Bloc TPMR -->
                <div class="premium-card">
                    <div class="premium-card__content">
                        <h2 class="premium-card__title">Transport TPMR à<br>Crusnes et Pays-Haut</h2>
                        <p class="premium-card__text">Spécialiste du transport de personnes à mobilité réduite, Taxi Due met à
                            disposition un véhicule équipé rampe et fauteuil roulant.</p>
                        <p class="premium-card__text">Nous assurons vos déplacements vers :</p>
                        <ul class="premium-card__list">
                            <li>hôpitaux</li>
                            <li>cliniques</li>
                            <li>centres de dialyse</li>
                            <li>EHPAD</li>
                            <li>rendez-vous loisirs</li>
                            <li>visites familiales</li>
                            <li>gare de Longwy</li>
                            <li>Luxembourg</li>
                        </ul>
                        <div class="premium-card__highlight">
                            <span style="font-size: 1.2rem;">💡</span>
                            <span>Idéal pour les familles recherchant un taxi confortable et sécurisé.</span>
                        </div>
                    </div>
                    <div class="premium-card__image-container">
                        <img src="{{ asset('image/image9.png') }}" alt="Transport TPMR">
                    </div>
                    <div class="premium-card__actions">
                       
                        <button onclick="document.getElementById('reservation').scrollIntoView({behavior: 'smooth'})"
                            class="btn btn--hero btn--hero-primary" style="margin-bottom: 0;">
                            <i class="fas fa-calendar-check" style="margin-right: 8px;"></i> RÉSERVER MAINTENANT
                        </button>
                    </div>
                </div>

                <!-- Bloc gare / Luxembourg -->
                <div class="premium-card">
                    <div class="premium-card__content">
                        <h2 class="premium-card__title">Taxi gare Longwy,<br>Luxembourg et frontières</h2>
                        <p class="premium-card__text">Besoin d’un taxi depuis Crusnes vers la gare de Longwy, Rodange, Luxembourg ou
                            Thionville ?</p>
                        <p class="premium-card__text">Taxi Due assure vos trajets :</p>
                        <ul class="premium-card__list">
                            <li>gare SNCF Longwy</li>
                            <li>Luxembourg-ville</li>
                            <li>Esch-sur-Alzette</li>
                            <li>Rodange</li>
                            <li>aéroport Luxembourg</li>
                            <li>Metz-Nancy</li>
                            <li>Paris Charles de Gaulle</li>
                        </ul>
                        <p class="premium-card__text">Ponctualité, aide aux bagages et réservation à l’avance.</p>
                        <div class="premium-card__highlight">
                            <span style="font-size: 1.2rem;">👍</span>
                            <span>Idéal pour les familles recherchant un taxi confortable et sécurisé.</span>
                        </div>
                    </div>
                    <div class="premium-card__image-container">
                        <img src="{{ asset('image/image10.png') }}" alt="Gare et Aéroport">
                    </div>
                    <div class="premium-card__actions">
                        <button onclick="document.getElementById('reservation').scrollIntoView({behavior: 'smooth'})"
                            class="btn btn--hero btn--hero-primary" style="margin-bottom: 0;">
                            <i class="fas fa-calendar-check" style="margin-right: 8px;"></i> RÉSERVER MAINTENANT
                        </button>
                    </div>
                </div>

                <!-- Bloc conventionné -->
                <div class="premium-card">
                    <div class="premium-card__content">
                        <h2 class="premium-card__title">Taxi conventionné CPAM en Meurthe-et-Moselle</h2>
                        <p class="premium-card__text">Nous réalisons vos transports médicaux conventionnés depuis Crusnes, Hussigny,
                            Lexy, Longwy et communes voisines.</p>
                        <p class="premium-card__text">Prise en charge vers :</p>
                        <ul class="premium-card__list">
                            <li>CHL Luxembourg</li>
                            <li>Hôpital Bel-Air</li>
                            <li>Mercy Metz</li>
                            <li>Nancy Brabois</li>
                            <li>cliniques spécialisées</li>
                            <li>radiothérapie</li>
                            <li>kiné</li>
                            <li>dialyse</li>
                        </ul>
                        <div class="premium-card__highlight">
                            <span style="font-size: 1.2rem;">🏥</span>
                            <span>Sous réserve de prescription médicale et droits ouverts.</span>
                        </div>
                    </div>
                    <div class="premium-card__image-container">
                        <img src="{{ asset('image/image11.png') }}" alt="Transport conventionné">
                    </div>
                    <div class="premium-card__actions">
                        <button onclick="document.getElementById('reservation').scrollIntoView({behavior: 'smooth'})"
                            class="btn btn--hero btn--hero-primary" style="margin-bottom: 0;">
                            <i class="fas fa-calendar-check" style="margin-right: 8px;"></i> RÉSERVER MAINTENANT
                        </button>
                    </div>
                </div>

                <!-- Bloc longue distance -->
                <div class="premium-card">
                    <div class="premium-card__content">
                        <h2 class="premium-card__title">Taxi longue distance<br>depuis Crusnes</h2>
                        <p class="premium-card__text">Voyagez confortablement depuis le Pays-Haut vers :</p>

                        <div style="display: flex; gap: 2rem;">
                            <ul class="premium-card__list" style="margin-bottom: 0;">
                                <li>Luxembourg</li>
                                <li>Metz</li>
                                <li>Paris</li>
                                <li>Allemagne</li>
                            </ul>
                            <ul class="premium-card__list" style="margin-bottom: 0;">
                                <li>Nancy</li>
                                <li>Belgique</li>
                            </ul>
                        </div>

                        <p class="premium-card__text" style="margin-top: 1rem;">Parfait pour :</p>
                        <ul class="premium-card__list">
                            <li>déplacements professionnels</li>
                            <li>transferts aéroports</li>
                            <li>trajets familiaux</li>
                            <li>vacances</li>
                            <li>missions longue distance</li>
                        </ul>
                    </div>
                    <div class="premium-card__image-container">
                        <img src="{{ asset('image/image12.png') }}" alt="Longue distance">
                    </div>
                    <div class="premium-card__actions">
                       
                        <button onclick="document.getElementById('reservation').scrollIntoView({behavior: 'smooth'})"
                            class="btn btn--hero btn--hero-primary" style="margin-bottom: 0;">
                            <i class="fas fa-calendar-check" style="margin-right: 8px;"></i> RÉSERVER MAINTENANT
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission" style="padding: 6rem 1rem;">
        <div class="mission__container">
            <div class="mission__visual animate-slide-right">
                <div class="mission__image glass-panel" style="padding: 1.5rem; border-radius: 30px;">
                    <img src="{{ asset('image/image3.png') }}" alt="Taxi Thionville"
                        style="width:100%;max-width:400px;display:block;margin:auto;border-radius:20px;">
                </div>
                <div class="mission__text" style="font-size: 3rem; opacity: 0.1; letter-spacing: 0.2em;">TAXI DUE</div>
            </div>
            <div class="mission__content animate-slide-left">
                <div class="section-label">NOTRE ENGAGEMENT</div>
                <h2 class="mission__title">Votre trajet, notre mission.</h2>
                <p class="mission__text-content">Disponible 24h/24 et 7j/7, notre service de taxi à Thionville, Villerupt,
                    Longwy et Luxembourg vous garantit un transport ponctuel, confortable et sécurisé.</p>
                <p class="mission__text-content">Nous mettons un point d'honneur à respecter vos horaires et à vous offrir
                    une expérience de transport agréable. Votre satisfaction est notre priorité.</p>
            </div>
        </div>
    </section>

    @include('components.news-carousel')

    <!-- Booking Form Section -->
    <section id="reservation" class="booking" style="background-color: var(--color-bg-light); padding: 8rem 1rem;">
        <div class="booking__container" style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 4rem; align-items: start;">
            <div class="booking__contact animate-slide-right">
                <div class="section-label">RÉSERVATION</div>
                <h2 class="booking__title" style="font-size: 2.5rem; font-weight: 900; margin-bottom: 2rem;">Besoin d'un taxi ?<br>Parlons-en.</h2>
                <p class="booking__intro" style="font-size: 1.1rem; color: var(--color-text-light); margin-bottom: 3rem;">Vous avez un besoin spécifique ou une demande urgente ? Nos équipes sont à votre écoute pour organiser votre trajet.</p>
                <div class="booking__contact-info" style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div class="booking__contact-item">
                        <svg class="booking__contact-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"
                                fill="currentColor" />
                        </svg>
                        <span class="booking__contact-text">Téléphone : +33 7 58 04 05 94</span>
                    </div>
                    <div class="booking__contact-item">
                        <svg class="booking__contact-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"
                                fill="currentColor" />
                        </svg>
                        <span class="booking__contact-text">Email : contact@taxiuno.fr</span>
                    </div>
                </div>
            </div>
            <div class="booking__form-wrapper glass-panel animate-slide-left" style="padding: 3rem; border-radius: 40px; box-shadow: var(--shadow-lg);">
                <h2 class="booking__form-title" style="margin-bottom: 2.5rem; text-align: center;">Réserver en ligne</h2>

                @if(session('success'))
                    <div class="booking-form__success" style="display: block; background: #dcfce7; color: #166534; padding: 1rem; border-radius: 12px; margin-bottom: 2rem; border: 1px solid #bbf7d0;">
                        <p style="margin: 0; font-weight: 600;"><i class="fas fa-check-circle mr-2"></i> {{ session('success') }}</p>
                    </div>
                @endif

                <form class="booking-form" action="{{ route('reservations.store') }}" method="POST">
                    @csrf
                    <div class="booking-form__row">
                        <div class="booking-form__group">
                            <label for="name" class="booking-form__label">Nom et prénom *</label>
                            <input type="text" id="name" name="name"
                                class="booking-form__input @error('name') booking-form__input--error @enderror"
                                value="{{ old('name') }}" required placeholder="Votre nom complet">
                            @error('name')
                                <span class="booking-form__error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="booking-form__group">
                            <label for="phone" class="booking-form__label">Téléphone *</label>
                            <input type="tel" id="phone" name="phone"
                                class="booking-form__input @error('phone') booking-form__input--error @enderror"
                                value="{{ old('phone') }}" required placeholder="+33 7 58 04 05 94">
                            @error('phone')
                                <span class="booking-form__error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="booking-form__row">
                        <div class="booking-form__group">
                            <label for="pickup" class="booking-form__label">Adresse de départ *</label>
                            <input type="text" id="pickup" name="pickup"
                                class="booking-form__input @error('pickup') booking-form__input--error @enderror"
                                value="{{ old('pickup') }}" required placeholder="Adresse de prise en charge">
                            @error('pickup')
                                <span class="booking-form__error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="booking-form__group">
                            <label for="destination" class="booking-form__label">Adresse de destination *</label>
                            <input type="text" id="destination" name="destination"
                                class="booking-form__input @error('destination') booking-form__input--error @enderror"
                                value="{{ old('destination') }}" required placeholder="Adresse de destination">
                            @error('destination')
                                <span class="booking-form__error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="booking-form__row">
                        <div class="booking-form__group">
                            <label for="datetime" class="booking-form__label">Date et heure de prise en charge *</label>
                            <input type="datetime-local" id="datetime" name="datetime"
                                class="booking-form__input @error('datetime') booking-form__input--error @enderror"
                                value="{{ old('datetime') }}" required>
                            @error('datetime')
                                <span class="booking-form__error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="booking-form__row">
                        <div class="booking-form__group booking-form__group--full">
                            <label for="message" class="booking-form__label">Message (optionnel)</label>
                            <textarea id="message" name="message" class="booking-form__input booking-form__input--textarea"
                                rows="4"
                                placeholder="Informations complémentaires (bagages, besoins médicaux, etc.)">{{ old('message') }}</textarea>
                        </div>
                    </div>

                    <div class="booking-form__actions">
                        <button type="submit" class="btn btn--primary btn--large">ENVOYER MA DEMANDE</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="faq" style="padding: 6rem 1rem; background-color: var(--color-bg);">
        <div class="faq__container">
            <div style="text-align: center; margin-bottom: 4rem;">
                <div class="section-label animate-slide-up">FAQ</div>
                <h2 class="faq__title animate-slide-up">Questions fréquentes</h2>
            </div>
            <div class="faq__grid">
                <div class="faq__item glass-panel animate-scale" style="padding: 2rem; border-radius: 24px; border: none; height: 100%;">
                    <div class="faq__image-container">
                        <img src="{{ asset('image/image3.png') }}" alt="Taxi Thionville" class="faq__img">
                    </div>
                    <h3 class="faq__question">Proposez-vous des trajets vers l'aéroport de Luxembourg ?</h3>
                    <p class="faq__answer">Oui, nous proposons des trajets vers l'aéroport de Luxembourg 24h/24 et 7j/7.
                        Nous desservons également d'autres aéroports comme Metz-Nancy, Paris CDG, Paris Orly, et Brussels
                        South Charleroi.</p>
                </div>

                <div class="faq__item glass-panel animate-scale" style="padding: 2rem; border-radius: 24px; border: none; height: 100%;">
                    <div class="faq__image-container">
                        <img src="{{ asset('image/image4.png') }}" alt="VSL" class="faq__img">
                    </div>
                    <h3 class="faq__question">👉 Vous cherchez un VSL à Crusnes, Thionville ou dans la région ?</h3>
                    <p class="faq__answer">Taxi Due n'est pas un service VSL (Véhicule Sanitaire Léger).
🚖 Nous proposons des services de taxi conventionné pour vos déplacements médicaux assis à Crusnes, Thionville et dans toute la région.
Nos véhicules sont adaptés pour :
rendez-vous médicaux
hôpitaux
cliniques
centres de dialyse
👉 Pour certains transports pris en charge, une prescription médicale peut être nécessaire.
👉 Réservation rapide par téléphone ou WhatsApp.</p>
                </div>

                <div class="faq__item glass-panel animate-scale" style="padding: 2rem; border-radius: 24px; border: none; height: 100%;">
                    <div class="faq__image-container">
                        <img src="{{ asset('image/image5.png') }}" alt="Réservation" class="faq__img">
                    </div>
                    <h3 class="faq__question">Peut-on réserver un taxi à l'avance ?</h3>
                    <p class="faq__answer">Absolument ! Nous recommandons même de réserver à l'avance, surtout pour les
                        trajets vers les aéroports, gares ou rendez-vous importants.</p>
                </div>

                <div class="faq__item glass-panel animate-scale" style="padding: 2rem; border-radius: 24px; border: none; height: 100%;">
                    <div class="faq__image-container">
                        <img src="{{ asset('image/image7.png') }}" alt="Horaires" class="faq__img">
                    </div>
                    <h3 class="faq__question">Quels sont vos horaires de service ?</h3>
                    <p class="faq__answer">Nous sommes disponibles 24h/24 et 7j/7, y compris les jours fériés. Notre service
                        est toujours opérationnel pour répondre à vos besoins de transport.</p>
                </div>
            </div>
        </div>
    </section>



    <!-- Footer -->
    <footer class="footer">
        <div class="footer__container">
            <div class="footer__content">
                <div class="footer__section">
                    <h3 class="footer__logo">TAXI <span class="footer__logo-accent">DUE</span></h3>
                    <p class="footer__text">Taxi Thionville - Service 24h/24 avec Taxi Due</p>
                    <p class="footer__text">Disponible à Thionville, Villerupt, Longwy et environs.</p>
                    <div class="footer__contact">
                        <p class="footer__text">Téléphone : +33 7 58 04 05 94</p>
                        <p class="footer__text">Email : contact@taxiuno.fr</p>
                    </div>
                    <!-- Social Icons -->
                    <div class="footer__social" style="margin-top: 1.5rem; display: flex; gap: 1rem; align-items: center;">
                        <a href="https://www.facebook.com/taxithionville" target="_blank" aria-label="Facebook"
                            style="color: white; font-size: 1.5rem; transition: color 0.3s;"
                            onmouseover="this.style.color='#DC143C'" onmouseout="this.style.color='white'"><i
                                class="fab fa-facebook"></i></a>
                        <a href="https://www.instagram.com/taxithionville/" target="_blank" aria-label="Instagram"
                            style="color: white; font-size: 1.5rem; transition: color 0.3s;"
                            onmouseover="this.style.color='#DC143C'" onmouseout="this.style.color='white'"><i
                                class="fab fa-instagram"></i></a>
                        <a href="https://www.snapchat.com/add/taxi.uno?share_id=xrcJqnV1nJI&locale=fr-FR" target="_blank"
                            aria-label="Snapchat" style="color: white; font-size: 1.5rem; transition: color 0.3s;"
                            onmouseover="this.style.color='#DC143C'" onmouseout="this.style.color='white'"><i
                                class="fab fa-snapchat-ghost"></i></a>
                        <a href="https://tiktok.com/@taxithionville" target="_blank" aria-label="TikTok"
                            style="color: white; font-size: 1.5rem; transition: color 0.3s;"
                            onmouseover="this.style.color='#DC143C'" onmouseout="this.style.color='white'"><i
                                class="fab fa-tiktok"></i></a>
                        <a href="https://www.youtube.com/@taxithionville/featured" target="_blank" aria-label="YouTube"
                            style="color: white; font-size: 1.5rem; transition: color 0.3s;"
                            onmouseover="this.style.color='#DC143C'" onmouseout="this.style.color='white'"><i
                                class="fab fa-youtube"></i></a>
                        <a href="https://wa.me/33758040594" target="_blank" aria-label="WhatsApp"
                            style="color: white; font-size: 1.5rem; transition: color 0.3s;"
                            onmouseover="this.style.color='#DC143C'" onmouseout="this.style.color='white'"><i
                                class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="footer__section">
                    <h4 class="footer__subtitle">Taxi Due - Votre confort est notre priorité.</h4>
                    <nav class="footer__nav">
                        <a href="#accueil" class="footer__nav-link">Accueil</a>
                        <a href="#services" class="footer__nav-link">Nos Services</a>
                        <a href="#reservation" class="footer__nav-link">Réserver</a>
                        <a href="{{ route('estimation') }}" class="footer__nav-link">Estimation</a>
                        <a href="{{ route('mentions-legales') }}" class="footer__nav-link">Mentions Légales</a>
                    </nav>
                </div>
            </div>
            <div class="footer__copyright">
                <p>&copy; 2024 Taxi DUE. Tous droits réservés.</p>
            </div>
        </div>

        <a href="https://wa.me/33758040594" class="whatsapp-float" aria-label="Contactez-nous sur WhatsApp" target="_blank">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-whatsapp"
                viewBox="0 0 16 16">
                <path
                    d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232" />
            </svg>
        </a>
    </footer>
    <!-- Bottom Mobile Action Bar -->
    <div class="mobile-action-bar">
        <a href="https://wa.me/33758040594" class="mobile-action-btn mobile-action-btn--whatsapp" target="_blank">
            <i class="fab fa-whatsapp"></i><br>
            <span>WhatsApp</span>
        </a>
        <a href="tel:+33758040594" class="mobile-action-btn mobile-action-btn--call">
            <i class="fas fa-phone-alt"></i><br>
            <span>Appeler</span>
        </a>
        <button onclick="document.getElementById('reservation').scrollIntoView({behavior: 'smooth'})"
            class="mobile-action-btn mobile-action-btn--book">
            <i class="fas fa-taxi"></i><br>
            <span>Réserver</span>
        </button>
    </div>

    <div class="thionville-modal" id="thionvilleModal" aria-hidden="true">
        <div class="thionville-modal__card" role="dialog" aria-modal="true" aria-labelledby="thionvilleModalTitle">
            <button type="button" class="thionville-modal__close" id="closeThionvilleModal" aria-label="Fermer">
                <i class="fas fa-times"></i>
            </button>
            <div class="thionville-modal__inner">
                <div class="thionville-modal__brand">
                    <div class="thionville-modal__logo-wrap">
                        <div class="thionville-modal__logo-frame">
                            <img src="{{ asset('image/image8.png') }}" alt="Taxi Uno" class="thionville-modal__logo">
                        </div>
                        <div class="thionville-modal__brand-tag">
                            <i class="fas fa-location-dot"></i>
                            Thionville
                        </div>
                        <div class="thionville-modal__brand-name">Taxi Uno</div>
                        <p class="thionville-modal__brand-text">Un acces dedie pour orienter les demandes de reservation vers la bonne plateforme.</p>
                    </div>
                </div>
                <div class="thionville-modal__content">
                    <div class="thionville-modal__label">
                        <i class="fas fa-taxi"></i>
                        Zone Thionville
                    </div>
                    <h2 class="thionville-modal__title" id="thionvilleModalTitle">Reservez votre taxi a Thionville sur notre site Taxi Uno.</h2>
                    <p class="thionville-modal__text">Pour Thionville, nous vous redirigeons vers une presentation Taxi Uno plus adaptee, avec une navigation plus claire et un parcours de reservation plus direct.</p>
                    <p class="thionville-modal__text">Si vous souhaitez continuer, cliquez sur Oui et vous serez envoye vers taxiuno.fr.</p>
                    <div class="thionville-modal__stats">
                        <div class="thionville-modal__stat">Acces dedie Thionville</div>
                        <div class="thionville-modal__stat">Reservation plus rapide</div>
                        <div class="thionville-modal__stat">Redirection officielle</div>
                    </div>
                    <div class="thionville-modal__highlight">Vous restez sur le meme univers de service, mais sur la page Taxi Uno la plus pertinente pour les demandes a Thionville.</div>
                    
                    <!-- Compte à rebours -->
                    <div class="thionville-modal__countdown" style="margin-top: 1.5rem; padding: 1rem; border-radius: 18px; background: linear-gradient(135deg, rgba(179, 18, 55, 0.08) 0%, rgba(255, 122, 89, 0.1) 100%); text-align: center;">
                        <div style="font-size: 1.1rem; font-weight: 700; color: #7f1d1d; margin-bottom: 0.5rem;">
                            <i class="fas fa-clock"></i> Redirection automatique dans
                        </div>
                        <div id="countdown" style="font-size: 2.5rem; font-weight: 900; color: #b31237;">15</div>
                        <div style="font-size: 0.9rem; color: #7c2d12; margin-top: 0.5rem;">secondes</div>
                    </div>
                    
                    <div class="thionville-modal__actions">
                        <a href="https://taxiuno.fr" target="_blank" rel="noopener noreferrer" class="thionville-modal__btn thionville-modal__btn--yes">Oui, aller sur Taxi Uno</a>
                        <button type="button" class="thionville-modal__btn thionville-modal__btn--no" id="declineThionvilleModal">Non, rester ici</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        (function() {
            const modal = document.getElementById('thionvilleModal');
            const openBtn = document.getElementById('openThionvilleModal');
            const closeBtn = document.getElementById('closeThionvilleModal');
            const declineBtn = document.getElementById('declineThionvilleModal');
            const countdownEl = document.getElementById('countdown');
            
            let countdownInterval;
            let countdownValue = 15;

            if (!modal || !openBtn) return;

            function startCountdown() {
                countdownValue = 15;
                countdownEl.textContent = countdownValue;
                
                // Clear any existing interval
                if (countdownInterval) {
                    clearInterval(countdownInterval);
                }
                
                countdownInterval = setInterval(() => {
                    countdownValue--;
                    countdownEl.textContent = countdownValue;
                    
                    // Change color when time is running out
                    if (countdownValue <= 5) {
                        countdownEl.style.color = '#dc2626';
                    }
                    
                    if (countdownValue <= 0) {
                        clearInterval(countdownInterval);
                        // Redirect to taxiuno.fr
                        window.location.href = 'https://taxiuno.fr';
                    }
                }, 1000);
            }

            function stopCountdown() {
                if (countdownInterval) {
                    clearInterval(countdownInterval);
                }
            }

            function openModal() {
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('thionville-modal-open');
                startCountdown(); // Start countdown when modal opens
            }

            function closeModal() {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('thionville-modal-open');
                stopCountdown(); // Stop countdown when modal closes
            }

            openBtn.addEventListener('click', openModal);

            if (closeBtn) {
                closeBtn.addEventListener('click', closeModal);
            }

            if (declineBtn) {
                declineBtn.addEventListener('click', closeModal);
            }

            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                    closeModal();
                }
            });
        })();
    </script>
@endsection
