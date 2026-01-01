<?php
// privacy.php
// If you already have a header/footer system, you can include them instead of full HTML.
// Example: include 'header.php'; ... include 'footer.php';
?>
<!DOCTYPE html>
<html lang="si">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Privacy Policy</title>

  <!-- Google font (optional) -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --bg1: #031027; /* deep navy */
      --bg2: #062B5A; /* deep-blue mix */
      --accent: #2ec4b6; /* subtle teal accent */
      --card: rgba(255,255,255,0.06);
      --glass-border: rgba(255,255,255,0.08);
      --text-light: #EAF2FF;
      --muted: #B8D0FF;
      --radius: 14px;
    }

    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family: 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: linear-gradient(160deg, var(--bg1) 0%, var(--bg2) 60%);
      color:var(--text-light);
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:32px;
    }

    /* Top-left back button container (fixed) */
    .top-back {
      position: fixed;
      left: 18px;
      top: 18px;
      z-index: 60;
    }
    .back-btn{
      display:inline-flex;
      align-items:center;
      gap:10px;
      padding:10px 14px;
      border-radius:12px;
      background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.02));
      border:1px solid rgba(255,255,255,0.06);
      color:var(--text-light);
      font-weight:600;
      text-decoration:none;
      backdrop-filter: blur(6px) saturate(120%);
      box-shadow: 0 6px 18px rgba(2,6,23,0.6);
      transition: transform .14s ease, box-shadow .14s ease;
      cursor:pointer;
    }
    .back-btn:hover{ transform: translateY(-3px); box-shadow: 0 10px 28px rgba(2,6,23,0.7); }
    .back-icon{
      width:18px;height:18px;display:inline-block;
      transform: translateX(-1px);
    }

    /* Main card */
    .container{
      width:100%;
      max-width:980px;
      margin: 16px;
      border-radius: var(--radius);
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border:1px solid var(--glass-border);
      padding:28px;
      box-shadow: 0 10px 40px rgba(2,8,30,0.6), inset 0 1px 0 rgba(255,255,255,0.02);
      position:relative;
      overflow:hidden;
      animation: floatIn .45s ease both;
    }

    /* subtle decorative gradient shapes */
    .container::before{
      content:"";
      position:absolute;
      right:-120px;
      top:-80px;
      width:420px;height:420px;
      background: radial-gradient(circle at 20% 20%, rgba(46,196,182,0.07), transparent 20%),
                  linear-gradient(45deg, rgba(20,60,160,0.12), rgba(5,18,48,0.3));
      transform: rotate(12deg);
      filter: blur(30px);
      pointer-events:none;
    }

    header.page-head{
      display:flex;
      align-items:flex-start;
      gap:18px;
      margin-bottom:18px;
    }
    .logo-badge{
      min-width:64px;
      height:64px;
      border-radius:12px;
      background: linear-gradient(135deg, rgba(46,196,182,0.12), rgba(120,160,255,0.08));
      display:flex;align-items:center;justify-content:center;
      font-weight:700;font-size:18px;color:var(--text-light);
      border:1px solid rgba(255,255,255,0.04);
    }
    h1{
      margin:0;
      font-size:20px;
      letter-spacing:-0.2px;
    }
    p.lead{
      margin:6px 0 0 0;
      color:var(--muted);
      font-size:14px;
    }

    /* content area */
    .policy-body{
      margin-top:12px;
      line-height:1.7;
      color: #dfefff;
      font-size:15px;
      max-height:60vh;
      overflow:auto;
      padding-right:8px;
    }
    .policy-body h2{
      margin-top:18px;
      font-size:16px;
      color:var(--text-light);
    }
    .policy-body ul{padding-left:20px}
    .policy-body a{color:var(--accent); text-decoration:underline;}

    /* footer */
    .policy-footer{
      margin-top:20px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:12px;
      color:var(--muted);
      font-size:13px;
    }

    /* small screens */
    @media (max-width:640px){
      .container{ padding:18px; border-radius:12px; }
      .logo-badge{ min-width:52px; height:52px; font-size:16px; }
      h1{ font-size:18px; }
      .policy-body{ max-height:55vh; font-size:14px; }
      .top-back{ left:12px; top:12px; }
    }

    @keyframes floatIn {
      from{ transform: translateY(10px); opacity:0; }
      to{ transform: translateY(0); opacity:1; }
    }
  </style>
</head>
<body>
  <!-- Back button (top-left) -->
  <div class="top-back" role="navigation" aria-label="Back to home">
    <button class="back-btn" onclick="window.location.href='index.php';" aria-label="Back to Home">
      <!-- simple left arrow SVG -->
      <svg class="back-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      Back
    </button>
  </div>

  <main class="container" role="main" aria-labelledby="policy-title">
    <header class="page-head">
      <div class="logo-badge" aria-hidden="true">PRIV</div>
      <div>
        <h1 id="policy-title">Privacy Policy</h1>
        <p class="lead">Your privacy matters — this page explains how we collect and use your data.</p>
      </div>
    </header>

    <section class="policy-body" aria-label="Privacy policy content">
      <!-- ======== PASTE YOUR PRIVACY POLICY CONTENT BELOW THIS LINE ======== -->
      <!-- You can paste raw HTML (paragraphs, lists, links). If plain text, wrap in <p>..</p> -->
      <h2>Introduction</h2>
      <p>Me hema demaṭa oyāge privacy sambandha vivara dengannē kiyala kiyawē. Oyāṭa eya hoyaganna puluwan.</p>

      <h2>Information we collect</h2>
      <ul>
        <li>Personal data you provide directly (e.g., name, email)</li>
        <li>Automatic data (cookies, IP address, device info)</li>
      </ul>

      <h2>How we use data</h2>
      <p>Mehemai upayog karanne: service delivery, improvements, communications, security.</p>

      <h2>Contact</h2>
      <p>For questions, email: <a href="mailto:privacy@yourdomain.com">privacy@yourdomain.com</a></p>
      <!-- ======== PASTE YOUR PRIVACY POLICY CONTENT ABOVE THIS LINE ======== -->
    </section>

    <div class="policy-footer">
      <div>Last updated: <strong>October 27, 2025</strong></div>
      <div>© <span id="year"></span> Your Site</div>
    </div>
  </main>

  <script>
    // Auto year
    document.getElementById('year').textContent = new Date().getFullYear();

    // Optional: keyboard friendly back (Esc or Alt+←)
    window.addEventListener('keydown', function(e){
      if (e.key === 'Escape') window.location.href = 'index.php';
    });
  </script>
</body>
</html>
