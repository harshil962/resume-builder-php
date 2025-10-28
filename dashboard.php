<?php 
include("config.php"); 
session_start(); 

if (!isset($_SESSION['user_id'])) {
  header("Location: index.php");
  exit();
}

$uid = $_SESSION['user_id'];

if (isset($_POST['save'])) {
  $fields = ['name','job_title','summary','phone','email','address','education','skills','experience','projects','certifications','languages','linkedin','github'];
  foreach ($fields as $f) $$f = $_POST[$f] ?? '';

  $query = "INSERT INTO resumes 
    (user_id, name, job_title, summary, phone, email, address, education, skills, experience, projects, certifications, languages, linkedin, github)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE
    name=VALUES(name), job_title=VALUES(job_title), summary=VALUES(summary),
    phone=VALUES(phone), email=VALUES(email), address=VALUES(address),
    education=VALUES(education), skills=VALUES(skills), experience=VALUES(experience),
    projects=VALUES(projects), certifications=VALUES(certifications),
    languages=VALUES(languages), linkedin=VALUES(linkedin), github=VALUES(github)";

  $stmt = $conn->prepare($query);
  $stmt->bind_param(
    "issssssssssssss",
    $uid, $name, $job_title, $summary, $phone, $email, $address,
    $education, $skills, $experience, $projects,
    $certifications, $languages, $linkedin, $github
  );

  if ($stmt->execute()) {
    echo "<script>alert('✅ Resume Saved Successfully!'); window.location='view_resume.php';</script>";
  } else {
    echo "<div class='alert alert-danger text-center'>❌ Error: " . htmlspecialchars($conn->error) . "</div>";
  }
  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — Resume Builder</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #6c63ff, #0984e3);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .form-container {
      flex: 1;
      background: #fff;
      margin: 50px auto;
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 5px 25px rgba(0,0,0,0.2);
      max-width: 900px;
      width: 95%;
    }
    h2 {
      font-weight: 700;
      color: #0984e3;
    }
    h5 {
      color: #0d6efd;
      font-weight: 600;
      margin-top: 30px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .form-label {
      font-weight: 500;
    }
    textarea, input {
      border-radius: 10px !important;
    }
    textarea:focus, input:focus {
      border-color: #0984e3 !important;
      box-shadow: 0 0 0 0.2rem rgba(9,132,227,0.25);
    }
    button {
      border-radius: 10px;
      font-weight: 600;
      padding: 12px;
      transition: all 0.3s ease;
    }
    button:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }
    @media (max-width: 768px) {
      .form-container {
        padding: 25px 20px;
        margin: 30px auto;
      }
      h2 {
        font-size: 1.5rem;
      }
      h5 {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>

<?php include("includes/header.php"); ?>

<div class="form-container">
  <h2 class="text-center mb-4"><i class="bi bi-pencil-square me-2"></i>Build Your Professional Resume</h2>

  <form method="POST" autocomplete="off">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Job Title</label>
        <input type="text" name="job_title" class="form-control" placeholder="e.g. Software Developer">
      </div>
    </div>

    <div class="mt-3">
      <label class="form-label">Profile Summary</label>
      <textarea name="summary" class="form-control" rows="3" placeholder="Briefly describe yourself and your goals"></textarea>
    </div>

    <h5><i class="bi bi-person-lines-fill"></i> Contact Information</h5>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="example@email.com">
      </div>
      <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" placeholder="+91 XXXXX XXXXX">
      </div>
      <div class="col-md-12">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control" rows="2" placeholder="Enter your address"></textarea>
      </div>
    </div>

    <h5><i class="bi bi-mortarboard-fill"></i> Education</h5>
    <textarea name="education" class="form-control" rows="2" placeholder="Your degrees, institutions, and years"></textarea>

    <h5><i class="bi bi-briefcase-fill"></i> Experience</h5>
    <textarea name="experience" class="form-control" rows="2" placeholder="Work experience or internships"></textarea>

    <h5><i class="bi bi-lightbulb-fill"></i> Skills</h5>
    <textarea name="skills" class="form-control" rows="2" placeholder="e.g. HTML, CSS, JavaScript, Python"></textarea>

    <h5><i class="bi bi-rocket-takeoff-fill"></i> Projects</h5>
    <textarea name="projects" class="form-control" rows="2" placeholder="Mention your key projects"></textarea>

    <h5><i class="bi bi-award-fill"></i> Certifications</h5>
    <textarea name="certifications" class="form-control" rows="2" placeholder="Certifications, courses, workshops"></textarea>

    <h5><i class="bi bi-translate"></i> Languages</h5>
    <textarea name="languages" class="form-control" rows="2" placeholder="Languages you speak or know"></textarea>

    <h5><i class="bi bi-link-45deg"></i> Links</h5>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">LinkedIn</label>
        <input type="text" name="linkedin" class="form-control" placeholder="https://linkedin.com/in/username">
      </div>
      <div class="col-md-6">
        <label class="form-label">GitHub</label>
        <input type="text" name="github" class="form-control" placeholder="https://github.com/username">
      </div>
    </div>

    <button type="submit" name="save" class="btn btn-primary w-100 mt-4">
      💾 Save My Resume
    </button>
  </form>

  <div class="text-center mt-3">
    <a href="view_resume.php" class="text-decoration-none fw-semibold text-primary">
      👀 View My Resume
    </a>
  </div>
</div>

<?php include("includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
          