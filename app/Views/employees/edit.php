<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-bold">Edit Employee: <?= htmlspecialchars($employee['name']) ?></h5>
            </div>
            <div class="card-body p-4">
                <form action="/employees/update/<?= $employee['id'] ?>" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small uppercase fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control bg-dark text-white border-secondary" required value="<?= htmlspecialchars($employee['name']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small uppercase fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control bg-dark text-white border-secondary" required value="<?= htmlspecialchars($employee['email']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small uppercase fw-bold">Department</label>
                            <select name="department" class="form-select bg-dark text-white border-secondary" required>
                                <?php 
                                $depts = ['Engineering', 'Product', 'Design', 'Marketing', 'Sales', 'Human Resources'];
                                foreach ($depts as $dept): ?>
                                    <option value="<?= $dept ?>" <?= $employee['department'] === $dept ? 'selected' : '' ?>><?= $dept ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small uppercase fw-bold">Position</label>
                            <input type="text" name="position" class="form-control bg-dark text-white border-secondary" required value="<?= htmlspecialchars($employee['position']) ?>">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-secondary small uppercase fw-bold">Annual Salary (USD)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-secondary border-secondary text-white">$</span>
                                <input type="number" step="0.01" name="salary" class="form-control bg-dark text-white border-secondary" required value="<?= (float)$employee['salary'] ?>">
                            </div>
                        </div>
                        <div class="col-12 mt-4">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">Update Employee</button>
                                <a href="/" class="btn btn-outline-secondary px-4">Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
