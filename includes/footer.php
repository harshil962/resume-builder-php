<!-- ======= Footer ======= -->
<footer class="footer mt-auto py-4 bg-light border-top shadow-sm">
  <div class="container text-center">
    <h6 class="fw-bold text-primary mb-1">Resume Builder</h6>
    <p class="text-muted small mb-2">
      Build and download your professional resume with ease.
    </p>
    <p class="text-muted small mb-3 mb-md-2">
      © <?php echo date("Y"); ?> <strong>Harshil Prajapati</strong> — All Rights Reserved.
    </p>

    <div class="social-icons">
      <a href="https://www.linkedin.com/in/harshil-prajapati-3163a4283/" target="_blank" class="social-link mx-2">
        <i class="bi bi-linkedin"></i>
      </a>
      <a href="https://github.com/harshil962" target="_blank" class="social-link mx-2">
        <i class="bi bi-github"></i>
      </a>
      <a href="mailto:hp5896958@gmail.com" class="social-link mx-2">
        <i class="bi bi-envelope"></i>
      </a>
    </div>
  </div>
</footer>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
/* ===== Footer Styling ===== */
.footer {
  background: #fff;
  color: #555;
  font-family: 'Poppins', sans-serif;
  transition: all 0.3s ease;
}

.footer h6 {
  font-size: 1.1rem;
  letter-spacing: 0.5px;
}

.footer .social-icons {
  margin-top: 0.5rem;
}

.footer .social-link {
  display: inline-block;
  font-size: 1.3rem;
  color: #555;
  transition: all 0.3s ease;
}

.footer .social-link:hover {
  color: #0984e3;
  transform: translateY(-3px);
}

/* Subtle fade-in for pages */
.footer {
  animation: fadeUp 0.7s ease;
}

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}

/* ===== Responsive Adjustments ===== */
@media (max-width: 576px) {
  .footer h6 {
    font-size: 1rem;
  }
  .footer .social-link {
    font-size: 1.2rem;
  }
  .footer p {
    font-size: 0.85rem;
  }
}
</style>
