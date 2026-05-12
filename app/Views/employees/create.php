<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-bold">Add New Employee</h5>
            </div>
            <div class="card-body p-4">
                <form action="/employees" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small uppercase fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control bg-dark text-white border-secondary" required placeholder="John Doe">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small uppercase fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control bg-dark text-white border-secondary" required placeholder="john@company.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small uppercase fw-bold">Department</label>
                            <select name="department" class="form-select bg-dark text-white border-secondary" required>
                                <option value="" selected disabled>Select Department</option>
                                <option value="Engineering">Engineering</option>
                                <option value="Product">Product</option>
                                <option value="Design">Design</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Sales">Sales</option>
                                <option value="Human Resources">Human Resources</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small uppercase fw-bold">Position</label>
                            <input type="text" name="position" class="form-control bg-dark text-white border-secondary" required placeholder="Senior Backend Engineer">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-secondary small uppercase fw-bold">Annual Salary (USD)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-secondary border-secondary text-white">$</span>
                                <input type="number" step="0.01" name="salary" class="form-control bg-dark text-white border-secondary" required placeholder="95000">
                            </div>
                        </div>
                        <div class="col-12 mt-4">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">Create Employee</button>
                                <a href="/" class="btn btn-outline-secondary px-4">Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
