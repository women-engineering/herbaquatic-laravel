<!doctype html>
<html lang="id">
<head>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%23082B1E'/><g transform='translate(6 6) scale(0.833)' fill='none' stroke='%23E9EFEA' stroke-width='2.1' stroke-linecap='round' stroke-linejoin='round'><path d='M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z'/><path d='M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12'/></g></svg>">
    <title>Login Administrator &mdash; Herbaquatic Indonesia</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/font-awesome.css" rel="stylesheet">
    <script src="assets/jquery-3.3.1.min.js"></script>
    <script src="assets/dna.js"></script>
    <style>
        :root {
            --color-primary-dark: #082B1E;
            --color-forest: #134230;
            --color-sage: #4D7358;
            --color-sage-light: #DDE7DE;
            --color-terracotta: #BD532A;
            --color-terracotta-dark: #A23F17;
            --color-bg-main: #FBF9F6;
            --color-text-main: #161B18;
            --color-text-body: #556059;
            --color-border: rgba(8, 43, 30, 0.12);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            min-height: 100vh;
            background: radial-gradient(circle at 15% 18%, rgba(19, 66, 48, 0.12) 0%, transparent 45%),
                        radial-gradient(circle at 85% 82%, rgba(189, 83, 42, 0.10) 0%, transparent 45%),
                        linear-gradient(160deg, #FBF9F6 0%, #F2EFE9 100%);
            color: var(--color-text-main);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow-x: hidden;
        }

        .login-shell {
            width: 100%;
            max-width: 920px;
            background: #FFFFFF;
            border-radius: 24px;
            border: 1px solid rgba(8, 43, 30, 0.08);
            box-shadow: 0 24px 60px -12px rgba(8, 43, 30, 0.14);
            display: grid;
            grid-template-columns: 1fr;
            overflow: hidden;
        }

        @media (min-width: 768px) {
            .login-shell {
                grid-template-columns: 1.05fr 1fr;
            }
        }

        .login-brand-panel {
            background: linear-gradient(145deg, #082B1E 0%, #134230 65%, #1A523B 100%);
            color: #FFFFFF;
            padding: 44px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-brand-panel::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(221, 231, 222, 0.14) 0%, transparent 70%);
            top: -90px;
            right: -90px;
            pointer-events: none;
        }

        .login-brand-panel::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(189, 83, 42, 0.20) 0%, transparent 70%);
            bottom: -90px;
            left: -70px;
            pointer-events: none;
        }

        .brand-lockup {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 1;
        }

        .brand-icon-box {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #DDE7DE;
            flex-shrink: 0;
        }

        .brand-name {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 20px;
            font-weight: 700;
            line-height: 1.2;
        }

        .brand-sub {
            font-size: 12px;
            color: rgba(221, 231, 222, 0.82);
            margin-top: 2px;
        }

        .brand-copy {
            margin: 36px 0 28px;
            position: relative;
            z-index: 1;
        }

        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.16);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #DDE7DE;
            margin-bottom: 16px;
        }

        .brand-pill-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #BD532A;
        }

        .brand-copy h1 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 28px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 12px;
        }

        .brand-copy p {
            font-size: 13.5px;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.80);
        }

        .brand-meta-footer {
            font-size: 12px;
            color: rgba(221, 231, 222, 0.72);
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            padding-top: 16px;
            position: relative;
            z-index: 1;
        }

        .login-form-panel {
            padding: 44px 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #FFFFFF;
        }

        .form-head {
            margin-bottom: 26px;
        }

        .form-head h2 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--color-primary-dark);
            margin-bottom: 6px;
        }

        .form-head p {
            font-size: 13.5px;
            color: var(--color-text-body);
            line-height: 1.5;
        }

        .field-group {
            margin-bottom: 18px;
        }

        .field-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--color-primary-dark);
            margin-bottom: 7px;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            color: var(--color-sage);
            font-size: 14px;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            height: 46px;
            padding: 10px 14px 10px 40px;
            border: 1.5px solid #DDE2DD;
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
            color: var(--color-text-main);
            background: #FAF8F5;
            transition: all 0.2s ease;
            outline: none;
        }

        .form-control:focus {
            background: #FFFFFF;
            border-color: var(--color-forest);
            box-shadow: 0 0 0 4px rgba(19, 66, 48, 0.10);
        }

        .form-control.is-invalid {
            border-color: #dc3545;
            background: #fff5f5;
        }

        .invalid-feedback {
            display: none;
            font-size: 12px;
            color: #dc3545;
            margin-top: 4px;
        }

        .btn-login {
            width: 100%;
            height: 48px;
            margin-top: 6px;
            border: none;
            border-radius: 12px;
            background: var(--color-terracotta);
            color: #FFFFFF;
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 8px 20px -4px rgba(189, 83, 42, 0.35);
            transition: all 0.22s ease;
        }

        .btn-login:hover {
            background: var(--color-terracotta-dark);
            transform: translateY(-1px);
            box-shadow: 0 12px 24px -4px rgba(189, 83, 42, 0.42);
        }

        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 16px;
            position: relative;
        }

        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .alert .close {
            position: absolute;
            right: 10px;
            top: 8px;
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: #991b1b;
        }

        .form-footer-links {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #ECEAE5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        a.back-to-home {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 600;
            color: var(--color-forest);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        a.back-to-home:hover {
            color: var(--color-terracotta);
        }

        .db-badge {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--color-sage);
            background: var(--color-sage-light);
            padding: 4px 10px;
            border-radius: 9999px;
        }

        @media (max-width: 767px) {
            .login-brand-panel,
            .login-form-panel {
                padding: 30px 24px;
            }
        }
    </style>
</head>
<body>
    <div class="login-shell" id="form">
        <div class="login-brand-panel">
            <div class="brand-lockup">
                <div class="brand-icon-box" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                    </svg>
                </div>
                <div>
                    <div class="brand-name">Herbaquatic Indonesia</div>
                    <div class="brand-sub">Repositori Biosistematika &amp; Limnologi</div>
                </div>
            </div>

            <div class="brand-copy">
                <div class="brand-pill">
                    <span class="brand-pill-dot"></span>
                    <span>PANEL ADMINISTRATOR CMS</span>
                </div>
                <h1>Kelola Data Riset Tumbuhan Air Nusantara</h1>
                <p>
                    Masuk ke panel administrator untuk memperbarui data spesimen Kalimantan, Sulawesi, koleksi dunia, senyawa bioaktif, konten beranda, galeri, serta warta riset secara langsung tanpa mengubah kode program.
                </p>
            </div>

            <div class="brand-meta-footer">
                PRBBOOT &mdash; Badan Riset dan Inovasi Nasional (BRIN) &amp; Konsorsium Akademisi
            </div>
        </div>

        <div class="login-form-panel">
            <div class="form-head">
                <h2>Masuk ke Dashboard</h2>
                <p>Silakan masukkan kredensial administrator yang terdaftar.</p>
            </div>

            <form method="post" action="" id="login">
                <div class="field-group">
                    <label class="field-label" for="inputUser">Username</label>
                    <div class="input-wrap">
                        <i class="fa fa-user input-icon" aria-hidden="true"></i>
                        <input id="inputUser" type="text" name="user" class="form-control input_user" placeholder="Masukkan username" required autocomplete="username">
                    </div>
                    <div class="invalid-feedback"></div>
                </div>

                <div class="field-group">
                    <label class="field-label" for="inputPass">Password</label>
                    <div class="input-wrap">
                        <i class="fa fa-lock input-icon" aria-hidden="true"></i>
                        <input id="inputPass" type="password" name="password" class="form-control input_pass" placeholder="Masukkan password" required autocomplete="current-password">
                    </div>
                    <div class="invalid-feedback"></div>
                </div>

                <button type="submit" class="btn-login" name="tombol" value="login">
                    <span>Masuk ke Panel Admin</span>
                    <i class="fa fa-arrow-right" aria-hidden="true"></i>
                </button>
            </form>

            <div class="form-footer-links">
                <a href="../" class="back-to-home">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i>
                    <span>Kembali ke Website</span>
                </a>
                <span class="db-badge">Akses Administrator</span>
            </div>
        </div>
    </div>
</body>
</html>
