<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/bs-brain@2.0.4/components/registrations/registration-3/assets/css/registration-3.css">
    <link rel="icon" href="./resources/images/TradeFlowFavicon & Brand Mark.svg" type="image/svg">
    <link rel="stylesheet" href="resources/login.css">   
    <title>Tradeflow - Signup</title>
<body>
    <div class="body" id="body">
    </div>
    <section class="py-3 py-md-5 py-xl-8">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="mb-5 text-center">
                        <img src="./resources/images/TradeFlowFavicon & Brand Mark.svg" alt="Brand Mark" class="img-fluid centered-image">
                        <h2 class="display-5 fw-bold ">TradeFlow <span class="subheading">Sign up</span></h2>
                        <p class="m-0">Already have an account? <a  class="signinButton" href="login" class="link-primary text-decoration-none"
                        style="cursor: pointer; color:blue;">Sign in</a></p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10 col-xl-8">
                    <div class="row gy-5 justify-content-center">
                        <div class="col-12 col-lg-5">
                            <form id="signupForm">
                                <div class="row gy-3 overflow-hidden">
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control border-0 border-bottom rounded-0" name="fullname" id="fullname" placeholder="fullname" required>
                                            <label for="fullname">Username</label>
                                            <span id="usernameError" style="color:red;"></span>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <input type="email" class="form-control border-0 border-bottom rounded-0" name="email" id="email" placeholder="name@example.com" required>
                                            <label for="email" class="form-label">Email</label>
                                            <span id="emailError" style="color:red;"></span>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <input type="password" class="form-control border-0 border-bottom rounded-0" name="password" id="password" placeholder="Password" required>
                                            <label for="password" class="form-label">Password</label>
                                            <span id="passwordError" style="color:red;"></span>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <input type="password" class="form-control border-0 border-bottom rounded-0" name="confirmpassword" id="confirmpassword" placeholder="Confirm Password" required>
                                            <label for="confirmpassword">Confirm Password</label>
                                            <span id="confirmpasswordError" style="color:red;"></span>
                                            <div class="message-success" id="message-success" style="color:green"></div>
                                            <div class="message-Error" id="message-Error" style="color:red"></div>
                                        </div>
                                    </div>
                                    <!-- otp fields -->
                                    <input type="hidden" class="form-control mt-3"  id="generated-otp-value" />

                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="iAgree" id="iAgree" required>
                                            <label class="form-check-label text-secondary" for="iAgree">
                                                I agree to the <a href="#!" class="link-primary text-decoration-none">terms and conditions</a>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-grid">
                                            <button class="btn btn-primary btn-lg" type="submit">Sign up</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-12 col-lg-2 d-flex align-items-center justify-content-center gap-3 flex-lg-column">
                            <div class="bg-dark h-100 d-none d-lg-block" style="width: 1px; --bs-bg-opacity: .1;"></div>
                            <div class="bg-dark w-100 d-lg-none" style="height: 1px; --bs-bg-opacity: .1;"></div>
                            <div class="color-or">or</div>
                            <div class="bg-dark h-100 d-none d-lg-block" style="width: 1px; --bs-bg-opacity: .1;"></div>
                            <div class="bg-dark w-100 d-lg-none" style="height: 1px; --bs-bg-opacity: .1;"></div>
                        </div>
                        <div class="col-12 col-lg-5 d-flex align-items-center">
                            <div class="d-flex gap-3 flex-column w-100">
                                <a class="btn btn-lg btn-dark signinButton" style="color:white;" >
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock" viewBox="0 0 16 16">
                                        <path d="M10.5 0a3.5 3.5 0 0 1 3.5 3.5v2.5h-1V3.5a2.5 2.5 0 0 0-5 0v2.5h-1V3.5A3.5 3.5 0 0 1 10.5 0z"/>
                                        <path fill-rule="evenodd" d="M0 5.5a.5.5 0 0 1 .5-.5h1v-.5A5.5 5.5 0 0 1 7 0a5.5 5.5 0 0 1 5.5 5v.5h1a.5.5 0 0 1 .5.5v10a.5.5 0 0 1-.5.5H.5a.5.5 0 0 1-.5-.5v-10zm1 0v10h14v-10H1z"/>
                                    </svg>
                                    <span class="ms-2 fs-6 ">Login</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <footer class="simple-footer" id="signup-footer">
    <div class="container">
        <ul class="footer-nav">
            <li><a href="#">Privacy Policy</a></li>
            <li><a href="#">Terms of Service</a></li>
            <li><a href="#">Support</a></li>
        </ul>
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
    $('#signupForm').on('submit', function(event) {

        event.preventDefault(); 

        var formData = {
            fullname: $('#fullname').val(),
            email: $('#email').val(),
            password: $('#password').val(),
            confirmpassword: $('#confirmpassword').val(),
            iAgree: $('#iAgree').is(':checked')
        };

        $.ajax({
            url: 'services/signup.php', 
            type: 'POST',
            data: JSON.stringify(formData), 
            contentType: 'application/json', 
            success: function(response) {
                var result = JSON.parse(response);

                if (result.success) {
                 Swal.fire({
                    title: 'Signup Successful!',
                    text: 'click [OK] to continue by Sending you an OTP to your Email...',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    submitOTP();
                });
                
                } else {
                    if (result.errors) {
                        $('#usernameError').text(result.errors.fullname || '');
                        $('#emailError').text(result.errors.email || '');
                        $('#passwordError').text(result.errors.password || '');
                        $('#confirmpasswordError').text(result.errors.confirmpassword || '');
                    } else {
                        Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: "Something went wrong!",
                        footer: '<a href="#">Why do I have this issue?</a>'
                        });
                    }
                }
            },
            error: function(xhr, status, error) {
                // Handle errors
                console.error('AJAX Error: ', status, error);
                $('#message-Error').html("Signup failed. Please try again.")
            }
        });
    });
        generateRandomNumber();
    });

function submitOTP() {
    var otp_value = $('#generated-otp-value').val();

    if (!otp_value) {
        alert("Please enter the OTP value!");
        return;
    }

    $.ajax({
        url: 'services/otpProcessor.php', 
        method: 'POST',
        data: { otp_value: otp_value }, 
        success: function(response) {
            if (response.status === 'success') {
                $('#message-success').html(response.message).css('color', 'green').show();; 
                sendemailofOTP();
            } else {
                $('#message-success').html(response.message).css('color', 'red').show();
            }
        },
        error: function() {
            $('#message-success').html("Something occurred while processing the OTP!").css('color', 'red').show();
        }
    });
}

function sendemailofOTP() {
    var otp_value = $('#generated-otp-value').val();
    var email = $('#email').val();

    if (!otp_value || !email) {
        alert("Please enter the OTP and Email values!");
        return;
    }

    $.ajax({
        url: '../notifications/otpSender.php',
        method: 'POST',
        data: { 
            otp_value: otp_value,
            email: email
        },
        dataType: 'json', 
        success: function(response) {
            if (response.status === 'success') {
                $('#message-success').html(response.message).css('color', 'green').show();
                window.location.href = '../notifications/msg/otpVerification.php';
            } else {
                $('#message-success').html(response.message).css('color', 'red').show();
            }
        },
        error: function(xhr, status, error) {
            $('#message-success').html("Something occurred while processing the OTP!").css('color', 'red').show();
            console.error("Error: " + error);
        }
    });
}


function generateRandomNumber() {
   
    let min = 100000;
    let max = 999999;
    let randomNumber = Math.floor(Math.random() * (max - min + 1)) + min;
    let lastGeneratedNumber = localStorage.getItem('lastGeneratedNumber');

    while (randomNumber === parseInt(lastGeneratedNumber)) {
        randomNumber = Math.floor(Math.random() * (max - min + 1)) + min;
    }

    localStorage.setItem('lastGeneratedNumber', randomNumber);

    const otpField = document.getElementById('generated-otp-value');
    if (otpField) {
        otpField.value = randomNumber;
    } else {
        console.error("OTP field not found!");
    }

    return randomNumber;
}

  





</script>
</body>
</html>
