window.addEventListener('load', function(){
    setTimeout(()=>{
        document.getElementById('loader').style.opacity = '0';
        
        setTimeout(()=>{
           document.getElementById('loader').style.display = 'none';
        },
       500 
    )
    }, 
1500)
})

const slider = document.querySelector('.slider');
const nextBtn = document.querySelector('.next-btn');
const prevBtn = document.querySelector('.prev-btn');

let scrollAmount = 0;
const slideWidth = 220; 

nextBtn.addEventListener('click', () => {
    scrollAmount += slideWidth;
    slider.style.transform = `translateX(-${scrollAmount}px)`;
    checkButtons();
});

prevBtn.addEventListener('click', () => {
    scrollAmount -= slideWidth;
    slider.style.transform = `translateX(-${scrollAmount}px)`;
    checkButtons();
});

function checkButtons() {
    prevBtn.style.display = scrollAmount === 0 ? 'none' : 'block';
    const maxScroll = slider.scrollWidth - slider.clientWidth;
    nextBtn.style.display = scrollAmount >= maxScroll ? 'none' : 'block';
}

checkButtons();

function login() {
    window.location.href = 'auth/login'; 
}

function loadsearch() {
    window.location.href = 'explore/browse';
    // $.ajax({
    //     url: 'public/services/loadfeed.php',
    //     dataType: 'JSON',
    //     type: 'GET',
    //     success: function (response) {
    //         if (response.status === 'success') {
    //             window.location.href = 'explore/';
    //         } else if (response.status === 'error') {
    //             Swal.fire({
    //                 title: 'User Logged Out!',
    //                 text: response.message,
    //                 icon: 'warning',
    //                 showCancelButton: true,
    //                 confirmButtonText: 'Ok',
    //                 cancelButtonText: 'Cancel',
    //                 reverseButtons: true
    //             }).then((result) => {
    //                 if (result.isConfirmed) {
    //                     Swal.fire('Redirecting...', '', 'success');
    //                     window.location.href = 'auth/';
    //                 } else if (result.dismiss === Swal.DismissReason.cancel) {
    //                     Swal.fire('Action Canceled', '', 'error');
    //                 }
    //             });
    //         } else {
    //             console.warn('Unexpected response format:', response);
    //             Swal.fire({
    //                 title: 'Unexpected Response',
    //                 text: 'Unexpected response from the server.',
    //                 icon: 'info'
    //             });
    //         }
    //     },
    //     error: function (jqXHR, textStatus, errorThrown) {
    //         console.error('AJAX Error:', textStatus, errorThrown);
    //         console.error('Response Details:', jqXHR.responseText);

    //         Swal.fire({
    //             title: 'Error',
    //             text: 'An error occurred while loading the feed. Please try again.',
    //             icon: 'error'
    //         });
    //     }
    // });
}


function subscribeToNewsletter() {
    var email = $('#emailInput').val(); 

    if (email === "") {
        $('#server-message-error').html('invalid email entered');
        return; 
    }

    $.ajax({
        url: 'management/newsletter/subcriberHandler.php',  
        dataType: 'JSON',  
        type: 'POST',
        data: {
            email: email,  
            get_stated: true  
        },
        success: function(response) {
            if (response.status === 'success') {
                $('#server-message-success').html(response.message);
            } else if (response.status === 'error') {
                $('#server-message-error').html(response.message);
            } else {
                $('#server-message-error').html("Oops! Unexpected server response.");
            }
        },
        error: function(xhr, textStatus, errorThrown) {
            console.error('AJAX Error:', textStatus, errorThrown);
            console.error('Response Details:', xhr.responseText);

            alert('An error occurred while subscribing. Please try again.');
        }
    });
}



MicroModal.init();

$(document).ready(function () {

    $(document).ready(function () {
        let counter = 0;
  
        const interval = setInterval(function () {
          counter += 1;
  
          if (counter === 5) { 
            MicroModal.show('modal-1'); 
            clearInterval(interval); 
          }
        }, 1000); 
      });


});



