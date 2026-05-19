<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kartika Rahma Aulia — Creative Visual</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
<style>
  :root {
    --cream: #FAF7F2;
    --ivory: #F2EDE5;
    --gold: #C9A84C;
    --gold-light: #E8C97A;
    --plum: #3D2645;
    --plum-mid: #6B4580;
    --rose: #C4758A;
    --charcoal: #1A1A1A;
    --soft-gray: #888;
    --white: #fff;
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }

  html { scroll-behavior: smooth; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--cream);
    color: var(--charcoal);
    overflow-x: hidden;
  }

  /* ---- CURSOR ---- */
  .cursor {
    width: 8px; height: 8px;
    background: var(--gold);
    border-radius: 50%;
    position: fixed; top: 0; left: 0;
    pointer-events: none; z-index: 9999;
    transition: transform 0.15s ease;
  }
  .cursor-ring {
    width: 36px; height: 36px;
    border: 1.5px solid var(--gold);
    border-radius: 50%;
    position: fixed; top: 0; left: 0;
    pointer-events: none; z-index: 9998;
    transition: transform 0.35s cubic-bezier(.25,.46,.45,.94), opacity 0.3s;
    opacity: 0.6;
  }

  /* ---- NAV ---- */
  nav {
    position: fixed; top: 0; width: 100%; z-index: 100;
    padding: 24px 60px;
    display: flex; align-items: center; justify-content: space-between;
    backdrop-filter: blur(16px);
    background: rgba(250,247,242,0.85);
    border-bottom: 1px solid rgba(201,168,76,0.15);
    transition: padding 0.4s;
  }
  nav.scrolled { padding: 16px 60px; }

  .nav-logo {
    font-family: 'Cormorant Garamond', serif;
    font-size: 22px; font-weight: 600;
    color: var(--plum);
    letter-spacing: 0.04em;
  }
  .nav-logo span { color: var(--gold); }

  .nav-links { display: flex; gap: 40px; list-style: none; }
  .nav-links a {
    font-size: 13px; font-weight: 500;
    letter-spacing: 0.12em; text-transform: uppercase;
    color: var(--charcoal); text-decoration: none;
    position: relative; padding-bottom: 4px;
    transition: color 0.3s;
  }
  .nav-links a::after {
    content: ''; position: absolute; bottom: 0; left: 0;
    width: 0; height: 1px;
    background: var(--gold);
    transition: width 0.35s ease;
  }
  .nav-links a:hover { color: var(--gold); }
  .nav-links a:hover::after, .nav-links a.active::after { width: 100%; }
  .nav-links a.active { color: var(--gold); }

  /* ---- HERO ---- */
  #home {
    min-height: 100vh;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    padding: 120px 60px 60px;
    position: relative;
    overflow: hidden;
  }

  .hero-bg {
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 70% 60% at 75% 50%, rgba(107,69,128,0.08) 0%, transparent 70%),
                radial-gradient(ellipse 40% 40% at 20% 80%, rgba(196,117,138,0.07) 0%, transparent 60%);
  }

  .hero-grain {
    position: absolute; inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
    opacity: 0.4;
  }

  .hero-left { position: relative; z-index: 2; }

  .hero-tag {
    display: inline-block;
    font-size: 11px; letter-spacing: 0.2em; text-transform: uppercase;
    color: var(--gold);
    border: 1px solid var(--gold);
    padding: 6px 16px;
    border-radius: 100px;
    margin-bottom: 32px;
    animation: fadeUp 0.8s ease both;
  }

  .hero-greeting {
    font-family: 'DM Sans', sans-serif;
    font-size: 18px; font-weight: 300;
    color: var(--soft-gray);
    margin-bottom: 8px;
    animation: fadeUp 0.8s 0.1s ease both;
  }

  .hero-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(56px, 7vw, 88px);
    font-weight: 600;
    line-height: 1.0;
    color: var(--plum);
    animation: fadeUp 0.8s 0.2s ease both;
  }
  .hero-name em {
    font-style: italic;
    font-weight: 300;
    color: var(--plum-mid);
    display: block;
  }

  .hero-title {
    font-size: 13px; letter-spacing: 0.18em; text-transform: uppercase;
    color: var(--rose);
    margin: 20px 0 28px;
    animation: fadeUp 0.8s 0.3s ease both;
  }

  .hero-desc {
    font-size: 15px; line-height: 1.8;
    color: #555;
    max-width: 440px;
    margin-bottom: 48px;
    animation: fadeUp 0.8s 0.4s ease both;
  }

  .hero-actions {
    display: flex; gap: 16px; flex-wrap: wrap;
    animation: fadeUp 0.8s 0.5s ease both;
  }

  .btn-primary {
    background: var(--plum);
    color: var(--white);
    padding: 14px 32px;
    border: 2px solid var(--plum);
    border-radius: 100px;
    font-size: 13px; font-weight: 500;
    letter-spacing: 0.08em;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.35s ease;
    display: inline-flex; align-items: center; gap: 8px;
  }
  .btn-primary:hover {
    background: var(--gold);
    border-color: var(--gold);
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(201,168,76,0.25);
  }

  .btn-outline {
    background: transparent;
    color: var(--plum);
    padding: 14px 32px;
    border: 2px solid rgba(61,38,69,0.3);
    border-radius: 100px;
    font-size: 13px; font-weight: 500;
    letter-spacing: 0.08em;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.35s ease;
  }
  .btn-outline:hover {
    border-color: var(--plum);
    background: var(--plum);
    color: var(--white);
    transform: translateY(-2px);
  }

  /* HERO RIGHT - photo area */
  .hero-right {
    position: relative; z-index: 2;
    display: flex; justify-content: center; align-items: center;
    animation: fadeIn 1.2s 0.3s ease both;
  }

  .photo-frame {
    position: relative;
    width: 420px; height: 520px;
  }

  .photo-blob {
    position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(107,69,128,0.15), rgba(196,117,138,0.1));
    border-radius: 62% 38% 46% 54% / 60% 44% 56% 40%;
    animation: blobPulse 8s ease-in-out infinite;
  }

  .photo-blob-2 {
    position: absolute; inset: -20px;
    border: 1.5px solid rgba(201,168,76,0.25);
    border-radius: 55% 45% 42% 58% / 48% 60% 40% 52%;
    animation: blobPulse 10s ease-in-out infinite reverse;
  }

  .photo-placeholder {
    position: absolute; inset: 20px;
    background: linear-gradient(160deg, #E8D5F0, #F5D6E0, #F0E8C8);
    border-radius: 55% 45% 48% 52% / 50% 52% 48% 50%;
    display: flex; align-items: flex-end; justify-content: center;
    overflow: hidden;
  }

  .photo-placeholder img {
    width: 100%; height: 100%;
    object-fit: cover; object-position: top center;
  }

  .photo-badge {
    position: absolute; right: -20px; top: 40px;
    background: var(--white);
    border: 1px solid rgba(201,168,76,0.3);
    border-radius: 16px;
    padding: 14px 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.08);
    font-size: 13px;
    font-weight: 500;
    color: var(--plum);
    animation: float 4s ease-in-out infinite;
  }
  .photo-badge span {
    display: block;
    font-size: 10px;
    color: var(--soft-gray);
    letter-spacing: 0.1em;
    text-transform: uppercase;
    margin-bottom: 2px;
  }

  .photo-badge-2 {
    position: absolute; left: -30px; bottom: 80px;
    background: var(--plum);
    border-radius: 16px;
    padding: 14px 20px;
    box-shadow: 0 20px 60px rgba(61,38,69,0.25);
    animation: float 5s 1s ease-in-out infinite;
  }
  .photo-badge-2 .b2-num {
    font-family: 'Cormorant Garamond', serif;
    font-size: 28px; font-weight: 600;
    color: var(--gold);
    line-height: 1;
  }
  .photo-badge-2 .b2-text {
    font-size: 10px;
    color: rgba(255,255,255,0.7);
    letter-spacing: 0.1em;
    text-transform: uppercase;
    margin-top: 2px;
  }

  .scroll-indicator {
    position: absolute; bottom: 40px; left: 60px;
    display: flex; align-items: center; gap: 12px;
    font-size: 11px; letter-spacing: 0.15em; text-transform: uppercase;
    color: var(--soft-gray);
    animation: fadeUp 1s 0.8s ease both;
  }
  .scroll-line {
    width: 60px; height: 1px;
    background: linear-gradient(90deg, var(--gold), transparent);
  }

  /* ---- SECTION COMMON ---- */
  section { padding: 100px 60px; }

  .section-label {
    font-size: 11px; letter-spacing: 0.25em; text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 12px;
  }

  .section-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(36px, 4vw, 54px);
    font-weight: 600;
    color: var(--plum);
    line-height: 1.15;
    margin-bottom: 20px;
  }

  .section-title em {
    font-style: italic;
    font-weight: 300;
    color: var(--rose);
  }

  .divider {
    width: 60px; height: 2px;
    background: linear-gradient(90deg, var(--gold), transparent);
    margin-bottom: 48px;
  }

  /* ---- ABOUT ---- */
  #about {
    background: var(--ivory);
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: center;
  }

  .about-text p {
    font-size: 16px; line-height: 1.9;
    color: #555;
    margin-bottom: 24px;
  }

  .about-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-top: 40px;
  }

  .stat-card {
    padding: 24px;
    background: var(--white);
    border-radius: 16px;
    border: 1px solid rgba(201,168,76,0.2);
    transition: transform 0.3s, box-shadow 0.3s;
  }
  .stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 48px rgba(61,38,69,0.08);
  }
  .stat-num {
    font-family: 'Cormorant Garamond', serif;
    font-size: 42px; font-weight: 600;
    color: var(--plum);
    line-height: 1;
  }
  .stat-num sup { font-size: 20px; }
  .stat-label { font-size: 12px; color: var(--soft-gray); margin-top: 4px; }

  .about-right { position: relative; }

  .about-img-wrap {
    position: relative;
    width: 100%; padding-bottom: 120%;
    border-radius: 32px;
    overflow: hidden;
    background: linear-gradient(160deg, #EAD5F0 0%, #F5D6E0 50%, #F0E9D8 100%);
  }

  .about-img-wrap img {
    position: absolute; inset: 0;
    width: 100%; height: 100%;
    object-fit: cover; object-position: top center;
  }

  .about-accent {
    position: absolute; top: -24px; right: -24px;
    width: 120px; height: 120px;
    border: 2px solid rgba(201,168,76,0.3);
    border-radius: 50%;
  }
  .about-accent-2 {
    position: absolute; bottom: -16px; left: -16px;
    width: 80px; height: 80px;
    background: rgba(107,69,128,0.08);
    border-radius: 50%;
  }

  /* ---- SKILLS ---- */
  #skills { background: var(--cream); }

  .skills-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-top: 0;
  }

  .skill-card {
    background: var(--white);
    border: 1px solid rgba(201,168,76,0.15);
    border-radius: 20px;
    padding: 32px;
    transition: all 0.35s ease;
    position: relative;
    overflow: hidden;
  }

  .skill-card::before {
    content: '';
    position: absolute; top: 0; left: 0;
    width: 100%; height: 3px;
    background: linear-gradient(90deg, var(--plum), var(--rose));
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.35s ease;
  }

  .skill-card:hover { transform: translateY(-6px); box-shadow: 0 24px 60px rgba(61,38,69,0.1); }
  .skill-card:hover::before { transform: scaleX(1); }

  .skill-icon {
    width: 48px; height: 48px;
    background: linear-gradient(135deg, var(--plum), var(--plum-mid));
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 20px;
    font-size: 22px;
  }

  .skill-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 20px; font-weight: 600;
    color: var(--plum);
    margin-bottom: 8px;
  }

  .skill-bar-wrap {
    background: rgba(61,38,69,0.08);
    border-radius: 100px;
    height: 4px;
    margin-top: 16px;
    overflow: hidden;
  }

  .skill-bar {
    height: 100%;
    background: linear-gradient(90deg, var(--plum), var(--gold));
    border-radius: 100px;
    width: 0;
    transition: width 1.2s cubic-bezier(.25,.46,.45,.94);
  }

  .skill-pct {
    font-size: 12px; color: var(--soft-gray);
    text-align: right; margin-top: 6px;
  }

  /* ---- EXPERIENCE ---- */
  #experience {
    background: var(--plum);
    color: var(--white);
  }

  #experience .section-title { color: var(--ivory); }
  #experience .section-title em { color: var(--gold-light); }
  #experience .divider { background: linear-gradient(90deg, var(--gold), transparent); }

  .timeline {
    position: relative;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 32px;
    margin-top: 0;
  }

  .timeline-item {
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px;
    padding: 32px;
    position: relative;
    transition: all 0.35s ease;
  }
  .timeline-item:hover {
    background: rgba(255,255,255,0.1);
    border-color: rgba(201,168,76,0.4);
    transform: translateY(-4px);
  }

  .tl-year {
    font-size: 11px; letter-spacing: 0.2em; text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 8px;
  }

  .tl-company {
    font-family: 'Cormorant Garamond', serif;
    font-size: 22px; font-weight: 600;
    color: var(--white);
    margin-bottom: 4px;
  }

  .tl-role {
    font-size: 12px; letter-spacing: 0.1em; text-transform: uppercase;
    color: rgba(255,255,255,0.5);
    margin-bottom: 16px;
  }

  .tl-duties {
    list-style: none;
  }
  .tl-duties li {
    font-size: 14px; line-height: 1.7;
    color: rgba(255,255,255,0.7);
    padding-left: 16px;
    position: relative;
    margin-bottom: 6px;
  }
  .tl-duties li::before {
    content: '–';
    position: absolute; left: 0;
    color: var(--gold);
  }

  /* ---- PORTFOLIO ---- */
  #portfolio { background: var(--ivory); }

  .portfolio-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }

  .portfolio-card {
    border-radius: 20px;
    overflow: hidden;
    position: relative;
    background: var(--white);
    border: 1px solid rgba(201,168,76,0.15);
    transition: all 0.4s ease;
    cursor: pointer;
  }

  .portfolio-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 32px 80px rgba(61,38,69,0.15);
  }

  .portfolio-img {
    height: 220px;
    background: linear-gradient(135deg, #EAD5F0, #F5D6E0);
    display: flex; align-items: center; justify-content: center;
    font-size: 48px;
    position: relative;
    overflow: hidden;
  }

  .portfolio-img::after {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(180deg, transparent 40%, rgba(61,38,69,0.4));
    opacity: 0;
    transition: opacity 0.35s;
  }

  .portfolio-card:hover .portfolio-img::after { opacity: 1; }

  .portfolio-info { padding: 24px; }

  .portfolio-tag {
    font-size: 10px; letter-spacing: 0.15em; text-transform: uppercase;
    color: var(--rose);
    margin-bottom: 8px;
  }

  .portfolio-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 20px; font-weight: 600;
    color: var(--plum);
    margin-bottom: 8px;
  }

  .portfolio-desc {
    font-size: 13px; color: var(--soft-gray);
    line-height: 1.6;
  }

  /* ---- EDUCATION ---- */
  #education { background: var(--cream); }

  .edu-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
  }

  .edu-card {
    display: flex; gap: 20px;
    background: var(--white);
    border: 1px solid rgba(201,168,76,0.15);
    border-radius: 20px;
    padding: 28px;
    transition: all 0.3s ease;
  }
  .edu-card:hover {
    transform: translateX(6px);
    border-color: var(--gold);
    box-shadow: 0 8px 32px rgba(201,168,76,0.1);
  }

  .edu-dot {
    width: 48px; height: 48px; flex-shrink: 0;
    background: linear-gradient(135deg, var(--plum), var(--plum-mid));
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
  }

  .edu-year {
    font-size: 11px; letter-spacing: 0.15em;
    color: var(--gold);
    text-transform: uppercase;
    margin-bottom: 4px;
  }

  .edu-school {
    font-family: 'Cormorant Garamond', serif;
    font-size: 18px; font-weight: 600;
    color: var(--plum);
    margin-bottom: 2px;
  }

  .edu-major {
    font-size: 13px; color: var(--soft-gray);
  }

  /* ---- CONTACT ---- */
  #contact {
    background: linear-gradient(160deg, var(--plum) 0%, #2A1830 100%);
    text-align: center;
    padding: 120px 60px;
    position: relative;
    overflow: hidden;
  }

  #contact::before {
    content: '';
    position: absolute; top: -100px; left: 50%;
    transform: translateX(-50%);
    width: 600px; height: 600px;
    background: radial-gradient(circle, rgba(201,168,76,0.1) 0%, transparent 70%);
  }

  #contact .section-label { color: var(--gold); }
  #contact .section-title { color: var(--white); }
  #contact .section-title em { color: var(--gold-light); }
  #contact .divider { margin: 0 auto 48px; }

  .contact-sub {
    font-size: 16px; color: rgba(255,255,255,0.6);
    max-width: 480px; margin: 0 auto 48px;
    line-height: 1.8;
  }

  .contact-links {
    display: flex; justify-content: center; gap: 24px; flex-wrap: wrap;
    margin-bottom: 60px;
  }

  .contact-chip {
    display: flex; align-items: center; gap: 10px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 100px;
    padding: 12px 24px;
    color: var(--white);
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s;
  }
  .contact-chip:hover {
    background: rgba(201,168,76,0.2);
    border-color: var(--gold);
    transform: translateY(-2px);
  }
  .contact-chip .ci { font-size: 16px; }

  .contact-cta {
    display: inline-block;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    color: var(--plum);
    padding: 16px 48px;
    border-radius: 100px;
    font-weight: 600;
    font-size: 14px;
    letter-spacing: 0.08em;
    text-decoration: none;
    transition: all 0.35s;
    box-shadow: 0 12px 40px rgba(201,168,76,0.3);
  }
  .contact-cta:hover {
    transform: translateY(-3px);
    box-shadow: 0 20px 60px rgba(201,168,76,0.4);
  }

  /* ---- FOOTER ---- */
  footer {
    background: #120C18;
    padding: 32px 60px;
    display: flex; justify-content: space-between; align-items: center;
  }
  footer p { font-size: 12px; color: rgba(255,255,255,0.3); }

  /* ---- ANIMATIONS ---- */
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }
  @keyframes blobPulse {
    0%, 100% { border-radius: 62% 38% 46% 54% / 60% 44% 56% 40%; }
    50% { border-radius: 44% 56% 62% 38% / 52% 58% 42% 48%; }
  }
  @keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-12px); }
  }

  /* Reveal on scroll */
  .reveal {
    opacity: 0;
    transform: translateY(40px);
    transition: opacity 0.7s ease, transform 0.7s ease;
  }
  .reveal.visible {
    opacity: 1;
    transform: translateY(0);
  }
  .reveal-delay-1 { transition-delay: 0.1s; }
  .reveal-delay-2 { transition-delay: 0.2s; }
  .reveal-delay-3 { transition-delay: 0.3s; }

  /* ---- RESPONSIVE ---- */
  @media (max-width: 900px) {
    nav { padding: 20px 30px; }
    #home { grid-template-columns: 1fr; padding: 100px 30px 60px; }
    .hero-right { display: none; }
    section { padding: 80px 30px; }
    #about, .timeline, .skills-grid, .portfolio-grid, .edu-grid {
      grid-template-columns: 1fr;
    }
    footer { flex-direction: column; gap: 12px; text-align: center; }
    .nav-links { gap: 20px; }
  }
</style>
</head>
<body>

<!-- Custom cursor -->
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- NAV -->
<nav id="navbar">
  <div class="nav-logo">Creative<span>Visual.</span></div>
  <ul class="nav-links">
    <li><a href="#home" class="active">Home</a></li>
    <li><a href="#about">About</a></li>
    <li><a href="#skills">Skills</a></li>
    <li><a href="#experience">Experience</a></li>
    <li><a href="#portfolio">Portfolio</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
</nav>

<!-- HERO -->
<section id="home">
  <div class="hero-bg"></div>
  <div class="hero-grain"></div>

  <div class="hero-left">
    <div class="hero-tag">✦ Creative Designer & Multimedia</div>
    <p class="hero-greeting">Hello, I'm</p>
    <h1 class="hero-name">
      Kartika<br>
      <em>Rahma Aulia</em>
    </h1>
    <p class="hero-title">Creative Designer &amp; Multimedia Broadcasting</p>
    <p class="hero-desc">
      Mahasiswa Multimedia Broadcasting yang memiliki passion di bidang desain, 
      content creative, editing video, serta event administration. 
      Siap membawa ide menjadi karya nyata.
    </p>
    <div class="hero-actions">
      <a href="#portfolio" class="btn-primary">See My Work →</a>
      <a href="CV.png" download class="btn-outline">Download CV ↓</a>
    </div>
  </div>

  <div class="hero-right">
    <div class="photo-frame">
      <div class="photo-blob"></div>
      <div class="photo-blob-2"></div>
      <div class="photo-placeholder">
        <!-- Ganti src berikut dengan foto kamu sendiri -->
        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:18px;color:rgba(61,38,69,0.4);text-align:center;padding:20px;">
         <img src="kartika.png" alt="Kartika Rahma Aulia" style="width:100%;height:100%;object-fit:cover;object-position:top center;">
        </div>
      </div>
      <div class="photo-badge">
        <span>Status</span>
        Multimedia Broadcasting Student ✨
      </div>
      <div class="photo-badge-2">
        <div class="b2-num">5+</div>
        <div class="b2-text">Pengalaman Kerja</div>
      </div>
    </div>
  </div>

  <div class="scroll-indicator">
    <div class="scroll-line"></div>
    Scroll Down
  </div>
</section>

<!-- ABOUT -->
<section id="about">
  <div class="about-text reveal">
    <p class="section-label">✦ Tentang Saya</p>
    <h2 class="section-title">Creative Mind,<br><em>Passionate Soul</em></h2>
    <div class="divider"></div>
    <p>
      Saya adalah mahasiswa jurusan Multimedia Broadcasting dengan pengalaman 
      di bidang videografi, editing video, desain grafis, dan media sosial. 
      Terampil dalam mengelola event, bekerja sama dalam tim, serta memiliki 
      ketertarikan besar di dunia Wedding Organizer.
    </p>
    <p>
      Berpengalaman dalam administrasi event, manajemen media sosial, dan 
      digital marketing. Memiliki kemampuan komunikasi yang baik, kreatif, 
      disiplin, serta mampu bekerja di bawah tekanan untuk mendukung 
      keberhasilan acara maupun brand yang saya tangani.
    </p>
    <div class="about-stats">
      <div class="stat-card reveal reveal-delay-1">
        <div class="stat-num">5<sup>+</sup></div>
        <div class="stat-label">Pengalaman Kerja</div>
      </div>
      <div class="stat-card reveal reveal-delay-2">
        <div class="stat-num">3<sup>+</sup></div>
        <div class="stat-label">Tahun Aktif</div>
      </div>
      <div class="stat-card reveal reveal-delay-1">
        <div class="stat-num">90<sup>%</sup></div>
        <div class="stat-label">Skill Videografi</div>
      </div>
      <div class="stat-card reveal reveal-delay-2">
        <div class="stat-num">∞</div>
        <div class="stat-label">Semangat Berkarya</div>
      </div>
    </div>
  </div>

  <div class="about-right reveal reveal-delay-2">
    <div class="about-accent"></div>
    <div class="about-img-wrap">
      <!-- Ganti dengan foto kamu -->
      <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:16px;color:rgba(61,38,69,0.35);text-align:center;padding:40px;">
        <img src="formal.png" alt="Kartika Rahma Aulia" style="width:100%;height:100%;object-fit:cover;object-position:top center;">
      </div>
    </div>
    <div class="about-accent-2"></div>
  </div>
</section>

<!-- SKILLS -->
<section id="skills">
  <div style="text-align:center; margin-bottom: 64px;" class="reveal">
    <p class="section-label">✦ Keahlian</p>
    <h2 class="section-title">What I <em>Do Best</em></h2>
    <div class="divider" style="margin:0 auto;"></div>
  </div>

  <div class="skills-grid">
    <div class="skill-card reveal reveal-delay-1">
      <div class="skill-icon">🎥</div>
      <div class="skill-name">Videografi</div>
      <div style="font-size:13px;color:var(--soft-gray);line-height:1.6;">Pengambilan gambar profesional untuk berbagai kebutuhan konten dan dokumentasi.</div>
      <div class="skill-bar-wrap"><div class="skill-bar" data-width="90"></div></div>
      <div class="skill-pct">90%</div>
    </div>
    <div class="skill-card reveal reveal-delay-2">
      <div class="skill-icon">🎬</div>
      <div class="skill-name">Editing Video</div>
      <div style="font-size:13px;color:var(--soft-gray);line-height:1.6;">Adobe Premiere Pro, After Effects untuk produksi konten cinematic berkualitas tinggi.</div>
      <div class="skill-bar-wrap"><div class="skill-bar" data-width="80"></div></div>
      <div class="skill-pct">80%</div>
    </div>
    <div class="skill-card reveal reveal-delay-3">
      <div class="skill-icon">🎨</div>
      <div class="skill-name">Desain Grafis</div>
      <div style="font-size:13px;color:var(--soft-gray);line-height:1.6;">Kreasi visual menarik untuk kebutuhan branding, poster, dan konten media sosial.</div>
      <div class="skill-bar-wrap"><div class="skill-bar" data-width="70"></div></div>
      <div class="skill-pct">70%</div>
    </div>
    <div class="skill-card reveal reveal-delay-1">
      <div class="skill-icon">✍️</div>
      <div class="skill-name">Copywriting</div>
      <div style="font-size:13px;color:var(--soft-gray);line-height:1.6;">Storytelling yang persuasif dan caption media sosial yang engaging dan berkarakter.</div>
      <div class="skill-bar-wrap"><div class="skill-bar" data-width="77"></div></div>
      <div class="skill-pct">77%</div>
    </div>
    <div class="skill-card reveal reveal-delay-2">
      <div class="skill-icon">🎤</div>
      <div class="skill-name">Public Speaking</div>
      <div style="font-size:13px;color:var(--soft-gray);line-height:1.6;">Komunikasi publik yang percaya diri dan presentasi yang memukau audiens.</div>
      <div class="skill-bar-wrap"><div class="skill-bar" data-width="88"></div></div>
      <div class="skill-pct">88%</div>
    </div>
    <div class="skill-card reveal reveal-delay-3">
      <div class="skill-icon">🤝</div>
      <div class="skill-name">Tim Kreatif</div>
      <div style="font-size:13px;color:var(--soft-gray);line-height:1.6;">Kolaborasi tim lintas divisi untuk menghadirkan hasil karya terbaik bersama.</div>
      <div class="skill-bar-wrap"><div class="skill-bar" data-width="88"></div></div>
      <div class="skill-pct">88%</div>
    </div>
  </div>
</section>

<!-- EXPERIENCE -->
<section id="experience">
  <div style="margin-bottom:56px;" class="reveal">
    <p class="section-label">✦ Pengalaman</p>
    <h2 class="section-title">My <em>Journey</em></h2>
    <div class="divider"></div>
  </div>

  <div class="timeline">
    <div class="timeline-item reveal reveal-delay-1">
      <div class="tl-year">2025</div>
      <div class="tl-company">BALI FIXER</div>
      <div class="tl-role">Event Administration & Permit Staff</div>
      <ul class="tl-duties">
        <li>Mengurus perizinan acara dengan pihak kepolisian dan instansi terkait</li>
        <li>Menyusun dan mengelola anggaran biaya produksi acara TV</li>
        <li>Menjalin komunikasi dengan berbagai pihak untuk kelancaran event</li>
        <li>Mendukung tim produksi dalam hal administrasi dan legalitas</li>
      </ul>
    </div>

    <div class="timeline-item reveal reveal-delay-2">
      <div class="tl-year">2024–2025</div>
      <div class="tl-company">TEAM AULIA TOUR TRAVEL</div>
      <div class="tl-role">Social Media & Tour Assistant</div>
      <ul class="tl-duties">
        <li>Membuat dan mengelola konten video dokumentasi untuk Instagram</li>
        <li>Mengembangkan ide kreatif untuk promosi paket wisata melalui media sosial</li>
        <li>Mendukung kegiatan branding perusahaan dengan konten digital menarik</li>
      </ul>
    </div>

    <div class="timeline-item reveal reveal-delay-1">
      <div class="tl-year">2023</div>
      <div class="tl-company">UMKM DIMSUM IZI</div>
      <div class="tl-role">Social Media Manager</div>
      <ul class="tl-duties">
        <li>Membuat konten kreatif untuk Instagram & meningkatkan engagement audiens</li>
        <li>Membuat video promosi produk untuk meningkatkan penjualan</li>
        <li>Mengelola strategi komunikasi brand melalui media sosial</li>
      </ul>
    </div>

    <div class="timeline-item reveal reveal-delay-2">
      <div class="tl-year">2022–2023</div>
      <div class="tl-company">PT. HANDAL YESINDO SEJAHTERA</div>
      <div class="tl-role">Digital Marketing Manager</div>
      <ul class="tl-duties">
        <li>Mengelola media sosial dan website perusahaan</li>
        <li>Membuat video cinematic promosi produk menggunakan Adobe Premiere Pro</li>
        <li>Meningkatkan visibilitas perusahaan melalui konten digital & iklan berbayar</li>
      </ul>
    </div>

    <div class="timeline-item reveal reveal-delay-1">
      <div class="tl-year">2024–2025</div>
      <div class="tl-company">Hair Extension & Pitu Salon</div>
      <div class="tl-role">Assistant MUA</div>
      <ul class="tl-duties">
        <li>Menemui klien untuk menentukan lokasi, vendor, dan fitting baju</li>
        <li>Menyiapkan alat dan perlengkapan sebelum dan saat event</li>
        <li>Photoshoot beauty look pada muse, membantu proses makeup</li>
      </ul>
    </div>

    <div class="timeline-item reveal reveal-delay-2">
      <div class="tl-year">2024–2025</div>
      <div class="tl-company">Freelance</div>
      <div class="tl-role">Event Support Team</div>
      <ul class="tl-duties">
        <li>Membuat konten untuk TikTok dan Instagram berbagai klien</li>
        <li>Mengelola editing video konten untuk berbagai kebutuhan brand</li>
      </ul>
    </div>
  </div>
</section>

<!-- PORTFOLIO -->
<section id="portfolio">
  <div style="margin-bottom:56px;" class="reveal">
    <p class="section-label">✦ Portfolio</p>
    <h2 class="section-title">Selected <em>Works</em></h2>
    <div class="divider"></div>
  </div>

  <div class="portfolio-grid">
    <div class="portfolio-card reveal reveal-delay-1">
      <div class="portfolio-img" style="background:linear-gradient(135deg,#C4A0D6,#E8C4D4);">🎬</div>
      <div class="portfolio-info">
        <div class="portfolio-tag">Videografi & Editing</div>
        <div class="portfolio-title">Video Dokumentasi Event</div>
        <div class="portfolio-desc">Dokumentasi berbagai acara profesional dengan teknik sinematografi dan editing berkualitas tinggi.</div>
      </div>
    </div>
    <div class="portfolio-card reveal reveal-delay-2">
      <div class="portfolio-img" style="background:linear-gradient(135deg,#A8C4E8,#C4D4E8);">📱</div>
      <div class="portfolio-info">
        <div class="portfolio-tag">Social Media Content</div>
        <div class="portfolio-title">Konten Digital Kreatif</div>
        <div class="portfolio-desc">Pembuatan konten Instagram & TikTok yang engaging untuk berbagai brand dan UMKM.</div>
      </div>
    </div>
    <div class="portfolio-card reveal reveal-delay-3">
      <div class="portfolio-img" style="background:linear-gradient(135deg,#E8C4A0,#F0D8C0);">🎨</div>
      <div class="portfolio-info">
        <div class="portfolio-tag">Desain Grafis</div>
        <div class="portfolio-title">Brand Visual Identity</div>
        <div class="portfolio-desc">Desain logo, poster, dan materi promosi untuk mendukung identitas visual brand.</div>
      </div>
    </div>
    <div class="portfolio-card reveal reveal-delay-1">
      <div class="portfolio-img" style="background:linear-gradient(135deg,#C4E8D4,#A8D4C4);">✈️</div>
      <div class="portfolio-info">
        <div class="portfolio-tag">Tour & Travel Content</div>
        <div class="portfolio-title">Promosi Paket Wisata</div>
        <div class="portfolio-desc">Konten kreatif untuk mempromosikan paket wisata melalui storytelling visual yang menarik.</div>
      </div>
    </div>
    <div class="portfolio-card reveal reveal-delay-2">
      <div class="portfolio-img" style="background:linear-gradient(135deg,#E8C4C4,#F0C8D8);">💄</div>
      <div class="portfolio-info">
        <div class="portfolio-tag">Beauty & Lifestyle</div>
        <div class="portfolio-title">Beauty Photoshoot</div>
        <div class="portfolio-desc">Dokumentasi photoshoot beauty look dan konten lifestyle untuk salon dan makeup artist.</div>
      </div>
    </div>
    <div class="portfolio-card reveal reveal-delay-3">
      <div class="portfolio-img" style="background:linear-gradient(135deg,#D4C4E8,#C8B4D8);">📺</div>
      <div class="portfolio-info">
        <div class="portfolio-tag">Event Production</div>
        <div class="portfolio-title">Produksi Acara TV</div>
        <div class="portfolio-desc">Administrasi dan koordinasi produksi acara televisi profesional bersama tim Bali Fixer.</div>
      </div>
    </div>
  </div>
</section>

<!-- EDUCATION -->
<section id="education">
  <div style="margin-bottom:56px;" class="reveal">
    <p class="section-label">✦ Pendidikan</p>
    <h2 class="section-title">Educational <em>Background</em></h2>
    <div class="divider"></div>
  </div>

  <div class="edu-grid">
    <div class="edu-card reveal reveal-delay-1">
      <div class="edu-dot">🎓</div>
      <div>
        <div class="edu-year">2024 – 2027</div>
        <div class="edu-school">Politeknik Elektronika Negeri Surabaya</div>
        <div class="edu-major">Jurusan Multimedia Broadcasting</div>
      </div>
    </div>
    <div class="edu-card reveal reveal-delay-2">
      <div class="edu-dot">🏫</div>
      <div>
        <div class="edu-year">2021 – 2024</div>
        <div class="edu-school">SMK Negeri 1 Surabaya</div>
        <div class="edu-major">Jurusan Multimedia</div>
      </div>
    </div>
    <div class="edu-card reveal reveal-delay-1">
      <div class="edu-dot">📚</div>
      <div>
        <div class="edu-year">2018 – 2021</div>
        <div class="edu-school">SMP Unggulan Amanatul Ummah</div>
        <div class="edu-major">Sekolah Menengah Pertama</div>
      </div>
    </div>
    <div class="edu-card reveal reveal-delay-2">
      <div class="edu-dot">✏️</div>
      <div>
        <div class="edu-year">2013 – 2018</div>
        <div class="edu-school">SD Bahrul Ulum</div>
        <div class="edu-major">Sekolah Dasar</div>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact">
  <div class="reveal">
    <p class="section-label">✦ Hubungi Saya</p>
    <h2 class="section-title" style="position:relative;z-index:2;">Let's Work <em>Together</em></h2>
    <div class="divider" style="margin:0 auto 20px;"></div>
    <p class="contact-sub">
      Tertarik berkolaborasi atau memiliki proyek yang menarik? 
      Jangan ragu untuk menghubungi saya!
    </p>

    <div class="contact-links">
      <a href="tel:089505614110" class="contact-chip">
        <span class="ci">📞</span> 089505614110
      </a>
      <a href="mailto:kartikarahmaa4@gmail.com" class="contact-chip">
        <span class="ci">✉️</span> kartikarahmaa4@gmail.com
      </a>
      <a href="https://instagram.com/krtkrahma" class="contact-chip" target="_blank">
        <span class="ci">📸</span> @krtkrahma
      </a>
      <a href="#" class="contact-chip">
        <span class="ci">📍</span> Jl. Dukuh Menanggal VA-19
      </a>
    </div>

    <a href="mailto:kartikarahmaa4@gmail.com" class="contact-cta">Say Hello! ✨</a>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <p>© 2025 Kartika Rahma Aulia · Creative Visual.</p>
  <p style="color:rgba(255,255,255,0.2);font-size:11px;">Multimedia Broadcasting · Surabaya</p>
</footer>

<script>
  // Custom cursor
  const cursor = document.getElementById('cursor');
  const ring = document.getElementById('cursorRing');
  let mouseX = 0, mouseY = 0, ringX = 0, ringY = 0;

  document.addEventListener('mousemove', e => {
    mouseX = e.clientX; mouseY = e.clientY;
    cursor.style.transform = `translate(${mouseX - 4}px, ${mouseY - 4}px)`;
  });

  function animateRing() {
    ringX += (mouseX - ringX) * 0.12;
    ringY += (mouseY - ringY) * 0.12;
    ring.style.transform = `translate(${ringX - 18}px, ${ringY - 18}px)`;
    requestAnimationFrame(animateRing);
  }
  animateRing();

  document.querySelectorAll('a, button').forEach(el => {
    el.addEventListener('mouseenter', () => { cursor.style.transform += ' scale(2)'; ring.style.opacity = '0.3'; });
    el.addEventListener('mouseleave', () => { ring.style.opacity = '0.6'; });
  });

  // Navbar scroll
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 60);
  });

  // Active nav link
  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.nav-links a');

  window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(s => {
      if (window.scrollY >= s.offsetTop - 120) current = s.id;
    });
    navLinks.forEach(a => {
      a.classList.toggle('active', a.getAttribute('href') === '#' + current);
    });
  });

  // Reveal on scroll
  const reveals = document.querySelectorAll('.reveal');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); } });
  }, { threshold: 0.1 });
  reveals.forEach(r => observer.observe(r));

  // Skill bar animation
  const skillObserver = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.querySelectorAll('.skill-bar').forEach(bar => {
          bar.style.width = bar.dataset.width + '%';
        });
      }
    });
  }, { threshold: 0.2 });
  document.querySelectorAll('#skills').forEach(s => skillObserver.observe(s));
</script>
</body>
</html>