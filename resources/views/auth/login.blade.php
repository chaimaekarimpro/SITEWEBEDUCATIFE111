<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | ChallengeMe</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: stretch;
            position: relative;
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
            position: absolute;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            pointer-events: none;
            filter: blur(40px);
            animation: floatParticle 18s infinite alternate ease-in-out;
            z-index: 1;
        }
        @keyframes floatParticle {
            0% { transform: translate(0, 0) scale(1); opacity: 0.3; }
            100% { transform: translate(40px, -30px) scale(1.2); opacity: 0.6; }
        }

        .split-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
            position: relative;
            z-index: 2;
        }

        .image-side {
            flex: 1;
            background: url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
            position: relative;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding: 2rem;
        }
        .image-side::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(15,23,42,0.3), rgba(12,74,110,0.5));
            pointer-events: none;
        }
        .image-text {
            position: relative;
            z-index: 2;
            color: white;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
            max-width: 80%;
            text-align: center;
        }
        .image-text h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .image-text p {
            font-size: 1rem;
            opacity: 0.9;
        }

        .form-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .glass-card {
            width: 100%;
            max-width: 500px;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(14px);
            border-radius: 2.5rem;
            padding: 2rem 2rem 2.5rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.2), 0 0 20px rgba(59, 130, 246, 0.2);
            animation: fadeSlideUp 0.8s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }

        @keyframes fadeSlideUp {
            0% { opacity: 0; transform: translateY(40px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .card-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .card-header h1 {
            font-size: 2.2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #a5f3fc);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.5px;
        }
        .card-header p {
            color: #cbd5e6;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }
        .typing-text {
            display: inline-block;
            border-right: 2px solid #38bdf8;
            white-space: nowrap;
            overflow: hidden;
            animation: blinkCursor 0.8s step-end infinite;
        }
        @keyframes blinkCursor {
            0%, 100% { border-color: transparent; }
            50% { border-color: #38bdf8; }
        }

        .form-group {
            margin-bottom: 1.5rem;
        }
        .input-wrapper {
            position: relative;
            transition: transform 0.2s;
        }
        .input-wrapper i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.1rem;
        }
        .input-wrapper input, .input-wrapper select {
            width: 100%;
            padding: 1rem 1rem 1rem 2.8rem;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 1.5rem;
            font-size: 0.95rem;
            color: white;
            transition: all 0.25s;
            outline: none;
        }
        .input-wrapper input:focus, .input-wrapper select:focus {
            border-color: #38bdf8;
            background: rgba(255, 255, 255, 0.12);
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
            transform: scale(1.01);
        }
        .input-wrapper select {
            appearance: none;
            cursor: pointer;
        }
        .input-wrapper select option {
            background: #0f172a;
            color: white;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 1rem 0 1.8rem;
            font-size: 0.85rem;
        }
        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #cbd5e6;
            cursor: pointer;
        }
        .checkbox-label input {
            width: 1rem;
            height: 1rem;
            accent-color: #38bdf8;
        }
        .forgot-link {
            color: #38bdf8;
            text-decoration: none;
            font-weight: 500;
            position: relative;
        }
        .forgot-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: #38bdf8;
            transition: width 0.3s;
        }
        .forgot-link:hover::after {
            width: 100%;
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(90deg, #2563eb, #38bdf8);
            border: none;
            padding: 0.9rem;
            border-radius: 2rem;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-login:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 20px rgba(56, 189, 248, 0.4);
        }
        .btn-login:active {
            transform: scale(0.98);
        }

        .register-link {
            text-align: center;
            margin-top: 1.8rem;
            color: #cbd5e6;
        }
        .register-link a {
            color: #38bdf8;
            font-weight: 600;
            text-decoration: none;
            position: relative;
        }
    </style>
</head>
<body>
    <div class="particle" style="width: 200px; height: 200px; top: 10%; left: -5%; animation-duration: 25s;"></div>
    <div class="particle" style="width: 350px; height: 350px; bottom: -10%; right: -5%; animation-duration: 30s; animation-delay: -5s;"></div>

    <div class="split-container">
        <div class="image-side">
            <div class="image-text">
                <h2>ChallengeMe</h2>
                <p>Défiez‑vous, progressez, et devenez le meilleur</p>
            </div>
        </div>
        <div class="form-side">
            <div class="glass-card">
                <div class="card-header">
                    <h1>Bienvenue ✨</h1>
                    <p><span id="typedSlogan" class="typing-text"></span></p>
                </div>
                
                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    
                    @if ($errors->any())
                        <div style="background: rgba(220, 38, 38, 0.1); border: 1px solid rgba(239, 68, 68, 0.5); color: #fca5a5; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 0.9rem; text-align: center;">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="form-group">
                        <div class="input-wrapper">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="Entrez admin@plateforme.fr" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="input-wrapper">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" placeholder="Mot de passe (Admin@12345)" required>
                        </div>
                    </div>
                    
                    <div class="form-options">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember"> Se souvenir de moi
                        </label>
                    </div>
                    
                    <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> Se connecter</button>
                    
                    <div class="register-link">
                        Pas encore de compte ? <a href="{{ route('register') }}">Inscrivez-vous</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const phrases = ["Apprends autrement.", "Défie-toi.", "Excelle avec nous."];
        let i = 0, j = 0, currentPhrase = [], isDeleting = false;
        const typedSpan = document.getElementById("typedSlogan");
        function typeEffect() {
            if (!isDeleting && j <= phrases[i].length) {
                currentPhrase.push(phrases[i][j]);
                typedSpan.innerText = currentPhrase.join("");
                j++;
                setTimeout(typeEffect, 120);
            } else if (isDeleting && j >= 0) {
                currentPhrase.pop();
                typedSpan.innerText = currentPhrase.join("");
                j--;
                setTimeout(typeEffect, 70);
            } else {
                if (!isDeleting && j === phrases[i].length + 1) {
                    isDeleting = true;
                    setTimeout(typeEffect, 1500);
                } else if (isDeleting && j === -1) {
                    isDeleting = false;
                    i = (i + 1) % phrases.length;
                    j = 0;
                    currentPhrase = [];
                    setTimeout(typeEffect, 300);
                } else {
                    setTimeout(typeEffect, 100);
                }
            }
        }
        typeEffect();
    </script>
</body>
</html>
