<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? esc($title) : 'Login' ?> - <?= \App\Helpers\SettingsHelper::getCompanyName() ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Zen+Maru+Gothic:wght@400;500;700&display=swap" rel="stylesheet">

    <?php $favicon = \App\Helpers\SettingsHelper::getFavicon(); ?>
    <?php if ($favicon): ?>
        <link rel="icon" type="image/x-icon" href="<?= base_url($favicon) ?>">
        <link rel="shortcut icon" href="<?= base_url($favicon) ?>">
    <?php else: ?>
        <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🍡</text></svg>">
    <?php endif; ?>

    <style>
        :root {
            --choco:      #3B1F0E;
            --choco-mid:  #6B3A22;
            --choco-soft: #A0622D;
            --matcha:     #6B8F2E;
            --matcha-mid: #8FB347;
            --matcha-glow:#B8D96A;
            --cream:      #FDF6EC;
            --cream-warm: #F5E6C8;
            --white:      #FFFFFF;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--cream);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* ── Polka-dot BG ── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                radial-gradient(circle, var(--matcha-glow) 2px, transparent 2px),
                radial-gradient(circle, var(--cream-warm) 2px, transparent 2px);
            background-size: 40px 40px, 40px 40px;
            background-position: 0 0, 20px 20px;
            opacity: 0.4;
            z-index: 0;
        }

        /* ── Floating mochi blobs ── */
        .blob {
            position: fixed;
            border-radius: 60% 40% 50% 50% / 50% 60% 40% 50%;
            opacity: 0.15;
            z-index: 0;
            animation: floatBlob 8s ease-in-out infinite alternate;
        }
        .blob-1 { width: 260px; height: 260px; background: var(--choco); top: -60px; left: -60px; animation-delay: 0s; }
        .blob-2 { width: 200px; height: 200px; background: var(--matcha); bottom: -40px; right: -40px; animation-delay: -3s; }
        .blob-3 { width: 140px; height: 140px; background: var(--choco-soft); top: 40%; right: 5%; animation-delay: -5s; }

        @keyframes floatBlob {
            from { transform: translateY(0) rotate(0deg) scale(1); }
            to   { transform: translateY(20px) rotate(8deg) scale(1.05); }
        }

        /* ── Main wrapper ── */
        .page-wrap {
            position: relative;
            z-index: 1;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        /* ── Card ── */
        .mochi-card {
            background: var(--white);
            border-radius: 40px 40px 36px 36px;
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            box-shadow:
                0 2px 0 6px var(--choco),
                0 10px 0 6px var(--choco-mid),
                0 20px 40px rgba(59,31,14,0.18);
            animation: cardIn 0.7s cubic-bezier(0.34,1.56,0.64,1) both;
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(40px) scale(0.95); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ── Matcha header strip ── */
        .mochi-header {
            background: var(--matcha);
            padding: 28px 32px 20px;
            text-align: center;
            position: relative;
        }

        /* wavy bottom on header */
        .mochi-header::after {
            content: '';
            position: absolute;
            bottom: -18px;
            left: 0;
            right: 0;
            height: 36px;
            background: var(--matcha);
            clip-path: ellipse(55% 100% at 50% 0%);
        }

        .logo-ring {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: var(--white);
            border: 5px solid var(--choco);
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 4px 0 var(--choco-mid);
            position: relative;
            z-index: 1;
        }

        .logo-ring img {
            width: 74px;
            height: 74px;
            object-fit: contain;
        }

        .logo-fallback {
            font-size: 38px;
            line-height: 1;
        }

        .header-title {
            font-family: 'Zen Maru Gothic', 'Nunito', sans-serif;
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--white);
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .header-sub {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--matcha-glow);
            margin-top: 2px;
            position: relative;
            z-index: 1;
            letter-spacing: 0.04em;
        }

        /* ── Welcome badge ── */
        .welcome-badge {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        .welcome-badge span {
            background: var(--choco);
            color: var(--cream-warm);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 6px 22px;
            border-radius: 50px;
            border: 3px solid var(--cream-warm);
        }

        /* ── Form body ── */
        .mochi-body {
            padding: 8px 32px 32px;
        }

        .form-label {
            font-weight: 800;
            font-size: 0.82rem;
            color: var(--choco-mid);
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .input-wrap {
            display: flex;
            border: 2.5px solid var(--choco);
            border-radius: 16px;
            overflow: hidden;
            background: var(--cream);
            transition: box-shadow 0.2s, border-color 0.2s;
        }

        .input-wrap:focus-within {
            border-color: var(--matcha);
            box-shadow: 0 0 0 4px rgba(107,143,46,0.18);
        }

        .input-icon {
            width: 46px;
            min-width: 46px;
            background: var(--cream-warm);
            border-right: 2px solid var(--choco);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--choco-mid);
            font-size: 0.9rem;
        }

        .input-wrap input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            padding: 11px 14px;
            font-family: 'Nunito', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--choco);
        }

        .input-wrap input::placeholder {
            color: var(--choco-soft);
            font-weight: 500;
            opacity: 0.55;
        }

        .form-group { margin-bottom: 20px; }

        /* ── Remember me ── */
        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
        }

        .remember-row input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--matcha);
            cursor: pointer;
            border-radius: 4px;
        }

        .remember-row label {
            font-size: 0.83rem;
            font-weight: 700;
            color: var(--choco-mid);
            cursor: pointer;
        }

        /* ── Login button ── */
        .btn-mochi {
            width: 100%;
            padding: 14px;
            background: var(--choco);
            color: var(--cream-warm);
            border: 3px solid var(--choco-mid);
            border-radius: 20px;
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 1rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 5px 0 var(--choco-mid);
            position: relative;
            top: 0;
        }

        .btn-mochi:hover {
            background: var(--matcha);
            border-color: var(--matcha-mid);
            box-shadow: 0 5px 0 var(--matcha-mid);
            color: var(--white);
        }

        .btn-mochi:active {
            top: 4px;
            box-shadow: 0 1px 0 var(--choco-mid);
        }

        .btn-mochi i { margin-right: 8px; }

        /* ── Alert ── */
        .alert-mochi {
            background: #fff0f0;
            border: 2px solid #e07070;
            border-radius: 14px;
            padding: 10px 16px;
            font-size: 0.875rem;
            font-weight: 700;
            color: #8B2020;
            margin-bottom: 18px;
        }

        /* ── Footer ── */
        .mochi-footer {
            text-align: center;
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--choco-soft);
            opacity: 0.65;
            padding-top: 18px;
            letter-spacing: 0.03em;
        }

        /* ── Kawaii deco dots ── */
        .deco-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            padding: 12px 0 4px;
        }
        .deco-dot {
            width: 10px; height: 10px;
            border-radius: 50%;
        }
        .deco-dot:nth-child(1) { background: var(--choco); }
        .deco-dot:nth-child(2) { background: var(--matcha); }
        .deco-dot:nth-child(3) { background: var(--choco-soft); }
        .deco-dot:nth-child(4) { background: var(--matcha-mid); }
        .deco-dot:nth-child(5) { background: var(--choco); }
    </style>
</head>
<body>

    <!-- floating blobs -->
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <div class="page-wrap">
        <div>
            <div class="mochi-card">

                <!-- ── Header ── -->
                <div class="mochi-header">
                    <div class="logo-ring">
                        <?php $companyLogo = \App\Helpers\SettingsHelper::getCompanyLogo(); ?>
                        <?php if ($companyLogo): ?>
                            <img src="<?= base_url($companyLogo) ?>" alt="Logo">
                        <?php else: ?>
                            <span class="logo-fallback">🍡</span>
                        <?php endif; ?>
                    </div>
                    <div class="header-title"><?= \App\Helpers\SettingsHelper::getCompanyName() ?></div>
                    <div class="header-sub">Fresh data served daily ✦</div>
                </div>

                <!-- ── Body ── -->
                <div class="mochi-body">

                    <div class="welcome-badge">
                        <span>✦ Welcome Back ✦</span>
                    </div>

                    <div class="deco-dots">
                        <div class="deco-dot"></div>
                        <div class="deco-dot"></div>
                        <div class="deco-dot"></div>
                        <div class="deco-dot"></div>
                        <div class="deco-dot"></div>
                    </div>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert-mochi">
                            <i class="fas fa-exclamation-circle me-1"></i>
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= site_url('/auth/authenticate') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <div class="input-wrap">
                                <div class="input-icon"><i class="fas fa-user"></i></div>
                                <input type="text" name="username" id="username" placeholder="Enter your username" required autofocus>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <div class="input-wrap">
                                <div class="input-icon"><i class="fas fa-lock"></i></div>
                                <input type="password" name="password" id="password" placeholder="Enter your password" required>
                            </div>
                        </div>

                        <div class="remember-row">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Keep me logged in</label>
                        </div>

                        <button type="submit" class="btn-mochi">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                    </form>
                </div>
            </div>

            <p class="mochi-footer" style="margin-top:18px;">
                System Version 2.0 &nbsp;•&nbsp; Crafted with ♡
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>