<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — EduManager Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:       #2563eb;
            --primary-dark:  #1d4ed8;
            --secondary:     #7c3aed;
            --ai-color:      #2563eb;
            --border:        #e5e7eb;
            --text:          #0f172a;
            --text-muted:    #6b7280;
            --danger:        #ef4444;
            --danger-light:  #fee2e2;
            --success:       #10b981;
            --success-light: #d1fae5;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0a0f1e 0%, #0f1f4a 50%, #0d1735 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated background dots */
        body::before {
            content: '';
            position: fixed;
            top: -200px; left: -200px;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(37,99,235,0.18) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
            animation: float 8s ease-in-out infinite;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -200px; right: -200px;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(37,99,235,0.1) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
            animation: float 10s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-30px) scale(1.05); }
        }

        /* ── PARTICLES ── */
        .particles {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .particle {
            position: absolute;
            width: 3px; height: 3px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            animation: particleFloat linear infinite;
        }

        @keyframes particleFloat {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
        }

        /* ── WRAPPER ── */
        .login-wrapper {
            width: 100%;
            max-width: 980px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            position: relative;
            z-index: 1;
            animation: slideUp 0.5s ease both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── CARD PANEL ── */
        .card-panel {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4), 0 8px 24px rgba(0,0,0,0.3);
            backdrop-filter: blur(20px);
        }

        /* ── LOGIN FORM PANEL ── */
        .login-header {
            background: linear-gradient(135deg, #1d4ed8, #2563eb, #3b82f6);
            padding: 32px 32px 24px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .login-header::before {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 150px; height: 150px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }

        .login-logo {
            width: 64px; height: 64px;
            background: rgba(255,255,255,0.15);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem;
            color: #fff;
            margin: 0 auto 16px;
            border: 1px solid rgba(255,255,255,0.25);
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            position: relative;
        }

        .login-logo .ai-dot {
            position: absolute;
            top: -3px; right: -3px;
            width: 14px; height: 14px;
            background: #10b981;
            border-radius: 50%;
            border: 2px solid white;
            animation: blink 2s infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        .login-header h1 {
            color: #fff;
            font-size: 1.35rem;
            font-weight: 800;
            margin: 0 0 4px;
        }

        .login-header p {
            color: rgba(255,255,255,0.72);
            font-size: 0.8rem;
            margin: 0;
        }

        .ai-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(255,255,255,0.12);
            color: rgba(255,255,255,0.9);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 3px 11px;
            font-size: 0.68rem;
            font-weight: 700;
            margin-top: 10px;
        }

        .login-body { padding: 28px 28px 20px; background: #fff; }

        .form-label {
            font-weight: 700;
            font-size: 0.72rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            display: block;
        }

        .input-wrap { position: relative; }

        .input-wrap i.icon-left {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.9rem;
            pointer-events: none;
        }

        .input-wrap input { padding-left: 36px; }

        .toggle-pass {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 0.95rem;
            padding: 2px;
        }

        .form-control {
            width: 100%;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 0.875rem;
            color: var(--text);
            background: #f8fafc;
            transition: all 0.2s;
            outline: none;
            font-family: inherit;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
            background: #fff;
        }

        .form-control.is-invalid { border-color: var(--danger); background: #fff; }

        .invalid-feedback {
            font-size: 0.75rem;
            color: var(--danger);
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #1d4ed8, #2563eb);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 16px rgba(37,99,235,0.4);
            font-family: inherit;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.5s;
        }

        .btn-login:hover::before { left: 100%; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(37,99,235,0.5); }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
        }

        .remember-row input[type="checkbox"] {
            width: 15px; height: 15px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .remember-row label { font-size: 0.8rem; color: var(--text-muted); cursor: pointer; }

        .alert {
            border-radius: 9px;
            padding: 10px 13px;
            font-size: 0.8rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            border: none;
        }
        .alert-danger  { background: var(--danger-light);  color: #991b1b; }
        .alert-success { background: var(--success-light); color: #065f46; }

        .login-footer {
            text-align: center;
            padding: 12px 28px 18px;
            font-size: 0.7rem;
            color: var(--text-muted);
            border-top: 1px solid var(--border);
            background: #fff;
        }

        /* ══════════════════════════════════
           RIGHT PANEL — Accounts Table
        ══════════════════════════════════ */
        .accounts-panel {
            display: flex;
            flex-direction: column;
        }

        .accounts-header {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            padding: 32px 28px 24px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .accounts-header::before {
            content: '';
            position: absolute;
            top: -30px; left: -30px;
            width: 120px; height: 120px;
            background: rgba(255,255,255,0.03);
            border-radius: 50%;
        }

        .accounts-header .icon-box {
            width: 64px; height: 64px;
            background: rgba(255,255,255,0.08);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem;
            color: #fff;
            margin: 0 auto 16px;
            border: 1px solid rgba(255,255,255,0.12);
        }

        .accounts-header h2 {
            color: #fff;
            font-size: 1.1rem;
            font-weight: 700;
            margin: 0 0 4px;
        }

        .accounts-header p {
            color: rgba(255,255,255,0.5);
            font-size: 0.78rem;
            margin: 0;
        }

        .accounts-body { padding: 20px 20px 16px; flex: 1; background: #fff; }

        .acc-table { width: 100%; border-collapse: collapse; font-size: 0.8rem; }
        .acc-table thead tr { background: #f1f5f9; }
        .acc-table thead th {
            padding: 9px 10px;
            font-weight: 700;
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--text-muted);
            border-bottom: 2px solid var(--border);
            white-space: nowrap;
        }
        .acc-table tbody tr { border-bottom: 1px solid var(--border); cursor: pointer; transition: background 0.15s; }
        .acc-table tbody tr:last-child { border-bottom: none; }
        .acc-table tbody tr:hover { background: #f8fafc; }
        .acc-table tbody td { padding: 10px; vertical-align: middle; color: var(--text); }

        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            white-space: nowrap;
        }
        .role-teacher  { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .role-admin    { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .role-director { background: #ede9fe; color: #5b21b6; border: 1px solid #ddd6fe; }
        .role-demo     { background: #fef9c3; color: #854d0e; border: 1px solid #fde68a; }

        .acc-email { font-size: 0.75rem; font-weight: 600; color: var(--text); }
        .acc-pass {
            font-family: 'Courier New', monospace;
            font-size: 0.75rem;
            background: #f1f5f9;
            border: 1px solid var(--border);
            border-radius: 5px;
            padding: 1px 6px;
            color: #475569;
        }

        .btn-fill {
            background: linear-gradient(135deg, #1d4ed8, #2563eb);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 4px 9px;
            font-size: 0.68rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
            white-space: nowrap;
            font-family: inherit;
        }
        .btn-fill:hover { transform: translateY(-1px); box-shadow: 0 3px 10px rgba(37,99,235,0.35); }

        .accounts-footer {
            padding: 12px 20px 16px;
            border-top: 1px solid var(--border);
            font-size: 0.68rem;
            color: var(--text-muted);
            text-align: center;
            background: #fff;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 767px) {
            .login-wrapper { grid-template-columns: 1fr; max-width: 460px; gap: 16px; }
            .login-header, .accounts-header { padding: 24px 20px 18px; }
            .login-body, .accounts-body { padding: 20px 16px 16px; }
        }
        @media (max-width: 400px) {
            body { padding: 12px 8px; }
        }
    </style>
</head>
<body>

<!-- Particles -->
<div class="particles" id="particles"></div>

<div class="login-wrapper">

    {{-- LEFT: Form --}}
    <div class="card-panel">
        <div class="login-header">
            <div class="login-logo">
                <i class="bi bi-mortarboard-fill"></i>
                <div class="ai-dot"></div>
            </div>
            <h1>EduManager Pro</h1>
            <p>Système de Gestion Scolaire Intelligent</p>
            <div class="ai-badge">
                <i class="bi bi-stars"></i> EDUAI POWERED — Intelligence Artificielle
            </div>
        </div>

        <div class="login-body">

            @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                @csrf

                <div style="margin-bottom:16px;">
                    <label class="form-label" for="email">
                        <i class="bi bi-envelope me-1"></i>Adresse Email
                    </label>
                    <div class="input-wrap">
                        <i class="bi bi-envelope-fill icon-left"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            value="{{ old('email') }}"
                            placeholder="votre@email.com"
                            autocomplete="email"
                            required
                        >
                    </div>
                    @error('email')
                    <div class="invalid-feedback">
                        <i class="bi bi-x-circle-fill"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label class="form-label" for="password">
                        <i class="bi bi-lock me-1"></i>Mot de Passe
                    </label>
                    <div class="input-wrap">
                        <i class="bi bi-lock-fill icon-left"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="toggle-pass" id="togglePass" onclick="togglePassword()">
                            <i class="bi bi-eye-fill" id="toggleIcon"></i>
                        </button>
                    </div>
                    @error('password')
                    <div class="invalid-feedback">
                        <i class="bi bi-x-circle-fill"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="remember-row">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Se souvenir de moi</label>
                </div>

                <button type="submit" class="btn-login" id="loginBtn">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Se Connecter à EduManager
                </button>
            </form>

        </div>

        <div class="login-footer">
            © {{ date('Y') }} <strong>EduManager Pro</strong> — Laravel 10 &amp; Bootstrap 5
            <span style="color:var(--primary);margin-left:8px;"><i class="bi bi-stars"></i> AI Powered</span>
        </div>
    </div>

    {{-- RIGHT: Accounts Table --}}
    <div class="card-panel accounts-panel">

        <div class="accounts-header">
            <div class="icon-box">
                <i class="bi bi-shield-check-fill"></i>
            </div>
            <h2>Comptes de Démonstration</h2>
            <p>Cliquez sur une ligne pour remplir le formulaire</p>
        </div>

        <div class="accounts-body">
            <div style="overflow-x:auto;">
                <table class="acc-table">
                    <thead>
                        <tr>
                            <th><i class="bi bi-shield-half me-1"></i>Rôle</th>
                            <th><i class="bi bi-envelope me-1"></i>Email</th>
                            <th><i class="bi bi-key me-1"></i>MDP</th>
                            <th><i class="bi bi-unlock me-1"></i>Accès</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr onclick="fillLogin('admin@demo.com','admin123')" style="background:#fffbeb;">
                            <td><span class="role-badge role-demo"><i class="bi bi-star-fill"></i> Admin Démo</span></td>
                            <td><span class="acc-email">admin@demo.com</span></td>
                            <td><span class="acc-pass">admin123</span></td>
                            <td><span style="font-size:0.68rem;color:#059669;font-weight:700;"><i class="bi bi-check-all"></i> Complet</span></td>
                            <td><button class="btn-fill" onclick="event.stopPropagation();fillLogin('admin@demo.com','admin123')"><i class="bi bi-cursor-fill"></i></button></td>
                        </tr>
                        <tr onclick="fillLogin('teacher@test.com','password123')">
                            <td><span class="role-badge role-teacher"><i class="bi bi-person-workspace"></i> Enseignant</span></td>
                            <td><span class="acc-email">teacher@test.com</span></td>
                            <td><span class="acc-pass">password123</span></td>
                            <td><span style="font-size:0.68rem;color:#64748b;"><i class="bi bi-eye"></i> Lecture</span></td>
                            <td><button class="btn-fill" onclick="event.stopPropagation();fillLogin('teacher@test.com','password123')"><i class="bi bi-cursor-fill"></i></button></td>
                        </tr>
                        <tr onclick="fillLogin('admin@test.com','password123')">
                            <td><span class="role-badge role-admin"><i class="bi bi-shield-check"></i> Admin</span></td>
                            <td><span class="acc-email">admin@test.com</span></td>
                            <td><span class="acc-pass">password123</span></td>
                            <td><span style="font-size:0.68rem;color:#059669;font-weight:700;"><i class="bi bi-check-all"></i> Complet</span></td>
                            <td><button class="btn-fill" onclick="event.stopPropagation();fillLogin('admin@test.com','password123')"><i class="bi bi-cursor-fill"></i></button></td>
                        </tr>
                        <tr onclick="fillLogin('director@test.com','password123')">
                            <td><span class="role-badge role-director"><i class="bi bi-person-badge-fill"></i> Directeur</span></td>
                            <td><span class="acc-email">director@test.com</span></td>
                            <td><span class="acc-pass">password123</span></td>
                            <td><span style="font-size:0.68rem;color:#059669;font-weight:700;"><i class="bi bi-check-all"></i> Complet</span></td>
                            <td><button class="btn-fill" onclick="event.stopPropagation();fillLogin('director@test.com','password123')"><i class="bi bi-cursor-fill"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div style="margin-top:16px;padding:12px;background:#f8fafc;border-radius:8px;border:1px solid var(--border);">
                <div style="display:flex;align-items:center;gap:6px;font-size:0.72rem;color:#64748b;margin-bottom:4px;">
                    <i class="bi bi-stars" style="color:var(--primary);"></i>
                    <strong style="color:var(--primary);">EduAI</strong> — Système d'Intelligence Artificielle intégré
                </div>
                <div style="font-size:0.7rem;color:#94a3b8;line-height:1.5;">
                    Accédez au tableau de bord pour des analyses intelligentes, statistiques temps réel et recommandations IA.
                </div>
            </div>
        </div>

        <div class="accounts-footer">
            <i class="bi bi-info-circle me-1"></i>
            Comptes créés automatiquement pour la démonstration
        </div>

    </div>

</div>

<script>
    // Fill login form
    function fillLogin(email, password) {
        document.getElementById('email').value    = email;
        document.getElementById('password').value = password;
        document.getElementById('loginForm').scrollIntoView({ behavior: 'smooth', block: 'center' });
        document.getElementById('email').focus();

        // Visual feedback
        const btn = document.getElementById('loginBtn');
        btn.style.background = 'linear-gradient(135deg, #10b981, #059669)';
        btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Prêt à se connecter !';
        setTimeout(() => {
            btn.style.background = 'linear-gradient(135deg, #1d4ed8, #2563eb)';
            btn.innerHTML = '<i class="bi bi-box-arrow-in-right"></i> Se Connecter à EduManager';
        }, 2000);
    }

    // Toggle password visibility
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash-fill';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye-fill';
        }
    }

    // Loading on submit
    document.getElementById('loginForm').addEventListener('submit', function() {
        const btn = document.getElementById('loginBtn');
        btn.innerHTML = '<span style="display:inline-block;width:16px;height:16px;border:2px solid rgba(255,255,255,0.4);border-top-color:#fff;border-radius:50%;animation:spin 0.6s linear infinite;"></span> Connexion...';
        btn.disabled = true;
    });

    // Particles
    (function() {
        const container = document.getElementById('particles');
        for (let i = 0; i < 30; i++) {
            const p = document.createElement('div');
            p.className = 'particle';
            p.style.left = Math.random() * 100 + 'vw';
            p.style.animationDuration = (8 + Math.random() * 12) + 's';
            p.style.animationDelay = (Math.random() * 10) + 's';
            p.style.width = p.style.height = (2 + Math.random() * 3) + 'px';
            p.style.opacity = (0.1 + Math.random() * 0.3).toString();
            container.appendChild(p);
        }
    })();

    // Add spin keyframe
    const style = document.createElement('style');
    style.textContent = '@keyframes spin { to { transform: rotate(360deg); } }';
    document.head.appendChild(style);
</script>

</body>
</html>
