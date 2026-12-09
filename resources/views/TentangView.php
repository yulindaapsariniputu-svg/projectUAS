<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8f6f2">
    <title>Tentang Dian</title>
    <style>
        :root {
            color-scheme: light;
            font-family: "Segoe UI", "Helvetica Neue", sans-serif;
            color: #242d27;
            background: #f8f6f2;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(ellipse at 12% 16%, rgba(226, 232, 214, 0.6), transparent 34rem),
                radial-gradient(ellipse at 88% 82%, rgba(243, 224, 207, 0.65), transparent 30rem),
                #f8f6f2;
        }

        a {
            color: inherit;
        }

        .page {
            width: min(1120px, calc(100% - 48px));
            min-height: 100vh;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 30px 0;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #34493b;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-decoration: none;
        }

        .brand-mark {
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border-radius: 12px;
            background: #34493b;
            color: #fffdf8;
            font-family: Georgia, serif;
            font-size: 19px;
            font-style: italic;
        }

        .home-link {
            color: #626c63;
            font-size: 14px;
            text-decoration: none;
            transition: color 160ms ease;
        }

        .home-link:hover {
            color: #34493b;
        }

        .content {
            flex: 1;
            display: grid;
            grid-template-columns: 1fr 0.88fr;
            align-items: center;
            gap: clamp(40px, 8vw, 110px);
            padding: 44px 0 90px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin: 0 0 22px;
            color: #647d67;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .eyebrow::before {
            width: 24px;
            height: 1px;
            background: #91a18e;
            content: "";
        }

        h1 {
            max-width: 610px;
            margin: 0;
            color: #26352b;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(3.2rem, 7vw, 5.9rem);
            font-weight: 400;
            letter-spacing: -0.065em;
            line-height: 0.98;
        }

        h1 span {
            color: #73866c;
            font-style: italic;
        }

        .intro {
            max-width: 430px;
            margin: 26px 0 0;
            color: #69716a;
            font-size: 17px;
            line-height: 1.8;
        }

        .note {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-top: 40px;
            color: #4c5c4d;
            font-size: 13px;
        }

        .note-mark {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border: 1px solid #d5dccf;
            border-radius: 50%;
            color: #73866c;
            font-size: 16px;
        }

        .portrait {
            position: relative;
            display: grid;
            min-height: 420px;
            place-items: center;
            overflow: hidden;
            border: 1px solid rgba(88, 106, 83, 0.12);
            border-radius: 48% 48% 30px 30px;
            background:
                radial-gradient(ellipse at 50% 40%, rgba(255, 255, 255, 0.8), transparent 54%),
                linear-gradient(155deg, #e5e9dd 4%, #d7dfd0 54%, #cbd6c7);
        }

        .portrait::before,
        .portrait::after {
            position: absolute;
            width: 290px;
            height: 290px;
            border: 1px solid rgba(76, 98, 76, 0.17);
            border-radius: 50%;
            content: "";
        }

        .portrait::before {
            transform: translate(-24px, 16px);
        }

        .portrait::after {
            width: 360px;
            height: 360px;
            transform: translate(22px, 28px);
        }

        .portrait-letter {
            position: relative;
            z-index: 1;
            display: grid;
            width: 176px;
            height: 176px;
            place-items: center;
            border: 1px solid rgba(74, 91, 72, 0.16);
            border-radius: 50%;
            background: rgba(248, 246, 242, 0.8);
            box-shadow: 0 22px 60px rgba(49, 66, 51, 0.1);
            color: #50644f;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 90px;
            font-style: italic;
            line-height: 1;
        }

        .portrait-caption {
            position: absolute;
            z-index: 2;
            right: 24px;
            bottom: 24px;
            left: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #4c5c4d;
            font-size: 12px;
            letter-spacing: 0.04em;
        }

        .portrait-caption span:last-child {
            color: #788477;
            font-size: 18px;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            padding: 22px 0 28px;
            border-top: 1px solid rgba(74, 91, 72, 0.12);
            color: #8a9189;
            font-size: 12px;
        }

        @media (max-width: 760px) {
            .page {
                width: min(100% - 36px, 540px);
            }

            .topbar {
                padding: 22px 0;
            }

            .content {
                grid-template-columns: 1fr;
                gap: 38px;
                padding: 44px 0 56px;
            }

            .intro {
                font-size: 16px;
            }

            .note {
                margin-top: 28px;
            }

            .portrait {
                min-height: 340px;
                border-radius: 45% 45% 26px 26px;
            }

            .footer {
                gap: 12px;
                font-size: 11px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <header class="topbar">
            <a class="brand" href="/" aria-label="Kembali ke halaman utama">
                <span class="brand-mark" aria-hidden="true">d</span>
                <span>Ruang Dian</span>
            </a>
            <a class="home-link" href="/">Beranda <span aria-hidden="true">↗</span></a>
        </header>

        <main class="content">
            <section aria-labelledby="page-title">
                <p class="eyebrow">Kenalan lebih dekat</p>
                <h1 id="page-title">Tentang <span>Dian</span></h1>
                <p class="intro">
                    Selamat datang di halaman tentang saya. Ini adalah ruang kecil untuk
                    mengenal Dian lebih dekat.
                </p>
                <div class="note">
                    <span class="note-mark" aria-hidden="true">✳</span>
                    <span>Senang kamu mampir ke sini.</span>
                </div>
            </section>

            <aside class="portrait" aria-label="Ilustrasi inisial Dian">
                <span class="portrait-letter" aria-hidden="true">D</span>
                <div class="portrait-caption">
                    <span>HALO, AKU DIAN</span>
                    <span aria-hidden="true">✳</span>
                </div>
            </aside>
        </main>

        <footer class="footer">
            <span>Halaman tentang Dian</span>
            <span>Dibuat dengan sepenuh hati</span>
        </footer>
    </div>
</body>
</html>
