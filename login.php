<?php
session_start([
    'cookie_lifetime' => 86400,
    'cookie_secure' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax'
]);

// إذا كان المستخدم مسجلاً دخوله مسبقاً، نوجهه فوراً إلى لوحة التحكم برمجياً لتأمين تجربة سلسة وحماية عالية
$user_email = $_SERVER['USER_EMAIL'] ?? '';
if ($user_email) {
    header("Location: /dashboard");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ZIAD HOST — تسجيل الدخول وإنشاء حساب جديد</title>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

:root {
  --bg: #030307;
  --bg-gradient: radial-gradient(140% 140% at 50% 0%, #08112d 0%, #030408 55%, #020204 100%);
  --bg2: #070913;
  --bg3: #0a0e22;
  
  --accent: #10b981; /* Emerald/Mint */
  --accent-glow: rgba(16, 185, 129, 0.25);
  --accent2: #3b82f6; /* Azure Blue */
  --cyan: #34d399;
  --green: #10b981;
  --red: #f43f5e;
  
  --border: rgba(255, 255, 255, 0.05);
  --border2: rgba(255, 255, 255, 0.09);
  --border3: rgba(16, 185, 129, 0.35);
  
  --text: #f8fafc;
  --text2: #94a3b8;
  --text3: #475569;
}

body {
  font-family: 'IBM Plex Sans Arabic', 'Plus Jakarta Sans', sans-serif;
  background-color: var(--bg);
  background-image: var(--bg-gradient);
  color: var(--text);
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow-x: hidden;
  position: relative;
}

canvas {
  position: absolute;
  inset: 0;
  z-index: 0;
  pointer-events: none;
}

.noise {
  position: absolute;
  inset: 0;
  z-index: 0;
  opacity: .01;
  pointer-events: none;
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
}

/* ORBS BACKGROUND Decor */
.glow-spot {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 600px;
  height: 600px;
  background: radial-gradient(circle, rgba(94, 92, 230, 0.12) 0%, transparent 70%);
  filter: blur(80px);
  pointer-events: none;
  z-index: 0;
}

.login-wrap {
  position: relative;
  z-index: 10;
  width: 100%;
  max-width: 480px;
  padding: 24px;
  animation: slideUpFade 0.55s ease-out;
}

@keyframes slideUpFade {
  from {
    opacity: 0;
    transform: translateY(28px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* LOGO ZONE */
.login-logo {
  text-align: center;
  margin-bottom: 32px;
}

.logo-ring {
  width: 64px;
  height: 64px;
  border-radius: 18px;
  background: linear-gradient(135deg, var(--accent), var(--accent2));
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 16px;
  font-size: 1.8rem;
  font-weight: 900;
  color: #fff;
  box-shadow: 0 0 32px rgba(16, 185, 129, 0.4);
  border: 1px solid rgba(255, 255, 255, 0.1);
  cursor: pointer;
  transition: transform .3s;
}

.logo-ring:hover {
  transform: rotate(10deg) scale(1.05);
}

.login-logo h1 {
  font-size: 1.55rem;
  font-weight: 900;
  letter-spacing: .5px;
}

.login-logo h1 span {
  color: var(--accent);
}

.login-logo p {
  font-size: .83rem;
  color: var(--text2);
  margin-top: 6px;
}

/* AUTHENTICATION GLASS CARD */
.card {
  background: rgba(5, 6, 18, 0.75);
  border: 1px solid rgba(255, 255, 255, 0.04);
  border-radius: 28px;
  padding: 44px 36px;
  backdrop-filter: blur(28px);
  -webkit-backdrop-filter: blur(28px);
  box-shadow: 0 40px 100px rgba(0, 0, 0, 0.9), 0 0 50px rgba(16, 185, 129, 0.08);
  transition: all 0.3s ease;
}

.card:hover {
  border-color: rgba(16, 185, 129, 0.28);
}

/* FORM TABS */
.tabs {
  display: flex;
  gap: 8px;
  background: rgba(0, 0, 0, 0.6);
  border-radius: 16px;
  padding: 6px;
  margin-bottom: 36px;
  border: 1px solid rgba(255, 255, 255, 0.03);
}

.tab {
  flex: 1;
  padding: 13px;
  border-radius: 12px;
  border: none;
  background: transparent;
  color: var(--text2);
  font-family: inherit;
  font-size: .95rem;
  font-weight: 800;
  cursor: pointer;
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
}

.tab.active {
  background: linear-gradient(135deg, var(--accent), var(--accent2));
  color: #fff;
  box-shadow: 0 8px 18px rgba(16, 185, 129, 0.25);
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.tab:not(.active):hover {
  color: var(--text);
  background: rgba(255, 255, 255, 0.04);
}

/* FORM TRANSITIONS */
.form-section {
  display: none;
}

.form-section.active {
  display: block;
  animation: fadeIn 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(4px); }
  to { opacity: 1; transform: translateY(0); }
}

.field {
  margin-bottom: 24px;
}

.field label {
  display: block;
  font-size: .82rem;
  font-weight: 800;
  color: var(--text2);
  margin-bottom: 10px;
  text-transform: uppercase;
  letter-spacing: .8px;
}

.input-wrap {
  position: relative;
}

.inp {
  width: 100%;
  background: rgba(2, 2, 7, 0.7);
  border: 1px solid rgba(255, 255, 255, 0.05);
  border-radius: 14px;
  padding: 15px 18px 15px 48px;
  color: var(--text);
  font-family: inherit;
  font-size: .95rem;
  outline: none;
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

.inp:focus {
  border-color: var(--accent);
  background: rgba(16, 185, 129, 0.04);
  box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
}

.inp::placeholder {
  color: var(--text3);
}

.inp-icon {
  position: absolute;
  left: auto;
  right: 18px;
  top: 50%;
  transform: translateY(-50%);
  color: var(--text3);
  font-size: 1rem;
  transition: .2s;
  pointer-events: none;
}

.inp:focus + .inp-icon {
  color: var(--accent);
}

/* Custom alignment for Arabic inputs */
body[dir="rtl"] .inp {
  padding: 15px 44px 15px 48px;
}
body[dir="rtl"] .inp-icon {
  right: 18px;
  left: auto;
}
body[dir="rtl"] .eye-btn {
  left: 18px;
  right: auto;
}

.eye-btn {
  position: absolute;
  left: 18px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  color: var(--text3);
  cursor: pointer;
  font-size: 1rem;
  padding: 6px;
  transition: .2s;
}

.eye-btn:hover {
  color: var(--text2);
}

/* ERROR / SUCCESS ALERTS */
.alert {
  display: none;
  align-items: center;
  gap: 12px;
  border-radius: 14px;
  padding: 15px 20px;
  font-size: .88rem;
  margin-bottom: 24px;
  animation: alertFadeIn 0.25s ease-out;
  line-height: 1.5;
}

.alert.show {
  display: flex;
}

@keyframes alertFadeIn {
  from { opacity: 0; transform: scale(0.97); }
  to { opacity: 1; transform: scale(1); }
}

.alert.error {
  background: rgba(239, 68, 68, 0.08);
  border: 1px solid rgba(239, 68, 68, 0.2);
  color: #fb7185;
}

.alert.success {
  background: rgba(16, 185, 129, 0.08);
  border: 1px solid rgba(16, 185, 129, 0.2);
  color: #34d399;
}

/* ACTION BUTTON */
.submit {
  width: 100%;
  padding: 16px;
  background: linear-gradient(135deg, var(--accent), var(--accent2));
  border: 1px solid rgba(255, 255, 255, 0.12);
  border-radius: 14px;
  color: #fff;
  font-family: inherit;
  font-size: 1rem;
  font-weight: 800;
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  margin-top: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  box-shadow: 0 10px 24px rgba(16, 185, 129, 0.2);
}

.submit:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 14px 34px rgba(16, 185, 129, 0.3);
  background: linear-gradient(135deg, var(--accent2), var(--accent));
}

.submit:disabled {
  opacity: .5;
  cursor: not-allowed;
  transform: none !important;
}

/* SPLIT DIVIDERS */
.divider {
  display: flex;
  align-items: center;
  gap: 12px;
  margin: 24px 0;
  color: var(--text3);
  font-size: .78rem;
  font-weight: 700;
}

.divider::before, .divider::after {
  content: '';
  flex: 1;
  height: 1px;
  background: var(--border);
}

/* FREE PLATFORM CHIPS FOR SIGNUP */
.free-plan {
  background: rgba(94, 92, 230, 0.05);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 18px;
  text-align: center;
  margin-bottom: 24px;
}

.free-plan h4 {
  font-size: .9rem;
  font-weight: 800;
  color: var(--accent2);
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.free-chips {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  justify-content: center;
}

.chip {
  background: rgba(9, 9, 21, 0.6);
  border: 1px solid var(--border);
  border-radius: 100px;
  padding: 5px 12px;
  font-size: .75rem;
  color: var(--text2);
  font-weight: 600;
}

/* LOADING SPIN STATE */
.spin {
  width: 18px;
  height: 18px;
  border: 2px solid rgba(255, 255, 255, .3);
  border-top-color: #fff;
  border-radius: 50%;
  animation: rotateSpin .7s linear infinite;
  display: none;
}

@keyframes rotateSpin {
  to { transform: rotate(360deg); }
}

/* BACK TO HOME LINK */
.back-to-home {
  display: inline-block;
  margin-bottom: 20px;
  color: var(--text2);
  text-decoration: none;
  font-size: .85rem;
  font-weight: 600;
  transition: color .2s;
}

.back-to-home:hover {
  color: var(--accent2);
}

.auth-footer {
  text-align: center;
  margin-top: 24px;
  font-size: .78rem;
  color: var(--text3);
  line-height: 1.6;
}

.auth-footer a {
  color: var(--accent2);
  text-decoration: none;
  font-weight: 700;
}

.auth-footer a:hover {
  color: var(--cyan);
}
</style>
</head>
<body>

<div class="noise"></div>
<div class="glow-spot"></div>
<canvas id="c"></canvas>

<div class="login-wrap">
  <a href="/" class="back-to-home"><i class="fas fa-arrow-right"></i> العودة للموقع الرئيسي</a>
  
  <div class="login-logo">
    <div class="logo-ring" onclick="location.href='/'">Z</div>
    <h1>ZIAD <span>HOST</span></h1>
    <p>منصة سحابية فائقة السرعة للمطورين المحترفين</p>
  </div>

  <div class="card">
    <div class="tabs">
      <button class="tab active" id="loginTab" onclick="switchTab('login')"><i class="fas fa-sign-in-alt"></i> دخول</button>
      <button class="tab" id="registerTab" onclick="switchTab('register')"><i class="fas fa-user-plus"></i> إنشاء حساب</button>
    </div>

    <!-- LOGIN PANEL -->
    <div class="form-section active" id="loginForm">
      <div class="alert error" id="loginError"><i class="fas fa-circle-xmark"></i> <span id="loginErrMsg"></span></div>
      <div class="alert success" id="loginSuccess"><i class="fas fa-circle-check"></i> <span id="loginOkMsg"></span></div>
      
      <div class="field">
        <label>البريد الإلكتروني</label>
        <div class="input-wrap">
          <input class="inp" id="loginEmail" type="email" placeholder="you@example.com" autocomplete="email">
          <i class="fas fa-at inp-icon"></i>
        </div>
      </div>
      
      <div class="field">
        <label>كلمة المرور</label>
        <div class="input-wrap">
          <input class="inp" id="loginPass" type="password" placeholder="••••••••" autocomplete="current-password">
          <i class="fas fa-lock inp-icon"></i>
          <button class="eye-btn" type="button" onclick="togglePass('loginPass',this)"><i class="fas fa-eye"></i></button>
        </div>
      </div>
      
      <button class="submit" id="loginBtn" onclick="doLogin()">
        <div class="spin" id="loginSpin"></div>
        <i class="fas fa-arrow-left" id="loginIcon"></i>
        <span id="loginBtnTxt">تسجيل الدخول</span>
      </button>
    </div>

    <!-- REGISTER PANEL -->
    <div class="form-section" id="registerForm">
      <div class="free-plan">
        <h4><i class="fas fa-gift"></i> باقة التشغيل المجانية مع الحساب</h4>
        <div class="free-chips">
          <span class="chip"><i class="fas fa-server"></i> 5 خوادم</span>
          <span class="chip"><i class="fas fa-hdd"></i> 100 MB مساحة</span>
          <span class="chip"><i class="fas fa-microchip"></i> 512 MB RAM</span>
        </div>
      </div>
      
      <div class="alert error" id="regError"><i class="fas fa-circle-xmark"></i> <span id="regErrMsg"></span></div>
      <div class="alert success" id="regSuccess"><i class="fas fa-circle-check"></i> <span id="regOkMsg"></span></div>
      
      <div class="field">
        <label>البريد الإلكتروني</label>
        <div class="input-wrap">
          <input class="inp" id="regEmail" type="email" placeholder="you@example.com" autocomplete="email">
          <i class="fas fa-at inp-icon"></i>
        </div>
      </div>
      
      <div class="field">
        <label>كلمة المرور</label>
        <div class="input-wrap">
          <input class="inp" id="regPass" type="password" placeholder="٤ خانات على الأقل لضمان الأمان" autocomplete="new-password">
          <i class="fas fa-lock inp-icon"></i>
          <button class="eye-btn" type="button" onclick="togglePass('regPass',this)"><i class="fas fa-eye"></i></button>
        </div>
      </div>
      
      <button class="submit" id="regBtn" onclick="doRegister()">
        <div class="spin" id="regSpin"></div>
        <i class="fas fa-user-plus" id="regIcon"></i>
        <span id="regBtnTxt">تأكيد وإنشاء حساب</span>
      </button>
    </div>
  </div>

  <p class="auth-footer">من خلال المتابعة، أنت توافق تماماً على <a href="#">شروط الخدمة</a> المتبعة وحماية <a href="#">سياسة الخصوصية والأمان</a>.</p>
</div>

<script>
// Ambient Interactive Floating Bubbles Canvas Background
const cv = document.getElementById('c'), ctx = cv.getContext('2d');
let W, H, pts = [];

function rsz(){
  W = cv.width = window.innerWidth;
  H = cv.height = window.innerHeight;
}

function mkPt(){
  return {
    x: Math.random() * W,
    y: Math.random() * H,
    vx: (Math.random() - 0.5) * 0.28,
    vy: (Math.random() - 0.5) * 0.28,
    r: Math.random() * 1.5 + 0.5,
    a: Math.random() * 0.25 + 0.08
  };
}

window.addEventListener('resize', ()=>{
  rsz();
  pts = [];
  const count = Math.min(60, Math.floor(W/20));
  for(let i=0; i<count; i++) pts.push(mkPt());
});

rsz();
const count = Math.min(60, Math.floor(W/20));
for(let i=0; i<count; i++) pts.push(mkPt());

(function loop(){
  ctx.clearRect(0,0,W,H);
  pts.forEach(p => {
    p.x += p.vx;
    p.y += p.vy;
    if(p.x < 0 || p.x > W) p.vx *= -1;
    if(p.y < 0 || p.y > H) p.vy *= -1;
    
    ctx.beginPath();
    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
    ctx.fillStyle = `rgba(94, 92, 230, ${p.a})`;
    ctx.fill();
  });
  requestAnimationFrame(loop);
})();

// Form switches
function switchTab(t){
  document.getElementById('loginTab').classList.toggle('active', t==='login');
  document.getElementById('registerTab').classList.toggle('active', t==='register');
  document.getElementById('loginForm').classList.toggle('active', t==='login');
  document.getElementById('registerForm').classList.toggle('active', t==='register');
  hideAlerts();
}

function togglePass(id, btn){
  const inp = document.getElementById(id);
  inp.type = inp.type === 'password' ? 'text' : 'password';
  btn.querySelector('i').className = 'fas fa-eye' + (inp.type === 'text' ? '-slash' : '');
}

function setLoading(btnId, spinId, iconId, on){
  const btn = document.getElementById(btnId);
  btn.disabled = on;
  document.getElementById(spinId).style.display = on ? 'block' : 'none';
  const icon = document.getElementById(iconId);
  if(icon) icon.style.display = on ? 'none' : 'inline';
}

function showAlert(id, msg){
  const el = document.getElementById(id);
  const txt = el.querySelector('span');
  if(txt) txt.textContent = msg;
  el.classList.add('show');
}

function hideAlerts(){
  ['loginError', 'loginSuccess', 'regError', 'regSuccess'].forEach(id => {
    const el = document.getElementById(id);
    if(el) el.classList.remove('show');
  });
}

// REST endpoints AJAX trigger - exact matching Python flask app
async function doLogin(){
  const email = document.getElementById('loginEmail').value.trim();
  const pass = document.getElementById('loginPass').value;
  hideAlerts();
  
  if(!email || !pass){
    showAlert('loginError', 'الرجاء كتابة البريد الإلكتروني وكلمة المرور للمتابعة.');
    return;
  }
  
  setLoading('loginBtn', 'loginSpin', 'loginIcon', true);
  document.getElementById('loginBtnTxt').textContent = 'جاري التوثيق والدخول...';
  
  try {
    const r = await fetch('/api/login', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email, password: pass })
    });
    const d = await r.json();
    
    if(d.success){
      showAlert('loginSuccess', 'تم إثبات الهوية بنجاح! جاري التوجيه للوحة القيادة...');
      setTimeout(() => location.href = d.redirect || '/', 800);
    } else {
      showAlert('loginError', d.message || 'بيانات الدخول غير صحيحة، تأكد من صحتها وأعد المحاولة.');
      setLoading('loginBtn', 'loginSpin', 'loginIcon', false);
      document.getElementById('loginBtnTxt').textContent = 'تسجيل الدخول';
    }
  } catch(e) {
    showAlert('loginError', 'حدث خطأ غير متوقع بالاتصال، الرجاء المحاولة لاحقاً.');
    setLoading('loginBtn', 'loginSpin', 'loginIcon', false);
    document.getElementById('loginBtnTxt').textContent = 'تسجيل الدخول';
  }
}

async function doRegister(){
  const email = document.getElementById('regEmail').value.trim();
  const pass = document.getElementById('regPass').value;
  hideAlerts();
  
  if(!email || !pass){
    showAlert('regError', 'الرجاء تعبئة كافة الحقول المطلوبة لإنشاء الخادم والحساب.');
    return;
  }
  if(!email.includes('@')){
    showAlert('regError', 'صيغة البريد الإلكتروني المدخلة غير صحيحة، يرجى تزويد بريد حقيقي.');
    return;
  }
  if(pass.length < 4){
    showAlert('regError', 'كلمة المرور يجب ألا تقل عن ٤ خانات على الأقل لتأمين السيرفر.');
    return;
  }
  
  setLoading('regBtn', 'regSpin', 'regIcon', true);
  document.getElementById('regBtnTxt').textContent = 'جاري تصميم البيئة الاستضافية...';
  
  try {
    const r = await fetch('/api/register', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email, password: pass })
    });
    const d = await r.json();
    
    if(d.success){
      showAlert('regSuccess', d.message || 'تم إنشاء حسابك وحجز باقة السيرفرات المجانية بنجاح! جاري التحويل...');
      setTimeout(() => {
        switchTab('login');
        document.getElementById('loginEmail').value = email;
        document.getElementById('loginPass').value = pass;
      }, 1600);
    } else {
      showAlert('regError', d.message || 'عذراً، البريد قد يكون مسجلاً بالفعل بقاعدة البيانات.');
    }
    setLoading('regBtn', 'regSpin', 'regIcon', false);
    document.getElementById('regBtnTxt').textContent = 'تأكيد وإنشاء حساب';
  } catch(e) {
    showAlert('regError', 'تعذر الاتصال بالخادم، يرجى فحص الشبكة.');
    setLoading('regBtn', 'regSpin', 'regIcon', false);
    document.getElementById('regBtnTxt').textContent = 'تأكيد وإنشاء حساب';
  }
}

// Keyboard actions support
document.addEventListener('keydown', e => {
  if(e.key === 'Enter'){
    if(document.getElementById('loginForm').classList.contains('active')) doLogin();
    else doRegister();
  }
});
</script>

</body>
</html>
