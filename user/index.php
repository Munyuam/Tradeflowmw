<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TradeFlow - <?= htmlspecialchars($row['name'])?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="public/js/script.js"></script>
</head>
<style>
:root {
    --primary-color: #1e3a8a; 
    --secondary-color: #1ca7e0; 
    --background-color: #f1f8fe; 
    --text-color: #2d3748; 
    --white-color: #ffffff; 
    --button-hover-color: #1466a3; 
}

.profile-header {
    display: flex;
    align-items: center;
    padding: 20px;
    background-color: #f8f9fa;
    border-radius: 8px;
    margin-top: 20px;  
}
.profile-header img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    margin-right: 20px;
}
.tab-content {
    padding: 20px;
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}
.profile-picture {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background-color: var(--secondary-color);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--white-color);
    font-weight: bold;
    font-size: 24px;
    margin-right: 20px;
    text-transform: uppercase;
}
@media(max-width:700px){
    .profile-picture {
    width: 60px;
    height: 60px;
    }
}.business-name{
    text-decoration: none;
    color: #007bff;
}
.profile-title{
    font-size: 20px;
    text-transform: capitalize;
}
/* Simple Footer Styles */
.simple-footer {
  background-color: white;
  padding: 20px 0;
  text-align: center;
  color: #333;
  font-size: 14px;
}

.simple-footer .container {
  max-width: 1170px;
  margin: 0 auto;
}

.simple-footer p {
  margin: 0;
  padding-bottom: 10px;
}

.simple-footer .footer-nav {
  list-style: none;
  padding: 0;
  margin: 0;
  color: black;
}

.simple-footer .footer-nav li {
  display: inline;
  margin: 0 10px;
}

.simple-footer .footer-nav a {
  color: #007bff;
  text-decoration: none;
}

.simple-footer .footer-nav a:hover {
  text-decoration: underline;
}

</style>
<body>

<div class="container my-4">
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="profile-picture" id="firstLetter"></div>
        <div id="profile-info">
            <!-- User profile info will be populated here -->
        </div>
    </div>

    <!-- Tab Navigation -->
    <ul class="nav nav-tabs mt-3" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="main-info-tab" data-bs-toggle="tab" data-bs-target="#main-info" type="button" role="tab">Business Information</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="sub-info-tab" data-bs-toggle="tab" data-bs-target="#sub-info" type="button" role="tab">User Activities</button>
        </li>
      
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- Main Information Tab -->
        <div class="tab-pane fade show active" id="main-info" role="tabpanel">
            <div class="row">
                <div class="col-md-6">
                    <h5>Basic Info</h5>
                    <p>
                        <strong>Business Name:</strong> 
                    </p>
                </div>
            </div>
        </div>

       <div style="display: none;" id="user-activity-conatiner">
            <div class="tab-pane fade active show"  id="comments" role="tabpanel">
            </div>

            <!-- Other Info Tab Pane (For Likes) -->
            <div class="tab-pane fade active show"  id="likes" role="tabpanel">
            </div>
       </div>
    </div>
</div>
<footer class="simple-footer" id="signin-footer">
    <div class="container">
        <ul class="footer-nav">
            <li><a href="#">Privacy Policy</a></li>
            <li><a href="#">Terms of Service</a></li>
            <li><a href="#">Support</a></li>
        </ul>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script> 
<script>

    $.ajax({
        url: '../users/public/services/getFirstLetter.php',  
        method: 'POST', 
        dataType: 'json', 
        contentType: 'application/json', 
        data: JSON.stringify({ request: "getFirstLetter" }), 
    success: function(response) {
        $('#firstLetter').html(response.firstLetter);
    },
    error: function(xhr, status, error) {
        console.error("Error: " + error); 
    }
    });

    // getting userdata information...
    $.ajax({
        url: '../users/public/services/getUserData.php',
        type: 'GET', 
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success' || response.status === 'warning') {

                const username = response.data.username || 'Guest';
                $('#firstLetter').text(username.charAt(0).toUpperCase());
                
                $('#profile-info').html(`
                    <h2 class="profile-title">${response.data.username || 'Guest'} <small class="text-muted" style="color:green;">(${response.data.job_title || 'Active'})</small></h2>
                    <p>Email: ${response.data.email || ' Not available'} | Phone: ${response.data.phone || ' Not available'}</p>
                `);
            } else {
                $('#profile-info').html(`<p>${response.message}</p>`);
            }
        },
        error: function(xhr, status, error) {
            $('#profile-info').html('<p>An error occurred while fetching user data.</p>');
            console.error('AJAX Error:', error);
        }
    });

    // AJAX call to fetch business data only
    $.ajax({
    url: '../users/public/services/getBusinessData.php', // URL of the PHP file
    type: 'GET', // GET request
    dataType: 'json', // Expect JSON response
    success: function(response) {
        if (response.status === 'success') {
            let businessInfo = '';
            
            // Check if there are businesses and display ther
            if (response.businesses && response.businesses.length > 0) {
                response.businesses.forEach(business => {
                    businessInfo += `
                        <p><strong>Business Name:</strong><a href="#" onclick="loadBusinessData('${business.ID}');" class="business-name">${business.name}</a></p>
                    `;
                });
                // Display the total count of businesses
                businessInfo += `<p><strong>Available Businesses:</strong> ${response.business_count}</p>`;
            } else {
                businessInfo = '<p><strong>Business Name:</strong> No businesses available</p>';
            }
            
            // Inject the business info into the Basic Info section
            $('.col-md-6').html(businessInfo);
        } else {
            // Handle case where no businesses are found or another error occurs
            $('.col-md-6').html(`<p>${response.message}</p>`);
        }
    },
    error: function(xhr, status, error) {
        $('.col-md-6').html('<p>An error occurred while fetching business data.</p>');
        console.error('AJAX Error:', error);
    }
});


// AJAX call to fetch business data only
$.ajax({
    url: '../users/public/services/getComments.php', 
    type: 'GET', 
    dataType: 'json', 
    success: function(response) {
        if (response.status === 'success') {
            let commentInfo = '';

            // Check if there are comments and display them
            if (response.comments && response.comments.length > 0) {
                response.comments.forEach(comment => {
                    // commentInfo += `
                    //     <p><strong>Comment:</strong> ${comment.comment ? comment.comment : "No comment available"}</p>
                    //     <p><strong>Created At:</strong> ${comment.createdAt ? comment.createdAt : "Date not available"}</p>
                    // `;
                });
                // Display the total count of comments
                commentInfo += `<p><strong>Total Comments:</strong> ${response.comment_count}</p>`;
            } else {
                commentInfo = '<p>No comments available</p>';
            }

            // Inject the comments into the #sub-info tab pane
            $('#comments').html(commentInfo);
        } else {
            // Handle case where no comments are found or another error occurs
            $('#comments').html(`<p>${response.message}</p>`);
        }
    },
    error: function(xhr, status, error) {
        $('#comments').html('<p>An error occurred while fetching comments data.</p>');
        console.error('AJAX Error:', error);
    }
});

$.ajax({
    url: '../users/public/services/getLikes.php', 
    type: 'GET', 
    dataType: 'json', 
    success: function(response) {
        if (response.status === 'success') {
            let likeInfo = '';

            // Check if there are likes and display them
            if (response.likes && response.likes.length > 0) {
                response.likes.forEach(like => {
                    // likeInfo += `
                    //     <p><strong>Post ID:</strong> ${like.postID}</p>
                    //     <p><strong>Likes:</strong> ${like.likes}</p>
                    // `;
                });
                // Display the total count of likes
                likeInfo += `<p><strong>Total Likes:</strong> ${response.likes_count}</p>`;
            } else {
                likeInfo = '<p>No likes available</p>';
            }

            // Inject the likes into the #other-info tab pane
            $('#likes').html(likeInfo);
        } else {
            // Handle case where no likes are found or another error occurs
            $('#likes').html(`<p>${response.message}</p>`);
        }
    },
    error: function(xhr, status, error) {
        $('#likes').html('<p>An error occurred while fetching likes data.</p>');
        console.error('AJAX Error:', error);
    }
});
$(document).ready(function() {
  // jQuery to toggle the visibility of the user-activity-container on tab change
$('#sub-info-tab').on('click', function() {
    var container = $('#user-activity-conatiner');
    
    if ($(this).hasClass('active')) {
        container.show(); 
    } else {
        container.hide();  // Hide the container when tab is not active
    }
});

$('#sub-info-tab').on('shown.bs.tab', function() {
    $('#user-activity-conatiner').show();
});

$('#sub-info-tab').on('hidden.bs.tab', function() {
    $('#user-activity-conatiner').hide();
});


$('#main-info-tab').on('click', function() {
    var container = $('#user-activity-conatiner');
    
    if ($(this).hasClass('active')) {
        container.hide(); 
    } else {
        container.show();  // Hide the container when tab is not active
    }
});

$('#main-info-tab').on('shown.bs.tab', function() {
    $('#user-activity-conatiner').hide();
});

$('#main-info-tab').on('hidden.bs.tab', function() {
    $('#user-activity-conatiner').show();
});
});

function loadBusinessData(ID) {
    var businessID = ID;
    $('#loading').show(); // Show loading indicator
    $('footer').hide();
    $('.business-hero-section').hide();
    $('.profile-section').hide();
    $('.business-container').hide();
    $('.feature-container').hide();
    $('.business-category-container').hide();
    $('#Getlocation-container').hide();
    $('.business-list').hide();
    $('.business-hero-section').hide();
    $('.logos').hide();
    
    $.ajax({
        url: '../business/index.php',  
        type: 'GET',                  
        data: { id: businessID },     
        timeout: 10000, // Set timeout to 10 seconds
        success: function(response) {
            $('#loading').hide(); 

            $('.data-container').html(response); // Update the content with the response
         
        },
        error: function(xhr, status, error) {
            $('#loading').hide(); // Hide loading indicator on error

            // Check for timeout
            if (status === 'timeout') {
                alert("The request timed out. Please try again.");
            } else if (xhr.status === 0) {
                alert("Network error: Please check your internet connection.");
            } else {
                alert("An error occurred: " + error);
            }
        }
    });

}


</script>
</body>
</html>
