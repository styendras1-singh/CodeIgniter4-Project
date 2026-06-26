
<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

    <h2>Employee List</h2>

    <a href="/employees/create" class="btn btn-primary mb-3">
        Add Employee
    </a>

    <form method="get" class="mb-3" onsubmit="event.preventDefault();">
        <input
            type="text"
            name="search"
            id="search-input"
            value="<?= esc($search ?? '') ?>"
            class="form-control"
            placeholder="Search employee..."
            autocomplete="off"
        >
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody id="employee-table-body">
        <?php if(!empty($employees)): ?>
            <?php foreach($employees as $employee): ?>
                <tr>
                    <td><?= $employee['id'] ?></td>
                    <td><?= esc($employee['name']) ?></td>
                    <td><?= esc($employee['email']) ?></td>
                    <td>
                        <a href="/employees/edit/<?= $employee['id'] ?>"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>
                        <a href="/employees/delete/<?= $employee['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete Employee?')">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" class="text-center">
                    No Records Found
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div id="pagination-container">
        <?= $pager->links() ?>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-input');
    const tableBody = document.getElementById('employee-table-body');
    const paginationContainer = document.getElementById('pagination-container');
    
    // Store original HTML of table body and pagination
    const originalTableHtml = tableBody.innerHTML;
    const originalPaginationHtml = paginationContainer ? paginationContainer.innerHTML : '';
    
    let debounceTimer;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const query = this.value.trim();
        
        if (query === '') {
            // Restore original content if search query is cleared
            tableBody.innerHTML = originalTableHtml;
            if (paginationContainer) {
                paginationContainer.innerHTML = originalPaginationHtml;
                paginationContainer.style.display = 'block';
            }
            return;
        }
        
        debounceTimer = setTimeout(() => {
            fetch('<?= site_url("employees") ?>?search=' + encodeURIComponent(query), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                let html = '';
                if (data.length > 0) {
                    data.forEach(employee => {
                        html += `
                            <tr>
                                <td>${employee.id}</td>
                                <td>${escapeHtml(employee.name)}</td>
                                <td>${escapeHtml(employee.email)}</td>
                                <td>
                                    <a href="/employees/edit/${employee.id}" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="/employees/delete/${employee.id}" class="btn btn-danger btn-sm" onclick="return confirm('Delete Employee?')">Delete</a>
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    html = `
                        <tr>
                            <td colspan="4" class="text-center">No Records Found</td>
                        </tr>
                    `;
                }
                tableBody.innerHTML = html;
                if (paginationContainer) {
                    paginationContainer.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Error fetching search results:', error);
            });
        }, 250); // 250ms debounce
    });
    
    function escapeHtml(text) {
        if (!text) return '';
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
});
</script>

<?= $this->endSection() ?>