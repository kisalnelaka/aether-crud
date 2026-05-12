<div class="row mb-4">
    <div class="col-md-4">
        <div class="card p-3 stats-card">
            <h6 class="text-secondary mb-1">Total Employees</h6>
            <h3 class="fw-bold"><?= $stats['count'] ?></h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 stats-card" style="border-left-color: #10b981;">
            <h6 class="text-secondary mb-1">Average Salary</h6>
            <h3 class="fw-bold">$<?= number_format($stats['avg_salary'], 2) ?></h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 stats-card" style="border-left-color: #f59e0b;">
            <h6 class="text-secondary mb-1">Annual Budget</h6>
            <h3 class="fw-bold">$<?= number_format($stats['total_salary'], 2) ?></h3>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">Employee Directory</h5>
        <a href="/employees/create" class="btn btn-primary btn-sm">
            <i class="bi bi-plus"></i> Add New Employee
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Employee</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Salary</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($employees)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-secondary">No employees found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($employees as $emp): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?= htmlspecialchars($emp['name']) ?></div>
                                    <div class="small text-secondary"><?= htmlspecialchars($emp['email']) ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary"><?= htmlspecialchars($emp['department']) ?></span>
                                </td>
                                <td><?= htmlspecialchars($emp['position']) ?></td>
                                <td>$<?= number_format($emp['salary'], 2) ?></td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="/employees/edit/<?= $emp['id'] ?>" class="btn btn-outline-info btn-sm">Edit</a>
                                        <form action="/employees/delete/<?= $emp['id'] ?>" method="POST" onsubmit="return confirm('Are you sure?')">
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
