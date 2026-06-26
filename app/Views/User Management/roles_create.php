<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h3 class="card-title mb-0">Create New Role</h3>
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

                    <form method="post" action="<?= site_url('roles/store') ?>">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="name" class="form-label">Role Name</label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   class="form-control"
                                   value="<?= esc(old('name')) ?>"
                                   placeholder="e.g. Content Moderator, Support Agent"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description"
                                      id="description"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Briefly describe the responsibilities of this role..."><?= esc(old('description')) ?></textarea>
                        </div>

                        <hr>
                        <h4 class="mb-3">Assign Permissions to this Role</h4>
                        <?php if (!empty($permissions)): ?>
                            <div class="row">
                                <?php foreach ($permissions as $permission): ?>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   name="permissions[]"
                                                   value="<?= $permission['id'] ?>"
                                                   id="perm_<?= $permission['id'] ?>"
                                                   <?= is_array(old('permissions')) && in_array($permission['id'], old('permissions')) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="perm_<?= $permission['id'] ?>">
                                                <?= esc($permission['name']) ?>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                No permissions registered in the system yet. You can create permissions under the Permissions tab.
                            </div>
                        <?php endif; ?>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= site_url('roles') ?>" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Save Role</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
