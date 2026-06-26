<?= $this->include('includes/header') ?>

<div class="d-flex">

    <?= $this->include('includes/sidebar') ?>

    <div class="flex-grow-1">

  <nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">

        <span class="navbar-brand">Admin Dashboard</span>

       <div class="dropdown ms-auto">
     <a href="#" class="text-white text-decoration-none dropdown-toggle d-flex align-items-center"
        data-bs-toggle="dropdown">
        <?php 
            $photo = auth()->user()->profile_photo;
            $photoUrl = !empty($photo) ? base_url('uploads/profile_photos/' . $photo) : 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23ffffff"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>';
        ?>
        <img src="<?= $photoUrl ?>" 
             class="rounded-circle me-2" 
             style="width: 30px; height: 30px; object-fit: cover; border: 1px solid rgba(255,255,255,0.6);" 
             alt="User Avatar">
         <?= esc(auth()->user()->username) ?>
     </a>

    <ul class="dropdown-menu dropdown-menu-end">
        <li>
            <a class="dropdown-item" href="<?= base_url('profile') ?>">
                Profile
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="<?= base_url('logout') ?>">
                Logout
            </a>
        </li>
    </ul>
</div>

    </div>
</nav>

        <div class="content p-3">
            <?= $this->renderSection('content') ?>
        </div>

    </div>

</div>

<?= $this->include('includes/footer') ?>