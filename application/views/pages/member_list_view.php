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

<div class="container-fluid px-0 mb-4">
    <div class="card">
        <div class="card-header">
            <div class="d-flex gap-3 flex-column flex-md-row align-items-center justify-content-between">
                <div class="d-flex">
                    <input type="text" class="form-control me-2 d-none" id="itemToSearch" name="itemToSearch" placeholder="Search by">
                    <div class="mb-0 me-2">
                        <select id="itemFilterBy" name="itemFilterBy" class="form-select text-capitalize me-2">
                            <option value="" selected disabled>Filter By</option>
                            <option value="family">Family Id</option>
                            <option value="founder">Founder Name</option>
                        </select>
                    </div>
                    <div class="mb-0 me-2" id="secondFilter" style="display:none;">
                        <select id="item_filter_by" name="item_filter_by" class="form-select text-capitalize me-2">
                            <option value="" selected disabled>First Select </option>
                        </select>
                    </div>

                </div>
                <div class="d-flex gap-3">
                    <select id="itemsPerPage" name="itemsPerPage" class="form-select text-capitalize">
                        <option value="1">1</option>
                        <option value="5">5</option>
                        <option value="10" selected>10</option>
                        <option value="15">15</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                    <button class="btn btn-primary" style="white-space: nowrap;" onclick="edit_item(0,'','','','','','','','','','','','','','','','','')">+ Add Member</button>
                </div>
            </div>
        </div>
        <div class="card-body py-0">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead style="white-space: nowrap;">
                        <tr class="table-dark">
                            <th class="fw-bold">ક્રિયા</th>
                            <th class="fw-bold">આઈડી</th>
                            <th class="fw-bold">નામ</th>
                            <th class="fw-bold">સંબંધ</th>
                            <th class="fw-bold">જન્મ તારીખ</th>
                            <th class="fw-bold">ઉંમર</th>
                            <th class="fw-bold">અભ્યાસ</th>
                            <th class="fw-bold">વૈવાહિક સ્થિતિ</th>
                            <th class="fw-bold">વ્યવસાય</th>
                            <th class="fw-bold">બ્લડ ગ્રુપ</th>
                            <th class="fw-bold">સરનામું</th>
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
                    <select class="form-select" id="item_relationship" name="item_relationship">
                        <option value="">-- સંબંધ પસંદ કરો --</option>
                        <option value="પોતે">પોતે</option>
                        <option value="પુત્ર">પુત્ર</option>
                        <option value="પુત્રી">પુત્રી</option>
                    </select>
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
    function item_status(item_id) {
        var status = ($('#item_status_switch' + item_id).is(':checked')) ? 'active' : 'inactive';
        $.ajax({
            url: base_url + 'member/status?id=' + item_id + '&status=' + status,
            type: 'GET',
            success: function(response) {
                var resp = JSON.parse(response);
                if (resp.statuscode == "TXN") {
                    toastify(resp.statuscode, resp.message, 2000);
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                }
            }
        })
    }

    function edit_item(id, branch_id, father_id, name, last_name, relationship, mobile_no, email, gender, profile_image, dob, study, marital_status, spouse, marriage_date, divorce_date, profession, blood_group, address, description) {

        if (item_id != 0) {
            $('#ItemOffcanvasTitle').html('Edit Member');
            $('#item_id').val(id);
            $('#item_branch_id').val(branch_id);
            if (branch_id != "") {
                fetch_father(branch_id, father_id)
            }
            $('#item_name').val(name);
            $('#item_last_name').val(last_name);
            $('#item_relationship').val(relationship);
            $('#item_mobile_no').val(mobile_no);
            $('#item_email').val(email);
            $('#item_gender').val(gender);
            $('#item_dob').val(dob);
            $('#item_study').val(study);
            $('#item_marital_status').val(marital_status);
            $('#item_marriage_date').val(marriage_date);
            $('#item_spouse').val(spouse);
            $('#item_divorce_date').val(divorce_date);
            $('#item_profession').val(profession);
            $('#item_blood_group').val(blood_group);
            $('#item_address').val(address);
            $('#item_description').val(description);
        } else {
            $('#ItemOffcanvasTitle').html('Add Member');
            $('#add_item_form').find('input, textarea, select').val('');
            $('#item_id').val(0);
        }

        $('#AddItemOffcanvas').offcanvas('show');

        imageChange = 'no';
        if (profile_image != "") {
            $('#imagePreview').html('<img src="' + profile_image + '" class="imagePreview mt-3" alt="Image Preview">');
        } else {
            $('#imagePreview').html('<span>No image selected</span>');
            $('#imageInput').val();
        }
    }

    function store_item() {

        var address = $('#item_address').val();
        address = address.replace(/['"`]/g, '');
        var description = $('#item_description').val();
        description = description.replace(/['"`]/g, '');

        let formData = new FormData();
        formData.append('id', $('#item_id').val());
        formData.append('branch_id', $('#item_branch_id').val());
        formData.append('father_id', $('#item_father_id').val());
        formData.append('name', $('#item_name').val());
        formData.append('last_name', "ખાંદળા");
        formData.append('relationship', $('#item_relationship').val());
        formData.append('mobile_no', $('#item_mobile_no').val());
        formData.append('email', $('#item_email').val());
        formData.append('gender', $('#item_gender').val());
        formData.append('dob', $('#item_dob').val());
        formData.append('study', $('#item_study').val());
        formData.append('marital_status', $('#item_marital_status').val());
        formData.append('spouse', $('#item_spouse').val());
        formData.append('marriage_date', $('#item_marriage_date').val());
        formData.append('divorce_date', $('#item_divorce_date').val());
        formData.append('profession', $('#item_profession').val());
        formData.append('blood_group', $('#item_blood_group').val());
        formData.append('address', address);
        formData.append('description', description);
        formData.append('status', $('#item_status').val());

        formData.append('image_change', imageChange);
        let imageFile = $('#imageInput')[0].files[0];
        formData.append('image', imageFile);

        $.ajax({
            url: base_url + 'member/store',
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
        }).then((response) => {
            try {
                let resp = JSON.parse(response);
                if (resp.statuscode == "TXN") {
                    toastify(resp.statuscode, resp.message, 2000);
                    $('#AddItemOffcanvas').offcanvas('hide');
                    // location.reload();
                    fetch_items(1, $('#item_filter_by').val());
                } else {
                    toastify(resp.statuscode, resp.message, 2000);
                }
            } catch (err) {
                console.error('internal server error', err);
                toastify("ERR", "internal server error", 2000);
            }

        }).catch((error) => {
            console.error('Error:', error);
        });
    }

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
                    toastify(resp.statuscode, resp.message, 2000);
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                }
            } catch (err) {
                console.error('internal server error', err);
                toastify("ERR", 'internal server error', 2000);
            }

        }).catch((error) => {
            console.error('Error:', error);
        });
    }

    function fetch_branch() {
        $.ajax({
            url: base_url + 'get_branch_list',
            method: "GET",
        }).then((response) => {
            try {
                let resp = JSON.parse(response);
                if (resp.status === 1 && resp.data.length > 0) {
                    let item_options = `<option value="">-- Select Branch --</option>`;
                    resp.data.forEach((item) => {
                        item_options += `<option value="${item.branch_id}">${item.branch_name} - ${item.founder_name}</option>`;
                    });
                    $('#item_branch_id').html(item_options);
                } else {
                    $('#item_branch_id').html('<option value="">No branch found</option>');
                }
            } catch (err) {
                console.error('Internal server error:', err);
                $('#item_branch_id').html('<option value="">Error loading branch</option>');
            }
        }).catch((error) => {
            console.error('Error:', error);
            $('#item_branch_id').html('<option value="">Error fetching branch</option>');
        });
    }
    fetch_branch();

    function fetch_father(branch_id = "", father_id = "") {
        $.ajax({
            url: base_url + 'get_father_list?branch_id=' + branch_id,
            method: "GET",
        }).then((response) => {
            try {
                let resp = JSON.parse(response);
                if (resp.status === 1 && resp.data.length > 0) {
                    let item_options = `<option value="">-- Select Father --</option>`;
                    resp.data.forEach((item) => {
                        if (father_id != "" && father_id == item.father_id) {
                            item_options += `<option value="${item.father_id}" selected>${item.name} ${item.father_name != 'unknown' ? item.father_name : ''} ${item.last_name}</option>`;
                        } else {
                            item_options += `<option value="${item.father_id}">${item.name} ${item.father_name != 'unknown' ? item.father_name : ''} ${item.last_name}</option>`;
                        }

                    });
                    $('#item_father_id').html(item_options);
                } else {
                    $('#item_father_id').html('<option value="">No branch found</option>');
                }
            } catch (err) {
                console.error('Internal server error:', err);
                $('#item_father_id').html('<option value="">Error loading branch</option>');
            }
        }).catch((error) => {
            console.error('Error:', error);
            $('#item_father_id').html('<option value="">Error fetching branch</option>');
        });
    }

    $('#item_branch_id').change(function() {
        var branch_id = $(this).val();
        fetch_father(branch_id);
    });

    document.getElementById('item_marital_status').addEventListener('change', function() {

        $('#item_spouse_group').hide().val('');
        $('#item_marriage_date_group').hide().val('');
        $('#item_divorce_date_group').hide().val('');

        if (this.value == 'divorced') {
            $('#item_spouse_group').show();
            $('#item_marriage_date_group').show();
            $('#item_divorce_date_group').show();
        } else if (this.value == 'married' || this.value == 'widowed') {
            $('#item_spouse_group').show();
            $('#item_marriage_date_group').show();
        }
    });

    $('#itemFilterBy').on('change', function() {
        var filterBy = $(this).val();
        console.log(filterBy);
        fetch_filter_list(filterBy);
    });

    function fetch_filter_list(filter_by) {
        $.ajax({
            url: base_url + 'get_filter_list?type=' + filter_by,
            method: "GET",
        }).then((response) => {
            try {
                let resp = JSON.parse(response);
                if (resp.status === 1 && resp.data.length > 0) {
                    $('#secondFilter').show();
                    let item_options = "";
                    if (filter_by == 'family') {
                        item_options += '<option value="">Select Family Id</option>';
                        resp.data.forEach((item) => {
                            item_options += `<option value="${item.family_id}">${item.family_id}</option>`;
                        });
                    } else if (filter_by == 'founder') {
                        item_options += '<option value="">Select Founder Name</option>';
                        resp.data.forEach((item) => {
                            item_options += `<option value="${item.family_id}">${item.founder_name ?? ""} - ${item.family_name ?? ""}</option>`;
                        });
                    }
                    $('#item_filter_by').html(item_options);
                } else {
                    $('#item_filter_by').html('<option value="">No filter found</option>');
                }
            } catch (err) {
                console.error('Internal server error:', err);
                $('#item_filter_by').html('<option value="">Error loading filter</option>');
            }
        }).catch((error) => {
            console.error('Error:', error);
            $('#item_filter_by').html('<option value="">Error fetching filter</option>');
        });
    }

    $('#item_filter_by').on('change', function() {
        fetch_items(1, $(this).val());
    });

    // Render State ---------- ---------- ---------- ---------- ---------- 
    var currentPage = 1;
    let typingTimer;
    const typingDelay = 1000;

    function fetch_items(currentPage, family_id = 0) {
        var itemsPerPage = $('#itemsPerPage').val();
        var search_item = $('#itemToSearch').val();
        $('#loading_message').show();
        $.ajax({
            url: base_url + 'member/get',
            method: "POST",
            data: {
                page: currentPage,
                limit: itemsPerPage,
                search_item: search_item,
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
                toastify('ERR', 'internal server error', 2000);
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
            var branch_token = item.token;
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
                        <a class="text-primary" type="button" onclick="edit_item(${item.id},'${item.branch_id}','${item.father_id}','${item.name}','${item.last_name}','${item.relationship}','${item.mobile_no}','${item.email}','${item.gender}','${item.profile_image}','${item.dob}','${item.study}','${item.marital_status}','${item.spouse}','${item.marriage_date}','${item.divorce_date}','${item.profession}','${item.blood_group}','${item.address}','${item.description}')"><span class="fas fa-edit" data-feather=""></span></i></a> | 
                        <a class="text-primary" type="button" onclick="delete_model(${item.id},'${item.name} ${item.last_name}')"><span class="fas fa-trash" data-feather="trash-2"></span></a>
                    </td>
                    ${isFirstRow ? `
                    <td rowspan="${totalMembers}">
                        <div>કુટુંબ<br /><strong>${branch_id}</strong></div>
                        <div class="profile-name">${founder_name}</div>
                    </td>
                    ` : ''}
                    <td>${item.profile_image != "" ? 
                            `<img src="${item.profile_image}" class="profile-img" onclick="image_view(this.src)">` : 
                            ``
                        }
                        <br/>
                        ${item.name} ${item.father_name ?? ""} ${item.last_name}</td>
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

    fetch_items(currentPage);

    $('#itemsPerPage').change(function() {
        fetch_items(currentPage);
    });

    $('#itemToSearch').on('keyup', function() {
        clearTimeout(typingTimer);
        typingTimer = setTimeout(function() {
            fetch_items(currentPage);
        }, typingDelay);
    });
    $('#itemToSearch').on('change', function() {
        clearTimeout(typingTimer);
        fetch_items(currentPage);
    });

    $(document).on('click', '.pagination-link', function(e) {
        e.preventDefault();
        var page = $(this).data('page');
        fetch_items(page);
    });
</script>