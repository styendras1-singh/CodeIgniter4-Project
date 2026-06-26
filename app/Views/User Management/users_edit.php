<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">Edit User Details</h3>
                </div>
                <div class="card-body">
                    <!-- Error list -->
                    <?php if (session()->has('errors')): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach (session('errors') as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach ?>
                            </ul>
                        </div>
                    <?php endif ?>

                    <form method="post" action="<?= site_url('users/update/' . $user->id) ?>">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text"
                                   name="username"
                                   id="username"
                                   class="form-control"
                                   value="<?= esc(old('username', $user->username)) ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   class="form-control"
                                   value="<?= esc(old('email', $user->email)) ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="role_id" class="form-label">Assigned Role</label>
                            <select name="role_id" id="role_id" class="form-select">
                                <option value="">-- No Specific Role --</option>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= $role['id'] ?>" <?= old('role_id', $user->role_id) == $role['id'] ? 'selected' : '' ?>>
                                        <?= esc($role['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Changing the role will automatically synchronize the corresponding authorization groups.</div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= site_url('users') ?>" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update User</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
