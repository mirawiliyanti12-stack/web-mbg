<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MBG – Makan Bergizi Gratis</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --blue-900: #0a1f44;
            --blue-800: #0d2d6b;
            --blue-700: #1345a0;
            --blue-600: #1a5bc8;
            --blue-500: #2671e5;
            --blue-400: #4d8ff0;
            --blue-300: #82b3f7;
            --blue-100: #dbeafe;
            --blue-50:  #eff6ff;
            --white:    #ffffff;
            --gray-50:  #f8fafc;
            --gray-100: #f1f5f9;
            --gray-400: #94a3b8;
            --gray-600: #475569;
            --gray-800: #1e293b;
            --accent:   #f59e0b;
            --accent-light: #fef3c7;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--white);
            color: var(--gray-800);
            overflow-x: hidden;
        }

        /* ── NAVBAR ───────────────────────────────────────── */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 5%;
            height: 72px;
            background: rgba(10, 31, 68, 0.96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.08);
            transition: background 0.3s;
        }
        .navbar.scrolled { background: var(--blue-900); }

        .nav-logo {
            display: flex; align-items: center; gap: 10px; text-decoration: none;
        }
        .nav-logo-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: linear-gradient(135deg, var(--blue-500), var(--accent));
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }
        .nav-logo-text {
            font-size: 1.2rem; font-weight: 800; color: var(--white);
            letter-spacing: -0.02em;
        }
        .nav-logo-text span { color: var(--accent); }

        .nav-links { display: flex; align-items: center; gap: 32px; list-style: none; }
        .nav-links a {
            color: rgba(255,255,255,0.75); text-decoration: none;
            font-size: 0.9rem; font-weight: 500;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: var(--white); }

        .nav-cta {
            background: var(--blue-500); color: var(--white) !important;
            padding: 9px 22px; border-radius: 8px; font-weight: 600 !important;
            transition: background 0.2s !important;
        }
        .nav-cta:hover { background: var(--blue-600) !important; }

        .nav-toggle { display: none; background: none; border: none; cursor: pointer; }
        .nav-toggle span {
            display: block; width: 24px; height: 2px;
            background: var(--white); margin: 5px 0; border-radius: 2px;
            transition: 0.3s;
        }

        /* ── HERO ─────────────────────────────────────────── */
        .hero {
            min-height: 100vh;
            background: linear-gradient(160deg, var(--blue-900) 0%, var(--blue-800) 55%, var(--blue-700) 100%);
            display: flex; align-items: center;
            padding: 100px 5% 60px;
            position: relative; overflow: hidden;
        }

        /* decorative blobs */
        .hero::before {
            content: '';
            position: absolute; top: -100px; right: -100px;
            width: 600px; height: 600px; border-radius: 50%;
            background: radial-gradient(circle, rgba(38,113,229,0.25) 0%, transparent 70%);
            animation: blobFloat 8s ease-in-out infinite;
        }
        .hero::after {
            content: '';
            position: absolute; bottom: -80px; left: -80px;
            width: 400px; height: 400px; border-radius: 50%;
            background: radial-gradient(circle, rgba(245,158,11,0.12) 0%, transparent 70%);
            animation: blobFloat 10s ease-in-out infinite reverse;
        }

        @keyframes blobFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(20px, -20px) scale(1.05); }
        }

        .hero-content {
            max-width: 600px; position: relative; z-index: 2;
            animation: fadeUp 0.8s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(245,158,11,0.15); border: 1px solid rgba(245,158,11,0.3);
            color: var(--accent); padding: 6px 16px; border-radius: 100px;
            font-size: 0.8rem; font-weight: 600; letter-spacing: 0.05em;
            text-transform: uppercase; margin-bottom: 28px;
        }
        .hero-badge::before { content: '●'; font-size: 8px; animation: pulse 1.5s infinite; }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.3} }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.4rem, 5vw, 3.8rem);
            font-weight: 800; line-height: 1.12;
            color: var(--white);
            margin-bottom: 24px;
        }
        .hero h1 em {
            font-style: normal;
            background: linear-gradient(90deg, #60a5fa, var(--accent));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-desc {
            color: rgba(255,255,255,0.72); font-size: 1.05rem;
            line-height: 1.75; margin-bottom: 40px; max-width: 480px;
        }

        .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; }

        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--blue-500); color: var(--white);
            padding: 14px 30px; border-radius: 10px;
            font-weight: 700; font-size: 0.95rem; text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 20px rgba(38,113,229,0.4);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(38,113,229,0.5); }

        .btn-outline {
            display: inline-flex; align-items: center; gap: 8px;
            border: 1.5px solid rgba(255,255,255,0.3); color: var(--white);
            padding: 14px 30px; border-radius: 10px;
            font-weight: 600; font-size: 0.95rem; text-decoration: none;
            transition: background 0.2s, border-color 0.2s;
        }
        .btn-outline:hover { background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.6); }

        .hero-stats {
            display: flex; gap: 40px; margin-top: 56px;
            padding-top: 40px; border-top: 1px solid rgba(255,255,255,0.1);
        }
        .stat-item {}
        .stat-number {
            font-size: 2rem; font-weight: 800; color: var(--white);
            letter-spacing: -0.03em;
        }
        .stat-number span { color: var(--accent); }
        .stat-label { font-size: 0.8rem; color: rgba(255,255,255,0.5); margin-top: 2px; }

        /* floating food card */
        .hero-visual {
            position: absolute; right: 5%; top: 50%;
            transform: translateY(-50%);
            width: min(420px, 42vw);
            z-index: 2;
            animation: floatCard 6s ease-in-out infinite;
        }
        @keyframes floatCard { 0%,100%{transform:translateY(-50%) translateY(0)} 50%{transform:translateY(-50%) translateY(-16px)} }

        .food-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 14px;
        }
        .food-card {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 16px; padding: 20px;
            backdrop-filter: blur(12px);
            transition: transform 0.3s;
        }
        .food-card:hover { transform: scale(1.03); }
        .food-card.featured {
            grid-column: span 2;
            background: linear-gradient(135deg, rgba(38,113,229,0.3), rgba(13,45,107,0.4));
            border-color: rgba(38,113,229,0.4);
        }
        .food-emoji { font-size: 2.2rem; margin-bottom: 8px; }
        .food-name { font-size: 0.8rem; font-weight: 600; color: var(--white); }
        .food-kal { font-size: 0.72rem; color: rgba(255,255,255,0.5); margin-top: 2px; }
        .food-tag {
            display: inline-block; margin-top: 8px;
            background: rgba(245,158,11,0.2); color: var(--accent);
            font-size: 0.68rem; font-weight: 700; padding: 3px 8px; border-radius: 4px;
        }

        /* ── TICKER ────────────────────────────────────────── */
        .ticker-wrap {
            background: var(--blue-500); padding: 12px 0; overflow: hidden;
        }
        .ticker-track {
            display: flex; gap: 60px; white-space: nowrap;
            animation: tickerScroll 20s linear infinite;
        }
        @keyframes tickerScroll { from{transform:translateX(0)} to{transform:translateX(-50%)} }
        .ticker-item {
            color: var(--white); font-size: 0.85rem; font-weight: 600;
            display: flex; align-items: center; gap: 10px; flex-shrink: 0;
        }
        .ticker-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--accent); }

        /* ── SECTION BASE ──────────────────────────────────── */
        section { padding: 96px 5%; }
        .section-label {
            font-size: 0.75rem; font-weight: 700; letter-spacing: 0.12em;
            text-transform: uppercase; color: var(--blue-500); margin-bottom: 12px;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.9rem, 3.5vw, 2.8rem);
            font-weight: 800; line-height: 1.2;
            color: var(--blue-900); margin-bottom: 16px;
        }
        .section-desc {
            font-size: 1rem; color: var(--gray-600); line-height: 1.7;
            max-width: 520px;
        }
        .section-header { margin-bottom: 56px; }

        /* ── PROGRAM SECTION ───────────────────────────────── */
        .program { background: var(--gray-50); }

        .program-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }
        .program-card {
            background: var(--white); border-radius: 20px;
            padding: 32px; border: 1px solid var(--gray-100);
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative; overflow: hidden;
        }
        .program-card::before {
            content: ''; position: absolute;
            top: 0; left: 0; right: 0; height: 4px;
            background: linear-gradient(90deg, var(--blue-500), var(--blue-300));
        }
        .program-card:hover { transform: translateY(-6px); box-shadow: 0 20px 50px rgba(10,31,68,0.1); }

        .program-icon {
            width: 56px; height: 56px; border-radius: 14px;
            background: var(--blue-50); display: flex; align-items: center;
            justify-content: center; font-size: 1.6rem; margin-bottom: 20px;
        }
        .program-title {
            font-size: 1.1rem; font-weight: 700; color: var(--blue-900);
            margin-bottom: 10px;
        }
        .program-desc { font-size: 0.88rem; color: var(--gray-600); line-height: 1.65; }
        .program-link {
            display: inline-flex; align-items: center; gap: 6px;
            margin-top: 20px; color: var(--blue-500); font-size: 0.85rem;
            font-weight: 600; text-decoration: none;
            transition: gap 0.2s;
        }
        .program-link:hover { gap: 10px; }

        /* ── MENU SECTION ──────────────────────────────────── */
        .menu-section { background: var(--white); }

        .tab-bar {
            display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 40px;
        }
        .tab-btn {
            padding: 9px 22px; border-radius: 100px;
            border: 1.5px solid var(--gray-100);
            background: var(--white); color: var(--gray-600);
            font-size: 0.85rem; font-weight: 600; cursor: pointer;
            transition: all 0.2s;
        }
        .tab-btn.active, .tab-btn:hover {
            background: var(--blue-500); border-color: var(--blue-500);
            color: var(--white);
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
        }
        .menu-card {
            border-radius: 18px; overflow: hidden;
            border: 1px solid var(--gray-100);
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .menu-card:hover { transform: translateY(-4px); box-shadow: 0 12px 36px rgba(10,31,68,0.09); }

        .menu-img {
            height: 160px;
            background: linear-gradient(135deg, var(--blue-50), var(--blue-100));
            display: flex; align-items: center; justify-content: center;
            font-size: 4rem;
            position: relative;
        }
        .menu-badge {
            position: absolute; top: 12px; right: 12px;
            background: var(--blue-500); color: var(--white);
            font-size: 0.68rem; font-weight: 700; padding: 4px 10px;
            border-radius: 100px;
        }
        .menu-body { padding: 18px; }
        .menu-name { font-weight: 700; color: var(--blue-900); font-size: 0.95rem; margin-bottom: 4px; }
        .menu-meta { font-size: 0.78rem; color: var(--gray-400); }
        .menu-nutrition {
            display: flex; gap: 12px; margin-top: 12px;
            padding-top: 12px; border-top: 1px solid var(--gray-100);
        }
        .nut-item { text-align: center; }
        .nut-val { font-size: 0.85rem; font-weight: 700; color: var(--blue-600); }
        .nut-key { font-size: 0.65rem; color: var(--gray-400); text-transform: uppercase; }

        /* ── HOW IT WORKS ──────────────────────────────────── */
        .how { background: var(--blue-900); padding: 96px 5%; }
        .how .section-title { color: var(--white); }
        .how .section-label { color: var(--blue-300); }
        .how .section-desc { color: rgba(255,255,255,0.6); }

        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 0; margin-top: 56px;
            position: relative;
        }
        .steps::before {
            content: '';
            position: absolute; top: 40px; left: 10%; right: 10%; height: 1px;
            background: linear-gradient(90deg, transparent, var(--blue-600), transparent);
        }
        .step {
            text-align: center; padding: 0 24px;
            position: relative; z-index: 1;
        }
        .step-num {
            width: 80px; height: 80px; border-radius: 50%;
            background: var(--blue-800); border: 2px solid var(--blue-600);
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; margin: 0 auto 24px;
            transition: transform 0.3s;
        }
        .step:hover .step-num { transform: scale(1.1); }
        .step-title {
            font-weight: 700; color: var(--white); font-size: 1rem; margin-bottom: 8px;
        }
        .step-desc { font-size: 0.85rem; color: rgba(255,255,255,0.5); line-height: 1.65; }

        /* ── STATS BANNER ──────────────────────────────────── */
        .stats-banner {
            background: linear-gradient(135deg, var(--blue-600), var(--blue-500));
            padding: 64px 5%;
        }
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 40px; text-align: center;
        }
        .banner-stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem; font-weight: 800; color: var(--white);
            letter-spacing: -0.03em;
        }
        .banner-stat-num span { color: var(--accent); }
        .banner-stat-label {
            font-size: 0.85rem; color: rgba(255,255,255,0.7); margin-top: 4px;
        }

        /* ── TESTIMONIALS ──────────────────────────────────── */
        .testimonials { background: var(--gray-50); }

        .testi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
        }
        .testi-card {
            background: var(--white); border-radius: 20px; padding: 32px;
            border: 1px solid var(--gray-100);
            transition: transform 0.25s;
        }
        .testi-card:hover { transform: translateY(-4px); }
        .testi-quote {
            font-size: 2rem; color: var(--blue-200, #bfdbfe); line-height: 1;
            margin-bottom: 12px;
        }
        .testi-text {
            font-size: 0.92rem; color: var(--gray-600); line-height: 1.7;
            margin-bottom: 24px; font-style: italic;
        }
        .testi-author { display: flex; align-items: center; gap: 12px; }
        .testi-avatar {
            width: 44px; height: 44px; border-radius: 50%;
            background: linear-gradient(135deg, var(--blue-400), var(--blue-600));
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; color: var(--white); font-weight: 700;
        }
        .testi-name { font-weight: 700; font-size: 0.9rem; color: var(--blue-900); }
        .testi-role { font-size: 0.75rem; color: var(--gray-400); }
        .testi-stars { color: var(--accent); font-size: 0.8rem; margin-bottom: 2px; }

        /* ── REGISTRATION CTA ──────────────────────────────── */
        .register-section { background: var(--white); }

        .register-card {
            background: linear-gradient(135deg, var(--blue-900), var(--blue-700));
            border-radius: 28px; padding: 72px;
            display: grid; grid-template-columns: 1fr 1fr; gap: 60px;
            align-items: center; position: relative; overflow: hidden;
        }
        .register-card::after {
            content: ''; position: absolute; right: -80px; top: -80px;
            width: 320px; height: 320px; border-radius: 50%;
            background: rgba(255,255,255,0.04);
        }
        .register-card .section-title { color: var(--white); margin-bottom: 12px; }
        .register-card .section-label { color: var(--blue-300); }
        .register-card p { color: rgba(255,255,255,0.65); line-height: 1.7; }

        .register-form { position: relative; z-index: 1; }
        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block; font-size: 0.8rem; font-weight: 600;
            color: rgba(255,255,255,0.7); margin-bottom: 6px;
        }
        .form-group input, .form-group select {
            width: 100%; padding: 13px 16px; border-radius: 10px;
            border: 1.5px solid rgba(255,255,255,0.15);
            background: rgba(255,255,255,0.08); color: var(--white);
            font-size: 0.9rem; font-family: inherit;
            transition: border-color 0.2s;
            outline: none;
        }
        .form-group input::placeholder { color: rgba(255,255,255,0.35); }
        .form-group input:focus, .form-group select:focus {
            border-color: var(--blue-400);
            background: rgba(255,255,255,0.12);
        }
        .form-group select option { background: var(--blue-900); color: var(--white); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

        .btn-submit {
            width: 100%; padding: 15px; border-radius: 10px;
            background: var(--blue-500); color: var(--white);
            font-size: 0.95rem; font-weight: 700; border: none;
            cursor: pointer; margin-top: 8px;
            transition: background 0.2s, transform 0.2s;
        }
        .btn-submit:hover { background: var(--blue-400); transform: translateY(-1px); }

        /* ── NEWS SECTION ──────────────────────────────────── */
        .news { background: var(--gray-50); }

        .news-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 24px;
        }
        .news-card {
            background: var(--white); border-radius: 18px; overflow: hidden;
            border: 1px solid var(--gray-100);
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .news-card:hover { transform: translateY(-4px); box-shadow: 0 12px 36px rgba(10,31,68,0.08); }

        .news-img {
            height: 180px;
            display: flex; align-items: center; justify-content: center;
            font-size: 3.5rem;
        }
        .news-img.big { height: 240px; font-size: 5rem; }
        .bg-blue { background: linear-gradient(135deg, var(--blue-50), var(--blue-100)); }
        .bg-accent { background: linear-gradient(135deg, #fef3c7, #fde68a); }
        .bg-green { background: linear-gradient(135deg, #dcfce7, #bbf7d0); }

        .news-body { padding: 24px; }
        .news-category {
            font-size: 0.7rem; font-weight: 700; letter-spacing: 0.08em;
            text-transform: uppercase; color: var(--blue-500); margin-bottom: 8px;
        }
        .news-title {
            font-weight: 700; color: var(--blue-900); font-size: 1rem;
            line-height: 1.4; margin-bottom: 8px;
        }
        .news-meta { font-size: 0.75rem; color: var(--gray-400); }

        /* ── FOOTER ────────────────────────────────────────── */
        footer {
            background: var(--blue-900); padding: 72px 5% 36px;
        }
        .footer-top {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr;
            gap: 48px; margin-bottom: 56px;
        }
        .footer-brand p {
            font-size: 0.88rem; color: rgba(255,255,255,0.5);
            line-height: 1.7; margin: 16px 0 24px;
        }
        .social-links { display: flex; gap: 10px; }
        .social-btn {
            width: 38px; height: 38px; border-radius: 8px;
            background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; text-decoration: none;
            transition: background 0.2s;
        }
        .social-btn:hover { background: var(--blue-600); }

        .footer-col h4 {
            font-size: 0.85rem; font-weight: 700; color: var(--white);
            margin-bottom: 20px; letter-spacing: 0.03em;
        }
        .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .footer-col ul a {
            color: rgba(255,255,255,0.5); font-size: 0.85rem;
            text-decoration: none; transition: color 0.2s;
        }
        .footer-col ul a:hover { color: var(--white); }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.08);
            padding-top: 28px;
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 12px;
        }
        .footer-bottom p { font-size: 0.8rem; color: rgba(255,255,255,0.35); }

        /* ── SCROLL TO TOP ─────────────────────────────────── */
        #scrollTop {
            position: fixed; bottom: 28px; right: 28px; z-index: 999;
            width: 46px; height: 46px; border-radius: 12px;
            background: var(--blue-500); color: var(--white);
            border: none; cursor: pointer; font-size: 1.2rem;
            box-shadow: 0 4px 16px rgba(38,113,229,0.4);
            opacity: 0; pointer-events: none;
            transition: opacity 0.3s, transform 0.3s;
        }
        #scrollTop.visible { opacity: 1; pointer-events: auto; }
        #scrollTop:hover { transform: translateY(-3px); }

        /* ── RESPONSIVE ────────────────────────────────────── */
        @media (max-width: 900px) {
            .hero-visual { display: none; }
            .hero-stats { flex-wrap: wrap; gap: 24px; }
            .register-card { grid-template-columns: 1fr; padding: 40px 28px; }
            .news-grid { grid-template-columns: 1fr; }
            .footer-top { grid-template-columns: 1fr 1fr; }
            .steps::before { display: none; }
        }
        @media (max-width: 600px) {
            .nav-links { display: none; }
            .nav-toggle { display: block; }
            .footer-top { grid-template-columns: 1fr; }
            .form-row { grid-template-columns: 1fr; }
        }

        /* ── NOTIFICATION TOAST ────────────────────────────── */
        .toast {
            position: fixed; bottom: 90px; right: 28px; z-index: 1100;
            background: var(--blue-900); color: var(--white);
            padding: 14px 20px; border-radius: 12px;
            font-size: 0.88rem; font-weight: 500;
            border-left: 4px solid var(--blue-400);
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            display: flex; align-items: center; gap: 10px;
            transform: translateX(120%); transition: transform 0.4s cubic-bezier(.2,.8,.3,1);
        }
        .toast.show { transform: translateX(0); }
    </style>
</head>
<body>

<!-- ── NAVBAR ── -->
<nav class="navbar" id="navbar">
    <a href="#" class="nav-logo">
        <div class="nav-logo-icon">🍽️</div>
        <span class="nav-logo-text">MBG<span>+</span></span>
    </a>
    <ul class="nav-links">
        <li><a href="#program">Program</a></li>
        <li><a href="#menu">Menu</a></li>
        <li><a href="#cara">Cara Kerja</a></li>
        <li><a href="#berita">Berita</a></li>
        <li><a href="#daftar" class="nav-cta">Daftar Sekarang</a></li>
    </ul>
    <button class="nav-toggle" id="navToggle">
        <span></span><span></span><span></span>
    </button>
</nav>

<!-- ── HERO ── -->
<section class="hero" id="home">
    <div class="hero-content">
        <div class="hero-badge">Program Nasional 2025</div>
        <h1>Makan Bergizi,<br>Tumbuh <em>Sehat Bersama</em></h1>
        <p class="hero-desc">
            Program Makan Bergizi Gratis hadir untuk memastikan setiap anak Indonesia mendapat asupan gizi terbaik setiap hari — gratis, merata, dan penuh kasih sayang.
        </p>
        <div class="hero-actions">
            <a href="#daftar" class="btn-primary">Daftar Sekolah ↗</a>
            <a href="#cara" class="btn-outline">Pelajari Program →</a>
        </div>
        <div class="hero-stats">
            <div class="stat-item">
                <div class="stat-number">82<span>jt+</span></div>
                <div class="stat-label">Penerima Manfaat</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">514<span>+</span></div>
                <div class="stat-label">Kab/Kota Terlibat</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">100<span>%</span></div>
                <div class="stat-label">Gratis Tanpa Syarat</div>
            </div>
        </div>
    </div>

    <!-- floating food cards -->
    <div class="hero-visual">
        <div class="food-grid">
            <div class="food-card featured">
                <div class="food-emoji">🍱</div>
                <div class="food-name">Menu Hari Ini: Nasi Ayam Sayur</div>
                <div class="food-kal">Kalori: 520 kkal · Protein: 28g</div>
                <span class="food-tag">✓ Sesuai Standar Gizi</span>
            </div>
            <div class="food-card">
                <div class="food-emoji">🥛</div>
                <div class="food-name">Susu Sapi Segar</div>
                <div class="food-kal">200ml · Kalsium 240mg</div>
            </div>
            <div class="food-card">
                <div class="food-emoji">🍎</div>
                <div class="food-name">Buah Segar</div>
                <div class="food-kal">Vitamin C 100%</div>
            </div>
        </div>
    </div>
</section>

<!-- ── TICKER ── -->
<div class="ticker-wrap">
    <div class="ticker-track">
        <span class="ticker-item"><span class="ticker-dot"></span> Distribusi hari ini: 3.2 juta porsi</span>
        <span class="ticker-item"><span class="ticker-dot"></span> 34 Provinsi aktif berpartisipasi</span>
        <span class="ticker-item"><span class="ticker-dot"></span> Standar gizi: Kemenkes RI 2025</span>
        <span class="ticker-item"><span class="ticker-dot"></span> Lebih dari 300.000 sekolah terdaftar</span>
        <span class="ticker-item"><span class="ticker-dot"></span> Distribusi hari ini: 3.2 juta porsi</span>
        <span class="ticker-item"><span class="ticker-dot"></span> 34 Provinsi aktif berpartisipasi</span>
        <span class="ticker-item"><span class="ticker-dot"></span> Standar gizi: Kemenkes RI 2025</span>
        <span class="ticker-item"><span class="ticker-dot"></span> Lebih dari 300.000 sekolah terdaftar</span>
    </div>
</div>

<!-- ── PROGRAM ── -->
<section class="program" id="program">
    <div class="section-header">
        <div class="section-label">Apa yang Kami Tawarkan</div>
        <h2 class="section-title">Program Unggulan MBG</h2>
        <p class="section-desc">Dirancang untuk menjangkau setiap anak Indonesia dari Sabang sampai Merauke dengan standar gizi terbaik.</p>
    </div>
    <div class="program-grid">
        <div class="program-card">
            <div class="program-icon">🏫</div>
            <div class="program-title">Makan Siang Sekolah</div>
            <p class="program-desc">Makan siang bergizi untuk siswa SD hingga SMA setiap hari sekolah. Menu disusun ahli gizi bersertifikat nasional.</p>
            <a href="#" class="program-link">Selengkapnya →</a>
        </div>
        <div class="program-card">
            <div class="program-icon">🤱</div>
            <div class="program-title">Ibu Hamil & Menyusui</div>
            <p class="program-desc">Paket gizi khusus untuk ibu hamil dan menyusui demi mencegah stunting sejak dalam kandungan.</p>
            <a href="#" class="program-link">Selengkapnya →</a>
        </div>
        <div class="program-card">
            <div class="program-icon">👶</div>
            <div class="program-title">Balita Stunting</div>
            <p class="program-desc">Intervensi gizi intensif untuk balita di bawah 5 tahun yang teridentifikasi berisiko stunting.</p>
            <a href="#" class="program-link">Selengkapnya →</a>
        </div>
        <div class="program-card">
            <div class="program-icon">🏡</div>
            <div class="program-title">PAUD & Posyandu</div>
            <p class="program-desc">Makanan bergizi terintegrasi dengan kegiatan posyandu dan PAUD di seluruh desa dan kelurahan.</p>
            <a href="#" class="program-link">Selengkapnya →</a>
        </div>
    </div>
</section>

<!-- ── MENU ── -->
<section class="menu-section" id="menu">
    <div class="section-header">
        <div class="section-label">Pilihan Menu</div>
        <h2 class="section-title">Menu Bergizi Mingguan</h2>
        <p class="section-desc">Setiap menu dirancang dengan keseimbangan karbohidrat, protein, lemak, vitamin, dan mineral yang tepat.</p>
    </div>
    <div class="tab-bar">
        <button class="tab-btn active">Semua</button>
        <button class="tab-btn">Senin</button>
        <button class="tab-btn">Selasa</button>
        <button class="tab-btn">Rabu</button>
        <button class="tab-btn">Kamis</button>
        <button class="tab-btn">Jumat</button>
    </div>
    <div class="menu-grid">
        <div class="menu-card">
            <div class="menu-img">🍗</div>
            <div class="menu-body">
                <div class="menu-name">Ayam Bakar Kecap + Nasi</div>
                <div class="menu-meta">Senin · Makan Siang</div>
                <div class="menu-nutrition">
                    <div class="nut-item"><div class="nut-val">520</div><div class="nut-key">kkal</div></div>
                    <div class="nut-item"><div class="nut-val">28g</div><div class="nut-key">Protein</div></div>
                    <div class="nut-item"><div class="nut-val">65g</div><div class="nut-key">Karbo</div></div>
                    <div class="nut-item"><div class="nut-val">12g</div><div class="nut-key">Lemak</div></div>
                </div>
            </div>
        </div>
        <div class="menu-card">
            <div class="menu-img">🐟<span class="menu-badge">Favorit</span></div>
            <div class="menu-body">
                <div class="menu-name">Ikan Goreng + Sayur Bening</div>
                <div class="menu-meta">Selasa · Makan Siang</div>
                <div class="menu-nutrition">
                    <div class="nut-item"><div class="nut-val">480</div><div class="nut-key">kkal</div></div>
                    <div class="nut-item"><div class="nut-val">32g</div><div class="nut-key">Protein</div></div>
                    <div class="nut-item"><div class="nut-val">55g</div><div class="nut-key">Karbo</div></div>
                    <div class="nut-item"><div class="nut-val">10g</div><div class="nut-key">Lemak</div></div>
                </div>
            </div>
        </div>
        <div class="menu-card">
            <div class="menu-img">🥩</div>
            <div class="menu-body">
                <div class="menu-name">Semur Daging + Tempe</div>
                <div class="menu-meta">Rabu · Makan Siang</div>
                <div class="menu-nutrition">
                    <div class="nut-item"><div class="nut-val">560</div><div class="nut-key">kkal</div></div>
                    <div class="nut-item"><div class="nut-val">35g</div><div class="nut-key">Protein</div></div>
                    <div class="nut-item"><div class="nut-val">60g</div><div class="nut-key">Karbo</div></div>
                    <div class="nut-item"><div class="nut-val">15g</div><div class="nut-key">Lemak</div></div>
                </div>
            </div>
        </div>
        <div class="menu-card">
            <div class="menu-img">🥦</div>
            <div class="menu-body">
                <div class="menu-name">Tumis Sayuran + Tahu</div>
                <div class="menu-meta">Kamis · Makan Siang</div>
                <div class="menu-nutrition">
                    <div class="nut-item"><div class="nut-val">420</div><div class="nut-key">kkal</div></div>
                    <div class="nut-item"><div class="nut-val">18g</div><div class="nut-key">Protein</div></div>
                    <div class="nut-item"><div class="nut-val">58g</div><div class="nut-key">Karbo</div></div>
                    <div class="nut-item"><div class="nut-val">8g</div><div class="nut-key">Lemak</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── HOW IT WORKS ── -->
<section class="how" id="cara">
    <div class="section-header">
        <div class="section-label">Alur Program</div>
        <h2 class="section-title">Bagaimana Cara Kerjanya?</h2>
        <p class="section-desc">Sistem distribusi yang terkoordinasi memastikan setiap porsi sampai ke tangan yang tepat, tepat waktu.</p>
    </div>
    <div class="steps">
        <div class="step">
            <div class="step-num">📋</div>
            <div class="step-title">Pendaftaran Sekolah</div>
            <p class="step-desc">Sekolah mendaftar melalui portal daring. Verifikasi dilakukan oleh Dinas Pendidikan setempat.</p>
        </div>
        <div class="step">
            <div class="step-num">👩‍🍳</div>
            <div class="step-title">Persiapan Dapur</div>
            <p class="step-desc">Mitra dapur terlatih menyiapkan menu sesuai standar gizi Kemenkes RI setiap pagi.</p>
        </div>
        <div class="step">
            <div class="step-num">🚚</div>
            <div class="step-title">Distribusi</div>
            <p class="step-desc">Armada distribusi berizin mengantarkan makanan segar ke setiap sekolah sebelum pukul 10.00.</p>
        </div>
        <div class="step">
            <div class="step-num">🍽️</div>
            <div class="step-title">Makan Bersama</div>
            <p class="step-desc">Siswa menikmati makan siang bergizi bersama, membangun kebiasaan makan sehat sejak dini.</p>
        </div>
    </div>
</section>

<!-- ── STATS BANNER ── -->
<div class="stats-banner">
    <div class="stats-row">
        <div>
            <div class="banner-stat-num">82<span>Jt</span></div>
            <div class="banner-stat-label">Penerima Manfaat Target 2025</div>
        </div>
        <div>
            <div class="banner-stat-num">300<span>Rb+</span></div>
            <div class="banner-stat-label">Sekolah Terdaftar</div>
        </div>
        <div>
            <div class="banner-stat-num">71<span>Rb</span></div>
            <div class="banner-stat-label">Mitra Dapur Aktif</div>
        </div>
        <div>
            <div class="banner-stat-num">34</div>
            <div class="banner-stat-label">Provinsi di Indonesia</div>
        </div>
    </div>
</div>

<!-- ── TESTIMONIALS ── -->
<section class="testimonials">
    <div class="section-header">
        <div class="section-label">Suara Mereka</div>
        <h2 class="section-title">Kata Mereka tentang MBG</h2>
        <p class="section-desc">Ribuan keluarga merasakan manfaat nyata dari program Makan Bergizi Gratis.</p>
    </div>
    <div class="testi-grid">
        <div class="testi-card">
            <div class="testi-quote">"</div>
            <p class="testi-text">Anak saya yang tadinya susah makan kini lebih bersemangat ke sekolah karena ada makan siang bergizi. Berat badannya naik 2 kg dalam 3 bulan!</p>
            <div class="testi-author">
                <div class="testi-avatar">S</div>
                <div>
                    <div class="testi-stars">★★★★★</div>
                    <div class="testi-name">Sari Wulandari</div>
                    <div class="testi-role">Orang Tua Siswa SD, Surabaya</div>
                </div>
            </div>
        </div>
        <div class="testi-card">
            <div class="testi-quote">"</div>
            <p class="testi-text">Sebagai guru, saya melihat konsentrasi belajar siswa meningkat signifikan sejak program MBG berjalan. Prestasi kelas kami pun ikut naik.</p>
            <div class="testi-author">
                <div class="testi-avatar">B</div>
                <div>
                    <div class="testi-stars">★★★★★</div>
                    <div class="testi-name">Budi Santoso, S.Pd</div>
                    <div class="testi-role">Guru Kelas 5 SD, Medan</div>
                </div>
            </div>
        </div>
        <div class="testi-card">
            <div class="testi-quote">"</div>
            <p class="testi-text">Kami di posyandu sangat terbantu. Program ini menjadi pelengkap sempurna untuk memantau tumbuh kembang balita di desa kami.</p>
            <div class="testi-author">
                <div class="testi-avatar">R</div>
                <div>
                    <div class="testi-stars">★★★★★</div>
                    <div class="testi-name">Ratna Dewi</div>
                    <div class="testi-role">Kader Posyandu, Kupang</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── REGISTRATION ── -->
<section class="register-section" id="daftar">
    <div class="register-card">
        <div>
            <div class="section-label">Bergabung Sekarang</div>
            <h2 class="section-title">Daftarkan Sekolah Anda</h2>
            <p>Proses pendaftaran mudah dan cepat. Tim kami siap membantu memastikan sekolah Anda mendapatkan manfaat program MBG secepatnya.</p>
            <br>
            <ul style="color:rgba(255,255,255,0.6);font-size:0.88rem;line-height:2;padding-left:0;list-style:none;">
                <li>✅ Gratis tanpa biaya apapun</li>
                <li>✅ Verifikasi dalam 3 hari kerja</li>
                <li>✅ Distribusi mulai hari pertama bulan berikutnya</li>
                <li>✅ Dukungan teknis 24 jam</li>
            </ul>
        </div>
        <div class="register-form">
            <div class="form-group">
                <label>Nama Sekolah</label>
                <input type="text" placeholder="SDN 01 Contoh Jaya">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>NPSN</label>
                    <input type="text" placeholder="12345678">
                </div>
                <div class="form-group">
                    <label>Jenjang</label>
                    <select>
                        <option>Pilih Jenjang</option>
                        <option>SD / MI</option>
                        <option>SMP / MTs</option>
                        <option>SMA / SMK / MA</option>
                        <option>PAUD / TK</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Kabupaten / Kota</label>
                <input type="text" placeholder="Kota Contoh, Jawa Barat">
            </div>
            <div class="form-group">
                <label>Nomor HP Kepala Sekolah</label>
                <input type="tel" placeholder="08xxxxxxxxxx">
            </div>
            <button class="btn-submit" id="submitBtn" onclick="handleSubmit(event)">
                Daftar Sekarang →
            </button>
        </div>
    </div>
</section>

<!-- ── NEWS ── -->
<section class="news" id="berita">
    <div class="section-header">
        <div class="section-label">Informasi Terkini</div>
        <h2 class="section-title">Berita & Pengumuman</h2>
        <p class="section-desc">Pantau perkembangan terbaru program MBG di seluruh Indonesia.</p>
    </div>
    <div class="news-grid">
        <div class="news-card">
            <div class="news-img big bg-blue">🏆</div>
            <div class="news-body">
                <div class="news-category">Pencapaian</div>
                <div class="news-title">Program MBG Capai 10 Juta Penerima di Bulan Pertama Pelaksanaan</div>
                <div class="news-meta">25 Juni 2025 · Kementerian Pendidikan</div>
            </div>
        </div>
        <div class="news-card">
            <div class="news-img bg-accent">🧑‍🍳</div>
            <div class="news-body">
                <div class="news-category">Pelatihan</div>
                <div class="news-title">Ribuan Mitra Dapur Ikuti Pelatihan Standar Keamanan Pangan Nasional</div>
                <div class="news-meta">20 Juni 2025 · BPOM</div>
            </div>
        </div>
        <div class="news-card">
            <div class="news-img bg-green">📊</div>
            <div class="news-body">
                <div class="news-category">Riset</div>
                <div class="news-title">Studi: Angka Stunting Turun 3% di Daerah Sasaran MBG</div>
                <div class="news-meta">15 Juni 2025 · Kemenkes RI</div>
            </div>
        </div>
    </div>
</section>

<!-- ── FOOTER ── -->
<footer>
    <div class="footer-top">
        <div class="footer-brand">
            <a href="#" class="nav-logo" style="margin-bottom:4px;display:inline-flex">
                <div class="nav-logo-icon" style="width:36px;height:36px;font-size:18px">🍽️</div>
                <span class="nav-logo-text" style="font-size:1.1rem">MBG<span>+</span></span>
            </a>
            <p>Program Makan Bergizi Gratis — inisiatif pemerintah untuk mewujudkan generasi Indonesia yang sehat, cerdas, dan berdaya saing.</p>
            <div class="social-links">
                <a class="social-btn" href="#">𝕏</a>
                <a class="social-btn" href="#">📘</a>
                <a class="social-btn" href="#">📸</a>
                <a class="social-btn" href="#">▶️</a>
            </div>
        </div>
        <div class="footer-col">
            <h4>Program</h4>
            <ul>
                <li><a href="#">Makan Siang Sekolah</a></li>
                <li><a href="#">Ibu Hamil & Menyusui</a></li>
                <li><a href="#">Balita Stunting</a></li>
                <li><a href="#">PAUD & Posyandu</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Informasi</h4>
            <ul>
                <li><a href="#">Tentang MBG</a></li>
                <li><a href="#">Standar Gizi</a></li>
                <li><a href="#">Mitra Dapur</a></li>
                <li><a href="#">Laporan Publik</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Bantuan</h4>
            <ul>
                <li><a href="#">Cara Mendaftar</a></li>
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Hubungi Kami</a></li>
                <li><a href="#">Pengaduan</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© 2025 Program MBG – Pemerintah Republik Indonesia. Seluruh hak dilindungi.</p>
        <p>Kebijakan Privasi · Syarat & Ketentuan</p>
    </div>
</footer>

<!-- SCROLL TO TOP -->
<button id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">↑</button>

<!-- TOAST -->
<div class="toast" id="toast">✅ Pendaftaran berhasil dikirim! Tim kami akan menghubungi Anda.</div>

<script>
    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    const scrollTopBtn = document.getElementById('scrollTop');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 40);
        scrollTopBtn.classList.toggle('visible', window.scrollY > 300);
    });

    // Tab bar (menu section)
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });

    // Form submit
    function handleSubmit(e) {
        e.preventDefault();
        const toast = document.getElementById('toast');
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 4000);
    }

    // Scroll reveal animation
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.program-card, .menu-card, .testi-card, .news-card, .step').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(24px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
    });

    // Mobile nav toggle (simple show/hide)
    document.getElementById('navToggle').addEventListener('click', () => {
        const links = document.querySelector('.nav-links');
        if (links.style.display === 'flex') {
            links.style.display = 'none';
        } else {
            links.style.cssText = 'display:flex;flex-direction:column;position:absolute;top:72px;left:0;right:0;background:#0a1f44;padding:20px 5%;gap:16px;z-index:999;';
        }
    });
</script>
</body>
</html>