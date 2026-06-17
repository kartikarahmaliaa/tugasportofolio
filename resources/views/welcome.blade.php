<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kartika Rahma Aulia — Kartika Creative</title>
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
  body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--charcoal); overflow-x: hidden; }

  /* CURSOR */
  .cursor { width: 8px; height: 8px; background: var(--gold); border-radius: 50%; position: fixed; top: 0; left: 0; pointer-events: none; z-index: 9999; }
  .cursor-ring { width: 36px; height: 36px; border: 1.5px solid var(--gold); border-radius: 50%; position: fixed; top: 0; left: 0; pointer-events: none; z-index: 9998; transition: transform 0.35s cubic-bezier(.25,.46,.45,.94); opacity: 0.6; }

  /* CV MODAL */
  .cv-modal-overlay { position: fixed; inset: 0; background: rgba(20,10,26,0.85); z-index: 1000; display: flex; align-items: center; justify-content: center; opacity: 0; pointer-events: none; transition: opacity 0.35s ease; backdrop-filter: blur(8px); }
  .cv-modal-overlay.active { opacity: 1; pointer-events: all; }
  .cv-modal { background: var(--white); border-radius: 24px; width: 90%; max-width: 600px; max-height: 90vh; overflow: hidden; display: flex; flex-direction: column; transform: translateY(30px) scale(0.97); transition: transform 0.35s ease; box-shadow: 0 40px 100px rgba(0,0,0,0.3); }
  .cv-modal-overlay.active .cv-modal { transform: translateY(0) scale(1); }
  .cv-modal-header { display: flex; align-items: center; justify-content: space-between; padding: 20px 28px; border-bottom: 1px solid rgba(201,168,76,0.2); }
  .cv-modal-title { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; color: var(--plum); }
  .cv-modal-close { width: 36px; height: 36px; border-radius: 50%; border: 1.5px solid rgba(61,38,69,0.2); background: transparent; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 18px; color: var(--plum); transition: all 0.2s; }
  .cv-modal-close:hover { background: var(--plum); color: var(--white); }
  .cv-modal-body { flex: 1; overflow-y: auto; padding: 24px; display: flex; align-items: center; justify-content: center; background: var(--ivory); }
  .cv-modal-body img { width: 100%; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.12); display: block; }
  .cv-modal-footer { padding: 16px 28px; border-top: 1px solid rgba(201,168,76,0.2); display: flex; justify-content: center; gap: 12px; }
  .cv-dl-btn { display: inline-flex; align-items: center; gap: 8px; background: var(--plum); color: var(--white); padding: 12px 28px; border-radius: 100px; font-size: 13px; font-weight: 500; letter-spacing: 0.08em; text-decoration: none; transition: all 0.3s; border: none; cursor: pointer; }
  .cv-dl-btn:hover { background: var(--gold); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(201,168,76,0.3); }

  /* NAV */
  nav { position: fixed; top: 0; width: 100%; z-index: 100; padding: 24px 60px; display: flex; align-items: center; justify-content: space-between; backdrop-filter: blur(16px); background: rgba(250,247,242,0.88); border-bottom: 1px solid rgba(201,168,76,0.15); transition: padding 0.4s; }
  nav.scrolled { padding: 16px 60px; }
  .nav-logo { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; color: var(--plum); letter-spacing: 0.04em; }
  .nav-logo span { color: var(--gold); }
  .nav-links { display: flex; gap: 40px; list-style: none; }
  .nav-links a { font-size: 13px; font-weight: 500; letter-spacing: 0.12em; text-transform: uppercase; color: var(--charcoal); text-decoration: none; position: relative; padding-bottom: 4px; transition: color 0.3s; }
  .nav-links a::after { content: ''; position: absolute; bottom: 0; left: 0; width: 0; height: 1px; background: var(--gold); transition: width 0.35s ease; }
  .nav-links a:hover, .nav-links a.active { color: var(--gold); }
  .nav-links a:hover::after, .nav-links a.active::after { width: 100%; }

  /* HERO */
  #home { min-height: 100vh; display: grid; grid-template-columns: minmax(0, 0.78fr) minmax(680px, 1.22fr); align-items: center; gap: 28px; padding: 100px 48px 44px 60px; position: relative; overflow: hidden; background: #fbf5ef; isolation: isolate; }
  #home::before {
    content: '';
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background:
      radial-gradient(circle at 8% 18%, transparent 0 9%, rgba(201,168,76,0.16) 9.1% 9.45%, transparent 9.65%),
      radial-gradient(circle at 92% 12%, transparent 0 13%, rgba(196,117,138,0.14) 13.1% 13.48%, transparent 13.72%),
      radial-gradient(circle at 78% 84%, transparent 0 18%, rgba(107,69,128,0.10) 18.1% 18.45%, transparent 18.72%),
      radial-gradient(circle at 40% 8%, transparent 0 22%, rgba(232,201,122,0.09) 22.1% 22.35%, transparent 22.6%),
      linear-gradient(118deg, transparent 0 58%, rgba(255,255,255,0.36) 58.2% 58.65%, transparent 59%),
      linear-gradient(32deg, transparent 0 72%, rgba(201,168,76,0.16) 72.1% 72.45%, transparent 72.8%),
      linear-gradient(148deg, transparent 0 38%, rgba(246,183,201,0.12) 38.1% 38.42%, transparent 38.8%);
    opacity: 0.95;
  }
  #home::after {
    content: '';
    position: absolute;
    right: 1%;
    top: 9%;
    z-index: 1;
    width: min(58vw, 760px);
    height: min(58vw, 760px);
    pointer-events: none;
    border-radius: 44% 56% 62% 38% / 52% 46% 54% 48%;
    background:
      radial-gradient(circle at 34% 34%, rgba(255,206,220,0.34), transparent 42%),
      radial-gradient(circle at 66% 60%, rgba(235,204,130,0.24), transparent 52%),
      radial-gradient(circle at 48% 78%, rgba(236,224,247,0.22), transparent 48%);
    filter: blur(38px);
    opacity: 0.94;
    animation: blobPulse 14s ease-in-out infinite;
  }
  .hero-bg {
    position: absolute;
    inset: 0;
    z-index: 0;
    background:
      radial-gradient(circle at 72% 42%, rgba(255,217,200,0.76) 0%, rgba(255,217,200,0.30) 28%, transparent 58%),
      radial-gradient(circle at 84% 70%, rgba(248,221,170,0.68) 0%, rgba(248,221,170,0.24) 34%, transparent 62%),
      radial-gradient(circle at 86% 30%, rgba(247,198,217,0.62) 0%, rgba(247,198,217,0.22) 30%, transparent 58%),
      radial-gradient(circle at 44% 22%, rgba(235,222,247,0.36) 0%, rgba(235,222,247,0.12) 30%, transparent 54%),
      radial-gradient(circle at 14% 76%, rgba(232,201,122,0.30) 0%, rgba(232,201,122,0.12) 25%, transparent 50%),
      linear-gradient(125deg, rgba(255,250,244,0.96) 0%, rgba(244,234,220,0.96) 30%, rgba(255,242,236,0.96) 58%, rgba(248,226,237,0.96) 100%);
  }
  .hero-bg::before {
    content: '';
    position: absolute;
    inset: -16%;
    background:
      radial-gradient(circle at 72% 42%, rgba(255,205,213,0.42), transparent 34%),
      radial-gradient(circle at 54% 58%, rgba(255,236,190,0.36), transparent 38%),
      radial-gradient(circle at 88% 42%, rgba(235,222,247,0.30), transparent 32%),
      radial-gradient(circle at 30% 72%, rgba(232,201,122,0.18), transparent 36%);
    filter: blur(54px);
    opacity: 1;
    animation: slowDrift 18s ease-in-out infinite;
  }
  .hero-bg::after {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
      url("data:image/svg+xml,%3Csvg viewBox='0 0 260 260' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.82' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='260' height='260' filter='url(%23n)' opacity='0.34'/%3E%3C/svg%3E"),
      linear-gradient(90deg, rgba(201,168,76,0.040) 1px, transparent 1px),
      linear-gradient(180deg, rgba(255,255,255,0.30) 1px, transparent 1px),
      radial-gradient(circle at 24% 34%, rgba(201,168,76,0.08) 0 1px, transparent 1.6px),
      radial-gradient(circle at 82% 72%, rgba(196,117,138,0.055) 0 1px, transparent 1.7px);
    background-size: 180px 180px, 96px 96px, 112px 112px, 34px 34px, 42px 42px;
    background-position: 0 0, 12px 18px, 0 0, 0 0, 18px 12px;
    mix-blend-mode: multiply;
    opacity: 0.2;
  }

  /* WAVE PATTERN BG */
  .hero-wave-bg { position: absolute; inset: 0; z-index: 1; overflow: hidden; pointer-events: none; opacity: 1; }
  .hero-wave-bg svg { position: absolute; width: 100%; height: 100%; filter: drop-shadow(0 18px 35px rgba(201,168,76,0.05)); }
  @keyframes waveMove { 0%,100% { transform: translateX(0) translateY(0); } 50% { transform: translateX(-3%) translateY(1%); } }
  @keyframes waveMove2 { 0%,100% { transform: translateX(0) translateY(0); } 50% { transform: translateX(3%) translateY(-1%); } }
  .wave-g1 { animation: waveMove 14s ease-in-out infinite; transform-origin: center; }
  .wave-g2 { animation: waveMove2 18s ease-in-out infinite; transform-origin: center; }
  .wave-g3 { animation: waveMove 22s ease-in-out infinite reverse; transform-origin: center; }

  /* HERO DECORATIVE MIDDLE */
  .hero-deco { position: absolute; inset: 0; pointer-events: none; z-index: 1; }
  .deco-circle-lg { position: absolute; top: 50%; left: 63%; transform: translate(-50%,-50%); width: 620px; height: 620px; border: 1px solid rgba(201,168,76,0.16); border-radius: 50%; background: rgba(255,255,255,0.08); backdrop-filter: blur(3px); }
  .deco-circle-md { position: absolute; top: 50%; left: 63%; transform: translate(-50%,-50%); width: 410px; height: 410px; border: 1px solid rgba(196,117,138,0.18); border-radius: 50%; }
  .deco-circle-sm { position: absolute; top: 16%; left: 57%; width: 150px; height: 150px; border: 1px solid rgba(107,69,128,0.12); border-radius: 50%; background: rgba(255,255,255,0.10); }
  .deco-dot { position: absolute; border-radius: 50%; }
  .deco-dot-1 { top: 28%; left: 46%; width: 7px; height: 7px; background: var(--gold); opacity: 0.45; animation: float 3s ease-in-out infinite; }
  .deco-dot-2 { top: 65%; left: 51%; width: 5px; height: 5px; background: var(--rose); opacity: 0.35; animation: float 4s 1s ease-in-out infinite; }
  .deco-dot-3 { bottom: 28%; left: 44%; width: 4px; height: 4px; background: var(--plum-mid); opacity: 0.3; animation: float 5s 0.5s ease-in-out infinite; }
  .deco-vline { position: absolute; top: 30%; left: 50%; width: 1px; height: 100px; background: linear-gradient(180deg, transparent, rgba(201,168,76,0.18), transparent); }
  .deco-hline { position: absolute; top: 45%; left: 42%; width: 80px; height: 1px; background: linear-gradient(90deg, transparent, rgba(196,117,138,0.18), transparent); }
  .deco-star { position: absolute; color: var(--gold); opacity: 0.3; font-size: 13px; }
  .deco-star-1 { top: 24%; left: 43%; animation: float 4s ease-in-out infinite; }
  .deco-star-2 { bottom: 25%; left: 53%; font-size: 9px; animation: float 6s 2s ease-in-out infinite; }
  .deco-star-3 { top: 58%; left: 41%; font-size: 8px; animation: float 5s 1s ease-in-out infinite; }

  /* HERO MINI STATS */
  .hero-mini-stats { display: flex; gap: 28px; margin-top: 40px; animation: fadeUp 0.8s 0.6s ease both; padding-top: 32px; border-top: 1px solid rgba(201,168,76,0.2); }
  .hms-item { display: flex; flex-direction: column; gap: 4px; }
  .hms-num { font-family: 'Cormorant Garamond', serif; font-size: 26px; font-weight: 600; color: var(--plum); line-height: 1; }
  .hms-label { font-size: 10px; color: var(--soft-gray); letter-spacing: 0.12em; text-transform: uppercase; }
  .hms-sep { width: 1px; background: rgba(201,168,76,0.25); align-self: stretch; }

  .hero-left { position: relative; z-index: 2; max-width: 600px; }
  .hero-tag { display: inline-block; font-size: 11px; letter-spacing: 0.2em; text-transform: uppercase; color: #9f7f2f; border: 1px solid rgba(201,168,76,0.52); background: rgba(255,255,255,0.44); backdrop-filter: blur(12px); padding: 7px 18px; border-radius: 100px; margin-bottom: 32px; box-shadow: 0 12px 34px rgba(201,168,76,0.12); animation: fadeUp 0.8s ease both; }
  .hero-greeting { font-size: 18px; font-weight: 300; color: var(--soft-gray); margin-bottom: 8px; animation: fadeUp 0.8s 0.1s ease both; }
  .hero-name { font-family: 'Cormorant Garamond', serif; font-size: clamp(56px, 7vw, 88px); font-weight: 600; line-height: 1.0; color: var(--plum); animation: fadeUp 0.8s 0.2s ease both; }
  .hero-name em { font-style: italic; font-weight: 300; color: var(--plum-mid); display: block; }
  .hero-title { font-size: 13px; letter-spacing: 0.18em; text-transform: uppercase; color: var(--rose); margin: 20px 0 28px; animation: fadeUp 0.8s 0.3s ease both; }
  .hero-desc { font-size: 15px; line-height: 1.8; color: #555; max-width: 450px; margin-bottom: 38px; animation: fadeUp 0.8s 0.4s ease both; }
  .hero-actions { display: flex; gap: 16px; flex-wrap: wrap; animation: fadeUp 0.8s 0.5s ease both; }
  .btn-primary { background: var(--plum); color: var(--white); padding: 14px 32px; border: 2px solid var(--plum); border-radius: 100px; font-size: 13px; font-weight: 500; letter-spacing: 0.08em; text-decoration: none; cursor: pointer; transition: all 0.35s ease; display: inline-flex; align-items: center; gap: 8px; }
  .btn-primary:hover { background: var(--gold); border-color: var(--gold); transform: translateY(-2px); box-shadow: 0 12px 32px rgba(201,168,76,0.25); }
  .btn-outline { background: transparent; color: var(--plum); padding: 14px 32px; border: 2px solid rgba(61,38,69,0.3); border-radius: 100px; font-size: 13px; font-weight: 500; letter-spacing: 0.08em; text-decoration: none; cursor: pointer; transition: all 0.35s ease; }
  .btn-outline:hover { border-color: var(--plum); background: var(--plum); color: var(--white); transform: translateY(-2px); }

  /* HERO RIGHT - IDENTITY CARD */
  .hero-right { position: relative; z-index: 2; display: flex; justify-content: center; align-items: center; min-height: 820px; perspective: 1200px; animation: fadeIn 1.2s 0.3s ease both; }
  .lanyard-area { position: relative; width: min(100%, 760px); height: 820px; display: flex; align-items: center; justify-content: center; }
  .lanyard-area::before {
    content: '';
    position: absolute;
    width: 740px;
    height: 740px;
    border-radius: 50%;
    background:
      radial-gradient(circle at 36% 42%, rgba(255,217,200,0.76) 0%, transparent 42%),
      radial-gradient(circle at 70% 36%, rgba(247,198,217,0.62) 0%, transparent 48%),
      radial-gradient(circle at 56% 72%, rgba(248,221,170,0.58) 0%, transparent 52%);
    filter: blur(150px);
    opacity: 0.96;
    animation: blobPulse 10s ease-in-out infinite;
  }
  .lanyard-area::after {
    content: '';
    position: absolute;
    width: 680px;
    height: 680px;
    border-radius: 38% 62% 47% 53% / 56% 42% 58% 44%;
    background: linear-gradient(145deg, rgba(255,255,255,0.18), rgba(201,168,76,0.10), rgba(247,198,217,0.13));
    border: 1px solid rgba(255,255,255,0.34);
    box-shadow: inset 0 0 80px rgba(255,255,255,0.18), 0 40px 120px rgba(61,38,69,0.10);
    transform: rotate(-10deg);
    backdrop-filter: blur(6px);
  }
  .aura { position: absolute; border-radius: 50%; filter: blur(120px); opacity: 0.84; pointer-events: none; }
  .aura-1 { width: 460px; height: 460px; background: #FFD9C8; left: -4%; top: 8%; }
  .aura-2 { width: 520px; height: 520px; background: #F7C6D9; right: -8%; top: 20%; }
  .aura-3 { width: 470px; height: 470px; background: #F8DDAA; left: 22%; bottom: -2%; }
  .lanyard-tali {
    position: absolute;
    top: 0;
    left: 50%;
    width: 32px;
    height: 160px;
    transform: translateX(-50%);
    border-radius: 999px;
    background: linear-gradient(180deg, #8a5a95 0%, #d1a84e 48%, #f1d996 100%);
    box-shadow: inset 0 0 0 1px rgba(255,255,255,0.42), 0 18px 42px rgba(107,69,128,0.16);
  }
  .kartu-identitas {
    position: relative;
    z-index: 3;
    width: 580px;
    height: 760px;
    margin-top: 38px;
    padding: 22px 22px 24px;
    border-radius: 38px;
    background:
      linear-gradient(180deg, rgba(255,255,255,0.90), rgba(255,250,246,0.98)),
      radial-gradient(circle at 18% 0%, rgba(255,221,229,0.70), transparent 34%);
    border: 1px solid rgba(255,255,255,0.82);
    box-shadow: 0 58px 140px rgba(61,38,69,0.26), 0 22px 70px rgba(201,168,76,0.22), inset 0 1px 0 rgba(255,255,255,0.92);
    backdrop-filter: blur(24px);
    transform: rotate(-2deg) translateZ(30px);
    animation: idFloat 6s ease-in-out infinite;
  }
  .kartu-identitas::before {
    content: '';
    position: absolute;
    inset: -95px;
    z-index: -1;
    border-radius: 80px;
    background:
      radial-gradient(circle at 44% 42%, rgba(255,217,200,0.78), transparent 46%),
      radial-gradient(circle at 62% 58%, rgba(248,221,170,0.62), transparent 52%),
      radial-gradient(circle at 50% 44%, rgba(247,198,217,0.64), transparent 56%);
    filter: blur(150px);
    opacity: 0.95;
  }
  .kartu-identitas::after {
    content: '';
    position: absolute;
    inset: 12px;
    border-radius: 30px;
    border: 1px solid rgba(201,168,76,0.20);
    box-shadow: inset 0 0 0 1px rgba(255,255,255,0.55);
    pointer-events: none;
  }
  .lubang {
    width: 58px;
    height: 58px;
    border: 8px solid rgba(209,168,78,0.92);
    background: linear-gradient(145deg, #fffaf4, #f5e1ec);
    border-radius: 50%;
    position: absolute;
    top: -29px;
    left: 50%;
    transform: translateX(-50%);
    box-shadow: 0 14px 32px rgba(107,69,128,0.16), inset 0 0 0 6px rgba(255,255,255,0.86);
  }
  .status-kartu {
    display: none;
  }
  .hero-float-badge {
    position: absolute;
    z-index: 5;
    display: inline-flex;
    align-items: center;
    gap: 9px;
    background: rgba(255,255,255,0.72);
    color: var(--plum);
    padding: 14px 18px;
    border: 1px solid rgba(255,255,255,0.76);
    border-radius: 999px;
    box-shadow: 0 24px 70px rgba(61,38,69,0.18), inset 0 1px 0 rgba(255,255,255,0.86);
    backdrop-filter: blur(18px);
    font-size: 13px;
    font-weight: 600;
    line-height: 1;
    white-space: nowrap;
  }
  .hero-float-badge-1 { top: 138px; left: 10px; transform: rotate(-6deg); animation: badgeFloat1 5.5s ease-in-out infinite; }
  .hero-float-badge-2 { top: 330px; right: -10px; transform: rotate(5deg); animation: badgeFloat2 6s 0.5s ease-in-out infinite; }
  .hero-float-badge-3 { left: 54px; bottom: 132px; transform: rotate(4deg); animation: badgeFloat3 6.5s 0.2s ease-in-out infinite; }
  .hero-float-badge span {
    display: grid;
    place-items: center;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(255,217,200,0.88), rgba(248,221,170,0.92));
  }
  .kartu-identitas img {
    position: relative;
    z-index: 1;
    width: 100%;
    height: 520px;
    object-fit: cover;
    object-position: top center;
    border-radius: 30px;
    display: block;
    margin: 0 auto 22px;
    box-shadow: 0 30px 80px rgba(61,38,69,0.22);
  }
  .kartu-identitas h3 { position: relative; z-index: 1; text-align: center; color: #3D2645; font-family: 'Cormorant Garamond', serif; font-size: 38px; line-height: 1.02; font-weight: 600; }
  .kartu-identitas p { position: relative; z-index: 1; text-align: center; color: #8a748f; font-size: 14px; margin-top: 7px; letter-spacing: 0.04em; }
  .kartu-detail { position: relative; z-index: 1; display: flex; justify-content: space-between; gap: 14px; margin-top: 18px; padding-top: 16px; border-top: 1px solid rgba(201,168,76,0.22); }
  .kartu-detail div { flex: 1; padding: 11px 14px; border-radius: 18px; background: rgba(250,247,242,0.76); border: 1px solid rgba(201,168,76,0.15); }
  .kartu-detail small { display: block; color: #9a8f9d; font-size: 10px; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 5px; }
  .kartu-detail strong { color: var(--plum); font-size: 13px; font-weight: 600; }
  .scroll-indicator { position: absolute; bottom: 40px; left: 60px; display: flex; align-items: center; gap: 12px; font-size: 11px; letter-spacing: 0.15em; text-transform: uppercase; color: var(--soft-gray); animation: fadeUp 1s 0.8s ease both; }
  .scroll-line { width: 60px; height: 1px; background: linear-gradient(90deg, var(--gold), transparent); }

  /* SECTION COMMON */
  section { padding: 100px 60px; }
  .section-label { font-size: 11px; letter-spacing: 0.25em; text-transform: uppercase; color: var(--gold); margin-bottom: 12px; }
  .section-title { font-family: 'Cormorant Garamond', serif; font-size: clamp(36px, 4vw, 54px); font-weight: 600; color: var(--plum); line-height: 1.15; margin-bottom: 20px; }
  .section-title em { font-style: italic; font-weight: 300; color: var(--rose); }
  .divider { width: 60px; height: 2px; background: linear-gradient(90deg, var(--gold), transparent); margin-bottom: 48px; }

  /* ABOUT */
  #about { background: var(--ivory); display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center; }
  .about-text p { font-size: 16px; line-height: 1.9; color: #555; margin-bottom: 24px; }
  .about-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 40px; }
  .stat-card { padding: 24px; background: var(--white); border-radius: 16px; border: 1px solid rgba(201,168,76,0.2); transition: transform 0.3s, box-shadow 0.3s; }
  .stat-card:hover { transform: translateY(-4px); box-shadow: 0 16px 48px rgba(61,38,69,0.08); }
  .stat-num { font-family: 'Cormorant Garamond', serif; font-size: 42px; font-weight: 600; color: var(--plum); line-height: 1; }
  .stat-num sup { font-size: 20px; }
  .stat-label { font-size: 12px; color: var(--soft-gray); margin-top: 4px; }
  .about-right { position: relative; }
  .about-img-wrap { position: relative; width: 100%; padding-bottom: 120%; border-radius: 32px; overflow: hidden; background: linear-gradient(160deg, #EAD5F0 0%, #F5D6E0 50%, #F0E9D8 100%); }
  .about-img-wrap img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top center; }
  .about-accent { position: absolute; top: -24px; right: -24px; width: 120px; height: 120px; border: 2px solid rgba(201,168,76,0.3); border-radius: 50%; }
  .about-accent-2 { position: absolute; bottom: -16px; left: -16px; width: 80px; height: 80px; background: rgba(107,69,128,0.08); border-radius: 50%; }

  /* SKILLS */
  #skills { background: var(--cream); }
  .skills-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
  .skill-card { background: var(--white); border: 1px solid rgba(201,168,76,0.15); border-radius: 20px; padding: 32px; transition: all 0.35s ease; position: relative; overflow: hidden; }
  .skill-card::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 3px; background: linear-gradient(90deg, var(--plum), var(--rose)); transform: scaleX(0); transform-origin: left; transition: transform 0.35s ease; }
  .skill-card:hover { transform: translateY(-6px); box-shadow: 0 24px 60px rgba(61,38,69,0.1); }
  .skill-card:hover::before { transform: scaleX(1); }
  .skill-icon { width: 48px; height: 48px; background: linear-gradient(135deg, var(--plum), var(--plum-mid)); border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; font-size: 22px; }
  .skill-name { font-family: 'Cormorant Garamond', serif; font-size: 20px; font-weight: 600; color: var(--plum); margin-bottom: 8px; }
  .skill-bar-wrap { background: rgba(61,38,69,0.08); border-radius: 100px; height: 4px; margin-top: 16px; overflow: hidden; }
  .skill-bar { height: 100%; background: linear-gradient(90deg, var(--plum), var(--gold)); border-radius: 100px; width: 0; transition: width 1.2s cubic-bezier(.25,.46,.45,.94); }
  .skill-pct { font-size: 12px; color: var(--soft-gray); text-align: right; margin-top: 6px; }

  /* EXPERIENCE */
  #experience { background: var(--plum); color: var(--white); }
  #experience .section-title { color: var(--ivory); }
  #experience .section-title em { color: var(--gold-light); }
  #experience .divider { background: linear-gradient(90deg, var(--gold), transparent); }
  .timeline { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; }
  .timeline-item { background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 32px; transition: all 0.35s ease; }
  .timeline-item:hover { background: rgba(255,255,255,0.1); border-color: rgba(201,168,76,0.4); transform: translateY(-4px); }
  .tl-year { font-size: 11px; letter-spacing: 0.2em; text-transform: uppercase; color: var(--gold); margin-bottom: 8px; }
  .tl-company { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; color: var(--white); margin-bottom: 4px; }
  .tl-role { font-size: 12px; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.5); margin-bottom: 16px; }
  .tl-duties { list-style: none; }
  .tl-duties li { font-size: 14px; line-height: 1.7; color: rgba(255,255,255,0.7); padding-left: 16px; position: relative; margin-bottom: 6px; }
  .tl-duties li::before { content: '–'; position: absolute; left: 0; color: var(--gold); }

  /* PORTFOLIO */
  #portfolio { background: linear-gradient(135deg, #fff9f1 0%, #f4eadc 32%, #f8e6ef 68%, #eee4f7 100%); position: relative; overflow: hidden; }
  #portfolio::before { content: ''; position: absolute; inset: 0; pointer-events: none; background: radial-gradient(circle at 18% 12%, rgba(248,221,170,0.38), transparent 32%), radial-gradient(circle at 82% 18%, rgba(247,198,217,0.36), transparent 34%), radial-gradient(circle at 58% 88%, rgba(235,222,247,0.34), transparent 34%), linear-gradient(126deg, transparent 0 58%, rgba(201,168,76,0.10) 58.1% 58.35%, transparent 58.7%), linear-gradient(32deg, transparent 0 76%, rgba(196,117,138,0.10) 76.1% 76.35%, transparent 76.7%); opacity: 0.95; }
  #portfolio::after { content: ''; position: absolute; inset: 0; pointer-events: none; background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 260 260' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.78' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='260' height='260' filter='url(%23n)' opacity='0.32'/%3E%3C/svg%3E"), radial-gradient(circle at 20% 30%, rgba(201,168,76,0.10) 0 1px, transparent 1.6px); background-size: 190px 190px, 38px 38px; opacity: 0.17; mix-blend-mode: multiply; }
  #portfolio > * { position: relative; z-index: 1; }
  .portfolio-head { max-width: 760px; margin: 0 auto 62px; text-align: center; }
  .portfolio-head .divider { margin: 0 auto 24px; }
  .portfolio-sub { font-size: 15px; line-height: 1.8; color: #665d67; max-width: 680px; margin: 0 auto; }
  .portfolio-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; perspective: 1200px; }
  .portfolio-card { border-radius: 28px; overflow: hidden; position: relative; background: rgba(255,255,255,0.72); border: 1px solid rgba(255,255,255,0.68); transition: transform 0.45s ease, box-shadow 0.45s ease, border-color 0.45s ease; cursor: pointer; text-decoration: none; display: block; box-shadow: 0 18px 55px rgba(61,38,69,0.09), inset 0 1px 0 rgba(255,255,255,0.8); backdrop-filter: blur(18px); animation: fadeUp 0.8s ease both; }
  .portfolio-card:nth-child(2), .portfolio-extra-card:nth-child(2) { animation-delay: 0.08s; }
  .portfolio-card:nth-child(3), .portfolio-extra-card:nth-child(3) { animation-delay: 0.16s; }
  .portfolio-card:nth-child(4) { animation-delay: 0.24s; }
  .portfolio-card:nth-child(5) { animation-delay: 0.32s; }
  .portfolio-card:nth-child(6) { animation-delay: 0.40s; }
  .portfolio-card::before { content: ''; position: absolute; inset: 0; z-index: 1; pointer-events: none; background: linear-gradient(135deg, rgba(255,255,255,0.28), transparent 38%, rgba(201,168,76,0.08)); opacity: 0; transition: opacity 0.35s ease; }
  .portfolio-card:hover { transform: translateY(-12px) rotateX(1deg); border-color: rgba(201,168,76,0.34); box-shadow: 0 34px 95px rgba(61,38,69,0.17), 0 14px 40px rgba(201,168,76,0.12); }
  .portfolio-card:hover::before { opacity: 1; }
  .portfolio-img { height: 240px; position: relative; overflow: hidden; border-radius: 24px; margin: 12px 12px 0; background: linear-gradient(135deg, rgba(61,38,69,0.10), rgba(201,168,76,0.12)); }
  .portfolio-img img { width: 100%; height: 100%; object-fit: cover; object-position: center top; transition: transform 0.7s ease; display: block; }
  .portfolio-card:hover .portfolio-img img { transform: scale(1.10); }
  .portfolio-img-overlay { position: absolute; inset: 0; background: linear-gradient(180deg, transparent 32%, rgba(61,38,69,0.66)); opacity: 0; transition: opacity 0.35s; display: flex; align-items: flex-end; justify-content: center; padding-bottom: 18px; }
  .portfolio-card:hover .portfolio-img-overlay { opacity: 1; }
  .overlay-btn { background: rgba(255,255,255,0.82); color: var(--plum); font-size: 12px; font-weight: 700; letter-spacing: 0.08em; padding: 9px 20px; border-radius: 100px; backdrop-filter: blur(12px); }
  .portfolio-img-placeholder { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 58px; background: radial-gradient(circle at 30% 20%, rgba(255,255,255,0.48), transparent 38%), linear-gradient(135deg, rgba(248,221,170,0.58), rgba(247,198,217,0.46), rgba(235,222,247,0.42)); }
  .portfolio-info { padding: 26px; }
  .portfolio-tag { font-size: 10px; letter-spacing: 0.17em; text-transform: uppercase; color: #9f7f2f; margin-bottom: 9px; font-weight: 700; }
  .portfolio-title { font-family: 'Cormorant Garamond', serif; font-size: 24px; font-weight: 600; color: var(--plum); margin-bottom: 8px; }
  .portfolio-desc { font-size: 13px; color: #6e6670; line-height: 1.7; }
  .portfolio-links { display: flex; gap: 8px; margin-top: 14px; flex-wrap: wrap; }
  .port-link { font-size: 11px; font-weight: 500; letter-spacing: 0.08em; padding: 6px 14px; border-radius: 100px; text-decoration: none; transition: all 0.3s; display: inline-flex; align-items: center; gap: 5px; }
  .port-link.gdrive { background: rgba(61,38,69,0.07); color: var(--plum); border: 1px solid rgba(61,38,69,0.15); }
  .port-link.gdrive:hover { background: var(--plum); color: var(--white); }
  .port-link.ig { background: rgba(196,117,138,0.1); color: var(--rose); border: 1px solid rgba(196,117,138,0.25); }
  .port-link.ig:hover { background: var(--rose); color: var(--white); }
  .portfolio-more-wrap { display: flex; justify-content: center; margin-top: 52px; }
  .portfolio-more-btn { border: 0; cursor: pointer; display: inline-flex; align-items: center; gap: 12px; padding: 16px 30px; border-radius: 999px; background: linear-gradient(135deg, var(--plum) 0%, var(--plum-mid) 52%, var(--gold) 100%); color: var(--white); font-size: 13px; font-weight: 700; letter-spacing: 0.08em; box-shadow: 0 18px 48px rgba(61,38,69,0.22), 0 10px 26px rgba(201,168,76,0.18); transition: transform 0.3s ease, box-shadow 0.3s ease; }
  .portfolio-more-btn:hover { transform: scale(1.05) translateY(-2px); box-shadow: 0 24px 70px rgba(61,38,69,0.28), 0 14px 36px rgba(201,168,76,0.24); }
  .portfolio-more-btn.hidden { opacity: 0; transform: scale(0.94); pointer-events: none; }
  .portfolio-extra-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; margin-top: 8px; max-height: 0; opacity: 0; overflow: hidden; transform: translateY(24px); transition: max-height 0.7s ease, opacity 0.45s ease, transform 0.55s ease; }
  .portfolio-extra-grid.show { max-height: 640px; opacity: 1; transform: translateY(0); }
  .portfolio-extra-label-wrap { text-align: center; max-height: 0; opacity: 0; overflow: hidden; transition: max-height 0.6s ease, opacity 0.5s ease, margin 0.5s ease; }
  .portfolio-extra-label-wrap.show { max-height: 160px; opacity: 1; margin: 56px 0 34px; }
  .portfolio-extra-label { display: inline-flex; align-items: center; gap: 12px; font-family: 'Cormorant Garamond', serif; font-style: italic; font-size: 21px; font-weight: 600; letter-spacing: 0.02em; color: var(--plum); padding: 14px 34px; border-radius: 100px; background: linear-gradient(120deg, rgba(250,247,242,0.92) 0%, rgba(247,198,217,0.55) 50%, rgba(232,201,122,0.55) 100%); border: 1px solid rgba(201,168,76,0.45); box-shadow: 0 18px 48px rgba(61,38,69,0.12), inset 0 1px 0 rgba(255,255,255,0.8); backdrop-filter: blur(14px); }
  .portfolio-extra-label::before, .portfolio-extra-label::after { content: '✦'; font-style: normal; color: var(--gold); font-size: 13px; opacity: 0.75; }
  .portfolio-extra-card { position: relative; min-height: 400px; padding: 38px 32px 32px; border-radius: 30px; overflow: hidden; background: linear-gradient(150deg, rgba(250,247,242,0.92) 0%, rgba(247,205,217,0.50) 48%, rgba(232,201,122,0.40) 100%); border: 1px solid rgba(255,255,255,0.8); box-shadow: 0 22px 68px rgba(61,38,69,0.12), inset 0 1px 0 rgba(255,255,255,0.85); backdrop-filter: blur(22px); -webkit-backdrop-filter: blur(22px); transform: translateY(22px); opacity: 0; transition: transform 0.5s ease, opacity 0.5s ease, box-shadow 0.4s ease, border-color 0.4s ease; text-decoration: none; display: flex; flex-direction: column; }
  .portfolio-extra-grid.show .portfolio-extra-card { transform: translateY(0); opacity: 1; }
  .portfolio-extra-grid.show .portfolio-extra-card:nth-child(2) { transition-delay: 0.08s; }
  .portfolio-extra-grid.show .portfolio-extra-card:nth-child(3) { transition-delay: 0.16s; }
  .portfolio-extra-card::before { content: ''; position: absolute; inset: 0; background: radial-gradient(circle at 18% 18%, rgba(248,221,170,0.40), transparent 34%), radial-gradient(circle at 84% 20%, rgba(247,198,217,0.34), transparent 36%), linear-gradient(180deg, transparent 35%, rgba(61,38,69,0.06)); pointer-events: none; }
  .portfolio-extra-card:hover { transform: translateY(-14px) scale(1.015); border-color: rgba(201,168,76,0.55); box-shadow: 0 0 0 1px rgba(201,168,76,0.22), 0 0 46px rgba(201,168,76,0.38), 0 0 70px rgba(196,117,138,0.26), 0 38px 95px rgba(61,38,69,0.20); }
  .extra-icon, .extra-category, .extra-title, .extra-desc, .extra-btn-wrap { position: relative; z-index: 1; }
  .extra-icon { width: 92px; height: 92px; display: grid; place-items: center; border-radius: 26px; margin-bottom: 28px; font-size: 44px; background: linear-gradient(135deg, rgba(61,38,69,0.95), rgba(107,69,128,0.88)); box-shadow: 0 18px 42px rgba(61,38,69,0.20); transition: transform 0.4s ease; }
  .portfolio-extra-card:hover .extra-icon { transform: scale(1.08) rotate(-2deg); }
  .extra-category { font-size: 10px; letter-spacing: 0.18em; text-transform: uppercase; color: #9f7f2f; font-weight: 800; margin-bottom: 10px; }
  .extra-title { font-family: 'Cormorant Garamond', serif; font-size: 30px; line-height: 1; color: var(--plum); margin-bottom: 14px; }
  .extra-desc { font-size: 14px; line-height: 1.75; color: #6d6570; }
  .extra-btn-wrap { margin-top: auto; padding-top: 24px; }
  .extra-btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 26px; border-radius: 100px; background: linear-gradient(135deg, var(--plum-mid) 0%, var(--rose) 52%, var(--gold) 100%); color: var(--white); font-size: 12.5px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; box-shadow: 0 14px 36px rgba(107,69,128,0.28); transition: transform 0.3s ease, box-shadow 0.3s ease, filter 0.3s ease; }
  .portfolio-extra-card:hover .extra-btn { transform: translateY(-2px); box-shadow: 0 18px 46px rgba(201,168,76,0.42); filter: brightness(1.06); }

  /* EDUCATION */
  #education { background: var(--cream); }
  .edu-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
  .edu-card { display: flex; gap: 20px; background: var(--white); border: 1px solid rgba(201,168,76,0.15); border-radius: 20px; padding: 28px; transition: all 0.3s ease; }
  .edu-card:hover { transform: translateX(6px); border-color: var(--gold); box-shadow: 0 8px 32px rgba(201,168,76,0.1); }
  .edu-dot { width: 48px; height: 48px; flex-shrink: 0; background: linear-gradient(135deg, var(--plum), var(--plum-mid)); border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
  .edu-year { font-size: 11px; letter-spacing: 0.15em; color: var(--gold); text-transform: uppercase; margin-bottom: 4px; }
  .edu-school { font-family: 'Cormorant Garamond', serif; font-size: 18px; font-weight: 600; color: var(--plum); margin-bottom: 2px; }
  .edu-major { font-size: 13px; color: var(--soft-gray); }

  /* CONTACT */
  #contact { background: linear-gradient(160deg, var(--plum) 0%, #2A1830 100%); text-align: center; padding: 120px 60px; position: relative; overflow: hidden; }
  #contact::before { content: ''; position: absolute; top: -100px; left: 50%; transform: translateX(-50%); width: 600px; height: 600px; background: radial-gradient(circle, rgba(201,168,76,0.1) 0%, transparent 70%); }
  #contact .section-label { color: var(--gold); }
  #contact .section-title { color: var(--white); }
  #contact .section-title em { color: var(--gold-light); }
  #contact .divider { margin: 0 auto 48px; }
  .contact-sub { font-size: 16px; color: rgba(255,255,255,0.6); max-width: 480px; margin: 0 auto 48px; line-height: 1.8; }
  .contact-links { display: flex; justify-content: center; gap: 24px; flex-wrap: wrap; margin-bottom: 60px; }
  .contact-chip { display: flex; align-items: center; gap: 10px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 100px; padding: 12px 24px; color: var(--white); text-decoration: none; font-size: 14px; transition: all 0.3s; }
  .contact-chip:hover { background: rgba(201,168,76,0.2); border-color: var(--gold); transform: translateY(-2px); }
  .contact-cta { display: inline-block; background: linear-gradient(135deg, var(--gold), var(--gold-light)); color: var(--plum); padding: 16px 48px; border-radius: 100px; font-weight: 600; font-size: 14px; letter-spacing: 0.08em; text-decoration: none; transition: all 0.35s; box-shadow: 0 12px 40px rgba(201,168,76,0.3); }
  .contact-cta:hover { transform: translateY(-3px); box-shadow: 0 20px 60px rgba(201,168,76,0.4); }

  /* FOOTER */
  footer { background: #120C18; padding: 32px 60px; display: flex; justify-content: space-between; align-items: center; }
  footer p { font-size: 12px; color: rgba(255,255,255,0.3); }

  /* ANIMATIONS */
  @keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
  @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
  @keyframes blobPulse { 0%, 100% { border-radius: 62% 38% 46% 54% / 60% 44% 56% 40%; } 50% { border-radius: 44% 56% 62% 38% / 52% 58% 42% 48%; } }
  @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }
  @keyframes idFloat { 0%, 100% { transform: translateY(0) rotate(-2deg); } 50% { transform: translateY(-16px) rotate(-0.7deg); } }
  @keyframes badgeFloat1 { 0%, 100% { transform: translateY(0) rotate(-6deg); } 50% { transform: translateY(-14px) rotate(-2deg); } }
  @keyframes badgeFloat2 { 0%, 100% { transform: translateY(0) rotate(5deg); } 50% { transform: translateY(-16px) rotate(1deg); } }
  @keyframes badgeFloat3 { 0%, 100% { transform: translateY(0) rotate(4deg); } 50% { transform: translateY(-12px) rotate(7deg); } }
  @keyframes slowDrift { 0%, 100% { transform: translate3d(0,0,0) scale(1); } 50% { transform: translate3d(-2%,1.5%,0) scale(1.04); } }
  .reveal { opacity: 0; transform: translateY(40px); transition: opacity 0.7s ease, transform 0.7s ease; }
  .reveal.visible { opacity: 1; transform: translateY(0); }
  .reveal-delay-1 { transition-delay: 0.1s; }
  .reveal-delay-2 { transition-delay: 0.2s; }
  .reveal-delay-3 { transition-delay: 0.3s; }

  /* RESPONSIVE */
  @media (max-width: 900px) {
    nav { padding: 20px 24px; }
    .nav-links { gap: 16px; }
    #home { grid-template-columns: 1fr; gap: 34px; padding: 110px 24px 70px; }
    .hero-left { max-width: 100%; }
    .hero-right { display: flex; min-height: 760px; align-items: center; }
    .lanyard-area { height: 760px; width: 100%; }
    .lanyard-area::before { width: 560px; height: 560px; filter: blur(120px); }
    .lanyard-area::after { width: min(560px, 94vw); height: min(560px, 94vw); }
    .kartu-identitas { width: min(500px, 88vw); height: auto; min-height: 680px; padding: 18px 18px 24px; }
    .kartu-identitas img { width: 100%; height: min(430px, 78vw); }
    .hero-float-badge { font-size: 11px; padding: 10px 13px; }
    .hero-float-badge span { width: 26px; height: 26px; }
    .hero-float-badge-1 { top: 112px; left: 0; }
    .hero-float-badge-2 { top: 330px; right: 0; }
    .hero-float-badge-3 { left: 12px; bottom: 118px; }
    section { padding: 80px 24px; }
    #about, .timeline, .skills-grid, .portfolio-grid, .portfolio-extra-grid, .edu-grid { grid-template-columns: 1fr; }
    .portfolio-head { text-align: left; margin-bottom: 42px; }
    .portfolio-head .divider { margin-left: 0; }
    .portfolio-extra-grid.show { max-height: 1500px; }
    footer { flex-direction: column; gap: 12px; text-align: center; padding: 24px; }
  }

</style>
</head>
<body>

<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- NAV -->
<nav id="navbar">
  <div class="nav-logo">Kartika<span>Visual.</span></div>
  <ul class="nav-links">
    <li><a href="#home" class="active">Beranda</a></li>
    <li><a href="#about">Tentang</a></li>
    <li><a href="#skills">Keahlian</a></li>
    <li><a href="#experience">Pengalaman</a></li>
    <li><a href="#portfolio">Portofolio</a></li>
    <li><a href="#contact">Kontak</a></li>
  </ul>
</nav>

<!-- HERO -->
<section id="home">
  <div class="hero-bg"></div>
  <div class="hero-wave-bg">
    <svg viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <linearGradient id="wg1" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" style="stop-color:rgba(201,168,76,0.08)"/><stop offset="100%" style="stop-color:rgba(246,183,201,0.04)"/></linearGradient>
        <linearGradient id="wg2" x1="100%" y1="0%" x2="0%" y2="100%"><stop offset="0%" style="stop-color:rgba(232,201,122,0.06)"/><stop offset="100%" style="stop-color:rgba(201,168,76,0.035)"/></linearGradient>
      </defs>
      <g class="wave-g1">
        <path d="M-100,500 C100,420 300,580 500,480 C700,380 900,520 1100,440 C1300,360 1500,460 1600,420" fill="none" stroke="rgba(201,168,76,0.12)" stroke-width="1.5"/>
        <path d="M-100,540 C100,460 300,620 500,520 C700,420 900,560 1100,480 C1300,400 1500,500 1600,460" fill="none" stroke="rgba(201,168,76,0.07)" stroke-width="1"/>
        <path d="M-100,580 C100,500 300,660 500,560 C700,460 900,600 1100,520 C1300,440 1500,540 1600,500" fill="none" stroke="rgba(201,168,76,0.04)" stroke-width="0.8"/>
      </g>
      <g class="wave-g2">
        <path d="M-100,300 C150,220 350,380 600,280 C850,180 1050,340 1300,240 C1500,160 1600,220 1700,200" fill="none" stroke="rgba(201,168,76,0.095)" stroke-width="1.5"/>
        <path d="M-100,340 C150,260 350,420 600,320 C850,220 1050,380 1300,280 C1500,200 1600,260 1700,240" fill="none" stroke="rgba(232,201,122,0.055)" stroke-width="1"/>
        <path d="M-100,380 C150,300 350,460 600,360 C850,260 1050,420 1300,320 C1500,240 1600,300 1700,280" fill="none" stroke="rgba(201,168,76,0.035)" stroke-width="0.8"/>
      </g>
      <g class="wave-g3">
        <path d="M-100,150 C200,100 450,200 700,130 C950,60 1150,160 1400,100 C1550,60 1650,90 1700,80" fill="none" stroke="rgba(201,168,76,0.075)" stroke-width="1.2"/>
        <path d="M-100,190 C200,140 450,240 700,170 C950,100 1150,200 1400,140 C1550,100 1650,130 1700,120" fill="none" stroke="rgba(232,201,122,0.04)" stroke-width="0.8"/>
      </g>
      <ellipse cx="720" cy="450" rx="400" ry="200" fill="url(#wg1)" opacity="0.4"/>
      <ellipse cx="200" cy="700" rx="300" ry="150" fill="url(#wg2)" opacity="0.3"/>
      <ellipse cx="1200" cy="200" rx="250" ry="120" fill="url(#wg1)" opacity="0.25"/>
    </svg>
  </div>

  <!-- Dekoratif tengah -->
  <div class="hero-deco">
    <div class="deco-circle-lg"></div>
    <div class="deco-circle-md"></div>
    <div class="deco-circle-sm"></div>
    <div class="deco-vline"></div>
    <div class="deco-hline"></div>
    <div class="deco-dot deco-dot-1"></div>
    <div class="deco-dot deco-dot-2"></div>
    <div class="deco-dot deco-dot-3"></div>
    <div class="deco-star deco-star-1"></div>
    <div class="deco-star deco-star-2"></div>
    <div class="deco-star deco-star-3"></div>
  </div>

  <div class="hero-left">
    <div class="hero-tag"> Desainer Kreatif & Multimedia</div>
    <p class="hero-greeting">Halo, Saya</p>
    <h1 class="hero-name">
      Kartika<br>
      <em>Rahma Aulia</em>
    </h1>
    <p class="hero-title">Desainer Kreatif & Multimedia Broadcasting</p>
    <p class="hero-desc">
      Mahasiswa Multimedia Broadcasting yang memiliki passion di bidang desain,
      content creative, editing video, serta event administration.
      Siap membawa ide menjadi karya nyata.
    </p>
    <div class="hero-actions">
      <a href="#portfolio" class="btn-primary">Lihat Karya</a>
      <button onclick="openCV()" class="btn-outline"> Lihat CV</button>
    </div>
    <div class="hero-mini-stats">
      <div class="hms-item">
        <div class="hms-num">5+</div>
        <div class="hms-label">Pengalaman Kerja</div>
      </div>
      <div class="hms-sep"></div>
      <div class="hms-item">
        <div class="hms-num">90%</div>
        <div class="hms-label">Videografi</div>
      </div>
      <div class="hms-sep"></div>
      <div class="hms-item">
        <div class="hms-num">3+</div>
        <div class="hms-label">Tahun Aktif</div>
      </div>
    </div>
  </div>

  
<div class="hero-right">
<div class="lanyard-area">
<div class="aura aura-1"></div>
<div class="aura aura-2"></div>
<div class="aura aura-3"></div>
<div class="lanyard-tali"></div>
<div class="hero-float-badge hero-float-badge-1"><span>🎓</span> Multimedia Broadcasting</div>
<div class="hero-float-badge hero-float-badge-2"><span>🎬</span> Video Editor</div>
<div class="hero-float-badge hero-float-badge-3"><span>💍</span> Wedding Content Creator</div>

<div class="kartu-identitas">
<div class="lubang"></div>
<div class="status-kartu">Mahasiswa Multimedia Broadcasting</div>
<!-- File public/foto-cafe.jpg tidak ditemukan; menggunakan public/foto-cafe.jpeg yang tersedia. -->
<img src="foto-cafe.jpeg" alt="Kartika Rahma Aulia" onerror="this.style.display='none'">
<h3>Kartika Rahma Aulia</h3>
<p>Desainer Kreatif & Multimedia</p>
<div class="kartu-detail">
<div><small>Pengalaman</small><br><strong>5+ Tahun</strong></div>
<div><small>Fokus</small><br><strong>Konten Kreatif</strong></div>
</div>
</div>
</div>
</div>


  <div class="scroll-indicator">
    <div class="scroll-line"></div>
    Gulir ke Bawah
  </div>
</section>

<!-- ABOUT -->
<section id="about">
  <div class="about-text reveal">
    <p class="section-label"> Tentang Saya</p>
    <h2 class="section-title">Kreatif dalam Berkarya,<br><em>Profesional dalam Berkarya</em></h2>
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
      <!-- File public/foto-gerbang.jpg tidak ditemukan; menggunakan public/foto-gerbang.png yang tersedia. -->
      <img src="foto-gerbang.png" alt="Kartika Rahma Aulia" onerror="this.style.display='none'">
    </div>
    <div class="about-accent-2"></div>
  </div>
</section>

<!-- SKILLS -->
<section id="skills">
  <div style="text-align:center; margin-bottom: 64px;" class="reveal">
    <p class="section-label"> Keahlian</p>
    <h2 class="section-title">Keahlian <em>Utama</em></h2>
    <div class="divider" style="margin:0 auto;"></div>
  </div>
  <div class="skills-grid">
    <div class="skill-card reveal reveal-delay-1">
      <div class="skill-icon"></div>
      <div class="skill-name">Videografi</div>
      <div style="font-size:13px;color:var(--soft-gray);line-height:1.6;">Pengambilan gambar profesional untuk berbagai kebutuhan konten dan dokumentasi.</div>
      <div class="skill-bar-wrap"><div class="skill-bar" data-width="90"></div></div>
      <div class="skill-pct">90%</div>
    </div>
    <div class="skill-card reveal reveal-delay-2">
      <div class="skill-icon"></div>
      <div class="skill-name">Editing Video</div>
      <div style="font-size:13px;color:var(--soft-gray);line-height:1.6;">Adobe Premiere Pro, After Effects untuk produksi konten cinematic berkualitas tinggi.</div>
      <div class="skill-bar-wrap"><div class="skill-bar" data-width="80"></div></div>
      <div class="skill-pct">80%</div>
    </div>
    <div class="skill-card reveal reveal-delay-3">
      <div class="skill-icon"></div>
      <div class="skill-name">Desain Grafis</div>
      <div style="font-size:13px;color:var(--soft-gray);line-height:1.6;">Kreasi visual menarik untuk kebutuhan branding, poster, dan konten media sosial.</div>
      <div class="skill-bar-wrap"><div class="skill-bar" data-width="70"></div></div>
      <div class="skill-pct">70%</div>
    </div>
    <div class="skill-card reveal reveal-delay-1">
      <div class="skill-icon"></div>
      <div class="skill-name">Copywriting</div>
      <div style="font-size:13px;color:var(--soft-gray);line-height:1.6;">Storytelling yang persuasif dan caption media sosial yang engaging dan berkarakter.</div>
      <div class="skill-bar-wrap"><div class="skill-bar" data-width="77"></div></div>
      <div class="skill-pct">77%</div>
    </div>
    <div class="skill-card reveal reveal-delay-2">
      <div class="skill-icon"></div>
      <div class="skill-name">Public Speaking</div>
      <div style="font-size:13px;color:var(--soft-gray);line-height:1.6;">Komunikasi publik yang percaya diri dan presentasi yang memukau audiens.</div>
      <div class="skill-bar-wrap"><div class="skill-bar" data-width="88"></div></div>
      <div class="skill-pct">88%</div>
    </div>
    <div class="skill-card reveal reveal-delay-3">
      <div class="skill-icon"></div>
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
    <p class="section-label"> Pengalaman</p>
    <h2 class="section-title">Perjalanan <em>Karier</em></h2>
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
  <div class="portfolio-head reveal">
    <p class="section-label">PORTOFOLIO</p>
    <h2 class="section-title">Karya Pilihan & <em>Pengalaman Kreatif</em></h2>
    <div class="divider"></div>
    <p class="portfolio-sub">Kumpulan karya terbaik di bidang videografi, media sosial, broadcasting, desain visual, produksi televisi, podcast, dan siaran radio.</p>
  </div>
  <div class="portfolio-grid">

    <!-- 1. Produksi Acara TV - Bali Fixer -->
    <div class="portfolio-card reveal reveal-delay-1">
      <div class="portfolio-img">
        <img src="thumb-balifixer.jpg" alt="Bali Fixer Produksi Acara TV" onerror="this.style.display='none'">
        <div class="portfolio-img-overlay"><span class="overlay-btn">Lihat Project →</span></div>
      </div>
      <div class="portfolio-info">
        <div class="portfolio-tag">Event Production</div>
        <div class="portfolio-title">Produksi Acara TV</div>
        <div class="portfolio-desc">Administrasi dan koordinasi produksi acara televisi profesional bersama tim Bali Fixer Indonesia.</div>
        <div class="portfolio-links">
          <a href="https://drive.google.com/drive/folders/1crTvIemrM1Iqi-7U4XHa13wIWo6QJGBi" target="_blank" class="port-link gdrive">📁 Google Drive</a>
        </div>
      </div>
    </div>

    <!-- 2. Beauty Photoshoot -->
    <div class="portfolio-card reveal reveal-delay-2">
      <div class="portfolio-img">
        <img src="thumb-beauty.jpg" alt="Beauty Photoshoot Wedding" onerror="this.style.display='none'">
        <div class="portfolio-img-overlay"><span class="overlay-btn">Lihat Project →</span></div>
      </div>
      <div class="portfolio-info">
        <div class="portfolio-tag">Beauty & Lifestyle</div>
        <div class="portfolio-title">Beauty Photoshoot</div>
        <div class="portfolio-desc">Dokumentasi photoshoot beauty look, makeup wedding, engagement, wisuda & bridesmaid bersama Kartika Ayu Wedding.</div>
        <div class="portfolio-links">
          <a href="https://www.instagram.com/kartikaayuwedding?igsh=dWRoODlnMDUxNmc=" target="_blank" class="port-link ig"> Instagram</a>
        </div>
      </div>
    </div>

    <!-- 3. Promosi Paket Wisata -->
    <div class="portfolio-card reveal reveal-delay-3">
      <div class="portfolio-img" style="background: linear-gradient(135deg, #B8E4C9, #A8D4C4);">
        <div class="portfolio-img-placeholder"></div>
        <div class="portfolio-img-overlay"><span class="overlay-btn">Lihat Project →</span></div>
      </div>
      <div class="portfolio-info">
        <div class="portfolio-tag">Tour & Travel Content</div>
        <div class="portfolio-title">Promosi Paket Wisata</div>
        <div class="portfolio-desc">Konten kreatif untuk mempromosikan paket wisata melalui storytelling visual yang menarik bersama Team Aulia Tour Travel.</div>
        <div class="portfolio-links">
          <a href="https://drive.google.com/drive/folders/1zQleG4_aDGIWR2yGeOrHM8Qacgl9TlzL" target="_blank" class="port-link gdrive">📁 Google Drive</a>
        </div>
      </div>
    </div>

    <!-- 4. Konten Digital Kreatif - Pitu Salon -->
    <div class="portfolio-card reveal reveal-delay-1">
      <div class="portfolio-img">
        <img src="thumb-pitu.jpg" alt="Konten Digital Pitu Salon" onerror="this.style.display='none'">
        <div class="portfolio-img-overlay"><span class="overlay-btn">Lihat Project →</span></div>
      </div>
      <div class="portfolio-info">
        <div class="portfolio-tag">Social Media Content</div>
        <div class="portfolio-title">Konten Digital Kreatif</div>
        <div class="portfolio-desc">Pembuatan konten Instagram & TikTok yang engaging untuk Pitu Salon & Art Studio Surabaya.</div>
        <div class="portfolio-links">
          <a href="https://www.instagram.com/pitusalon?igsh=dGlrdGJwOW9pM2t4" target="_blank" class="port-link ig"> Instagram</a>
          <a href="https://drive.google.com/drive/folders/1VWZQQ0VKLHi2oj2CRGm4jnQ365o1gbqY" target="_blank" class="port-link gdrive">📁 Drive</a>
        </div>
      </div>
    </div>

    <!-- 5. Video Dokumentasi Event - Brubi -->
    <div class="portfolio-card reveal reveal-delay-2">
      <div class="portfolio-img">
        <img src="thumb-brubi.jpg" alt="Video Dokumentasi Event Brubi" onerror="this.style.display='none'">
        <div class="portfolio-img-overlay"><span class="overlay-btn">Lihat Project →</span></div>
      </div>
      <div class="portfolio-info">
        <div class="portfolio-tag">Videografi & Editing</div>
        <div class="portfolio-title">Video Dokumentasi Event</div>
        <div class="portfolio-desc">Dokumentasi wedding, party & photoshoot profesional bersama Brubi Content Creator Surabaya.</div>
        <div class="portfolio-links">
          <a href="https://drive.google.com/drive/folders/1iB70sut_2nV_FTHci7MWCbb-CzUpvhlM" target="_blank" class="port-link gdrive">📁 Google Drive</a>
        </div>
      </div>
    </div>

    <!-- 6. Brand Visual Identity - Handal Yesindo -->
    <div class="portfolio-card reveal reveal-delay-3">
      <div class="portfolio-img">
        <img src="thumb-handal.jpg" alt="Brand Visual Identity Handal Yesindo" onerror="this.style.display='none'">
        <div class="portfolio-img-overlay"><span class="overlay-btn">Lihat Project →</span></div>
      </div>
      <div class="portfolio-info">
        <div class="portfolio-tag">Desain Grafis & Digital Marketing</div>
        <div class="portfolio-title">Brand Visual Identity</div>
        <div class="portfolio-desc">Pengelolaan media sosial, desain konten, dan digital marketing untuk PT. Handal Yesindo Sejahtera.</div>
        <div class="portfolio-links">
          <a href="https://www.instagram.com/handal_yesindo_sejahtera?igsh=b3hyeGtxOTA2aDR2" target="_blank" class="port-link ig"> Instagram</a>
        </div>
      </div>
    </div>

  </div>

  <div class="portfolio-more-wrap">
    <button class="portfolio-more-btn" id="portfolioMoreBtn" type="button">
      See More Portfolio
      <span>→</span>
    </button>
  </div>

  <div class="portfolio-extra-label-wrap" id="portfolioExtraLabel">
    <span class="portfolio-extra-label">Pengalaman Broadcasting & Produksi Media</span>
  </div>

  <div class="portfolio-extra-grid" id="portfolioExtraGrid" aria-hidden="true">
    <a href="https://youtube.com/live/zxn3RSQ_Gz4?feature=share" target="_blank" rel="noopener noreferrer" class="portfolio-extra-card">
      <div class="extra-icon">🎬</div>
      <div class="extra-category">Produksi Televisi</div>
      <h3 class="extra-title">Aktor Studio TV</h3>
      <p class="extra-desc">Berperan sebagai talent dan aktor dalam program Studio TV, terlibat dalam produksi televisi mulai dari persiapan, pengambilan gambar, hingga penayangan siaran.</p>
      <div class="extra-btn-wrap"><span class="extra-btn">▶ Lihat Video</span></div>
    </a>
    <a href="https://youtu.be/rSFYc_Fwo3A?si=GYmOUWdrk72uGdaW" target="_blank" rel="noopener noreferrer" class="portfolio-extra-card">
      <div class="extra-icon">🎙️</div>
      <div class="extra-category">Content Production</div>
      <h3 class="extra-title">Podcast</h3>
      <p class="extra-desc">Produksi dan pengelolaan konten podcast, mulai dari perencanaan topik, proses recording, editing audio, hingga publikasi.</p>
      <div class="extra-btn-wrap"><span class="extra-btn">▶ Dengarkan Podcast</span></div>
    </a>
    <a href="https://open.spotify.com/episode/12ZhJj6LKPRJVVMaz5ghaX?si=2619174e849d4503" target="_blank" rel="noopener noreferrer" class="portfolio-extra-card">
      <div class="extra-icon">📻</div>
      <div class="extra-category">Broadcasting</div>
      <h3 class="extra-title">Siaran Radio</h3>
      <p class="extra-desc">Pengalaman dalam produksi dan penyiaran radio, termasuk pengelolaan program audio, teknik siaran, dan komunikasi penyiar.</p>
      <div class="extra-btn-wrap"><span class="extra-btn">▶ Dengar Siaran</span></div>
    </a>
  </div>
</section>

<!-- EDUCATION -->
<section id="education">
  <div style="margin-bottom:56px;" class="reveal">
    <p class="section-label"> Pendidikan</p>
    <h2 class="section-title">Riwayat <em>Pendidikan</em></h2>
    <div class="divider"></div>
  </div>
  <div class="edu-grid">
    <div class="edu-card reveal reveal-delay-1">
      <div class="edu-dot"></div>
      <div>
        <div class="edu-year">2024 – 2027</div>
        <div class="edu-school">Politeknik Elektronika Negeri Surabaya</div>
        <div class="edu-major">Jurusan Multimedia Broadcasting</div>
      </div>
    </div>
    <div class="edu-card reveal reveal-delay-2">
      <div class="edu-dot"></div>
      <div>
        <div class="edu-year">2021 – 2024</div>
        <div class="edu-school">SMK Negeri 1 Surabaya</div>
        <div class="edu-major">Jurusan Multimedia</div>
      </div>
    </div>
    <div class="edu-card reveal reveal-delay-1">
      <div class="edu-dot"></div>
      <div>
        <div class="edu-year">2018 – 2021</div>
        <div class="edu-school">SMP Unggulan Amanatul Ummah</div>
        <div class="edu-major">Sekolah Menengah Pertama</div>
      </div>
    </div>
    <div class="edu-card reveal reveal-delay-2">
      <div class="edu-dot"></div>
      <div>
        <div class="edu-year">2013 – 2018</div>
        <div class="edu-school">SD Bahrul Ulum</div>
        <div class="edu-major">Sekolah Dasar</div>
      </div>
    </div>
  </div>
</section>


<section id="galeri-pribadi" style="padding:100px 60px;background:#F2EDE5;">
<div style="margin-bottom:56px;">
<p class="section-label">Galeri Pribadi</p>
<h2 class="section-title">Momen <em>di Luar Dunia Profesional</em></h2>
<div class="divider"></div>
</div>
<div style="display:grid;grid-template-columns:2fr 1fr 1fr;gap:20px;">
<!-- File public/galeri-gedung.jpg tidak ditemukan; menggunakan public/galeri-gedung.jpeg yang tersedia. -->
<img src="galeri-gedung.jpeg" style="width:100%;height:520px;object-fit:cover;border-radius:24px;" onerror="this.style.display='none'">
<!-- File public/galeri-jeep.jpg tidak ditemukan; menggunakan public/galeri-jeep.jpeg yang tersedia. -->
<img src="galeri-jeep.jpeg" style="width:100%;height:520px;object-fit:cover;border-radius:24px;" onerror="this.style.display='none'">
<!-- File public/galeri-hutan.jpg tidak ditemukan; menggunakan public/galeri-hutan.jpeg yang tersedia. -->
<img src="galeri-hutan.jpeg" style="width:100%;height:520px;object-fit:cover;border-radius:24px;" onerror="this.style.display='none'">
</div>
</section>

<!-- CONTACT -->
<section id="contact">
  <div class="reveal">
    <p class="section-label"> Hubungi Saya</p>
    <h2 class="section-title" style="position:relative;z-index:2;">Mari <em>Berkolaborasi</em></h2>
    <div class="divider" style="margin:0 auto 20px;"></div>
    <p class="contact-sub">Tertarik berkolaborasi atau memiliki proyek yang menarik? Jangan ragu untuk menghubungi saya!</p>
    <div class="contact-links">
      <a href="tel:089505614110" class="contact-chip"> 089505614110</a>
      <a href="mailto:kartikarahmaa4@gmail.com" class="contact-chip"> kartikarahmaa4@gmail.com</a>
      <a href="https://instagram.com/krtkrahma" target="_blank" class="contact-chip"> @krtkrahma</a>
      <a href="#" class="contact-chip"> Jl. Dukuh Menanggal VA-19</a>
    </div>
    <a href="mailto:kartikarahmaa4@gmail.com" class="contact-cta">Say Hello! </a>
  </div>
</section>

<footer>
  <p>© 2025 Kartika Rahma Aulia · Kartika Creative.</p>
  <p style="color:rgba(255,255,255,0.2);font-size:11px;">Multimedia Broadcasting · Surabaya</p>
</footer>

<!-- CV MODAL -->
<div class="cv-modal-overlay" id="cvModal" onclick="handleOverlayClick(event)">
  <div class="cv-modal">
    <div class="cv-modal-header">
      <div class="cv-modal-title">Curriculum Vitae </div>
      <button class="cv-modal-close" onclick="closeCV()">✕</button>
    </div>
    <div class="cv-modal-body">
      <img src="cv.png" alt="CV Kartika Rahma Aulia" onerror="this.style.display='none'">
    </div>
    <div class="cv-modal-footer">
      <a href="cv.png" download="CV-Kartika-Rahma-Aulia.png" class="cv-dl-btn"> Unduh CV</a>
    </div>
  </div>
</div>

<script>
  function openCV() {
    document.getElementById('cvModal').classList.add('active');
    document.body.style.overflow = 'hidden';
  }
  function closeCV() {
    document.getElementById('cvModal').classList.remove('active');
    document.body.style.overflow = '';
  }
  function handleOverlayClick(e) {
    if (e.target === document.getElementById('cvModal')) closeCV();
  }
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeCV(); });

  const cursor = document.getElementById('cursor');
  const ring = document.getElementById('cursorRing');
  let mouseX = 0, mouseY = 0, ringX = 0, ringY = 0;
  document.addEventListener('mousemove', e => {
    mouseX = e.clientX; mouseY = e.clientY;
    cursor.style.transform = `translate(${mouseX-4}px,${mouseY-4}px)`;
  });
  function animateRing() {
    ringX += (mouseX - ringX) * 0.12;
    ringY += (mouseY - ringY) * 0.12;
    ring.style.transform = `translate(${ringX-18}px,${ringY-18}px)`;
    requestAnimationFrame(animateRing);
  }
  animateRing();

  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => { navbar.classList.toggle('scrolled', window.scrollY > 60); });

  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.nav-links a');
  window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(s => { if (window.scrollY >= s.offsetTop - 120) current = s.id; });
    navLinks.forEach(a => { a.classList.toggle('active', a.getAttribute('href') === '#' + current); });
  });

  const reveals = document.querySelectorAll('.reveal');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
  }, { threshold: 0.1 });
  reveals.forEach(r => observer.observe(r));

  const portfolioMoreBtn = document.getElementById('portfolioMoreBtn');
  const portfolioExtraGrid = document.getElementById('portfolioExtraGrid');
  const portfolioExtraLabel = document.getElementById('portfolioExtraLabel');
  if (portfolioMoreBtn && portfolioExtraGrid) {
    portfolioMoreBtn.addEventListener('click', () => {
      if (portfolioExtraLabel) portfolioExtraLabel.classList.add('show');
      portfolioExtraGrid.classList.add('show');
      portfolioExtraGrid.setAttribute('aria-hidden', 'false');
      portfolioMoreBtn.classList.add('hidden');
    });
  }

  const skillObserver = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.querySelectorAll('.skill-bar').forEach(bar => { bar.style.width = bar.dataset.width + '%'; });
      }
    });
  }, { threshold: 0.2 });
  document.querySelectorAll('#skills').forEach(s => skillObserver.observe(s));
</script>
</body>
</html>
