<div class="sticky-top">
<nav class="navbar navbar-expand-lg bg-primary shadow" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="https://smkn4tsm-frida.vercel.app/_nuxt/LOGO-SMK4.Ba-Cc_BE.png" width="50" height="55" alt="Logo SMK" class="me-3">
      <span>SMK NEGERI 4 TASIKMALAYA</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="ms-auto">
    <div class="collapse navbar-collapse my-3" id="navbarSupportedContent">
      <?php
        $menus = [
          'BERANDA' => 'index.php',
          'PROFIL SEKOLAH' => 'profil.php',
          'EKSTRAKURIKULER' => 'eskul.php',
          'GALERI' => 'galeri.php',
        ];
      ?>
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php foreach($menus as $label => $href): ?>
          <li class="nav-item">
            <a class="nav-link <?php echo ($label === $active) ? 'active' : ''; ?>" <?php echo ($label === $active) ? 'aria-current="page"' : ''; ?> href="<?php echo $href; ?>"><?php echo $label; ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    </div>
  </div>
</nav>
</div>