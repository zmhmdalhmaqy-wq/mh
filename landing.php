<?php
session_start([
    'cookie_lifetime' => 86400,
    'cookie_secure' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax'
]);

// قراءة حالة تسجيل دخول المستخدم ديناميكياً لتغيير محتويات الهيدر والأزرار
$user_email = $_SERVER['USER_EMAIL'] ?? '';
$logged_in = !empty($user_email);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ZIAD HOST — استضافة سحابية فائقة السرعة لخوادم البوتات ومشاريع بايثون</title>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;750;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

:root {
  --bg: #030307;
  --bg-gradient: radial-gradient(120% 120% at 50% 0%, #08112d 0%, #030408 60%, #020204 100%);
  --bg2: #070913;
  --bg3: #0a0e22;
  --bg4: #010103;
  --accent: #10b981; /* Emerald/Mint Green - Natural, tech-crafted and represents Node/Python state */
  --accent-glow: rgba(16, 185, 129, 0.25);
  --accent2: #3b82f6; /* Electric Blue - High performance */
  --cyan: #34d399;
  --cyan-glow: rgba(52, 211, 153, 0.2);
  --purple: #8b5cf6;
  --green: #10b981;
  --red: #f43f5e;
  --amber: #f59e0b;
  
  --border: rgba(255, 255, 255, 0.05);
  --border2: rgba(255, 255, 255, 0.09);
  --border3: rgba(16, 185, 129, 0.28);
  
  --text: #f8fafc;
  --text2: #94a3b8;
  --text3: #475569;
  --card: rgba(10, 11, 22, 0.65);
  --glow: 0 0 50px rgba(16, 185, 129, 0.04);
  --radius: 16px; /* Soft, natural standard rounded corners preferred by human designers */
}

html {
  scroll-behavior: smooth;
  scroll-padding-top: 80px;
}

body {
  font-family: 'IBM Plex Sans Arabic', 'Plus Jakarta Sans', sans-serif;
  background-color: var(--bg);
  background-image: var(--bg-gradient);
  color: var(--text);
  overflow-x: hidden;
  line-height: 1.6;
}

#bgCanvas {
  position: fixed;
  inset: 0;
  z-index: 0;
  pointer-events: none;
}

.noise {
  position: fixed;
  inset: 0;
  z-index: 0;
  opacity: .018;
  pointer-events: none;
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
}

/* GRADIENT GLOW ORBS */
.glow-orb-1 {
  position: absolute;
  top: -10%;
  left: 15%;
  width: 600px;
  height: 600px;
  background: radial-gradient(circle, rgba(99, 102, 241, 0.16) 0%, transparent 70%);
  filter: blur(100px);
  pointer-events: none;
  z-index: 0;
}
.glow-orb-2 {
  position: absolute;
  top: 40%;
  right: -5%;
  width: 700px;
  height: 700px;
  background: radial-gradient(circle, rgba(16, 185, 129, 0.08) 0%, transparent 70%);
  filter: blur(120px);
  pointer-events: none;
  z-index: 0;
}

/* NAVBAR */
nav {
  position: fixed;
  top: 0;
  width: 100%;
  z-index: 100;
  padding: 0 6%;
  background: rgba(2, 2, 5, 0.65);
  backdrop-filter: blur(28px);
  -webkit-backdrop-filter: blur(28px);
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
  transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), background 0.3s ease;
}

.nav-inner {
  max-width: 1280px;
  margin: 0 auto;
  height: 76px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.logo {
  display: flex;
  align-items: center;
  gap: 12px;
  text-decoration: none;
}

.logo-mark {
  width: 42px;
  height: 42px;
  background: linear-gradient(135deg, var(--accent), var(--accent2));
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.35rem;
  color: #fff;
  font-weight: 900;
  box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
  border: 1px solid rgba(255, 255, 255, 0.15);
  transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.logo:hover .logo-mark {
  transform: rotate(-6deg) scale(1.04);
}

.logo-text {
  font-size: 1.3rem;
  font-weight: 900;
  color: var(--text);
  letter-spacing: .5px;
}

.logo-text span {
  color: var(--accent);
}

.nav-links {
  display: flex;
  align-items: center;
  gap: 12px;
}

.nav-links a.nav-link {
  color: var(--text2);
  text-decoration: none;
  padding: 10px 18px;
  border-radius: 12px;
  font-size: .92rem;
  font-weight: 650;
  transition: all 0.25s ease;
}

.nav-links a.nav-link:hover {
  color: var(--text);
  background: rgba(255, 255, 255, .05);
}

.nav-links .btn-nav {
  background: linear-gradient(135deg, var(--accent2), var(--accent));
  color: #fff;
  text-decoration: none;
  padding: 11px 26px;
  border-radius: 14px;
  font-size: .92rem;
  font-weight: 800;
  border: 1px solid rgba(255, 255, 255, 0.12);
  box-shadow: 0 10px 28px rgba(79, 70, 229, 0.28);
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.nav-links .btn-nav:hover {
  transform: translateY(-2px);
  box-shadow: 0 14px 34px rgba(79, 70, 229, 0.42);
  background: linear-gradient(135deg, var(--accent), var(--accent2));
}

/* HERO */
.hero {
  position: relative;
  min-height: 100vh;
  display: flex;
  align-items: center;
  padding: 130px 6% 90px;
  overflow: hidden;
  z-index: 10;
}

.hero-inner {
  max-width: 1380px; /* Wider human-centric container for dynamic screen usage */
  margin: 0 auto;
  display: grid;
  grid-template-columns: 1.15fr 0.85fr;
  gap: 70px;
  align-items: center;
  width: 100%;
}

.hero-badge {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background: rgba(16, 185, 129, 0.08);
  border: 1px solid rgba(16, 185, 129, 0.15);
  border-radius: 100px;
  padding: 8px 20px;
  font-size: .8rem;
  color: var(--accent);
  margin-bottom: 28px;
  font-weight: 700;
  letter-spacing: 0.3px;
}

.hero-badge span {
  width: 8px;
  height: 8px;
  background: var(--accent);
  border-radius: 50%;
  box-shadow: 0 0 10px var(--accent);
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% {
    opacity: 1;
    transform: scale(1);
  }
  50% {
    opacity: .3;
    transform: scale(1.4);
  }
}

.hero h1 {
  font-size: 4.4rem;
  font-weight: 900;
  line-height: 1.2;
  margin-bottom: 24px;
  letter-spacing: -0.02em;
}

.hero h1 .grad {
  background: linear-gradient(135deg, var(--accent) 0%, var(--accent2) 50%, var(--purple) 100%);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  display: inline-block;
  padding-bottom: 4px;
}

.hero p {
  color: var(--text2);
  font-size: 1.18rem;
  margin-bottom: 40px;
  max-width: 620px;
  line-height: 1.85;
}

.hero-buttons {
  display: flex;
  gap: 16px;
  flex-wrap: wrap;
}

.btn-primary {
  background: linear-gradient(135deg, var(--accent), var(--accent2));
  color: #fff;
  border: 1px solid rgba(255, 255, 255, 0.15);
  padding: 16px 36px;
  border-radius: 14px; /* Natural elegant curved border standard */
  font-weight: 750;
  font-size: 1rem;
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  box-shadow: 0 10px 30px rgba(16, 185, 129, 0.25);
  font-family: inherit;
  display: flex;
  align-items: center;
  gap: 10px;
}

.btn-primary:hover {
  transform: translateY(-3px) scale(1.01);
  box-shadow: 0 16px 40px rgba(16, 185, 129, 0.4);
}

.btn-ghost {
  background: rgba(255, 255, 255, 0.02);
  border: 1px solid var(--border2);
  color: var(--text2);
  padding: 16px 36px;
  border-radius: 14px;
  font-weight: 600;
  font-size: 1rem;
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  font-family: inherit;
  display: flex;
  align-items: center;
  gap: 10px;
}

.btn-ghost:hover {
  border-color: var(--accent);
  color: var(--text);
  background: rgba(16, 185, 129, .06);
  transform: translateY(-2px);
}

.hero-stats {
  display: flex;
  gap: 48px;
  margin-top: 56px;
  padding-top: 48px;
  border-top: 1px solid var(--border);
}

.stat-num {
  font-size: 2.3rem;
  font-weight: 900;
  color: var(--text);
  display: block;
  letter-spacing: -1px;
}

.stat-lbl {
  font-size: .85rem;
  color: var(--text2);
  display: block;
  margin-top: 4px;
  font-weight: 600;
}

/* TERMINAL INTERACTIVE */
.hero-visual {
  position: relative;
}

.terminal {
  background: #020205;
  border: 1px solid var(--border2);
  border-radius: var(--radius);
  overflow: hidden;
  box-shadow: 0 30px 90px rgba(0, 0, 0, 0.75), 0 0 40px rgba(94, 92, 230, 0.1);
  transition: border-color .3s;
}

.terminal:hover {
  border-color: var(--border3);
}

.term-bar {
  background: #080812;
  padding: 16px 20px;
  display: flex;
  align-items: center;
  gap: 8px;
  border-bottom: 1px solid var(--border);
}

.dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
}

.dot.r { background: var(--red); }
.dot.y { background: var(--amber); }
.dot.g { background: var(--green); }

.term-title {
  font-size: .75rem;
  color: var(--text3);
  margin-right: auto;
  font-family: 'JetBrains Mono', monospace;
  font-weight: 500;
}

.term-body {
  padding: 24px;
  font-family: 'JetBrains Mono', 'Courier New', monospace;
  font-size: .82rem;
  line-height: 1.85;
  color: #a8ee76;
}

.term-line {
  display: block;
  min-height: 20px;
  white-space: pre-wrap;
  word-break: break-all;
}

.c-prompt { color: var(--accent2); font-weight: bold; }
.c-cmd { color: var(--cyan); }
.c-out { color: #adc5f7; }
.c-success { color: var(--green); }
.c-err { color: var(--red); }
.c-gray { color: var(--text3); }
.c-yellow { color: var(--amber); }

.term-cursor {
  display: inline-block;
  width: 8px;
  height: 14px;
  background: var(--accent2);
  animation: blink 1s step-end infinite;
  vertical-align: text-bottom;
}

@keyframes blink {
  50% { opacity: 0; }
}

/* FLOATING CARD DECORATIONS */
.float-card {
  position: absolute;
  background: rgba(9, 9, 21, 0.85);
  border: 1px solid var(--border2);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  border-radius: 12px;
  padding: 16px 20px;
  font-size: .78rem;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
  z-index: 20;
}

.float-card.top-right {
  top: -24px;
  left: -32px;
  animation: floatYSlow 6s ease-in-out infinite;
}

.float-card.bot-left {
  bottom: -24px;
  right: -24px;
  animation: floatYFast 5s ease-in-out infinite;
}

@keyframes floatYSlow {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-12px); }
}

@keyframes floatYFast {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(10px); }
}

.fc-dot {
  display: inline-block;
  width: 8px;
  height: 8px;
  border-radius: 50%;
  margin-left: 8px;
}

.fc-green {
  background: var(--green);
  box-shadow: 0 0 10px var(--green);
}

.fc-blue {
  background: var(--accent2);
  box-shadow: 0 0 10px var(--accent2);
}

/* PARTNERS / PLATFORMS */
.partners-section {
  position: relative;
  z-index: 10;
  padding: 40px 5%;
  border-top: 1px solid var(--border);
  border-bottom: 1px solid var(--border);
  background: rgba(8, 8, 18, 0.3);
}

.partners-inner {
  max-width: 1280px;
  margin: 0 auto;
  text-align: center;
}

.partners-title {
  font-size: .78rem;
  font-weight: 700;
  color: var(--text3);
  text-transform: uppercase;
  letter-spacing: 1.5px;
  margin-bottom: 32px;
}

.partners-grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  align-items: center;
  gap: 48px;
}

.partner-logo {
  display: flex;
  align-items: center;
  gap: 10px;
  color: var(--text2);
  font-size: 1.1rem;
  font-weight: 700;
  opacity: .5;
  transition: opacity .3s, transform .3s;
  cursor: default;
}

.partner-logo:hover {
  opacity: .95;
  transform: translateY(-2px);
  color: var(--accent2);
}

.partner-logo i {
  font-size: 1.4rem;
}

/* SECTION SHARED */
section {
  position: relative;
  z-index: 10;
  padding: 110px 5%;
}

.section-inner {
  max-width: 1280px;
  margin: 0 auto;
}

.section-tag {
  display: inline-block;
  background: rgba(94, 92, 230, 0.12);
  border: 1px solid var(--border2);
  color: var(--accent2);
  font-size: .75rem;
  font-weight: 700;
  padding: 5px 16px;
  border-radius: 100px;
  margin-bottom: 20px;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.section-title {
  font-size: 2.8rem;
  font-weight: 800;
  margin-bottom: 18px;
  line-height: 1.25;
}

.section-sub {
  color: var(--text2);
  font-size: 1.1rem;
  max-width: 600px;
  line-height: 1.7;
}

/* PRICING TOGGLE */
.pricing-toggle-wrap {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 20px;
  margin-top: 48px;
  margin-bottom: 24px;
}

.toggle-label {
  font-size: 1rem;
  font-weight: 800;
  color: var(--text2);
  transition: color 0.2s ease;
}

.toggle-label.active {
  color: var(--text);
}

.switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 32px;
}

.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  inset: 0;
  background-color: rgba(99, 102, 241, 0.08);
  border: 1.5px solid var(--border2);
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  border-radius: 100px;
}

.slider:before {
  position: absolute;
  content: "";
  height: 22px;
  width: 22px;
  left: 4px;
  bottom: 3.5px;
  background-color: var(--accent);
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  border-radius: 50%;
  box-shadow: 0 4px 12px rgba(99, 102, 241, 0.5);
}

input:checked + .slider {
  border-color: var(--cyan);
  background-color: rgba(16, 185, 129, 0.08);
}

input:checked + .slider:before {
  transform: translateX(28px);
  background-color: var(--cyan);
  box-shadow: 0 4px 12px rgba(16, 185, 129, 0.5);
}

.pricing-discount {
  background: rgba(16, 185, 129, 0.12);
  border: 1px solid rgba(16, 185, 129, 0.3);
  color: var(--cyan);
  font-size: .78rem;
  font-weight: 900;
  padding: 4px 14px;
  border-radius: 100px;
  letter-spacing: .3px;
}

/* PLANS */
.plans-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 32px;
  margin-top: 56px;
}

.plan-card {
  background: rgba(5, 6, 18, 0.65);
  border: 1px solid rgba(255, 255, 255, 0.04);
  border-radius: 28px;
  padding: 48px 36px;
  transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
  position: relative;
  overflow: hidden;
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4);
}

.plan-card::before {
  content: '';
  position: absolute;
  inset: 0;
  background: radial-gradient(circle at 100% 0%, rgba(99, 102, 241, 0.08) 0%, transparent 60%);
  opacity: 0.3;
  transition: opacity 0.4s ease;
}

.plan-card:hover {
  border-color: rgba(16, 185, 129, 0.4);
  transform: translateY(-8px);
  box-shadow: 0 40px 80px rgba(0, 0, 0, 0.65), 0 0 45px rgba(16, 185, 129, 0.12);
}

.plan-card:hover::before {
  opacity: 1;
}

.plan-card.popular {
  border-color: rgba(16, 185, 129, 0.4);
  box-shadow: 0 0 0 1px rgba(16, 185, 129, 0.3), 0 30px 70px rgba(16, 185, 129, 0.12);
}

.plan-card.popular::before {
  background: radial-gradient(circle at 100% 0%, rgba(16, 185, 129, 0.18) 0%, transparent 65%);
  opacity: 1;
}

.popular-badge {
  position: absolute;
  top: 28px;
  left: 28px;
  background: linear-gradient(135deg, var(--accent), var(--accent2));
  color: #fff;
  font-size: .75rem;
  font-weight: 850;
  padding: 6px 16px;
  border-radius: 100px;
  letter-spacing: .5px;
  box-shadow: 0 6px 14px rgba(16, 185, 129, 0.35);
  border: 1px solid rgba(255, 255, 255, 0.125);
}

.plan-icon {
  width: 60px;
  height: 60px;
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.65rem;
  margin-bottom: 28px;
  border: 1px solid transparent;
}

.icon-basic { background: rgba(59, 130, 246, 0.12); color: var(--accent2); border-color: rgba(59, 130, 246, 0.1); }
.icon-pro { background: rgba(16, 185, 129, 0.12); color: var(--accent); border-color: rgba(16, 185, 129, 0.1); }
.icon-ultra { background: rgba(168, 85, 247, 0.12); color: var(--purple); border-color: rgba(168, 85, 247, 0.1); }

.plan-name {
  font-size: 1.45rem;
  font-weight: 900;
  color: #fff;
  margin-bottom: 12px;
  margin-bottom: 8px;
}

.plan-price-wrap {
  display: flex;
  align-items: baseline;
  margin: 20px 0 6px;
}

.plan-price {
  font-size: 2.8rem;
  font-weight: 900;
  color: var(--text);
  letter-spacing: -1.5px;
  transition: opacity .15s ease;
}

.plan-period {
  font-size: .9rem;
  color: var(--text3);
  font-weight: 600;
  margin-right: 6px;
}

.plan-desc {
  color: var(--text2);
  font-size: .88rem;
  margin-bottom: 28px;
  min-height: 40px;
}

.plan-divider {
  height: 1px;
  background: var(--border);
  margin: 28px 0;
}

.plan-feat {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 14px;
  margin-bottom: 36px;
}

.plan-feat li {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: .9rem;
  color: var(--text2);
}

.plan-feat li i {
  width: 18px;
  text-align: center;
  color: var(--green);
  font-size: .95rem;
}

.plan-feat li.disabled {
  color: var(--text3);
}

.plan-feat li.disabled i {
  color: var(--text3);
}

.plan-btn {
  width: 100%;
  padding: 14px;
  border-radius: 12px;
  font-weight: 800;
  font-size: .95rem;
  cursor: pointer;
  transition: .25s;
  font-family: 'Tajawal', sans-serif;
  border: none;
}

.plan-btn.outline {
  background: rgba(255, 255, 255, 0.01);
  border: 1px solid var(--border2);
  color: var(--text2);
}

.plan-btn.outline:hover {
  border-color: var(--accent2);
  color: var(--text);
  background: rgba(94, 92, 230, .08);
}

.plan-btn.filled {
  background: linear-gradient(135deg, var(--accent), #4543ca);
  color: #fff;
  box-shadow: 0 6px 20px rgba(94, 92, 230, 0.45);
}

.plan-btn.filled:hover {
  transform: translateY(-1px);
  box-shadow: 0 10px 30px rgba(94, 92, 230, 0.6);
}

/* FEATURES GRID (BENTO CARD STYLE) */
.features-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 28px;
  margin-top: 56px;
}

.feat-card {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 32px;
  transition: .3s;
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
}

.feat-card:hover {
  border-color: var(--border2);
  transform: translateY(-4px);
  box-shadow: 0 20px 45px rgba(0, 0, 0, 0.4);
}

.feat-icon {
  width: 48px;
  height: 48px;
  border-radius: 14px;
  background: rgba(94, 92, 230, 0.12);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.25rem;
  color: var(--accent2);
  margin-bottom: 22px;
}

.feat-title {
  font-size: 1.1rem;
  font-weight: 800;
  margin-bottom: 12px;
}

.feat-desc {
  font-size: .88rem;
  color: var(--text2);
  line-height: 1.75;
}

/* HOW IT WORKS */
.steps {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 32px;
  margin-top: 60px;
  position: relative;
}

.steps::before {
  content: '';
  position: absolute;
  top: 28px;
  right: 12%;
  left: 12%;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--border2), var(--border2), transparent);
}

.step {
  text-align: center;
  position: relative;
}

.step-num {
  width: 56px;
  height: 56px;
  border-radius: 50%;
  border: 1px solid var(--border2);
  background: var(--bg3);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.1rem;
  font-weight: 800;
  color: var(--accent2);
  margin: 0 auto 20px;
  position: relative;
  z-index: 1;
  transition: .3s;
}

.step:hover .step-num {
  background: linear-gradient(135deg, var(--accent), var(--purple));
  border-color: transparent;
  color: #fff;
  box-shadow: 0 0 24px rgba(94, 92, 230, 0.6);
  transform: scale(1.05);
}

.step-title {
  font-size: 1.05rem;
  font-weight: 800;
  margin-bottom: 10px;
}

.step-desc {
  font-size: .88rem;
  color: var(--text2);
  line-height: 1.6;
}

/* FAQ ACCORDION */
.faq-wrap {
  max-width: 800px;
  margin: 56px auto 0;
}

.faq-item {
  background: rgba(9, 9, 21, 0.5);
  border: 1px solid var(--border);
  border-radius: 12px;
  margin-bottom: 16px;
  overflow: hidden;
  transition: .25s;
}

.faq-item:hover {
  border-color: var(--border2);
}

.faq-head {
  padding: 20px 24px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  cursor: pointer;
  font-weight: 700;
  font-size: .98rem;
  user-select: none;
}

.faq-icon {
  font-size: .83rem;
  color: var(--text3);
  transition: transform .25s;
}

.faq-body {
  max-height: 0;
  overflow: hidden;
  transition: max-height .25s ease-out, padding .25s ease-out;
  padding: 0 24px;
  color: var(--text2);
  font-size: .88rem;
  border-top: 1px solid transparent;
  line-height: 1.8;
}

.faq-item.active {
  border-color: var(--border2);
  background: rgba(9, 9, 21, 0.85);
}

.faq-item.active .faq-icon {
  transform: rotate(180deg);
  color: var(--accent2);
}

.faq-item.active .faq-body {
  border-top-color: var(--border);
  padding: 20px 24px;
}

/* CTA */
.cta-section {
  padding: 90px 5% 70px;
}

.cta-box {
  background: linear-gradient(135deg, rgba(94, 92, 230, 0.12), rgba(10, 211, 255, 0.08));
  border: 1px solid var(--border2);
  border-radius: 28px;
  padding: 72px 40px;
  text-align: center;
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  position: relative;
  overflow: hidden;
}

.cta-box .glow-spot {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 400px;
  height: 400px;
  background: radial-gradient(circle, rgba(94, 92, 230, 0.15) 0%, transparent 70%);
  filter: blur(50px);
  z-index: 0;
  pointer-events: none;
}

.cta-box h2 {
  font-size: 2.6rem;
  font-weight: 800;
  margin-bottom: 18px;
  position: relative;
  z-index: 1;
}

.cta-box p {
  color: var(--text2);
  margin-bottom: 36px;
  font-size: 1.1rem;
  position: relative;
  z-index: 1;
}

.cta-box .btn-primary {
  margin: 0 auto;
  position: relative;
  z-index: 1;
}

/* FOOTER */
footer {
  background: #020206;
  border-top: 1px solid var(--border);
  padding: 80px 5% 48px;
  position: relative;
  z-index: 10;
}

.footer-inner {
  max-width: 1280px;
  margin: 0 auto;
}

.footer-top {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr;
  gap: 48px;
  margin-bottom: 56px;
}

.footer-brand {
  max-width: 340px;
}

.footer-brand p {
  color: var(--text2);
  font-size: .88rem;
  margin-top: 18px;
  line-height: 1.8;
}

.footer-col h4 {
  font-size: .87rem;
  font-weight: 800;
  color: var(--text);
  margin-bottom: 20px;
  text-transform: uppercase;
  letter-spacing: .5px;
}

.footer-col a {
  display: block;
  color: var(--text2);
  text-decoration: none;
  font-size: .88rem;
  padding: 6px 0;
  transition: .2s;
}

.footer-col a:hover {
  color: var(--accent2);
  transform: translateX(-4px);
}

.footer-bottom {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 32px;
  border-top: 1px solid var(--border);
}

.footer-copy {
  font-size: .83rem;
  color: var(--text3);
}

.footer-social {
  display: flex;
  gap: 12px;
}

.social-btn {
  width: 38px;
  height: 38px;
  border-radius: 9px;
  border: 1px solid var(--border2);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--text3);
  text-decoration: none;
  transition: .25s;
  font-size: .95rem;
}

.social-btn:hover {
  border-color: var(--accent2);
  color: var(--text);
  background: rgba(94, 92, 230, 0.1);
  transform: translateY(-2px);
}

/* RESPONSIVENESS */
@media(max-width: 1024px) {
  .hero-inner {
    grid-template-columns: 1fr;
    gap: 48px;
    text-align: center;
  }
  .hero p {
    margin: 0 auto 36px;
  }
  .hero-buttons {
    justify-content: center;
  }
  .hero-stats {
    justify-content: center;
  }
  .hero-visual {
    max-width: 600px;
    margin: 0 auto;
    width: 100%;
  }
  .plans-grid {
    grid-template-columns: 1fr 1fr;
  }
  .plans-grid > *:last-child {
    grid-column: 1 / -1;
    max-width: 50%;
    margin: 0 auto;
  }
  .features-grid {
    grid-template-columns: 1fr 1fr;
  }
  .steps {
    grid-template-columns: 1fr 1fr;
  }
  .steps::before {
    display: none;
  }
  .footer-top {
    grid-template-columns: 1fr 1fr;
  }
}

@media(max-width: 768px) {
  .hero h1 {
    font-size: 3rem;
  }
  .plans-grid {
    grid-template-columns: 1fr;
  }
  .plans-grid > *:last-child {
    max-width: 100%;
  }
  .features-grid {
    grid-template-columns: 1fr;
  }
  .steps {
    grid-template-columns: 1fr;
  }
  .footer-top {
    grid-template-columns: 1fr;
    gap: 36px;
  }
}

/* Styling of hamburger and slide overlay */
.hamburger-btn {
  display: none;
  flex-direction: column;
  justify-content: space-between;
  width: 28px;
  height: 20px;
  background: transparent;
  border: none;
  cursor: pointer;
  z-index: 110;
  padding: 0;
}
.hamburger-btn span {
  width: 100%;
  height: 2.5px;
  background-color: var(--text);
  border-radius: 4px;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
.hamburger-btn.active span:nth-child(1) {
  transform: translateY(8.5px) rotate(45deg);
}
.hamburger-btn.active span:nth-child(2) {
  opacity: 0;
}
.hamburger-btn.active span:nth-child(3) {
  transform: translateY(-9px) rotate(-45deg);
}

@media(max-width: 768px) {
  .hamburger-btn {
    display: flex;
  }
  .nav-links {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 100vh;
    background: rgba(3, 3, 8, 0.98);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    z-index: 105;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 24px;
    transform: translateY(-100%);
    transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .nav-links.open {
    transform: translateY(0);
  }
  .nav-links a.nav-link {
    display: block !important;
    font-size: 1.3rem !important;
  }
  .nav-links .btn-nav {
    font-size: 1.2rem !important;
    margin-top: 10px;
  }
}
</style>
</head>
<body>

<canvas id="bgCanvas"></canvas>
<div class="noise"></div>
<div class="glow-orb-1"></div>
<div class="glow-orb-2"></div>

<!-- NAVIGATION -->
<nav>
  <div class="nav-inner">
    <a href="/" class="logo">
      <div class="logo-mark"><i class="fas fa-network-wired"></i></div>
      <span class="logo-text">ZIAD <span>HOST</span></span>
    </a>
    <div class="nav-links">
      <a href="#plans" class="nav-link" onclick="toggleMobileNav(true)">الخطط والأسعار</a>
      <a href="#features" class="nav-link" onclick="toggleMobileNav(true)">المميزات</a>
      <a href="#how" class="nav-link" onclick="toggleMobileNav(true)">خطوات التشغيل</a>
      <a href="#faq" class="nav-link" onclick="toggleMobileNav(true)">الأسئلة الشائعة</a>
      <?php if ($logged_in): ?>
        <a href="/dashboard" class="btn-nav"><i class="fas fa-user-circle"></i> لوحة القيادة</a>
      <?php else: ?>
        <a href="/login" class="btn-nav"><i class="fas fa-sign-in-alt"></i> لوحة التحكم</a>
      <?php endif; ?>
    </div>
    <button class="hamburger-btn" id="mobileMenuBtn" onclick="toggleMobileNav()" aria-label="Menu">
      <span></span>
      <span></span>
      <span></span>
    </button>
  </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
  <div class="hero-inner">
    <div class="hero-content">
      <div class="hero-badge"><span></span> منصة استضافة الجيل القادم للمطورين</div>
      <h1>استضافة <span class="grad">بايثون و Node.js</span><br>فائقة السرعة وبميزات خارقة</h1>
      <p>شغّل بوت تليجرام، ديسكورد، أو تطبيقك البرمجي المبني على بايثون (Python) أو نود جي اس (Node.js) على بنية تحتية سحابية مستقلة ومحصنة بالكامل. سرعة شبكة فائقة، ورفع تلقائي وذكاء متناهٍ في فك الضغط وتثبيت الحزم بضغطة زر واحدة!</p>
      <div class="hero-buttons">
        <button class="btn-primary" onclick="location.href='/login'"><i class="fas fa-bolt"></i> أنشئ خادمك مجاناً الآن</button>
        <button class="btn-ghost" onclick="location.href='#plans'"><i class="fas fa-tags"></i> استكشف الأسعار</button>
      </div>
      <div class="hero-stats">
        <div><span class="stat-num">99.99%</span><span class="stat-lbl">وقت تشغيل مستمر</span></div>
        <div><span class="stat-num">+1,200</span><span class="stat-lbl">سيرفر وبوت قيد العمل</span></div>
        <div><span class="stat-num">2ms</span><span class="stat-lbl">زمن استجابة الشبكة</span></div>
      </div>
    </div>
    
    <div class="hero-visual">
      <!-- Status Card Top Light -->
      <div class="float-card top-right">
        <div style="display:flex;align-items:center;gap:10px;color:#f5f5f7;font-size:.85rem;font-weight:700">
          <span class="fc-dot fc-green"></span> خادم البوت: نشط
        </div>
        <div style="color:var(--text2);font-size:.73rem;margin-top:6px;font-family:monospace">CPU: 0.12% | RAM: 142MB</div>
      </div>
      
      <!-- Live Interactive Typewriter Terminal -->
      <div class="terminal">
        <div class="term-bar">
          <div class="dot r"></div><div class="dot y"></div><div class="dot g"></div>
          <span class="term-title">ziad-host — python-bot-deployer</span>
        </div>
        <div class="term-body" id="typewriterTerm">
          <!-- Will be animated dynamically by JavaScript -->
          <span class="term-line c-gray"># نظام التشغيل الذكي للملفات...</span>
          <span class="term-line"><span class="c-prompt">$</span> <span class="c-cmd" id="typingCmd"></span><span class="term-cursor" id="typingCursor"></span></span>
          <div id="termLogs"></div>
        </div>
      </div>
      
      <!-- Status Card Bottom Light -->
      <div class="float-card bot-left">
        <div style="display:flex;align-items:center;gap:10px;color:#f5f5f7;font-size:.85rem;font-weight:700">
          <span class="fc-dot fc-blue"></span> رفع تلقائي
        </div>
        <div style="color:var(--text2);font-size:.73rem;margin-top:6px;font-family:monospace">requirements.txt (مكتشف) ✓</div>
      </div>
    </div>
  </div>
</section>

<!-- POWERED BY / BOT FRAMEWORKS -->
<section class="partners-section">
  <div class="partners-inner">
    <div class="partners-title">ندعم تشغيل كافة مكتبات بيئة بايثون (Python) و نود جي اس (Node.js) البرمجية</div>
    <div class="partners-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
      <div class="partner-logo" style="border-color: rgba(16, 185, 129, 0.25)"><i class="fab fa-python" style="color: #10b981"></i> <span>PyTelegramBotAPI</span></div>
      <div class="partner-logo" style="border-color: rgba(99, 102, 241, 0.25)"><i class="fab fa-node-js" style="color: #6366f1"></i> <span>Telegraf (JS)</span></div>
      <div class="partner-logo" style="border-color: rgba(16, 185, 129, 0.25)"><i class="fab fa-python" style="color: #10b981"></i> <span>AIOGram & Telethon</span></div>
      <div class="partner-logo" style="border-color: rgba(99, 102, 241, 0.25)"><i class="fab fa-node-js" style="color: #6366f1"></i> <span>Discord.js</span></div>
      <div class="partner-logo" style="border-color: rgba(16, 185, 129, 0.25)"><i class="fab fa-python" style="color: #10b981"></i> <span>Flask & FastAPI</span></div>
      <div class="partner-logo" style="border-color: rgba(99, 102, 241, 0.25)"><i class="fab fa-node-js" style="color: #6366f1"></i> <span>Express.js & Nest</span></div>
    </div>
  </div>
</section>

<!-- PRICING / PLANS SECTION -->
<section id="plans">
  <div class="section-inner">
    <div style="text-align:center;margin-bottom:16px">
      <span class="section-tag">باقات مرنة</span>
      <h2 class="section-title">خطط تناسب جميع <span style="color:var(--accent2)">أحجام المشاريع</span></h2>
      <p class="section-sub" style="margin:0 auto">سواء كنت تجرب أفكاراً جديدة، أو تمتلك خوادم ضخمة تدير آلاف المستخدمين، ستجد ميزات استثنائية وبأسعار مدروسة.</p>
    </div>
    
    <div class="pricing-toggle-wrap">
      <span class="toggle-label" id="labelMonthly">شهرياً</span>
      <label class="switch">
        <input type="checkbox" id="pricingToggle" onchange="togglePricing()">
        <span class="slider"></span>
      </label>
      <span class="toggle-label active" id="labelYearly">سنوياً</span>
      <span class="pricing-discount">توفير 20%</span>
    </div>
    
    <div class="plans-grid">
      <!-- Basic Plan -->
      <div class="plan-card">
        <div class="plan-icon icon-basic"><i class="fas fa-box"></i></div>
        <div class="plan-name">الخطة الأساسية</div>
        <div class="plan-desc">مناسبة للطلاب، المطورين المبتدئين، وتجربة الأفكار السريعة.</div>
        <div class="plan-price-wrap">
          <span class="plan-price" id="priceBasic">0$</span>
          <span class="plan-period" id="periodBasic">/ شهرياً</span>
        </div>
        <div class="plan-divider"></div>
        <ul class="plan-feat">
          <li><i class="fas fa-check-circle"></i> 5 خوادم نشطة مستقلة</li>
          <li><i class="fas fa-check-circle"></i> 100 MB مساحة قرص SSD</li>
          <li><i class="fas fa-check-circle"></i> 512 MB ذاكرة RAM لكل خادم</li>
          <li><i class="fas fa-check-circle"></i> معالج 0.5x CPU أساسي</li>
          <li><i class="fas fa-check-circle"></i> محرك بايثون وتثبيت المكتبات</li>
          <li class="disabled"><i class="fas fa-circle-xmark"></i> دعم تليجرام ربط البوت بالـ API</li>
        </ul>
        <button class="plan-btn outline" onclick="location.href='/login'"><i class="fas fa-rocket"></i> ابدأ مجاناً الآن</button>
      </div>
      
      <!-- Pro Plan - Popular -->
      <div class="plan-card popular">
        <span class="popular-badge">باقة المحترفين</span>
        <div class="plan-icon icon-pro"><i class="fas fa-gem"></i></div>
        <div class="plan-name">الخطة الاحترافية</div>
        <div class="plan-desc">الخيار الأمثل لبوتات الخدمة النشطة والمتاجر والسكربتات التجارية المتوسطة.</div>
        <div class="plan-price-wrap">
          <span class="plan-price" id="pricePro">7.99$</span>
          <span class="plan-period" id="periodPro">/ شهرياً</span>
        </div>
        <div class="plan-divider"></div>
        <ul class="plan-feat">
          <li><i class="fas fa-check-circle"></i> 15 خادم نشط منفصل</li>
          <li><i class="fas fa-check-circle"></i> 500 MB مساحة قرص NVMe</li>
          <li><i class="fas fa-check-circle"></i> 2048 MB ذاكرة RAM لكل خادم</li>
          <li><i class="fas fa-check-circle"></i> معالج 1.5x CPU قوي</li>
          <li><i class="fas fa-check-circle"></i> تحكم برابط الـ API وبوت التليجرام</li>
          <li><i class="fas fa-check-circle"></i> دعم تشغيل متواصل 24/7 دون نوم</li>
        </ul>
        <button class="plan-btn filled" onclick="location.href='/login'"><i class="fas fa-cart-shopping"></i> اشترك في الباقة</button>
      </div>
      
      <!-- Ultimate Plan -->
      <div class="plan-card">
        <div class="plan-icon icon-ultra"><i class="fas fa-crown"></i></div>
        <div class="plan-name">الخطة الأسطورية</div>
        <div class="plan-desc">مصممة خصيصاً للخدمات الضخمة التي تتطلب استهلاكاً فائقاً للمعالج والذاكرة.</div>
        <div class="plan-price-wrap">
          <span class="plan-price" id="priceUltimate">19.99$</span>
          <span class="plan-period" id="periodUltimate">/ شهرياً</span>
        </div>
        <div class="plan-divider"></div>
        <ul class="plan-feat">
          <li><i class="fas fa-check-circle"></i> 30 خادم نشط فائق الأداء</li>
          <li><i class="fas fa-check-circle"></i> 2000 MB مساحة SSD فائقة</li>
          <li><i class="fas fa-check-circle"></i> 8192 MB ذاكرة RAM لكل خادم</li>
          <li><i class="fas fa-check-circle"></i> معالج 4.0x CPU خارق للعادة</li>
          <li><i class="fas fa-check-circle"></i> ربط وتزامن تليجرام كلي</li>
          <li><i class="fas fa-check-circle"></i> دعم فني مخصص ذو أولوية عالية</li>
        </ul>
        <button class="plan-btn outline" onclick="location.href='/login'"><i class="fas fa-gem"></i> ابدأ مع الباقة الكبرى</button>
      </div>
    </div>
  </div>
</section>

<!-- CORE FEATURES SECTION -->
<section id="features" style="background: linear-gradient(180deg, transparent, rgba(94, 92, 230, 0.03), transparent);">
  <div class="section-inner">
    <div style="text-align:center;margin-bottom:16px">
      <span class="section-tag">سر الدقة</span>
      <h2 class="section-title">تقنيات وحلول <span style="color:var(--cyan)">لا تدع سيرفرك ينام</span></h2>
      <p class="section-sub" style="margin:0 auto">فكرنا في إحباطات المطورين المعتادة وعالجناها بحلول جذرية ذكية مدمجة تلقائياً.</p>
    </div>
    
    <div class="features-grid">
      <div class="feat-card">
        <div class="feat-icon"><i class="fas fa-rotate"></i></div>
        <div class="feat-title">إعادة التشغيل الذكية</div>
        <div class="feat-desc">نظام مراقبة صحة السيرفرات يفحص خادم بوتك بشكل دوري، وإذا واجه السكربت كراش أو خطأ مفاجئ يعيد تشغيله بالخلفية لضمان عدم توقفه.</div>
      </div>
      <div class="feat-card">
        <div class="feat-icon"><i class="fas fa-cube"></i></div>
        <div class="feat-title">عزل بالكامل (Sandboxing)</div>
        <div class="feat-desc">كل مشروع أو خادم مستخدم يعمل في بيئة معزولة مخصصة بأقصى درجات الأمان وحماية البيانات والملفات الخاصة لمنع أي تداخل خارجي.</div>
      </div>
      <div class="feat-card">
        <div class="feat-icon"><i class="fas fa-wand-magic-sparkles"></i></div>
        <div class="feat-title">مكتشف المكتبات التلقائي</div>
        <div class="feat-desc">بمجرد توفر ملف requirements.txt يستكشف خادمنا المكتبات المطلوبة ويقوم بتثبيتها وتحديثها تلقائياً بالنقرة الواحدة دون أوامر صعبة.</div>
      </div>
      <div class="feat-card">
        <div class="feat-icon"><i class="fas fa-terminal"></i></div>
        <div class="feat-title">دقة سجلات الكونسول</div>
        <div class="feat-desc">استعرض سجلات الإدخال والإخراج وتتبع أخطائك بكل سهولة مع تمييز لوني للأخطاء والتحذيرات بمرونة عالية تشبه الأجهزة الحقيقية.</div>
      </div>
      <div class="feat-card">
        <div class="feat-icon"><i class="fas fa-key"></i></div>
        <div class="feat-title">API والربط مع تليجرام</div>
        <div class="feat-desc">تعد أداة الـ API المتوفرة لكل مستخدم حلاً ممتازاً للتحكم الفوري في السيرفرات، وإطفائها وتشغيلها برمجياً عبر بوت تيليجرام تفاعلي.</div>
      </div>
      <div class="feat-card">
        <div class="feat-icon"><i class="fas fa-folder-tree"></i></div>
        <div class="feat-title">إدارة ملفات متكاملة</div>
        <div class="feat-desc">تعديل حي وفوري داخل المتصفح بأداة تحرير برمجية تدعم تلوين الأكواد، مع فك سريع للملفات المضغوطة ZIP، ومجانية الرفع لكل الامتدادات.</div>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS SECTION -->
<section id="how">
  <div class="section-inner">
    <div style="text-align:center;margin-bottom:16px">
      <span class="section-tag">سرعة البداية</span>
      <h2 class="section-title">ابدأ خادمك خلال <span style="color:var(--accent2)">دقيقتين فقط</span></h2>
      <p class="section-sub" style="margin:0 auto">صممنا لوحة الاستخدام بعناية بالغة لتختصر عليك الوقت والتعقيد.</p>
    </div>
    
    <div class="steps">
      <div class="step">
        <div class="step-num"><i class="fas fa-user-plus"></i></div>
        <div class="step-title">1. حساب آمن</div>
        <div class="step-desc">قم بالتسجيل خلال ثوانٍ عبر البريد الإلكتروني وكلمة المرور دون أي شروط دفع معقدة.</div>
      </div>
      <div class="step">
        <div class="step-num"><i class="fas fa-cubes"></i></div>
        <div class="step-title">2. إنشاء الخادم</div>
        <div class="step-desc">انقر على خادم جديد، حدد الموارد، وأطلق المساحة المخصصة لمشروعك فورياً.</div>
      </div>
      <div class="step">
        <div class="step-num"><i class="fas fa-cloud-arrow-up"></i></div>
        <div class="step-title">3. رفع الملفات</div>
        <div class="step-desc">اسحب ملفاتك أو ملف ZIP مباشرة، ثم قم بفك الضغط بضغطة واحدة من لوحة المدير.</div>
      </div>
      <div class="step">
        <div class="step-num"><i class="fas fa-play"></i></div>
        <div class="step-title">4. الانطلاق والتشغيل</div>
        <div class="step-desc">حدد ملف التشغيل الرئيسي (مثل bot.py) وانقر على تشغيل السيرفر لمتابعة النتائج حية.</div>
      </div>
    </div>
  </div>
</section>

<!-- FREQUENTLY ASKED QUESTIONS -->
<section id="faq">
  <div class="section-inner">
    <div style="text-align:center;margin-bottom:16px">
      <span class="section-tag">الاستفسارات الأكثر تكراراً</span>
      <h2 class="section-title">لديك استفسار؟ <span style="color:var(--cyan)">إليك إجاباتنا</span></h2>
      <p class="section-sub" style="margin:0 auto">نسعى لمشاركة جميع تفاصيل تشغيل خوادم ZIAD HOST لتبني مشروعك بكل وضوح.</p>
    </div>
    
    <div class="faq-wrap">
      <div class="faq-item">
        <div class="faq-head" onclick="toggleFaq(this)">
          <span>ما هي لغات البرمجة المدعومة بالاستضافة؟</span>
          <i class="fas fa-chevron-down faq-icon"></i>
        </div>
        <div class="faq-body">
          نحن نوفر دعماً كاملاً وشاملاً لجميع تطبيقات ومشاريع لغة بايثون برموز تشغيل متعددة، وندعم تثبيت مكاتب بايثون الهامة تلقائياً عبر requirements.txt ومن خلال بيئات معزولة.
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-head" onclick="toggleFaq(this)">
          <span>هل الاستضافة مستمرة ولا تنام مطلقاً؟</span>
          <i class="fas fa-chevron-down faq-icon"></i>
        </div>
        <div class="faq-body">
          نعم! بالنسبة للباقات المدفوعة، تعمل خوادمنا على مدار الـ 24 ساعة بدون انقطاع وتعتمد كلياً على أوعية تشغيل في الخلفية لضمان بقاء السكربت حياً حتى في غيابك عن الموقع.
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-head" onclick="toggleFaq(this)">
          <span>كيف يمكنني ربط خادمي بـ بوت تليجرام للتحكم؟</span>
          <i class="fas fa-chevron-down faq-icon"></i>
        </div>
        <div class="faq-body">
          بمجرد إنشاء خادمك وتوليد مفتاح API الخاص بك من لوحة التحكم، يمكنك استغلال مفاتيح الـ API لتشغيل أو إطفاء سيرفرك برمجياً بطلب ويب قياسي متوافق مع كافة البوتات الخدمية.
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-head" onclick="toggleFaq(this)">
          <span>هل يوجد حد برفع ورفع حجم ملفات ZIP؟</span>
          <i class="fas fa-chevron-down faq-icon"></i>
        </div>
        <div class="faq-body">
          ندعم رفع ملفات وأرشيف ZIP بأحجام واسعة وممتازة كافية لكود بوتك لضمان عدم حدوث بطء في الرفع والاستخراج الفوري بالكامل لملفات المشروع الداخلي.
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA BLOCK -->
<section class="cta-section">
  <div class="section-inner">
    <div class="cta-box">
      <div class="glow-spot"></div>
      <h2>جاهز لأروع وأقوى استضافة؟</h2>
      <p>احصل على أداء لا يضاهى ومستقر لمشاريعك، وبوت يعمل 24/7 دون أي سقوط.</p>
      <button class="btn-primary" style="font-size:1.05rem;padding:18px 44px" onclick="location.href='/login'"><i class="fas fa-bolt"></i> ابدأ خادمك المجاني الآن</button>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-brand">
        <div class="logo">
          <div class="logo-mark"><i class="fas fa-network-wired"></i></div>
          <span class="logo-text">ZIAD <span>HOST</span></span>
        </div>
        <p>منصة سحابية متقدمة لإنشاء وإدارة خوادم البوتات ومشاريع بايثون بأرقى المعايير وأقصى درجات الاستقرار دون نوم.</p>
      </div>
      <div class="footer-col">
        <h4>المنتجات والخطط</h4>
        <a href="#plans">الأسعار والباقات</a>
        <a href="#features">الميزات التقنية</a>
        <a href="#how">كيفية الاستخدام</a>
        <a href="/login">تسجيل الدخول</a>
      </div>
      <div class="footer-col">
        <h4>المطورين</h4>
        <a href="#">توثيق الـ API</a>
        <a href="#">نظام الحماية والأمان</a>
        <a href="#faq">الأسئلة المتكررة</a>
      </div>
      <div class="footer-col">
        <h4>التواصل المجتمعي</h4>
        <a href="https://t.me/" target="_blank"><i class="fab fa-telegram-plane"></i> قناة التيليجرام</a>
        <a href="#"><i class="fas fa-envelope"></i> الدعم بالبريد</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span class="footer-copy">© 2026 ZIAD HOST. جميع الحقوق محفوظة لشركاء منصة زياد هوست.</span>
      <div class="footer-social">
        <a href="#" class="social-btn" title="Telegram"><i class="fab fa-telegram"></i></a>
        <a href="#" class="social-btn" title="GitHub"><i class="fab fa-github"></i></a>
      </div>
    </div>
  </div>
</footer>

<script>
// Ambient Space Particle System
const canvas = document.getElementById('bgCanvas');
const ctx = canvas.getContext('2d');
let W, H, particles = [];

function resize(){
  W = canvas.width = window.innerWidth;
  H = canvas.height = window.innerHeight;
}

function Particle(){
  this.x = Math.random()*W;
  this.y = Math.random()*H;
  this.vx = (Math.random() - 0.5) * 0.22;
  this.vy = (Math.random() - 0.5) * 0.22;
  this.r = Math.random() * 1.5 + 0.5;
  this.a = Math.random() * 0.3 + 0.1;
}

function initParticles(){
  particles = [];
  const count = Math.min(100, Math.floor((W * H) / 14000));
  for(let i=0; i<count; i++) {
    particles.push(new Particle());
  }
}

function drawParticles(){
  ctx.clearRect(0,0,W,H);
  particles.forEach(p=>{
    p.x += p.vx;
    p.y += p.vy;
    if(p.x < 0 || p.x > W) p.vx *= -1;
    if(p.y < 0 || p.y > H) p.vy *= -1;
    ctx.beginPath();
    ctx.arc(p.x, p.y, p.r, 0, Math.PI*2);
    ctx.fillStyle = `rgba(126, 124, 246, ${p.a})`;
    ctx.fill();
  });
  
  // Connection lines
  for(let i=0; i<particles.length; i++){
    for(let j=i+1; j<particles.length; j++){
      const d = Math.hypot(particles[i].x - particles[j].x, particles[i].y - particles[j].y);
      if(d < 110){
        ctx.beginPath();
        ctx.moveTo(particles[i].x, particles[i].y);
        ctx.lineTo(particles[j].x, particles[j].y);
        ctx.strokeStyle = `rgba(94, 92, 230, ${0.07 * (1 - d/110)})`;
        ctx.lineWidth = 0.5;
        ctx.stroke();
      }
    }
  }
  requestAnimationFrame(drawParticles);
}

window.addEventListener('resize', ()=>{
  resize();
  initParticles();
});
resize();
initParticles();
drawParticles();

// Interactive FAQ handler
function toggleFaq(el) {
  const item = el.parentElement;
  const body = item.querySelector('.faq-body');
  const active = item.classList.contains('active');
  
  // Close any active faq items
  document.querySelectorAll('.faq-item').forEach(itm => {
    itm.classList.remove('active');
    itm.querySelector('.faq-body').style.maxHeight = null;
  });
  
  if (!active) {
    item.classList.add('active');
    body.style.maxHeight = body.scrollHeight + "px";
  }
}

// Live Pricing Toggle Animation
let annualMode = true;
function togglePricing(){
  const checked = document.getElementById('pricingToggle').checked;
  annualMode = checked;
  const labelMonthly = document.getElementById('labelMonthly');
  const labelYearly = document.getElementById('labelYearly');
  
  labelMonthly.classList.toggle('active', !checked);
  labelYearly.classList.toggle('active', checked);
  
  // pricing updates (20% discount on yearly compared to monthly)
  const prices = {
    monthly: { basic: "0$", pro: "9.99$", ultimate: "24.99$" },
    yearly: { basic: "0$", pro: "7.99$", ultimate: "19.99$" }
  };
  
  const mode = checked ? 'yearly' : 'monthly';
  
  // Apply changes with smooth opacity pulse
  const targets = [
    { el: document.getElementById('priceBasic'), val: prices[mode].basic },
    { el: document.getElementById('pricePro'), val: prices[mode].pro },
    { el: document.getElementById('priceUltimate'), val: prices[mode].ultimate }
  ];
  
  targets.forEach(t => {
    t.el.style.opacity = 0;
    setTimeout(() => {
      t.el.textContent = t.val;
      t.el.style.opacity = 1;
    }, 150);
  });
  
  const period = checked ? '/ شهرياً (سنوي)' : '/ شهرياً';
  document.getElementById('periodBasic').textContent = period;
  document.getElementById('periodPro').textContent = period;
  document.getElementById('periodUltimate').textContent = period;
}

// Typewriter Shell Deployment Demonstration simulation
const logs = [
  { cmd: "npm install telegraf discord.js dotenv", speed: 50 },
  { out: "added 142 packages, and audited 143 packages in 1.8s", class: "c-gray" },
  { out: "Successfully compiled JavaScript dependencies ✓", class: "c-success" },
  { cmd: "node index.js", speed: 60 },
  { out: "[Node Runtime] - INFO - Telegraf & Discord client initialized successfully.", class: "c-out" },
  { out: "[2026-06-12 15:30:23] - SUCCESS - App listening on private sandboxed port 3000", class: "c-success" },
  { cmd: "pip install telethon requests && python main.py", speed: 55 },
  { out: "Collecting telethon (obtained from requirements.txt)", class: "c-gray" },
  { out: "[Python Runtime] - SUCCESS - Connected successfully to Telegram Cloud API!", class: "c-success" },
  { out: "[2026-06-12 15:30:24] - SUCCESS - ZIAD_HOST hybrid process container active! (PID: 284210)", class: "c-yellow" }
];

let logIdx = 0;
let textIdx = 0;
const typingCmd = document.getElementById('typingCmd');
const termLogs = document.getElementById('termLogs');

function stepTyper(){
  if(logIdx >= logs.length){
    // Reset typing loops to showcase infinite interactivity
    setTimeout(() => {
      termLogs.innerHTML = "";
      typingCmd.innerHTML = "";
      logIdx = 0;
      textIdx = 0;
      stepTyper();
    }, 6000);
    return;
  }
  
  const current = logs[logIdx];
  if(current.cmd !== undefined) {
    if(textIdx < current.cmd.length) {
      typingCmd.innerHTML += current.cmd.charAt(textIdx);
      textIdx++;
      setTimeout(stepTyper, current.speed || 50);
    } else {
      setTimeout(() => {
        // create dynamic prompt response line
        const promptLine = document.createElement('span');
        promptLine.className = 'term-line';
        promptLine.innerHTML = `<span class="c-prompt">$</span> <span class="c-cmd">${current.cmd}</span>`;
        termLogs.appendChild(promptLine);
        typingCmd.innerHTML = "";
        textIdx = 0;
        logIdx++;
        stepTyper();
      }, 700);
    }
  } else if (current.out !== undefined) {
    const outLine = document.createElement('span');
    outLine.className = `term-line ${current.class || ''}`;
    outLine.textContent = current.out;
    termLogs.appendChild(outLine);
    logIdx++;
    setTimeout(stepTyper, 300);
  }
}

// Start simulation on load
setTimeout(stepTyper, 1500);

// Set default switch toggle to checked
document.getElementById('pricingToggle').checked = true;
togglePricing();

function toggleMobileNav(closeOnly = false) {
  const links = document.querySelector('.nav-links');
  const btn = document.querySelector('.hamburger-btn');
  if (closeOnly) {
    if (links) links.classList.remove('open');
    if (btn) btn.classList.remove('active');
  } else {
    if (links) links.classList.toggle('open');
    if (btn) btn.classList.toggle('active');
  }
}
</script>

</body>
</html>
