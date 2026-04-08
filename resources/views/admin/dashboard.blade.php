<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChallengeMe | Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', system-ui, sans-serif;
            background: linear-gradient(135deg, #0f172a,  #0c4a6e);
            background-size: 300% 300%;
            animation: gradientFlow 12s ease infinite;
            overflow-x: hidden;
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
        .sidebar-logo i {
            font-size: 2rem;
            color: #38bdf8;
        }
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
        .nav-item i {
            width: 1.8rem;
            font-size: 1.2rem;
        }
        .nav-item:hover, .nav-item.active {
            background: rgba(56,189,248,0.2);
            color: #38bdf8;
        }
        .main-wrapper {
            flex: 1;
            padding: 1.5rem 2rem;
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
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.5rem;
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
        .stat-card {
            display: flex;
            align-items: center;
            gap: 1.2rem;
        }
        .stat-icon {
            width: 56px;
            height: 56px;
            background: rgba(56,189,248,0.2);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: #38bdf8;
        }
        .stat-info .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: white;
        }
        .stat-info .stat-label {
            color: #cbd5e6;
            font-size: 0.9rem;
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
        .view-all {
            color: #38bdf8;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .chart-container {
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            height: 200px;
            gap: 1rem;
            margin-top: 1rem;
        }
        .chart-bar {
            flex: 1;
            background: linear-gradient(to top, #38bdf8, #2563eb);
            border-radius: 0.5rem 0.5rem 0 0;
            position: relative;
            transition: height 0.3s;
        }
        .chart-bar::after {
            content: attr(data-label);
            position: absolute;
            bottom: -1.8rem;
            left: 50%;
            transform: translateX(-50%);
            font-size: 0.7rem;
            color: #cbd5e6;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 0.8rem 0.5rem;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            color: #f1f5f9;
        }
        th {
            color: #94a3b8;
            font-weight: 500;
        }
        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 2rem;
            font-size: 0.7rem;
            font-weight: 500;
        }
        .badge-success {
            background: rgba(34,197,94,0.2);
            color: #4ade80;
        }
        .badge-warning {
            background: rgba(250,204,21,0.2);
            color: #facc15;
        }
        .action-btn {
            background: transparent;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            transition: color 0.2s;
        }
        .action-btn:hover {
            color: #38bdf8;
        }
        @media (max-width: 768px) {
            .sidebar { width: 80px; padding: 1rem 0.5rem; }
            .sidebar-logo span, .nav-item span { display: none; }
            .sidebar-logo i { margin: 0 auto; }
            .nav-item { justify-content: center; }
            .main-wrapper { padding: 1rem; }
        }
         .card h3{color:#617993 }

        /* Logout button style to match nav-item */
        .logout-btn {
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            font-family: inherit;
            font-size: 1rem;
        }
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
                <div style="font-size:0.7rem;color:#94a3b8;margin-top:0.5rem;">Espace Administrateur</div>
            </div>
            
            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="nav-item active"><i class="fas fa-home"></i><span>Dashboard</span></a>
                <a href="{{ route('admin.users.index') }}" class="nav-item"><i class="fas fa-users"></i><span>Utilisateurs</span></a>
            </nav>
            
            <div style="margin-top:auto;border-top:1px solid rgba(255,255,255,0.1);padding-top:1rem;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-item logout-btn" style="color:#f87171;">
                        <i class="fas fa-sign-out-alt"></i><span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </aside>
        
        <main class="main-wrapper">
            <header class="topbar">
                <h1 class="page-title">Tableau de bord</h1>
                <div class="user-profile">
                    <div class="avatar">{{ substr(auth()->user()->first_name ?? 'A', 0, 1) }}</div>
                    <span>{{ auth()->user()->first_name }} {{ auth()->user()->name }}</span>
                </div>
            </header>
            
            <div class="grid" style="margin-bottom:2rem;">
                <div class="card stat-card">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <div class="stat-value">{{ \App\Models\User::count() }}</div>
                        <div class="stat-label">Utilisateurs Totaux</div>
                    </div>
                </div>
                <!-- Vous pourrez rajouter d'autres statistiques dynamiques ici -->
            </div>
            
        </main>
    </div>
</body>
</html>
