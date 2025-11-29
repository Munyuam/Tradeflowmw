<?php 
session_start(); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL); // Enable error reporting
?>
<?php
require_once 'vendor/autoload.php'; // Check if file exists

// init configuration
$clientID = '808850397060-vli3e6s8pt4h31kcr80qaiffknce07oj.apps.googleusercontent.com';
$clientSecret = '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';
$redirectUri = 'http://localhost/tradeflowmw/auth/index.php';

// Check if essential variables are set correctly
if (!$clientID || !$clientSecret || !$redirectUri) {
    die('Error: Google client configuration missing.');
}

// create Client Request to access Google API
$client = new Google_Client();
$client->setClientId($clientID);
$client->setClientSecret($clientSecret);
$client->setRedirectUri($redirectUri);
$client->addScope("email");
$client->addScope("profile");

// authenticate code from Google OAuth Flow
if (isset($_GET['code'])) {
    try {
        // Fetch access token with authorization code
        $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
        if (isset($token['error'])) {
            error_log("OAuth Token Error: " . $token['error_description']);
        } else {
            $client->setAccessToken($token['access_token']);
            $google_oauth = new Google_Service_Oauth2($client);
            $google_account_info = $google_oauth->userinfo->get();
            
            // Retrieve user information
            $user_id = $google_account_info->id;  // User's unique Google ID
            $email = $google_account_info->email;
            $name = $google_account_info->name;

            // Store user info in session for later use
            $_SESSION['user_id'] = $user_id;
            $_SESSION['email'] = $email;
            $_SESSION['username'] = $name;

            header("Location: ../explore/");
            exit(); // Make sure no further code is executed after the redirect
        }
    } catch (Exception $e) {
        error_log('Google OAuth Exception: ' . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tradeflow - Login</title> 
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet">
    <!-- jQuery 3.5.1 -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/bs-brain@2.0.4/components/registrations/registration-3/assets/css/registration-3.css">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- sweetAlert2 modal -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Favicon -->
    <link rel="icon" href="./resources/images/TradeFlowFavicon & Brand Mark.svg"  type="image/svg">
    <link rel="stylesheet" href="resources/login.css">
</head>

<body>
<!-- Registration Section -->
<section class="py-3 py-md-5 py-xl-8">
  <div class="container">
    <div class="row">
      <div class="col-12">
      <div class="mb-5 text-center">
        <img src="./resources/images/TradeFlowFavicon & Brand Mark.svg" alt="Brand Mark" class="img-fluid centered-image">
        <h2 class="display-5 fw-bold">TradeFlow <span class="subheading">Login</span></h2>
        <p class="m-0">Do not have an account? <a id="signupButton" href="reg" class="link-primary text-decoration-none"
        style="cursor: pointer;">Sign Up</a></p>
    </div>
      </div>
    </div>
    <div class="row justify-content-center" id="signinbody">
      <div class="col-12 col-lg-10 col-xl-8">
        <div class="row gy-5 justify-content-center">
          <div class="col-12 col-lg-5">
          <form id="loginForm" action="services/login.php" method="post">
              <div class="row gy-3 overflow-hidden">
                  <div class="col-12">
                      <div class="form-floating mb-3">
                          <input type="email" class="form-control border-0 border-bottom rounded-0" name="email" id="email" placeholder="name@example.com" required>
                          <label for="email" class="form-label">Email</label>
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
                      <div class="d-grid">
                          <button type="submit" class="btn btn-primary btn-lg">Login</button>
                      </div>
                  </div>
              </div>
          </form>
          <div id="response" style="color:red; margin-top:10px;"></div>
          <div id="response" style="color:green; display:none;"></div>
          </div>
          <div class="col-12 col-lg-2 d-flex align-items-center justify-content-center gap-3 flex-lg-column">
            <div class="color-or">or</div>
          </div>
          <div class="col-12 col-lg-5 d-flex align-items-center">
            <div class="d-flex gap-3 flex-column w-100 ">
              <a href="<?php echo $client->createAuthUrl() ?>" class="btn btn-lg btn-danger">
                <i class="fab fa-google"></i>
                <span class="ms-2 fs-6">Sign in with Google</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<footer class="simple-footer" id="signin-footer">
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
    $(document).ready(function () {
        $('#loginForm').on('submit', function (e) {
            e.preventDefault();
            $.ajax({
                url: 'services/login.php', 
                type: 'POST',
                data: $(this).serialize(),
                success: function (response) {
                    if (response.includes('Login success')) {
                        Swal.fire({
                            title: 'Login Success',
                            text: 'Click [OK] to explore Businesses',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // Redirect after user clicks OK
                            window.location.href = '../explore/index.php';
                        });
                    } else {
                        Swal.fire({
                            title: 'Login Failed',
                            text: 'Email or password incorrect',
                            icon: 'error',
                            confirmButtonText: 'Try Again'
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                        title: 'Error',
                        text: 'Something went wrong. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }

            });
        });
    });

  
</script>
</body>
</html>
