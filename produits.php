<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ShopZone - Votre Marketplace</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
/* ===== CSS VARIABLES ===== */
:root {
  --primary: #E8590C;
  --primary-hover: #D04A0A;
  --primary-glow: rgba(232, 89, 12, 0.25);
  --primary-light: #FED7AA;
  --accent: #FBBF24;
  --accent-soft: #FDE68A;
  --bg: #FFF7ED;
  --bg-card: #FFFFFF;
  --bg-input: #FFFBF5;
  --bg-secondary: #FFF1E0;
  --text: #1C1917;
  --text-secondary: #78716C;
  --text-muted: #A8A29E;
  --border: #E7E5E4;
  --border-focus: #E8590C;
  --success: #16A34A;
  --danger: #DC2626;
  --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
  --shadow: 0 4px 16px rgba(0,0,0,0.08);
  --shadow-lg: 0 12px 40px rgba(0,0,0,0.12);
  --radius: 14px;
  --radius-sm: 10px;
  --transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

html.dark {
  --primary: #FB923C;
  --primary-hover: #F97316;
  --primary-glow: rgba(251, 146, 60, 0.2);
  --primary-light: #7C2D12;
  --accent: #F59E0B;
  --accent-soft: #92400E;
  --bg: #0C0A09;
  --bg-card: #1C1917;
  --bg-input: #292524;
  --bg-secondary: #1A1412;
  --text: #FAFAF9;
  --text-secondary: #A8A29E;
  --text-muted: #78716C;
  --border: #44403C;
  --border-focus: #FB923C;
  --shadow-sm: 0 1px 2px rgba(0,0,0,0.2);
  --shadow: 0 4px 16px rgba(0,0,0,0.3);
  --shadow-lg: 0 12px 40px rgba(0,0,0,0.4);
}

* { margin: 0; padding: 0; box-sizing: border-box; }

body {
  font-family: 'DM Sans', sans-serif;
  background: var(--bg);
  color: var(--text);
  min-height: 100vh;
  overflow-x: hidden;
}

h1, h2, h3, h4, h5, h6 { font-family: 'Outfit', sans-serif; }

::-webkit-scrollbar { width: 4px; height: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--text-muted); border-radius: 2px; }

/* ===== SCREEN MANAGEMENT ===== */
.screen { display: none; }
.screen.active { display: flex; }

/* ============================================
   AUTH SCREEN STYLES
   ============================================ */
.bg-pattern {
  position: fixed; inset: 0; z-index: 0;
  overflow: hidden; pointer-events: none;
}
.bg-pattern::before {
  content: ''; position: absolute; top: -50%; right: -30%;
  width: 600px; height: 600px;
  background: radial-gradient(circle, var(--primary-glow) 0%, transparent 70%);
  border-radius: 50%; animation: floatOrb 8s ease-in-out infinite;
}
.bg-pattern::after {
  content: ''; position: absolute; bottom: -30%; left: -20%;
  width: 500px; height: 500px;
  background: radial-gradient(circle, rgba(251,191,36,0.12) 0%, transparent 70%);
  border-radius: 50%; animation: floatOrb 10s ease-in-out infinite reverse;
}
@keyframes floatOrb {
  0%, 100% { transform: translate(0, 0) scale(1); }
  33% { transform: translate(30px, -20px) scale(1.05); }
  66% { transform: translate(-20px, 15px) scale(0.95); }
}

#authScreen {
  position: relative; z-index: 1; flex-direction: column;
  align-items: center; justify-content: center;
  padding: 24px 20px; min-height: 100vh;
}

.brand { text-align: center; margin-bottom: 32px; animation: fadeInDown 0.6s ease; }
@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}
.brand-logo { display: inline-flex; align-items: center; gap: 10px; margin-bottom: 10px; }
.brand-icon {
  width: 52px; height: 52px;
  background: linear-gradient(135deg, var(--primary), #F97316);
  border-radius: 16px; display: flex; align-items: center;
  justify-content: center; font-size: 26px; color: white;
  box-shadow: 0 6px 20px var(--primary-glow); transform: rotate(-6deg);
}
.brand-name {
  font-family: 'Outfit', sans-serif; font-size: 36px;
  font-weight: 900; color: var(--text); letter-spacing: -1px;
}
.brand-name span { color: var(--primary); }
.brand-tagline { font-size: 15px; color: var(--text-secondary); font-weight: 500; }

.auth-card {
  width: 100%; max-width: 420px; background: var(--bg-card);
  border-radius: 20px; padding: 32px 28px;
  box-shadow: var(--shadow-lg); border: 1px solid var(--border);
  animation: fadeInUp 0.6s ease 0.15s both;
}
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(24px); }
  to { opacity: 1; transform: translateY(0); }
}

.auth-tabs {
  display: flex; background: var(--bg-input); border-radius: 12px;
  padding: 4px; margin-bottom: 28px; border: 1px solid var(--border);
}
.auth-tab {
  flex: 1; padding: 10px; text-align: center; font-size: 14px;
  font-weight: 600; color: var(--text-muted); border: none;
  background: transparent; border-radius: 10px; cursor: pointer;
  transition: var(--transition); font-family: 'DM Sans', sans-serif;
}
.auth-tab.active { background: var(--bg-card); color: var(--primary); box-shadow: var(--shadow-sm); }
html.dark .auth-tab.active { background: var(--bg); }
.auth-tab:hover:not(.active) { color: var(--text-secondary); }

.form-section { display: none; }
.form-section.active { display: block; }
.form-group { margin-bottom: 20px; }
.form-label { display: block; font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 7px; }
.input-wrapper { position: relative; display: flex; align-items: center; }
.input-icon { position: absolute; left: 14px; color: var(--text-muted); font-size: 16px; pointer-events: none; transition: var(--transition); }
.form-input {
  width: 100%; height: 50px; border: 2px solid var(--border);
  border-radius: 12px; padding: 0 14px 0 44px; font-size: 16px;
  font-family: 'DM Sans', sans-serif; color: var(--text);
  background: var(--bg-input); transition: var(--transition); outline: none;
}
.form-input::placeholder { color: var(--text-muted); }
.form-input:focus { border-color: var(--border-focus); box-shadow: 0 0 0 3px var(--primary-glow); }
.form-input:focus ~ .input-icon,
.form-input:focus + .input-icon { color: var(--primary); }

.input-toggle {
  position: absolute; right: 14px; background: none; border: none;
  color: var(--text-muted); cursor: pointer; font-size: 16px;
  padding: 4px; transition: var(--transition);
}
.input-toggle:hover { color: var(--text-secondary); }

.form-error { font-size: 12px; color: var(--danger); margin-top: 5px; display: none; align-items: center; gap: 4px; }
.form-error.visible { display: flex; }

.form-extras { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
.checkbox-wrapper { display: flex; align-items: center; gap: 8px; cursor: pointer; }
.custom-checkbox {
  width: 20px; height: 20px; border: 2px solid var(--border);
  border-radius: 6px; display: flex; align-items: center;
  justify-content: center; transition: var(--transition);
  flex-shrink: 0; background: var(--bg-input);
}
.custom-checkbox.checked { background: var(--primary); border-color: var(--primary); }
.custom-checkbox i { font-size: 11px; color: white; opacity: 0; transition: var(--transition); }
.custom-checkbox.checked i { opacity: 1; }
.checkbox-label { font-size: 13px; color: var(--text-secondary); user-select: none; }
.forgot-link {
  font-size: 13px; color: var(--primary); font-weight: 600;
  cursor: pointer; border: none; background: none;
  font-family: 'DM Sans', sans-serif; white-space: nowrap;
}
.forgot-link:hover { text-decoration: underline; }

.btn-primary {
  width: 100%; height: 52px; border: none; border-radius: 14px;
  font-size: 16px; font-weight: 700; font-family: 'DM Sans', sans-serif;
  cursor: pointer; transition: var(--transition);
  display: flex; align-items: center; justify-content: center; gap: 8px;
  background: linear-gradient(135deg, var(--primary), #F97316);
  color: white; box-shadow: 0 4px 16px var(--primary-glow);
  position: relative; overflow: hidden;
}
.btn-primary::before {
  content: ''; position: absolute; inset: 0;
  background: linear-gradient(135deg, rgba(255,255,255,0.15), transparent);
  opacity: 0; transition: var(--transition);
}
.btn-primary:hover::before { opacity: 1; }
.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 24px var(--primary-glow); }
.btn-primary:active { transform: translateY(0); }
.btn-primary.loading { pointer-events: none; opacity: 0.85; }
.btn-spinner {
  width: 22px; height: 22px; border: 3px solid rgba(255,255,255,0.3);
  border-top-color: white; border-radius: 50%;
  animation: spin 0.7s linear infinite; display: none;
}
.btn-primary.loading .btn-spinner { display: block; }
.btn-primary.loading .btn-text { display: none; }
@keyframes spin { to { transform: rotate(360deg); } }

.divider { display: flex; align-items: center; gap: 16px; margin: 24px 0; }
.divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }
.divider span { font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }

.social-buttons { display: flex; gap: 12px; }
.btn-social {
  flex: 1; height: 48px; border: 2px solid var(--border);
  border-radius: 12px; background: var(--bg-input); cursor: pointer;
  display: flex; align-items: center; justify-content: center; gap: 8px;
  font-size: 15px; font-weight: 600; font-family: 'DM Sans', sans-serif;
  color: var(--text); transition: var(--transition);
}
.btn-social:hover { border-color: var(--text-muted); transform: translateY(-1px); box-shadow: var(--shadow-sm); }
.btn-social .fa-google { color: #EA4335; }
.btn-social .fa-apple { color: var(--text); font-size: 18px; }
.btn-social .fa-facebook { color: #1877F2; }

.password-strength { display: flex; gap: 4px; margin-top: 8px; }
.strength-bar { flex: 1; height: 4px; border-radius: 2px; background: var(--border); transition: var(--transition); }
.strength-bar.weak { background: var(--danger); }
.strength-bar.medium { background: var(--accent); }
.strength-bar.strong { background: var(--success); }
.strength-text { font-size: 11px; font-weight: 600; margin-top: 4px; }

.auth-footer { text-align: center; margin-top: 24px; animation: fadeInUp 0.6s ease 0.3s both; }
.auth-footer p { font-size: 13px; color: var(--text-muted); }
.auth-footer a { color: var(--primary); font-weight: 600; text-decoration: none; cursor: pointer; }
.auth-footer a:hover { text-decoration: underline; }

/* Welcome screen */
.welcome-screen {
  display: none; position: fixed; inset: 0; z-index: 500;
  background: var(--bg); flex-direction: column; align-items: center;
  justify-content: center; padding: 24px; text-align: center;
}
.welcome-screen.active { display: flex; animation: fadeIn 0.5s ease; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
.welcome-checkmark {
  width: 80px; height: 80px; border-radius: 50%;
  background: linear-gradient(135deg, var(--success), #22C55E);
  display: flex; align-items: center; justify-content: center;
  font-size: 36px; color: white; margin-bottom: 24px;
  box-shadow: 0 8px 30px rgba(22,163,74,0.3);
  animation: scaleIn 0.5s cubic-bezier(0.34,1.56,0.64,1) 0.2s both;
}
@keyframes scaleIn { from { transform: scale(0); } to { transform: scale(1); } }
.welcome-title { font-size: 28px; font-weight: 800; margin-bottom: 8px; animation: fadeInUp 0.5s ease 0.4s both; }
.welcome-text { font-size: 15px; color: var(--text-secondary); margin-bottom: 32px; animation: fadeInUp 0.5s ease 0.5s both; }
.welcome-user { color: var(--primary); font-weight: 700; }

@media (max-width: 480px) {
  .auth-card { padding: 24px 20px; }
  .brand-name { font-size: 30px; }
  .brand-icon { width: 44px; height: 44px; font-size: 22px; }
  .social-buttons { flex-direction: column; }
  .btn-social { height: 44px; }
}

/* ============================================
   HOMEPAGE STYLES
   ============================================ */
#homeScreen { flex-direction: column; min-height: 100vh; padding-bottom: 70px; }

/* HEADER */
.home-header {
  background: linear-gradient(135deg, var(--primary), #F97316);
  position: sticky; top: 0; z-index: 100;
  box-shadow: 0 2px 20px var(--primary-glow);
}
.header-top {
  display: flex; align-items: center; padding: 12px 16px; gap: 10px;
}
.header-logo {
  font-family: 'Outfit', sans-serif; font-weight: 900;
  font-size: 22px; color: white; white-space: nowrap; cursor: pointer;
}
.header-logo span { color: var(--accent-soft); }

.search-box {
  flex: 1; display: flex; align-items: center;
  background: rgba(255,255,255,0.95); border-radius: 50px;
  padding: 0 14px; height: 40px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.search-box input {
  flex: 1; border: none; outline: none; font-size: 16px;
  font-family: 'DM Sans', sans-serif; background: transparent;
  color: #1C1917; min-width: 0;
}
.search-box input::placeholder { color: #A8A29E; }
.search-box button {
  background: none; border: none; color: var(--primary);
  font-size: 16px; cursor: pointer; padding: 4px; flex-shrink: 0;
}

.header-actions { display: flex; gap: 6px; flex-shrink: 0; }
.h-icon-btn {
  position: relative; background: rgba(255,255,255,0.2);
  border: none; color: white; width: 38px; height: 38px;
  border-radius: 50%; display: flex; align-items: center;
  justify-content: center; font-size: 17px; cursor: pointer;
  transition: var(--transition);
}
.h-icon-btn:hover { background: rgba(255,255,255,0.35); }
.h-badge {
  position: absolute; top: -2px; right: -2px;
  background: #EF4444; color: white; font-size: 10px;
  font-weight: 700; min-width: 18px; height: 18px;
  border-radius: 9px; display: flex; align-items: center;
  justify-content: center; padding: 0 4px;
  border: 2px solid var(--primary);
}

/* CATEGORIES PILLS */
.cat-strip {
  display: flex; gap: 6px; padding: 10px 16px 12px;
  overflow-x: auto; -webkit-overflow-scrolling: touch;
  scrollbar-width: none; background: rgba(0,0,0,0.08);
}
.cat-strip::-webkit-scrollbar { display: none; }
.cat-pill {
  white-space: nowrap; padding: 6px 16px; border-radius: 50px;
  font-size: 13px; font-weight: 600; cursor: pointer;
  transition: var(--transition); border: none;
  font-family: 'DM Sans', sans-serif;
  background: rgba(255,255,255,0.25); color: white;
}
.cat-pill:hover, .cat-pill.active {
  background: white; color: var(--primary);
}

/* PROMO BANNER */
.promo-banner {
  margin: 16px; border-radius: 18px; overflow: hidden;
  position: relative; height: 170px;
}
.promo-slide {
  position: absolute; inset: 0; display: flex;
  align-items: center; padding: 24px; opacity: 0;
  transition: opacity 0.6s ease;
}
.promo-slide.active { opacity: 1; }
.promo-slide:nth-child(1) { background: linear-gradient(135deg, #7C3AED, #4F46E5, #2563EB); }
.promo-slide:nth-child(2) { background: linear-gradient(135deg, #059669, #10B981, #34D399); }
.promo-slide:nth-child(3) { background: linear-gradient(135deg, #DC2626, #EF4444, #F97316); }
.promo-content { color: white; z-index: 1; }
.promo-content h2 { font-size: 22px; font-weight: 800; margin-bottom: 4px; text-shadow: 0 2px 8px rgba(0,0,0,0.2); }
.promo-content p { font-size: 13px; opacity: 0.9; margin-bottom: 10px; }
.promo-cta {
  display: inline-block; background: white; color: #1C1917;
  padding: 7px 18px; border-radius: 50px; font-weight: 700;
  font-size: 12px; text-decoration: none; transition: var(--transition);
}
.promo-cta:hover { transform: scale(1.05); }
.promo-deco { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); font-size: 80px; opacity: 0.15; }
.promo-dots {
  position: absolute; bottom: 10px; left: 50%;
  transform: translateX(-50%); display: flex; gap: 6px; z-index: 2;
}
.promo-dot {
  width: 8px; height: 8px; border-radius: 50%;
  background: rgba(255,255,255,0.4); cursor: pointer; transition: var(--transition);
  border: none;
}
.promo-dot.active { background: white; width: 22px; border-radius: 4px; }

/* SECTION HEADERS */
.sec-head {
  display: flex; align-items: center; justify-content: space-between;
  padding: 20px 16px 10px;
}
.sec-title { font-size: 18px; font-weight: 700; color: var(--text); display: flex; align-items: center; gap: 8px; }
.sec-title i { color: var(--primary); }
.sec-link {
  color: var(--primary); font-size: 13px; font-weight: 600;
  cursor: pointer; border: none; background: none;
  font-family: 'DM Sans', sans-serif;
}
.sec-link:hover { text-decoration: underline; }

/* FLASH TIMER */
.flash-timer {
  display: flex; align-items: center; gap: 5px;
  font-size: 12px; color: #EF4444; font-weight: 700;
}
.flash-timer i { animation: pulse 1s infinite; }
@keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: 0.3; } }
.t-box {
  background: #EF4444; color: white; padding: 1px 5px;
  border-radius: 4px; font-size: 11px; font-weight: 700;
  min-width: 22px; text-align: center;
}

/* CATEGORY GRID */
.cat-grid {
  display: grid; grid-template-columns: repeat(4, 1fr);
  gap: 10px; padding: 0 16px 8px;
}
.cat-card {
  background: var(--bg-card); border-radius: var(--radius-sm);
  padding: 14px 6px; text-align: center; cursor: pointer;
  transition: var(--transition); box-shadow: var(--shadow-sm);
  border: 1px solid var(--border);
}
.cat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow); }
.cat-card .c-icon { font-size: 28px; margin-bottom: 5px; display: block; }
.cat-card .c-name { font-size: 11px; font-weight: 600; color: var(--text); }

/* HORIZONTAL SCROLL PRODUCTS */
.h-scroll {
  display: flex; gap: 12px; padding: 0 16px 16px;
  overflow-x: auto; -webkit-overflow-scrolling: touch;
  scrollbar-width: none;
}
.h-scroll::-webkit-scrollbar { display: none; }

/* PRODUCT GRID */
.p-grid {
  display: grid; grid-template-columns: repeat(2, 1fr);
  gap: 12px; padding: 0 16px 16px;
}
@media (min-width: 640px) { .p-grid { grid-template-columns: repeat(3, 1fr); } }
@media (min-width: 900px) { .p-grid { grid-template-columns: repeat(4, 1fr); } }

/* PRODUCT CARD */
.p-card {
  background: var(--bg-card); border-radius: var(--radius);
  overflow: hidden; box-shadow: var(--shadow-sm); cursor: pointer;
  transition: var(--transition); position: relative;
  border: 1px solid var(--border);
}
.h-scroll .p-card { min-width: 156px; max-width: 175px; flex-shrink: 0; }
.p-card:hover { transform: translateY(-3px); box-shadow: var(--shadow); }

.p-img {
  width: 100%; aspect-ratio: 1; background: var(--bg-secondary);
  display: flex; align-items: center; justify-content: center;
  font-size: 48px; position: relative; overflow: hidden;
}
.p-badge {
  position: absolute; top: 8px; left: 8px;
  background: var(--danger); color: white; font-size: 10px;
  font-weight: 700; padding: 2px 7px; border-radius: 4px;
}
.p-badge.new { background: var(--success); }
.p-badge.hot { background: #7C3AED; }

.p-wish {
  position: absolute; top: 8px; right: 8px;
  width: 30px; height: 30px; border-radius: 50%;
  background: rgba(255,255,255,0.9); border: none;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; color: var(--text-muted); font-size: 13px;
  transition: var(--transition); box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
html.dark .p-wish { background: rgba(28,25,23,0.8); }
.p-wish.liked { color: var(--danger); }
.p-wish:hover { transform: scale(1.15); }

.p-info { padding: 10px 12px 12px; }
.p-brand {
  font-size: 10px; font-weight: 700; color: var(--primary);
  text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;
}
.p-name {
  font-size: 13px; font-weight: 500; color: var(--text);
  margin-bottom: 6px; display: -webkit-box;
  -webkit-line-clamp: 2; -webkit-box-orient: vertical;
  overflow: hidden; line-height: 1.3; min-height: 34px;
}
.p-price {
  font-family: 'Outfit', sans-serif; font-size: 16px;
  font-weight: 700; color: var(--text);
}
.p-price .old {
  font-size: 11px; font-weight: 400; color: var(--text-muted);
  text-decoration: line-through; margin-left: 5px;
}
.p-stars { display: flex; align-items: center; gap: 3px; margin-top: 4px; }
.p-stars i { color: #F59E0B; font-size: 10px; }
.p-stars span { font-size: 10px; color: var(--text-muted); }

.p-progress { margin-top: 6px; height: 4px; background: var(--border); border-radius: 2px; overflow: hidden; }
.p-progress-bar {
  height: 100%; border-radius: 2px;
  background: linear-gradient(90deg, var(--primary), var(--danger));
}
.p-stock { font-size: 10px; color: var(--danger); font-weight: 600; margin-top: 2px; }

/* PRODUCT DETAIL MODAL */
.modal-overlay {
  position: fixed; inset: 0; background: rgba(0,0,0,0.6);
  z-index: 300; display: none; align-items: flex-end;
  justify-content: center; backdrop-filter: blur(4px);
}
.modal-overlay.open { display: flex; }
.modal-body {
  background: var(--bg); width: 100%; max-width: 600px;
  max-height: 92vh; border-radius: 20px 20px 0 0;
  overflow-y: auto; animation: slideUp 0.35s ease;
}
@keyframes slideUp {
  from { transform: translateY(100%); }
  to { transform: translateY(0); }
}
.modal-top {
  position: sticky; top: 0; background: var(--bg);
  display: flex; align-items: center; justify-content: space-between;
  padding: 14px 16px; border-bottom: 1px solid var(--border); z-index: 1;
}
.modal-top h3 { font-size: 16px; font-weight: 700; }
.modal-close-btn {
  width: 34px; height: 34px; border-radius: 50%;
  border: none; background: var(--bg-secondary); color: var(--text);
  font-size: 16px; cursor: pointer; display: flex;
  align-items: center; justify-content: center;
  transition: var(--transition);
}
.modal-close-btn:hover { background: var(--border); }

.detail-img {
  width: 100%; aspect-ratio: 1; background: var(--bg-secondary);
  display: flex; align-items: center; justify-content: center;
  font-size: 100px;
}
.detail-body { padding: 20px 16px; }
.detail-brand {
  font-size: 12px; font-weight: 700; color: var(--primary);
  text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;
}
.detail-name { font-size: 20px; font-weight: 700; margin-bottom: 8px; }
.detail-price-row { display: flex; align-items: baseline; gap: 10px; margin-bottom: 12px; }
.detail-price { font-family: 'Outfit', sans-serif; font-size: 28px; font-weight: 800; color: var(--primary); }
.detail-old-price {
  font-size: 16px; color: var(--text-muted);
  text-decoration: line-through; font-weight: 400;
}
.detail-discount {
  background: var(--danger); color: white; font-size: 12px;
  font-weight: 700; padding: 2px 8px; border-radius: 4px;
}
.detail-rating { display: flex; align-items: center; gap: 6px; margin-bottom: 16px; }
.detail-rating .stars { color: #F59E0B; font-size: 14px; }
.detail-rating span { font-size: 13px; color: var(--text-secondary); }

.detail-desc { font-size: 14px; color: var(--text-secondary); line-height: 1.6; margin-bottom: 20px; }

.detail-features { margin-bottom: 20px; }
.detail-features h4 { font-size: 14px; font-weight: 700; margin-bottom: 8px; }
.feat-list { list-style: none; }
.feat-list li {
  font-size: 13px; color: var(--text-secondary);
  padding: 5px 0; display: flex; align-items: center; gap: 8px;
}
.feat-list li i { color: var(--success); font-size: 12px; }

.detail-qty { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
.detail-qty label { font-size: 14px; font-weight: 600; }
.qty-ctrl {
  display: flex; align-items: center; border: 2px solid var(--border);
  border-radius: var(--radius-sm); overflow: hidden;
}
.qty-btn {
  width: 38px; height: 38px; border: none; background: var(--bg-secondary);
  color: var(--text); font-size: 16px; cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  transition: var(--transition);
}
.qty-btn:hover { background: var(--border); }
.qty-val {
  width: 44px; text-align: center; font-size: 16px;
  font-weight: 700; font-family: 'Outfit', sans-serif;
  border: none; background: var(--bg-card); color: var(--text);
  outline: none;
}

.detail-actions { display: flex; gap: 10px; }
.btn-add-cart {
  flex: 1; height: 52px; border: none; border-radius: var(--radius);
  font-size: 15px; font-weight: 700; font-family: 'DM Sans', sans-serif;
  cursor: pointer; display: flex; align-items: center;
  justify-content: center; gap: 8px; transition: var(--transition);
  background: linear-gradient(135deg, var(--primary), #F97316);
  color: white; box-shadow: 0 4px 16px var(--primary-glow);
}
.btn-add-cart:hover { transform: translateY(-2px); box-shadow: 0 6px 24px var(--primary-glow); }
.btn-buy-now {
  height: 52px; padding: 0 24px; border: 2px solid var(--primary);
  border-radius: var(--radius); font-size: 15px; font-weight: 700;
  font-family: 'DM Sans', sans-serif; cursor: pointer;
  background: transparent; color: var(--primary);
  transition: var(--transition);
}
.btn-buy-now:hover { background: var(--primary-glow); }

/* CART DRAWER */
.cart-overlay {
  position: fixed; inset: 0; background: rgba(0,0,0,0.5);
  z-index: 400; display: none; backdrop-filter: blur(3px);
}
.cart-overlay.open { display: block; }
.cart-drawer {
  position: fixed; top: 0; right: 0; bottom: 0;
  width: 92%; max-width: 400px; background: var(--bg);
  z-index: 401; transform: translateX(100%);
  transition: transform 0.35s ease; display: flex;
  flex-direction: column; box-shadow: -4px 0 30px rgba(0,0,0,0.2);
}
.cart-drawer.open { transform: translateX(0); }
.cart-header {
  display: flex; align-items: center; justify-content: space-between;
  padding: 16px; border-bottom: 1px solid var(--border);
}
.cart-header h3 { font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 8px; }
.cart-count-badge {
  background: var(--primary); color: white; font-size: 12px;
  font-weight: 700; padding: 1px 8px; border-radius: 50px;
}
.cart-items { flex: 1; overflow-y: auto; padding: 12px 16px; }

.cart-empty {
  display: flex; flex-direction: column; align-items: center;
  justify-content: center; height: 100%; text-align: center; padding: 20px;
}
.cart-empty i { font-size: 60px; color: var(--text-muted); margin-bottom: 16px; opacity: 0.4; }
.cart-empty h4 { font-size: 18px; font-weight: 700; margin-bottom: 6px; }
.cart-empty p { font-size: 13px; color: var(--text-muted); }

.cart-item {
  display: flex; gap: 12px; padding: 12px 0;
  border-bottom: 1px solid var(--border);
}
.cart-item-img {
  width: 72px; height: 72px; border-radius: var(--radius-sm);
  background: var(--bg-secondary); display: flex; align-items: center;
  justify-content: center; font-size: 32px; flex-shrink: 0;
}
.cart-item-info { flex: 1; min-width: 0; }
.cart-item-name {
  font-size: 13px; font-weight: 600; margin-bottom: 2px;
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.cart-item-brand { font-size: 11px; color: var(--text-muted); margin-bottom: 6px; }
.cart-item-bottom { display: flex; align-items: center; justify-content: space-between; }
.cart-item-price { font-family: 'Outfit', sans-serif; font-size: 15px; font-weight: 700; color: var(--primary); }
.cart-item-qty { display: flex; align-items: center; gap: 0; border: 1px solid var(--border); border-radius: 8px; overflow: hidden; }
.ciq-btn {
  width: 28px; height: 28px; border: none; background: var(--bg-secondary);
  color: var(--text); font-size: 13px; cursor: pointer;
  display: flex; align-items: center; justify-content: center;
}
.ciq-btn:hover { background: var(--border); }
.ciq-btn.del { color: var(--danger); }
.ciq-val {
  width: 30px; text-align: center; font-size: 13px;
  font-weight: 700; font-family: 'Outfit', sans-serif;
  background: var(--bg-card); color: var(--text);
}

.cart-footer { padding: 16px; border-top: 1px solid var(--border); }
.cart-subtotal {
  display: flex; justify-content: space-between;
  font-size: 14px; margin-bottom: 4px;
}
.cart-subtotal .label { color: var(--text-secondary); }
.cart-subtotal .val { font-weight: 700; }
.cart-total {
  display: flex; justify-content: space-between; font-size: 18px;
  font-weight: 700; margin: 8px 0 16px; padding-top: 8px;
  border-top: 1px solid var(--border);
}
.cart-total .val { color: var(--primary); font-family: 'Outfit', sans-serif; }
.btn-checkout {
  width: 100%; height: 50px; border: none; border-radius: var(--radius);
  font-size: 15px; font-weight: 700; font-family: 'DM Sans', sans-serif;
  cursor: pointer; display: flex; align-items: center;
  justify-content: center; gap: 8px; transition: var(--transition);
  background: linear-gradient(135deg, var(--primary), #F97316);
  color: white; box-shadow: 0 4px 16px var(--primary-glow);
}
.btn-checkout:hover { transform: translateY(-1px); }

/* BOTTOM NAV */
.bottom-nav {
  position: fixed; bottom: 0; left: 0; right: 0;
  background: var(--bg-card); border-top: 1px solid var(--border);
  display: flex; z-index: 200; box-shadow: 0 -2px 12px rgba(0,0,0,0.06);
  padding-bottom: env(safe-area-inset-bottom, 0);
}
html.dark .bottom-nav { box-shadow: 0 -2px 12px rgba(0,0,0,0.3); }
.nav-item {
  flex: 1; display: flex; flex-direction: column; align-items: center;
  justify-content: center; padding: 8px 0; gap: 2px;
  cursor: pointer; border: none; background: none;
  color: var(--text-muted); transition: var(--transition);
  font-family: 'DM Sans', sans-serif; position: relative;
}
.nav-item.active { color: var(--primary); }
.nav-item i { font-size: 20px; }
.nav-item span { font-size: 10px; font-weight: 600; }
.nav-item .nav-badge {
  position: absolute; top: 4px; right: calc(50% - 18px);
  background: var(--danger); color: white; font-size: 9px;
  font-weight: 700; min-width: 16px; height: 16px;
  border-radius: 8px; display: flex; align-items: center;
  justify-content: center; padding: 0 3px;
}

/* TOAST */
.toast-container {
  position: fixed; top: 20px; left: 50%;
  transform: translateX(-50%); z-index: 999; pointer-events: none;
}
.toast {
  background: var(--bg-card); border: 1px solid var(--border);
  border-radius: 14px; padding: 14px 20px; box-shadow: var(--shadow-lg);
  display: flex; align-items: center; gap: 10px; font-size: 14px;
  font-weight: 600; color: var(--text); animation: toastIn 0.4s ease;
  pointer-events: auto; min-width: 260px; max-width: 90vw; margin-bottom: 8px;
}
.toast.success .toast-icon { color: var(--success); }
.toast.error .toast-icon { color: var(--danger); }
.toast-icon { font-size: 18px; }
@keyframes toastIn { from { opacity: 0; transform: translateY(-16px); } to { opacity: 1; transform: translateY(0); } }
@keyframes toastOut { from { opacity: 1; } to { opacity: 0; transform: translateY(-16px); } }

/* ADD TO CART ANIMATION */
@keyframes cartBounce {
  0% { transform: scale(1); }
  30% { transform: scale(1.35); }
  60% { transform: scale(0.9); }
  100% { transform: scale(1); }
}
.cart-bounce { animation: cartBounce 0.4s ease; }

/* SHAKE */
@keyframes shake { 0%,100%{transform:translateX(0)} 20%{transform:translateX(-8px)} 40%{transform:translateX(8px)} 60%{transform:translateX(-5px)} 80%{transform:translateX(5px)} }

/* LOADING SKELETON */
.skeleton {
  background: linear-gradient(90deg, var(--bg-secondary) 25%, var(--border) 50%, var(--bg-secondary) 75%);
  background-size: 200% 100%;
  animation: shimmer 1.5s infinite;
  border-radius: var(--radius-sm);
}
@keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
</style>
</head>
<body>

<div class="bg-pattern" id="bgPattern"></div>
<div class="toast-container" id="toastContainer"></div>

<!-- ========== AUTH SCREEN ========== -->
<div class="screen active" id="authScreen">
  <div class="brand">
    <div class="brand-logo">
      <div class="brand-icon"><i class="fas fa-bag-shopping"></i></div>
      <div class="brand-name">Shop<span>Zone</span></div>
    </div>
    <p class="brand-tagline">Votre marketplace de confiance</p>
  </div>
  <div class="auth-card">
    <div class="auth-tabs">
      <button class="auth-tab active" data-tab="login" onclick="switchTab('login')"><i class="fas fa-right-to-bracket"></i>&nbsp; Connexion</button>
      <button class="auth-tab" data-tab="register" onclick="switchTab('register')"><i class="fas fa-user-plus"></i>&nbsp; Inscription</button>
    </div>
    <!-- LOGIN -->
    <div class="form-section active" id="loginForm">
      <div class="form-group"><label class="form-label">Adresse e-mail</label><div class="input-wrapper"><i class="fas fa-envelope input-icon"></i><input type="email" class="form-input" id="loginEmail" placeholder="votre@email.com" autocomplete="email"></div><div class="form-error" id="loginEmailError"><i class="fas fa-circle-exclamation"></i> <span></span></div></div>
      <div class="form-group"><label class="form-label">Mot de passe</label><div class="input-wrapper"><i class="fas fa-lock input-icon"></i><input type="password" class="form-input" id="loginPassword" placeholder="Entrez votre mot de passe" autocomplete="current-password"><button class="input-toggle" onclick="togglePassword('loginPassword', this)" type="button" aria-label="Afficher le mot de passe"><i class="fas fa-eye"></i></button></div><div class="form-error" id="loginPasswordError"><i class="fas fa-circle-exclamation"></i> <span></span></div></div>
      <div class="form-extras"><div class="checkbox-wrapper" onclick="toggleCheckbox(this)"><div class="custom-checkbox"><i class="fas fa-check"></i></div><span class="checkbox-label">Se souvenir de moi</span></div><button class="forgot-link" onclick="showToast('Un e-mail de réinitialisation vous a été envoyé !', 'success')">Mot de passe oublié ?</button></div>
      <button class="btn-primary" id="loginBtn" onclick="handleLogin()"><div class="btn-spinner"></div><span class="btn-text"><i class="fas fa-right-to-bracket"></i> Se connecter</span></button>
      <div class="divider"><span>ou continuer avec</span></div>
      <div class="social-buttons"><button class="btn-social" onclick="showToast('Connexion Google bientôt disponible', 'success')"><i class="fab fa-google"></i> Google</button><button class="btn-social" onclick="showToast('Connexion Facebook bientôt disponible', 'success')"><i class="fab fa-facebook"></i> Facebook</button><button class="btn-social" onclick="showToast('Connexion Apple bientôt disponible', 'success')"><i class="fab fa-apple"></i> Apple</button></div>
    </div>
    <!-- REGISTER -->
    <div class="form-section" id="registerForm">
      <div class="form-group"><label class="form-label">Nom complet</label><div class="input-wrapper"><i class="fas fa-user input-icon"></i><input type="text" class="form-input" id="regName" placeholder="Jean Dupont" autocomplete="name"></div><div class="form-error" id="regNameError"><i class="fas fa-circle-exclamation"></i> <span></span></div></div>
      <div class="form-group"><label class="form-label">Adresse e-mail</label><div class="input-wrapper"><i class="fas fa-envelope input-icon"></i><input type="email" class="form-input" id="regEmail" placeholder="votre@email.com" autocomplete="email"></div><div class="form-error" id="regEmailError"><i class="fas fa-circle-exclamation"></i> <span></span></div></div>
      <div class="form-group"><label class="form-label">Numéro de téléphone</label><div class="input-wrapper"><i class="fas fa-phone input-icon"></i><input type="tel" class="form-input" id="regPhone" placeholder="+243 XXX XXX XXX" autocomplete="tel"></div><div class="form-error" id="regPhoneError"><i class="fas fa-circle-exclamation"></i> <span></span></div></div>
      <div class="form-group"><label class="form-label">Mot de passe</label><div class="input-wrapper"><i class="fas fa-lock input-icon"></i><input type="password" class="form-input" id="regPassword" placeholder="Créez un mot de passe sécurisé" autocomplete="new-password" oninput="checkPasswordStrength(this.value)"><button class="input-toggle" onclick="togglePassword('regPassword', this)" type="button" aria-label="Afficher le mot de passe"><i class="fas fa-eye"></i></button></div><div class="password-strength" id="passwordStrength"><div class="strength-bar" id="str1"></div><div class="strength-bar" id="str2"></div><div class="strength-bar" id="str3"></div><div class="strength-bar" id="str4"></div></div><div class="strength-text" id="strengthText"></div><div class="form-error" id="regPasswordError"><i class="fas fa-circle-exclamation"></i> <span></span></div></div>
      <div class="form-group"><label class="form-label">Confirmer le mot de passe</label><div class="input-wrapper"><i class="fas fa-lock input-icon"></i><input type="password" class="form-input" id="regConfirm" placeholder="Confirmez votre mot de passe" autocomplete="new-password"><button class="input-toggle" onclick="togglePassword('regConfirm', this)" type="button" aria-label="Afficher le mot de passe"><i class="fas fa-eye"></i></button></div><div class="form-error" id="regConfirmError"><i class="fas fa-circle-exclamation"></i> <span></span></div></div>
      <div class="form-extras" style="justify-content:flex-start;"><div class="checkbox-wrapper" id="termsCheckbox" onclick="toggleCheckbox(this)"><div class="custom-checkbox"><i class="fas fa-check"></i></div><span class="checkbox-label">J'accepte les <b style="color:var(--primary);cursor:pointer;">conditions d'utilisation</b></span></div></div>
      <button class="btn-primary" id="registerBtn" onclick="handleRegister()"><div class="btn-spinner"></div><span class="btn-text"><i class="fas fa-user-plus"></i> Créer mon compte</span></button>
    </div>
  </div>
  <div class="auth-footer"><p id="footerText">Pas encore de compte ? <a onclick="switchTab('register')">Créer un compte</a></p></div>
</div>

<!-- WELCOME SCREEN -->
<div class="welcome-screen" id="welcomeScreen">
  <div class="welcome-checkmark"><i class="fas fa-check"></i></div>
  <h2 class="welcome-title">Bienvenue ! 🎉</h2>
  <p class="welcome-text">Connexion réussie en tant que <span class="welcome-user" id="welcomeUser"></span></p>
  <p class="welcome-text" style="font-size:13px;color:var(--text-muted);">Redirection vers la boutique...</p>
</div>

<!-- ========== HOME SCREEN ========== -->
<div class="screen" id="homeScreen">

  <!-- HEADER -->
  <header class="home-header">
    <div class="header-top">
      <div class="header-logo">Shop<span>Zone</span></div>
      <div class="search-box">
        <input type="text" placeholder="Rechercher un produit..." id="searchInput" oninput="handleSearch(this.value)">
        <button onclick="handleSearch(document.getElementById('searchInput').value)"><i class="fas fa-search"></i></button>
      </div>
      <div class="header-actions">
        <button class="h-icon-btn" onclick="openCart()" id="cartIconBtn"><i class="fas fa-cart-shopping"></i><span class="h-badge" id="cartBadge" style="display:none;">0</span></button>
      </div>
    </div>
    <div class="cat-strip" id="catStrip"></div>
  </header>

  <!-- MAIN CONTENT -->
  <main id="homeContent">

    <!-- PROMO BANNER -->
    <div class="promo-banner">
      <div class="promo-slide active">
        <div class="promo-content">
          <h2>Méga Soldes 🔥</h2>
          <p>Jusqu'à -70% sur l'électronique</p>
          <span class="promo-cta">Voir les offres</span>
        </div>
        <div class="promo-deco">📱</div>
      </div>
      <div class="promo-slide">
        <div class="promo-content">
          <h2>Livraison Gratuite 🚚</h2>
          <p>Sur toutes les commandes +50 000 FC</p>
          <span class="promo-cta">En profiter</span>
        </div>
        <div class="promo-deco">📦</div>
      </div>
      <div class="promo-slide">
        <div class="promo-content">
          <h2>Flash Mode 👗</h2>
          <p>Nouveautés à prix cassés</p>
          <span class="promo-cta">Découvrir</span>
        </div>
        <div class="promo-deco">🛍️</div>
      </div>
      <div class="promo-dots">
        <button class="promo-dot active" onclick="goToSlide(0)" aria-label="Slide 1"></button>
        <button class="promo-dot" onclick="goToSlide(1)" aria-label="Slide 2"></button>
        <button class="promo-dot" onclick="goToSlide(2)" aria-label="Slide 3"></button>
      </div>
    </div>

    <!-- CATEGORIES -->
    <div class="sec-head">
      <h2 class="sec-title"><i class="fas fa-th-large"></i> Catégories</h2>
    </div>
    <div class="cat-grid" id="catGrid"></div>

    <!-- FLASH DEALS -->
    <div class="sec-head">
      <h2 class="sec-title"><i class="fas fa-bolt"></i> Ventes Flash</h2>
      <div class="flash-timer"><i class="fas fa-clock"></i> <span class="t-box" id="fh">00</span>:<span class="t-box" id="fm">00</span>:<span class="t-box" id="fs">00</span></div>
    </div>
    <div class="h-scroll" id="flashDeals"></div>

    <!-- POPULAR -->
    <div class="sec-head">
      <h2 class="sec-title"><i class="fas fa-fire"></i> Populaires</h2>
      <button class="sec-link" onclick="filterCategory('all')">Voir tout</button>
    </div>
    <div class="p-grid" id="popularGrid"></div>

    <!-- NEW ARRIVALS -->
    <div class="sec-head">
      <h2 class="sec-title"><i class="fas fa-sparkles"></i> Nouveautés</h2>
    </div>
    <div class="h-scroll" id="newArrivals"></div>

    <!-- ALL PRODUCTS -->
    <div class="sec-head">
      <h2 class="sec-title"><i class="fas fa-store"></i> Tous les produits</h2>
    </div>
    <div class="p-grid" id="allProducts"></div>

  </main>

  <!-- BOTTOM NAV -->
  <nav class="bottom-nav">
    <button class="nav-item active" onclick="navTo('home',this)"><i class="fas fa-house"></i><span>Accueil</span></button>
    <button class="nav-item" onclick="navTo('categories',this)"><i class="fas fa-th-large"></i><span>Catégories</span></button>
    <button class="nav-item" onclick="navTo('wishlist',this)"><i class="fas fa-heart"></i><span>Favoris</span><span class="nav-badge" id="wishBadge" style="display:none;">0</span></button>
    <button class="nav-item" onclick="openCart()"><i class="fas fa-cart-shopping"></i><span>Panier</span><span class="nav-badge" id="cartNavBadge" style="display:none;">0</span></button>
    <button class="nav-item" onclick="navTo('profile',this)"><i class="fas fa-user"></i><span>Profil</span></button>
  </nav>
</div>

<!-- PRODUCT DETAIL MODAL -->
<div class="modal-overlay" id="productModal">
  <div class="modal-body">
    <div class="modal-top">
      <h3>Détail du produit</h3>
      <button class="modal-close-btn" onclick="closeModal()"><i class="fas fa-times"></i></button>
    </div>
    <div id="modalContent"></div>
  </div>
</div>

<!-- CART DRAWER -->
<div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>
<div class="cart-drawer" id="cartDrawer">
  <div class="cart-header">
    <h3><i class="fas fa-cart-shopping"></i> Mon Panier <span class="cart-count-badge" id="cartCountBadge">0</span></h3>
    <button class="modal-close-btn" onclick="closeCart()"><i class="fas fa-times"></i></button>
  </div>
  <div class="cart-items" id="cartItems"></div>
  <div class="cart-footer" id="cartFooter" style="display:none;">
    <div class="cart-subtotal"><span class="label">Sous-total</span><span class="val" id="cartSubtotal">0 FC</span></div>
    <div class="cart-subtotal"><span class="label">Livraison</span><span class="val" style="color:var(--success);">Gratuite</span></div>
    <div class="cart-total"><span>Total</span><span class="val" id="cartTotal">0 FC</span></div>
    <button class="btn-checkout" onclick="showToast('Commande en cours de traitement...', 'success'); closeCart();"><i class="fas fa-lock"></i> Passer la commande</button>
  </div>
</div>

<script>
/* ===========================
   DARK MODE
   =========================== */
if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
  document.documentElement.classList.add('dark');
}
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
  document.documentElement.classList.toggle('dark', e.matches);
});

/* ===========================
   DATA
   =========================== */
var usersDB = [{ name: 'Demo User', email: 'demo@shopzone.com', phone: '+243 000 000 000', password: 'Demo1234' }];
var currentUser = null;
var cart = [];
var wishlist = [];

var categories = [
  { id: 'phones', name: 'Téléphones', icon: '📱' },
  { id: 'laptops', name: 'Ordinateurs', icon: '💻' },
  { id: 'fashion', name: 'Mode', icon: '👗' },
  { id: 'beauty', name: 'Beauté', icon: '💄' },
  { id: 'home', name: 'Maison', icon: '🏠' },
  { id: 'sports', name: 'Sports', icon: '⚽' },
  { id: 'gaming', name: 'Gaming', icon: '🎮' },
  { id: 'food', name: 'Alimentation', icon: '🍎' }
];

var products = [
  { id: 1, name: 'Samsung Galaxy S24 Ultra 256GB', brand: 'Samsung', category: 'phones', price: 1850000, oldPrice: 2200000, emoji: '📱', rating: 4.8, reviews: 342, badge: '-16%', flash: true, stock: 70, desc: 'Le Samsung Galaxy S24 Ultra repousse les limites de la technologie mobile avec son écran AMOLED 6.8", son processeur Snapdragon 8 Gen 3, et son appareil photo 200MP.', features: ['Écran Dynamic AMOLED 6.8"', 'Processeur Snapdragon 8 Gen 3', 'Appareil photo 200MP', 'Batterie 5000mAh', 'S Pen intégré'] },
  { id: 2, name: 'iPhone 15 Pro Max 256GB', brand: 'Apple', category: 'phones', price: 2100000, oldPrice: 2500000, emoji: '📲', rating: 4.9, reviews: 528, badge: '-16%', flash: true, stock: 45, desc: 'L\'iPhone 15 Pro Max avec sa puce A17 Pro, son design en titane et son système de caméra professionnel 48MP.', features: ['Puce A17 Pro', 'Écran Super Retina XDR 6.7"', 'Caméra 48MP Pro', 'Design en titane', 'USB-C'] },
  { id: 3, name: 'MacBook Air M3 15"', brand: 'Apple', category: 'laptops', price: 2800000, oldPrice: 3200000, emoji: '💻', rating: 4.9, reviews: 215, badge: '-13%', flash: true, stock: 30, desc: 'Le MacBook Air M3 offre des performances exceptionnelles dans un design ultrafin et léger.', features: ['Puce Apple M3', 'Écran Liquid Retina 15.3"', '18h d\'autonomie', '8Go RAM / 256Go SSD', 'MagSafe'] },
  { id: 4, name: 'Robe Élégante Wax Africain', brand: 'AfriStyle', category: 'fashion', price: 45000, oldPrice: 75000, emoji: '👗', rating: 4.6, reviews: 187, badge: '-40%', flash: true, stock: 85, desc: 'Magnifique robe en tissu wax africain authentique, coupe moderne et élégante.', features: ['Tissu wax 100% coton', 'Coupe ajustée', 'Tailles S à XXL', 'Lavable en machine', 'Motifs uniques'] },
  { id: 5, name: 'Nike Air Jordan 1 Retro High', brand: 'Nike', category: 'sports', price: 195000, oldPrice: 250000, emoji: '👟', rating: 4.7, reviews: 423, badge: '-22%', popular: true, desc: 'Les iconiques Air Jordan 1 dans un coloris exclusif. Confort et style légendaires.', features: ['Cuir premium', 'Semelle Air-Sole', 'Tailles 38-46', 'Coloris exclusif', 'Boîte collector'] },
  { id: 6, name: 'PlayStation 5 Slim + 2 Manettes', brand: 'Sony', category: 'gaming', price: 750000, oldPrice: 900000, emoji: '🎮', rating: 4.8, reviews: 312, badge: '-17%', popular: true, desc: 'La PS5 Slim avec 2 manettes DualSense. Vivez l\'expérience gaming nouvelle génération.', features: ['SSD 1To ultra-rapide', '2 Manettes DualSense', 'Ray Tracing', 'Audio 3D Tempest', 'Rétrocompatible PS4'] },
  { id: 7, name: 'Ensemble Sérum + Crème Visage Bio', brand: 'NaturaGlow', category: 'beauty', price: 35000, oldPrice: 55000, emoji: '✨', rating: 4.5, reviews: 256, badge: '-36%', popular: true, desc: 'Routine visage complète avec sérum à la vitamine C et crème hydratante à l\'aloe vera.', features: ['100% ingrédients naturels', 'Sérum vitamine C 20%', 'Crème aloe vera', 'Anti-taches & éclat', 'Tous types de peau'] },
  { id: 8, name: 'Robot Mixeur Multifonction 1200W', brand: 'KitchenPro', category: 'home', price: 85000, oldPrice: 120000, emoji: '🍲', rating: 4.4, reviews: 178, badge: '-29%', popular: true, desc: 'Robot mixeur puissant 1200W avec 6 vitesses et multiple accessoires pour toutes vos préparations.', features: ['Puissance 1200W', '6 vitesses + Pulse', 'Bol en inox 3.5L', '4 accessoires inclus', 'Garantie 2 ans'] },
  { id: 9, name: 'Xiaomi Redmi Note 13 Pro 128GB', brand: 'Xiaomi', category: 'phones', price: 320000, oldPrice: 400000, emoji: '📱', rating: 4.5, reviews: 654, badge: '-20%', popular: true, newItem: true, desc: 'Smartphone 5G avec caméra 200MP et écran AMOLED 120Hz à un prix imbattable.', features: ['Écran AMOLED 120Hz', 'Caméra 200MP', 'Batterie 5100mAh', 'Charge rapide 67W', '5G'] },
  { id: 10, name: 'Sac à Main Cuir Véritable', brand: 'LuxBag', category: 'fashion', price: 68000, oldPrice: 95000, emoji: '👜', rating: 4.6, reviews: 98, badge: '-28%', newItem: true, desc: 'Sac à main en cuir véritable, design épuré et élégant pour toutes les occasions.', features: ['Cuir véritable', 'Doublure satin', 'Bandoulière amovible', 'Poche zippée intérieure', 'Couleurs multiples'] },
  { id: 11, name: 'Casque Audio Sans Fil ANC', brand: 'SoundMax', category: 'phones', price: 125000, oldPrice: 180000, emoji: '🎧', rating: 4.7, reviews: 201, badge: '-31%', newItem: true, desc: 'Casque Bluetooth 5.3 avec réduction de bruit active et 40h d\'autonomie.', features: ['Bluetooth 5.3', 'ANC hybride', '40h d\'autonomie', 'Charge rapide USB-C', 'Pliable & léger'] },
  { id: 12, name: 'Ensemble Sport Fitness Femme', brand: 'FitWear', category: 'sports', price: 42000, oldPrice: 65000, emoji: '🏃‍♀️', rating: 4.4, reviews: 145, badge: '-35%', newItem: true, desc: 'Ensemble legging + brassière sport respirant et confortable pour vos entraînements.', features: ['Tissu respirant', 'Stretch 4 directions', 'Anti-transpiration', 'Tailles XS à XL', 'Lavage facile'] },
  { id: 13, name: 'Machine à Café Expresso Automatique', brand: 'CaféPro', category: 'home', price: 195000, oldPrice: 280000, emoji: '☕', rating: 4.6, reviews: 89, badge: '-30%', desc: 'Machine à café automatique avec broyeur intégré, mousseur à lait et écran tactile.', features: ['Broyeur céramique', 'Pression 15 bars', 'Mousseur à lait', 'Écran tactile', 'Réservoir 1.8L'] },
  { id: 14, name: 'Montre Connectée Sport GPS', brand: 'TechFit', category: 'sports', price: 110000, oldPrice: 155000, emoji: '⌚', rating: 4.5, reviews: 267, badge: '-29%', popular: true, desc: 'Montre connectée avec GPS intégré, moniteur cardiaque et 100+ modes sportifs.', features: ['GPS intégré', 'Moniteur cardiaque', '100+ modes sport', 'Étanche IP68', '7 jours d\'autonomie'] },
  { id: 15, name: 'Parfum Collection Prestige 100ml', brand: 'EauNoble', category: 'beauty', price: 55000, oldPrice: 85000, emoji: '🌸', rating: 4.7, reviews: 176, badge: '-35%', flash: true, stock: 55, desc: 'Eau de parfum premium aux notes florales et boisées, longue tenue.', features: ['100ml Eau de Parfum', 'Notes florales & boisées', 'Tenue 12h+', 'Flacon en verre luxe', 'Coffret cadeau'] },
  { id: 16, name: 'Riz Basmati Premium 25kg', brand: 'RoyalGrain', category: 'food', price: 48000, oldPrice: 58000, emoji: '🍚', rating: 4.3, reviews: 521, badge: '-17%', desc: 'Riz basmati de qualité supérieure, grains longs et parfumés. Idéal pour toute la famille.', features: ['Grains extra-longs', '100% naturel', 'Sac de 25kg', 'Origine: Inde', 'Sans OGM'] },
  { id: 17, name: 'Huile de Palme Rouge Bio 5L', brand: 'NaturPalm', category: 'food', price: 18000, oldPrice: 25000, emoji: '🫗', rating: 4.2, reviews: 334, badge: '-28%', desc: 'Huile de palme rouge biologique de première pression, riche en vitamines A et E.', features: ['5 litres', 'Bio certifié', 'Première pression', 'Riche en vitamine A & E', 'Production locale'] },
  { id: 18, name: 'Smart TV 55" 4K Android', brand: 'VisionPlus', category: 'home', price: 650000, oldPrice: 850000, emoji: '📺', rating: 4.6, reviews: 143, badge: '-24%', newItem: true, desc: 'Téléviseur 4K UHD 55 pouces avec Android TV, Chromecast intégré et son Dolby.', features: ['Écran 4K UHD 55"', 'Android TV 13', 'Chromecast intégré', 'Son Dolby Audio', 'HDR10+'] },
  { id: 19, name: 'Tapis de Yoga Premium + Sangle', brand: 'ZenFit', category: 'sports', price: 28000, oldPrice: 42000, emoji: '🧘', rating: 4.5, reviews: 92, badge: '-33%', desc: 'Tapis de yoga antidérapant épaisseur 8mm avec sangle de transport incluse.', features: ['8mm d\'épaisseur', 'Antidérapant', 'Matériau TPE écologique', 'Sangle de transport', '183x61cm'] },
  { id: 20, name: 'Kit Maquillage Professionnel 24 pcs', brand: 'GlamPro', category: 'beauty', price: 52000, oldPrice: 78000, emoji: '💋', rating: 4.4, reviews: 203, badge: '-33%', flash: true, stock: 40, desc: 'Kit complet de maquillage professionnel avec 24 pièces dans une trousse de rangement.', features: ['24 pièces', 'Pinceaux synthétiques', 'Palette 18 couleurs', 'Trousse de rangement', 'Hypoallergénique'] }
];

/* ===========================
   UTILS
   =========================== */
function formatPrice(n) {
  return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ' FC';
}

function showToast(message, type) {
  var c = document.getElementById('toastContainer');
  var t = document.createElement('div');
  t.className = 'toast ' + type;
  var ic = type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation';
  t.innerHTML = '<i class="fas ' + ic + ' toast-icon"></i><span>' + message + '</span>';
  c.appendChild(t);
  setTimeout(function() {
    t.style.animation = 'toastOut 0.3s ease forwards';
    setTimeout(function() { if (t.parentNode) t.parentNode.removeChild(t); }, 300);
  }, 2500);
}

function renderStars(rating) {
  var full = Math.floor(rating);
  var half = rating % 1 >= 0.5;
  var s = '';
  for (var i = 0; i < full; i++) s += '<i class="fas fa-star"></i>';
  if (half) s += '<i class="fas fa-star-half-alt"></i>';
  for (var j = full + (half ? 1 : 0); j < 5; j++) s += '<i class="far fa-star"></i>';
  return s;
}

/* ===========================
   AUTH LOGIC
   =========================== */
function switchTab(tab) {
  document.querySelectorAll('.auth-tab').forEach(function(t) { t.classList.toggle('active', t.dataset.tab === tab); });
  document.getElementById('loginForm').classList.toggle('active', tab === 'login');
  document.getElementById('registerForm').classList.toggle('active', tab === 'register');
  clearAllErrors();
  var f = document.getElementById('footerText');
  if (tab === 'login') f.innerHTML = 'Pas encore de compte ? <a onclick="switchTab(\'register\')">Créer un compte</a>';
  else f.innerHTML = 'Déjà inscrit ? <a onclick="switchTab(\'login\')">Se connecter</a>';
}

function togglePassword(id, btn) {
  var inp = document.getElementById(id);
  var ico = btn.querySelector('i');
  if (inp.type === 'password') { inp.type = 'text'; ico.classList.replace('fa-eye', 'fa-eye-slash'); }
  else { inp.type = 'password'; ico.classList.replace('fa-eye-slash', 'fa-eye'); }
}

function toggleCheckbox(w) { w.querySelector('.custom-checkbox').classList.toggle('checked'); }

function checkPasswordStrength(pwd) {
  var score = 0;
  var bars = [document.getElementById('str1'), document.getElementById('str2'), document.getElementById('str3'), document.getElementById('str4')];
  var txt = document.getElementById('strengthText');
  if (pwd.length >= 6) score++;
  if (pwd.length >= 10) score++;
  if (/[A-Z]/.test(pwd) && /[a-z]/.test(pwd)) score++;
  if (/[0-9]/.test(pwd) && /[^A-Za-z0-9]/.test(pwd)) score++;
  var labels = ['', 'Faible', 'Moyen', 'Bon', 'Excellent'];
  var colors = ['', 'weak', 'medium', 'medium', 'strong'];
  var tc = ['', 'var(--danger)', 'var(--accent)', 'var(--accent)', 'var(--success)'];
  bars.forEach(function(b, i) { b.className = 'strength-bar'; if (i < score) b.classList.add(colors[score]); });
  if (!pwd.length) txt.textContent = '';
  else { txt.textContent = labels[score] || 'Très faible'; txt.style.color = tc[score] || 'var(--danger)'; }
}

function showError(id, msg) { var e = document.getElementById(id); e.querySelector('span').textContent = msg; e.classList.add('visible'); }
function clearAllErrors() { document.querySelectorAll('.form-error').forEach(function(e) { e.classList.remove('visible'); }); }
function isValidEmail(e) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e); }

function handleLogin() {
  clearAllErrors();
  var email = document.getElementById('loginEmail').value.trim();
  var pwd = document.getElementById('loginPassword').value;
  var ok = true;
  if (!email) { showError('loginEmailError', 'Veuillez entrer votre adresse e-mail'); ok = false; }
  else if (!isValidEmail(email)) { showError('loginEmailError', 'Adresse e-mail invalide'); ok = false; }
  if (!pwd) { showError('loginPasswordError', 'Veuillez entrer votre mot de passe'); ok = false; }
  if (!ok) return;
  var btn = document.getElementById('loginBtn');
  btn.classList.add('loading');
  setTimeout(function() {
    var user = usersDB.find(function(u) { return u.email.toLowerCase() === email.toLowerCase() && u.password === pwd; });
    btn.classList.remove('loading');
    if (user) { currentUser = user; showWelcome(user.name); }
    else {
      showToast('E-mail ou mot de passe incorrect', 'error');
      var card = document.querySelector('.auth-card');
      card.style.animation = 'none'; void card.offsetHeight; card.style.animation = 'shake 0.4s ease';
    }
  }, 1200);
}

function handleRegister() {
  clearAllErrors();
  var name = document.getElementById('regName').value.trim();
  var email = document.getElementById('regEmail').value.trim();
  var phone = document.getElementById('regPhone').value.trim();
  var pwd = document.getElementById('regPassword').value;
  var conf = document.getElementById('regConfirm').value;
  var terms = document.getElementById('termsCheckbox').querySelector('.custom-checkbox').classList.contains('checked');
  var ok = true;
  if (!name || name.length < 2) { showError('regNameError', 'Veuillez entrer votre nom complet'); ok = false; }
  if (!email) { showError('regEmailError', 'Veuillez entrer votre adresse e-mail'); ok = false; }
  else if (!isValidEmail(email)) { showError('regEmailError', 'Adresse e-mail invalide'); ok = false; }
  else if (usersDB.some(function(u) { return u.email.toLowerCase() === email.toLowerCase(); })) { showError('regEmailError', 'Cet e-mail est déjà utilisé'); ok = false; }
  if (!phone) { showError('regPhoneError', 'Veuillez entrer votre numéro'); ok = false; }
  if (!pwd) { showError('regPasswordError', 'Veuillez créer un mot de passe'); ok = false; }
  else if (pwd.length < 6) { showError('regPasswordError', 'Minimum 6 caractères'); ok = false; }
  if (pwd !== conf) { showError('regConfirmError', 'Les mots de passe ne correspondent pas'); ok = false; }
  if (!terms) { showToast('Veuillez accepter les conditions', 'error'); ok = false; }
  if (!ok) return;
  var btn = document.getElementById('registerBtn');
  btn.classList.add('loading');
  setTimeout(function() {
    var u = { name: name, email: email, phone: phone, password: pwd };
    usersDB.push(u); currentUser = u;
    btn.classList.remove('loading');
    showToast('Compte créé avec succès !', 'success');
    setTimeout(function() { showWelcome(name); }, 600);
  }, 1500);
}

function showWelcome(name) {
  document.getElementById('welcomeUser').textContent = name;
  document.getElementById('welcomeScreen').classList.add('active');
  setTimeout(function() {
    document.getElementById('welcomeScreen').classList.remove('active');
    document.getElementById('authScreen').classList.remove('active');
    document.getElementById('bgPattern').style.display = 'none';
    document.getElementById('homeScreen').classList.add('active');
    initHome();
  }, 1800);
}

/* ===========================
   HOME INIT
   =========================== */
function initHome() {
  renderCatStrip();
  renderCatGrid();
  renderFlashDeals();
  renderPopular();
  renderNewArrivals();
  renderAllProducts(products);
  startPromoSlider();
  startFlashTimer();
}

/* CATEGORY STRIP */
function renderCatStrip() {
  var el = document.getElementById('catStrip');
  var html = '<button class="cat-pill active" onclick="filterCategory(\'all\', this)">Tout</button>';
  categories.forEach(function(c) {
    html += '<button class="cat-pill" onclick="filterCategory(\'' + c.id + '\', this)">' + c.icon + ' ' + c.name + '</button>';
  });
  el.innerHTML = html;
}

/* CATEGORY GRID */
function renderCatGrid() {
  var el = document.getElementById('catGrid');
  el.innerHTML = categories.map(function(c) {
    return '<div class="cat-card" onclick="filterCategory(\'' + c.id + '\')"><span class="c-icon">' + c.icon + '</span><span class="c-name">' + c.name + '</span></div>';
  }).join('');
}

/* PRODUCT CARD HTML */
function productCardHTML(p, isScroll) {
  var isWished = wishlist.indexOf(p.id) !== -1;
  var badge = '';
  if (p.badge) {
    var cls = p.newItem ? 'new' : (p.flash ? '' : 'hot');
    var txt = p.newItem ? 'Nouveau' : p.badge;
    badge = '<span class="p-badge ' + cls + '">' + txt + '</span>';
  }
  var stock = '';
  if (p.flash && p.stock) {
    var pct = p.stock;
    stock = '<div class="p-progress"><div class="p-progress-bar" style="width:' + pct + '%"></div></div><div class="p-stock">' + (pct > 50 ? 'En stock' : 'Stock limité !') + '</div>';
  }
  return '<div class="p-card" onclick="openProduct(' + p.id + ')">' +
    '<div class="p-img">' + badge +
    '<button class="p-wish ' + (isWished ? 'liked' : '') + '" onclick="event.stopPropagation();toggleWish(' + p.id + ',this)"><i class="' + (isWished ? 'fas' : 'far') + ' fa-heart"></i></button>' +
    '<span>' + p.emoji + '</span></div>' +
    '<div class="p-info"><div class="p-brand">' + p.brand + '</div>' +
    '<div class="p-name">' + p.name + '</div>' +
    '<div class="p-price">' + formatPrice(p.price) + (p.oldPrice ? '<span class="old">' + formatPrice(p.oldPrice) + '</span>' : '') + '</div>' +
    '<div class="p-stars">' + renderStars(p.rating) + ' <span>(' + p.reviews + ')</span></div>' +
    stock + '</div></div>';
}

/* FLASH DEALS */
function renderFlashDeals() {
  var items = products.filter(function(p) { return p.flash; });
  document.getElementById('flashDeals').innerHTML = items.map(function(p) { return productCardHTML(p, true); }).join('');
}

/* POPULAR */
function renderPopular() {
  var items = products.filter(function(p) { return p.popular; }).slice(0, 8);
  document.getElementById('popularGrid').innerHTML = items.map(function(p) { return productCardHTML(p); }).join('');
}

/* NEW */
function renderNewArrivals() {
  var items = products.filter(function(p) { return p.newItem; });
  document.getElementById('newArrivals').innerHTML = items.map(function(p) { return productCardHTML(p, true); }).join('');
}

/* ALL */
function renderAllProducts(list) {
  document.getElementById('allProducts').innerHTML = list.map(function(p) { return productCardHTML(p); }).join('');
}

/* FILTER */
function filterCategory(cat, btn) {
  /* Update pills */
  document.querySelectorAll('.cat-pill').forEach(function(p) { p.classList.remove('active'); });
  if (btn) btn.classList.add('active');
  else {
    document.querySelectorAll('.cat-pill').forEach(function(p) {
      if (cat === 'all' && p.textContent.trim() === 'Tout') p.classList.add('active');
    });
  }
  var filtered = cat === 'all' ? products : products.filter(function(p) { return p.category === cat; });
  renderAllProducts(filtered);
  /* Scroll to all products */
  var sec = document.getElementById('allProducts');
  if (sec) sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

/* SEARCH */
function handleSearch(query) {
  var q = query.toLowerCase().trim();
  if (!q) { renderAllProducts(products); return; }
  var results = products.filter(function(p) {
    return p.name.toLowerCase().indexOf(q) !== -1 ||
           p.brand.toLowerCase().indexOf(q) !== -1 ||
           p.category.toLowerCase().indexOf(q) !== -1;
  });
  renderAllProducts(results);
  var sec = document.getElementById('allProducts');
  if (sec) sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

/* ===========================
   PROMO SLIDER
   =========================== */
var currentSlide = 0;
var promoInterval;

function goToSlide(n) {
  currentSlide = n;
  document.querySelectorAll('.promo-slide').forEach(function(s, i) { s.classList.toggle('active', i === n); });
  document.querySelectorAll('.promo-dot').forEach(function(d, i) { d.classList.toggle('active', i === n); });
}

function startPromoSlider() {
  promoInterval = setInterval(function() {
    currentSlide = (currentSlide + 1) % 3;
    goToSlide(currentSlide);
  }, 4000);
}

/* ===========================
   FLASH TIMER
   =========================== */
function startFlashTimer() {
  var endTime = Date.now() + 6 * 3600 * 1000;
  setInterval(function() {
    var diff = Math.max(0, endTime - Date.now());
    var h = Math.floor(diff / 3600000);
    var m = Math.floor((diff % 3600000) / 60000);
    var s = Math.floor((diff % 60000) / 1000);
    document.getElementById('fh').textContent = String(h).padStart(2, '0');
    document.getElementById('fm').textContent = String(m).padStart(2, '0');
    document.getElementById('fs').textContent = String(s).padStart(2, '0');
  }, 1000);
}

/* ===========================
   WISHLIST
   =========================== */
function toggleWish(id, btn) {
  var idx = wishlist.indexOf(id);
  if (idx === -1) {
    wishlist.push(id);
    btn.classList.add('liked');
    btn.querySelector('i').className = 'fas fa-heart';
    showToast('Ajouté aux favoris', 'success');
  } else {
    wishlist.splice(idx, 1);
    btn.classList.remove('liked');
    btn.querySelector('i').className = 'far fa-heart';
    showToast('Retiré des favoris', 'error');
  }
  updateWishBadge();
}

function updateWishBadge() {
  var b = document.getElementById('wishBadge');
  if (wishlist.length > 0) { b.style.display = 'flex'; b.textContent = wishlist.length; }
  else b.style.display = 'none';
}

/* ===========================
   PRODUCT DETAIL
   =========================== */
function openProduct(id) {
  var p = products.find(function(x) { return x.id === id; });
  if (!p) return;
  var discount = p.oldPrice ? Math.round((1 - p.price / p.oldPrice) * 100) : 0;
  var html = '<div class="detail-img"><span>' + p.emoji + '</span></div>' +
    '<div class="detail-body">' +
    '<div class="detail-brand">' + p.brand + '</div>' +
    '<div class="detail-name">' + p.name + '</div>' +
    '<div class="detail-price-row"><span class="detail-price">' + formatPrice(p.price) + '</span>' +
    (p.oldPrice ? '<span class="detail-old-price">' + formatPrice(p.oldPrice) + '</span><span class="detail-discount">-' + discount + '%</span>' : '') +
    '</div>' +
    '<div class="detail-rating"><span class="stars">' + renderStars(p.rating) + '</span><span>' + p.rating + ' (' + p.reviews + ' avis)</span></div>' +
    '<div class="detail-desc">' + p.desc + '</div>' +
    '<div class="detail-features"><h4>Caractéristiques</h4><ul class="feat-list">' +
    p.features.map(function(f) { return '<li><i class="fas fa-check-circle"></i> ' + f + '</li>'; }).join('') +
    '</ul></div>' +
    '<div class="detail-qty"><label>Quantité</label><div class="qty-ctrl">' +
    '<button class="qty-btn" onclick="changeQty(-1)"><i class="fas fa-minus"></i></button>' +
    '<input type="text" class="qty-val" id="qtyInput" value="1" readonly>' +
    '<button class="qty-btn" onclick="changeQty(1)"><i class="fas fa-plus"></i></button></div></div>' +
    '<div class="detail-actions">' +
    '<button class="btn-add-cart" onclick="addToCart(' + p.id + ')"><i class="fas fa-cart-plus"></i> Ajouter au panier</button>' +
    '<button class="btn-buy-now" onclick="addToCart(' + p.id + ');openCart();">Acheter</button></div></div>';
  document.getElementById('modalContent').innerHTML = html;
  document.getElementById('productModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  document.getElementById('productModal').classList.remove('open');
  document.body.style.overflow = '';
}

function changeQty(d) {
  var inp = document.getElementById('qtyInput');
  var v = parseInt(inp.value) + d;
  if (v < 1) v = 1;
  if (v > 10) v = 10;
  inp.value = v;
}

/* Click outside modal to close */
document.getElementById('productModal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});

/* ===========================
   CART
   =========================== */
function addToCart(id) {
  var qty = 1;
  var inp = document.getElementById('qtyInput');
  if (inp) qty = parseInt(inp.value) || 1;
  var existing = cart.find(function(c) { return c.id === id; });
  if (existing) {
    existing.qty += qty;
  } else {
    cart.push({ id: id, qty: qty });
  }
  updateCartBadges();
  showToast('Produit ajouté au panier !', 'success');
  closeModal();
  /* Bounce cart icon */
  var ci = document.getElementById('cartIconBtn');
  ci.classList.remove('cart-bounce'); void ci.offsetHeight; ci.classList.add('cart-bounce');
}

function updateCartBadges() {
  var total = cart.reduce(function(s, c) { return s + c.qty; }, 0);
  ['cartBadge', 'cartNavBadge'].forEach(function(bid) {
    var b = document.getElementById(bid);
    if (total > 0) { b.style.display = 'flex'; b.textContent = total; }
    else b.style.display = 'none';
  });
  document.getElementById('cartCountBadge').textContent = total;
}

function openCart() {
  renderCart();
  document.getElementById('cartOverlay').classList.add('open');
  document.getElementById('cartDrawer').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeCart() {
  document.getElementById('cartOverlay').classList.remove('open');
  document.getElementById('cartDrawer').classList.remove('open');
  document.body.style.overflow = '';
}

function renderCart() {
  var el = document.getElementById('cartItems');
  var footer = document.getElementById('cartFooter');
  if (cart.length === 0) {
    el.innerHTML = '<div class="cart-empty"><i class="fas fa-cart-shopping"></i><h4>Votre panier est vide</h4><p>Parcourez nos produits et ajoutez vos favoris !</p></div>';
    footer.style.display = 'none';
    return;
  }
  footer.style.display = 'block';
  var html = '';
  var subtotal = 0;
  cart.forEach(function(item) {
    var p = products.find(function(x) { return x.id === item.id; });
    if (!p) return;
    subtotal += p.price * item.qty;
    html += '<div class="cart-item">' +
      '<div class="cart-item-img"><span>' + p.emoji + '</span></div>' +
      '<div class="cart-item-info"><div class="cart-item-name">' + p.name + '</div>' +
      '<div class="cart-item-brand">' + p.brand + '</div>' +
      '<div class="cart-item-bottom"><span class="cart-item-price">' + formatPrice(p.price * item.qty) + '</span>' +
      '<div class="cart-item-qty">' +
      (item.qty <= 1 ?
        '<button class="ciq-btn del" onclick="removeFromCart(' + p.id + ')"><i class="fas fa-trash-alt"></i></button>' :
        '<button class="ciq-btn" onclick="updateCartQty(' + p.id + ',-1)"><i class="fas fa-minus"></i></button>') +
      '<span class="ciq-val">' + item.qty + '</span>' +
      '<button class="ciq-btn" onclick="updateCartQty(' + p.id + ',1)"><i class="fas fa-plus"></i></button>' +
      '</div></div></div></div>';
  });
  el.innerHTML = html;
  document.getElementById('cartSubtotal').textContent = formatPrice(subtotal);
  document.getElementById('cartTotal').textContent = formatPrice(subtotal);
}

function updateCartQty(id, d) {
  var item = cart.find(function(c) { return c.id === id; });
  if (!item) return;
  item.qty += d;
  if (item.qty < 1) item.qty = 1;
  if (item.qty > 20) item.qty = 20;
  updateCartBadges();
  renderCart();
}

function removeFromCart(id) {
  cart = cart.filter(function(c) { return c.id !== id; });
  updateCartBadges();
  renderCart();
  showToast('Produit retiré du panier', 'error');
}

/* ===========================
   BOTTOM NAV
   =========================== */
function navTo(page, btn) {
  document.querySelectorAll('.nav-item').forEach(function(n) { n.classList.remove('active'); });
  if (btn) btn.classList.add('active');
  if (page === 'home') {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  } else if (page === 'categories') {
    var cg = document.getElementById('catGrid');
    if (cg) cg.scrollIntoView({ behavior: 'smooth', block: 'start' });
  } else if (page === 'wishlist') {
    if (wishlist.length === 0) {
      showToast('Aucun favori pour le moment', 'error');
      return;
    }
    var wished = products.filter(function(p) { return wishlist.indexOf(p.id) !== -1; });
    renderAllProducts(wished);
    var sec = document.getElementById('allProducts');
    if (sec) sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
  } else if (page === 'profile') {
    if (currentUser) showToast('Profil : ' + currentUser.name + ' (' + currentUser.email + ')', 'success');
  }
}

/* ===========================
   ENTER KEY
   =========================== */
document.addEventListener('keydown', function(e) {
  if (e.key === 'Enter') {
    if (document.getElementById('authScreen').classList.contains('active')) {
      if (document.getElementById('loginForm').classList.contains('active')) handleLogin();
      else handleRegister();
    }
  }
});
</script>
</body>
</html>