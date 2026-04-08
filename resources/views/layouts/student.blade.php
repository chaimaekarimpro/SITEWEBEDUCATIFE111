<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChallengeMe | @yield('title', 'Espace Élève')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* BASE CSS */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', system-ui, sans-serif;
            background: linear-gradient(135deg, #1e40af, #0ea5e9);
            background-size: 300% 300%;
            animation: gradientFlow 12s ease infinite;
            overflow-x: hidden;
            color: #f8fafc;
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
            background: rgba(30, 58, 138, 0.65);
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
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            background: rgba(255,255,255,0.1);
            padding: 0.4rem 0.8rem;
            border-radius: 2rem;
            backdrop-filter: blur(4px);
            color: white;
        }
        .avatar {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #38bdf8, #2563eb);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: white;
            font-size: 0.9rem;
        }
        .card {
            background: rgba(30, 58, 138, 0.4);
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
        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 2rem;
            font-size: 0.7rem;
            font-weight: 500;
        }
        .badge-primary { background: rgba(56,189,248,0.2); color: #38bdf8; }
        .badge-warning { background: rgba(250,204,21,0.2); color: #facc15; }
        .badge-success { background: rgba(34,197,94,0.2); color: #4ade80; }
        /* Mobile handling */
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
                <div style="margin-top:0.5rem; font-size:0.7rem; color:#94a3b8;">{{ auth()->user()->school ?? 'Module Élève' }}</div>
            </div>
            <nav class="sidebar-nav">
                <a href="{{ route('student.dashboard') }}" class="nav-item {{ request()->routeIs('student.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i><span>Tableau de bord</span></a>
                <a href="{{ route('student.challenges.index') }}" class="nav-item {{ request()->routeIs('student.challenges*') ? 'active' : '' }}"><i class="fas fa-trophy"></i><span>Mes Challenges</span></a>
                <a href="{{ route('student.progression') }}" class="nav-item {{ request()->routeIs('student.progression') ? 'active' : '' }}"><i class="fas fa-chart-line"></i><span>Ma Progression</span></a>
                <a href="{{ route('student.rankings.school') }}" class="nav-item {{ request()->routeIs('student.rankings.school') ? 'active' : '' }}"><i class="fas fa-school"></i><span>Classement école</span></a>
                <a href="{{ route('student.rankings.global') }}" class="nav-item {{ request()->routeIs('student.rankings.global') ? 'active' : '' }}"><i class="fas fa-medal"></i><span>Classement global</span></a>
                <a href="{{ route('student.profile') }}" class="nav-item {{ request()->routeIs('student.profile') ? 'active' : '' }}"><i class="fas fa-user"></i><span>Mon Profil</span></a>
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
                <div class="topbar-right">
                    <div class="user-profile">
                        <div class="avatar">{{ substr(auth()->user()->first_name ?? auth()->user()->name, 0, 1) }}</div>
                        <span>{{ auth()->user()->first_name ?? auth()->user()->name }}</span>
                    </div>
                </div>
            </header>

            <div class="main-content">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
