<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm py-3">
  <div class="container">
    <a class="navbar-brand fw-bold text-uppercase" href="dashboard.php">
      <i class="bi bi-file-earmark-person"></i> Resume Builder
    </a>


<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
  <span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse justify-content-end" id="navbarNav">
  <ul class="navbar-nav">
    <li class="nav-item mx-2">
      <a class="nav-link fw-semibold <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
        <i class="bi bi-speedometer2 me-1"></i> Dashboard
      </a>
    </li>
    <li class="nav-item mx-2">
      <a class="nav-link fw-semibold <?php echo basename($_SERVER['PHP_SELF']) == 'view_resume.php' ? 'active' : ''; ?>" href="view_resume.php">
        <i class="bi bi-person-vcard me-1"></i> View Resume
      </a>
    </li>
    <li class="nav-item mx-2">
      <a class="nav-link fw-semibold" href="logout.php">
        <i class="bi bi-box-arrow-right me-1"></i> Logout
      </a>
    </li>
  </ul>
</div>


  </div>
</nav>

<!-- Bootstrap Icons -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
