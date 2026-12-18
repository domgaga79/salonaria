<?php
// landing-page-salonaria-express.php
$brand = 'Salonaria Express';
$tagline = 'Gestão inteligente para salão, barbearia e estética';
$description = 'Controle agenda, clientes, serviços, profissionais, produtos, comissões e caixa em um sistema simples, moderno e feito para o dia a dia do seu negócio.';
$whatsapp = '5571993143374';
$mensagemWhatsApp = rawurlencode('Olá, Bacuri Digital! Quero conhecer o Salonaria Express para meu salão/barbearia.');
$linkWhatsApp = "https://wa.me/{$whatsapp}?text={$mensagemWhatsApp}";

$baseUrl = 'https://salonaria.bacuridigital.com';
$ogImage = $baseUrl . '/assets/og-salonaria-express.png';
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($brand) ?> | Sistema para salão, barbearia e estética</title>

  <meta name="description" content="<?= htmlspecialchars($description) ?>">
  <meta name="theme-color" content="#111827">

  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= htmlspecialchars($brand) ?> | Sistema para salão e barbearia">
  <meta property="og:description" content="<?= htmlspecialchars($description) ?>">
  <meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">
  <meta property="og:url" content="<?= htmlspecialchars($baseUrl) ?>">
  <meta property="og:site_name" content="<?= htmlspecialchars($brand) ?>">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars($brand) ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($description) ?>">
  <meta name="twitter:image" content="<?= htmlspecialchars($ogImage) ?>">

  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%23111827'/%3E%3Ctext x='50%25' y='56%25' text-anchor='middle' font-size='34'%3E%E2%9C%82%EF%B8%8F%3C/text%3E%3C/svg%3E">

  <style>
    :root {
      --bg: #070b14;
      --surface: #0f172a;
      --surface-2: #111827;
      --card: rgba(255,255,255,.075);
      --card-2: rgba(255,255,255,.105);
      --text: #f8fafc;
      --muted: #cbd5e1;
      --soft: #94a3b8;
      --line: rgba(255,255,255,.13);
      --pink: #fb3d8c;
      --pink-2: #ff6fb1;
      --gold: #f8c94c;
      --cyan: #37d5ff;
      --green: #34d399;
      --dark: #020617;
      --radius: 24px;
      --shadow: 0 24px 80px rgba(0,0,0,.38);
      --header-h: 78px;
    }

    * {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      margin: 0;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
      color: var(--text);
      background:
        radial-gradient(circle at 12% 10%, rgba(251,61,140,.28), transparent 30%),
        radial-gradient(circle at 86% 14%, rgba(55,213,255,.18), transparent 31%),
        radial-gradient(circle at 55% 85%, rgba(248,201,76,.13), transparent 34%),
        linear-gradient(180deg, #070b14 0%, #0b1020 45%, #090d18 100%);
      overflow-x: hidden;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    img {
      max-width: 100%;
      display: block;
    }

    section {
      scroll-margin-top: calc(var(--header-h) + 28px);
    }

    .container {
      width: min(1160px, calc(100% - 32px));
      margin: 0 auto;
    }

    .site-header {
      position: fixed;
      inset: 0 0 auto 0;
      z-index: 50;
      height: var(--header-h);
      background: rgba(7,11,20,.82);
      backdrop-filter: blur(18px);
      border-bottom: 1px solid var(--line);
    }

    .nav {
      height: var(--header-h);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 18px;
    }

    .brand-link {
      display: flex;
      align-items: center;
      gap: 12px;
      min-width: 0;
    }

    .brand-icon {
      width: 46px;
      height: 46px;
      border-radius: 16px;
      display: grid;
      place-items: center;
      background: linear-gradient(135deg, rgba(251,61,140,.95), rgba(248,201,76,.92));
      box-shadow: 0 14px 36px rgba(251,61,140,.25);
      font-size: 24px;
      flex: 0 0 auto;
    }

    .brand-text {
      line-height: 1.03;
      display: inline-block;
      padding: 2px 0;
      min-width: 0;
    }

    .brand-shine {
      position: relative;
      display: inline-block;
      color: #CCC;
      font-size: 1.12rem;
      letter-spacing: -.03em;
      font-weight: 700;
      overflow: hidden;
      max-width: 100%;
      vertical-align: top;
    }

    .brand-shine::after {
      content: attr(data-text);
      position: absolute;
      inset: 0;
      color: transparent;
      background: linear-gradient(
        110deg,
        transparent 0%,
        transparent 38%,
        rgba(255,255,255,.5) 50%,
        transparent 62%,
        transparent 100%
      );
      background-size: 230% 100%;
      background-position: -140% 0;
      -webkit-background-clip: text;
      background-clip: text;
      animation: brandTextShine 3.8s ease-in-out infinite;
      pointer-events: none;
    }

    @keyframes brandTextShine {
      0%, 42% {
        background-position: -140% 0;
        opacity: 0;
      }

      52% {
        opacity: .95;
      }

      75%, 100% {
        background-position: 140% 0;
        opacity: 0;
      }
    }

    .brand-text span {
      display: block;
      margin-top: 3px;
      color: var(--soft);
      font-size: .78rem;
      font-weight: 600;
      letter-spacing: .01em;
    }

    .menu {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .menu a {
      color: var(--muted);
      font-size: .92rem;
      font-weight: 650;
      padding: 10px 12px;
      border-radius: 999px;
      transition: .2s ease;
    }

    .menu a:hover {
      color: #fff;
      background: rgba(255,255,255,.08);
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      border: 0;
      cursor: pointer;
      border-radius: 999px;
      padding: 13px 18px;
      color: #fff;
      font-weight: 760;
      line-height: 1;
      transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
      white-space: nowrap;
    }

    .btn:hover {
      transform: translateY(-2px);
    }

    .btn-primary {
      position: relative;
      overflow: hidden;
      background: linear-gradient(135deg, var(--pink), #e02f7a 48%, var(--gold));
      box-shadow: 0 16px 38px rgba(251,61,140,.26);
    }

    .btn-primary::after {
      content: "";
      position: absolute;
      inset: -40% auto -40% -55%;
      width: 42%;
      transform: skewX(-18deg);
      background: linear-gradient(100deg, transparent, rgba(255,255,255,.62), transparent);
      animation: ctaShine 3.4s ease-in-out infinite;
      pointer-events: none;
    }

    @keyframes ctaShine {
      0%, 42% { left: -60%; opacity: 0; }
      52% { opacity: .9; }
      72%, 100% { left: 125%; opacity: 0; }
    }

    .btn-secondary {
      background: rgba(255,255,255,.09);
      border: 1px solid var(--line);
      color: #fff;
    }

    .btn-dark {
      background: #020617;
      color: #fff;
      border: 1px solid rgba(255,255,255,.1);
    }

    .menu-toggle {
      display: none;
      width: 44px;
      height: 44px;
      border-radius: 14px;
      border: 1px solid var(--line);
      background: rgba(255,255,255,.08);
      color: #fff;
      font-size: 1.35rem;
      cursor: pointer;
    }

    .hero {
      position: relative;
      padding: calc(var(--header-h) + 76px) 0 74px;
      overflow: hidden;
    }

    .hero::before {
      content: "";
      position: absolute;
      width: 520px;
      height: 520px;
      border-radius: 50%;
      right: -210px;
      top: 120px;
      background: radial-gradient(circle, rgba(251,61,140,.24), transparent 64%);
      pointer-events: none;
    }

    .hero-grid {
      display: grid;
      grid-template-columns: 1.04fr .96fr;
      gap: 46px;
      align-items: center;
    }

    .pill {
      width: fit-content;
      display: inline-flex;
      align-items: center;
      gap: 9px;
      border: 1px solid rgba(255,255,255,.16);
      background: rgba(255,255,255,.08);
      color: #fff;
      border-radius: 999px;
      padding: 9px 13px;
      font-weight: 720;
      font-size: .88rem;
      margin-bottom: 20px;
      box-shadow: 0 10px 34px rgba(0,0,0,.18);
    }

    .hero h1 {
      margin: 0;
      max-width: 760px;
      font-size: clamp(2.45rem, 6vw, 5.7rem);
      line-height: .92;
      letter-spacing: -.025em;
      font-weight: 700;
    }

    .gradient-text {
      background: linear-gradient(135deg, #fff 0%, #ffd5e6 35%, #ff6fb1 63%, #f8c94c 100%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .hero p {
      margin: 22px 0 0;
      max-width: 650px;
      color: var(--muted);
      font-size: clamp(1.02rem, 2vw, 1.23rem);
      line-height: 1.65;
      font-weight: 520;
    }

    .hero-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-top: 30px;
    }

    .hero-metrics {
      display: grid;
      grid-template-columns: repeat(3, minmax(0,1fr));
      gap: 12px;
      margin-top: 34px;
      max-width: 680px;
    }

    .metric {
      padding: 18px;
      border-radius: 22px;
      background: rgba(255,255,255,.075);
      border: 1px solid var(--line);
    }

    .metric strong {
      display: block;
      font-size: 1.45rem;
      font-weight: 700;
      letter-spacing: -.04em;
    }

    .metric span {
      display: block;
      margin-top: 5px;
      color: var(--soft);
      font-size: .86rem;
      line-height: 1.35;
      font-weight: 560;
    }

    .app-card {
      position: relative;
      border-radius: 34px;
      padding: 18px;
      background: linear-gradient(145deg, rgba(255,255,255,.18), rgba(255,255,255,.06));
      border: 1px solid rgba(255,255,255,.18);
      box-shadow: var(--shadow);
    }

    .phone-panel {
      border-radius: 28px;
      background: linear-gradient(180deg, #111827, #030712);
      border: 1px solid rgba(255,255,255,.13);
      padding: 18px;
      overflow: hidden;
    }

    .phone-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      margin-bottom: 18px;
    }

    .status-open {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: #d1fae5;
      background: rgba(52,211,153,.12);
      border: 1px solid rgba(52,211,153,.25);
      border-radius: 999px;
      padding: 8px 10px;
      font-size: .78rem;
      font-weight: 760;
    }

    .dot {
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: var(--green);
      box-shadow: 0 0 0 6px rgba(52,211,153,.14);
    }

    .mini-brand {
      font-weight: 700;
      letter-spacing: -.03em;
    }

    .dashboard-card {
      border-radius: 24px;
      padding: 16px;
      background: rgba(255,255,255,.075);
      border: 1px solid rgba(255,255,255,.12);
      margin-bottom: 12px;
    }

    .dash-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 10px;
    }

    .dash-head strong {
      font-size: 1.2rem;
      font-weight: 780;
    }

    .badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 999px;
      padding: 7px 10px;
      background: rgba(251,61,140,.16);
      color: #ffd2e4;
      font-size: .76rem;
      font-weight: 740;
    }

    .schedule-row {
      display: grid;
      grid-template-columns: 52px 1fr auto;
      gap: 10px;
      align-items: center;
      padding: 11px 0;
      border-top: 1px solid rgba(255,255,255,.08);
    }

    .schedule-row:first-of-type {
      border-top: 0;
    }

    .time {
      color: #fff;
      font-weight: 760;
      font-size: .9rem;
    }

    .client {
      min-width: 0;
    }

    .client strong {
      display: block;
      font-weight: 740;
      font-size: .92rem;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .client span {
      display: block;
      color: var(--soft);
      font-size: .78rem;
      margin-top: 3px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .price {
      color: #fde68a;
      font-weight: 700;
      font-size: .88rem;
    }

    .progress {
      height: 10px;
      border-radius: 999px;
      background: rgba(255,255,255,.1);
      overflow: hidden;
    }

    .progress span {
      display: block;
      height: 100%;
      width: 76%;
      border-radius: inherit;
      background: linear-gradient(90deg, var(--pink), var(--gold));
    }

    .floating-card {
      position: absolute;
      left: -20px;
      bottom: 34px;
      width: 190px;
      border-radius: 22px;
      padding: 14px;
      background: rgba(2,6,23,.88);
      border: 1px solid rgba(255,255,255,.14);
      box-shadow: 0 20px 55px rgba(0,0,0,.34);
      backdrop-filter: blur(14px);
    }

    .floating-card strong {
      display: block;
      font-size: 1.35rem;
      font-weight: 700;
      letter-spacing: -.04em;
      color: #fff;
    }

    .floating-card span {
      display: block;
      margin-top: 4px;
      color: var(--soft);
      font-size: .82rem;
      line-height: 1.35;
    }

    .section {
      padding: 78px 0;
    }

    .section-header {
      max-width: 760px;
      margin-bottom: 30px;
    }

    .section-kicker {
      color: var(--pink-2);
      text-transform: uppercase;
      letter-spacing: .13em;
      font-size: .76rem;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .section h2 {
      margin: 0;
      font-size: clamp(2rem, 4vw, 3.4rem);
      line-height: 1;
      letter-spacing: -.06em;
      font-weight: 700;
    }

    .section-header p {
      margin: 16px 0 0;
      color: var(--muted);
      line-height: 1.65;
      font-size: 1.04rem;
      font-weight: 520;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0,1fr));
      gap: 16px;
    }

    .feature {
      position: relative;
      min-height: 220px;
      padding: 22px;
      border-radius: var(--radius);
      background: var(--card);
      border: 1px solid var(--line);
      box-shadow: 0 14px 42px rgba(0,0,0,.14);
      overflow: hidden;
    }

    .feature::before {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 18% 0%, rgba(251,61,140,.16), transparent 42%);
      pointer-events: none;
    }

    .feature-icon {
      width: 48px;
      height: 48px;
      border-radius: 17px;
      display: grid;
      place-items: center;
      background: rgba(255,255,255,.09);
      border: 1px solid rgba(255,255,255,.13);
      font-size: 1.45rem;
      margin-bottom: 18px;
      position: relative;
      z-index: 1;
    }

    .feature h3 {
      position: relative;
      z-index: 1;
      margin: 0;
      font-size: 1.1rem;
      font-weight: 700;
      letter-spacing: -.03em;
    }

    .feature p {
      position: relative;
      z-index: 1;
      margin: 10px 0 0;
      color: var(--muted);
      line-height: 1.55;
      font-size: .95rem;
      font-weight: 500;
    }

    .split {
      display: grid;
      grid-template-columns: .92fr 1.08fr;
      gap: 24px;
      align-items: stretch;
    }

    .panel {
      border-radius: 30px;
      background: var(--card);
      border: 1px solid var(--line);
      padding: 28px;
      box-shadow: 0 18px 60px rgba(0,0,0,.16);
    }

    .panel h3 {
      margin: 0;
      font-size: 1.45rem;
      line-height: 1.1;
      letter-spacing: -.04em;
      font-weight: 700;
    }

    .panel p {
      margin: 14px 0 0;
      color: var(--muted);
      line-height: 1.65;
      font-weight: 520;
    }

    .check-list {
      display: grid;
      gap: 12px;
      margin-top: 20px;
    }

    .check {
      display: flex;
      gap: 12px;
      align-items: flex-start;
      color: var(--muted);
      line-height: 1.45;
      font-weight: 560;
    }

    .check i {
      width: 24px;
      height: 24px;
      border-radius: 50%;
      flex: 0 0 auto;
      display: grid;
      place-items: center;
      font-style: normal;
      background: rgba(52,211,153,.13);
      color: #86efac;
      font-weight: 700;
      font-size: .82rem;
      margin-top: 1px;
    }

    .workflow {
      display: grid;
      gap: 12px;
    }

    .step {
      display: grid;
      grid-template-columns: 42px 1fr;
      gap: 14px;
      padding: 16px;
      border-radius: 22px;
      background: rgba(255,255,255,.07);
      border: 1px solid rgba(255,255,255,.1);
    }

    .step-number {
      width: 42px;
      height: 42px;
      border-radius: 16px;
      display: grid;
      place-items: center;
      background: linear-gradient(135deg, var(--pink), var(--gold));
      color: #fff;
      font-weight: 700;
    }

    .step strong {
      display: block;
      font-weight: 700;
      letter-spacing: -.02em;
      margin-bottom: 5px;
    }

    .step span {
      display: block;
      color: var(--muted);
      line-height: 1.45;
      font-weight: 520;
      font-size: .95rem;
    }

    .audience-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0,1fr));
      gap: 14px;
    }

    .audience {
      padding: 20px;
      min-height: 160px;
      border-radius: 24px;
      background: rgba(255,255,255,.075);
      border: 1px solid var(--line);
    }

    .audience b {
      display: block;
      font-size: 1rem;
      font-weight: 700;
      letter-spacing: -.02em;
      margin-top: 12px;
    }

    .audience span {
      display: block;
      margin-top: 8px;
      color: var(--muted);
      font-weight: 520;
      line-height: 1.45;
      font-size: .92rem;
    }

    .pricing {
      display: grid;
      grid-template-columns: 1fr 1.1fr 1fr;
      gap: 16px;
      align-items: stretch;
    }

    .price-card {
      position: relative;
      padding: 26px;
      border-radius: 30px;
      background: rgba(255,255,255,.075);
      border: 1px solid var(--line);
      box-shadow: 0 18px 60px rgba(0,0,0,.14);
      overflow: hidden;
    }

    .price-card.featured {
      background:
        radial-gradient(circle at 30% 0%, rgba(251,61,140,.26), transparent 44%),
        rgba(255,255,255,.095);
      border-color: rgba(251,61,140,.35);
      transform: translateY(-12px);
    }

    .plan-tag {
      width: fit-content;
      border-radius: 999px;
      padding: 8px 11px;
      background: rgba(255,255,255,.09);
      border: 1px solid rgba(255,255,255,.12);
      color: #fff;
      font-size: .78rem;
      font-weight: 780;
      margin-bottom: 14px;
    }

    .price-card h3 {
      margin: 0;
      font-size: 1.35rem;
      font-weight: 700;
      letter-spacing: -.04em;
    }

    .price-card .value {
      margin-top: 16px;
      font-size: 2.2rem;
      line-height: 1;
      letter-spacing: -.06em;
      font-weight: 700;
    }

    .price-card .value small {
      font-size: .9rem;
      color: var(--soft);
      font-weight: 650;
      letter-spacing: 0;
    }

    .price-card p {
      margin: 12px 0 0;
      color: var(--muted);
      line-height: 1.55;
      font-weight: 520;
    }

    .plan-list {
      margin: 20px 0 0;
      padding: 0;
      list-style: none;
      display: grid;
      gap: 10px;
    }

    .plan-list li {
      color: var(--muted);
      font-weight: 540;
      display: flex;
      align-items: flex-start;
      gap: 10px;
      line-height: 1.4;
    }

    .plan-list li::before {
      content: "✓";
      color: #86efac;
      font-weight: 700;
    }

    .cta-section {
      padding: 86px 0;
    }

    .cta-box {
      position: relative;
      overflow: hidden;
      border-radius: 36px;
      padding: 42px;
      background:
        radial-gradient(circle at 15% 5%, rgba(251,61,140,.34), transparent 38%),
        radial-gradient(circle at 86% 12%, rgba(248,201,76,.24), transparent 34%),
        linear-gradient(135deg, rgba(255,255,255,.14), rgba(255,255,255,.065));
      border: 1px solid rgba(255,255,255,.17);
      box-shadow: var(--shadow);
      display: grid;
      grid-template-columns: 1fr auto;
      gap: 24px;
      align-items: center;
    }

    .cta-box h2 {
      margin: 0;
      font-size: clamp(2rem, 4vw, 3.3rem);
      line-height: 1;
      letter-spacing: -.06em;
      font-weight: 700;
    }

    .cta-box p {
      margin: 14px 0 0;
      max-width: 680px;
      color: var(--muted);
      line-height: 1.6;
      font-weight: 520;
      font-size: 1.02rem;
    }

    .footer {
      border-top: 1px solid var(--line);
      padding: 26px 0;
      color: var(--soft);
      font-weight: 520;
      font-size: .92rem;
    }

    .footer-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 18px;
      flex-wrap: wrap;
    }

    .footer b {
      color: #fff;
      font-weight: 780;
    }

    .whatsapp-float {
      position: fixed;
      right: 18px;
      bottom: 18px;
      z-index: 45;
      width: 58px;
      height: 58px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      background: #22c55e;
      color: #fff;
      font-size: 1.65rem;
      box-shadow: 0 18px 44px rgba(34,197,94,.35);
      border: 1px solid rgba(255,255,255,.22);
    }

    @media (max-width: 980px) {
      .hero-grid,
      .split,
      .cta-box {
        grid-template-columns: 1fr;
      }

      .hero {
        padding-top: calc(var(--header-h) + 44px);
      }

      .features-grid,
      .pricing {
        grid-template-columns: 1fr 1fr;
      }

      .audience-grid {
        grid-template-columns: 1fr 1fr;
      }

      .price-card.featured {
        transform: none;
      }

      .floating-card {
        left: 16px;
        bottom: 16px;
      }
    }

    @media (max-width: 760px) {
      :root {
        --header-h: 70px;
      }

      .container {
        width: min(100% - 24px, 1160px);
      }

      .brand-link {
        max-width: calc(100% - 60px);
      }

      .brand-icon {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        font-size: 21px;
      }

      .brand-text {
        max-width: 180px;
      }

      .brand-shine {
        font-size: .98rem;
        white-space: nowrap;
      }

      .brand-text span {
        display: none;
      }

      .menu-toggle {
        display: grid;
        place-items: center;
      }

      .menu {
        position: fixed;
        top: var(--header-h);
        left: 12px;
        right: 12px;
        display: none;
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
        padding: 14px;
        border-radius: 22px;
        background: rgba(7,11,20,.96);
        border: 1px solid var(--line);
        box-shadow: 0 24px 70px rgba(0,0,0,.42);
      }

      .menu.is-open {
        display: flex;
      }

      .menu a {
        width: 100%;
        border-radius: 15px;
        padding: 13px 14px;
        background: rgba(255,255,255,.055);
      }

      .nav > .btn-primary {
        display: none;
      }

      .hero {
        padding-bottom: 50px;
      }

      .hero h1 {
        font-size: clamp(2.7rem, 16vw, 4.35rem);
      }

      .hero p {
        font-size: 1rem;
      }

      .hero-actions {
        display: grid;
        grid-template-columns: 1fr;
      }

      .btn {
        width: 100%;
        padding: 14px 16px;
      }

      .hero-metrics {
        grid-template-columns: 1fr;
      }

      .app-card {
        padding: 12px;
        border-radius: 28px;
      }

      .phone-panel {
        border-radius: 24px;
        padding: 14px;
      }

      .floating-card {
        position: static;
        width: 100%;
        margin-top: 12px;
      }

      .section {
        padding: 58px 0;
      }

      .features-grid,
      .pricing,
      .audience-grid {
        grid-template-columns: 1fr;
      }

      .feature {
        min-height: unset;
      }

      .panel,
      .price-card {
        padding: 22px;
      }

      .cta-box {
        padding: 28px;
        border-radius: 28px;
      }

      .whatsapp-float {
        width: 54px;
        height: 54px;
        right: 14px;
        bottom: 14px;
      }
    }
  </style>
</head>

<body>
  <header class="site-header">
    <div class="container nav">
      <a class="brand-link" href="#inicio" aria-label="<?= htmlspecialchars($brand) ?>">
        <div class="brand-icon">✂️</div>
        <div class="brand-text">
          <strong class="brand-shine" data-text="<?= htmlspecialchars($brand) ?>"><?= htmlspecialchars($brand) ?></strong>
          <span>por Bacuri Digital</span>
        </div>
      </a>

      <nav class="menu" id="menu">
        <a href="#funcionalidades">Funcionalidades</a>
        <a href="#gestao">Gestão</a>
        <a href="#publico">Para quem é</a>
        <a href="#planos">Planos</a>
        <!-- <a href="<?= htmlspecialchars($baseUrl) ?>" target="_blank" rel="noopener">Começar agora</a> -->
      </nav>

      <a class="btn btn-primary" href="<?= htmlspecialchars($baseUrl) ?>" target="_blank" rel="noopener">
        Começar agora
      </a>

      <button class="menu-toggle" id="menuToggle" type="button" aria-label="Abrir menu">☰</button>
    </div>
  </header>

  <main>
    <section class="hero" id="inicio">
      <div class="container hero-grid">
        <div>
          <div class="pill">✨ Sistema para salão, barbearia e estética</div>

          <h1>
            Organize seu atendimento, agenda e caixa com o
            <span class="gradient-text">Salonaria Express</span>
          </h1>

          <p>
            Um sistema simples, bonito e direto para controlar agendamentos, clientes,
            serviços, profissionais, produtos, comissões, vendas e fechamento de caixa
            sem complicar a rotina do seu salão.
          </p>

          <div class="hero-actions">
            <a class="btn btn-primary" href="<?= htmlspecialchars($linkWhatsApp) ?>" target="_blank" rel="noopener">
              💬 Quero conhecer
            </a>
            <a class="btn btn-secondary" href="#funcionalidades">
              Ver funcionalidades
            </a>
          </div>

          <div class="hero-metrics">
            <div class="metric">
              <strong>Agenda</strong>
              <span>horários, clientes e profissionais organizados</span>
            </div>
            <div class="metric">
              <strong>Caixa</strong>
              <span>abertura, fechamento e controle financeiro diário</span>
            </div>
            <div class="metric">
              <strong>Gestão</strong>
              <span>serviços, produtos, equipe e relatórios em um só lugar</span>
            </div>
          </div>
        </div>

        <div class="app-card">
          <div class="phone-panel">
            <div class="phone-top">
              <div class="mini-brand">Salonaria</div>
              <div class="status-open"><span class="dot"></span> Caixa aberto</div>
            </div>

            <div class="dashboard-card">
              <div class="dash-head">
                <strong>Agenda de hoje</strong>
                <span class="badge">12 horários</span>
              </div>

              <div class="schedule-row">
                <div class="time">09:00</div>
                <div class="client">
                  <strong>Mariana Souza</strong>
                  <span>Escova + hidratação</span>
                </div>
                <div class="price">R$ 95</div>
              </div>

              <div class="schedule-row">
                <div class="time">10:30</div>
                <div class="client">
                  <strong>Lucas Andrade</strong>
                  <span>Corte masculino</span>
                </div>
                <div class="price">R$ 40</div>
              </div>

              <div class="schedule-row">
                <div class="time">14:00</div>
                <div class="client">
                  <strong>Camila Lima</strong>
                  <span>Manicure + pedicure</span>
                </div>
                <div class="price">R$ 70</div>
              </div>
            </div>

            <div class="dashboard-card">
              <div class="dash-head">
                <strong>Meta do dia</strong>
                <span class="badge">76%</span>
              </div>
              <div class="progress"><span></span></div>
            </div>

            <div class="dashboard-card">
              <div class="dash-head">
                <strong>Resumo do caixa</strong>
                <span class="badge">R$ 1.280,00</span>
              </div>
              <p style="margin:0;color:#cbd5e1;line-height:1.5;font-weight:520;">
                Serviços, produtos e pagamentos acompanhados em tempo real.
              </p>
            </div>
          </div>

          <div class="floating-card">
            <strong>+ controle</strong>
            <span>Menos papel, menos confusão e mais clareza na operação.</span>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="funcionalidades">
      <div class="container">
        <div class="section-header">
          <div class="section-kicker">Funcionalidades</div>
          <h2>Tudo que o salão precisa para funcionar melhor.</h2>
          <p>
            O Salonaria Express reúne as principais rotinas de atendimento e gestão
            em uma interface simples, pensada para usar no computador, tablet ou celular.
          </p>
        </div>

        <div class="features-grid">
          <article class="feature">
            <div class="feature-icon">📅</div>
            <h3>Agenda de atendimentos</h3>
            <p>Controle horários, clientes, serviços e profissionais com uma visão prática do dia.</p>
          </article>

          <article class="feature">
            <div class="feature-icon">💇</div>
            <h3>Serviços cadastrados</h3>
            <p>Cadastre corte, escova, barba, manicure, estética e qualquer serviço com preço definido.</p>
          </article>

          <article class="feature">
            <div class="feature-icon">👥</div>
            <h3>Profissionais e equipe</h3>
            <p>Organize profissionais ativos, funções, atendimentos e produtividade da equipe.</p>
          </article>

          <article class="feature">
            <div class="feature-icon">🧴</div>
            <h3>Produtos e vendas</h3>
            <p>Venda produtos do salão junto com os serviços e acompanhe os valores no caixa.</p>
          </article>

          <article class="feature">
            <div class="feature-icon">💵</div>
            <h3>Abertura e fechamento de caixa</h3>
            <p>Registre entrada, saída, formas de pagamento e fechamento diário com mais segurança.</p>
          </article>

          <article class="feature">
            <div class="feature-icon">📊</div>
            <h3>Relatórios gerenciais</h3>
            <p>Acompanhe faturamento, serviços mais vendidos, profissionais e desempenho do negócio.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="section" id="gestao">
      <div class="container split">
        <div class="panel">
          <div class="section-kicker">Gestão simples</div>
          <h3>Feito para reduzir bagunça no atendimento.</h3>
          <p>
            O sistema ajuda o salão a sair do controle manual, evitando perda de horário,
            esquecimento de cliente, erro no caixa e falta de visão sobre o faturamento.
          </p>

          <div class="check-list">
            <div class="check"><i>✓</i><span>Cadastro de clientes, profissionais, serviços e produtos.</span></div>
            <div class="check"><i>✓</i><span>Controle de caixa aberto com fechamento organizado.</span></div>
            <div class="check"><i>✓</i><span>Interface responsiva para usar também no celular.</span></div>
            <div class="check"><i>✓</i><span>Ideal para salão de beleza, barbearia, esmalteria e estética.</span></div>
          </div>
        </div>

        <div class="panel">
          <div class="section-kicker">Fluxo de uso</div>
          <h3>Do agendamento ao fechamento em poucos passos.</h3>

          <div class="workflow" style="margin-top:20px;">
            <div class="step">
              <div class="step-number">1</div>
              <div>
                <strong>Cadastre sua estrutura</strong>
                <span>Serviços, produtos, profissionais, usuários e dados básicos do negócio.</span>
              </div>
            </div>

            <div class="step">
              <div class="step-number">2</div>
              <div>
                <strong>Registre os atendimentos</strong>
                <span>Agende clientes, selecione profissional, serviço e acompanhe o valor.</span>
              </div>
            </div>

            <div class="step">
              <div class="step-number">3</div>
              <div>
                <strong>Controle o caixa</strong>
                <span>Abra o caixa, registre recebimentos e feche o dia com resumo financeiro.</span>
              </div>
            </div>

            <div class="step">
              <div class="step-number">4</div>
              <div>
                <strong>Acompanhe os resultados</strong>
                <span>Veja relatórios para tomar decisões com mais clareza e profissionalismo.</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="publico">
      <div class="container">
        <div class="section-header">
          <div class="section-kicker">Para quem é</div>
          <h2>Um sistema pensado para negócios de beleza e cuidado.</h2>
          <p>
            O Salonaria Express se adapta a operações pequenas, médias ou em crescimento,
            mantendo a rotina simples para quem atende e para quem administra.
          </p>
        </div>

        <div class="audience-grid">
          <div class="audience">
            <div class="feature-icon">✂️</div>
            <b>Barbearias</b>
            <span>Corte, barba, pacotes, profissionais e controle diário.</span>
          </div>

          <div class="audience">
            <div class="feature-icon">💆</div>
            <b>Salões de beleza</b>
            <span>Agenda, serviços, clientes, produtos e caixa centralizado.</span>
          </div>

          <div class="audience">
            <div class="feature-icon">💅</div>
            <b>Esmalterias</b>
            <span>Atendimentos rápidos, recorrência de clientes e vendas adicionais.</span>
          </div>

          <div class="audience">
            <div class="feature-icon">✨</div>
            <b>Estética</b>
            <span>Procedimentos, pacotes, profissionais e controle de pagamentos.</span>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="planos">
      <div class="container">
        <div class="section-header">
          <div class="section-kicker">Planos</div>
          <h2>Comece com uma estrutura profissional.</h2>
          <p>
            Planos podem ser ajustados conforme a operação do cliente. A proposta comercial
            pode incluir instalação, personalização visual, treinamento e suporte.
          </p>
        </div>

        <div class="pricing">
          <article class="price-card">
            <div class="plan-tag">Essencial</div>
            <h3>Para começar</h3>
            <div class="value">Sob consulta</div>
            <p>Ideal para negócios pequenos que precisam organizar agenda, clientes e caixa.</p>
            <ul class="plan-list">
              <li>Agenda de atendimentos</li>
              <li>Cadastro de clientes</li>
              <li>Serviços e profissionais</li>
              <li>Controle básico de caixa</li>
            </ul>
          </article>

          <article class="price-card featured">
            <div class="plan-tag">Mais indicado</div>
            <h3>Profissional</h3>
            <div class="value">Sob consulta</div>
            <p>Para salão ou barbearia que quer controle completo da operação diária.</p>
            <ul class="plan-list">
              <li>Tudo do plano Essencial</li>
              <li>Produtos e vendas</li>
              <li>Fechamento de caixa</li>
              <li>Relatórios gerenciais</li>
              <li>Personalização com a marca</li>
            </ul>
          </article>

          <article class="price-card">
            <div class="plan-tag">Sob medida</div>
            <h3>Personalizado</h3>
            <div class="value">Projeto</div>
            <p>Para operações que precisam de ajustes específicos, integrações ou novas telas.</p>
            <ul class="plan-list">
              <li>Funcionalidades personalizadas</li>
              <li>Fluxos específicos do negócio</li>
              <li>Landing-page integrada</li>
              <li>Suporte de implantação</li>
            </ul>
          </article>
        </div>
      </div>
    </section>

    <section class="cta-section" id="contato">
      <div class="container">
        <div class="cta-box">
          <div>
            <h2>Seu salão mais organizado, bonito e profissional.</h2>
            <p>
              Fale com a Bacuri Digital e veja como o Salonaria Express pode ajudar seu negócio
              a controlar agenda, equipe, vendas e caixa com mais facilidade.
            </p>
          </div>

          <a class="btn btn-primary" href="<?= htmlspecialchars($linkWhatsApp) ?>" target="_blank" rel="noopener">
            💬 Falar no WhatsApp
          </a>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-row">
      <div><b><?= htmlspecialchars($brand) ?></b> — Sistema para salão, barbearia e estética.</div>
      <div>Desenvolvido por <b>Bacuri Digital</b></div>
    </div>
  </footer>

  <a class="whatsapp-float" href="<?= htmlspecialchars($linkWhatsApp) ?>" target="_blank" rel="noopener" aria-label="Falar no WhatsApp">
    💬
  </a>

  <script>
    const menu = document.getElementById('menu');
    const menuToggle = document.getElementById('menuToggle');

    menuToggle?.addEventListener('click', () => {
      menu.classList.toggle('is-open');
      menuToggle.textContent = menu.classList.contains('is-open') ? '×' : '☰';
    });

    document.querySelectorAll('#menu a').forEach((link) => {
      link.addEventListener('click', () => {
        menu.classList.remove('is-open');
        menuToggle.textContent = '☰';
      });
    });
  </script>
</body>
</html>