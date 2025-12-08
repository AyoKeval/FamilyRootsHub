<link href="assets/vendors/choices/choices.min.css" rel="stylesheet">
<link href="assets/vendors/flatpickr/flatpickr.min.css" rel="stylesheet">

<div class="mb-9">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h2 class="mb-0"><?php echo $pageTitle ?? "" ?></h2>
        <div class="d-flex gap-2">
            <a href="<?php echo base_url('member'); ?>" class="btn btn-danger">
                <i class="bi bi-plus-lg"></i> Back
            </a>
        </div>
    </div>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="success-message">
            <?php echo $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="error-message">
            <?php echo $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>
    <form id="addMemberForm">
        <div class="row">
            <div class="col-xl-9">
                <!-- Basic Information -->
                <h5 class="mb-3 border-bottom pb-2">Basic Information</h5>
                <div class="row">
                    <div class="col-sm-6 col-md-8 mb-3">
                        <div class="form-floating">
                            <input class="form-control" id="name" name="name" type="text" placeholder="Enter full name" required />
                            <label for="name">Full Name <span class="text-danger">*</span></label>
                        </div>
                        <span class="invalid-feedback" id="invalid-name"></span>
                    </div>
                    <div class="col-sm-6 col-md-4 mb-3">
                        <div class="form-floating">
                            <select class="form-select" id="gender" name="gender" required>
                                <option value="" selected="">-- Select Gender --</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                            <label for="gender">Gender <span class="text-danger">*</span></label>
                        </div>
                        <span class="invalid-feedback" id="invalid-gender"></span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6 col-md-4 mb-3">
                        <div class="flatpickr-input-container">
                            <div class="form-floating">
                                <input class="form-control datetimepicker" id="dob" name="dob" type="text" placeholder="Date of Birth" data-options='{"disableMobile":true}' />
                                <label class="ps-6" for="dob">Date of Birth</label><span class="uil uil-calendar-alt flatpickr-icon text-body-tertiary"></span>
                            </div>
                            <span class="invalid-feedback" id="invalid-dob"></span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-4 mb-3">
                        <div class="form-floating">
                            <select class="form-select" id="is_alive" name="is_alive" required>
                                <option value="yes" selected>Alive</option>
                                <option value="no">Deceased</option>
                            </select>
                            <label for="is_alive">Status <span class="text-danger">*</span></label>
                        </div>
                        <span class="invalid-feedback" id="invalid-is_alive"></span>
                    </div>
                    <div class="col-sm-6 col-md-4 mb-3" id="dod_group" style="display:none;">
                        <div class="flatpickr-input-container">
                            <div class="form-floating">
                                <input class="form-control datetimepicker" id="dod" name="dod" type="text" placeholder="Date of Death" data-options='{"disableMobile":true}' />
                                <label class="ps-6" for="dod">Date of Death</label><span class="uil uil-calendar-alt flatpickr-icon text-body-tertiary"></span>
                            </div>
                            <span class="invalid-feedback" id="invalid-dod"></span>
                        </div>
                    </div>
                </div>

                <!-- Family Relations -->
                <h5 class="mb-3 border-bottom pb-2 mt-4">Family Relations</h5>
                <div class="row">
                    <div class="col-sm-6 col-md-4 mb-3">
                        <div class="form-floating">
                            <select class="form-select" id="father_id" name="father_id">
                                <option value="">-- Select Father --</option>
                                <?php if (!empty($parents_data)) : ?>
                                    <?php foreach ($parents_data as $parent): ?>
                                        <?php if ($parent['gender'] == 'male'): ?>
                                            <option value="<?php echo $parent['id']; ?>">
                                                <?php echo ucfirst($parent['name']); ?>bhai <?php echo ucfirst($parent['father_name']); ?>bhai
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <label for="father_id">Father</label>
                        </div>
                        <div class="form-text">Select the father from existing male members</div>
                    </div>

                    <div class="col-sm-6 col-md-4 mb-3">
                        <div class="form-floating">
                            <select class="form-select" id="mother_id" name="mother_id">
                                <option value="">-- Select Mother --</option>
                                <?php if (!empty($parents_data)) : ?>
                                    <?php foreach ($parents_data as $parent): ?>
                                        <?php if ($parent['gender'] == 'female'): ?>
                                            <option value="<?php echo $parent['id']; ?>">
                                                <?php echo ucfirst($parent['name']); ?>ben
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <label for="mother_id">Mother</label>
                        </div>
                        <div class="form-text">Select the mother from existing female members</div>
                    </div>
                </div>

                <!-- Marriage Relations -->
                <h5 class="mb-3 border-bottom pb-2 mt-4">Marital Relations</h5>
                <div class="row">
                    <div class="col-sm-6 col-md-4 mb-3">
                        <div class="form-floating">
                            <select class="form-select" id="marital_status" name="marital_status">
                                <option value="single" selected>Single</option>
                                <option value="married">Married</option>
                                <option value="divorced">Divorced</option>
                                <option value="widowed">Widowed</option>
                            </select>
                            <label for="marital_status">Marital status <span class="text-danger">*</span></label>
                        </div>
                        <span class="invalid-feedback" id="invalid-marital_status"></span>
                    </div>
                    <div class="col-sm-6 col-md-4 mb-3" id="spouse_id_group" style="display:none;">
                        <div class="form-floating">
                            <select class="form-select" id="spouse_id" name="spouse_id">
                                <option value="">-- Select Spouse --</option>
                                <?php if (!empty($parents_data)) : ?>
                                    <?php foreach ($parents_data as $parent): ?>
                                        <option value="<?php echo $parent['id']; ?>">
                                            <?php echo ucfirst($parent['name']); ?> <?php echo ucfirst($parent['father_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <label for="spouse_id">Spouse</label>
                        </div>
                        <div class="form-text">Select the spouse from existing all members</div>
                    </div>
                    <div class="col-sm-6 col-md-4 mb-3" id="marriage_date_group" style="display:none;">
                        <div class="flatpickr-input-container">
                            <div class="form-floating">
                                <input class="form-control datetimepicker" id="marriage_date" name="marriage_date" type="text" placeholder="Marriage Date" data-options='{"disableMobile":true}' />
                                <label class="ps-6" for="marriage_date">Marriage Date</label><span class="uil uil-calendar-alt flatpickr-icon text-body-tertiary"></span>
                            </div>
                            <span class="invalid-feedback" id="invalid-dob"></span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-4 mb-3" id="divorce_date_group" style="display:none;">
                        <div class="flatpickr-input-container">
                            <div class="form-floating">
                                <input class="form-control datetimepicker" id="divorce_date" name="divorce_date" type="text" placeholder="Divorce Date" data-options='{"disableMobile":true}' />
                                <label class="ps-6" for="divorce_date">Divorce Date</label><span class="uil uil-calendar-alt flatpickr-icon text-body-tertiary"></span>
                            </div>
                            <span class="invalid-feedback" id="invalid-dod"></span>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <h5 class="mb-3 border-bottom pb-2 mt-4">Contact Information</h5>

                <div class="row">
                    <div class="col-sm-6 col-md-4 mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="+91 1234567890">
                    </div>

                    <div class="col-sm-6 col-md-4 mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="example@email.com">
                    </div>
                </div>

                <!-- Additional Information -->
                <h5 class="mb-3 border-bottom pb-2 mt-4">Additional Information</h5>

                <div class="mb-3">
                    <label for="occupation" class="form-label">Occupation</label>
                    <input type="text" class="form-control" id="occupation" name="occupation" placeholder="e.g., Business, Farmer, Teacher">
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea class="form-control" id="address" name="address" placeholder="Enter full address" rows="3"></textarea>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="button" onclick="store()" class="btn btn-primary">Add Member</button>
                    <a href="<?php echo base_url('member'); ?>" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </form>

</div>

<script src="assets/vendors/choices/choices.min.js"></script>
<script src="assets/vendors/flatpickr/flatpickr.min.js"></script>

<script>
    // Show/hide date of death field based on status
    document.getElementById('is_alive').addEventListener('change', function() {
        var dodGroup = document.getElementById('dod_group');
        if (this.value == 'no') {
            dodGroup.style.display = 'block';
        } else {
            dodGroup.style.display = 'none';
            document.getElementById('dod').value = '';
        }
    });

    document.getElementById('marital_status').addEventListener('change', function() {
        var spouse_id_group = document.getElementById('spouse_id_group');
        var marriage_date_group = document.getElementById('marriage_date_group');
        var divorce_date_group = document.getElementById('divorce_date_group');

        spouse_id_group.style.display = 'none';
        marriage_date_group.style.display = 'none';
        divorce_date_group.style.display = 'none';

        document.getElementById('spouse_id').value = '';
        document.getElementById('marriage_date').value = '';
        document.getElementById('divorce_date').value = '';

        if (this.value == 'divorced') {
            spouse_id_group.style.display = 'block';
            marriage_date_group.style.display = 'block';
            divorce_date_group.style.display = 'block';
        } else if (this.value == 'married' || this.value == 'widowed') {
            spouse_id_group.style.display = 'block';
            marriage_date_group.style.display = 'block';
            // document.getElementById('dod').value = '';
        }
    });



    function store() {

        var formData = $('#addMemberForm').serializeArray();
        var jsonData = {};
        var checkField = false;
        var emptyField = [];
        var requiredFields = ['name', 'gender', 'is_alive'];

        $.each(formData, function(i, field) {
            let fieldName = field.name;
            let fieldValue = field.value.trim();

            // ✅ Check only required fields
            if (requiredFields.includes(fieldName)) {
                var errorSpan = $('#invalid-' + fieldName);

                if (fieldValue === "") {
                    errorSpan.text(fieldName.charAt(0).toUpperCase() + fieldName.slice(1) + ' is required.');
                    errorSpan.css('display', 'block');
                    checkField = true;
                    emptyField.push(fieldName);
                } else {
                    errorSpan.text('');
                    errorSpan.css('display', 'none');
                }
            }

            // ✅ Add all fields to jsonData
            if (jsonData[fieldName]) {
                if (!Array.isArray(jsonData[fieldName])) {
                    jsonData[fieldName] = [jsonData[fieldName]];
                }
                jsonData[fieldName].push(fieldValue);
            } else {
                jsonData[fieldName] = fieldValue;
            }
        });

        if (checkField) {
            console.log("Empty required fields:", emptyField);
            return; // stop form submission
        }
        // console.log("Final JSON Data:", jsonData);
        // return;
        $.ajax({
            url: "<?php echo base_url('member/store'); ?>",
            type: "POST",
            contentType: "application/json; charset=utf-8",
            data: JSON.stringify(jsonData),
            success: function(response) {
                var resp = JSON.parse(response);
                if (resp.statuscode == "TXN") {
                    $('#invalid-username').text('');
                    $('#invalid-username').css('display', 'none');
                    $('#invalid-password').text('');
                    $('#invalid-password').css('display', 'none');
                    $('#invalid-role').text('');
                    $('#invalid-role').css('display', 'none');
                    toastify(resp.statuscode, resp.message, 2000);
                    setTimeout(function() {
                        window.location.href = resp.data.url;
                    }, 100);
                } else if (resp.statuscode == "ERR") {
                    for (const [key, value] of Object.entries(resp.data)) {
                        $('#invalid-' + key).text(value);
                        $('#invalid-' + key).css('display', 'block');
                    }
                } else {
                    console.err(response);
                    toastify('ERR', 'Undefiend statuscode', 2000);
                }

            },
            error: function() {
                console.log("Error in AJAX");
                toastify("ERR", "Error in AJAX", 2000);
            }
        });
    }
</script>