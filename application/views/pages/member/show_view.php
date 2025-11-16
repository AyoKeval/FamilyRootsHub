<div class="mb-9">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h2 class="mb-0"><?php echo $pageTitle ?? "" ?></h2>
        <div class="d-flex gap-2">
            <a href="<?php echo base_url('member'); ?>" class="btn btn-danger">
                <i class="bi bi-plus-lg"></i> Back
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-9">
            <!-- Basic Information -->
            <h5 class="mb-3 border-bottom pb-2">Basic Information</h5>
            <div class="row">
                <div class="col-sm-6 col-md-8 mb-3">
                    <div class="form-floating">
                        <input class="form-control" readonly value="<?php echo $member['name'] ?? '' ?>" />
                        <label for="name">Full Name</label>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 mb-3">
                    <div class="form-floating">
                        <input class="form-control" readonly value="<?php echo $member['gender'] ?? '' ?>" />
                        <label for="name">Gender</label>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 mb-3">
                    <div class="form-floating">
                        <input class="form-control" readonly value="<?php echo $member['dob'] ? date('d-F-Y', strtotime($member['dob'])) : '-'; ?>" />
                        <label for="name">Date of birth</label>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 mb-3">
                    <div class="form-floating">
                        <input class="form-control" readonly value="<?php echo $member['is_alive'] ?? '' ?>" />
                        <label for="name">Is Alive</label>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 mb-3 <?php echo $member['is_alive'] == 'no' ? '' : 'd-none'; ?>">
                    <div class="form-floating">
                        <input class="form-control" readonly value="<?php echo $member['dod'] ? date('d-F-Y', strtotime($member['dod'])) : '-'; ?>" />
                        <label for="name">Date of Death</label>
                    </div>
                </div>
            </div>

            <!-- Family Relations -->
            <h5 class="mb-3 border-bottom pb-2 mt-4">Family Relations</h5>

            <div class="row">
                <div class="col-sm-6 col-md-4 mb-3">
                    <div class="form-floating">
                        <input class="form-control" readonly value="<?php echo $member['father_name'] ?? '' ?>" />
                        <label for="">Father Name</label>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 mb-3">
                    <div class="form-floating">
                        <input class="form-control" readonly value="<?php echo $member['mother_name'] ?? '' ?>" />
                        <label for="">Mother Name</label>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <h5 class="mb-3 border-bottom pb-2 mt-4">Contact Information</h5>

            <div class="row">
                <div class="col-sm-6 col-md-4 mb-3">
                    <div class="form-floating">
                        <input class="form-control" readonly value="<?php echo $member['phone'] ?? '' ?>" />
                        <label for="">Phone Number</label>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 mb-3">
                    <div class="form-floating">
                        <input class="form-control" readonly value="<?php echo $member['email'] ?? '' ?>" />
                        <label for="">Email Address</label>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <h5 class="mb-3 border-bottom pb-2 mt-4">Additional Information</h5>

            <div class="row">
                <div class="col-12 mb-3">
                    <div class="form-floating">
                        <input class="form-control" readonly value="<?php echo $member['occupation'] ?? '' ?>" />
                        <label for="">Occupation</label>
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <div class="form-floating">
                        <input class="form-control" readonly value="<?php echo $member['address'] ?? '' ?>" />
                        <label>Address</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
</script>