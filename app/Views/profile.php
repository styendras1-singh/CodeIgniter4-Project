<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">My Profile</h3>
                </div>
                <div class="card-body">
                    <!-- Alerts -->
                    <?php if (session()->has('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= esc(session('success')) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif ?>
                    <?php if (session()->has('errors')): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach (session('errors') as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach ?>
                            </ul>
                        </div>
                    <?php endif ?>

                    <form method="post" action="<?= site_url('profile/update') ?>" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="text-center mb-4">
                            <?php 
                                $photo = auth()->user()->profile_photo;
                                $photoUrl = !empty($photo) ? base_url('uploads/profile_photos/' . $photo) : 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23cccccc"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>';
                            ?>
                            <img src="<?= $photoUrl ?>" 
                                 id="avatar-preview" 
                                 class="rounded-circle border img-thumbnail shadow-sm" 
                                 style="width: 120px; height: 120px; object-fit: cover;" 
                                 alt="Profile Avatar">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text"
                                   name="username"
                                   class="form-control"
                                   value="<?= esc(auth()->user()->username) ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="profile_photo" class="form-label">Profile Photo</label>
                            <input type="file" 
                                   name="profile_photo" 
                                   id="profile_photo" 
                                   class="form-control" 
                                   accept="image/png, image/jpeg, image/jpg" 
                                   onchange="previewImage(this)">
                            <div class="form-text">Allowed formats: PNG, JPG, JPEG (Max 2MB)</div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">Dashboard</a>
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </div>
                    </form>

                    <script>
                    function previewImage(input) {
                        if (input.files && input.files[0]) {
                            var reader = new FileReader();
                            reader.onload = function(e) {
                                document.getElementById('avatar-preview').src = e.target.result;
                            }
                            reader.readAsDataURL(input.files[0]);
                        }
                    }
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>