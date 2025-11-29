loadpostDetails();
function loadpostDetails() { 
    const businessID = $('#business-container').data('business-id');
    
    if (!businessID) {
        console.error("No business ID found!");
        return;
    }

    $('.spinner-border').show();

    $.ajax({
        url: '../Business/services/getpostDetails.php',
        type: 'GET',
        data: { id: businessID },
        dataType: 'json',
        success: function (response) {
            $('.spinner-border').hide();
    
            if (response.error) {
                console.error(response.error);
                $('#posts-container').html('<p style="text-align:center;" class="text-muted">No Posts Found...</p>');
                return;
            }
    
            if (response.posts && response.posts.length > 0) {
                // Loop through the posts and display each one
                response.posts.forEach(function(post) {
                    const imageSrc = post.image ? `../Business/uploaded_img/${post.image}` : null;    
                    const postHtml = `
                    <div class="card" style="width: 100%;">
                        ${imageSrc ? `<img src="${imageSrc}" class="card-img-top" alt="Product Image">` : ''}
                        <div class="card-body">
                        <p class="card-text">${post.description || 'No post description available.'}</p>
                        <div class="social-buttons">
                            <button class="btn btn-danger delete-btn" id="post-id-${post.ID}" onclick="deletePost(${post.ID})" data-post-id="${post.ID}">
                            <i class="fa-solid fa-trash-can"></i> Delete
                            </button>
                            <button class="btn btn" id="Like-id-${post.ID}" onclick="submitLikes(${post.ID})" data-Like-id="${post.BID}">
                            <i class="fas fa-thumbs-up"></i> Like <sup id="Like-count-${post.ID}" style="color:#5FD9CD;"></sup>
                            </button>
                            <button class="btn btn comment-btn" id="post-id-${post.ID}" data-post-id="${post.ID}">
                            <i class="fas fa-comment"></i> Comment <sup id="comment-count-${post.ID}" style="color:#5FD9CD;"></sup>
                            </button>
                        </div>
                        <div class="comments-container" id="comments-container-${post.ID}" style="display:none;"></div>
                        <div class="comment-section" id="comment-section-${post.ID}" style="display:none; margin-top: 10px;">
                            <div class="d-flex align-items-center">
                            <textarea 
                                class="form-control me-2" 
                                name="comment-${post.ID}" 
                                style="margin: 10px; width: 400px;" 
                                placeholder="Comment here..." 
                                required
                            ></textarea>
                            <p id="comment-Error-${post.ID}" style="color:red;"></p>
                            <input type="hidden" name="post_id" value="${post.ID}" required>
                            <button type="submit" onclick="submitComment(${post.ID});" class="btn btn-primary me-2" id="send-comment-btn-${post.ID}" title="send">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                            <button type="button" class="btn btn-danger" id="cancel-comment-btn" style="border-radius:20px;" title="Cancel">
                                <i class="fas fa-times"></i>
                            </button>
                            </div>
                        </div>
                        </div>
                    </div>
                    `;
                    $('#posts-container').append(postHtml);

                    // Attach click event to the image to show it in fullscreen
                    if (imageSrc) {
                        $(`#post-image-${post.ID}`).on('click', function() {
                            openFullScreen(this.src); // Pass the image URL to the fullscreen function
                        });
                    }

                    // calling some of the major functions in here...
                    loadCommentsForPost(post.ID);
                    displayComments(post.ID);
                    loadAllLikes(post.ID);
                });
            } else {
                $('#posts-container').html('<p style="text-align:center;" class="text-muted">No posts available.</p>');
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            $('.spinner-border').hide();
            console.error('Error fetching post details:', textStatus, errorThrown);
            $('#posts-container').html('<p style="text-align:center;" class="text-muted">Error: loading posts.</p>');
        }
    });   
}

function openFullScreen(imageSrc) {
    const modal = document.getElementById('image-modal');
    const modalImage = document.getElementById('modal-image');
    
    modalImage.src = imageSrc;
    
    modal.style.display = 'flex';
}

document.getElementById('close-modal').onclick = function() {
    const modal = document.getElementById('image-modal');
    modal.style.display = 'none'; // Hide the modal when close button is clicked
};

// Close the modal when clicking anywhere outside the image
window.onclick = function(event) {
    const modal = document.getElementById('image-modal');
    if (event.target === modal) {
        modal.style.display = 'none'; // Close if the background is clicked
    }
};

document.addEventListener('DOMContentLoaded', () => {
    MicroModal.init({
        disableScroll: true, // Disable scrolling while modal is open
        awaitCloseAnimation: true // Enable closing animations
    });
});

document.getElementById('submitReview').addEventListener('click', () => {
    console.log("Review submitted!");
    MicroModal.close('reviewModal'); 
});

$(document).ready(function () {
    loadpostDetails();

    setInterval(loadProgressBars(), 5000);
    loadUserFollowing();

    $(document).on('click', '.comment-btn', function () {
        const postID = $(this).data('post-id');
        const commentSection = $(`#comment-section-${postID}`); // Target the specific comment section
        const commentContainer = $(`#comments-container-${postID}`); // Target the specific comments container

        if (commentSection.length > 0 && commentContainer.length > 0) {
            // Toggle visibility of the comment section and comments container
            commentSection.toggle(); 
            commentContainer.toggle();
        } else {
            console.error(`No comment section or comments container found for post ID: ${postID}`);
        }
    });

    $(document).on('click', '#cancel-comment-btn', function () {
        $(this).closest('.comment-section').hide(); 
    
        const postID = $(this).closest('.comment-section').attr('id').split('-')[2]; 
        $(`#comments-container-${postID}`).hide();
    });
    
    $('#customer-review-btn').on('click', function () {
        const reviewContainer = $('.customer-feedback-container');
    
        if (reviewContainer.is(':visible')) {
            reviewContainer.hide(); 
            $('#customer-review-btn').html("load customer feedback");
        } else {
            reviewContainer.show(); 
            loadCustomerReviews(); 
        }
    });
    
    

});
 
function displayComments(postID) {
    if (!postID) {
        console.log("ERROR: Post ID is missing");
        return;
    }

    $.ajax({
        url: '../Business/services/loadComments.php', // Backend endpoint
        type: 'GET',
        data: { post_id: postID },
        dataType: 'json',
        success: function (response) {
            console.log('Raw response:', response); // Debugging

            if (response.error) {
                console.error('Error:', response.error);
                $(`#comments-container`).html('<p>Error loading comments.</p>');
                return;
            }

            // Extract comments from the response
            const comments = response.comments || [];
            let commentsHtml = '';

            if (comments.length > 0) {
                comments.forEach(comment => {
                    commentsHtml += `
                        <div class="comment-item chat-bubble ${comment.user === 'You' ? 'self' : 'other'}">
                            <div class="chat-header">
                                <strong><i class="fa-regular fa-circle-user"></i> ${comment.user}</strong>
                            </div>
                            <div class="chat-body">
                                <p>${comment.comment}</p>
                            </div>
                            <small class="text-muted chat-timestamp">
                                ${comment.timestamp ? new Date(comment.timestamp).toLocaleString() : ''}
                            </small>
                        </div>
                    `;
                });
                
            } else {
                commentsHtml = '<p>No comments yet. Be the first to comment!</p>';
            }

            // Update the comments-container
            $(`#comments-container-${postID}`).html(commentsHtml);
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.error('Error:', textStatus, errorThrown);
            $(`#comments-container`).html('<p>Error loading comments.</p>');
        }
    });
}

function closeModal(){
    $('.modal').hide();
}



// Function to submit a comment
function submitComment(postID) {
    console.log("Submitting comment for post ID: " + postID);

    // Validate postID
    if (!postID || isNaN(postID)) {
        console.error("Invalid Post ID.");
        return;
    }

    // Get the comment value for the specific post
    const comment = $(`textarea[name="comment-${postID}"]`).val().trim();
    const commentSection = $(`#comment-section-${postID}`);
    const commentContainer = $(`#comments-container-${postID}`);
    const errorContainer = $(`#comment-Error-${postID}`);

    // Check if the comment is empty
    if (!comment) {
        errorContainer.html("Comment cannot be empty!");
        return;
    }

    // Clear error message
    errorContainer.html("");

    // Check login status
    getLoggedInUser(function (isLoggedIn) {
        if (isLoggedIn === null) {
            console.error("Error occurred while checking the login status.");
            return;
        } else if (!isLoggedIn) {
            Swal.fire({
                title: "User not Found!",
                text: "Please login to add a comment.",
                icon: "warning"
            });
            return;
        } else {
            // Submit the comment via AJAX
            $.ajax({
                url: '../Business/services/submitComments.php',
                type: 'POST',
                data: { comment: comment, post_id: postID },
                dataType: 'json',
                beforeSend: function () {
                    // Optional: Disable submit button or show loader
                    $(`#comment-btn-${postID}`).prop("disabled", true).text("Submitting...");
                },
                success: function (response) {
                    if (response.error) {
                        errorContainer.html("Something went wrong. Please try again later.");
                        console.error("Error while submitting the comment:", response.error);
                    } else {
                        Swal.fire({
                            title: "Success!",
                            text: "Your comment was added successfully!",
                            icon: "success"
                        });

                        // Reload comments for the post
                        loadCommentsForPost(postID);

                        // Optionally hide containers if needed
                        commentContainer.hide();
                        commentSection.hide();

                        // Clear the textarea after submission
                        $(`textarea[name="comment-${postID}"]`).val("");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    errorContainer.html("An error occurred while submitting your comment. Please try again.");
                    console.error("AJAX Error:", textStatus, errorThrown);
                },
                complete: function () {
                    // Re-enable submit button or hide loader
                    $(`#comment-btn-${postID}`).prop("disabled", false).text("Submit");
                }
            });
        }
    });
}





function loadCommentsForPost(postID) {

    if (!postID) {
        console.log("ERROR: Post ID is missing");
        return;
    }

    $.ajax({
        url: '../Business/services/getComments.php',
        type: 'GET',
        data: { id: postID },
        dataType: 'json',
        success: function(response) {
            console.log('Raw response:', response);  // Log raw response
            if (response.error) {
                console.error(response.error);
                $(`#comment-count-${postID}`).html('?');
                return;
            }
            // Update the correct comment count for the specific post
            $(`#comment-count-${postID}`).html(response.comment_count);
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error('Error:', textStatus, errorThrown);
            $(`#comment-count-${postID}`).html('?');
        }
    });
}

function loadAllLikes(postID) {

    if (!postID) {
        console.log("ERROR: Post ID is missing");
        return;
    }

    $.ajax({
        url: '../Business/services/getLikes.php',
        type: 'GET',
        data: { id: postID },
        dataType: 'json',
        success: function(response) {
            console.log('Raw response:', response);  // Log raw response

            if (response.error) {
                console.error(response.error);
                $(`#Like-count-${postID}`).html('?');  // Show "?" if there's an error
                return;
            }

            // Assuming the response contains a like count:
            if (response.like_count !== undefined) {
                // Update the like count for the specific post
                $(`#Like-count-${postID}`).html(response.like_count);
            } else {
                $(`#Like-count-${postID}`).html('0');  // Default to 0 if no like count is found
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error('Error:', textStatus, errorThrown);
            $(`#Like-count-${postID}`).html('?');  // Show "?" on AJAX error
        }
    });
}
loadfollowers();
function loadfollowers() {
    const businessID = $('#business-container').data('business-id'); // Get the business ID from the DOM

    if (!businessID) {
        console.error("No business ID found!");
        return;
    }

    $.ajax({
        url: '../Business/services/getFollowers.php', // Adjust the path to your endpoint
        type: 'GET',
        data: { id: businessID },
        dataType: 'json',
        success: function (response) {
            if (response.error) {
                console.error('Error:', response.error);
            } else if (response.followersCount !== undefined) {
                // Update followers count in the UI
                $('#followers-count').html(response.followersCount + " Followers");
            } else {
                console.error('Unexpected response format:', response);
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.error('Error:', textStatus, errorThrown);
            console.error('An error occurred while loading followers. Please try again.');
        }
    });
}

function loadUserFollowing() {
    const businessID = $('#business-container').data('business-id'); 

    if (!businessID) {
        console.error("No business ID found!");
        return;
    }

    return $.ajax({
        url: '../Business/services/getuserFollowing.php', 
        type: 'GET',
        data: { id: businessID },
        dataType: 'json',
        success: function (response) {
            if (response.error) {
                console.error('Error:', response.error);
            } else if (response.status) {
                if (response.status === 'Following') { 
                    $('#followBtn').text('UnFollow'); 
                    return response.status;
                } else {
                    $('#followBtn').text('Follow'); 
                    return response.status;
                }
            } else {
                console.error('Unexpected response format:', response);
            }
        }, 
        error: function (jqXHR, textStatus, errorThrown) {
            console.error('Error:', textStatus, errorThrown);
            console.error('An error occurred while loading following status. Please try again.');
        }
    });
}

loadRatings();
function loadRatings() {
    const businessID = $('#business-container').data('business-id'); 

    if (!businessID) {
        console.error("No business ID found!");
        return;
    }


    $.ajax({
        url: '../Business/services/getRatings.php', 
        type: 'GET',
        data: { id: businessID },
        dataType: 'json',
        success: function (response) {
            if (response.error) {
                console.error('Error:', response.error);
            } else {
                const { totalReviews, averageRating } = response;

                // Generate stars based on the average rating
                const fullStars = Math.floor(averageRating); // Full stars
                const halfStar = averageRating % 1 >= 0.5; // Half star
                const emptyStars = 5 - fullStars - (halfStar ? 1 : 0); // Empty stars

                let starsHtml = '';

                // Add full stars
                for (let i = 0; i < fullStars; i++) {
                    starsHtml += '<i class="fas fa-star text-warning"></i>'; // Full star icon
                }

                // Add half star
                if (halfStar) {
                    starsHtml += '<i class="fas fa-star-half-alt text-warning"></i>'; // Half star icon
                }

                // Add empty stars
                for (let i = 0; i < emptyStars; i++) {
                    starsHtml += '<i class="far fa-star text-warning"></i>'; // Empty star icon
                }

                // Update the UI
                $('#rating-stars').html(starsHtml); // Update stars in this element
                $('#ratingstars').html(starsHtml); // Another stars display element
                $('#averageRatings').html(averageRating); // Show average rating
                $('#totalRatings').html(`${totalReviews} Reviews`); // Display total reviews
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.error('Error:', textStatus, errorThrown);
            console.error('An error occurred while loading ratings. Please try again.');
        }
    });
}

loadProgressBars();
function loadProgressBars() {
    const businessID = $('#business-container').data('business-id'); // Get the business ID from the DOM

    if (!businessID) {
        console.error("No business ID found!");
        return;
    }

    $.ajax({
        url: '../Business/services/loadProgressBars.php',
        type: 'GET',
        data: { id: businessID },
        dataType: 'json',
        success: function (response) {
            console.log("Response received from backend:", response);

            if (response && response.ratings) {
                const ratings = response.ratings; // Ratings data (e.g., {"5.0": "1", "4.0": "8", "3.0": "6", "2.0": "4"})
                const totalReviews = response.totalReviews || 0; // Total reviews

                console.log("Parsed ratings data:", ratings);
                console.log("Total reviews:", totalReviews);

                // Clear the progress bar container
                const container = $('#progress-bar-container');
                container.empty();

                // Create and append progress bars dynamically
                ['5.0', '4.0', '3.0', '2.0', '1.0'].forEach(rating => {
                    const count = parseInt(ratings[rating] || 0, 10); // Get count for this rating
                    const percentage = totalReviews > 0 ? (count / totalReviews) * 100 : 0; // Calculate percentage

                    console.log(`Rating: ${rating}, Count: ${count}, Percentage: ${percentage.toFixed(2)}%`);

                    const progressBarHTML = `
                        <div class="d-flex align-items-center my-2">
                            <span class="me-2">${rating}</span>
                            <i class="fas fa-star text-warning"></i>
                            <div class="progress flex-grow-1 mx-2" style="height: 8px;">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: ${percentage}%;"
                                     aria-valuenow="${percentage}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="ms-2 review-count">${count}</span>
                        </div>
                    `;

                    // Append to container
                    container.append(progressBarHTML);
                });
            } else {
                console.error("No ratings data found in response!");
                $('#progress-bar-container').html('<p>No ratings available.</p>'); // Display a fallback message
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.error('Error:', textStatus, errorThrown);
            $('#progress-bar-container').html('<p>An error occurred while loading ratings. Please try again.</p>'); // Error message
        }
    });
}


function loadCustomerReviews() {
    $('.customer-feedback-container').show();

    const businessID = $('#business-container').data('business-id');

    $('.customer-feedback-container').html(`
        <div class="spinner-border text-secondary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    `);

    if (!businessID) {
        console.error("Validation failed: Missing business ID.");
        return;
    }

    $.ajax({
        url: '../business/services/showReviews.php',
        method: 'GET',
        data: { id: businessID },
        success: function (response) {
            // Check if the response was successful
            if (response.success) {
                const reviews = response.reviews;

                // Build the reviews HTML dynamically
                let reviewsHtml = `
                    <div class="bg-white p-4 rounded">
                        <h5>Recent Feedbacks</h5>
                `;

                if (reviews.length > 0) {
                    reviews.forEach(review => {
                        // Append each review dynamically
                        reviewsHtml += `
                            <div class="d-flex align-items-center mb-3 customer-feedback">
                                <img src="${review.user_avatar || 'https://i.pinimg.com/736x/6c/e8/03/6ce803207a35f51f4e2dd063fb9a9072.jpg'}" class="rounded-circle img-small" alt="User Avatar">
                                <div class="feedback-content">
                                    <h5>${review.user_name}</h5>
                                    <p>Rating: <strong>${review.user_rating}</strong></p>
                                    <p>${review.user_review}</p>
                                </div>
                            </div>
                        `;
                    });
                } else {
                    reviewsHtml += '<p>No reviews available for this business.</p>';
                }

                reviewsHtml += '</div>';

                $('.customer-feedback-container').html(reviewsHtml);
                $('#customer-review-btn').html("close");

            } else {
                $('.customer-feedback-container').html('<p class="text-danger">Error fetching reviews: ' + response.message + '</p>');
            }
        },
        error: function (xhr, status, error) {
            console.error('Error fetching Reviews:', error);
            $('.customer-feedback-container').html('<p class="text-danger">Failed to load reviews. Please try again later.</p>');
        }
    });
}


function submitFollowing() {
    const businessID = $('#business-container').data('business-id'); 

    if (!businessID) {
        console.error("No business ID found!");
        return;
    }

    getLoggedInUser(function (isLoggedIn) {
        if (isLoggedIn === null) {
            console.log("Error occurred while checking the login status.");
            return;
        } else if (!isLoggedIn) {
            Swal.fire({
                title: "User not Found !",
                text: "please login...",
                icon: "warning"
              });              
            return; 
        } else {

            loadUserFollowing().then((status) => {
                if (status === "Following") {
                    alert("You are already following this page.");
                    return;
                }

                $('#followBtn').html(
                    '<div class="spinner-border text-light" role="status" style="width: 1.5rem; height: 1.5rem;">' +
                    '<span class="visually-hidden">Loading...</span>' +
                    '</div>'
                );

                $.ajax({
                    url: '../Business/services/submitFollowing.php',
                    method: 'POST',
                    data: { id: businessID },
                    dataType: 'json',
                    success: function (response) {
                        console.log('AJAX request successful. Response:', response);

                        if (response.success) {
                            if (response.message.includes('Followed')) {
                                $('#followBtn').text('Unfollow');
                            } else {
                                $('#followBtn').text('Follow');
                            }
                            $('#followerCount').text(response.followerCount + " Followers");
                        } else {
                            console.error('Error: ' + response.message);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                        console.error('An error occurred. Please try again.');
                    }
                });

                const followMessage = "You have a new follower!";
                $.ajax({
                    url: '../notifications/target.php',
                    type: 'POST',
                    data: { id: businessID, message: followMessage },
                    success: function (response) {
                        console.log('Notification sent:', response);
                    },
                    error: function (xhr, status, error) {
                        console.error('Error sending notification:', error);
                    }
                });
            });
        }
    });
}


function getLoggedInUser(callback) {
    $.ajax({
        url: '../Business/services/getLogginUser.php',
        type: 'GET',
        success: function (response) {
            if (response.includes('false')) {
                callback(false); 
            } else {
                callback(true); 
            }
        },
        error: function (xhr, status, error) {
            console.error("An error occurred while getting data. Please try again later...");
            callback(null); 
        }
    });
}

$(document).ready(function () {
    const reviewModal = new bootstrap.Modal(document.getElementById('reviewModal'));

    const businessID = $('#business-container').data('business-id');

    if (!businessID) {
        console.error("No business ID found!");
        return;
    }

    $('#reviewBtn').on('click', function () {
        reviewModal.show();
    });

    let selectedRating = 0;
    const starContainer = $('#starRating');

    for (let i = 1; i <= 5; i++) {
        starContainer.append(`<i class="fa fa-star" data-value="${i}"></i>`);
    }

    starContainer.on('mouseenter', 'i', function () {
        const value = $(this).data('value');
        $('#starRating i').each(function () {
            $(this).toggleClass('selected', $(this).data('value') <= value);
        });
    });

    starContainer.on('mouseleave', function () {
        $('#starRating i').each(function () {
            $(this).toggleClass('selected', $(this).data('value') <= selectedRating);
        });
    });

    starContainer.on('click', 'i', function () {
        selectedRating = $(this).data('value');
        console.log('Selected Rating:', selectedRating);
    });

    $('#submitReview').on('click', function () {
        const description = $('#reviewDescription').val();

        if (!selectedRating || !description.trim()) {
            Swal.fire({
                title: "Incomplete Review",
                text: "Please provide both a rating and a description!",
                icon: "warning",
            });
            return;
        }

        getLoggedInUser(function (isLoggedIn) {
            if (isLoggedIn === null) {
                console.error("Error occurred while checking login status.");
                Swal.fire({
                    title: "Error",
                    text: "An unexpected error occurred. Please try again.",
                    icon: "error",
                });
                return;
            }

            if (!isLoggedIn) {
                Swal.fire({
                    title: "Please Login",
                    text: "You need to log in to submit a review.",
                    icon: "warning",
                });
                return;
            }

            console.log('Submitting Review:', {
                rating: selectedRating,
                description: description,
            });

            $.ajax({
                url: '../Business/services/submitRating.php', 
                method: 'POST',
                data: {
                    id: businessID,
                    rating: selectedRating,
                    description: description,
                },
                success: function (response) {
                    try {
                        const jsonResponse = JSON.parse(response);

                        if (jsonResponse.success) {
                            Swal.fire({
                                title: "Review Submitted",
                                text: jsonResponse.message,
                                icon: "success",
                            });
                        } else {
                            Swal.fire({
                                title: "Submission Error",
                                text: jsonResponse.message,
                                icon: "error",
                            });
                        }

                        reviewModal.hide();
                    } catch (error) {
                        console.error('Error parsing response:', error);
                        Swal.fire({
                            title: "Unexpected Error",
                            text: "An error occurred. Please try again.",
                            icon: "error",
                        });
                    }
                },
                error: function (error) {
                    console.error('Error submitting review:', error);
                    Swal.fire({
                        title: "Network Error",
                        text: "Unable to submit your review. Please try again later.",
                        icon: "error",
                    });
                },
            });
        });
    });
});

  function deletePost(ID) {
    var postId = ID;

    if (postId <= 0) {
        console.error("No valid ID found for this post.");
        return;
    }

    var confirmation = confirm("Are you sure you want to delete this post?");
    if (!confirmation) {
        console.log("Deletion canceled by the user.");
        return;
    }

    console.log("ID found and executing deletion...");

    $.ajax({
        url: '../Business/services/deletepost.php',
        method: 'POST',
        data: { id: postId },
        success: function (response) {
            alert("Post deleted successfully! Reloading the section...");
        },
        error: function (error) {
            console.error('Error deleting the post:');
        },
    });
}


function initializeProfileSidebar() {
    document.getElementById("profileSidebar").style.display = 'none';
    document.getElementById("profileSidebar").classList.add("open");
    document.getElementById("profileSidebar").style.display = 'block';
}

document.getElementById("closeProfileSidebar").onclick = function() {
    document.getElementById("profileSidebar").classList.remove("open");
    document.getElementById("profileSidebar").style.display = 'none';
}

document.getElementById("profileEditForm").onsubmit = function(event) {
    event.preventDefault(); 
    Swal.fire({
        title: "Good job!",
        text: "Post updated successfully!",
        icon: "success"
      });
}

function submitEditedData() {
    let form = document.getElementById('profileEditForm');
    let formData = new FormData(form);

    const businessID = $('#business-container').data('business-id');


    let fileInput = document.getElementById('profilePic');
    console.log('Selected File:', fileInput.files[0]); 
    console.log('Business ID:', businessID);


    formData.append('businessID', businessID);

    $('#profileEditForm').hide();
    $('#formSpinner').show();

    $.ajax({
        url: '../Business/services/submitEditedData.php',  
        type: 'POST',
        data: formData,
        processData: false,  
        contentType: false,  
        success: function (response) {
            $('#formSpinner').hide();
            $('#profileEditForm').show();

            try {
                let jsonResponse = JSON.parse(response);

                if (jsonResponse.success) {
                    Swal.fire({
                        title: "Good job!",
                        text: "Saved successfully! Check back later for updates.!",
                        icon: "success"
                      });
                } else {
                    console.error('Server Error:', jsonResponse);
                }
            } catch (e) {
                console.error('Parsing Error:', e);
                console.log('Raw Response:', response);
                Swal.fire({
                    title: "Good job!",
                    text: "Saved successfully! Check back later for updates.!",
                    icon: "success"
                  });
            }
        },
        error: function (xhr, status, error) {
            $('#formSpinner').hide();
            $('#profileEditForm').show();

            console.error('AJAX Error:', status, error, xhr.responseText);
            // console.error('An error occurred while submitting the form. Please try again.');
        }
    });
}

document.getElementById("post-close-btn").addEventListener("click", function () {
    const modal = new bootstrap.Modal(document.getElementById("postModal"));
    modal.hide();
});

function savePost() {
    $('#returnMessage').html("loading...").css('color', 'orange');

    const description = $('#post-description').val();
    const businessID = $('#business-container').data('business-id');

    if (!description || !businessID) {
        $('#returnMessage').html("Please provide both a description and a business ID!");
        return;
    }
   
    const imageFile = $('#imageUpload')[0].files[0];

    const formData = new FormData();
    formData.append('post-description', description);
    formData.append('id', businessID); 
    if (imageFile) formData.append('post-images', imageFile);

    for (const [key, value] of formData.entries()) {
        console.log(`${key}: ${value}`);
    }

    $.ajax({
        url: '../Business/services/submitPost.php',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        beforeSend: function () {
            console.log("Sending AJAX request...");
        },
        success: function (response) {
            console.log("AJAX Response:", response);
            if (response.success) {
                Swal.fire({
                    title: "Good job!",
                    text: "Saved successfully! Check back later for updates.!",
                    icon: "success"
                  });
            } else {
                footer
                Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Failed to save post:!",
                });
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", error, xhr.responseText);
        }
    });
}

function showComponents() {
    const businessID = $('#business-container').data('business-id');

    if (!businessID) {
        console.error("Validation failed: Missing description or business ID.");
        return;
    }

    $.ajax({
        url: '../Business/services/getComponents.php',
        method: 'GET',
        data: { id: businessID },
        success: function (response) {
            console.log('Response:', response);

            if (response.success) {
                $('#uploadPost').show();
                $('#editProfileBtn').show();
                document.getElementById('delete-btn-container').style.display = 'block';
                
            } else {
                document.getElementById('delete-btn-container').style.display = 'none';
                $('#uploadPost').hide();
                $('#editProfileBtn').hide();
            }
        },
        error: function (xhr, status, error) {
            console.error("Error fetching components:", error);
        }
    });
}

showComponents();
showHideDeleteButton();

function showHideDeleteButton() {
    const businessID = $('#business-container').data('business-id');

    if (!businessID) {
        console.error("Validation failed: Missing business ID.");
        return;
    }

    $.ajax({
        url: '../Business/services/getComponents.php',
        method: 'GET',
        data: { id: businessID },
        success: function (response) {
            console.log('Response:', response);

            if (response.success) {
                if (response.message) {
                    const postButton = $('.delete-btn');
                    postButton.show();  
                }else{
                    const postButton = $('.delete-btn');
                    postButton.hide();
                }
            } else {
                console.error("Failed to fetch business or no matching business found.");
            }
        },
        error: function (xhr, status, error) {
            console.error("Error fetching components:", error);
        }
    });
}

function submitLikes(postID) {

getLoggedInUser(function (isLoggedIn) {
    if (isLoggedIn === null) {
        console.log("Error occurred while checking the login status.");
        return;
    } else if (!isLoggedIn) {
        Swal.fire({
            title: "User not Found!",
            text: "Please Login to Like a Posting.",
            icon: "warning"
            });              
        return; 
    } else {

    $.ajax({
        url: '../Business/services/submitLikes.php',
        type: 'POST',
        data: { post_id: postID },
        dataType: 'json',
        success: function (response) {
            if (response.error) {
                console.error('Error: ' + response.error);
            } else {
                 $(`#Like-count-${postID}`).html(response.totalLikes);
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.error('Error:', textStatus, errorThrown);
            console.error('An error occurred while submitting your like. Please try again.');
        }
    });
    }})
    
}