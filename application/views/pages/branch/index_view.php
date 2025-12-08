<div class="mb-9">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h2 class="mb-0">All Family Branches</h2>
        <div class="d-flex gap-2">
            <a class="btn btn-success" onclick="item_edit('0', '', '', '')">
                <i class="bi bi-plus-lg"></i> Add New Branch
            </a>
            <a href="<?php echo base_url('branch/export_excel'); ?>" class="btn btn-primary">
                <i class="bi bi-file-earmark-excel"></i> Export to Excel
            </a>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="row g-2 mb-3 align-items-center">
        <div class="col-md-6">
            <input type="text" id="searchInput" class="form-control" placeholder="Search by">
        </div>
        <div class="col-md-2">
            <select id="genderFilter" class="form-select">
                <option value="">All Genders</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>
        </div>
        <div class="col-md-2">
            <select id="statusFilter" class="form-select">
                <option value="">All Status</option>
                <option value="alive">Alive</option>
                <option value="deceased">Deceased</option>
            </select>
        </div>
        <div class="col-md-2">
            <select id="item_per_page" class="form-select">
                <option value="5">5</option>
                <option value="10" selected>10</option>
                <option value="15">15</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
        </div>
    </div>

    <!-- Members Table -->
    <div class="table-responsive">
        <table id="membersTable" class="table table-hover align-middle text-nowrap">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Founder</th>
                    <th>Description</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($items) && count($items) > 0): ?>
                    <?php $i = 1;
                    foreach ($items as $item): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><strong><?php echo ucfirst($item['branch_name']); ?></strong></td>
                            <td><?php echo $item['founder_name'] ?? '-'; ?></td>
                            <td><?php echo $item['description'] ?? '-'; ?></td>
                            <td><?php echo $item['created_at'] ?? '-'; ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a onclick="item_edit(<?php echo $item['id'] ?? '-'; ?>, '<?php echo $item['branch_name'] ?? '-'; ?>', '<?php echo $item['founder_id'] ?? '-'; ?>', '<?php echo $item['description'] ?? '-'; ?>')"
                                        class="btn btn-sm btn-warning text-white" title="Edit">
                                        <span data-feather="edit"></span>
                                    </a>
                                    <a onclick="item_delete(<?php echo $item['id'] ?? '-'; ?>, '<?php echo $item['branch_name'] ?? '-'; ?>')"
                                        class="btn btn-sm btn-danger"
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

    <div class="offcanvas offcanvas-end" id="offcanvasRight" tabindex="-1" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header">
            <h5 id="offcanvasRightLabel" class="mb-0">Branch</h5>
            <button class="btn-close text-reset" type="button" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <form>
                <input id="item_id" name="item_id" type="hidden" />
                <div class="form-floating mb-3">
                    <input class="form-control" id="item_name" name="item_name" type="text" placeholder="John Doe" />
                    <label for="item_name">branch name</label>
                </div>
                <div class="form-floating mb-3">
                    <select class="form-select" id="item_founder" name="item_founder" aria-label="Floating label select example">
                        <option value="">Select Founder</option>
                    </select>
                    <label for="item_founder">founder member</label>
                </div>
                <div class="form-floating mb-3">
                    <textarea class="form-control" id="item_description" name="item_description" placeholder="Leave a comment here" style="height: 100px"></textarea>
                    <label for="item_description">Description</label>
                </div>
                <div>
                    <button class="btn btn-primary me-1 mb-1" type="button" onclick="item_save()">Save</button>
                    <button class="btn btn-danger me-1 mb-1" type="button">Back</button>
                </div>
            </form>
        </div>
    </div><!-- Left Offcanvas-->
</div>

<!-- Optional JS for filtering -->
<script>
    var base_url = "<?php echo base_url(); ?>";
    const offcanvasElement = document.getElementById('offcanvasRight');
</script>

<script>
    function fatch_member_list() {
        $.ajax({
            url: base_url + "get_member_list",
            type: "GET",
            success: function(response) {
                var resp = JSON.parse(response);
                if (resp.statuscode == "TXN") {
                    var item_founder = $('#item_founder');
                    item_founder.empty();
                    item_founder.append('<option value="" selected>Select Founder</option>');
                    $.each(resp.data, function(index, member) {
                        item_founder.append('<option value="' + member.id + '">' + member.name + '</option>');
                    });
                } else {
                    console.err(response);
                }
            },
            error: function() {
                console.log("Error in AJAX");
            }
        });
    }
    fatch_member_list();

    function item_edit(item_id, item_name, item_founder, item_description) {
        if (item_id == '0') {
            document.getElementById('offcanvasRightLabel').innerText = "Add New Branch";
        } else {
            document.getElementById('offcanvasRightLabel').innerText = "Edit Branch";
        }

        document.getElementById('item_id').value = item_id;
        document.getElementById('item_name').value = item_name;
        document.getElementById('item_founder').value = item_founder;
        document.getElementById('item_description').value = item_description;

        const offcanvas = new bootstrap.Offcanvas(offcanvasElement);
        offcanvas.show();
    }

    function item_save() {
        let item_id = document.getElementById('item_id').value;
        let item_name = document.getElementById('item_name').value;
        let item_founder = document.getElementById('item_founder').value;
        let item_description = document.getElementById('item_description').value;

        console.log(item_id, item_name, item_founder, item_description);

        var jsonData = {};
        jsonData['item_id'] = item_id;
        jsonData['item_name'] = item_name;
        jsonData['item_founder'] = item_founder;
        jsonData['item_description'] = item_description;

        $.ajax({
            url: "<?php echo base_url('branch/store'); ?>",
            type: "POST",
            contentType: "application/json; charset=utf-8",
            data: JSON.stringify(jsonData),
            success: function(response) {
                var resp = JSON.parse(response);
                if (resp.statuscode == "TXN") {
                    toastify(resp.statuscode, resp.message, 2000);
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                } else if (resp.statuscode == "ERR") {
                    toastify(resp.statuscode, resp.message, 2000);
                    console.err(response);
                } else {
                    toastify('ERR', 'Undefiend statuscode', 2000);
                    console.err(response);
                }

            },
            error: function() {
                toastify('ERR', 'Error in AJAX', 2000);
                console.log("Error in AJAX");
            }
        });
    }
</script>