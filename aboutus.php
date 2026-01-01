<?php
// about.php
// Paste into your project as about.php. Click the Back button to return to index.php.
?>
<!DOCTYPE html>
<html lang="si">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>About Us - අප ගැන</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg1: #031027;
      --bg2: #062B5A;
      --accent: #2ec4b6;
      --card: rgba(255,255,255,0.04);
      --glass-border: rgba(255,255,255,0.06);
      --text-light: #EAF2FF;
      --muted: #B8D0FF;
      --radius:14px;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family: 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: linear-gradient(160deg, var(--bg1) 0%, var(--bg2) 60%);
      color:var(--text-light);
      display:flex;
      align-items:center;
      justify-content:center;
      padding:28px;
    }

    .top-back{ position: fixed; left:18px; top:18px; z-index:60 }
    .back-btn{ display:inline-flex; align-items:center; gap:10px; padding:10px 14px; border-radius:12px;
      background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.02));
      border:1px solid rgba(255,255,255,0.06); color:var(--text-light); font-weight:600; text-decoration:none;
      backdrop-filter: blur(6px) saturate(120%); box-shadow:0 6px 18px rgba(2,6,23,0.6); cursor:pointer;
    }
    .back-btn:hover{ transform:translateY(-3px); box-shadow:0 10px 28px rgba(2,6,23,0.7) }

    .wrap{ width:100%; max-width:1100px; padding:28px; border-radius:var(--radius); background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01)); border:1px solid var(--glass-border); box-shadow:0 12px 48px rgba(2,8,30,0.6); position:relative; overflow:hidden }
    .wrap::before{ content:''; position:absolute; right:-120px; top:-80px; width:420px;height:420px; background: radial-gradient(circle at 20% 20%, rgba(46,196,182,0.06), transparent 20%), linear-gradient(45deg, rgba(20,60,160,0.10), rgba(5,18,48,0.28)); transform:rotate(12deg); filter:blur(30px); pointer-events:none }

    header{ display:flex; gap:18px; align-items:center }
    .logo{ min-width:72px; height:72px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:18px; background: linear-gradient(135deg, rgba(46,196,182,0.12), rgba(120,160,255,0.08)); border:1px solid rgba(255,255,255,0.04) }
    h1{ margin:0; font-size:22px }
    p.lead{ margin:6px 0 0 0; color:var(--muted) }

    .content{ display:grid; grid-template-columns: 1fr 360px; gap:22px; margin-top:18px }
    .panel{ background: rgba(255,255,255,0.02); border-radius:12px; padding:18px; border:1px solid rgba(255,255,255,0.02) }

    .mission h2, .team h2, .values h2{ margin-top:0 }
    .mission p{ line-height:1.7; color:#dfefff }

    .values ul{ padding-left:18px }

    .team-grid{ display:grid; grid-template-columns:repeat(2,1fr); gap:12px }
    .member{ display:flex; gap:12px; align-items:center }
    .avatar{ width:56px; height:56px; border-radius:10px; background:linear-gradient(135deg, rgba(255,255,255,0.03), rgba(255,255,255,0.02)); display:flex; align-items:center; justify-content:center; font-weight:700; color:var(--text-light); border:1px solid rgba(255,255,255,0.03) }
    .member h4{ margin:0; font-size:14px }
    .member p{ margin:2px 0 0 0; font-size:13px; color:var(--muted) }

    .cta{ display:flex; flex-direction:column; gap:12px }
    .btn{ padding:10px 12px; border-radius:10px; text-align:center; font-weight:600; cursor:pointer; border:1px solid rgba(255,255,255,0.06); backdrop-filter: blur(6px) }
    .btn-primary{ background: linear-gradient(90deg, var(--accent), #4aa3ff); color:#072022 }
    .btn-ghost{ background:transparent; color:var(--text-light) }

    .meta{ margin-top:12px; font-size:13px; color:var(--muted) }

    footer{ margin-top:18px; display:flex; justify-content:space-between; align-items:center; color:var(--muted); font-size:13px }

    @media (max-width:900px){ .content{ grid-template-columns:1fr } .team-grid{ grid-template-columns:1fr 1fr } }
    @media (max-width:640px){ body{ padding:16px } .logo{ min-width:56px; height:56px } .team-grid{ grid-template-columns:1fr } }
  </style>
</head>
<body>
  <div class="top-back">
    <button class="back-btn" onclick="window.location.href='index.php';" aria-label="Back to Home">
      <svg style="width:18px;height:18px;transform:translateX(-1px);" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
      Back
    </button>
  </div>

  <main class="wrap" role="main" aria-labelledby="about-title">
    <header>
      <div class="logo">US</div>
      <div>
        <h1 id="about-title">අප ගැන — About Us</h1>
        <p class="lead">ඔබට වටිනා අත්දැකීම් සපයන්න අපි මෙහි. අපගේ දැක්ම, තේරුම සහ කණ්ඩායම පහතින් බලන්න.</p>
      </div>
    </header>

    <div class="content">
      <section class="panel">
        <div class="mission">
          <h2>Mission (මෙහෙවර)</h2>
          <p>අපේ මෙහෙවරයි: ප්‍රයෝජනවත්, ආරක්ෂිත සහ පහසු වෙබ් සේවාවන් ඔයාලට සැපයීම. තාක්ෂණික විසඳුම්, හොඳ පරිශීලක අත්දැකීම් සහ පෞද්ගලිකත්වය අපේ ප්‍රාථමිකතා වේ.</p>
        </div>

        <div class="values" style="margin-top:14px">
          <h2>Values (අගය)</h2>
          <ul>
            <li>පාරිභෝගික අවශ්‍යතා ප්‍රථම</li>
            <li>පාලනය සහ දත්ත සුරක්ෂිතතාව</li>
            <li>ප්‍රගතිශීලී හා නිර්මාණශීලී සිතුවිලි</li>
            <li>විකසනය සඳහා ස්ථිර අයුරු</li>
          </ul>
        </div>

        <div class="meta">සැපයුම්: වෙබ්, UX/UI, සහාය සේවා • භාෂාව: සිංහල / English</div>
      </section>

      <aside class="panel">
        <div style="display:flex; justify-content:space-between; align-items:center">
          <h3 style="margin:0">Team</h3>
          <small style="color:var(--muted)">ඔබට හොඳ අණුභාවයක්</small>
        </div>

        <div class="team" style="margin-top:12px">
          <div class="team-grid">
            <div class="member">
              <div class="avatar">A</div>
              <div>
                <h4>Amara Silva</h4>
                <p>Founder & CEO</p>
              </div>
            </div>

            <div class="member">
              <div class="avatar">K</div>
              <div>
                <h4>Kamal Perera</h4>
                <p>Lead Developer</p>
              </div>
            </div>

            <div class="member">
              <div class="avatar">N</div>
              <div>
                <h4>Nadeesha Fernando</h4>
                <p>Product Designer</p>
              </div>
            </div>

            <div class="member">
              <div class="avatar">S</div>
              <div>
                <h4>Saman Wick</h4>
                <p>Support</p>
              </div>
            </div>

          </div>
        </div>

        <div class="cta">
          <a class="btn btn-primary" href="contact.php">Contact Us</a>
          <button class="btn btn-ghost" onclick="window.location.href='privacy.php'">Privacy Policy</button>
        </div>

      </aside>
    </div>

    <footer>
      <div>© <span id="year"></span> Your Site</div>
      <div class="meta">Last updated: <strong>October 27, 2025</strong></div>
    </footer>
  </main>

  <script>
    document.getElementById('year').textContent = new Date().getFullYear();
    window.addEventListener('keydown', function(e){ if(e.key==='Escape') window.location.href='index.php'; });
  </script>
</body>
</html>
