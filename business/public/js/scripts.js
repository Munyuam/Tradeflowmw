$(document).ready(function() {
    loadpostDetails();
    loadRelatedPosts();
    loadfollowers();
    loadRatings();
    loadProgressBars();
    loadUserFollowing();
    showComponents();
    checkBusinessOwnership() ;
    showHideDeleteButton();


    // Set intervals
    setInterval(loadProgressBars, 5000);

    // Event listeners
    $(document).on('click', '.comment-btn', handleCommentToggle);
    $(document).on('click', '#cancel-comment-btn', handleCancelComment);
    $('#customer-review-btn').on('click', toggleCustomerReviews);
    $('#followBtn').on('click', submitFollowing);
    $('#reviewBtn').on('click', initReviewModal);
    $('#submitReview').on('click', submitReview);
});


// Load and display posts
function loadpostDetails() {
    const businessID = $('#business-container').data('business-id');
    if (!businessID) return console.error("No business ID!");

    $('.spinner-border').show();
    $.ajax({
        url: '../business/services/getpostDetails.php',
        type: 'GET',
        data: { id: businessID },
        dataType: 'json',
        success: function(response) {
            $('.spinner-border').hide();
            if (response.error) return handlePostError(response.error);
            if (response.posts?.length > 0) renderPosts(response.posts);
            else showNoPostsMessage();
        },
        error: function(xhr, status, error) {
            $('.spinner-border').hide();
            console.error("AJAX Error:", status, error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load posts. Please try again later.'
            });
        }
    });
}


function loadCommentsForPost(postID) {
    $.ajax({
        url: '../Business/services/getComments.php',
        type: 'GET',
        data: { id: postID },
        dataType: 'json',
        success: function(response) {
            if (response.error) return console.error(response.error);
            $(`#comment-count-${postID}`).html(response.comment_count || '0');
        },
        error: handleAjaxError
    });
}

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
function submitComment(postID) {
    const comment = $(`textarea[name="comment-${postID}"]`).val().trim();
    if (!comment) return showError(`comment-Error-${postID}`, "Comment cannot be empty!");

    getLoggedInUser(isLoggedIn => {
        if (!isLoggedIn) return showLoginWarning();
        
        $.ajax({
            url: '../Business/services/submitComments.php',
            type: 'POST',
            data: { comment, post_id: postID },
            success: function(response) {
                if (response.error) throw response.error;
                Swal.fire("Success!", "Comment added!", "success");
                resetCommentUI(postID);
            },
            error: handleAjaxError
        });
    });
}
const businessID = $('#business-container').data('business-id'); 

    function loadRelatedPosts() {
    $.ajax({
        url: '../business/services/getRelatedPost.php',
        method: 'GET',
        data: { businessID: businessID },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.images.length) {
                const relatedPostSection = $('.related-post');
                const lgPost = relatedPostSection.find('.lg-post');
                const smPost = relatedPostSection.find('.sm-post');
                
                // Clear existing content
                smPost.empty();
                
                // Set the first image as the large featured image
                if (response.images[0]) {
                    lgPost.find('img').attr({
                        'src': `./business/${response.images[0]}`,
                        'alt': 'Featured business post'
                    });
                }
                
                // Add all images as thumbnails
                response.images.forEach(function(imgSrc, index) {
                    smPost.append(`
                        <div class="post${index+1}">
                            <img src="./business/${imgSrc}" alt="Business post ${index+1}">
                        </div>
                    `);
                });
                
                // Initialize the slider functionality
                initImageSlider();
            } else {
                $('.related-post').html('<p>No related images found.</p>');
            }
        },
        error: function() {
            $('.related-post').html('<p>Error loading images.</p>');
        }
    });
}

function initImageSlider() {
    const smPost = document.querySelector('.sm-post');
    const prevBtn = document.querySelector('.prev');
    const nextBtn = document.querySelector('.next');
    const lgPostImg = document.querySelector('.lg-post img');
    const scrollAmount = 220;
    
    // Slider navigation
    prevBtn.addEventListener('click', function() {
        smPost.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
    });
    
    nextBtn.addEventListener('click', function() {
        smPost.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    });
    
    const smallImages = document.querySelectorAll('.sm-post img');
    smallImages.forEach(img => {
        img.addEventListener('click', function() {
            lgPostImg.src = this.src;
            lgPostImg.alt = this.alt;
            
            smallImages.forEach(i => i.parentElement.classList.remove('active'));
            this.parentElement.classList.add('active');
        });
    });
    
    function checkScroll() {
        prevBtn.style.display = smPost.scrollLeft <= 0 ? 'none' : 'block';
        nextBtn.style.display = smPost.scrollLeft + smPost.clientWidth >= smPost.scrollWidth ? 'none' : 'block';
    }
    
    smPost.addEventListener('scroll', checkScroll);
    checkScroll();
}


function submitFollowing() {
    const businessID = $('#business-container').data('business-id');
    if (!businessID) return;

    getLoggedInUser(isLoggedIn => {
        if (!isLoggedIn) return showLoginWarning();

        $('#followBtn').html(loadingSpinner());
        $.ajax({
            url: '../Business/services/submitFollowing.php',
            method: 'POST',
            data: { id: businessID },
            success: function(response) {
                if (response.success) {
                    updateFollowUI(response.message.includes('Followed'));
                    notifyNewFollower(businessID);
                }
            },
            error: handleAjaxError
        });
    });
}

checkBusinessOwnership()
let isOwner = false;

function checkBusinessOwnership() {
    const businessID = $('#business-container').data('business-id');
    if (!businessID) return; // Exit if no business ID

    $.ajax({
        url: '../business/services/getOwner.php',
        method: 'GET',
        data: { business_id: businessID },
        dataType: 'json',
        success: function(response) {
            if (response.isOwner === true) {
                isOwner = true;
                $('#owner-controls').show();
            } else {
                isOwner = false;
                $('#owner-controls').hide();
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error("Error checking ownership:", textStatus, errorThrown);
            isOwner = false;
            $('#owner-controls').hide();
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
                $('#averageRatings').html(averageRating);
                $('#totalRatings').html(`${totalReviews} Reviews`); 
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
    const businessID = $('#business-container').data('business-id'); 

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
                const ratings = response.ratings; 
                const totalReviews = response.totalReviews || 0; 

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
        url: '../business/services/getReviews.php',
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

                // Update the feedback container with the reviews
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


function updateFollowUI(isFollowing) {
    $('#followBtn').text(isFollowing ? 'Unfollow' : 'Follow');
    $('#followerCount').text(response.followerCount + " Followers");
}

function submitLikes(postID) {
    getLoggedInUser(isLoggedIn => {
        if (!isLoggedIn) return showLoginWarning("Like a Post");
        
        $.ajax({
            url: '../Business/services/submitLikes.php',
            type: 'POST',
            data: { post_id: postID },
            success: function(response) {
                if (response.error) throw response.error;
                $(`#Like-count-${postID}`).html(response.totalLikes);
            },
            error: handleAjaxError
        });
    });
}
function register(){
   window.location.href ='../register/';
}

// Image Modal
function openFullScreen(imageSrc) {
    $('#modal-image').attr('src', imageSrc);
    $('#image-modal').css('display', 'flex');
}

// Review Modal
function initReviewModal() {
    const modal = new bootstrap.Modal('#reviewModal');
    modal.show();
    setupStarRating();
}


function renderSliders(posts) {
const postContainer = document.querySelector('#slider-container-contained');
if (!posts || posts.length === 0) return;

// Sort posts by ID (assuming higher ID is more recent)
posts.sort((a, b) => b.ID - a.ID);

// Use the most recent post's images for the main slider
const latestPost = posts[0];
let allImages = latestPost.images || [];
let allDescriptions = latestPost.descriptions || [];

// Add images from other posts to thumbnails (excluding the latest)
for (let i = 1; i < posts.length; i++) {
if (posts[i].images) {
    allImages = allImages.concat(posts[i].images);
    if (posts[i].descriptions) {
        allDescriptions = allDescriptions.concat(posts[i].descriptions);
    }
}
}

// Generate slider HTML with the latest post's image as active
const sliderHTML = `
<div class="slider-container">
    <div class="row">
        <div class="col-12">
            <div class="main-image">
                <div class="image-description">
                    ${allDescriptions[0] || 'No description available'}
                </div>
                <div class="zoom-icon"></div>
                ${allImages.map((img, index) => `
                    <img src="../Business/uploaded_img/${img}" alt="Post Image ${index + 1}" ${index === 0 ? 'class="active"' : ''}>
                `).join('') || '<img src="../Business/uploaded_img/default.jpg" alt="Default Image" class="active">'}
                <button class="nav-arrow prev">←</button>
                <button class="nav-arrow next">→</button>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="thumbnails">
                ${allImages.map((img, index) => `
                    <div class="thumbnail ${index === 0 ? 'active' : ''}">
                        <img src="../Business/uploaded_img/${img}" alt="Thumbnail ${index + 1}">
                    </div>
                `).join('') || '<div class="thumbnail active"><img src="../Business/uploaded_img/default.jpg" alt="Default Thumbnail"></div>'}
            </div>
        </div>
    </div>
</div>
`;

postContainer.innerHTML = sliderHTML;
initializeSlider();
}
// scrollbars
const scrollAmount = 220; 
$('.scroll-btn.left').click(function () {
    $('.slider-container').animate({ scrollLeft: '-=' + scrollAmount }, 300);
});

$('.scroll-btn.right').click(function () {
    $('.slider-container').animate({ scrollLeft: '+=' + scrollAmount }, 300);
});
// =============================================

// posts.php scripts
document.addEventListener('DOMContentLoaded', function() {
    const viewButtons = document.querySelectorAll('.view-btn');
    const previewModal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
    
    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('previewModalImage').src = this.dataset.image;
            
            document.getElementById('previewModalDescription').textContent = this.dataset.description;
            
            const dateElement = this.closest('.gallery-item').querySelector('.post-date');
            document.getElementById('previewModalDate').innerHTML = dateElement.innerHTML;
            
            previewModal.show();
        });
    });
    
    // Sort gallery function
    window.sortGallery = function(sortType) {
        const galleryGrid = document.getElementById('galleryGrid');
        const items = Array.from(galleryGrid.querySelectorAll('.gallery-item'));
        
        items.sort((a, b) => {
            const dateA = parseInt(a.dataset.date);
            const dateB = parseInt(b.dataset.date);
            
            return sortType === 'newest' ? dateB - dateA : dateA - dateB;
        });
        
        galleryGrid.innerHTML = '';
        items.forEach(item => galleryGrid.appendChild(item));
    };
});

// ===============================
