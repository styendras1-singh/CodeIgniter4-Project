<td>
    <form action="<?= site_url('users/update-status/'.$user['id']) ?>" method="post">
        <?= csrf_field() ?>

        <select name="status"
                class="form-select form-select-sm"
                onchange="this.form.submit()">

            <option value="active"
                <?= $user['status'] == 'active' ? 'selected' : '' ?>>
                Active
            </option>

            <option value="inactive"
                <?= $user['status'] == 'inactive' ? 'selected' : '' ?>>
                Inactive
            </option>

            <option value="banned"
                <?= $user['status'] == 'banned' ? 'selected' : '' ?>>
                Banned
            </option>

        </select>
    </form>
</td>

