<div class="sticky-top">
  <nav class="navbar navbar-expand-lg bg-primary shadow" data-bs-theme="dark">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="https://smkn4tsm-frida.vercel.app/_nuxt/LOGO-SMK4.Ba-Cc_BE.png" width="50" height="55" alt="Logo SMK" class="me-3">
        <span>SMK NEGERI 4 TASIKMALAYA</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <?php
          // Ensure $active is defined to avoid PHP notices when this component is included
          if (!isset($active)) {
            $active = '';
          }

          $menus = [
            'BERANDA' => 'index.php',
            'PROFIL SEKOLAH' => 'profil.php',
            'EKSTRAKURIKULER' => 'eskul.php',
            'GALERI' => 'galeri.php',
          ];
        ?>

        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <?php foreach ($menus as $label => $href):
            $isActive = ($label === $active);
          ?>
            <li class="nav-item">
              <a class="nav-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $href; ?>" <?php echo $isActive ? 'aria-current="page"' : ''; ?>><?php echo $label; ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </nav>
</div>
