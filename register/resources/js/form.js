
function validateForm() {
    var form = $('#business-form');
    var phone = $('[name="phone"]').val();
    var description = $('[name="description"]').val();
    var emptyFields = false;

    // Check required fields
    form.find('input[required], select[required], textarea[required]').each(function() {
        if (!$(this).val().trim()) {
            $(`#message-${$(this).attr('name')}`).text(`Error: ${$(this).attr('name')} is required.`).css('color', 'red').show();
            emptyFields = true;
        } else {
            $(`#message-${$(this).attr('name')}`).hide();
        }
    });

    // Validate word count
    const wordCount = description.trim() === '' ? 0 : description.split(/\s+/).filter(word => word.trim().length > 0).length;
    if (wordCount > 30) {
        $('#registrationMessage').text("Description must be ≤ 30 words.").css('color', 'red');
        return false;
    }

    // Validate phone format (must start with +265 or digits only)
    if (!/^(\+265|265)?\d{7,15}$/.test(phone.replace(/\s+/g, ''))) {
        $('#phone-message').text("Invalid phone format. Use +265 or digits only.").css('color', 'red').show();
        return false;
    } else {
        $('#phone-message').hide();
    }

    return !emptyFields;
}

function registerBusiness(e) {
    e.preventDefault();
    const $submitBtn = $("#submitBtn");
    const originalBtnHTML = $submitBtn.html();

    $submitBtn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...')
              .prop('disabled', true);

    if (!validateForm()) {
        $submitBtn.html(originalBtnHTML).prop('disabled', false);
        return;
    }

    const formData = $('#business-form').serialize();

    $.ajax({
        type: 'POST',
        url: 'services/registerbusiness.php',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                $submitBtn.html('<i class="fas fa-check-circle"></i> Success!')
                          .prop('disabled', true)
                          .css('background-color', '#28a745');
                
                $('#registrationMessage').text('Registration successful!').css('color', 'green');
                
                setTimeout(() => {
                    alert('Verification email will be sent shortly.');
                }, 1000);
            } else {
                resetSubmitButton($submitBtn, originalBtnHTML);
                $('#registrationMessage').text('Error: ' + response.message).css('color', 'red');
            }
        },
        error: function(xhr) {
            resetSubmitButton($submitBtn, originalBtnHTML);
            $('#registrationMessage').text('Error: ' + xhr.responseText).css('color', 'red');
        }
    });
}

function resetSubmitButton($btn, originalHTML) {
    $btn.html(originalHTML)
        .prop('disabled', false)
        .css('background-color', ''); 
}

function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition, showError);
    } else {
        alert("Geolocation not supported.");
    }
}

function showPosition(position) {
    $('#latitude').val(position.coords.latitude);
    $('#longitude').val(position.coords.longitude);
}

function showError(error) {
    switch(error.code) {
        case error.PERMISSION_DENIED:
            alert("Location access denied.");
            break;
        case error.POSITION_UNAVAILABLE:
            alert("Location unavailable.");
            break;
        case error.TIMEOUT:
            alert("Location request timed out.");
            break;
        default:
            alert("Unknown error.");
    }
}

// Real-time word count for description
$(document).ready(function() {
    $('[name="description"]').on('input', function() {
        const wordCount = $(this).val().trim() === '' ? 0 : $(this).val().split(/\s+/).filter(word => word.trim().length > 0).length;
        $('.word-count').text(`${wordCount}/30 words`);
    });

    // Attach form submission handler
    $('#business-form').on('submit', registerBusiness);
    getLocation();
});