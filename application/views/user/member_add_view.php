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
        <div class="card-header mx-0">
            <div class="d-flex gap-3 flex-column flex-md-row align-items-center justify-content-between">
                <h4 class="mb-0">
                    <?php if ($member_id == 0) {
                        echo "કુટુંબના સભ્યને ઉમેરો";
                    } else {
                        echo "કુટુંબના સભ્યને અપડેટ કરો";
                    }  ?></h4>
                <a href="user/member?id=<?php echo $branch_id; ?>&token=<?php echo $branch_token ?>" class="btn btn-danger">પાછળ</a>
            </div>
            <div>નોંધ : આ બધી મહીતીઓ ફરજિયાત છે. : <span class="text-danger">નામ, સંબંધ, જાતિ</span></div>
        </div>
        <div class="card-body">
            <div id="message_box"></div>
            <form id="add_item_form" class="row">
                <input type="hidden" class="form-control" value="0" id="item_id" name="item_id">
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <label for="item_branch_id" class="form-label">શાખાનું નામ</label>
                    <select class="form-select" id="item_branch_id" name="item_branch_id"></select>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <label for="item_father_id" class="form-label">પિતાનું નામ</label>
                    <select class="form-select" id="item_father_id" name="item_father_id">
                        <option value="">-- પ્રથમ શાખાનું નામ પસંદ કરો --</option>
                    </select>
                </div>
                <div class="col-12 col-md-12 col-lg-4 mb-3">
                    <label for="item_name" class="form-label">નામ <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" value="" id="item_name" name="item_name" placeholder="નામ">
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <label for="item_relationship" class="form-label">સંબંધ <span class="text-danger">*</span></label>
                    <select class="form-select" id="item_relationship" name="item_relationship">
                        <option value="">-- સંબંધ પસંદ કરો --</option>
                        <option value="પોતે">પોતે</option>
                        <option value="પુત્ર">પુત્ર</option>
                        <option value="પુત્રી">પુત્રી</option>
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <label for="item_mobile_no" class="form-label">મોબાઈલ નંબર</label>
                    <input type="text" class="form-control int-input" value="" id="item_mobile_no" name="item_mobile_no" placeholder="9898989898" minlength="10" maxlength="10">
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <label for="item_email" class="form-label">ઈમેલ</label>
                    <input type="email" class="form-control" value="" id="item_email" name="item_email" placeholder="ઈમેલ">
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <label for="item_gender" class="form-label">જાતિ <span class="text-danger">*</span></label>
                    <select class="form-select" id="item_gender" name="item_gender">
                        <option value="">-- જાતિ પસંદ કરો --</option>
                        <option value="female">સ્ત્રી</option>
                        <option value="male">પુરુષ</option>
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <label for="imageInput" class="form-label">ફોટા</label>
                    <input class="form-control" type="file" id="imageInput" accept="image/*">
                    <div class="preview d-flex" id="imagePreview">
                        <span>કોઈ ફોટા પસંદ કર્યા નથી</span>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3 flatpickr-input-container">
                    <label for="item_dob" class="form-label">જન્મ તારીખ</label>
                    <input type="text" class="form-control datetimepicker" data-options='{"disableMobile":true}' value="" id="item_dob" name="item_dob" placeholder="જન્મ તારીખ">
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <label for="item_study" class="form-label">અભ્યાસ</label>
                    <input type="text" class="form-control" value="" id="item_study" name="item_study" placeholder="અભ્યાસ">
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <label for="item_marital_status" class="form-label">વૈવાહિક સ્થિતિ</label>
                    <select class="form-select" id="item_marital_status" name="item_marital_status">
                        <option value="single">સિંગલ</option>
                        <option value="married">લગ્ન કર્યા</option>
                        <option value="divorced">છૂટાછેડા લીધા</option>
                        <option value="widowed">વિધવા</option>
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3" id="item_spouse_group" style="display:none;">
                    <label for="item_spouse" class="form-label">જીવનસાથી</label>
                    <input type="text" class="form-control" value="" id="item_spouse" name="item_spouse" placeholder="જીવનસાથી">
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3 flatpickr-input-container" id="item_marriage_date_group" style="display:none;">
                    <label for="item_marriage_date" class="form-label">લગ્નની તારીખ</label>
                    <input type="text" class="form-control datetimepicker" data-options='{"disableMobile":true}' value="" id="item_marriage_date" name="item_marriage_date" placeholder="લગ્નની તારીખ">
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3 flatpickr-input-container" id="item_divorce_date_group" style="display:none;">
                    <label for="item_divorce_date" class="form-label">છૂટાછેડાની તારીખ</label>
                    <input type="text" class="form-control datetimepicker" data-options='{"disableMobile":true}' value="" id="item_divorce_date" name="item_divorce_date" placeholder="છૂટાછેડાની તારીખ">
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <label for="item_profession" class="form-label">વ્યવસાય</label>
                    <input type="text" class="form-control" value="" id="item_profession" name="item_profession" placeholder="વ્યવસાય">
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <label for="item_blood_group" class="form-label">બ્લડ ગ્રુપ</label>
                    <select class="form-select" id="item_blood_group" name="item_blood_group">
                        <option value="">-- બ્લડ ગ્રુપ પસંદ કરો --</option>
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
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <label for="item_address" class="form-label">સરનામું</label>
                    <textarea class="form-control" id="item_address" name="item_address" placeholder="સરનામું" rows="3"></textarea>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <label for="item_description" class="form-label">વર્ણન</label>
                    <textarea class="form-control" id="item_description" name="item_description" placeholder="વર્ણન" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <button type="button" class="btn btn-primary" onclick="store_item()">સાચવો</button>
                    <a href="user/member?id=<?php echo $branch_id; ?>&token=<?php echo $branch_token ?>" class="btn btn-danger">પાછળ</a>
                </div>
            </form>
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
    function edit_item(id, branch_id, father_id, name, last_name, relationship, mobile_no, email, gender, profile_image, dob, study, marital_status, spouse, marriage_date, divorce_date, profession, blood_group, address, description) {

        if (item_id != 0) {
            $('#item_id').val(id);
            $('#item_branch_id').val(branch_id);
            // console.log(branch_id, father_id);
            fetch_father(branch_id, father_id);
            $('#item_name').val(name);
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
            $('#add_item_form').find('input, textarea, select').val('');
            $('#item_id').val("0");
        }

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
        formData.append('last_name', 'ખાંદળા');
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
            url: base_url + 'user/member/store',
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
        }).then((response) => {
            try {
                let resp = JSON.parse(response);
                if (resp.statuscode == "TXN") {
                    toastify(resp.statuscode, resp.message, 2000);
                    setTimeout(function() {
                        window.location.href = base_url + "user/member?id=<?php echo $branch_id; ?>&token=<?php echo $branch_token ?>";
                    }, 100);
                } else {
                    toastify(resp.statuscode, resp.message, 2000);
                    var message_html = `
                    <div class="alert alert-subtle-danger alert-dismissible fade show" role="alert">
                        ${resp.message}
                        <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>`;
                    $('#message_box').html(message_html);
                }
            } catch (err) {
                console.error('internal server error', err);
                toastify('ERR', 'internal server error', 2000);
            }

        }).catch((error) => {
            console.error('Error:' + error);
            toastify('ERR', 'Error:' + error, 2000);
        });
    }

    function fetch_branch(branch_id) {
        $.ajax({
            url: base_url + 'get_branch_list',
            method: "GET",
        }).then((response) => {
            try {
                let resp = JSON.parse(response);
                if (resp.status === 1 && resp.data.length > 0) {
                    let item_options = "";
                    resp.data.forEach((item) => {
                        if (branch_id != "" && branch_id == item.branch_id) {
                            item_options += `<option value="${item.branch_id}">${item.branch_name} ${(item.founder_name != "") ? " - "+item.founder_name : ""}</option>`;
                        }
                        // item_options += `<option value="${item.branch_id}">${item.branch_name} - ${item.founder_name}</option>`;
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
    fetch_branch(<?php echo $branch_id; ?>);

    function fetch_father(branch_id = "", father_id = "") {

        $.ajax({
            url: base_url + 'get_father_list?branch_id=' + branch_id,
            method: "GET",
        }).then((response) => {
            try {
                let resp = JSON.parse(response);
                if (resp.status === 1 && resp.data.length > 0) {
                    let item_options = `<option value="">-- પિતાનું નામ પસંદ કરો --</option>`;
                    resp.data.forEach((item) => {
                        // console.log(father_id, item.father_id);
                        if (father_id != "" && father_id == item.father_id) {
                            item_options += `<option value="${item.father_id}" selected>${item.name} ${item.father_name ?? ''} ${item.last_name}</option>`;
                        } else {
                            item_options += `<option value="${item.father_id}">${item.name} ${item.father_name ?? ''} ${item.last_name}</option>`;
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

    function fetch_items(member_id = 0) {
        $('#loading_message').show();
        $.ajax({
            url: base_url + 'user/member/get',
            method: "POST",
            data: {
                member_id: member_id,
            }
        }).then((response) => {
            try {
                let resp = JSON.parse(response);
                let totalItems = resp.total_items;
                $('#total_state').html(totalItems);
                if (resp.data != "") {
                    var item = resp.data;
                    edit_item(item.id, item.branch_id, item.father_id, item.name, item.last_name, item.relationship, item.mobile_no, item.email, item.gender, item.profile_image, item.dob, item.study, item.marital_status, item.spouse, item.marriage_date, item.divorce_date, item.profession, item.blood_group, item.address, item.description);
                } else {
                    fetch_father(<?php echo $branch_id; ?>);
                }
                $('#pagination').html(resp.pagination);
            } catch (err) {
                console.error('internal server error', err);
                toastify('ERR', 'internal server error', 2000);
            }
        }).catch((error) => {
            console.error('Error:' + error);
            toastify('ERR', 'Error:' + error, 2000);
        });
    }

    fetch_items(<?php echo $member_id; ?>);
</script>