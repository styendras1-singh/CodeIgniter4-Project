<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h3 class="card-title mb-0">Create New Permission</h3>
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

                    <form method="post" action="<?= site_url('permissions/store') ?>">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="name" class="form-label">Permission Identifier</label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   class="form-control"
                                   value="<?= esc(old('name')) ?>"
                                   placeholder="e.g. reports.view, invoice.delete"
                                   required>
                            <div class="form-text">Use dot notation for consistency (e.g. category.action).</div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= site_url('permissions') ?>" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Save Permission</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
