<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChallengeMe | @yield('title', 'Tableau de bord Enseignant')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', system-ui, sans-serif;
            background: linear-gradient(135deg, #0f172a,  #0c4a6e);
            background-size: 300% 300%;
            animation: gradientFlow 12s ease infinite;
            overflow-x: hidden;
            color: #f1f5f9;
        }
        @keyframes gradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .particle {
            position: fixed;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 50%;
            pointer-events: none;
            filter: blur(50px);
            animation: floatParticle 20s infinite alternate ease-in-out;
            z-index: 0;
        }
        @keyframes floatParticle {
            0% { transform: translate(0,0) scale(1); opacity: 0.3; }
            100% { transform: translate(40px,-40px) scale(1.3); opacity: 0.6; }
        }
        .dashboard-layout {
            display: flex;
            position: relative;
            z-index: 2;
            min-height: 100vh;
        }
        .sidebar {
            width: 280px;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(16px);
            border-right: 1px solid rgba(255,255,255,0.15);
            padding: 2rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
            flex-shrink: 0;
        }
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-size: 1.6rem;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #a5f3fc);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }
        .sidebar-logo i { font-size: 2rem; color: #38bdf8; }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.8rem 1rem;
            border-radius: 1rem;
            color: #e2e8f0;
            text-decoration: none;
            transition: 0.2s;
            font-weight: 500;
        }
        .nav-item i { width: 1.8rem; font-size: 1.2rem; }
        .nav-item:hover, .nav-item.active { background: rgba(56,189,248,0.2); color: #38bdf8; }
        .main-wrapper {
            flex: 1;
            padding: 1.5rem 2rem;
            overflow-y: auto;
            height: 100vh;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .page-title {
            font-size: 1.8rem;
            font-weight: 600;
            background: linear-gradient(135deg, #fff, #a5f3fc);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }
        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: rgba(255,255,255,0.1);
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            backdrop-filter: blur(4px);
            color: white;
        }
        .avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #38bdf8, #2563eb);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: white;
        }
        .card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            padding: 1.5rem;
            border: 1px solid rgba(255,255,255,0.15);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 30px -12px rgba(0,0,0,0.3);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
        }
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .section-header h3 {
            font-size: 1.2rem;
            font-weight: 600;
            color: white;
        }
        .btn {
            background: rgba(56,189,248,0.2);
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 2rem;
            color: #38bdf8;
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: linear-gradient(90deg, #2563eb, #38bdf8);
            color: white;
        }
        .btn-outline {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.3);
            color: #e2e8f0;
        }
        .form-control {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 1rem;
            padding: 0.6rem 1rem;
            color: white;
            outline: none;
            width: 100%;
        }
        .form-control:focus {
            border-color: #38bdf8;
        }
        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 2rem;
            font-size: 0.7rem;
            font-weight: 500;
        }
        .badge-primary { background: rgba(56,189,248,0.2); color: #38bdf8; }
        .badge-success { background: rgba(34,197,94,0.2); color: #4ade80; }
        .badge-warning { background: rgba(250,204,21,0.2); color: #facc15; }
        .badge-danger { background: rgba(2ef,68,68,0.2); color: #ef4444; }

        @media (max-width: 768px) {
            .sidebar { width: 80px; padding: 1rem 0.5rem; }
            .sidebar-logo span, .nav-item span { display: none; }
            .sidebar-logo i { margin: 0 auto; }
            .nav-item { justify-content: center; }
            .main-wrapper { padding: 1rem; }
        }
        @yield('extra-css')
    </style>
</head>
<body>
    <div class="particle" style="width:300px;height:300px;top:-100px;left:-100px;"></div>
    <div class="particle" style="width:500px;height:500px;bottom:-200px;right:-200px;"></div>
    <div class="particle" style="width:200px;height:200px;top:40%;right:10%;"></div>

    <div class="dashboard-layout">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo"><i class="fas fa-bolt"></i><span>ChallengeMe</span></div>
                <div style="margin-top:0.5rem; font-size:0.7rem; color:#94a3b8;">Enseignant - {{ auth()->user()->school ?? 'École Globale' }}</div>
            </div>
            <nav class="sidebar-nav">
                <a href="{{ route('teacher.dashboard') }}" class="nav-item {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i><span>Tableau de bord</span></a>
                <a href="{{ route('teacher.challenges.index') }}" class="nav-item {{ request()->routeIs('teacher.challenges.*') ? 'active' : '' }}"><i class="fas fa-trophy"></i><span>Mes challenges</span></a>
                <a href="{{ route('teacher.questions.index') }}" class="nav-item {{ request()->routeIs('teacher.questions.*') ? 'active' : '' }}"><i class="fas fa-question-circle"></i><span>Banque de questions</span></a>
            </nav>
            <div style="margin-top:auto; border-top:1px solid rgba(255,255,255,0.1); padding-top:1rem;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-item" style="color:#f87171; background:transparent; border:none; width:100%; text-align:left; font-size:1rem; cursor:pointer;">
                        <i class="fas fa-sign-out-alt" style="width: 1.8rem; font-size: 1.2rem;"></i><span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="main-wrapper">
            <header class="topbar">
                <h1 class="page-title">@yield('page-title')</h1>
                <div class="user-profile">
                    <div class="avatar">{{ substr(auth()->user()->first_name ?? auth()->user()->name ?? 'P', 0, 1) }}</div>
                    <span>{{ auth()->user()->first_name ?? auth()->user()->name }}</span>
                </div>
            </header>

            @yield('content')
        </main>
    </div>
</body>
</html>
