<style>
    .description {
        white-space: normal;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        width: 100%;
        /* max-width: 400px; */
    }

    .imagePreview {
        max-width: 200px;
        max-height: 400px;
        margin: 0 auto;
    }

    .profile-img {
        max-width: 120px;
        max-height: 150px;
        margin: 4px 0;
        border-radius: 8px;
    }
</style>

<link href="assets/vendors/choices/choices.min.css" rel="stylesheet">
<link href="assets/vendors/flatpickr/flatpickr.min.css" rel="stylesheet">

<div class="container-fluid flex-grow-1 pb-4">
    <div class="card">
        <div class="card-header">
            <div class="d-flex gap-3 flex-column flex-md-row align-items-center justify-content-between">
                <h4 class="mb-0">Family Member List</h4>
                <a href="user/member/add?id=<?php echo $branch_id; ?>&item_id=0&token=<?php echo $branch_token ?>" class="btn btn-primary">Add</a>
            </div>
        </div>
        <div class="card-body py-0">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead style="white-space: nowrap;">
                        <tr class="table-dark">
                            <th class="fw-bold">Action</th>
                            <th class="fw-bold">Id</th>
                            <th class="fw-bold">Name</th>
                            <th class="fw-bold">Relationship</th>
                            <th class="fw-bold">Date Of Birth</th>
                            <th class="fw-bold">Age</th>
                            <th class="fw-bold">Study</th>
                            <th class="fw-bold">Marital status</th>
                            <th class="fw-bold">Profession</th>
                            <th class="fw-bold">Blood Group</th>
                            <th class="fw-bold">Address</th>
                        </tr>
                    </thead>
                    <tbody style="white-space: nowrap;" id="item_list">
                        <tr>
                            <th colspan="99">
                                <div id="loading_message" class="text-center" style="display:none;">Loading...</div>
                            </th>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="row p-3">
                <div id="pagination"></div>
            </div>
        </div>
    </div>

    <!-- Offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="AddItemOffcanvas" aria-modal="true" role="dialog">
        <!-- Offcanvas Header -->
        <div class="offcanvas-header">
            <h5 class="offcanvas-title"><span id="ItemOffcanvasTitle"></span></h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <!-- Offcanvas Body -->
        <div class="offcanvas-body border-top">
            <form id="add_item_form">
                <input type="hidden" class="form-control" value="0" id="item_id" name="item_id">
                <div class="mb-3">
                    <label for="item_branch_id" class="form-label">Branch Name</label>
                    <select class="form-select" id="item_branch_id" name="item_branch_id"></select>
                </div>
                <div class="mb-3">
                    <label for="item_father_id" class="form-label">Father Name</label>
                    <select class="form-select" id="item_father_id" name="item_father_id">
                        <option value="">-- First Select Branch Name --</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="item_name" class="form-label">Name <span class="text-denger">*</span></label>
                    <input type="text" class="form-control" value="" id="item_name" name="item_name" placeholder="Name">
                </div>
                <div class="mb-3 d-none">
                    <label for="item_last_name" class="form-label">Last Name <span class="text-denger">*</span></label>
                    <input type="text" class="form-control" value="" id="item_last_name" name="item_last_name" placeholder="Surname">
                </div>
                <div class="mb-3">
                    <label for="item_relationship" class="form-label">Relationship <span class="text-denger">*</span></label>
                    <input type="text" class="form-control" value="" id="item_relationship" name="item_relationship" placeholder="Relationship">
                </div>
                <div class="mb-3">
                    <label for="item_mobile_no" class="form-label">Mobile No</label>
                    <input type="text" class="form-control int-input" value="" id="item_mobile_no" name="item_mobile_no" placeholder="9898989898" minlength="10" maxlength="10">
                </div>
                <div class="mb-3">
                    <label for="item_email" class="form-label">Email</label>
                    <input type="email" class="form-control" value="" id="item_email" name="item_email" placeholder="Email">
                </div>
                <div class="mb-3">
                    <label for="item_gender" class="form-label">Gender</label>
                    <select class="form-select" id="item_gender" name="item_gender">
                        <option value="">-- Select Gender --</option>
                        <option value="female">Female</option>
                        <option value="male">Male</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="imageInput" class="form-label">Image</label>
                    <input class="form-control" type="file" id="imageInput" accept="image/*">
                    <div class="preview d-flex" id="imagePreview">
                        <span>No image selected</span>
                    </div>
                </div>
                <div class="mb-3 flatpickr-input-container">
                    <label for="item_dob" class="form-label">Date Of Birth</label>
                    <input type="text" class="form-control datetimepicker" data-options='{"disableMobile":true}' value="" id="item_dob" name="item_dob" placeholder="Date Of Birth">
                </div>
                <div class="mb-3">
                    <label for="item_study" class="form-label">Study</label>
                    <input type="text" class="form-control" value="" id="item_study" name="item_study" placeholder="Study">
                </div>
                <div class="mb-3">
                    <label for="item_marital_status" class="form-label">Marital status</label>
                    <select class="form-select" id="item_marital_status" name="item_marital_status">
                        <option value="single">Single</option>
                        <option value="married">Married</option>
                        <option value="divorced">Divorced</option>
                        <option value="widowed">Widowed</option>
                    </select>
                </div>
                <div class="mb-3" id="item_spouse_group" style="display:none;">
                    <label for="item_spouse" class="form-label">Spouse</label>
                    <input type="text" class="form-control" value="" id="item_spouse" name="item_spouse" placeholder="Spouse Name">
                </div>
                <div class="mb-3 flatpickr-input-container" id="item_marriage_date_group" style="display:none;">
                    <label for="item_marriage_date" class="form-label">Date Of Marriage</label>
                    <input type="text" class="form-control datetimepicker" data-options='{"disableMobile":true}' value="" id="item_marriage_date" name="item_marriage_date" placeholder="Date Of Marriage">
                </div>
                <div class="mb-3 flatpickr-input-container" id="item_divorce_date_group" style="display:none;">
                    <label for="item_divorce_date" class="form-label">Date Of Divorce</label>
                    <input type="text" class="form-control datetimepicker" data-options='{"disableMobile":true}' value="" id="item_divorce_date" name="item_divorce_date" placeholder="Date Of Divorce">
                </div>
                <div class="mb-3">
                    <label for="item_profession" class="form-label">Profession</label>
                    <input type="text" class="form-control" value="" id="item_profession" name="item_profession" placeholder="Profession">
                </div>
                <div class="mb-3">
                    <label for="item_blood_group" class="form-label">Blood Group</label>
                    <select class="form-select" id="item_blood_group" name="item_blood_group">
                        <option value="">-- Select Blood Group --</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="item_address" class="form-label">Address</label>
                    <textarea class="form-control" id="item_address" name="item_address" placeholder="Address" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="item_description" class="form-label">Description</label>
                    <textarea class="form-control" id="item_description" name="item_description" placeholder="Description" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <button type="button" class="btn btn-primary btn-sm" onclick="store_item()">Save</button>
                    <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="offcanvas" aria-label="Close">Back</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Are you sure to delete <span id="delete_item_name"></span> ?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>You won't be able to revert this!</p>
                    <input type="hidden" class="form-control" value="" id="delete_item_id" name="delete_item_id">
                </div>
                <div class="modal-footer gap-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="delete_item()">Yes, delete it!</button>
                </div>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">
    var base_url = "<?php echo base_url() ?>";
    var imageChange = 'no';
</script>

<script src="assets/vendors/choices/choices.min.js"></script>
<script src="assets/vendors/flatpickr/flatpickr.min.js"></script>

<script>
    const input = document.getElementById('imageInput');
    const preview = document.getElementById('imagePreview');

    input.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.addEventListener('load', function() {
                preview.innerHTML = `<img src="${this.result}" class="imagePreview mt-3" alt="Image Preview">`;
            });
            reader.readAsDataURL(file);
            imageChange = 'yes';
        } else {
            preview.innerHTML = `<span>No image selected</span>`;
        }
    });
</script>

<script type="text/javascript">
    function delete_model(item_id, item_name) {
        $('#deleteModal').modal('show');
        $('#delete_item_id').val(item_id);
        $('#delete_item_name').html(item_name);
    }

    function delete_item() {
        var delete_item_id = $('#delete_item_id').val();
        $.ajax({
            url: base_url + 'member/delete?id=' + delete_item_id,
            method: "GET",

        }).then((response) => {
            try {
                let resp = JSON.parse(response);
                if (resp.statuscode == "TXN") {
                    $('#deleteModal').modal('hide');
                    location.reload();
                }
            } catch (err) {
                console.error('internal server error', err);
            }

        }).catch((error) => {
            console.error('Error:', error);
        });
    }

    // 

    var currentPage = 1;

    function fetch_items(currentPage, family_id = 0) {
        $('#loading_message').show();
        $.ajax({
            url: base_url + 'user/member/get',
            method: "POST",
            data: {
                page: currentPage,
                limit: 1,
                search_item: "",
                family_id: family_id,
            }
        }).then((response) => {
            try {
                let resp = JSON.parse(response);
                let totalItems = resp.total_items;
                $('#total_state').html(totalItems);
                if (resp.items_row.length != 0) {
                    render_item(resp.items_row);
                } else {
                    $('#item_list').html('<tr><th colspan="99"><div class="text-center">No members found. First select filter</div></th></tr>');
                }
                $('#pagination').html(resp.pagination);
            } catch (err) {
                console.error('internal server error', err);
            }

        }).catch((error) => {
            console.error('Error:', error);
        });
    }

    function render_item(data) {
        var item_list = $("#item_list");
        item_list.empty();

        $.each(data, function(index, item) {
            var totalMembers = item.member_list.length;
            var branch_id = item.id;
            var founder_name = item.founder_name;
            var founder_image = item.founder_image;
            $.each(item.member_list, function(memberIndex, item) {
                var isFirstRow = memberIndex === 0;

                var isoDate = item.dob;
                var [year, month, day] = isoDate.split("-");
                var dob = `${day}/${month}/${year}`;

                function calculateAge(dob) {
                    if (!dob || dob === "0000-00-00") return '-';

                    const birthDate = new Date(dob);
                    const today = new Date();

                    let age = today.getFullYear() - birthDate.getFullYear();
                    const monthDiff = today.getMonth() - birthDate.getMonth();

                    // Adjust if birthday hasn't occurred this year
                    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                        age--;
                    }

                    return age + ' yrs';
                }

                let age = item.is_alive === 'yes' ? calculateAge(item.dob) : (item.dod ? 'Dead' : '-');

                var row = `<tr>
                    <td>
                        <a class="text-primary" type="button" href="user/member/add?id=<?php echo $branch_id; ?>&item_id=${item.id}&token=<?php echo $branch_token ?>"><span class="fas fa-edit" data-feather=""></span></i></a> | 
                        <a class="text-primary" type="button" onclick="delete_model(${item.id},'${item.name} ${item.last_name}')"><span class="fas fa-trash" data-feather="trash-2"></span></a>
                    </td>
                    ${isFirstRow ? `
                    <td rowspan="${totalMembers}">
                        <div>Family No.<br /><strong>${branch_id}</strong></div>
                        <div class="profile-name">${founder_name}</div>
                    </td>
                    ` : ''}
                    <td>${item.profile_image != "" ? 
                            `<img src="${item.profile_image}" class="profile-img" onclick="image_view(this.src)">` : 
                            ``
                        }
                        <br/>
                        ${item.name} ${item.last_name}</td>
                    <td>${item.relationship || '-'}</td>
                    <td>${dob}</td>
                    <td>${age}</td>
                    <td>${item.study || '-'}</td>
                    <td>${item.marital_status}</td>
                    <td>${item.profession || '-'}</td>
                    <td>${item.blood_group || '-'}</td>
                    <td>
                        ${item.address || '-'}
                        ${(item.mobile_no || item.email) ? `
                            <div class="contact-info">
                                ${item.mobile_no ? `<div><i class="fas fa-phone"></i>${item.mobile_no}</div>` : ''}
                                ${item.email && item.email !== '-' ? `<div><i class="fas fa-envelope"></i>${item.email}</div>` : ''}
                            </div>
                        ` : ''}
                    </td>
                </tr>`;

                item_list.append(row);
            });
        });
    }

    fetch_items(1, <?php echo $branch_id; ?>);
</script>