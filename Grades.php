<?php
session_start();
// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') : 'USER';

// Include database connection
include 'db.php';

// Function to get grade color based on grade value
function getGradeColor($grade) {
    if (!$grade || $grade === '-') return '#A3D8FF'; // Default blue
    $grade = strtoupper(trim($grade));
    if (preg_match('/^A\+?$/', $grade)) return '#4CAF50'; // Green for A
    if (preg_match('/^B\+?$/', $grade)) return '#8BC34A'; // Light green for B
    if (preg_match('/^C\+?$/', $grade)) return '#FFC107'; // Yellow for C
    if (preg_match('/^D\+?$/', $grade)) return '#FF9800'; // Orange for D
    if (preg_match('/^F$/', $grade)) return '#F44336'; // Red for F
    return '#A3D8FF'; // Default
}

// Fetch subjects and grades for the user
$user_id = $_SESSION['user_id'];
$subjects = [];

try {
    // Fetch subjects
    $stmt = $pdo->prepare("SELECT id, name, icon FROM subjects WHERE user_id = ? ORDER BY name");
    $stmt->execute([$user_id]);
    $subjectRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch grades for each subject
    foreach ($subjectRows as $subject) {
        $grades = [];
        $stmt = $pdo->prepare("SELECT grade_name, grade_value FROM grades WHERE subject_id = ? ORDER BY id");
        $stmt->execute([$subject['id']]);
        $gradeRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($gradeRows as $grade) {
            $grades[$grade['grade_name']] = $grade['grade_value'];
        }

        $subjects[] = [
            'id' => $subject['id'],
            'name' => $subject['name'],
            'icon' => $subject['icon'],
            'grades' => $grades
        ];
    }
} catch (PDOException $e) {
    // Handle error gracefully
    $subjects = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Grades Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
/* Modal styles */
.modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0,0,0,0.5);
}

.modal-content {
  background-color: #fff;
  margin: 15% auto;
  padding: 20px;
  border: 2px solid #222222;
  border-radius: 12px;
  width: 90%;
  max-width: 500px;
}

.close {
  color: #aaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
  cursor: pointer;
}

.close:hover {
  color: #000;
}

.form-group {
  margin-bottom: 15px;
}

.form-group label {
  display: block;
  margin-bottom: 5px;
  font-weight: 600;
}

.form-group input, .form-group select {
  width: 100%;
  padding: 8px;
  border: 2px solid #222222;
  border-radius: 6px;
  font-size: 1rem;
}

/* Button styles */
.btn {
  background: linear-gradient(135deg, #03A9F4 0%, #0288d1 100%);
  color: white;
  border: 2px solid rgba(255,255,255,0.2);
  border-radius: 6px;
  padding: 8px 12px;
  cursor: pointer;
  font-size: 0.9rem;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(3, 169, 244, 0.3);
}

.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(3, 169, 244, 0.4);
}

.btn-danger {
  background: #FF4C4C;
}

.btn-danger:hover {
  background: #CC0000;
}

.btn-success {
  background: #4CAF50;
}

.btn-success:hover {
  background: #45a049;
}

/* Editable grade boxes */
.grade-box.editable {
  cursor: pointer;
}

.grade-box.editable:hover {
  border-color: #00B8FF;
}

/* Action buttons in subject box */
.subject-actions {
  margin-left: auto;
  display: flex;
  gap: 5px;
}
/* Topnav variables and styles (copied/adapted from DashBoard.css) */
:root {
	--card-border: rgba(16, 24, 40, 0.07);
	--surface: #ffffff;
	--text: #0f1724;
	--muted-text: #6b7280;
	--glass-shadow: 0 6px 18px rgba(16, 24, 40, 0.06);
}

* { box-sizing: border-box; }

/* Top navigation pill (dashboard style) */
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

/* ========================================
   BODY AND GENERAL LAYOUT
   ======================================== */
body {
  margin: 0;
  font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: var(--text);
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

.container {
  width: 100%;
  max-width: var(--page-width);
  margin: 20px auto;
  /* account for fixed navbar (70px) */
  padding: 70px clamp(12px, 3vw, 24px) 0;
  position: relative;

}
.topnav .nav-left { display: flex; align-items: center; gap: 20px; grid-column: 1 / 2; }

.topnav .nav-links { list-style: none; margin: 0; padding: 0; display: flex; gap: 26px; }
.topnav .nav-links li { padding: 10px 14px; border-radius: 999px; color: var(--muted-text); transition: all 0.18s ease; }
.topnav .nav-links li:hover { color: var(--text); transform: translateY(-2px); }
.topnav .nav-links li.active { background: var(--surface); font-weight: 700; box-shadow: var(--glass-shadow); color: var(--text); }

.topnav .nav-right { display: flex; align-items: center; gap: 12px; }
.topnav .nav-right { grid-column: 3 / 4; }
.topnav .nav-center { justify-self: center; display:flex; align-items:center; gap:12px }

.topnav .icon-btn { background: var(--surface); border: 1px solid var(--card-border); padding: 8px; border-radius: 999px; position: relative; }
.topnav .icon-btn .badge { position: absolute; top: -6px; right: -6px; background: #ffb020; color: #fff; border-radius: 8px; padding: 2px 6px; font-size: 11px; }

.topnav .avatar { background: var(--surface); border: 1px solid var(--card-border); padding: 4px; border-radius: 999px; display: inline-flex; align-items: center; justify-content: center; }
.topnav .avatar img { height: 28px; width: 28px; border-radius: 50%; display: block; object-fit: cover; }

@media (max-width: 760px) {
	.topnav { gap: 12px; padding: 10px; max-width: 92vw; }
	.topnav .nav-links li { padding: 8px 10px; }
}

/* End of topnav styles */

/* Make navigation typography match DashBoard.css */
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

/* Site logo (fixed position, dashboard style) */
.site-logo {
	position: fixed;
	left: 18px;
	top: 12px;
	z-index: 50;
}

.site-logo img {
	max-height: clamp(44px, 8vw, 92px);
	display: block;
	border-radius: 10px;
	background: var(--surface);
	padding: 6px;
	border: 2px solid rgba(255, 255, 255, 0.95);
	box-shadow: 0 18px 40px rgba(16, 24, 40, 0.12);
	transition: height 0.18s ease;
}

.bg-blobs {
  position: fixed;
  inset: auto 0 0 0;
  z-index: 0;
  pointer-events: none;
}

.bg-blobs::before {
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

.bg-blobs::after {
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
    radial-gradient(circle at 72% 60%, rgba(3,169,244,0.04) 0 3px, transparent 3px);
  background-repeat: repeat;
  background-size: 800px 800px;
  opacity: 0.85;
}

/* Ensure header and main content appear above decorative bubbles */
header,
main,
.container,
.page {
  position: relative;
  z-index: 5;
}
/* Grades Dashboard Custom Styles */
.grades-section {
  margin: 0 auto 0 auto;
  max-width: 1100px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}


.grades-card {
  width: 100%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: 2px solid rgba(255,255,255,0.2);
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
  padding: 2rem 2rem 1.5rem 2rem;
  margin-bottom: 2rem;
}

.grades-table {
  display: block;
  width: 100%;
}

.grades-header {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
  column-gap: 1rem;
  align-items: center;
  justify-items: center; /* center by default, subject will be aligned left */
  font-family: 'Poppins', Arial, sans-serif;
  font-size: 1.2rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
}

.grades-title {
  margin-right: 0;
  grid-column: 1 / -1;
  justify-self: center;
  text-align: center;
  text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

/* Vertical spacing between rows and padding for better touch targets */
.grades-row {
  display: grid;
  /* subject column wider, then three grade columns and a final column */
  grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
  column-gap: 1rem;
  row-gap: 0.5rem;
  align-items: center;
  width: 100%;
  padding: 6px 4px;
  margin-bottom: 0.5rem;
}

.subject-box {
  background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%);
  color: white;
    font-family: 'Poppins', Arial, sans-serif;
    font-size: 1.1rem;
    font-weight: 600;
  border: 2px solid rgba(255,255,255,0.2);
  border-radius: 6px;
  height: 44px;
  display: flex;
  align-items: center;
  justify-content: flex-start; /* left align subject text */
  padding-left: 12px;
  width: 100%;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.grade-box {
  background: #A3D8FF;
  border-radius: 16px;
  height: 44px;
  border: 2px solid #222222;
  width: 100%;
  min-width: 70px;
  margin-right: 0;
  display: flex;
  align-items: center;
  justify-content: center; /* center grade values */
}

.final-grade-box {
  background: #A3FFA3;
  border-radius: 16px;
  height: 44px;
  border: 2px solid #222222;
  width: 100%;
  min-width: 70px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.missing-card {
  width: 100%;
  background: #fff;
  border: 2px solid #222222;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.04);
  margin-top: 2rem;
  margin-bottom: 2rem;
}

.missing-title {
  font-family: 'Montserrat', Arial, sans-serif;
  font-size: 1.5rem;
  font-weight: 700;
  color: #FF4C4C;
  text-align: center;
  margin: 1rem 0 0.5rem 0;
    font-family: 'Poppins', Arial, sans-serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: #FF4C4C;
    text-align: center;
    margin: 1rem 0 0.5rem 0;
}

.missing-content {
  border-top: 2px solid #222222;
  min-height: 80px;
  margin: 0 1rem 1rem 1rem;
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 12px;
  padding: 12px 4px 6px 4px;
}

@media (max-width: 900px) {
  .grades-card, .missing-card {
    padding: 1rem;
  }
  .grades-row {
    grid-template-columns: 1fr 1fr 1fr 1fr 1fr;
    gap: 0.5rem;
  }
  .subject-box {
    font-size: 1rem;
    height: 32px;
  }
  .grade-box, .final-grade-box {
    min-width: 44px;
    height: 32px;
  }
}

@media (max-width: 600px) {
  .grades-section {
    padding: 0 0.5rem;
  }
  .grades-card, .missing-card {
    padding: 0.5rem;
  }
  .grades-row {
    grid-template-columns: 1fr 1fr 1fr 1fr 1fr;
    gap: 0.25rem;
  }
  .subject-box {
    font-size: 0.9rem;
    height: 24px;
  }
  .grade-box, .final-grade-box {
    min-width: 32px;
    height: 24px;
  }
}

/* Make the grades table responsive: horizontal scroll fallback and stacked layout on very small screens */
.grades-table {
  width: 100%;
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}

/* Fade-in animation for grades rows */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in {
  animation: fadeInUp 0.6s ease-out forwards;
}

/* Prevent overly compressed columns — allow table to scroll if needed */
.grades-row {
  min-width: 720px;
}

@media (max-width: 1100px) {
  .grades-section { max-width: 96%; }
  .grades-card, .missing-card { padding: 1.25rem; }
  .grades-row { min-width: 640px; }
}

@media (max-width: 700px) {
  .grades-row {
    grid-template-columns: 1fr repeat(4, minmax(56px, 1fr));
    gap: 0.5rem;
    min-width: 560px;
  }
  .subject-box { font-size: 1rem; height: 36px; }
  .grade-box, .final-grade-box { min-width: 48px; height: 36px; }
  .grades-header { font-size: 1rem; }
  .site-logo img { max-height: 72px; }
}

@media (max-width: 520px) {
  /* Hide large blobs and reduce logo on small screens */
  .site-logo { display: none; }
  .bg-blobs::before, .bg-blobs::after { display: none; }
  body::after { display: none; }
  .topnav { padding: 8px 12px; gap: 8px; }
  .topnav .nav-links { gap: 8px; }
  .topnav .nav-links li { padding: 6px 8px; }
}

@media (max-width: 480px) {
  /* Stack each grades row vertically for mobile readability */
  .grades-row {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    min-width: auto;
  }
  .grades-row > div { width: 100%; }
  .grades-header { justify-content: flex-start; }
  .grades-title { margin-right: 0; margin-bottom: 0.5rem; }
  .subject-box { height: auto; padding: 10px; text-align: left; }
  .grade-box, .final-grade-box { height: 40px; padding: 0 12px; }
  .grades-card { padding: 0.75rem; }
}
</style>
  <style>
/* Responsive utilities for Pages
   Provides a shared container, centering helpers, and small-grid helpers
*/
:root{
  --site-max-width: 1180px;
  --page-gutter: 20px;
}

/* container centers page content and applies consistent max-width */
.container, .page-container{
  width: 100%;
  max-width: var(--site-max-width);
  margin: 0 auto;
  /* ensure content sits below fixed navbar */
  padding: calc(70px + 20px) clamp(12px, 3vw, 24px) 0;
  box-sizing: border-box;
}

/* horizontal centering */
.center-row{ display:flex; align-items:center; justify-content:center; }

/* vertical centering utility */
.v-center{ display:flex; align-items:center; }

/* fluid image */
.responsive-img{ max-width:100%; height:auto; display:block }

/* small two-column responsive helper */
.responsive-grid{ display:grid; grid-template-columns: 1fr 320px; gap:24px; align-items:start }
@media (max-width: 880px){ .responsive-grid{ grid-template-columns: 1fr } }

/* stack-on-mobile will stack children vertically on narrow screens */
.stack-on-mobile{ display:flex; gap:12px }
@media (max-width:880px){ .stack-on-mobile{ flex-direction:column } }

/* small utility for hiding on mobile/desktop */
.hide-mobile{ display:block }
.hide-desktop{ display:none }
@media (max-width:880px){ .hide-mobile{ display:none } .hide-desktop{ display:block } }

/* accessible visually-hidden helper */
.sr-only{ position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0 }

/* subtle responsive tweaks for cards */
.card-fluid{ width:100%; box-sizing:border-box }

/* ensure forms scale */
.form-row input, .form-row textarea, .input-pill, .text-input { width:100%; box-sizing:border-box }

/* small helper to nudge columns */
.nudge-left{ transform: translateX(-12px) }
@media (max-width:880px){ .nudge-left{ transform:none } }

/* Topnav responsive adjustments: stack and center on small screens */
@media (max-width:900px) {
  .topnav { display:flex; flex-direction:column; gap:12px; align-items:stretch; padding:10px; }
  .topnav .nav-left { order:1 }
  .topnav .nav-center { order:2 }
  .topnav .nav-right { order:3; justify-self:end; display:flex; justify-content:flex-end }
  .topnav .nav-links { flex-direction:row; flex-wrap:wrap; gap:12px; justify-content:center }
}
</style>
</head>
<body>
  <div class="bg-blobs"></div>
  <?php $current = 'grades'; include __DIR__ . '/navbar.php'; ?>
  <main style="display: flex; justify-content: center; align-items: center; min-height: calc(100vh - 70px);">
    <section class="grades-section">
      <div class="grades-card">
        <div class="grades-table">
          <div class="grades-header">
            <button class="btn btn-success" id="add-subject-btn">Add Subject</button>
            <span class="grades-title">Grades</span>
          </div>
          <?php if (empty($subjects)): ?>
          <div class="grades-row">
            <div class="subject-box">No subjects found</div>
            <div class="grade-box">-</div>
            <div class="grade-box">-</div>
            <div class="grade-box">-</div>
            <div class="final-grade-box">-</div>
          </div>
          <?php else: ?>
          <?php foreach ($subjects as $subject): ?>
          <div class="grades-row animate-fade-in" data-subject-id="<?php echo $subject['id']; ?>">
            <div class="subject-box">
              <i class="<?php echo htmlspecialchars($subject['icon']); ?>" style="margin-right: 8px;"></i>
              <?php echo htmlspecialchars($subject['name']); ?>
              <div class="subject-actions">
                <button class="btn btn-danger btn-sm delete-subject-btn" data-subject-id="<?php echo $subject['id']; ?>" title="Delete Subject"><i class="fas fa-trash"></i></button>
              </div>
            </div>
            <div class="grade-box editable" data-grade-name="Grade 1" style="background-color: <?php echo getGradeColor($subject['grades']['Grade 1'] ?? null); ?>">
              <?php echo htmlspecialchars($subject['grades']['Grade 1'] ?? '-'); ?>
            </div>
            <div class="grade-box editable" data-grade-name="Grade 2" style="background-color: <?php echo getGradeColor($subject['grades']['Grade 2'] ?? null); ?>">
              <?php echo htmlspecialchars($subject['grades']['Grade 2'] ?? '-'); ?>
            </div>
            <div class="grade-box editable" data-grade-name="Grade 3" style="background-color: <?php echo getGradeColor($subject['grades']['Grade 3'] ?? null); ?>">
              <?php echo htmlspecialchars($subject['grades']['Grade 3'] ?? '-'); ?>
            </div>
            <div class="final-grade-box editable" data-grade-name="Final Grade" style="background-color: <?php echo getGradeColor($subject['grades']['Final Grade'] ?? null); ?>">
              <?php echo htmlspecialchars($subject['grades']['Final Grade'] ?? '-'); ?>
            </div>
          </div>
          <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
      <div class="missing-card">
        <h2 class="missing-title">Missing Activities</h2>
        <div class="missing-content"></div>
      </div>
    </section>
    <div class="bg-circles"></div>
  </main>

  <!-- Modal for adding subjects -->
  <div id="subject-modal" class="modal">
    <div class="modal-content">
      <span class="close">&times;</span>
      <h2>Add New Subject</h2>
      <form id="subject-form">
        <div class="form-group">
          <label for="subject-name">Subject Name:</label>
          <input type="text" id="subject-name" name="subject_name" required>
        </div>
        <div class="form-group">
          <label for="subject-icon">Icon:</label>
          <select id="subject-icon" name="subject_icon" required>
            <option value="fas fa-book">Book</option>
            <option value="fas fa-calculator">Calculator</option>
            <option value="fas fa-flask">Flask</option>
            <option value="fas fa-globe">Globe</option>
            <option value="fas fa-palette">Palette</option>
            <option value="fas fa-music">Music</option>
            <option value="fas fa-atom">Atom</option>
            <option value="fas fa-brain">Brain</option>
          </select>
        </div>
        <button type="submit" class="btn btn-success">Add Subject</button>
      </form>
    </div>
  </div>

  <script>
    // Modal functionality
    const modal = document.getElementById('subject-modal');
    const addSubjectBtn = document.getElementById('add-subject-btn');
    const closeBtn = document.querySelector('.close');
    const subjectForm = document.getElementById('subject-form');

    addSubjectBtn.onclick = function() {
      modal.style.display = 'block';
    }

    closeBtn.onclick = function() {
      modal.style.display = 'none';
    }

    window.onclick = function(event) {
      if (event.target == modal) {
        modal.style.display = 'none';
      }
    }

    // Add subject form submission
    subjectForm.onsubmit = function(e) {
      e.preventDefault();
      const formData = new FormData(this);

      fetch('grades_api.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        console.log(data);
        if (data.success) {
          location.reload();
        } else {
          alert('Error: ' + (data.message || data.error || 'Unknown error'));
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while adding the subject.');
      });
    }

    // Delete subject functionality
    document.querySelectorAll('.delete-subject-btn').forEach(btn => {
      btn.onclick = function() {
        const subjectId = this.getAttribute('data-subject-id');
        if (confirm('Are you sure you want to delete this subject?')) {
          const formData = new FormData();
          formData.append('action', 'delete_subject');
          formData.append('subject_id', subjectId);

          fetch('grades_api.php', {
            method: 'POST',
            body: formData
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              location.reload();
            } else {
              alert('Error: ' + data.message);
            }
          })
          .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the subject.');
          });
        }
      }
    });

    // Editable grade boxes
    document.querySelectorAll('.grade-box.editable, .final-grade-box.editable').forEach(box => {
      box.onclick = function() {
        const currentValue = this.textContent.trim();
        const gradeName = this.getAttribute('data-grade-name');
        const subjectId = this.closest('.grades-row').getAttribute('data-subject-id');

        const input = document.createElement('input');
        input.type = 'text';
        input.value = currentValue === '-' ? '' : currentValue;
        input.style.width = '100%';
        input.style.height = '100%';
        input.style.border = 'none';
        input.style.background = 'transparent';
        input.style.textAlign = 'center';
        input.style.fontSize = 'inherit';
        input.style.fontWeight = 'inherit';

        this.innerHTML = '';
        this.appendChild(input);
        input.focus();

        const saveGrade = () => {
          const newValue = input.value.trim() || '-';
          const formData = new FormData();
          formData.append('action', 'update_grade');
          formData.append('subject_id', subjectId);
          formData.append('grade_name', gradeName);
          formData.append('grade_value', newValue);

          fetch('grades_api.php', {
            method: 'POST',
            body: formData
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              // Update the display and color
              this.innerHTML = newValue;
              this.style.backgroundColor = data.color;
            } else {
              alert('Error: ' + data.message);
              this.innerHTML = currentValue;
            }
          })
          .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the grade.');
            this.innerHTML = currentValue;
          });
        };

        input.onblur = saveGrade;
        input.onkeydown = function(e) {
          if (e.key === 'Enter') {
            saveGrade();
          } else if (e.key === 'Escape') {
            this.innerHTML = currentValue;
          }
        };
      }
    });
  </script>
</body>
</html>
