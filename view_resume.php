<?php 
include("config.php"); 
session_start(); 

if (!isset($_SESSION['user_id'])) {
  header("Location: index.php");
  exit();
}

$uid = $_SESSION['user_id'];

$sql = "SELECT u.email AS user_email, r.* 
        FROM users u 
        LEFT JOIN resumes r ON u.id = r.user_id
        WHERE u.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Resume — Resume Builder</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #6c63ff, #0984e3);
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .resume-container {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 30px 15px;
    }
    .resume-card {
      background: #fff;
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 5px 25px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 900px;
      transition: 0.3s ease;
    }
    .resume-card:hover {
      transform: translateY(-4px);
    }
    h2 {
      text-align: center;
      color: #0984e3;
      font-weight: 700;
      margin-bottom: 5px;
    }
    .job-title {
      text-align: center;
      color: #6c757d;
      margin-bottom: 20px;
    }
    h4 {
      color: #343a40;
      font-weight: 600;
      border-bottom: 2px solid #0984e3;
      padding-bottom: 5px;
      margin-top: 25px;
      display: flex;
      align-items: center;
      gap: 6px;
    }
    h4 i {
      color: #0984e3;
    }
    p {
      color: #555;
      line-height: 1.6;
      white-space: pre-wrap;
      margin-bottom: 10px;
    }
    .action-buttons {
      text-align: center;
      margin-top: 30px;
    }
    .action-buttons a {
      margin: 5px;
    }
    @media (max-width: 768px) {
      .resume-card {
        padding: 25px 20px;
      }
      h2 {
        font-size: 1.6rem;
      }
    }
  </style>
</head>
<body>

<?php include("includes/header.php"); ?>

<div class="resume-container">
  <div class="resume-card">
    <?php if ($data && !empty($data['name'])): ?>
      <h2><?= htmlspecialchars($data['name']) ?></h2>
      <p class="job-title"><?= htmlspecialchars($data['job_title'] ?? '') ?></p>
      <p><?= nl2br(htmlspecialchars($data['summary'] ?? '')) ?></p>

      <h4><i class="bi bi-person-lines-fill"></i> Contact Information</h4>
      <p><strong>Email:</strong> <?= htmlspecialchars($data['user_email']) ?></p>
      <p><strong>Phone:</strong> <?= htmlspecialchars($data['phone'] ?? '') ?></p>
      <p><strong>Address:</strong> <?= htmlspecialchars($data['address'] ?? '') ?></p>

      <h4><i class="bi bi-mortarboard-fill"></i> Education</h4>
      <p><?= nl2br(htmlspecialchars($data['education'] ?? '')) ?></p>

      <h4><i class="bi bi-briefcase-fill"></i> Experience</h4>
      <p><?= nl2br(htmlspecialchars($data['experience'] ?? '')) ?></p>

      <h4><i class="bi bi-lightbulb-fill"></i> Skills</h4>
      <p><?= nl2br(htmlspecialchars($data['skills'] ?? '')) ?></p>

      <h4><i class="bi bi-rocket-takeoff-fill"></i> Projects</h4>
      <p><?= nl2br(htmlspecialchars($data['projects'] ?? '')) ?></p>

      <h4><i class="bi bi-award-fill"></i> Certifications</h4>
      <p><?= nl2br(htmlspecialchars($data['certifications'] ?? '')) ?></p>

      <h4><i class="bi bi-translate"></i> Languages</h4>
      <p><?= nl2br(htmlspecialchars($data['languages'] ?? '')) ?></p>

      <h4><i class="bi bi-link-45deg"></i> Links</h4>
      <?php if (!empty($data['linkedin'])): ?>
        <p><strong>LinkedIn:</strong> 
          <a href="<?= htmlspecialchars($data['linkedin']) ?>" target="_blank">
            <?= htmlspecialchars($data['linkedin']) ?>
          </a>
        </p>
      <?php endif; ?>
      <?php if (!empty($data['github'])): ?>
        <p><strong>GitHub:</strong> 
          <a href="<?= htmlspecialchars($data['github']) ?>" target="_blank">
            <?= htmlspecialchars($data['github']) ?>
          </a>
        </p>
      <?php endif; ?>

      <div class="action-buttons">
        <a href="dashboard.php" class="btn btn-primary"><i class="bi bi-pencil-square me-1"></i> Edit Resume</a>
        <a href="download_pdf.php" class="btn btn-success"><i class="bi bi-download me-1"></i> Download PDF</a>
        <a href="logout.php" class="btn btn-danger"><i class="bi bi-box-arrow-right me-1"></i> Logout</a>
      </div>

    <?php else: ?>
      <div class="alert alert-warning text-center">
        No resume found. Please <a href="dashboard.php" class="alert-link">create your resume</a>.
      </div>
    <?php endif; ?>
  </div>
</div>

<?php include("includes/footer.php"); ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
