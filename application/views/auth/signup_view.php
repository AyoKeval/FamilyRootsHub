<div class="row flex-center min-vh-100 py-5">
    <div class="col-sm-10 col-md-8 col-lg-5 col-xl-5 col-xxl-3">
        <a class="d-flex flex-center text-decoration-none mb-4" href="">
            <div class="d-flex align-items-center fw-bolder fs-3 d-inline-block">
                <img src="assets/img/icons/logo.png" alt="phoenix" width="58" />
            </div>
        </a>
        <div class="text-center mb-7">
            <h3 class="text-body-highlight">Sign In</h3>
            <p class="text-body-tertiary">Get access to your account</p>
        </div>
        <form id="signupForm">
            <div class="mb-3 text-start">
                <label class="form-label" for="username">Username</label>
                <input class="form-control" id="username" name="username" value="" type="text" placeholder="Username" minlength="5" maxlength="20" />
                <span class="invalid-feedback" id="invalid-username"></span>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label" for="firstname">Firstname</label>
                    <input class="form-control" id="firstname" name="firstname" type="text" placeholder="First name" />
                    <span class="invalid-feedback" id="invalid-firstname"></span>
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="lastname">Surname</label>
                    <input class="form-control" id="lastname" name="lastname" type="text" placeholder="Surname" />
                    <span class="invalid-feedback" id="invalid-lastname"></span>
                </div>
            </div>
            <div class="mb-3 text-start">
                <label class="form-label" for="phone">Mobile No.</label>
                <input class="form-control" id="phone" name="phone" type="text" placeholder="9999999999" minlength="10" maxlength="10" />
                <span class="invalid-feedback" id="invalid-phone"></span>
            </div>
            <div class="mb-3 text-start">
                <label class="form-label" for="email">Email address</label>
                <input class="form-control" id="email" name="email" type="email" placeholder="name@example.com" />
                <span class="invalid-feedback" id="invalid-email"></span>
            </div>
            <div class="mb-3 text-start">
                <label class="form-label" for="gender">Gender</label>
                <select class="form-select" id="gender" name="gender" aria-label="Select gender">
                    <option value="" selected>Select gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
                <span class="invalid-feedback" id="invalid-gender"></span>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label" for="password">Password</label>
                    <div class="position-relative" data-password="data-password">
                        <input class="form-control form-icon-input pe-6" id="password" name="password" type="password" placeholder="Password" data-password-input="data-password-input" />
                        <button type="button" class="btn px-3 py-0 h-100 position-absolute top-0 end-0 fs-7 text-body-tertiary" data-password-toggle="data-password-toggle">
                            <span class="uil uil-eye show"></span>
                            <span class="uil uil-eye-slash hide"></span>
                        </button>
                    </div>
                    <span class="invalid-feedback" id="invalid-password"></span>
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="confirmPassword">Confirm Password</label>
                    <div class="position-relative" data-password="data-password">
                        <input class="form-control form-icon-input pe-6" id="confirmPassword" name="confirmPassword" type="password" placeholder="Confirm Password" data-password-input="data-password-input" />
                        <button type="button" class="btn px-3 py-0 h-100 position-absolute top-0 end-0 fs-7 text-body-tertiary" data-password-toggle="data-password-toggle">
                            <span class="uil uil-eye show"></span>
                            <span class="uil uil-eye-slash hide"></span>
                        </button>
                    </div>
                    <span class="invalid-feedback" id="invalid-confirmPassword"></span>
                </div>
                <span class="invalid-feedback" id="invalid-checkPassword"></span>
            </div>
            <button type="button" class="btn btn-primary w-100 mb-3" onclick="store()">Sign up</button>
            <div class="text-center"><a class="fs-9 fw-bold" href="login">Login to an existing account</a></div>
        </form>
    </div>
</div>
<script>
    function store() {

        var formData = $('#signupForm').serializeArray();
        var jsonData = {};
        var checkField = false;

        $.each(formData, function(i, field) {

            var errorSpan = $('#invalid-' + field.name);
            console.log(field.name + " : " + field.value);
            if (field.value === "") {
                errorSpan.text(field.name.charAt(0).toUpperCase() + field.name.slice(1) + ' is required.');
                errorSpan.css('display', 'block');
                checkField = true;
                return;
            } else {
                errorSpan.text('');
                errorSpan.css('display', 'none');
            }

            if (jsonData[field.name]) {
                if (!Array.isArray(jsonData[field.name])) {
                    jsonData[field.name] = [jsonData[field.name]];
                }
                jsonData[field.name].push(field.value);
            } else {
                jsonData[field.name] = field.value;
            }
        });

        if (jsonData['password'] != jsonData['confirmPassword']) {
            $('#invalid-checkPassword').text('password not match. please check again');
            $('#invalid-checkPassword').css('display', 'block');
            checkField = true;
            return;
        } else {
            $('#invalid-checkPassword').text('');
            $('#invalid-checkPassword').css('display', 'none');
        }
        if (checkField) return;

        $.ajax({
            url: "<?php echo base_url('sign-up/store'); ?>",
            type: "POST",
            contentType: "application/json; charset=utf-8",
            data: JSON.stringify(jsonData),
            success: function(response) {

                var resp = JSON.parse(response);

                if (resp.statuscode == "TXN") {
                    toastify(resp.statuscode, resp.message, 2000);
                    var username = resp.data.username ?? "";
                    setTimeout(function() {
                        if (username != "") {
                            window.location.href = "login/" + username;
                        } else {
                            window.location.href = "login";
                        }
                    }, 2000); // 2 seconds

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