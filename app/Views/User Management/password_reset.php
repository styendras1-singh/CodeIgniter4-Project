<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-danger text-white">
                    <h3 class="card-title mb-0">🔑 Reset User Password</h3>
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

                    <form id="passwordResetForm" method="post" action="">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="user_select" class="form-label">Select User</label>
                            <select id="user_select" class="form-select" onchange="updateFormAction(this.value)" required>
                                <option value="">-- Choose User --</option>
                                <?php foreach ($users as $user): ?>
                                    <option value="<?= $user->id ?>" <?= old('user_id') == $user->id ? 'selected' : '' ?>>
                                        <?= esc($user->username) ?> (<?= esc($user->email) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control"
                                   placeholder="Minimum 8 characters"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirm" class="form-label">Confirm New Password</label>
                            <input type="password"
                                   name="password_confirm"
                                   id="password_confirm"
                                   class="form-control"
                                   placeholder="Matches the new password"
                                   required>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= site_url('users') ?>" class="btn btn-secondary">Back to Users</a>
                            <button type="submit" class="btn btn-danger" id="submitBtn" disabled>Reset Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateFormAction(userId) {
    const form = document.getElementById('passwordResetForm');
    const btn = document.getElementById('submitBtn');
    if (userId) {
        form.action = '<?= site_url("password-reset/update") ?>/' + userId;
        btn.disabled = false;
    } else {
        form.action = '';
        btn.disabled = true;
    }
}

// Keep button state on page load if old value was selected
window.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('user_select');
    updateFormAction(select.value);
});
</script>
<?= $this->endSection() ?>
