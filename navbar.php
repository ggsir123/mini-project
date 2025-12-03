<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<style>
    /* Top Navbar */
    .navbar {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.75rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        height: 70px;
    }

    .navbar-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.3rem;
        font-weight: 700;
    }

    .navbar-brand i {
        font-size: 1.5rem;
    }

    /* Center nav menu */
    .navbar-menu {
        display: flex;
        list-style: none;
        gap: 0;
        flex: 1;
        justify-content: center;
    }

    .navbar-menu li a {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 10px 16px;
        color: rgba(255,255,255,0.85);
        text-decoration: none;
        transition: all 0.3s ease;
        border-bottom: 3px solid transparent;
        font-size: 0.95rem;
    }

    .navbar-menu li a:hover,
    .navbar-menu li a.active {
        color: white;
        background: rgba(255,255,255,0.1);
        border-bottom-color: #fff;
    }

    /* Right side buttons */
    .navbar-right {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .navbar-btn {
        background: transparent;
        border: 1px solid rgba(255,255,255,0.3);
        color: white;
        padding: 8px 16px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .navbar-btn:hover {
        background: rgba(255,255,255,0.15);
        border-color: rgba(255,255,255,0.6);
    }

    .navbar-btn.logout {
        border-color: rgba(255,100,100,0.3);
    }

    .navbar-btn.logout:hover {
        background: rgba(255,100,100,0.15);
        border-color: rgba(255,100,100,0.6);
    }

    /* Mobile menu toggle */
    .navbar-toggle {
        display: none;
        background: transparent;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
    }

    /* Dark mode */
    html.dark .navbar {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .navbar-menu {
            gap: 0;
        }

        .navbar-menu li a {
            padding: 10px 12px;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 768px) {
        .navbar {
            padding: 0.75rem 1rem;
            flex-wrap: wrap;
        }

        .navbar-brand {
            font-size: 1.1rem;
        }

        .navbar-menu {
            display: none;
            position: absolute;
            top: 70px;
            left: 0;
            right: 0;
            flex-direction: column;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            z-index: 999;
        }

        .navbar-menu.active {
            display: flex;
        }

        .navbar-menu li a {
            padding: 12px 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .navbar-toggle {
            display: block;
        }

        .navbar-right {
            gap: 0.5rem;
        }

        .navbar-btn {
            padding: 6px 12px;
            font-size: 0.8rem;
        }
    }

    @media (max-width: 480px) {
        .navbar-brand span {
            display: none;
        }

        .navbar-menu li a {
            font-size: 0.85rem;
            padding: 10px 10px;
        }
    }
</style>

<!-- Top Navbar -->
<nav class="navbar">
    <div class="navbar-brand">
        <i class="fas fa-graduation-cap"></i>
        <span>Student Portal</span>
    </div>

    <button class="navbar-toggle" id="navToggle">
        <i class="fas fa-bars"></i>
    </button>

    <ul class="navbar-menu" id="navMenu">
        <li><a href="DashBoard.php" class="<?php echo ($current ?? '') === 'home' ? 'active' : ''; ?>"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="Grades.php" class="<?php echo ($current ?? '') === 'grades' ? 'active' : ''; ?>"><i class="fas fa-chart-bar"></i> Grades</a></li>
        <li><a href="Documents.php" class="<?php echo ($current ?? '') === 'documents' ? 'active' : ''; ?>"><i class="fas fa-book"></i> Documents</a></li>
        <li><a href="Student_profile.php" class="<?php echo ($current ?? '') === 'profile' ? 'active' : ''; ?>"><i class="fas fa-user-circle"></i> Profile</a></li>
        <li><a href="Sittings.php" class="<?php echo ($current ?? '') === 'sittings' ? 'active' : ''; ?>"><i class="fas fa-tasks"></i> Sittings</a></li>
    </ul>

    <div class="navbar-right">
        <button id="themeToggle" class="navbar-btn">🌙</button>
        <a href="/todo-apps/logout.php" class="navbar-btn logout">Logout</a>
    </div>
</nav>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
<script>
(function(){
  const key = 'student_portal_theme';
  const toggle = document.getElementById('themeToggle');

  function setTheme(isDark){
    document.documentElement.classList.toggle('dark', isDark);
    toggle.textContent = isDark ? '☀️' : '🌙';
    localStorage.setItem(key, isDark ? 'dark' : 'light');
  }

  const saved = localStorage.getItem(key);
  if (saved === 'dark') setTheme(true);
  else if (saved === 'light') setTheme(false);
  else {
    const prefers = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    setTheme(prefers);
  }

  toggle.addEventListener('click', () => {
    setTheme(!document.documentElement.classList.contains('dark'));
  });
})();

document.getElementById('navToggle').addEventListener('click', () => {
  document.getElementById('navMenu').classList.toggle('active');
});
</script>
