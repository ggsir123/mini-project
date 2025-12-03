n ca<?php
session_start();
// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') : 'USER';

include 'db.php';
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$avatar = $user['avatar'] ?? '../assets/profile logo.jpg';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $id = $_POST['id'] ?? '';
    $birthdate = $_POST['birthdate'] ?? '';
    $address = $_POST['address'] ?? '';
    $cell = $_POST['cell'] ?? '';
    $email = $_POST['email'] ?? '';

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['photo']['tmp_name'];
        $fileName = $_FILES['photo']['name'];
        $fileSize = $_FILES['photo']['size'];
        $fileType = $_FILES['photo']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));
        $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg');
        $maxFileSize = 2 * 1024 * 1024; // 2MB
        if (in_array($fileExtension, $allowedfileExtensions) && $fileSize <= $maxFileSize) {
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $uploadFileDir = './uploads/';
            $dest_path = $uploadFileDir . $newFileName;
            if(move_uploaded_file($fileTmpPath, $dest_path)) {
                $avatar = $dest_path;
                $stmt = $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?");
                $stmt->execute([$avatar, $user_id]);
            }
        }
    }

    $stmt = $pdo->prepare("UPDATE users SET name = ?, id = ?, birthdate = ?, address = ?, cell = ?, email = ? WHERE id = ?");
    $stmt->execute([$name, $id, $birthdate, $address, $cell, $email, $user_id]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student_profile | EduTrack</title>
  <style>
:root {
  --page-width: 1180px;
  --accent: #03A9F4;
  --accent-600: #0288d1;
  --muted: #f6f8fa;
  --muted-2: #f1f3f5;
  --card-border: rgba(16, 24, 40, 0.07);
  --surface: #ffffff;
  --text: #0f1724;
  --muted-text: #6b7280;
  --glass-shadow: 0 6px 18px rgba(16, 24, 40, 0.06);
  --glass-shadow-hover: 0 14px 40px rgba(16, 24, 40, 0.10);
  --bg: #ffffff;
  --muted-blue: #d9f3ff;
  --input-fill: #bfe9ff; /* stronger pale-blue input background */
  --card-radius: 14px;
  --nav-border: rgba(0, 0, 0, 0.85);
  --accent-dark: #0b0b0b;
}

* { box-sizing: border-box; }

html, body { height: 100%; }

body { margin: 0; font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #111827; }

/* Decorative background blobs */
.background-circles { position: fixed; inset: auto 0 0 0; z-index: 0; pointer-events: none; }
.background-circles::before { content: ''; position: fixed; left: -40px; top: 240px; width: 640px; height: 640px; border-radius: 50%; z-index: 0; filter: blur(8px); mix-blend-mode: screen; background-image: radial-gradient(circle at 30% 30%, rgba(3,169,244,0.36) 0% 28%, rgba(3,169,244,0.22) 28% 44%, transparent 44%), radial-gradient(circle at 70% 72%, rgba(0,170,255,0.18) 0% 14%, transparent 14%), radial-gradient(circle at 50% 82%, rgba(3,169,244,0.12) 0% 8%, transparent 8%), radial-gradient(circle at 18% 70%, rgba(3,169,244,0.08) 0% 6%, transparent 6); background-repeat: no-repeat; opacity: 0.98; }
.background-circles::after { content: ''; position: fixed; right: -40px; bottom: -20px; width: 760px; height: 760px; border-radius: 50%; z-index: 0; filter: blur(10px); mix-blend-mode: screen; background-image: radial-gradient(circle at 60% 60%, rgba(3,169,244,0.30) 0% 34%, rgba(3,169,244,0.16) 34% 60%, transparent 60%), radial-gradient(circle at 30% 30%, rgba(0,170,255,0.16) 0% 16%, transparent 16%), radial-gradient(circle at 82% 40%, rgba(3,169,244,0.10) 0% 8%, transparent 8%); background-repeat: no-repeat; opacity: 0.95; }

body::after { content: ''; position: fixed; inset: 0; pointer-events: none; z-index: 0; background-image: radial-gradient(circle at 8% 18%, rgba(3,169,244,0.08) 0 3px, transparent 3px), radial-gradient(circle at 82% 14%, rgba(0,170,255,0.06) 0 4px, transparent 4px), radial-gradient(circle at 48% 86%, rgba(3,169,244,0.05) 0 3px, transparent 3px), radial-gradient(circle at 72% 60%, rgba(3,169,244,0.04) 0 3px, transparent 3px); background-repeat: repeat; background-size: 800px 800px; opacity: 0.85; }

/* Topnav (kept to match visual style, actual links come from included navbar) */
.topnav { display: grid; grid-template-columns: auto 1fr auto; align-items: center; gap: 24px; margin: 12px auto 28px; max-width: 980px; padding: 12px 20px; border-radius: 999px; border: 1px solid var(--card-border); background: rgb(0, 184, 255); box-shadow: var(--glass-shadow); position: relative; z-index: 10; }
.topnav .nav-left { display: flex; align-items: center; gap: 20px; grid-column: 1 / 2; }
.topnav .nav-links { list-style: none; margin: 0; padding: 0; display: flex; gap: 26px; }
.topnav .nav-links li { padding: 10px 14px; border-radius: 999px; color: var(--muted-text); transition: all 0.18s ease; }
.topnav .nav-links li:hover { color: var(--text); transform: translateY(-2px); }
.topnav .nav-links li.active { background: var(--surface); font-weight: 700; box-shadow: var(--glass-shadow); color: var(--text); }
.topnav .nav-right { display: flex; align-items: center; gap: 12px; grid-column: 3 / 4; }
.topnav .nav-center { justify-self: center; display: flex; align-items: center; gap: 12px; }
.topnav .icon-btn { background: var(--surface); border: 1px solid var(--card-border); padding: 8px; border-radius: 999px; position: relative; }
.topnav .avatar { background: var(--surface); border: 1px solid var(--card-border); padding: 4px; border-radius: 999px; display: inline-flex; align-items: center; justify-content: center; }
.topnav .avatar img { height: 28px; width: 28px; border-radius: 50%; display: block; object-fit: cover; }

/* Site logo */
.site-logo { position: fixed; left: 18px; top: 12px; z-index: 50; }
.site-logo img { max-height: clamp(60px, 10vw, 120px); display: block; border-radius: 12px; }

/* Main card */
main { display: flex; align-items: center; justify-content: center; min-height: calc(100vh - 120px); padding: 28px 0; }
.settings-card { width: calc(100% - 140px); max-width: 1200px; background: #fff; border-radius: 12px; border: 1px solid rgba(0, 0, 0, 0.85); padding: 26px 34px 42px 34px; box-shadow: 0 6px 18px rgba(16, 24, 40, 0.04); position: relative; z-index: 10; }
.card-content { display: grid; grid-template-columns: 1fr 380px; gap: 36px; align-items: start; }

/* Form fields (styled to match provided screenshot) */
.profile-form { padding-left: 8px; }
.form-fields { display: flex; flex-direction: column; gap: 22px; }
.form-fields label { font-size: 14px; color: #111827; font-weight: 600; margin-bottom: 6px; display: flex; align-items: center; gap: 8px; }
.form-fields input { width: 420px; max-width: 100%; height: 44px; padding: 10px 18px; border-radius: 12px; background: var(--input-fill); border: 2px solid rgba(3,169,244,0.55); box-shadow: inset 0 -6px 0 rgba(0,0,0,0.03), 0 1px 0 rgba(0,0,0,0.02); font-weight: 700; color: #000; outline: none; transition: transform 0.12s ease, box-shadow 0.12s ease; }
.form-fields input:disabled { background: #e0e0e0; color: #666; cursor: not-allowed; }
.form-fields input::placeholder { color: rgba(0,0,0,0.45); font-weight:600 }
.form-fields input:focus { transform: translateY(-2px); box-shadow: inset 0 -6px 0 rgba(0,0,0,0.04), 0 6px 18px rgba(3,169,244,0.06); border-color: rgba(3,169,244,0.75); }
.form-fields input[type="date"] { padding-right: 38px; }
.form-fields input[type="file"] { display: none; }

/* Keyframes for animations */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.fade-in {
  animation: fadeIn 0.6s ease-out;
}

/* Profile avatar */
.profile-section { margin-left: -40px; }
.profile-avatar { width: 360px; height: 360px; border-radius: 50%; background: #bfbfbf; border: 3px solid rgba(0, 0, 0, 0.75); display: flex; align-items: center; justify-content: center; overflow: hidden; transition: transform 0.3s ease; }
.profile-avatar:hover { transform: scale(1.05); }
.profile-avatar img { width: 100%; height: 100%; object-fit: cover; }
.add-photo { margin-top: 12px; display: flex; flex-direction: column; align-items: center; gap: 8px; cursor: pointer; transition: transform 0.12s ease; }
.add-photo:hover { transform: scale(1.05); }
.add-photo-img { width: 40px; height: 40px; border-radius: 50%; background: #f5f5f6; padding: 6px; display: block; object-fit: contain; border: 2px solid rgba(0, 0, 0, 0.12); }
.add-photo .add-photo-label { font-size: 10px; color: #222; margin-top: 4px; }

.actions { display: flex; gap: 36px; justify-content: flex-end; margin-top: 40px; }
.btn { padding: 12px 48px; border-radius: 999px; background: var(--accent-dark); color: #fff; border: none; font-weight: 700; letter-spacing: 1px; transition: transform 0.2s ease, box-shadow 0.2s ease; }
.btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.2); }
.btn.secondary { background: var(--accent-dark); border: 1px solid rgba(0, 0, 0, 0.12); color: #fff; }

.card-top-right-logo { position: absolute; right: 18px; top: 18px; width: 80px; height: 80px; border-radius: 50%; background: #fff; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(0, 0, 0, 0.12); z-index: 22; }
.card-top-right-logo img { max-width: 64px; max-height: 64px; }

@media (max-width: 980px) { .card-content { grid-template-columns: 1fr 320px; } .profile-avatar { width: 240px; height: 240px; } .profile-section { transform: none; } }
@media (max-width: 720px) { .card-content { grid-template-columns: 1fr; } .actions { justify-content: center; } .profile-avatar { width: 140px; height: 140px; } .form-row input { width: 100%; } }
  </style>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
/* Responsive utilities for Pages */
:root{ --site-max-width: 1180px; --page-gutter: 20px; }
.container, .page-container{ width: 100%; max-width: var(--site-max-width); margin: 0 auto; /* ensure content sits below fixed navbar (70px) */ padding: calc(70px + 20px) clamp(12px, 3vw, 24px) 0; box-sizing: border-box; }
.center-row{ display:flex; align-items:center; justify-content:center; }
.v-center{ display:flex; align-items:center; }
.responsive-img{ max-width:100%; height:auto; display:block }
.responsive-grid{ display:grid; grid-template-columns: 1fr 320px; gap:24px; align-items:start }
@media (max-width: 880px){ .responsive-grid{ grid-template-columns: 1fr } }
.stack-on-mobile{ display:flex; gap:12px }
@media (max-width:880px){ .stack-on-mobile{ flex-direction:column } }
.hide-mobile{ display:block } .hide-desktop{ display:none } @media (max-width:880px){ .hide-mobile{ display:none } .hide-desktop{ display:block } }
.sr-only{ position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0 }
.card-fluid{ width:100%; box-sizing:border-box }
.form-row input, .form-row textarea, .input-pill, .text-input { width:100%; box-sizing:border-box }
.nudge-left{ transform: translateX(-12px) } @media (max-width:880px){ .nudge-left{ transform:none } }
@media (max-width:900px) { .topnav { display:flex; flex-direction:column; gap:12px; align-items:stretch; padding:10px; } .topnav .nav-left { order:1 } .topnav .nav-center { order:2 } .topnav .nav-right { order:3; justify-self:end; display:flex; justify-content:flex-end } .topnav .nav-links { flex-direction:row; flex-wrap:wrap; gap:12px; justify-content:center } }
  </style>
</head>
<body>
<?php $current = 'profile'; include __DIR__ . '/navbar.php'; ?>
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
        <form id="profileForm" class="profile-form" enctype="multipart/form-data">
          <div class="form-fields">
            <label for="name"><i class="fas fa-user"></i> Name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" disabled>
            <label for="id"><i class="fas fa-id-card"></i> ID</label>
            <input type="text" id="id" name="id" value="<?php echo htmlspecialchars($user['id'] ?? ''); ?>" disabled>
            <label for="birthdate"><i class="fas fa-calendar-alt"></i> Birth Date</label>
            <input type="date" id="birthdate" name="birthdate" value="<?php echo htmlspecialchars($user['birthdate'] ?? ''); ?>" disabled>
            <label for="address"><i class="fas fa-map-marker-alt"></i> Address</label>
            <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>" disabled>
            <label for="cell"><i class="fas fa-phone"></i> Cellphone Number</label>
            <input type="tel" id="cell" name="cell" value="<?php echo htmlspecialchars($user['cell'] ?? ''); ?>" disabled>
            <label for="email"><i class="fas fa-envelope"></i> Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" disabled>
            <label for="photo"><i class="fas fa-camera"></i> Profile Photo</label>
            <input type="file" id="photo" name="photo" accept="image/*" disabled>
          </div>
        </form>
        <div class="profile-section">
          <div class="profile-avatar">
            <img class="avatar-img" src="<?php echo htmlspecialchars($avatar); ?>" alt="Profile logo" />
          </div>
          <div class="add-photo">
            <img class="add-photo-img" src="../assets/add photo.jpg" alt="Add Photo" />
            <span class="add-photo-label">Add Photo</span>
          </div>
          <div class="form-actions">
            <button type="button" class="btn edit">Edit</button>
            <button type="submit" form="profileForm" class="btn save">Save</button>
          </div>
        </div>
      </div>
    </section>
  </main>
  <script>
    document.querySelector('.add-photo').addEventListener('click', function() {
      document.getElementById('photo').click();
    });

    document.querySelector('.btn.edit').addEventListener('click', function() {
      const inputs = document.querySelectorAll('.form-fields input');
      inputs.forEach(input => {
        input.disabled = false;
      });
      this.style.display = 'none'; // Hide edit button after clicking
    });
  </script>
</body>
</html>
