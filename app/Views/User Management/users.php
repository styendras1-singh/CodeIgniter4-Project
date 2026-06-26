<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>User Management</h2>
    </div>

    <!-- Alert Messages -->
    <?php if (session()->has('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif ?>
    <?php if (session()->has('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif ?>

    <!-- Search Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="get" class="row g-3 align-items-center">
                <div class="col-md-9">
                    <input type="text"
                           name="search"
                           value="<?= esc($search) ?>"
                           class="form-control"
                           placeholder="Search users by username or email...">
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-primary">🔍 Search</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Assigned Role</th>
                            <th>Shield Groups</th>
                            <th>Status (Change)</th>
                            <th width="180" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= $user->id ?></td>
                                <td><strong><?= esc($user->username) ?></strong></td>
                                <td><?= esc($user->email) ?></td>
                                <td>
                                    <?php if ($user->role_name): ?>
                                        <span class="badge bg-info text-dark"><?= esc($user->role_name) ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary text-white">None</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php foreach ($user->getGroups() as $group): ?>
                                        <span class="badge bg-primary text-white me-1"><?= esc($group) ?></span>
                                    <?php endforeach; ?>
                                </td>
                                <td>
                                    <form action="<?= site_url('users/update-status/' . $user->id) ?>" method="post" class="m-0">
                                        <?= csrf_field() ?>
                                        <select name="status"
                                                class="form-select form-select-sm w-auto d-inline-block"
                                                onchange="this.form.submit()">
                                            <option value="active" <?= $user->status == 'active' ? 'selected' : '' ?>>Active</option>
                                            <option value="inactive" <?= $user->status == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                            <option value="banned" <?= $user->status == 'banned' ? 'selected' : '' ?>>Banned</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="<?= site_url('users/edit/' . $user->id) ?>"
                                           class="btn btn-warning btn-sm">
                                            ✏️ Edit
                                        </a>
                                        <?php if ((int)$user->id !== (int)auth()->id()): ?>
                                            <a href="<?= site_url('users/delete/' . $user->id) ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Are you sure you want to delete user: <?= esc($user->username) ?>?')">
                                                🗑️ Delete
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">No users found.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if ($pager): ?>
            <div class="card-footer d-flex justify-content-center">
                <?= $pager->links() ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
