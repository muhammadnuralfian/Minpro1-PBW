<?php
include 'koneksi.php';

$profileQuery = mysqli_query($conn, "SELECT * FROM profile LIMIT 1");
$profile = mysqli_fetch_assoc($profileQuery);

$contactQuery = mysqli_query($conn, "SELECT * FROM contact LIMIT 1");
$contact = mysqli_fetch_assoc($contactQuery);

$skillsQuery = mysqli_query($conn, "SELECT * FROM skills");
$experiencesQuery = mysqli_query($conn, "SELECT * FROM experiences");
$studiesQuery = mysqli_query($conn, "SELECT * FROM studies");
$certificatesQuery = mysqli_query($conn, "SELECT * FROM certificates");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portfolio | <?php echo $profile['name']; ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top nav-glass">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#home"><?php echo $profile['name']; ?></a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#timeline">Pengalaman</a></li>
        <li class="nav-item"><a class="nav-link" href="#certificates">Certificates</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="panel panel-hero" id="home">
  <div class="wrap">
    <div class="hero">
      <div class="hero-left">
        <div class="welcome-text">
          Welcome to Portfolio <span class="welcome-arrow">↗</span>
        </div>

        <h1 class="big">
          <span class="big-1">Portfolio</span>
        </h1>

        <h2 class="hero-name"><?php echo $profile['name']; ?></h2>
        <p class="lead"><?php echo $profile['description']; ?></p>
      </div>

      <div class="hero-right">
        <div class="photo-card fancy">
          <img src="assets/<?php echo $profile['hero_image']; ?>">
          <span class="ring"></span>
          <span class="bubble b1"></span>
          <span class="bubble b2"></span>
          <span class="bubble b3"></span>
          <div class="chip chip-web">🌐</div>
          <div class="chip chip-link">↗</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section class="panel panel-about" id="about">
  <div class="wrap">
    <div class="about">

      <div class="about-left">
        <div class="avatar-wrap">
          <img class="avatar" src="assets/<?php echo $profile['about_image']; ?>">
        </div>
      </div>

      <div class="about-right">
        <h2 class="title">Hai, Saya <span><?php echo $profile['name']; ?></span></h2>
        <div class="subtitle">Perkenalan Tentang Saya</div>

        <p class="desc">
          Saya berdomisili di Samarinda dan berusaha menjaga fokus untuk terus memperbaiki diri.
          Saya percaya proses kecil yang konsisten akan membentuk hasil besar.
          Saya suka hal-hal sederhana: belajar hal baru, membantu orang lain, dan menikmati perjalanan.
        </p>

        <div class="info-grid">

          <!-- SKILLS -->
          <div class="box">
            <h3>Skill</h3>

            <?php while($skill = mysqli_fetch_assoc($skillsQuery)) : ?>
              <div class="mb-3">
                <div class="d-flex justify-content-between small fw-bold mb-1 text-white">
                  <span><?php echo $skill['nama']; ?></span>
                  <span><?php echo $skill['persen']; ?>%</span>
                </div>

                <div class="progress" style="height: 10px;">
                  <div class="progress-bar bg-success" style="width: <?php echo $skill['persen']; ?>%"></div>
                </div>
              </div>
            <?php endwhile; ?>
          </div>

          <!-- CONTACT -->
          <div class="box">
            <h3>Kontak</h3>

            <p>Instagram: <?php echo $contact['instagram']; ?></p>
            <p>WhatsApp: <?php echo $contact['whatsapp']; ?></p>
            <p>Email: <?php echo $contact['email']; ?></p>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

<!-- PENGALAMAN -->
<section class="panel panel-timeline" id="timeline">
  <div class="wrap">
    <div class="two-col">

      <div class="col">
        <h2>Pengalaman</h2>

        <?php while($exp = mysqli_fetch_assoc($experiencesQuery)) : ?>
          <div class="t-item">
            <div class="dot"></div>
            <div>
              <div class="t-title"><?php echo $exp['title']; ?></div>
              <div class="t-meta"><?php echo $exp['year']; ?></div>
              <div class="t-desc"><?php echo $exp['desc_text']; ?></div>
            </div>
          </div>
        <?php endwhile; ?>

      </div>

      <!-- STUDI -->
      <div class="col">
        <h2>Studi</h2>

        <?php while($study = mysqli_fetch_assoc($studiesQuery)) : ?>
          <div class="t-item">
            <div class="dot"></div>
            <div>
              <div class="t-title"><?php echo $study['title']; ?></div>
              <div class="t-meta"><?php echo $study['year']; ?></div>
              <div class="t-desc"><?php echo $study['desc_text']; ?></div>
            </div>
          </div>
        <?php endwhile; ?>

      </div>

    </div>
  </div>
</section>

<!-- CERTIFICATE -->
<section class="panel panel-cert" id="certificates">
  <div class="wrap">

    <h2 class="cert-title">Certificates</h2>

    <div class="cert-list">

      <?php while($cert = mysqli_fetch_assoc($certificatesQuery)) : ?>
        <div class="cert-item">

          <div class="cert-img">
            <img src="assets/<?php echo $cert['image']; ?>">
          </div>

          <div class="cert-info">
            <h3><?php echo $cert['title']; ?></h3>
            <p><?php echo $cert['issuer']; ?></p>
            <p><?php echo $cert['year']; ?></p>
            <p><?php echo $cert['number']; ?></p>
          </div>

        </div>
      <?php endwhile; ?>

    </div>

  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>