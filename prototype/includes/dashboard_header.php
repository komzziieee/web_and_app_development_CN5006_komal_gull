<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Dashboard'; ?> | Metropolitan College Athens</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>/css/style.css">
      <script>
        window.BASE_URL = '<?php echo BASE_URL; ?>';
    </script>
    <?php if (isset($custom_css)): ?>
        <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>/css/<?php echo $custom_css; ?>">
    <?php endif; ?>
</head>
<body>

<button class="theme-toggle" aria-label="Toggle dark mode">
    <span class="icon-moon">🌙</span>
    <span class="icon-sun">☀️</span>
</button>

<div class="dashboard">
    <header class="dashboard-header">
        <div class="dashboard-nav-left">
            <a href="<?php echo BASE_URL; ?>/index.php" class="dashboard-logo">M<span>C</span></a>
            <nav class="nav">
                <a href="<?php echo BASE_URL; ?>/views/dashboard.php" class="nav-link <?php echo ($current_page ?? '') === 'dashboard' ? 'active' : ''; ?>">
                    <span class="nav-icon">🏠</span>
                    <span class="nav-text">Dashboard</span>
                </a>
                <?php if ($user['role_id'] == User::ROLE_STUDENT): ?>
                    <a href="<?php echo BASE_URL; ?>/views/subject/subjects.php" class="nav-link <?php echo ($current_page ?? '') === 'subjects' ? 'active' : ''; ?>">
                        <span class="nav-icon">📚</span>
                        <span class="nav-text">My Courses</span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>/views/subject/browse-subjects.php" class="nav-link <?php echo ($current_page ?? '') === 'browse-subjects' ? 'active' : ''; ?>">
                        <span class="nav-icon">🔍</span>
                        <span class="nav-text">Browse Courses</span>
                    </a>

                    <a href="<?php echo BASE_URL; ?>/views/assignment/assignments.php" class="nav-link <?php echo ($current_page ?? '') === 'assignments' ? 'active' : ''; ?>">
                        <span class="nav-icon">📝</span>
                        <span class="nav-text">Assignments</span>
                    </a>
               <a href="<?php echo BASE_URL; ?>/views/grade/grades.php" class="nav-link <?php echo ($current_page ?? '') === 'grades' ? 'active' : ''; ?>">
                        <span class="nav-icon">📊</span>
                        <span class="nav-text">Grades</span>
                    </a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>/views/subject/subjects.php" class="nav-link <?php echo ($current_page ?? '') === 'subjects' ? 'active' : ''; ?>">
                        <span class="nav-icon">📖</span>
                        <span class="nav-text">My Courses</span>
                    </a>
            <a href="<?php echo BASE_URL; ?>/views/student/students.php" class="nav-link <?php echo ($current_page ?? '') === 'students' ? 'active' : ''; ?>">
        <span class="nav-icon">👥</span>
        <span class="nav-text">Students</span>
    </a>

                    <a href="<?php echo BASE_URL; ?>/views/assignment/assignments.php" class="nav-link <?php echo ($current_page ?? '') === 'assignments' ? 'active' : ''; ?>">
                        <span class="nav-icon">📋</span>
                        <span class="nav-text">Assignments</span>
                    </a>
                <?php endif; ?>
            </nav>
        </div>
        
        <div class="dashboard-nav-right">
            <div class="user-info">
                <div class="user-avatar"><?php echo strtoupper(substr($user['username'], 0, 1)); ?></div>
                <div class="user-details">
                    <div class="user-name"><?php echo htmlspecialchars($user['username']); ?></div>
                    <div class="user-role"><?php echo htmlspecialchars($roleName); ?></div>
                </div>
            </div>
            <a href="?logout=1" class="btn-logout">
                <span>Logout</span>
                <span class="logout-icon">→</span>
            </a>
        </div>
        <div class="nav-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </header>

    <main class="dashboard-content">