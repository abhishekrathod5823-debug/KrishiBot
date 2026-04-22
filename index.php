<?php
// ============================================================
//  KrishiBot — Full Website + Database Proposal Submission
//  File: index.php
//  DB:   krishibot_db  |  Table: proposals
// ============================================================

 // run krishibot_db.sql first in phpMyAdmin

$con = mysqli_connect('localhost:3307', 'root', '', 'KrishiBot');

$success_msg = "";
$error_msg   = "";

// ── HANDLE FORM SUBMIT ──────────────────────────────────────
if (isset($_POST['sb'])) {

    $full_name = mysqli_real_escape_string($con, trim($_POST['full_name']));
    $enroll_no = mysqli_real_escape_string($con, trim($_POST['enroll_no']));
    $email     = mysqli_real_escape_string($con, trim($_POST['email']));
    $branch    = mysqli_real_escape_string($con, trim($_POST['branch']));
    $team_size = mysqli_real_escape_string($con, trim($_POST['team_size']));
    $approach  = mysqli_real_escape_string($con, trim($_POST['approach']));

    if (empty($full_name) || empty($enroll_no) || empty($email) || empty($branch) || empty($approach)) {
        $error_msg = "⚠️ Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "⚠️ Please enter a valid email address.";
    } else {
        $query = "INSERT INTO krishibottable(full_name, enroll_no, email, branch, team_size, approach)
                  VALUES ('$full_name', '$enroll_no', '$email', '$branch', '$team_size', '$approach')";
        $run = mysqli_query($con, $query);

        if ($run) {
            $success_msg = "✅ Your proposal has been submitted successfully! Please also meet Dr. N K Chavda at GCET before 29 April 2026.";
        } else {
            $error_msg = "❌ Data insert failed: " . mysqli_error($con);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KrishiBot – AI Chatbot for Farmer Engagement</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />
  <style>
    /* ── RESET & VARIABLES ─────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --green : #1a7a3c;
      --lime  : #7ec845;
      --earth : #c8843a;
      --cream : #f5f0e8;
      --dark  : #0f1f0f;
      --text  : #1c2b1c;
      --light : #e8f5e0;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--cream);
      color: var(--text);
      overflow-x: hidden;
    }

    /* ── NAVBAR ────────────────────────────────────────── */
    header {
      min-height: 100vh;
      background: var(--dark);
      display: grid;
      grid-template-rows: auto 1fr auto;
      position: relative;
      overflow: hidden;
    }

    header::before {
      content: '';
      position: absolute; inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.08'/%3E%3C/svg%3E");
      background-size: 200px;
      opacity: 0.35;
      pointer-events: none;
      z-index: 0;
    }

    header::after {
      content: '';
      position: absolute;
      width: 700px; height: 700px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(126,200,69,.18) 0%, transparent 70%);
      top: -100px; left: -150px;
      pointer-events: none;
      z-index: 0;
    }

    nav {
      position: relative; z-index: 10;
      display: flex; align-items: center; justify-content: space-between;
      padding: 1.6rem 5vw;
    }

    .logo {
      font-family: 'Syne', sans-serif;
      font-weight: 800; font-size: 1.5rem;
      color: var(--lime); letter-spacing: -0.02em;
    }
    .logo span { color: #fff; }

    nav ul { list-style: none; display: flex; gap: 2rem; }
    nav a {
      color: rgba(255,255,255,.65);
      text-decoration: none;
      font-size: .9rem; font-weight: 500;
      transition: color .2s;
    }
    nav a:hover { color: var(--lime); }

    .nav-cta {
      background: var(--lime); color: var(--dark) !important;
      padding: .5rem 1.2rem; border-radius: 50px;
      font-weight: 700 !important;
    }

    /* ── HERO BODY ─────────────────────────────────────── */
    .hero-body {
      position: relative; z-index: 5;
      display: flex; flex-direction: column; justify-content: center;
      padding: 4rem 5vw 2rem;
      max-width: 780px;
    }

    .hero-badge {
      display: inline-flex; align-items: center; gap: .5rem;
      background: rgba(126,200,69,.12);
      border: 1px solid rgba(126,200,69,.3);
      border-radius: 50px;
      color: var(--lime);
      font-size: .78rem; font-weight: 600; letter-spacing: .08em;
      padding: .35rem .9rem;
      margin-bottom: 1.8rem;
      width: fit-content;
      animation: fadeUp .8s ease both;
    }

    h1 {
      font-family: 'Syne', sans-serif;
      font-weight: 800; font-size: clamp(2.8rem, 6vw, 5.2rem);
      line-height: 1.05;
      color: #fff;
      animation: fadeUp .8s .1s ease both;
    }
    h1 em { color: var(--lime); font-style: normal; }

    .hero-sub {
      margin-top: 1.4rem;
      color: rgba(255,255,255,.6);
      font-size: 1.05rem; line-height: 1.7;
      max-width: 560px;
      animation: fadeUp .8s .2s ease both;
    }

    .deadline-chip-hero {
      margin-top: 2.2rem;
      display: inline-flex; align-items: center; gap: .7rem;
      background: rgba(200,132,58,.15);
      border: 1px solid rgba(200,132,58,.4);
      border-radius: 10px;
      padding: .75rem 1.2rem;
      color: #e8a55c;
      font-size: .9rem; font-weight: 500;
      animation: fadeUp .8s .3s ease both;
    }
    .deadline-chip-hero strong { font-weight: 700; color: #f0b870; }

    .hero-ctas {
      display: flex; gap: 1rem; flex-wrap: wrap;
      margin-top: 2.5rem;
      animation: fadeUp .8s .4s ease both;
    }

    .btn-primary {
      background: var(--lime); color: var(--dark);
      border: none; border-radius: 50px;
      padding: .85rem 2rem; font-size: .95rem; font-weight: 700;
      cursor: pointer; text-decoration: none;
      transition: transform .2s, box-shadow .2s;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 30px rgba(126,200,69,.35);
    }

    .btn-secondary {
      background: transparent;
      border: 1.5px solid rgba(255,255,255,.25);
      border-radius: 50px;
      padding: .85rem 2rem; font-size: .95rem; font-weight: 500;
      color: #fff; cursor: pointer; text-decoration: none;
      transition: border-color .2s, background .2s;
    }
    .btn-secondary:hover {
      border-color: var(--lime);
      background: rgba(126,200,69,.06);
    }

    /* ── PHONE MOCKUP ──────────────────────────────────── */
    .hero-visual {
      position: absolute; right: 5vw; bottom: 0; z-index: 5;
      width: min(320px, 36vw);
      animation: floatUp 1.2s .5s ease both, float 5s 2s ease-in-out infinite;
    }

    .phone-frame {
      background: #1a2a1a;
      border: 2px solid rgba(126,200,69,.2);
      border-radius: 32px;
      padding: 1rem;
      box-shadow: 0 30px 80px rgba(0,0,0,.6);
    }

    .phone-screen {
      background: #111811;
      border-radius: 22px;
      padding: 1.2rem 1rem;
      min-height: 360px;
      display: flex; flex-direction: column; gap: .9rem;
    }

    .chat-header-bar {
      display: flex; align-items: center; gap: .6rem;
      padding-bottom: .8rem;
      border-bottom: 1px solid rgba(255,255,255,.06);
    }
    .chat-avatar {
      width: 34px; height: 34px; border-radius: 50%;
      background: linear-gradient(135deg, var(--green), var(--lime));
      display: flex; align-items: center; justify-content: center;
      font-size: 1rem;
    }
    .chat-name { font-family: 'Syne', sans-serif; color: #fff; font-size: .82rem; font-weight: 700; }
    .chat-status { color: var(--lime); font-size: .68rem; }

    .msg { display: flex; flex-direction: column; gap: .15rem; }
    .bubble {
      border-radius: 16px;
      padding: .55rem .85rem;
      font-size: .72rem; line-height: 1.5;
      max-width: 88%;
    }
    .bubble.bot {
      background: rgba(126,200,69,.12);
      border: 1px solid rgba(126,200,69,.2);
      color: rgba(255,255,255,.85);
      align-self: flex-start;
      border-bottom-left-radius: 4px;
    }
    .bubble.user {
      background: var(--green);
      color: #fff;
      align-self: flex-end;
      border-bottom-right-radius: 4px;
    }
    .bubble.hi { color: var(--lime); font-weight: 600; }

    .typing-dots { display: flex; gap: 4px; align-items: center; padding: .4rem .85rem; }
    .typing-dots span {
      width: 6px; height: 6px; border-radius: 50%;
      background: var(--lime); opacity: .5;
      animation: blink 1.2s infinite;
    }
    .typing-dots span:nth-child(2) { animation-delay: .2s; }
    .typing-dots span:nth-child(3) { animation-delay: .4s; }

    .hero-scroll {
      position: relative; z-index: 5;
      padding: 1.5rem 5vw;
      display: flex; align-items: center; gap: .6rem;
      color: rgba(255,255,255,.3); font-size: .78rem; letter-spacing: .06em;
    }
    .scroll-line { width: 32px; height: 1px; background: rgba(255,255,255,.2); }

    /* ── SECTIONS ──────────────────────────────────────── */
    section { padding: 6rem 5vw; }

    .section-label {
      font-size: .75rem; font-weight: 700; letter-spacing: .14em;
      color: var(--green); text-transform: uppercase;
      margin-bottom: .6rem;
    }

    h2 {
      font-family: 'Syne', sans-serif;
      font-weight: 800; font-size: clamp(2rem, 4vw, 3rem);
      line-height: 1.1; color: var(--dark);
    }

    /* ── FEATURES GRID ─────────────────────────────────── */
    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 1.5rem;
      margin-top: 3.5rem;
    }

    .feat-card {
      background: #fff;
      border: 1.5px solid rgba(0,0,0,.07);
      border-radius: 20px;
      padding: 1.8rem;
      transition: transform .25s, box-shadow .25s, border-color .25s;
    }
    .feat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 50px rgba(26,122,60,.1);
      border-color: rgba(126,200,69,.4);
    }

    .feat-icon {
      width: 48px; height: 48px; border-radius: 14px;
      background: var(--light);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.4rem; margin-bottom: 1.2rem;
    }

    .feat-card h3 {
      font-family: 'Syne', sans-serif; font-weight: 700;
      font-size: 1.05rem; color: var(--dark); margin-bottom: .5rem;
    }
    .feat-card p { font-size: .88rem; color: #555; line-height: 1.65; }

    /* ── ARCHITECTURE ──────────────────────────────────── */
    .arch-section { background: var(--dark); }
    .arch-section h2 { color: #fff; }
    .arch-section .section-label { color: var(--lime); }

    .arch-flow {
      display: flex; align-items: center; flex-wrap: wrap;
      gap: 0; margin-top: 3rem;
    }

    .arch-node {
      flex: 1; min-width: 150px;
      background: rgba(255,255,255,.04);
      border: 1px solid rgba(255,255,255,.1);
      border-radius: 16px;
      padding: 1.4rem 1rem;
      text-align: center;
      transition: background .2s, border-color .2s;
    }
    .arch-node:hover {
      background: rgba(126,200,69,.08);
      border-color: rgba(126,200,69,.3);
    }
    .arch-node .icon { font-size: 1.8rem; margin-bottom: .6rem; }
    .arch-node h4 { font-family: 'Syne', sans-serif; color: #fff; font-size: .85rem; font-weight: 700; }
    .arch-node p { color: rgba(255,255,255,.45); font-size: .73rem; margin-top: .3rem; line-height: 1.5; }

    .arch-arrow {
      color: var(--lime); font-size: 1.4rem;
      padding: 0 .5rem; flex-shrink: 0;
    }

    /* ── CTA / FORM SECTION ────────────────────────────── */
    .cta-section {
      background: linear-gradient(135deg, var(--green) 0%, #0d4d22 100%);
      text-align: center;
    }
    .cta-section h2 { color: #fff; }
    .cta-section > p {
      color: rgba(255,255,255,.7);
      margin: 1rem auto 2rem;
      max-width: 520px; line-height: 1.7;
    }

    .deadline-chip-cta {
      display: inline-block;
      background: rgba(255,255,255,.1);
      border: 1px solid rgba(255,255,255,.2);
      border-radius: 50px;
      padding: .5rem 1.4rem; margin-bottom: 1.6rem;
      color: #ffd090; font-size: .88rem; font-weight: 600;
    }

    /* ── ALERT BOXES ───────────────────────────────────── */
    .alert {
      max-width: 560px; margin: 0 auto 1.2rem;
      padding: .9rem 1.2rem;
      border-radius: 12px;
      font-size: .88rem; font-weight: 500;
      text-align: left;
    }
    .alert-success { background: #d4edda; border: 1px solid #b8dfc4; color: #155724; }
    .alert-error   { background: #f8d7da; border: 1px solid #f1aeb5; color: #842029; }

    /* ── FORM CARD ─────────────────────────────────────── */
    .form-wrap {
      max-width: 560px; margin: 0 auto;
      background: #fff;
      border-radius: 24px;
      padding: 2.5rem;
      box-shadow: 0 20px 60px rgba(0,0,0,.2);
      text-align: left;
    }

    .form-wrap h3 {
      font-family: 'Syne', sans-serif; font-weight: 700;
      font-size: 1.2rem; margin-bottom: 1.5rem;
      color: var(--dark); text-align: center;
    }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

    .field { display: flex; flex-direction: column; gap: .4rem; margin-bottom: 1rem; }
    .field label { font-size: .8rem; font-weight: 600; color: #555; }

    .field input,
    .field select,
    .field textarea {
      border: 1.5px solid #e0e0e0;
      border-radius: 10px;
      padding: .65rem .9rem;
      font-size: .9rem;
      font-family: 'DM Sans', sans-serif;
      color: var(--text);
      transition: border-color .2s;
      outline: none;
      width: 100%;
    }
    .field input:focus,
    .field select:focus,
    .field textarea:focus { border-color: var(--green); }
    .field textarea { resize: vertical; min-height: 95px; }

    .submit-btn {
      width: 100%;
      background: var(--green); color: #fff;
      border: none; border-radius: 12px;
      padding: .9rem; font-size: .95rem; font-weight: 700;
      font-family: 'Syne', sans-serif;
      cursor: pointer;
      transition: background .2s, transform .15s;
      margin-top: .4rem;
    }
    .submit-btn:hover { background: #15612f; transform: translateY(-1px); }

    /* ── FOOTER ────────────────────────────────────────── */
    footer {
      background: var(--dark);
      padding: 2.5rem 5vw;
      display: flex; align-items: center; justify-content: space-between;
      flex-wrap: wrap; gap: 1rem;
    }
    footer p { color: rgba(255,255,255,.3); font-size: .8rem; }
    .footer-logo { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.1rem; color: var(--lime); }
    .footer-logo span { color: rgba(255,255,255,.4); }

    /* ── ANIMATIONS ────────────────────────────────────── */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes floatUp {
      from { opacity: 0; transform: translateY(40px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50%       { transform: translateY(-10px); }
    }
    @keyframes blink {
      0%, 80%, 100% { opacity: .5; transform: scale(1); }
      40%            { opacity: 1; transform: scale(1.3); }
    }

    /* ── SUCCESS OVERLAY (shown after submit) ──────────── */
    .success-overlay {
      display: none;
      position: fixed; inset: 0;
      background: rgba(0,0,0,.6);
      z-index: 999;
      align-items: center; justify-content: center;
    }
    .success-overlay.show { display: flex; }
    .success-card {
      background: #fff; border-radius: 24px;
      padding: 3rem 2.5rem; text-align: center;
      max-width: 420px; width: 90%;
      animation: fadeUp .4s ease;
    }
    .check-circle {
      width: 72px; height: 72px; border-radius: 50%;
      background: #d4edda;
      display: flex; align-items: center; justify-content: center;
      font-size: 2rem; margin: 0 auto 1.2rem;
    }
    .success-card h2 {
      font-family: 'Syne', sans-serif; font-size: 1.5rem;
      color: var(--dark); margin-bottom: .6rem;
    }
    .success-card p { color: #555; font-size: .9rem; line-height: 1.6; }
    .close-btn {
      margin-top: 1.8rem;
      background: var(--green); color: #fff;
      border: none; border-radius: 12px;
      padding: .75rem 2rem; font-weight: 700;
      font-family: 'Syne', sans-serif;
      cursor: pointer; transition: background .2s;
    }
    .close-btn:hover { background: #15612f; }

    /* ── RESPONSIVE ────────────────────────────────────── */
    @media (max-width: 768px) {
      .hero-visual { display: none; }
      nav ul { display: none; }
      .form-row { grid-template-columns: 1fr; }
      .arch-arrow { display: none; }
      .arch-flow { gap: 1rem; }
    }
  </style>
</head>
<body>

<?php if (!empty($success_msg)): ?>
<!-- ── SUCCESS OVERLAY ──────────────────────────────────── -->
<div class="success-overlay show" id="successOverlay">
  <div class="success-card">
    <div class="check-circle">✅</div>
    <h2>Proposal Submitted!</h2>
    <p><?= htmlspecialchars($success_msg) ?></p>
    <button class="close-btn" onclick="document.getElementById('successOverlay').classList.remove('show')">
      Close ✕
    </button>
  </div>
</div>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  HERO                                                   -->
<!-- ═══════════════════════════════════════════════════════ -->
<header>
  <nav>
    <div class="logo">Krishi<span>Bot</span></div>
    <ul>
      <li><a href="#features">Features</a></li>
      <li><a href="#architecture">Architecture</a></li>
      <li><a href="#contact">Submit Proposal</a></li>
      <li><a href="#contact" class="nav-cta">Join Project</a></li>
    </ul>
  </nav>

  <div class="hero-body">
    <div class="hero-badge">🌾 Project Proposal — Ahmedabad Company</div>
    <h1>Multilingual <em>AI Chatbot</em><br>for Farmer Engagement</h1>
    <p class="hero-sub">
      A WhatsApp-based conversational AI powered by NLP — helping farmers access
      information, submit data, and receive support in their own language, anytime.
    </p>
    <div class="deadline-chip-hero">
      📅 Proposal Deadline: &nbsp;<strong>29 April 2026</strong>&nbsp; · Dr. N K Chavda, GCET
    </div>
    <div class="hero-ctas">
      <a href="#contact" class="btn-primary">Submit Your Proposal</a>
      <a href="#features" class="btn-secondary">Explore Features</a>
    </div>
  </div>

  <!-- Floating Phone Mockup -->
  <div class="hero-visual">
    <div class="phone-frame">
      <div class="phone-screen">
        <div class="chat-header-bar">
          <div class="chat-avatar">🌾</div>
          <div>
            <div class="chat-name">KrishiBot</div>
            <div class="chat-status">● Online</div>
          </div>
        </div>
        <div class="msg">
          <div class="bubble bot hi">નમસ્તે! હું KrishiBot છું 🌱</div>
          <div class="bubble bot">How can I help you today? Ask me about crops, weather, or market prices.</div>
        </div>
        <div class="msg">
          <div class="bubble user">What's the price of wheat today?</div>
        </div>
        <div class="msg">
          <div class="bubble bot">🌾 Today's MSP for wheat: <strong>₹2,275/quintal</strong>. Nearest mandi: Ahmedabad APMC.</div>
        </div>
        <div class="msg">
          <div class="bubble user">મારા ખેતરમાં પાણીની સમસ્યા છે</div>
        </div>
        <div class="bubble bot" style="display:flex;align-items:center;">
          <div class="typing-dots"><span></span><span></span><span></span></div>
        </div>
      </div>
    </div>
  </div>

  <div class="hero-scroll">
    <div class="scroll-line"></div>
    SCROLL TO EXPLORE
  </div>
</header>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  FEATURES                                               -->
<!-- ═══════════════════════════════════════════════════════ -->
<section id="features">
  <div class="section-label">Core Capabilities</div>
  <h2>Everything a farmer<br>needs — in one chat</h2>

  <div class="features-grid">
    <div class="feat-card">
      <div class="feat-icon">🗣️</div>
      <h3>Multilingual NLP</h3>
      <p>Supports Hindi, Gujarati, and English. Farmers can type or speak in their native language and get accurate responses.</p>
    </div>
    <div class="feat-card">
      <div class="feat-icon">📱</div>
      <h3>WhatsApp Interface</h3>
      <p>Zero learning curve. Integrated directly into WhatsApp — voice messages, text, and quick-reply buttons all supported.</p>
    </div>
    <div class="feat-card">
      <div class="feat-icon">🎙️</div>
      <h3>Voice &amp; Text Input</h3>
      <p>Farmers who can't type can speak. Automatic speech recognition converts voice to text before processing.</p>
    </div>
    <div class="feat-card">
      <div class="feat-icon">🔒</div>
      <h3>Secure Data Architecture</h3>
      <p>End-to-end encryption, role-based access control, and GDPR-compliant farmer data storage.</p>
    </div>
    <div class="feat-card">
      <div class="feat-icon">📊</div>
      <h3>Analytics Dashboard</h3>
      <p>Real-time insights on farmer queries, crop data trends, regional issues, and chatbot performance metrics.</p>
    </div>
    <div class="feat-card">
      <div class="feat-icon">🔗</div>
      <h3>System Integration</h3>
      <p>Connects with government APIs, APMC market price feeds, weather services, and agri-advisory databases.</p>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  ARCHITECTURE                                           -->
<!-- ═══════════════════════════════════════════════════════ -->
<section id="architecture" class="arch-section">
  <div class="section-label">Technical Architecture</div>
  <h2>How it all works</h2>

  <div class="arch-flow">
    <div class="arch-node">
      <div class="icon">📱</div>
      <h4>WhatsApp</h4>
      <p>Farmer sends voice or text via WhatsApp Business API</p>
    </div>
    <div class="arch-arrow">→</div>
    <div class="arch-node">
      <div class="icon">🧠</div>
      <h4>NLP Engine</h4>
      <p>Language detection, intent classification, entity extraction</p>
    </div>
    <div class="arch-arrow">→</div>
    <div class="arch-node">
      <div class="icon">⚙️</div>
      <h4>Backend API</h4>
      <p>Business logic, query routing, data fetching</p>
    </div>
    <div class="arch-arrow">→</div>
    <div class="arch-node">
      <div class="icon">🗄️</div>
      <h4>Secure DB</h4>
      <p>Encrypted farmer profiles, transaction logs, history</p>
    </div>
    <div class="arch-arrow">→</div>
    <div class="arch-node">
      <div class="icon">📊</div>
      <h4>Dashboard</h4>
      <p>Admin analytics, reporting, and system monitoring</p>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  PROPOSAL FORM  (with live PHP + DB)                    -->
<!-- ═══════════════════════════════════════════════════════ -->
<section id="contact" class="cta-section">
  <div class="deadline-chip-cta">⏰ Proposal Deadline: 29 April 2026</div>
  <h2>Ready to build this?</h2>
  <p>Students or groups interested in this real-world industry project can submit their proposal below.
     Contact Dr. N K Chavda at GCET – The CVM University for details.</p>

  <!-- PHP error alert (shown inline above the form) -->
  <?php if (!empty($error_msg)): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error_msg) ?></div>
  <?php endif; ?>

  <!-- FORM ─────────────────────────────────────────────── -->
  <div class="form-wrap">
    <h3>Submit Your Interest</h3>

    <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>#contact" method="POST">

      <div class="form-row">
        <div class="field">
          <label for="full_name">Full Name *</label>
          <input type="text" id="full_name" name="full_name"
                 placeholder="Your full name" required
                 value="<?= isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : '' ?>" />
        </div>
        <div class="field">
          <label for="enroll_no">Enrollment No. *</label>
          <input type="text" id="enroll_no" name="enroll_no"
                 placeholder="e.g. 21CE001" required
                 value="<?= isset($_POST['enroll_no']) ? htmlspecialchars($_POST['enroll_no']) : '' ?>" />
        </div>
      </div>

      <div class="field">
        <label for="email">Email Address *</label>
        <input type="email" id="email" name="email"
               placeholder="you@gcet.edu.in" required
               value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" />
      </div>

      <div class="form-row">
        <div class="field">
          <label for="branch">Branch / Department *</label>
          <input type="text" id="branch" name="branch"
                 placeholder="e.g. Computer Engineering" required
                 value="<?= isset($_POST['branch']) ? htmlspecialchars($_POST['branch']) : '' ?>" />
        </div>
        <div class="field">
          <label for="team_size">Team Size</label>
          <select id="team_size" name="team_size">
            <?php
            $sizes = ['Individual','2 members','3 members','4 members','5 members'];
            foreach ($sizes as $s) {
                $sel = (isset($_POST['team_size']) && $_POST['team_size'] === $s) ? 'selected' : '';
                echo "<option value=\"$s\" $sel>$s</option>";
            }
            ?>
          </select>
        </div>
      </div>

      <div class="field">
        <label for="approach">Brief Proposal / Approach *</label>
        <textarea id="approach" name="approach" required
                  placeholder="Describe your approach, key technologies you plan to use, and why your team is a good fit..."><?= isset($_POST['approach']) ? htmlspecialchars($_POST['approach']) : '' ?></textarea>
      </div>

      <button type="submit" name="sb" class="submit-btn">Submit Proposal →</button>

    </form>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  FOOTER                                                 -->
<!-- ═══════════════════════════════════════════════════════ -->
<footer>
  <div class="footer-logo">Krishi<span>Bot</span></div>
  <p>Industry project by a company in Ahmedabad · Guided by Dr. N K Chavda, GCET – The CVM University</p>
  <p>📞 +91 94274 94599</p>
</footer>

</body>
</html>
