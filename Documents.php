<?php /* Converted from Documents.html */ ?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['uploaded_file'])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["uploaded_file"]["name"]);
    if (move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], $target_file)) {
        echo "<p style='color: green;'>File uploaded successfully.</p>";
    } else {
        echo "<p style='color: red;'>Error uploading file.</p>";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Documents — EduTrack</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
  /* Inlined css/Documents.css */
  :root{
  --white:#ffffff;
  --page-bg:#F4FBFF; /* light cyan page background */
  --bubble-1:#D7F3FF;
  --bubble-2:#ACEBFF;
  --panel-dark:#243345; /* dark panel */
  --panel-accent:#00BFFF; /* bright cyan outline */
  --panel-inner:#22333f;
  --row-bg:#E9E9E9; /* light grey row background */
  --status-cleared:#9AF2B4; /* green */
  --status-missing:#FF8A8A; /* red */
  --status-border:#2e8b57;
  --muted-border:#9F9F9F;
  --text:#111111;
  --upload:#00B4FF;
  font-family:'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, Arial;
}
*{box-sizing:border-box}
html,body{height:100%;margin:0;background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);color:var(--text);font-family:'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, Arial;font-size:16px; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;}

/* header/nav */
.site-header{padding:18px}
.topbar{max-width:1100px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;padding:8px 14px;background:var(--white);border-radius:28px;border:1px solid rgba(0,0,0,0.06)}
.nav-list{list-style:none;margin:0;padding:0;display:flex;gap:16px;align-items:center}
.nav-list a{display:inline-block;padding:10px 14px;border-radius:18px;background:var(--white);border:1px solid rgba(0,0,0,0.06);text-decoration:none;color:var(--text);font-weight:600}
.nav-list .active a{border-bottom:3px solid var(--text);padding-bottom:8px}
.top-controls{display:flex;gap:12px}
.control-btn{background:var(--white);border:1px solid rgba(0,0,0,0.06);padding:8px;border-radius:18px}

/* Dashboard-style topnav variables (fallbacks that map to existing palette) */
:root {
  --card-border: rgba(16, 24, 40, 0.07);
  --surface: var(--white);
  --text: var(--text);
  --muted-text: rgba(0,0,0,0.45);
  --glass-shadow: 0 6px 18px rgba(16, 24, 40, 0.06);
}

/* Dashboard top navigation pill (copied/adapted) */
.topnav {
  display: grid;
  grid-template-columns: auto 1fr auto;
  align-items: center;
  gap: 24px;
  margin: 12px auto 28px;
  max-width: 980px;
  padding: 12px 20px;
  border-radius: 999px;
  border: 1px solid var(--card-border);
  background: rgb(0, 184, 255);
  box-shadow: var(--glass-shadow);
  position: relative;
  z-index: 10;
}

.topnav .nav-left { display:flex; align-items:center; gap:20px; grid-column:1 / 2; }
.topnav .nav-links { list-style:none; margin:0; padding:0; display:flex; gap:22px; }
.topnav .nav-links li { padding:8px 12px; border-radius:999px; color:var(--muted-text); transition: all 0.16s ease; }
.topnav .nav-links li:hover { color:var(--text); transform: translateY(-2px); }
.topnav .nav-links li.active { background:var(--surface); font-weight:700; box-shadow:var(--glass-shadow); color:var(--text); }

.topnav .nav-center { justify-self:center; display:flex; align-items:center; gap:12px }
.topnav .nav-right { display:flex; align-items:center; gap:12px; grid-column:3 / 4 }

.topnav .icon-btn { background:var(--surface); border:1px solid var(--card-border); padding:8px; border-radius:999px; position:relative }
.topnav .icon-btn .badge { position:absolute; top:-6px; right:-6px; background:#ffb020; color:#fff; border-radius:8px; padding:2px 6px; font-size:11px }

.topnav .avatar { background:var(--surface); border:1px solid var(--card-border); padding:4px; border-radius:999px; display:inline-flex; align-items:center; justify-content:center }
.topnav .avatar img { height:28px; width:28px; border-radius:50%; display:block; object-fit:cover }

@media (max-width:760px) {
  .topnav { gap:12px; padding:10px; max-width:92vw }
  .topnav .nav-links li { padding:8px 10px }
}

/* Make navigation typography match Dashboard */
.topnav,
.topnav .nav-links,
.topnav .nav-links li,
.topnav .nav-links a {
  font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
}

.topnav .nav-links a {
  display: block;
  color: inherit;
  text-decoration: none;
  font-weight: 600;
  line-height: 1;
}

.topnav .nav-links li.active a {
  font-weight: 700;
}

/* Site logo (match Dashboard sizes and style) */
.site-logo {
  position: fixed;
  left: 18px;
  top: 12px;
  z-index: 50;
}

.site-logo img {
  max-height: clamp(72px, 12vw, 140px);
  display: block;
  border-radius: 14px;
  background: var(--surface);
  padding: 10px;
  border: 3px solid rgba(255, 255, 255, 0.95);
  box-shadow: 0 28px 60px rgba(16, 24, 40, 0.18);
  transition: height 0.18s ease;
}


/* page container */
.page{max-width:1200px;margin:18px auto;padding:18px;position:relative;min-height:600px}

/* bubbles */
.bubbles{position:absolute;inset:0;pointer-events:none;z-index:0}
.bubble{position:absolute;border-radius:50%;opacity:0.92;box-shadow:0 10px 30px rgba(31,138,184,0.12);border:4px solid rgba(255,255,255,0.32)}
.b1{width:420px;height:420px;left:20px;top:8px;background:var(--bubble-2)}
.b2{width:240px;height:240px;right:28px;top:32px;background:var(--bubble-1)}
.b3{width:180px;height:180px;left:140px;top:220px;background:var(--bubble-1)}
.b4{width:300px;height:300px;right:80px;bottom:40px;background:var(--bubble-2)}
.b5{width:140px;height:140px;left:260px;bottom:80px;background:var(--bubble-1)}

/* stage (outer white framed area) */
.stage{display:flex;justify-content:center;align-items:center;padding:48px;position:relative;z-index:0}
.stage-inner{width:86%;background:var(--white);border:1px solid rgba(0,0,0,0.12);box-shadow:0 0 0 6px rgba(0,0,0,0.02);padding:28px;position:relative;z-index:3}

/* inner dark panel with cyan rounded border */
.panel{padding:18px;border-radius:12px;position:relative;z-index:4}
.panel-inner{background:var(--panel-dark);border-radius:14px;padding:34px;border:6px solid var(--panel-accent);box-shadow:0 6px 18px rgba(0,0,0,0.12);display:flex;flex-direction:column;gap:18px;position:relative;z-index:5}

/* Rows */
.row{display:grid;grid-template-columns:1fr 160px 110px;align-items:center;background:var(--row-bg);padding:10px 16px;border-radius:8px;gap:12px}
.row + .row{margin-top:12px}
.row-label{font-weight:600;font-family:'Poppins', sans-serif;}
.row-bar{display:flex;justify-content:center}
.bar{display:inline-block;height:18px;width:80px;border-radius:4px;border:2px solid rgba(0,0,0,0.06)}
.bar.filled{background:var(--status-cleared);border-color:#6fbf7f}
.bar.missing{background:var(--status-missing);border-color:#d85b5b}

.row-status{display:inline-block;padding:6px 10px;border-radius:12px;font-weight:700;text-align:center;border:2px solid rgba(0,0,0,0.06)}
.row-status.status-cleared{background:var(--status-cleared);color:#0b5a2d;border-color:#0b5a2d}
.row-status.status-missing{background:var(--status-missing);color:#7a1616;border-color:#7a1616}

/* Upload button centered */
.upload-wrap{display:flex;justify-content:center;margin-top:22px}
.upload-btn{background:var(--upload);color:var(--white);padding:12px 48px;border-radius:6px;border:none;font-weight:700;cursor:pointer;font-family:'Poppins', sans-serif;transition: all 0.3s ease; position: relative; overflow: hidden;}
.upload-btn:hover{transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0, 180, 255, 0.4); background: linear-gradient(135deg, #00B4FF, #0099CC);}
.upload-btn:active{transform: translateY(0);}

/* Row animations */
.row{transition: all 0.3s ease; animation: fadeInUp 0.6s ease-out forwards; opacity: 0;}
.row:nth-child(1){animation-delay: 0.1s;}
.row:nth-child(2){animation-delay: 0.2s;}
.row:nth-child(3){animation-delay: 0.3s;}
.row:nth-child(4){animation-delay: 0.4s;}
.row:hover{transform: translateY(-4px); box-shadow: 0 6px 18px rgba(0,0,0,0.1); background: linear-gradient(135deg, #f0f0f0, #e9e9e9);}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Bubble animations */
.bubble{animation: float 6s ease-in-out infinite;}
.b1{animation-delay: 0s;}
.b2{animation-delay: 1s;}
.b3{animation-delay: 2s;}
.b4{animation-delay: 3s;}
.b5{animation-delay: 4s;}

@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-10px); }
}

/* Status bar animation */
.bar{transition: width 0.5s ease;}
.bar.filled{animation: fillBar 1s ease-out forwards;}
.bar.missing{animation: fillBarMissing 1s ease-out forwards;}

@keyframes fillBar {
  from { width: 0; }
  to { width: 80px; }
}

@keyframes fillBarMissing {
  from { width: 0; }
  to { width: 80px; }
}

/* Panel entrance animation */
.panel-inner{animation: slideIn 0.8s ease-out;}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* responsive */
@media (max-width:900px){
  .stage-inner{padding:18px}
  .panel-inner{padding:24px}
  .row{grid-template-columns:1fr 140px 100px}
  .bar{width:64px}
}

@media (max-width:600px){
  .stage{padding:18px}
  .stage-inner{width:100%;padding:14px}
  .panel-inner{padding:18px}
  .row{grid-template-columns:1fr 120px 90px;padding:8px}
  .upload-btn{width:100%}
}

/* Inlined css/responsive-utils.css */
:root{
  --site-max-width: 1180px;
  --page-gutter: 20px;
}
.container, .page-container{
  width: 100%;
  max-width: var(--site-max-width);
  margin: 0 auto;
  padding: 0 clamp(12px, 3vw, 24px);
  box-sizing: border-box;
}
.center-row{ display:flex; align-items:center; justify-content:center; }
.v-center{ display:flex; align-items:center; }
.responsive-img{ max-width:100%; height:auto; display:block }
.responsive-grid{ display:grid; grid-template-columns: 1fr 320px; gap:24px; align-items:start }
@media (max-width: 880px){ .responsive-grid{ grid-template-columns: 1fr } }
.stack-on-mobile{ display:flex; gap:12px }
@media (max-width:880px){ .stack-on-mobile{ flex-direction:column } }
.hide-mobile{ display:block }
.hide-desktop{ display:none }
@media (max-width:880px){ .hide-mobile{ display:none } .hide-desktop{ display:block } }
.sr-only{ position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0 }
.card-fluid{ width:100%; box-sizing:border-box }
.form-row input, .form-row textarea, .input-pill, .text-input { width:100%; box-sizing:border-box }
.nudge-left{ transform: translateX(-12px) }
@media (max-width:880px){ .nudge-left{ transform:none } }
@media (max-width:900px) {
  .topnav { display:flex; flex-direction:column; gap:12px; align-items:stretch; padding:10px; }
  .topnav .nav-left { order:1 }
  .topnav .nav-center { order:2 }
  .topnav .nav-right { order:3; justify-self:end; display:flex; justify-content:flex-end }
  .topnav .nav-links { flex-direction:row; flex-wrap:wrap; gap:12px; justify-content:center }
}
.bg-blobs {
  position: fixed;
  inset: auto 0 0 0;
  z-index: 0;
  pointer-events: none;
}

.bg-blobs::before {
  content: '';
  position: fixed;
  left: -40px;
  top: 240px;
  width: 640px;
  height: 640px;
  border-radius: 50%;
  z-index: 0;
  filter: blur(8px);
  mix-blend-mode: screen;
  background-image:
    radial-gradient(circle at 30% 30%, rgba(3,169,244,0.36) 0% 28%, rgba(3,169,244,0.22) 28% 44%, transparent 44%),
    radial-gradient(circle at 70% 72%, rgba(0,170,255,0.18) 0% 14%, transparent 14%),
    radial-gradient(circle at 50% 82%, rgba(3,169,244,0.12) 0% 8%, transparent 8%),
    radial-gradient(circle at 18% 70%, rgba(3,169,244,0.08) 0% 6%, transparent 6%);
  background-repeat: no-repeat;
  opacity: 0.98;
}

.bg-blobs::after {
  content: '';
  position: fixed;
  right: -40px;
  bottom: -20px;
  width: 760px;
  height: 760px;
  border-radius: 50%;
  z-index: 0;
  filter: blur(10px);
  mix-blend-mode: screen;
  background-image:
    radial-gradient(circle at 60% 60%, rgba(3,169,244,0.30) 0% 34%, rgba(3,169,244,0.16) 34% 60%, transparent 60%),
    radial-gradient(circle at 30% 30%, rgba(0,170,255,0.16) 0% 16%, transparent 16%),
    radial-gradient(circle at 82% 40%, rgba(3,169,244,0.10) 0% 8%, transparent 8%);
  background-repeat: no-repeat;
  opacity: 0.95;
}

body::after {
  content: '';
  position: fixed;
  inset: 0;
  pointer-events: none;
  z-index: 0;
  background-image:
    radial-gradient(circle at 8% 18%, rgba(3,169,244,0.08) 0 3px, transparent 3px),
    radial-gradient(circle at 82% 14%, rgba(0,170,255,0.06) 0 4px, transparent 4px),
    radial-gradient(circle at 48% 86%, rgba(3,169,244,0.05) 0 3px, transparent 3px),
    radial-gradient(circle at 72% 60%, rgba(3,169,244,0.04) 0 3px, transparent 3px);
  background-repeat: repeat;
  background-size: 800px 800px;
  opacity: 0.85;
}
  </style>
</head>
<body>
  <div class="bg-blobs" aria-hidden="true"></div>
  <main class="container">
    <?php $current = 'home'; include __DIR__ . '/navbar.php'; ?>

  <main class="page" role="main">
    <div class="bubbles" aria-hidden="true">
      <span class="bubble b1"></span>
      <span class="bubble b2"></span>
      <span class="bubble b3"></span>
      <span class="bubble b4"></span>
      <span class="bubble b5"></span>
    </div>

    <section class="stage" aria-label="Documents stage">
      <div class="stage-inner">
        <div class="panel">
          <div class="panel-inner">
            <div class="row">
              <div class="row-label">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px; vertical-align: middle;">
                  <path d="M14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V8L14 2ZM16 18H8V16H16V18ZM16 14H8V12H16V14ZM13 9V3.5L18.5 9H13Z" fill="#03A9F4"/>
                </svg>
                PSA Birth Certificate
              </div>
              <div class="row-bar"><span class="bar filled"></span></div>
              <div class="row-status status-cleared">CLEARED</div>
            </div>

            <div class="row">
              <div class="row-label">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px; vertical-align: middle;">
                  <path d="M14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V8L14 2ZM16 18H8V16H16V18ZM16 14H8V12H16V14ZM13 9V3.5L18.5 9H13Z" fill="#03A9F4"/>
                </svg>
                Form 138
              </div>
              <div class="row-bar"><span class="bar filled"></span></div>
              <div class="row-status status-cleared">CLEARED</div>
            </div>

            <div class="row">
              <div class="row-label">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px; vertical-align: middle;">
                  <path d="M12 2L13.09 8.26L20 9L13.09 9.74L12 16L10.91 9.74L4 9L10.91 8.26L12 2Z" fill="#FF9800"/>
                </svg>
                Good Moral
              </div>
              <div class="row-bar"><span class="bar missing"></span></div>
              <div class="row-status status-missing">MISSING</div>
            </div>

            <div class="row">
              <div class="row-label">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px; vertical-align: middle;">
                  <path d="M14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V8L14 2ZM16 18H8V16H16V18ZM16 14H8V12H16V14ZM13 9V3.5L18.5 9H13Z" fill="#03A9F4"/>
                </svg>
                Enrollment Form
              </div>
              <div class="row-bar"><span class="bar filled"></span></div>
              <div class="row-status status-cleared">CLEARED</div>
            </div>

            <div class="upload-wrap">
              <form action="" method="post" enctype="multipart/form-data">
                <input type="file" name="uploaded_file" style="display: none;" id="file-input">
                <label for="file-input" class="upload-btn">UPLOAD FILES</label>
                <input type="submit" value="Upload" style="display: none;">
              </form>
            </div>

          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer" aria-hidden="true"></footer>
</body>
</html>
