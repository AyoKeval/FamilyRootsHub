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
        <form id="loginForm">
            <div class="mb-3 text-start">
                <label class="form-label" for="username">username</label>
                <div class="form-icon-container">
                    <input class="form-control form-icon-input" id="username" name="username" type="username" placeholder="Username" value="<?php echo $username ?? '' ?>" />
                    <span class="fas fa-user text-body fs-9 form-icon"></span>
                </div>
                <span class="invalid-feedback" id="invalid-username"></span>
            </div>
            <div class="mb-3 text-start">
                <label class="form-label" for="password">Password</label>
                <div class="form-icon-container" data-password="data-password">
                    <input class="form-control form-icon-input pe-6" id="password" name="password" type="password" placeholder="Password" data-password-input="data-password-input" />
                    <span class="fas fa-key text-body fs-9 form-icon"></span>
                    <button class="btn px-3 py-0 h-100 position-absolute top-0 end-0 fs-7 text-body-tertiary" data-password-toggle="data-password-toggle">
                        <span class="uil uil-eye show"></span>
                        <span class="uil uil-eye-slash hide"></span>
                    </button>
                </div>
                <span class="invalid-feedback" id="invalid-password"></span>
            </div>
            <span class="invalid-feedback" id="invalid-role"></span>
            <div class="row flex-between-center mb-7">
                <div class="col-auto"></div>
                <div class="col-auto">
                    <a class="fs-9 fw-semibold" href="forgot-password">Forgot Password?</a>
                </div>
            </div>
            <button type="button" class="btn btn-primary w-100 mb-3" onclick="check()">Login</button>
        </form>
        <div class="text-center">
            <a class="fs-9 fw-bold" href="sign-up">Create an account</a>
        </div>
    </div>
</div>

<script>
    function check() {

        var formData = $('#loginForm').serializeArray();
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
        if (checkField) return;

        $.ajax({
            url: "<?php echo base_url('login/check'); ?>",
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