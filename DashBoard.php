<?php
session_start();
// Redirect to login if not authenticated (optional)
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') : 'USERNAME';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard — Home</title>
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
/* ================= Inlined DashBoard.css ================= */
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
}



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
  margin: 0;
  /* add top padding to account for fixed navbar (70px) + margin */
  padding: calc(70px + 20px) 2rem 0;
  position: relative;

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

.topnav .nav-left {
  display: flex;
  align-items: center;
  gap: 20px;
  grid-column: 1 / 2;
}

.topnav .nav-links {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  gap: 26px;
}

.topnav .nav-links li {
  padding: 10px 14px;
  border-radius: 999px;
  color: var(--muted-text);
  transition: all 0.18s ease;
}

.topnav .nav-links li:hover {
  color: var(--text);
  transform: translateY(-2px);
}

.topnav .nav-links li.active {
  background: var(--surface);
  font-weight: 700;
  box-shadow: var(--glass-shadow);
  color: var(--text);
}

.topnav .nav-right {
  display: flex;
  align-items: center;
  gap: 12px;
}
.topnav .nav-right { grid-column: 3 / 4; }

.topnav .icon-btn {
  background: var(--surface);
  border: 1px solid var(--card-border);
  padding: 8px;
  border-radius: 999px;
  position: relative;
}

.topnav .avatar {
  background: var(--surface);
  border: 1px solid var(--card-border);
  padding: 4px;
  border-radius: 999px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

.topnav .avatar img {
  height: 28px;
  width: 28px;
  border-radius: 50%;
  display: block;
  object-fit: cover;
}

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

/* Hide the site logo (removed per user request) */
.site-logo { display: none !important; }

.greeting h1 {
  font-family: 'Merriweather', serif;
  font-size: clamp(28px, 5vw, 56px);
  margin: 18px 0 24px;
  z-index: 5;
  letter-spacing: 0.5px;
  transition: font-size 0.18s ease;
  color: #000000;
}

.dashboard-grid {
  display: grid;
  grid-template-columns: minmax(260px, 1fr) 92px minmax(260px, 1fr);
  gap: clamp(16px, 3vw, 36px);
  align-items: start;
  position: relative;
  z-index: 5;
}

.card {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border-radius: 16px;
  border: 1px solid rgba(255,255,255,0.2);
  padding: clamp(12px, 2vw, 18px);
  box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  will-change: box-shadow;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 20px 40px rgba(31, 38, 135, 0.25);
}

.dashboard-grid > * .card {
  width: 100%;
}

.schedule {
  min-height: clamp(220px, 30vh, 420px);
}

.schedule .schedule-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12px;
}

.events {
  list-style: none;
  padding: 0;
  margin: 8px 0;
  border-top: 1px solid var(--muted-2);
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.events li {
  display: flex;
  justify-content: space-between;
  padding: 12px;
  border-bottom: 1px solid var(--muted-2);
  align-items: center;
}

.events li strong {
  font-weight: 600;
}

.events li .time {
  color: var(--muted-text);
  font-size: 14px;
}

.center-col {
  display: flex;
  align-items: center;
  justify-content: center;
}

.floating-buttons {
  background: var(--surface);
  border: 1px solid var(--card-border);
  padding: 18px;
  border-radius: 20px; /* Slightly increased for consistency */
  display: flex;
  flex-direction: column;
  gap: 18px;
  box-shadow: 0 8px 18px rgba(16, 24, 40, 0.04);
  transition: padding 0.12s ease;
}

.calendar {
  padding: clamp(10px, 1.5vw, 18px);
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.cal-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 6px;
}

.cal-top h3 {
  margin: 0;
  font-size: 1.05rem;
}

.weekdays {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  text-align: center;
  color: #777;
  margin: 0;
  padding: 6px 0;
  border-bottom: 1px solid var(--muted-2);
}

.weekdays div {
  font-size: 13px;
}

.days-grid {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 0;
  text-align: left;
  border: 1px solid rgba(0,0,0,0.85);
  background: transparent;
}

.days-grid .day {
  padding: 8px 10px;
  border-right: 1px solid rgba(0,0,0,0.85);
  border-bottom: 1px solid rgba(0,0,0,0.85);
  color: var(--muted-text);
  min-height: clamp(44px, 8vw, 64px);
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  justify-content: flex-start;
  cursor: pointer;
  transition: background 0.22s ease, color 0.22s ease, box-shadow 0.22s ease;
  will-change: box-shadow;
}

.days-grid .day.other-month {
  opacity: 0.28;
}

.days-grid .day:hover {
  transform: none;
  background: linear-gradient(180deg, #fff, var(--muted-2));
  color: var(--text);
  box-shadow: var(--glass-shadow);
}

.days-grid .day.selected {
  background: var(--accent);
  color: #fff;
  box-shadow: 0 12px 32px rgba(3, 169, 244, 0.22);
  transform: none;
}

.days-grid .day .dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: var(--accent);
  margin-top: auto;
  align-self: flex-end;
}

.days-grid .day.today {
  box-shadow: 0 8px 22px rgba(3, 169, 244, 0.18);
  animation: todayPulse 2.2s infinite;
  border-radius: 50%;
  width: 44px;
  height: 44px;
  display: inline-grid;
  place-items: center;
  margin: 0 auto;
}

.days-grid div {
  padding: 8px;
  border-radius: 6px;
  color: var(--muted-text);
  transition: all 0.12s ease;
}

.days-grid div:hover {
  background: var(--muted-2);
  transform: translateY(-4px);
  color: var(--text);
}

.days-grid .day .date-num {
  font-weight: 600;
  font-size: clamp(12px, 1.6vw, 14px);
  color: var(--text);
  margin-bottom: 6px;
}

.days-grid .day.other-month .date-num {
  color: var(--muted-text);
}

.days-grid .day:nth-child(7n) {
  border-right: 0;
}

.days-grid .day:nth-child(n+36) {
  border-bottom: 0;
}

.notice {
  margin-top: 18px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.notice h3 {
  margin: 0 0 8px;
  font-weight: 700;
}

.notice .notice-body {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

@keyframes todayPulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.06); }
  100% { transform: scale(1); }
}

/* New animations for enhanced dashboard */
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

@keyframes fadeInScale {
  from {
    opacity: 0;
    transform: scale(0.9);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

@keyframes slideInLeft {
  from {
    opacity: 0;
    transform: translateX(-30px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes slideInRight {
  from {
    opacity: 0;
    transform: translateX(30px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes counter {
  from { width: 0; }
  to { width: var(--counter-width); }
}

.animate-fade-in-up {
  animation: fadeInUp 0.6s ease-out forwards;
}

.animate-fade-in-scale {
  animation: fadeInScale 0.5s ease-out forwards;
}

.animate-slide-in-left {
  animation: slideInLeft 0.6s ease-out forwards;
}

.animate-slide-in-right {
  animation: slideInRight 0.6s ease-out forwards;
}



/* Stats section styles */
.stats-section {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
  gap: 16px;
  margin-bottom: 24px;
}

.stat-card {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 20px;
  border-radius: 12px;
  text-align: center;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-3px);
}

.stat-number {
  font-size: 2rem;
  font-weight: bold;
  margin-bottom: 8px;
}

.stat-label {
  font-size: 0.9rem;
  opacity: 0.9;
}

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
  backdrop-filter: blur(5px);
}

.modal-content {
  background: white;
  margin: 15% auto;
  padding: 20px;
  border-radius: 12px;
  width: 90%;
  max-width: 500px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.3);
  animation: modalSlideIn 0.3s ease-out;
}

@keyframes modalSlideIn {
  from {
    transform: translateY(-50px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

.close {
  color: #aaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
  cursor: pointer;
}

.close:hover {
  color: black;
}

/* Enhanced floating buttons */
.floating-buttons .fab {
  background: linear-gradient(135deg, #03A9F4 0%, #0288d1 100%);
  border: none;
  width: 56px;
  height: 56px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(3, 169, 244, 0.3);
}

.floating-buttons .fab:hover {
  transform: scale(1.1);
  box-shadow: 0 8px 25px rgba(3, 169, 244, 0.4);
}

.floating-buttons .fab svg {
  transition: transform 0.3s ease;
}

.floating-buttons .fab:hover svg {
  transform: rotate(360deg);
}

/* Interactive Schedule Styles */
.nav-btn {
  background: var(--surface);
  border: 1px solid var(--card-border);
  padding: 8px 12px;
  border-radius: 50%;
  cursor: pointer;
  transition: all 0.3s ease;
  font-size: 18px;
  font-weight: bold;
  color: var(--text);
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.nav-btn:hover {
  background: var(--accent);
  color: white;
  transform: scale(1.1);
  box-shadow: 0 4px 15px rgba(3, 169, 244, 0.3);
}

.schedule-progress {
  margin: 12px 0;
  display: flex;
  align-items: center;
  gap: 12px;
}

.progress-bar {
  flex: 1;
  height: 8px;
  background: var(--muted-2);
  border-radius: 4px;
  overflow: hidden;
}

.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, #4CAF50 0%, #FF9800 50%, #2196F3 100%);
  border-radius: 4px;
  width: 0%;
  transition: width 0.5s ease;
}

.progress-text {
  font-size: 14px;
  color: var(--muted-text);
  font-weight: 500;
}

.event-item {
  background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.7) 100%);
  border-radius: 12px;
  margin-bottom: 8px;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  cursor: pointer;
  border-left: 4px solid transparent;
  overflow: hidden;
  position: relative;
}

.event-item:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.event-item.event-completed {
  opacity: 0.7;
}

.event-item.event-current {
  box-shadow: 0 0 20px rgba(3, 169, 244, 0.3);
  border-left-color: var(--accent);
  animation: pulse 2s infinite;
}

.event-item.event-upcoming {
  border-left-color: #4CAF50;
}

.event-content {
  display: flex;
  align-items: center;
  padding: 14px 16px;
  gap: 12px;
}

.event-check {
  width: 24px;
  height: 24px;
  border: 2px solid var(--muted-text);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  font-weight: bold;
  color: transparent;
  transition: all 0.3s ease;
  flex-shrink: 0;
}

.event-item[data-completed="true"] .event-check {
  background: #4CAF50;
  border-color: #4CAF50;
  color: white;
}

.event-item[data-completed="true"] strong {
  text-decoration: line-through;
  opacity: 0.6;
}

.event-item[data-completed="true"] .time {
  opacity: 0.6;
}

.add-event {
  width: 24px;
  height: 24px;
  border: 2px solid var(--muted-text);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  font-weight: bold;
  color: var(--muted-text);
  transition: all 0.3s ease;
  flex-shrink: 0;
}

.empty-slot:hover .add-event {
  background: var(--accent);
  border-color: var(--accent);
  color: white;
  transform: scale(1.1);
}

.empty-text {
  color: var(--muted-text);
  font-size: 14px;
  font-weight: 500;
}

.empty-slot:hover .empty-text {
  color: var(--accent);
}

.event-item strong {
  color: var(--text);
  font-weight: 600;
  transition: all 0.3s ease;
}

.event-item .time {
  color: var(--muted-text);
  font-size: 13px;
  margin-left: auto;
  transition: all 0.3s ease;
}

/* Color-coded events */
.event-science { border-left-color: #4CAF50; }
.event-math { border-left-color: #FF9800; }
.event-english { border-left-color: #2196F3; }

@keyframes pulse {
  0% { box-shadow: 0 0 20px rgba(3, 169, 244, 0.3); }
  50% { box-shadow: 0 0 30px rgba(3, 169, 244, 0.6); }
  100% { box-shadow: 0 0 20px rgba(3, 169, 244, 0.3); }
}

/* Enhanced calendar */
.days-grid .day {
  position: relative;
  overflow: hidden;
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.days-grid .day::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(135deg, rgba(3,169,244,0.1) 0%, rgba(3,169,244,0.05) 100%);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.days-grid .day:hover::before {
  opacity: 1;
}

.days-grid .day:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(3, 169, 244, 0.15);
}

.days-grid .day.selected {
  background: linear-gradient(135deg, #03A9F4 0%, #0288d1 100%);
  color: white;
  transform: scale(1.05);
  box-shadow: 0 12px 32px rgba(3, 169, 244, 0.3);
}

.days-grid .day.selected .date-num {
  color: white;
}

/* Ripple effect */
.ripple {
  position: relative;
  overflow: hidden;
}

.ripple::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 0;
  height: 0;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.6);
  transform: translate(-50%, -50%);
  transition: width 0.6s, height 0.6s;
}

.ripple.active::after {
  width: 300px;
  height: 300px;
}

/* Event tooltip */
.event-tooltip {
  position: absolute;
  background: rgba(0,0,0,0.9);
  color: white;
  padding: 8px 12px;
  border-radius: 6px;
  font-size: 13px;
  z-index: 1000;
  pointer-events: none;
  opacity: 0;
  transform: translateY(10px);
  transition: all 0.3s ease;
  white-space: nowrap;
  box-shadow: 0 4px 12px rgba(0,0,0,0.3);
  border: 1px solid rgba(255,255,255,0.1);
}

.event-tooltip.show {
  opacity: 1;
  transform: translateY(0);
}

.event-tooltip::before {
  content: '';
  position: absolute;
  top: -6px;
  left: 50%;
  transform: translateX(-50%);
  width: 0;
  height: 0;
  border-left: 6px solid transparent;
  border-right: 6px solid transparent;
  border-bottom: 6px solid rgba(0,0,0,0.9);
}

/* Event details modal */
.event-modal {
  display: none;
  position: fixed;
  z-index: 2000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0,0,0,0.7);
  backdrop-filter: blur(5px);
  animation: fadeIn 0.3s ease-out;
}

.event-modal-content {
  background: white;
  margin: 10% auto;
  padding: 24px;
  border-radius: 12px;
  width: 90%;
  max-width: 400px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.3);
  animation: slideInUp 0.3s ease-out;
  position: relative;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideInUp {
  from {
    transform: translateY(50px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

.event-modal .close {
  position: absolute;
  top: 12px;
  right: 16px;
  font-size: 28px;
  font-weight: bold;
  color: #666;
  cursor: pointer;
  transition: color 0.3s ease;
}

.event-modal .close:hover {
  color: #333;
}

.event-details h3 {
  margin: 0 0 16px 0;
  color: #333;
  font-size: 20px;
}

.event-details p {
  margin: 8px 0;
  color: #666;
}

.event-details .event-date {
  font-weight: bold;
  color: #03A9F4;
}

/* Month transition animation */
.calendar-transition {
  animation: monthSlide 0.4s ease-in-out;
}

@keyframes monthSlide {
  from {
    opacity: 0;
    transform: translateX(20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

/* Add event form */
.add-event-form {
  display: none;
  position: fixed;
  z-index: 2000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0,0,0,0.7);
  backdrop-filter: blur(5px);
  animation: fadeIn 0.3s ease-out;
}

.add-event-content {
  background: white;
  margin: 15% auto;
  padding: 24px;
  border-radius: 12px;
  width: 90%;
  max-width: 350px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.3);
  animation: slideInUp 0.3s ease-out;
}

.add-event-form .form-group {
  margin-bottom: 16px;
}

.add-event-form label {
  display: block;
  margin-bottom: 6px;
  font-weight: 600;
  color: #333;
}

.add-event-form input,
.add-event-form textarea {
  width: 100%;
  padding: 10px;
  border: 2px solid #e0e0e0;
  border-radius: 6px;
  font-size: 14px;
  transition: border-color 0.3s ease;
}

.add-event-form input:focus,
.add-event-form textarea:focus {
  outline: none;
  border-color: #03A9F4;
}

.add-event-form .btn {
  background: linear-gradient(135deg, #03A9F4 0%, #0288d1 100%);
  color: white;
  border: none;
  padding: 12px 24px;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 600;
  transition: transform 0.3s ease;
}

.add-event-form .btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(3, 169, 244, 0.3);
}

/* Keyboard navigation focus */
.days-grid .day:focus {
  outline: 2px solid #03A9F4;
  outline-offset: 2px;
}

/* Enhanced event display in calendar */
.days-grid .day .event {
  background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%);
  color: white;
  padding: 2px 6px;
  border-radius: 4px;
  font-size: 11px;
  margin-top: 2px;
  transition: transform 0.3s ease;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.days-grid .day .event:hover {
  transform: scale(1.05);
}

.event-title {
  flex: 1;
}

.event-delete {
  background: none;
  border: none;
  color: white;
  font-size: 14px;
  cursor: pointer;
  padding: 0;
  margin-left: 4px;
  opacity: 0.7;
}

.event-delete:hover {
  opacity: 1;
}

@media (max-width: 1100px) and (min-width: 761px) {
  .dashboard-grid {
    grid-template-columns: 1fr 72px minmax(300px, 1fr);
  }
  .calendar {
    padding: 14px;
  }
}

@media (max-width: 760px) {
  .container {
    padding: 0 12px;
  }
  .calendar {
    padding: 12px;
  }
  .days-grid .day {
    min-height: 54px;
    padding: 6px 8px;
  }
  .weekdays div {
    font-size: 12px;
  }
  .card {
    padding: 14px;
  }
  .greeting h1 {
    font-size: clamp(32px, 6vw, 40px);
  }
  .schedule {
    min-height: clamp(260px, 36vh, 380px);
  }
  .floating-buttons {
    padding: 12px;
  }
  .topnav {
    gap: 12px;
  }
  .topnav .nav-links li {
    padding: 8px 10px;
  }
  .dashboard-grid {
    grid-template-columns: 1fr;
    gap: 20px;
  }
  .site-logo {
    display: none;
  }
  .topnav {
    max-width: 92vw;
    padding: 10px;
  }
}

@media (max-width: 520px) {
  .calendar {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    padding-bottom: 12px;
  }
  .days-grid {
    min-width: 560px;
    grid-auto-flow: column;
    grid-auto-columns: minmax(56px, 1fr);
  }
  .weekdays {
    min-width: 560px;
  }
  .dashboard-grid {
    grid-template-columns: 1fr;
    gap: 14px;
  }
  .center-col {
    order: 2;
  }
  .left-col {
    order: 1;
  }
  .right-col {
    order: 3;
  }
}

@media (max-width: 420px) {
  .weekdays {
    font-size: 11px;
  }
  .days-grid {
    grid-template-columns: repeat(7, minmax(28px, 1fr));
    gap: 1px;
  }
  .days-grid .day {
    min-height: 44px;
    padding: 6px;
    font-size: 13px;
  }
  .days-grid .day .date-num {
    font-size: 13px;
  }
  .cal-top h3 {
    font-size: 0.96rem;
  }
  .cal-nav button {
    font-size: 16px;
    padding: 4px 6px;
  }
  .greeting h1 {
    font-size: clamp(24px, 5.5vw, 32px);
  }
  .site-logo img {
    max-height: 110px;
  }
  .avatar img {
    height: 26px;
    width: 26px;
  }
  .floating-buttons {
    padding: 10px;
  }
}

/* Note: original file ends here or has additional trailing rules */

/* ============== Inlined main.css ============== */
/* RESET AND BASE STYLES */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

html, body {
  height: 100%;
}

:root {
  --page-padding: 20px;
  --card-max-width: 420px;
  --accent-color: #007bff;
  --shadow-color: rgba(0, 123, 255, 0.15);
  --text-primary: #222222;
  --text-secondary: #666666;
  --background-gradient: linear-gradient(135deg, #00B8FF 0%, #34495e 100%);
}

body {
  font-family: 'Poppins', sans-serif;
  background: var(--background-gradient);
  color: var(--text-primary);
  -webkit-font-smoothing: antialiased;
  min-height: 100vh;
  font-size: 16px;
  line-height: 1.35;
}

.main-container {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  min-height: 100vh;
  padding: 40px var(--page-padding);
}

.login-form-container {
  background: #ffffff;
  border-radius: 32px;
  width: min(var(--card-max-width), 94%);
  max-width: calc(100% - 40px);
  padding: clamp(24px, 5vw, 48px) clamp(20px, 5vw, 40px);
  border: none;
  box-shadow: 0 12px 48px var(--shadow-color);
  transition: box-shadow 0.4s cubic-bezier(0.16, 0.84, 0.3, 1), transform 0.4s ease;
  will-change: box-shadow, transform;
  opacity: 1;
  transform: none;
  animation: none;
}



@media (max-width: 899px) {
  .login-form-container { position: static; transform: none; margin: 0 auto; animation: none; }
}

@media (max-width: 480px) {
  .login-form-container { padding: 20px 16px; border-radius: 24px; }
}

.login-title { text-align:center; font-size: clamp(22px, 3vw, 28px); font-weight:700; color:var(--accent-color); margin-bottom:clamp(16px,3.5vw,28px); font-family:'Poppins',sans-serif }
.logo-placeholder{ width:clamp(60px,12vw,84px); height:clamp(60px,12vw,84px); background:#f0f8fb; border-radius:50%; border:2px solid #4a9db8; margin:0 auto clamp(12px,3vw,20px); display:flex; align-items:center; justify-content:center; overflow:hidden }
.logo-image{ width:100%; height:100%; object-fit:cover; border-radius:50% }
.form-content{ display:flex; flex-direction:column; gap:16px }
.text-input,.password-input{ width:100%; padding:clamp(12px,2.8vw,14px) clamp(16px,3.5vw,20px); font-size:clamp(14px,2vw,16px); border-radius:50px; border:2px solid #e0e0e0; background:#fff }
.text-input:focus,.password-input:focus{ outline:none; border-color:var(--accent-color); box-shadow:0 0 0 4px rgba(0,123,255,0.1) }
.checkbox-row{ display:flex; justify-content:space-between; align-items:center; margin-top:12px; margin-bottom:8px; font-size:13px }
.login-button{ width:100%; background:linear-gradient(90deg,var(--accent-color) 0%,#0056b3 100%); color:#fff; border:none; padding:clamp(12px,3vw,16px) 28px; border-radius:50px; font-weight:700 }
.signup-link-row{ text-align:center; font-size:13px; color:var(--text-secondary); margin-top:8px }
@media (prefers-reduced-motion: reduce) { .login-button, .login-form-container, .login-form-container .form-content, .forgot-password-link, .signup-link { transition:none !important; animation:none !important } }

/* ============== Inlined responsive-utils.css ============== */
:root{ --site-max-width: 1180px; --page-gutter: 20px; }
.container, .page-container{ width:100%; max-width:var(--site-max-width); margin:0 auto; padding:0 clamp(12px,3vw,24px); box-sizing:border-box }
.center-row{ display:flex; align-items:center; justify-content:center }
.v-center{ display:flex; align-items:center }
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

  </style>
</head>
<body>
  <div class="bg-blobs" aria-hidden="true"></div>

  <a class="site-logo" href="./index.php">
    <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAUGBgsICwsLCwsNCwsLDQ4ODQ0ODg8NDg4ODQ8QEBARERAQEBAPExITDxARExQUExETFhYWExYVFRYZFhkWFhL/2wBDAQUFBQoHCggJCQgLCAoICwoKCQkKCgwJCgkKCQwNCwoLCwoLDQwLCwgLCwwMDA0NDAwNCgsKDQwNDQwTFBMTE5z/wAARCAHgAeADASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwD6qooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAorK1HVrbT13XEqpn7q/edvoo5/GvMr/AMczzHy7OHy89GZfMkP0Ucfzrrw+Cq1tYw0X2pe7H7zgxWZUcPpOd5fyR96X3Lb5nsDMFGWIAHUkgD8zxXPXPibT4DhrpGYdo8yf+g8frXl66Bq2pfvLlmRP71w+B+EY6fkKsR+H9NhO2W9e4k/552yb/wD0EPXbDAUo/HWdR9VSje3z/wA7Hm1M0rz/AIdCNJPaVeajf0jdfqdZL46s1+5HPJ/wFU/m1UT4/i7Wr/jIv/xNJBpVp/yz0i7m/wBqZhF/6E/9K0103+7oluP9+eP/AOJaqdPDR/5dSf8Aiqxi/wD0sy9rjJ6+3hH/AAUJyX3+zZmjx/H/AM+j/hIv/wATV+HxzZt9+OaP/gKt/JqedMz97Rbb/gE8f/xIqjNpFnj95pN1D7wt5n/oL/0oUMNL/l1Jf4akZP8A9KH7XGw19vB/46E4r7+RHU2/iOxn4W5QE9nzGf8Ax7j9a3lYMMggg9xyK8bk0PTpTtivmgf/AJ53KbP/AEIJ/WoG0TVNN/eW7s6f3oHzn/gHf8jSlgKUtIVnTfRVY2/EqGbV4fxMMqsV9qhLm/8AJdf0PbaK8msfG8sXyXkW/HVl+Rx9UPH8q9HsNTt75N8Egf1Xoy/7ynkVw4jBVKPxw0/mWsfvPUwmZ0cTpCfvdYS92S+T3+VzSrD1rWYtLi8x/mduI4x1c/0X1NSavq0WmwmWTk9EQfedvQf1PavANQ1GW/laaY5Y9B/Cq9lX2FdWW5e675paU1/5N5L9ThznOFhV7OFnWktOqgv5n59l8z2XwvrzalE6y48+JvmwMAox+Uge33fwrsq+b9H1JtPuY5h90cSD1Rvvf4/UV9Gxusiq6ncrAEH1B5FLNcJ7GpeK9ye3ZPqh5FmH1mlyzd6lLSTe8k/hl69GPoooryz3AooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKK"," alt="Site logo">
  </a>

  <main class="container" style="display: flex; justify-content: flex-start; align-items: center; min-height: calc(100vh - 70px); padding: 0 2rem;">
    <?php $current = 'home'; include __DIR__ . '/navbar.php'; ?>

    <header class="greeting">
    </header>

    <section class="stats-section animate-fade-in-scale" style="transform: translateX(-30px);">
      <div class="stat-card">
        <div class="stat-number" data-target="15">0</div>
        <div class="stat-label">Tasks Completed</div>
      </div>
      <div class="stat-card">
        <div class="stat-number" data-target="8">0</div>
        <div class="stat-label">Hours Studied</div>
      </div>
      <div class="stat-card">
        <div class="stat-number" data-target="92">0</div>
        <div class="stat-label">Attendance %</div>
      </div>
      <div class="stat-card">
        <div class="stat-number" data-target="5">0</div>
        <div class="stat-label">Achievements</div>
      </div>
    </section>

    <section class="dashboard-grid">
      <aside class="left-col">
        <div class="card schedule">
          <div class="schedule-top">
            <button class="nav-btn prev-day" id="prevDay" aria-label="Previous day">‹</button>
            <h2 id="currentDay">Wednesday</h2>
            <button class="nav-btn next-day" id="nextDay" aria-label="Next day">›</button>
          </div>
          <div class="schedule-progress">
            <div class="progress-bar">
              <div class="progress-fill" id="progressFill"></div>
            </div>
            <span class="progress-text" id="progressText">0/3 completed</span>
          </div>
          <ul class="events" id="eventsList">
            <!-- Events will be rendered dynamically -->
          </ul>
          <div class="pagination-controls">
            <button class="nav-btn" id="prevPage" aria-label="Previous page">‹</button>
            <span id="pageIndicator">1/1</span>
            <button class="nav-btn" id="nextPage" aria-label="Next page">›</button>
          </div>
        </div>
      </aside>

      <div class="center-col">
        <div class="floating-buttons">
          <button class="fab">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="18" height="18" rx="4" stroke="#03A9F4" stroke-width="1.5" fill="#fff"/><path d="M12 8v5" stroke="#03A9F4" stroke-width="1.5" stroke-linecap="round"/><path d="M9 11l3-3 3 3" stroke="#03A9F4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>

          <button class="fab">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="18" height="18" rx="4" stroke="#03A9F4" stroke-width="1.5" fill="#fff"/><path d="M8 12h8" stroke="#03A9F4" stroke-width="1.5" stroke-linecap="round"/></svg>
          </button>
        </div>
      </div>

      <aside class="right-col">
        <div class="card calendar" aria-label="Calendar">
          <div class="cal-top">
            <h3 id="monthLabel">November 2020</h3>
            <div class="cal-nav">
              <button id="prevMonth" aria-label="Previous month">‹</button>
              <button id="nextMonth" aria-label="Next month">›</button>
            </div>
          </div>
          <div class="weekdays">
            <div>Mo</div><div>Tu</div><div>We</div><div>Th</div><div>Fr</div><div>Sa</div><div>Su</div>
          </div>
          <div id="daysGrid" class="days-grid" role="grid" aria-label="Days"></div>
        </div>

        <div class="card notice">
          <h3>Today's Notices</h3>
          <div class="notice-body" id="noticeBody">
            <p>No notices for today.</p>
          </div>
        </div>
      </aside>
    </section>

    <!-- Add Task Modal -->
    <div id="addTaskModal" class="modal">
      <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Add New Task</h2>
        <form id="addTaskForm">
          <div class="form-group">
            <label for="taskTitle">Task Title:</label>
            <input type="text" id="taskTitle" name="taskTitle" required>
          </div>
          <div class="form-group">
            <label for="taskDescription">Description:</label>
            <textarea id="taskDescription" name="taskDescription"></textarea>
          </div>
          <div class="form-group">
            <label for="taskDueDate">Due Date:</label>
            <input type="date" id="taskDueDate" name="taskDueDate">
          </div>
          <button type="submit" class="btn-primary">Add Task</button>
        </form>
      </div>
    </div>
  </main>

  <script>
    // Inlined calendar.js
    const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    const sampleEvents = {
      // sample events from original calendar.js
      '2023-11-10': [{ title: 'Exam', color: '#ff6b6b' }],
      '2023-11-15': [{ title: 'Meeting', color: '#6b8cff' }]
    };



    (function initCalendar(){
      const today = new Date();
      let cy = today.getFullYear();
      let cm = today.getMonth();
      let selectedDate = null;
      const prevBtn = document.getElementById('prevMonth');
      const nextBtn = document.getElementById('nextMonth');
      const daysGrid = document.getElementById('daysGrid');

      // Create tooltip element
      const tooltip = document.createElement('div');
      tooltip.className = 'event-tooltip';
      document.body.appendChild(tooltip);

      // Create event modal
      const eventModal = document.createElement('div');
      eventModal.className = 'event-modal';
      eventModal.innerHTML = `
        <div class="event-modal-content">
          <span class="close">&times;</span>
          <div class="event-details"></div>
        </div>
      `;
      document.body.appendChild(eventModal);

      // Create add event form
      const addEventForm = document.createElement('div');
      addEventForm.className = 'add-event-form';
      addEventForm.innerHTML = `
        <div class="add-event-content">
          <h3>Add New Event</h3>
          <form class="add-event-form-content">
            <div class="form-group">
              <label for="eventTitle">Event Title:</label>
              <input type="text" id="eventTitle" required>
            </div>
            <div class="form-group">
              <label for="eventDescription">Description:</label>
              <textarea id="eventDescription"></textarea>
            </div>
            <div class="form-group">
              <label for="eventTime">Time:</label>
              <input type="text" id="eventTime" placeholder="e.g., 9:00 AM - 10:00 AM">
            </div>
            <button type="submit" class="btn">Add Event</button>
            <button type="button" class="btn cancel-btn">Cancel</button>
          </form>
        </div>
      `;
      document.body.appendChild(addEventForm);

      renderCalendar(cy, cm);

      // Enhanced renderCalendar with interactivity
      function renderCalendar(year, month) {
        const monthLabel = document.getElementById('monthLabel');
        const daysGrid = document.getElementById('daysGrid');
        monthLabel.textContent = `${monthNames[month]} ${year}`;
        daysGrid.classList.add('calendar-transition');

        setTimeout(() => daysGrid.classList.remove('calendar-transition'), 400);

        daysGrid.innerHTML = '';
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const today = new Date();

        for (let i = 0; i < firstDay; i++) {
          const empty = document.createElement('div');
          empty.className = 'day empty';
          daysGrid.appendChild(empty);
        }

        for (let d = 1; d <= daysInMonth; d++) {
          const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
          const dayEl = document.createElement('div');
          dayEl.className = 'day';
          dayEl.setAttribute('data-date', dateStr);
          dayEl.setAttribute('tabindex', '0');

          const num = document.createElement('div');
          num.className = 'date-num';
          num.textContent = d;
          dayEl.appendChild(num);

          // Check if it's today
          if (year === today.getFullYear() && month === today.getMonth() && d === today.getDate()) {
            dayEl.classList.add('today');
          }

          // Check if selected
          if (selectedDate === dateStr) {
            dayEl.classList.add('selected');
          }

          if (sampleEvents[dateStr]) {
            sampleEvents[dateStr].forEach((ev, index) => {
              const evEl = document.createElement('div');
              evEl.className = 'event';
              evEl.innerHTML = `
                <span class="event-title">${ev.title}</span>
                <button class="event-delete" data-date="${dateStr}" data-index="${index}" aria-label="Delete event">×</button>
              `;
              evEl.style.background = ev.color || '#888';
              dayEl.appendChild(evEl);

              // Add delete event listener
              const deleteBtn = evEl.querySelector('.event-delete');
              deleteBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                sampleEvents[dateStr].splice(index, 1);
                if (sampleEvents[dateStr].length === 0) {
                  delete sampleEvents[dateStr];
                }
                renderCalendar(cy, cm);
              });
            });
          }

          // Add event listeners
          dayEl.addEventListener('click', (e) => handleDayClick(e, dateStr, dayEl));
          dayEl.addEventListener('dblclick', (e) => handleDayDoubleClick(e, dateStr));
          dayEl.addEventListener('mouseenter', (e) => handleDayHover(e, dateStr));
          dayEl.addEventListener('mouseleave', () => handleDayLeave());
          dayEl.addEventListener('keydown', (e) => handleKeyDown(e, dateStr, dayEl));

          daysGrid.appendChild(dayEl);
        }
      }

      function handleDayClick(e, dateStr, dayEl) {
        // Add ripple effect
        dayEl.classList.add('ripple', 'active');
        setTimeout(() => dayEl.classList.remove('active'), 600);

        // Clear previous selection
        document.querySelectorAll('.day.selected').forEach(el => el.classList.remove('selected'));
        selectedDate = dateStr;
        dayEl.classList.add('selected');

        // Show event details if events exist
        if (sampleEvents[dateStr] && sampleEvents[dateStr].length > 0) {
          showEventModal(dateStr);
        }
      }

      function handleDayDoubleClick(e, dateStr) {
        e.preventDefault();
        showAddEventForm(dateStr);
      }

      function handleDayHover(e, dateStr) {
        if (sampleEvents[dateStr] && sampleEvents[dateStr].length > 0) {
          const event = sampleEvents[dateStr][0]; // Show first event
          tooltip.textContent = `${event.title}${event.time ? ` - ${event.time}` : ''}`;
          tooltip.classList.add('show');

          const rect = e.target.getBoundingClientRect();
          tooltip.style.left = `${rect.left + rect.width / 2}px`;
          tooltip.style.top = `${rect.top - 10}px`;
        }
      }

      function handleDayLeave() {
        tooltip.classList.remove('show');
      }

      function handleKeyDown(e, dateStr, dayEl) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          handleDayClick(e, dateStr, dayEl);
        }
      }

      function showEventModal(dateStr) {
        const events = sampleEvents[dateStr];
        const details = eventModal.querySelector('.event-details');
        const date = new Date(dateStr);

        details.innerHTML = `
          <h3>Events for ${date.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</h3>
          ${events.map(event => `
            <p><strong>${event.title}</strong></p>
            ${event.description ? `<p>${event.description}</p>` : ''}
            ${event.time ? `<p><span class="event-date">Time: ${event.time}</span></p>` : ''}
          `).join('<hr>')}
        `;

        eventModal.style.display = 'block';
      }

      function showAddEventForm(dateStr) {
        const form = addEventForm.querySelector('.add-event-form-content');
        const titleInput = document.getElementById('eventTitle');
        const descInput = document.getElementById('eventDescription');
        const timeInput = document.getElementById('eventTime');

        form.onsubmit = (e) => {
          e.preventDefault();
          const title = titleInput.value.trim();
          const description = descInput.value.trim();
          const time = timeInput.value.trim();

          if (title) {
            if (!sampleEvents[dateStr]) sampleEvents[dateStr] = [];
            sampleEvents[dateStr].push({
              title,
              description: description || null,
              time: time || null,
              color: '#03A9F4'
            });
            renderCalendar(cy, cm);
            hideAddEventForm();
          }
        };

        addEventForm.querySelector('.cancel-btn').onclick = hideAddEventForm;
        addEventForm.style.display = 'block';
        titleInput.focus();
      }

      function hideAddEventForm() {
        addEventForm.style.display = 'none';
        const form = addEventForm.querySelector('.add-event-form-content');
        form.reset();
      }

      // Modal close handlers
      eventModal.querySelector('.close').onclick = () => eventModal.style.display = 'none';
      window.onclick = (event) => {
        if (event.target == eventModal) {
          eventModal.style.display = 'none';
        }
        if (event.target == addEventForm) {
          hideAddEventForm();
        }
      };

      prevBtn.addEventListener('click', () => {
        cm--; if (cm < 0) { cm = 11; cy--; }
        renderCalendar(cy, cm);
      });
      nextBtn.addEventListener('click', () => {
        cm++; if (cm > 11) { cm = 0; cy++; }
        renderCalendar(cy, cm);
      });
    })();

    // Counter animation
    function animateCounters() {
      const counters = document.querySelectorAll('.stat-number');
      counters.forEach(counter => {
        const target = +counter.getAttribute('data-target');
        const increment = target / 100;
        let current = 0;
        const timer = setInterval(() => {
          current += increment;
          if (current >= target) {
            counter.textContent = target;
            clearInterval(timer);
          } else {
            counter.textContent = Math.floor(current);
          }
        }, 20);
      });
    }

    // Run counters on load
    window.addEventListener('load', animateCounters);

    // Modal functionality
    const addTaskModal = document.getElementById('addTaskModal');
    const addTaskBtn = document.querySelector('.fab:first-child');
    const closeBtn = document.querySelector('.close');

    addTaskBtn.onclick = () => addTaskModal.style.display = 'block';
    closeBtn.onclick = () => addTaskModal.style.display = 'none';

    window.onclick = (event) => {
      if (event.target == addTaskModal) {
        addTaskModal.style.display = 'none';
      }
    };

    // Interactive Schedule Functionality
    const daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    let currentDayIndex = new Date().getDay();

    const currentDayElement = document.getElementById('currentDay');
    const prevDayBtn = document.getElementById('prevDay');
    const nextDayBtn = document.getElementById('nextDay');
    const eventsList = document.getElementById('eventsList');
    const progressFill = document.getElementById('progressFill');
    const progressText = document.getElementById('progressText');

    // Pagination variables
    let currentPage = 1;
    const eventsPerPage = 4;
    const prevPageBtn = document.getElementById('prevPage');
    const nextPageBtn = document.getElementById('nextPage');
    const pageIndicator = document.getElementById('pageIndicator');

    // Schedule data loaded from database
    let scheduleData = {};

    // Load events from database
    async function loadEvents() {
      try {
        const response = await fetch('events.php');
        const data = await response.json();
        scheduleData = data;
        renderEvents();
      } catch (error) {
        console.error('Error loading events:', error);
      }
    }

    // Update event completion status
    async function updateEventCompletion(eventId, completed) {
      try {
        const response = await fetch('events.php', {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({ id: eventId, completed: completed })
        });
        const result = await response.json();
        if (!result.success) {
          console.error('Error updating event:', result.error);
        }
      } catch (error) {
        console.error('Error updating event:', error);
      }
    }

    // Add new event
    async function addEvent(subject, timeRange, dayOfWeek, eventType = 'general') {
      try {
        const response = await fetch('events.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            subject: subject,
            time_range: timeRange,
            day_of_week: dayOfWeek,
            event_type: eventType
          })
        });
        const result = await response.json();
        if (result.success) {
          loadEvents(); // Reload events after adding
        } else {
          console.error('Error adding event:', result.error);
        }
      } catch (error) {
        console.error('Error adding event:', error);
      }
    }

    // Delete event
    async function deleteEvent(eventId) {
      if (confirm('Are you sure you want to delete this event?')) {
        try {
          const response = await fetch('events.php', {
            method: 'DELETE',
            headers: {
              'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: eventId })
          });
          const result = await response.json();
          if (result.success) {
            loadEvents(); // Reload events after deleting
          } else {
            console.error('Error deleting event:', result.error);
          }
        } catch (error) {
          console.error('Error deleting event:', error);
        }
      }
    }

    function updateCurrentDay() {
      currentDayElement.textContent = daysOfWeek[currentDayIndex];
    }

    function renderEvents() {
      const events = scheduleData[currentDayIndex] || [];
      const totalPages = Math.ceil(events.length / eventsPerPage);
      const startIndex = (currentPage - 1) * eventsPerPage;
      const endIndex = startIndex + eventsPerPage;
      const eventsToShow = events.slice(startIndex, endIndex);
      eventsList.innerHTML = '';

      eventsToShow.forEach((event, index) => {
        const li = document.createElement('li');
        li.className = `event-item event-${event.type}`;
        li.setAttribute('data-completed', event.completed);
        li.setAttribute('data-time', event.time);

        li.innerHTML = `
          <div class="event-content">
            <span class="event-check">${event.completed ? '✓' : '○'}</span>
            <strong>${event.subject}</strong>
            <span class="time">${formatTime(event.time)}</span>
            <button class="delete-event" data-id="${event.id}" aria-label="Delete event">×</button>
          </div>
        `;

        const deleteBtn = li.querySelector('.delete-event');
        deleteBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          deleteEvent(event.id);
        });

        li.addEventListener('click', () => toggleEventCompletion(event.id));
        eventsList.appendChild(li);
      });

      // Add empty slots
      for (let i = eventsToShow.length; i < eventsPerPage; i++) {
        const li = document.createElement('li');
        li.className = 'event-item empty-slot';
        li.innerHTML = `
          <div class="event-content">
            <span class="add-event">+</span>
            <span class="empty-text">Add event</span>
          </div>
        `;
        li.addEventListener('click', () => addNewEvent());
        eventsList.appendChild(li);
      }

      updateProgress();
      updatePageIndicator();
      const paginationControls = document.querySelector('.pagination-controls');
      paginationControls.style.display = totalPages > 1 ? 'flex' : 'none';
    }

    function formatTime(timeRange) {
      if (timeRange === 'All Day') return timeRange;
      const [start, end] = timeRange.split('-');
      return `${start} - ${end}`;
    }

    async function toggleEventCompletion(eventId) {
      const events = scheduleData[currentDayIndex] || [];
      const event = events.find(e => e.id === eventId);
      if (event) {
        const newCompleted = !event.completed;
        await updateEventCompletion(eventId, newCompleted);
        event.completed = newCompleted; // optimistic update
        renderEvents();
      }
    }

    function updateProgress() {
      const events = scheduleData[currentDayIndex] || [];
      const totalEvents = events.length;
      const completedEvents = events.filter(event => event.completed).length;

      const progressPercentage = totalEvents > 0 ? (completedEvents / totalEvents) * 100 : 0;
      progressFill.style.width = `${progressPercentage}%`;
      progressText.textContent = `${completedEvents}/${totalEvents} completed`;
    }

    function updatePageIndicator() {
      const events = scheduleData[currentDayIndex] || [];
      const totalPages = Math.ceil(events.length / eventsPerPage);
      pageIndicator.textContent = `${currentPage}/${totalPages}`;
    }

    function addNewEvent() {
      const subject = prompt('Enter event subject:');
      const timeRange = prompt('Enter time range (e.g., 9:00-10:00):');
      if (subject && timeRange) {
        addEvent(subject, timeRange, currentDayIndex, 'general');
      }
    }

    // Event listeners for day navigation
    prevDayBtn.addEventListener('click', () => {
      currentDayIndex = (currentDayIndex - 1 + 7) % 7;
      updateCurrentDay();
      renderEvents();
    });

    nextDayBtn.addEventListener('click', () => {
      currentDayIndex = (currentDayIndex + 1) % 7;
      updateCurrentDay();
      renderEvents();
    });

    // Event listeners for pagination
    prevPageBtn.addEventListener('click', () => {
      if (currentPage > 1) {
        currentPage--;
        renderEvents();
      }
    });

    nextPageBtn.addEventListener('click', () => {
      const events = scheduleData[currentDayIndex] || [];
      const totalPages = Math.ceil(events.length / eventsPerPage);
      if (currentPage < totalPages) {
        currentPage++;
        renderEvents();
      }
    });

    // Initialize
    updateCurrentDay();
    renderEvents();

    // Function to update notice board with today's calendar events
    function updateNotices() {
      const today = new Date();
      const todayStr = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;
      const noticeBody = document.getElementById('noticeBody');
      const events = sampleEvents[todayStr] || [];
      if (events.length > 0) {
        noticeBody.innerHTML = events.map(event => `<p>${event.title}${event.time ? ` - ${event.time}` : ''}</p>`).join('');
      } else {
        noticeBody.innerHTML = '<p>No notices for today.</p>';
      }
    }

    // Update notices initially
    updateNotices();
    </script>
</body>
</html>
