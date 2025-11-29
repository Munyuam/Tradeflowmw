<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification | Tradeflow </title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script> 
    <link rel="icon" href="TradeFlowFavicon & Brand Mark.svg" type="image/svg">
</head>
<style>
body {
  font-family: 'Poppins', sans-serif;
  margin: 0;
  background-color: whitesmoke;
}

.otp-container {
  max-width: 500px;
  width: 100%;
}

.container {
    margin-top: 50px;
}

.otp-inputs .otp-input {
  width: 50px;
  height: 60px;
  font-size: 24px;
  border: 2px solid #c9d6df;
  border-radius: 5px;
  margin-right: 10px;
  transition: border-color 0.3s, box-shadow 0.3s;
}

@media(max-width: 700px){
.otp-inputs .otp-input {
  width: 40px;
  height: 60px;

}
}

.otp-inputs .otp-input:focus {
  border-color: #1b62bf;
  box-shadow: 0 0 8px rgba(27, 98, 191, 0.2);
}

.otp-inputs .otp-input:last-child {
  margin-right: 0;
}
</style>
<body>
<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="otp-container bg-white p-4 rounded shadow">
    <h2 class="text-primary mb-4">Enter OTP Code</h2>
    <p class="text-secondary mb-3">Please enter the 6-digit code sent to <span style="color: #1b62bf;">signed in email</span></p>
    <div class="otp-inputs d-flex justify-content-between">
      <input type="text" maxlength="1" class="form-control otp-input text-center" />
      <input type="text" maxlength="1" class="form-control otp-input text-center" />
      <input type="text" maxlength="1" class="form-control otp-input text-center" />
      <input type="text" maxlength="1" class="form-control otp-input text-center" />
      <input type="text" maxlength="1" class="form-control otp-input text-center" />
      <input type="text" maxlength="1" class="form-control otp-input text-center" />
    </div>
    <button class="btn btn-primary w-100 mt-4" name="submit-otp" onclick="submitOTPvalue();">Submit</button>
    <p id="otp-message" class="mt-3"></p>
  </div>
</div>
<script>
  function submitOTPvalue() {
    // Collect all OTP inputs
    let otp = '';
    $('.otp-input').each(function () {
      otp += $(this).val();
    });

    // Validate OTP
    if (otp.length !== 6 || isNaN(otp)) {
      $('#otp-message').text('Please enter a valid 6-digit OTP!').css('color', 'red');
      return;
    }

    $.ajax({
      url: 'otpChecker.php', 
      method: 'POST',
      data: { otp_value: otp },
      dataType: 'json',
      success: function (response) {
        if (response.status === 'success') {
          $('#otp-message').text(response.message).css('color', 'green');
          
          setTimeout(function() {
                window.location.href = '../../auth/index.php';
            }, 3000); 

        } else {
          $('#otp-message').text(response.message).css('color', 'red');
        }
      },
      error: function () {
        $('#otp-message').text('An error occurred while verifying the OTP. Please try again!').css('color', 'red');
      }
    });
  }

  $(document).on('input', '.otp-input', function () {
    if ($(this).val().length === 1) {
      $(this).next('.otp-input').focus();
    }
  });

  // Allow backspace to move to the previous input
  $(document).on('keydown', '.otp-input', function (e) {
    if (e.key === 'Backspace' && !$(this).val()) {
      $(this).prev('.otp-input').focus();
    }
  });
</script>
</body>
</html>
