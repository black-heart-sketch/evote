<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Vote électronique sécurisé, auditable et basé sur les rôles">
    <title>eVote — L'avenir du vote démocratique</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #0a0a0a;
            color: #ffffff;
            overflow-x: hidden;
        }
        
        /* Animated Background */
        .bg-animated {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
            z-index: -2;
        }
        
        .bg-animated::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 80%, rgba(76, 29, 149, 0.3) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(5, 150, 105, 0.3) 0%, transparent 50%),
                        radial-gradient(circle at 40% 40%, rgba(239, 68, 68, 0.2) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        /* Glass morphism effect */
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
        }
        
        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 700;
            font-size: 1.25rem;
            text-decoration: none;
            color: #ffffff;
        }
        
        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #10b981, #059669);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.3);
        }
        
        .nav {
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        
        .nav a {
            color: #d1d5db;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .nav a:hover {
            color: #10b981;
        }
        
        .nav a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #10b981, #059669);
            transition: width 0.3s ease;
        }
        
        .nav a:hover::after {
            width: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(16, 185, 129, 0.4);
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }
        
        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 6rem 2rem 2rem;
            position: relative;
        }
        
        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }
        
        .hero-text {
            z-index: 10;
        }
        
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #10b981;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 2rem;
        }
        
        .badge::before {
            content: '🔒';
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .hero h1 {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #ffffff 0%, #10b981 100%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .hero p {
            font-size: 1.25rem;
            color: #d1d5db;
            line-height: 1.6;
            margin-bottom: 2rem;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 3rem;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .stat {
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: #10b981;
            display: block;
        }
        
        .stat-label {
            color: #9ca3af;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        /* Hero Visualization */
        .hero-visual {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .voting-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            width: 100%;
            max-width: 400px;
            position: relative;
            overflow: hidden;
            animation: cardFloat 6s ease-in-out infinite;
        }
        
        @keyframes cardFloat {
            0%, 100% { transform: translateY(0) rotateY(0); }
            50% { transform: translateY(-10px) rotateY(5deg); }
        }
        
        .voting-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(16, 185, 129, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
            border-radius: 20px;
            z-index: -1;
        }
        
        .card-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .card-subtitle {
            color: #9ca3af;
            font-size: 0.875rem;
        }
        
        .candidate {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .candidate:hover {
            background: rgba(16, 185, 129, 0.1);
            border-color: rgba(16, 185, 129, 0.3);
            transform: translateX(5px);
        }
        
        .candidate-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #10b981, #059669);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        
        .candidate-info {
            flex: 1;
        }
        
        .candidate-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .candidate-party {
            color: #9ca3af;
            font-size: 0.875rem;
        }
        
        .vote-btn {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }
        
        .vote-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(16, 185, 129, 0.4);
        }
        
        /* Features Section */
        .features {
            padding: 6rem 2rem;
            position: relative;
        }
        
        .features-content {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }
        
        .section-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #ffffff 0%, #10b981 100%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .section-subtitle {
            font-size: 1.25rem;
            color: #9ca3af;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(16, 185, 129, 0.05) 0%, rgba(139, 92, 246, 0.05) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }
        
        .feature-card:hover::before {
            opacity: 1;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            border-color: rgba(16, 185, 129, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: linear-gradient(135deg, #10b981, #059669);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }
        
        .feature-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .feature-description {
            color: #d1d5db;
            line-height: 1.6;
        }
        
        /* Roles Section */
        .roles {
            padding: 6rem 2rem;
            background: rgba(255, 255, 255, 0.02);
        }
        
        .roles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 4rem;
        }
        
        .role-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .role-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg, transparent, rgba(16, 185, 129, 0.1), transparent);
            animation: rotate 8s linear infinite;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .role-card:hover::before {
            opacity: 1;
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .role-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: rgba(16, 185, 129, 0.3);
        }
        
        .role-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #10b981;
        }
        
        .role-description {
            color: #d1d5db;
        }
        
        /* How it Works */
        .how-it-works {
            padding: 6rem 2rem;
        }
        
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 4rem;
        }
        
        .step-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .step-card:hover {
            transform: translateY(-10px);
            border-color: rgba(16, 185, 129, 0.3);
        }
        
        .step-number {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #10b981, #059669);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.25rem;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }
        
        .step-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 1rem 0;
        }
        
        .step-description {
            color: #d1d5db;
            line-height: 1.6;
        }
        
        /* FAQ Section */
        .faq {
            padding: 6rem 2rem;
            background: rgba(255, 255, 255, 0.02);
        }
        
        .faq-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-top: 4rem;
        }
        
        .faq-item {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 2rem;
            transition: all 0.3s ease;
        }
        
        .faq-item:hover {
            border-color: rgba(16, 185, 129, 0.3);
            transform: translateY(-5px);
        }
        
        .faq-question {
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.125rem;
        }
        
        .faq-answer {
            color: #d1d5db;
            line-height: 1.6;
        }
        
        /* CTA Section */
        .cta {
            padding: 6rem 2rem;
            text-align: center;
        }
        
        .cta-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .cta h2 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #ffffff 0%, #10b981 100%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .cta p {
            font-size: 1.25rem;
            color: #9ca3af;
            margin-bottom: 3rem;
        }
        
        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        
        /* Footer */
        .footer {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2rem;
            text-align: center;
            color: #9ca3af;
        }
        
        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .header-content {
                padding: 1rem;
            }
            
            .nav {
                display: none;
            }
            
            .hero-content {
                grid-template-columns: 1fr;
                gap: 2rem;
                text-align: center;
            }
            
            .hero-buttons {
                flex-direction: column;
            }
            
            .stats {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .features-grid,
            .roles-grid,
            .steps-grid,
            .faq-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .cta-buttons {
                flex-direction: column;
            }
        }
        
        /* Scroll Animations */
        @keyframes slideInUp {
            from {
                transform: translateY(100px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .animate-on-scroll {
            animation: slideInUp 0.8s ease forwards;
        }
    </style>
</head>
<body>
    <div class="bg-animated"></div>
    
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <a href="#" class="logo">
                <div class="logo-icon">e</div>
                <span>eVote</span>
            </a>
            <nav class="nav">
                <a href="#features">Fonctionnalités</a>
                <a href="#roles">Rôles</a>
                <a href="#how">Fonctionnement</a>
                <a href="#faq">FAQ</a>
            </nav>
            <div style="display: flex; gap: 1rem;">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-secondary">Tableau de bord</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-secondary">Se connecter</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-primary">Commencer</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </header>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <div class="badge">
                    Sécurisé • Auditable • Basé sur les rôles
                </div>
                <h1>L'avenir du vote démocratique est ici</h1>
                <p>Révolutionnez vos élections avec une plateforme ultra-moderne. Bulletins infalsifiables, analyses temps réel et sécurité de niveau bancaire.</p>
                <div class="hero-buttons">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary">Démarrer gratuitement</a>
                    @endif
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="btn-secondary">Se connecter</a>
                    @else
                        <a href="#features" class="btn-secondary">Voir la démo</a>
                    @endif
                </div>
                <div class="stats">
                    <div class="stat">
                        <span class="stat-number">99,9%</span>
                        <span class="stat-label">Disponibilité</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">500k+</span>
                        <span class="stat-label">Votes sécurisés</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">&lt;50ms</span>
                        <span class="stat-label">Latence</span>
                    </div>
                </div>
            </div>
            <div class="hero-visual">
                <div class="voting-card">
                    @php
                        // Allow controller to pass $featuredPoll. Otherwise pick the latest ongoing poll.
                        $poll = isset($featuredPoll) ? $featuredPoll : \App\Models\Poll::with(['candidates'])
                            ->where('start_date', '<=', now())
                            ->where('end_date', '>=', now())
                            ->latest('start_date')
                            ->first();
                    @endphp

                    <div class="card-header">
                        <h3 class="card-title">{{ $poll?->title ?? 'Aucun scrutin actif' }}</h3>
                        <p class="card-subtitle">
                            @if($poll)
                                Choisissez votre candidat
                            @else
                                Aucun scrutin en cours pour le moment
                            @endif
                        </p>
                    </div>

                    @if($poll && $poll->candidates->count())
                        @foreach($poll->candidates->take(5) as $candidate)
                            <div class="candidate">
                                <div class="candidate-avatar">{{ mb_strtoupper(mb_substr($candidate->name, 0, 1)) }}</div>
                                <div class="candidate-info">
                                    <div class="candidate-name">{{ $candidate->name }}</div>
                                    <div class="candidate-party">{{ $candidate->party }}</div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="candidate">
                            <div class="candidate-avatar">—</div>
                            <div class="candidate-info">
                                <div class="candidate-name">En attente de candidats</div>
                                <div class="candidate-party">Revenez bientôt</div>
                            </div>
                        </div>
                    @endif

                    @if($poll)
                        @auth
                            <a href="{{ route('voter.polls.show', $poll) }}" class="vote-btn" style="display:inline-block; text-align:center;">Aller au scrutin</a>
                        @else
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="vote-btn" style="display:inline-block; text-align:center;">Se connecter pour voter</a>
                            @else
                                <a href="#features" class="vote-btn" style="display:inline-block; text-align:center;">En savoir plus</a>
                            @endif
                        @endauth
                    @else
                        <a href="#features" class="vote-btn" style="display:inline-block; text-align:center;">Découvrir les fonctionnalités</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section id="features" class="features">
        <div class="features-content">
            <div class="section-header">
                <h2 class="section-title">Pourquoi eVote ?</h2>
                <p class="section-subtitle">La technologie au service de la démocratie</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🔐</div>
                    <h3 class="feature-title">Sécurité absolue</h3>
                    <p class="feature-description">Chiffrement de bout en bout, authentification multi-facteurs et audit trails complets pour une sécurité inégalée.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3 class="feature-title">Performances ultra-rapides</h3>
                    <p class="feature-description">Infrastructure cloud haute performance capable de traiter des millions de votes simultanément sans latence.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h3 class="feature-title">Contrôle d'accès précis</h3>
                    <p class="feature-description">Système de rôles granulaire permettant un contrôle fin des permissions selon votre organisation.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3 class="feature-title">Analytics avancés</h3>
                    <p class="feature-description">Tableaux de bord interactifs et rapports détaillés pour suivre vos élections en temps réel.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔍</div>
                    <h3 class="feature-title">Transparence totale</h3>
                    <p class="feature-description">Journal d'audit immutable et vérifications cryptographiques pour une transparence maximale.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🌍</div>
                    <h3 class="feature-title">Accessibilité universelle</h3>
                    <p class="feature-description">Interface responsive et accessible, compatible avec tous les appareils et assistances.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Roles Section -->
    <section id="roles" class="roles">
        <div class="features-content">
            <div class="section-header">
                <h2 class="section-title">Conçu pour tous</h2>
                <p class="section-subtitle">Chaque rôle a sa place dans l'écosystème</p>
            </div>
            <div class="roles-grid">
                <div class="role-card">
                    <h3 class="role-title">👑 Administrateur</h3>
                    <p class="role-description">Contrôle total du système, gestion des utilisateurs, configuration avancée et supervision globale des opérations.</p>
                </div>
                <div class="role-card">
                    <h3 class="role-title">⚖️ Agent électoral</h3>
                    <p class="role-description">Création et gestion des scrutins, validation des candidatures et supervision du processus électoral.</p>
                </div>
                <div class="role-card">
                    <h3 class="role-title">📋 Gestionnaire de candidats</h3>
                    <p class="role-description">Administration des profils candidats, gestion des programmes électoraux et coordination des campagnes.</p>
                </div>
                <div class="role-card">
                    <h3 class="role-title">🗳️ Votant</h3>
                    <p class="role-description">Accès simplifié aux scrutins, consultation des candidats et participation sécurisée au processus démocratique.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- How it Works Section -->
    <section id="how" class="how-it-works">
        <div class="features-content">
            <div class="section-header">
                <h2 class="section-title">Comment ça marche</h2>
                <p class="section-subtitle">4 étapes pour révolutionner vos élections</p>
            </div>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3 class="step-title">Configuration initiale</h3>
                    <p class="step-description">Créez votre organisation, définissez les rôles et configurez les paramètres de sécurité selon vos besoins spécifiques.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3 class="step-title">Création de l'élection</h3>
                    <p class="step-description">Définissez les scrutins, ajoutez les candidats et configurez les périodes de vote avec notre interface intuitive.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3 class="step-title">Invitation des électeurs</h3>
                    <p class="step-description">Invitez vos électeurs via email, SMS ou intégration SSO. Chaque vote est unique et vérifiable.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h3 class="step-title">Résultats en temps réel</h3>
                    <p class="step-description">Suivez les résultats en direct avec nos tableaux de bord interactifs et exportez les rapports détaillés.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- FAQ Section -->
    <section id="faq" class="faq">
        <div class="features-content">
            <div class="section-header">
                <h2 class="section-title">Questions fréquentes</h2>
                <p class="section-subtitle">Tout ce que vous devez savoir</p>
            </div>
            <div class="faq-grid">
                <div class="faq-item">
                    <h3 class="faq-question">Comment garantissez-vous la sécurité des votes ?</h3>
                    <p class="faq-answer">Nous utilisons un chiffrement AES-256, une authentification multi-facteurs et des contraintes de base de données pour empêcher les votes multiples. Chaque action est auditée.</p>
                </div>
                <div class="faq-item">
                    <h3 class="faq-question">Puis-je auditer toutes les actions ?</h3>
                    <p class="faq-answer">Absolument. Toutes les actions critiques sont enregistrées dans un journal d'audit immutable avec horodatage et traçabilité complète.</p>
                </div>
                <div class="faq-item">
                    <h3 class="faq-question">Combien d'électeurs peuvent voter simultanément ?</h3>
                    <p class="faq-answer">Notre infrastructure cloud peut gérer des millions de votes simultanés avec une latence inférieure à 50ms et une disponibilité de 99,9%.</p>
                </div>
                <div class="faq-item">
                    <h3 class="faq-question">L'interface est-elle accessible sur mobile ?</h3>
                    <p class="faq-answer">Oui, notre interface responsive est optimisée pour tous les appareils : smartphones, tablettes et ordinateurs de bureau.</p>
                </div>
                <div class="faq-item">
                    <h3 class="faq-question">Peut-on intégrer avec nos systèmes existants ?</h3>
                    <p class="faq-answer">Nous proposons des API REST complètes et la compatibilité SSO (SAML, OAuth) pour une intégration transparente avec vos systèmes.</p>
                </div>
                <div class="faq-item">
                    <h3 class="faq-question">Quels formats d'export sont disponibles ?</h3>
                    <p class="faq-answer">Exportez vos résultats en CSV, Excel, PDF ou JSON. Nos rapports incluent graphiques interactifs et analyses détaillées.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-content">
            <h2>Prêt à révolutionner vos élections ?</h2>
            <p>Rejoignez des milliers d'organisations qui font confiance à eVote pour leurs processus démocratiques.</p>
            <div class="cta-buttons">
                <a href="#" class="btn-primary" style="padding: 1rem 2rem; font-size: 1.125rem;">Commencer gratuitement</a>
                <a href="#" class="btn-secondary" style="padding: 1rem 2rem; font-size: 1.125rem;">Demander une démo</a>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="features-content">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <p>&copy; 2025 eVote. Tous droits réservés.</p>
                <p>Propulsé par Laravel • Vite • Tailwind CSS</p>
            </div>
        </div>
    </footer>
    
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Header background on scroll
        const header = document.querySelector('.header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                header.style.background = 'rgba(10, 10, 10, 0.95)';
            } else {
                header.style.background = 'rgba(10, 10, 10, 0.8)';
            }
        });
        
        // Animate elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'slideInUp 0.8s ease forwards';
                }
            });
        }, observerOptions);
        
        // Observe all cards and sections
        document.querySelectorAll('.feature-card, .role-card, .step-card, .faq-item').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(50px)';
            observer.observe(el);
        });
        
        // Interactive voting card
        const candidates = document.querySelectorAll('.candidate');
        const voteBtn = document.querySelector('.vote-btn');
        let selectedCandidate = null;
        
        candidates.forEach((candidate, index) => {
            candidate.addEventListener('click', () => {
                // Remove selection from all candidates
                candidates.forEach(c => {
                    c.style.background = 'rgba(255, 255, 255, 0.05)';
                    c.style.borderColor = 'rgba(255, 255, 255, 0.1)';
                });
                
                // Select clicked candidate
                candidate.style.background = 'rgba(16, 185, 129, 0.2)';
                candidate.style.borderColor = 'rgba(16, 185, 129, 0.5)';
                selectedCandidate = index;
                
                // Enable vote button
                voteBtn.style.opacity = '1';
                voteBtn.style.cursor = 'pointer';
            });
        });
        
        voteBtn.addEventListener('click', () => {
            if (selectedCandidate !== null) {
                voteBtn.textContent = 'Vote enregistré ✓';
                voteBtn.style.background = 'linear-gradient(135deg, #059669, #047857)';
                
                // Confetti effect
                for (let i = 0; i < 50; i++) {
                    createConfetti();
                }
            }
        });
        
        function createConfetti() {
            const confetti = document.createElement('div');
            confetti.style.position = 'fixed';
            confetti.style.width = '10px';
            confetti.style.height = '10px';
            confetti.style.background = `hsl(${Math.random() * 360}, 70%, 60%)`;
            confetti.style.left = Math.random() * window.innerWidth + 'px';
            confetti.style.top = '-10px';
            confetti.style.borderRadius = '50%';
            confetti.style.pointerEvents = 'none';
            confetti.style.zIndex = '9999';
            document.body.appendChild(confetti);
            
            const fallAnimation = confetti.animate([
                { transform: 'translateY(0) rotate(0deg)', opacity: 1 },
                { transform: `translateY(${window.innerHeight + 100}px) rotate(720deg)`, opacity: 0 }
            ], {
                duration: 3000,
                easing: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)'
            });
            
            fallAnimation.onfinish = () => confetti.remove();
        }
        
        // Parallax effect for background
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const rate = scrolled * -0.5;
            document.querySelector('.bg-animated').style.transform = `translateY(${rate}px)`;
        });
        
        // Dynamic stats counter animation
        const stats = document.querySelectorAll('.stat-number');
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = entry.target;
                    const text = target.textContent;
                    const number = parseInt(text.replace(/\D/g, ''));
                    
                    if (number) {
                        animateNumber(target, 0, number, text);
                    }
                    statsObserver.unobserve(target);
                }
            });
        });
        
        stats.forEach(stat => statsObserver.observe(stat));
        
        function animateNumber(element, start, end, originalText) {
            const duration = 2000;
            const increment = end / (duration / 16);
            let current = start;
            
            const timer = setInterval(() => {
                current += increment;
                if (current >= end) {
                    current = end;
                    clearInterval(timer);
                }
                
                if (originalText.includes('k')) {
                    element.textContent = Math.floor(current) + 'k+';
                } else if (originalText.includes('%')) {
                    element.textContent = (current / 10).toFixed(1) + '%';
                } else if (originalText.includes('ms')) {
                    element.textContent = '<' + Math.floor(current) + 'ms';
                } else {
                    element.textContent = Math.floor(current).toLocaleString();
                }
            }, 16);
        }
    </script>
</body>
</html>