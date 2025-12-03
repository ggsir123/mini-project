<?php
session_start();
// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') : 'USER';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | EduTrack</title>
    <style>
:root {
  --page-width: 1180px;
  --accent: #03A9F4;
  --muted: #f6f8fa;
  --muted-2: #f1f3f5;
  --card-border: rgba(16, 24, 40, 0.07);
  --surface: #ffffff;
  --text: #0f1724;
  --muted-text: #6b7280;
  --glass-shadow: 0 6px 18px rgba(16, 24, 40, 0.06);
}

/* Ensure main content is pushed down below fixed navbar */
body {
  padding-top: calc(70px + 20px);
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* Keyframes for animations */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Navbar styles moved to `navbar.php` to avoid duplication. */

/* ========================================
   SETTINGS PAGE LAYOUT
   ======================================== */
main {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: calc(100vh - 120px); /* Space for nav */
  padding: 24px 0;
}

.settings-card {
  margin: 0; /* Centered by main */
  display: block;
  position: relative; /* create stacking context */
  z-index: 6; /* sit above background blobs */
}

.card-content {
  display: grid;
  grid-template-columns: 480px 820px; /* Left: avatar, Right: settings panel */
  gap: 36px;
  align-items: center;
  width: 100%;
  justify-items: center; /* Centers grid items */
}

/* ========================================
   PROFILE SECTION (LEFT COLUMN)
   ======================================== */
.profile-section {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 16px;
  grid-column: 1 / 2;
  align-self: center;
  width: 100%;
  padding: 12px 8px 0 0;
}

.profile-avatar {
  width: 420px;
  height: 420px;
  background: #EDEDED;
  border-radius: 50%;
  border: 4px solid rgba(34, 34, 34, 0.12);
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  margin-bottom: 8px;
  z-index: 5;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(33, 50, 64, 0.12);
}

.avatar-img {
  width: 100%;
  height: 100%;
  border-radius: 100%;
  object-fit: cover;
  display: block;
}
.add-photo {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  width: 48px;
  height: 48px;
  justify-content: center;
  border: 1px solid #A6A6A6;
  order: 2;
  margin-top: 12px;
}

.add-photo-img {
  width: 36px;
  height: 36px;
  display: block;
  object-fit: cover;
  border-radius: 50%;
}

.add-photo-label {
  font-size: 10px;
  color: #222222;
  font-family: 'Roboto', Arial, sans-serif;
  margin-top: 2px;
}

/* ========================================
   SETTINGS PANEL (RIGHT COLUMN)
   ======================================== */
.settings-panel {
  grid-column: 2 / 3;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0 12px 24px 0;
}

.settings-panel .panel-inner {
  width: 500px;
  background: linear-gradient(135deg, #203240 0%, #1a2a3a 100%); /* Dark blue gradient panel */
  border-radius: 20px;
  padding: 36px;
  box-shadow: 0 18px 40px rgba(16, 24, 40, 0.28);
  display: grid;
  grid-template-rows: auto 1fr auto; /* options, flexible spacer, logout */
  gap: 20px;
  position: relative;
  z-index: 8; /* ensure panel-inner is above the card background blobs */
  animation: fadeIn 0.8s ease-out;
}

.options-list {
  list-style: none;
  margin: 0;
  padding: 0;
  display: grid;
  gap: 16px;
}

.option-item {
  background: #FFFFFF;
  border-radius: 999px;
  padding: 12px 18px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  font-weight: 700;
  color: #0f1724;
  box-shadow: 0 6px 18px rgba(16, 24, 40, 0.06);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  cursor: pointer;
}

.option-item i {
  color: #03A9F4;
  margin-right: 12px;
  font-size: 18px;
}

.option-item:hover {
  transform: translateY(-2px) scale(1.02);
  box-shadow: 0 12px 24px rgba(16, 24, 40, 0.12);
}

.option-item .chev {
  color: #9CA3AF;
  font-size: 22px;
}

.toggle-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

/* Toggle switch styling */
.switch {
  position: relative;
  display: inline-block;
  width: 46px;
  height: 26px;
}

.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(90deg, #ccc 0%, #999 100%);
  transition: background 0.3s ease, box-shadow 0.3s ease;
  border-radius: 999px;
  box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
}

.slider:before {
  position: absolute;
  content: "";
  height: 18px;
  width: 18px;
  left: 4px;
  top: 4px;
  background: white;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  border-radius: 50%;
  box-shadow: 0 2px 6px rgba(2, 6, 23, 0.2);
}

.switch input:checked + .slider {
  background: linear-gradient(90deg, #03A9F4 0%, #00BCD4 100%);
  box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
}

.switch input:checked + .slider:before {
  transform: translateX(20px);
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
}

/* Logout button */
.logout-wrap {
  display: flex;
  justify-content: center;
  margin-top: 20px;
}

.btn.logout {
  width: 220px;
  background: linear-gradient(90deg, #007bff 0%, #0056b3 100%);
  color: #ffffff;
  border: none;
  padding: 12px 28px;
  border-radius: 50px;
  font-weight: 700;
  font-size: 16px;
  cursor: pointer;
  box-shadow: 0 8px 24px rgba(0, 123, 255, 0.15);
  font-family: 'Poppins', sans-serif;
  transition: transform 0.36s cubic-bezier(0.16, 0.84, 0.3, 1), box-shadow 0.36s cubic-bezier(0.16, 0.84, 0.3, 1);
}

.btn.logout:hover {
  transform: translateY(-4px) scale(1.02);
  box-shadow: 0 16px 40px rgba(0, 123, 255, 0.25);
}

.btn.logout:active {
  transform: translateY(-1px) scale(1.01);
}

/* ========================================
   RESPONSIVE DESIGN
   ======================================== */
/* Narrower screens: Reduce grid and avatar sizes */
@media (max-width: 1400px) {
  .card-content {
    grid-template-columns: 420px 560px;
    gap: 28px;
  }
  .profile-avatar {
    width: 360px;
    height: 360px;
  }
  .settings-panel .panel-inner {
    max-width: 560px;
    padding: 28px;
  }
}

/* Mobile screens: Stack and center elements */
@media (max-width: 900px) {
  .profile-section {
    min-width: 120px;
    width: 100%;
    align-items: center;
    justify-content: center;
    padding: 0;
  }
  .profile-avatar {
    width: 200px;
    height: 200px;
    margin-right: 0;
  }
  .avatar-img {
    width: 100%;
    height: 100%;
  }
}

/* Decorative background blobs (copied from Dashboard) */
.background-circles {
  position: fixed;
  inset: auto 0 0 0;
  z-index: 0;
  pointer-events: none;
}
.background-circles::before {
  /* Left cluster: larger, more visible blobs */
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
.background-circles::after {
  /* Right cluster: larger and more pronounced */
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

/* Denser speckles overlay to increase visibility */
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
    radial-gradient(circle at 72% 60%, rgba(3,169,244,0.04) 0 3px, transparent 3px));
  background-repeat: repeat;
  background-size: 800px 800px;
  opacity: 0.85;
}

    </style>
    <link rel="stylesheet" href="../css/responsive-utils.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<?php $current = 'settings'; include __DIR__ . '/navbar.php'; ?>
    <main>
        <div class="background-circles">
            <!-- Decorative circles -->
            <div class="circle circle1"></div>
            <div class="circle circle2"></div>
            <div class="circle circle3"></div>
            <div class="circle circle4"></div>
        </div>
        <section class="settings-card">
            <div class="card-content">
                <!-- Left: large circular profile/logo -->
                <div class="profile-section">
                    <div class="profile-avatar">
                            <img class="avatar-img" src="../assets/logo.jpg" alt="EduTrack logo" />
                        </div>
                </div>

                <!-- Right: settings panel -->
                <aside class="settings-panel" aria-label="Settings Panel">
                    <div class="panel-inner">
                        <ul class="options-list">
                            <li class="option-item"><i class="fas fa-envelope"></i><span>Change Email</span><span class="chev">›</span></li>
                            <li class="option-item"><i class="fas fa-user-edit"></i><span>Edit Username</span><span class="chev">›</span></li>
                            <li class="option-item"><i class="fas fa-lock"></i><span>Change password</span><span class="chev">›</span></li>
                            <li class="option-item toggle-row">
                                <i class="fas fa-bell"></i><span>Push Notifications</span>
                                <label class="switch" aria-hidden="true">
                                    <input type="checkbox" checked>
                                    <span class="slider"></span>
                                </label>
                            </li>
                        </ul>

                        <div class="logout-wrap">
                            <button class="btn logout" onclick="window.location.href='index.php';">Log out</button>
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </main>
</body>
</html>
