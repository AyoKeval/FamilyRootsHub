<div class="mb-9">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h2 class="mb-0">All Family Members</h2>
        <div class="d-flex gap-2">
            <a href="<?php echo base_url('member/add'); ?>" class="btn btn-success">
                <i class="bi bi-plus-lg"></i> Add New Member
            </a>
            <a href="<?php echo base_url('member/export_excel'); ?>" class="btn btn-primary">
                <i class="bi bi-file-earmark-excel"></i> Export to Excel
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4 d-none">
        <div class="col-6 col-md-3">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="mb-1"><?php echo $total_members ?? 0; ?></h3>
                    <p class="text-muted mb-0">Total Members</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="mb-1 text-primary"><?php echo $male_count ?? 0; ?></h3>
                    <p class="text-muted mb-0">Male Members</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="mb-1 text-danger"><?php echo $female_count ?? 0; ?></h3>
                    <p class="text-muted mb-0">Female Members</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="mb-1 text-success"><?php echo $alive_count ?? 0; ?></h3>
                    <p class="text-muted mb-0">Living Members</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="row g-2 mb-3 align-items-center">
        <div class="col-md-6">
            <input type="text" id="searchInput" class="form-control" placeholder="Search by name, phone, or email..." onkeyup="filterTable()">
        </div>
        <div class="col-md-2">
            <select id="genderFilter" class="form-select" onchange="filterTable()">
                <option value="">All Genders</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>
        </div>
        <div class="col-md-2">
            <select id="statusFilter" class="form-select" onchange="filterTable()">
                <option value="">All Status</option>
                <option value="alive">Alive</option>
                <option value="deceased">Deceased</option>
            </select>
        </div>
    </div>

    <!-- Members Table -->
    <!-- <div><?php print_r($members); ?></div> -->
    <div class="table-responsive">
        <table id="membersTable" class="table table-hover align-middle text-nowrap">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Father</th>
                    <th>Mother</th>
                    <th>DOB</th>
                    <th>Age</th>
                    <th>Status</th>
                    <th>Phone</th>
                    <th>Occupation</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($members) && count($members) > 0): ?>
                    <?php $i = 1;
                    foreach ($members as $member): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><strong><?php echo ucfirst($member['name']); ?></strong></td>
                            <td>
                                <span class="badge 
                                    <?php echo $member['gender'] == 'male' ? 'bg-primary' : ($member['gender'] == 'female' ? 'bg-danger' : 'bg-secondary'); ?>">
                                    <?php echo ucfirst($member['gender']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($member['father_name']): ?>
                                    <a href="<?php echo base_url('member/show/' . $member['father_id']); ?>">
                                        <?php echo ucfirst($member['father_name']); ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($member['mother_name']): ?>
                                    <a href="<?php echo base_url('member/show/' . $member['mother_id']); ?>">
                                        <?php echo ucfirst($member['mother_name']); ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                if ($member['dob'] != "0000-00-00") {
                                    echo $member['dob'] ? date('d-F-Y', strtotime($member['dob'])) : '-';
                                } else echo "-"; ?>
                            </td>
                            <td>
                                <?php
                                if ($member['dob'] != "0000-00-00") {
                                    if ($member['dob']) {
                                        $dob = new DateTime($member['dob']);
                                        $now = new DateTime();
                                        echo $now->diff($dob)->y . ' yrs';
                                    } else echo '-';
                                } else echo "-";
                                ?>
                            </td>
                            <td>
                                <span class="badge <?php echo $member['is_alive'] == 'yes' ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo $member['is_alive'] == 'yes' ? 'Alive' : 'Deceased'; ?>
                                </span>
                            </td>
                            <td><?php echo $member['phone'] ?? '-'; ?></td>
                            <td><?php echo $member['occupation'] ?? '-'; ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?php echo base_url('member/show/' . $member['id']); ?>"
                                        class="btn btn-sm btn-info text-white" title="View">
                                        <span data-feather="eye"></span>
                                    </a>
                                    <a href="<?php echo base_url('member/edit/' . $member['id']); ?>"
                                        class="btn btn-sm btn-warning text-white" title="Edit">
                                        <span data-feather="edit"></span>
                                    </a>
                                    <a href="<?php echo base_url('member/delete/' . $member['id']); ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this member?')"
                                        title="Delete">
                                        <span data-feather="trash-2"></span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11" class="text-center py-4">
                            <p class="mb-3 text-muted">No family members found.</p>
                            <a href="<?php echo base_url('member/add'); ?>" class="btn btn-success">
                                Add First Member
                            </a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if (isset($pagination) && $pagination): ?>
        <div class="d-flex justify-content-center mt-4">
            <?php echo $pagination; ?>
        </div>
    <?php endif; ?>

    <!-- Optional JS for filtering -->
    <script>
        function filterTable() {
            const searchInput = document.getElementById("searchInput").value.toLowerCase();
            const genderFilter = document.getElementById("genderFilter").value.toLowerCase();
            const statusFilter = document.getElementById("statusFilter").value.toLowerCase();
            const rows = document.querySelectorAll("#membersTable tbody tr");

            rows.forEach(row => {
                const cells = row.getElementsByTagName("td");
                const name = cells[1]?.textContent.toLowerCase();
                const gender = cells[2]?.textContent.toLowerCase();
                const status = cells[7]?.textContent.toLowerCase();
                const phone = cells[8]?.textContent.toLowerCase();
                const email = cells[9]?.textContent.toLowerCase();

                const matchSearch = name.includes(searchInput) || phone.includes(searchInput) || email.includes(searchInput);
                const matchGender = !genderFilter || gender === genderFilter;
                const matchStatus = !statusFilter || status === statusFilter;

                row.style.display = (matchSearch && matchGender && matchStatus) ? "" : "none";
            });
        }
    </script>

</div>

<script>
    // Client-side filtering
    function filterTable() {
        var searchInput = document.getElementById('searchInput').value.toLowerCase();
        var genderFilter = document.getElementById('genderFilter').value.toLowerCase();
        var statusFilter = document.getElementById('statusFilter').value.toLowerCase();

        var table = document.getElementById('membersTable');
        var rows = table.getElementsByTagName('tr');

        for (var i = 1; i < rows.length; i++) {
            var row = rows[i];
            var name = row.cells[1].textContent.toLowerCase();
            var gender = row.cells[2].textContent.toLowerCase();
            var phone = row.cells[8].textContent.toLowerCase();
            var status = row.cells[7].textContent.toLowerCase();

            var showRow = true;

            // Search filter
            if (searchInput && !name.includes(searchInput) && !phone.includes(searchInput)) {
                showRow = false;
            }

            // Gender filter
            if (genderFilter && !gender.includes(genderFilter)) {
                showRow = false;
            }

            // Status filter
            if (statusFilter && !status.includes(statusFilter)) {
                showRow = false;
            }

            row.style.display = showRow ? '' : 'none';
        }
    }
</script>