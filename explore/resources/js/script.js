
function toggleMobileMenu() {
    const menu = document.getElementById("mobileDropdownMenu");
    const threeDotsMenu = document.querySelector(".three-dots-menu");
    
    menu.classList.toggle("show");
    
    threeDotsMenu.classList.toggle("active");
}

function toggleProfileDropdown() {
    const profileMenu = document.getElementById("profileDropdownContent");
    profileMenu.classList.toggle("show");
}

function toggleProfileDropdownB() {
    const profileMenu = document.getElementById("profileDropdownContentB");
    profileMenu.classList.toggle("show");
}

function initializePage() {
    getLocation(); 
}

function getLocation() {
    const loadingSpinner = document.getElementById('loading-spinner'); 
    const businessListContainer = document.getElementById('business-list');
    loadingSpinner.style.display = 'block';
    businessListContainer.innerHTML = ''; 
    const categoryLabel = $('.business-category-container');
    categoryLabel.hide();

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition, function(error) {
            fetchFallBackBusinesses();
        });
    } else {
        alert("Geolocation is not supported by this browser.");
        fetchFallBackBusinesses();
    }
}

function showPosition(position) {
    const latitude = position.coords.latitude;
    const longitude = position.coords.longitude;

    if (latitude && longitude) {
        document.getElementById("latitude").value = latitude;
        document.getElementById("longitude").value = longitude;

        fetchCityFromCoordinates(latitude, longitude);
        fetchNearbyBusinesses(latitude, longitude);
    } else {
        fetchFallBackBusinesses();
    }
}

function showError(error) {
    console.error("Error occurred while fetching geolocation:", error);
    switch (error.code) {
        case error.PERMISSION_DENIED:
            break;
        case error.POSITION_UNAVAILABLE:
            alert("Location information is unavailable.");
            break;
        case error.TIMEOUT:
            alert("The request to get user location timed out.");
            break;
        case error.UNKNOWN_ERROR:
            alert("An unknown error occurred.");
            fetchFallBackBusinesses();
            break;
    }
}

function fetchCityFromCoordinates(latitude, longitude) {
    const apiKey = 'vO6_5j8dJCfvz4EowQuBNKZXiBPoCmdWm8Vm-Oe5tb0'; 
    const url = `https://revgeocode.search.hereapi.com/v1/revgeocode?at=${latitude},${longitude}&apiKey=${apiKey}`;

    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data && data.items && data.items.length > 0) {
                const address = data.items[0].address;

                // Try to get the city, fallback to "Unknown location" if not available
                const city = address.city || address.town || address.village || "Unknown location";

                // Use district, if available, otherwise fallback to suburb or state
                const locationDetail = address.district || address.suburb || address.state || "Unknown area";

                console.log(`Location: ${city}, ${locationDetail}`);

                // Update the business-title and business-list elements
                const businessTitleElement = document.querySelector('.business-title');
                if (businessTitleElement) {
                    businessTitleElement.textContent = `Latest Businesses Near ${city}, ${locationDetail}`;
                }

                // Updating the content of elements with class 'business-title'
                const businessTitleClass = document.getElementsByClassName('business-title');
                if (businessTitleClass.length > 0) {
                    businessTitleClass[0].innerHTML = `<h5 class ="business-title-head">Latest Businesses Near ${city}, ${locationDetail}</h5>`;
                }

            } else {
                console.error("Location data not found.");
            }
            document.getElementById('loading-spinner').style.display = 'none';
        })
        .catch(error => {
            console.error("Error fetching location data:", error);
            document.getElementById('loading-spinner').style.display = 'none';
        });
}


function fetchNearbyBusinesses(latitude, longitude) {
    const loadingSpinner = $('#loading-spinner');
    const businessListContainer = $('#business-list');
    
    if (latitude === undefined || longitude === undefined) {
        console.error("Error[320]:error found!");
        return;
    }

    $.ajax({
        url: 'services/getBusinesses.php',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ latitude, longitude }),
        dataType: 'json',
        beforeSend: function() {
            loadingSpinner.show();
        },
        success: function(data) {
            console.log("Data fetched from server:", data);
            if (data.error) {
                fetchFallBackBusinesses();
            } else {
                displayBusinesses(data);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching businesses:', error);
            businessListContainer.html('<p>Failed to load businesses. Please try again later.</p>');
        },
        complete: function() {
            loadingSpinner.hide();
        }
    });
}

document.addEventListener("DOMContentLoaded", initializePage);

 function displayBusinesses(businesses) {
    const loadingSpinner = document.getElementById('loading-spinner'); // Update to the actual spinner ID
    const businessListContainer = document.getElementById('business-list');

    if (!loadingSpinner || !businessListContainer) {
        return;
    }
    
    const categoryLabel = $('.business-category-container');
    categoryLabel.show();
    loadingSpinner.style.display = 'block';
    businessListContainer.innerHTML = ''; 

    setTimeout(() => {
        if (Array.isArray(businesses)) {
            if (businesses.length === 0) {
                console.log("No businesses found within 15 km of your location.");
                businessListContainer.innerHTML = '<p>No businesses found within 15 km of your location.</p>';
                loadingSpinner.style.display = 'none'; 
                return;
            }

            const businessCards = `
                <section class="business-container" aria-labelledby="business-section">
                    <h6 id="business-section" class="business-title text-muted business-title-head">Latest Business Near <span class="location-address" id="location-address"></span></h6>
                    <div class="business-grid" role="list">
                        ${businesses.map(business => `
                            <article class="business-card" role="listitem" aria-label="Business profile for ${business.name}" data-category="${business.category || 'Uncategorized'}"> 
                                <div class="profile-img" aria-hidden="true">
                                    <img src="https://img.icons8.com/?size=100&id=8NoYP9CZ6dxT&format=png&color=000000" 
                                        alt="Logo" 
                                        style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <div class="business-info">
                                    <h3 style="text-transform:capitalize;">${business.businessname} <i class="fa-solid fa-circle-check" style="color: green;"></i></h3>
                                    <p style="text-transform:capitalize; color:#133340;"><i class="fas fa-tags"></i> ${business.businesscategory || 'No category found.'}</p>
                                    <p  class="business-description"><i class="fas fa-info-circle"></i> ${business.businessdescription || 'No category available'}</p>

                                    <p id="business-rating-${business.ID}" style="color:#F2C849;"></p>                             
                                    <div class="rating" aria-label="Rated ${business.rating} stars out of 5, located ${Number(business.distance).toFixed(1)} km away">
                                        <h5 class="distance text-muted"  style="text-transform:capitalize; font-size:15px;"><i class="fa-solid fa-shoe-prints"></i> ${Number(business.distance).toFixed(1)} km away</h5>
                                    </div>

                                 <div class="action-buttons">
                                        <button class="explore-btn" aria-label="Explore this business" data-id='${business.ID}'>
                                              <a href ="../business?id=${business.ID}">🔎 Explore</a>
                                        </button>
                                 </div>
                            </article>
                        `).join('')}
                    </div>
                </section>
            `;
            businessListContainer.innerHTML = businessCards;

            businesses.forEach(business => {
                businessRatingsCards(business.ID);
            });

        } else {
            businessListContainer.innerHTML = '<p>giiiFailed to load businesses. Please try again later.</p>';
        }
        loadingSpinner.style.display = 'none';
    }, 1000);
}

window.onload = function() {
    initializePage();
};

function fetchFallBackBusinesses() {
    const $loadingSpinner = $('#loading-spinner');
    const $businessListContainer = $('#business-list');

    $.ajax({
        url: 'services/getFallBackBusinesses.php',
        type: 'GET',
        dataType: 'json',
        beforeSend:function (){
                $loadingSpinner.show();
        },
        success: function(data) {
            console.log("Data fetched from server:", data);
            if (data.error) {
                console.error("Server error:", data.error);
                $businessListContainer.html(`<p>${data.error}</p>`);
            } else {
                displayFallbackBusinesses(data.data);
            }
        },
        error: function(xhr, status, error) {
            $businessListContainer.html('<p>Error[303]: Failed to load businesses. Please try again later.</p>');
        },
        complete: function() {
            $loadingSpinner.hide();
        }
    });
}

function displayFallbackBusinesses(businesses) {
    const loadingSpinner = document.getElementById('loading-spinner');
    const businessListContainer = document.getElementById('business-list');
    businessListContainer.innerHTML = '<p>Loading default-businesses.</p>';


    if (!businessListContainer) {
        console.error('error[320]: error found!');
        return;
    }

    const featureContainer=$('.feature-box');
    const categoryLabel = $('.business-category-container');
    categoryLabel.show();
    featureContainer.show();
    loadingSpinner.style.display = 'block';
    businessListContainer.innerHTML = ''; 

    setTimeout(() => {
        if (Array.isArray(businesses)) {
            if (businesses.length === 0) {
                businessListContainer.innerHTML = '<p>No businesses available at this time.</p>';
                loadingSpinner.style.display = 'none';
                return;
            }

            const businessCards = `
                    <section class="business-container" aria-labelledby="business-section">
                        <div class="business-grid" role="list">
                            ${businesses.map(business => `
                                <article class="business-card" role="listitem" aria-label="Business profile for ${business.name}" data-category="${business.category || 'Uncategorized'}">
                                    <div class="profile-img" aria-hidden="true">
                                        <img src="https://img.icons8.com/?size=100&id=8NoYP9CZ6dxT&format=png&color=000000"
                                            alt="Logo" class="profile-img" 
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <div class="business-info">
                                        <h3 style="text-transform:capitalize;"> ${business.businessname} <i class="fa-solid fa-circle-check" style="color: green;"></i></h3>
                                        <p style="text-transform:capitalize; color:#133340;"><i class="fas fa-tags"></i> ${business.businesscategory || 'No category available'}</p>
                                        <p  class="business-description"><i class="fas fa-info-circle"></i> ${business.businessdescription|| 'No description available'}</p>
                                        <p id="business-rating-${business.businessID}" style="color:#F2C849;"></p>   
                                    </div>
                                    <div class="action-buttons">
                                        <button class="explore-btn" aria-label="Explore this business" data-id="${business.ID}">
                                            <a href ="../business?id=${business.ID}">🔎 Explore</a>
                                        </button>
                                    </div>
                                </article>
                            `).join('')}
                        </div>
                    </section>
                `;

               
            businessListContainer.innerHTML = businessCards;


            businesses.forEach(business => {
                businessRatingsCards(business.id);
            });

        } else {
            console.error('Expected an array of businesses but got:', businesses);
            businessListContainer.innerHTML = '<p>Failed to load businesses. Please try again later.</p>';
        }

        loadingSpinner.style.display = 'none';
    }, 1000);
}
document.addEventListener("DOMContentLoaded", initializePage);
window.onload = function() {
    initializePage();
};


function businessRatingsCards(rawID) {
    $.ajax({
        url: 'business/get-rating.php',
        type: 'GET',
        data: { id: cleanID }, 
        dataType: 'json',
        success: function (response) {
            if (response.error) {
                console.error('Error: something happened while loading responses..');
            } else {
                
                const { totalReviews, averageRating } = response;
                console.log(`Total Reviews: ${totalReviews}, Average Rating: ${averageRating}`);
                // Generate stars based on the average rating
                const fullStars = Math.floor(averageRating); // Full stars
                const halfStar = averageRating % 1 >= 0.5; // Half star
                const emptyStars = 5 - fullStars - (halfStar ? 1 : 0); // Empty stars

                let starsHtml = '';

                // Add full stars
                for (let i = 0; i < fullStars; i++) {
                    starsHtml += '<i class="fas fa-star"></i>'; // Full star icon
                }

                // Add half star
                if (halfStar) {
                    starsHtml += '<i class="fas fa-star-half-alt"></i>'; // Half star icon
                }

                // Add empty stars
                for (let i = 0; i < emptyStars; i++) {
                    starsHtml += '<i class="far fa-star empty-star"></i>'; // Empty star icon
                }

                // Update the specific business or service rating paragraph
                $(`#business-rating-${rawID}`).html(`
                    ${starsHtml} 
                `);
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.error('An error occurred while loading ratings. Please try again.');
        }
    });
}

function subscribeToNewsletter() {
    var email = $('#emailInput').val(); 

    if (email === "") {
        $('#server-message-error').html('invalid email entered');
        return; 
    }

    $.ajax({
        url: '../management/newsletter/subcriberHandler.php',  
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
            console.error('An error occurred while subscribing. Please try again.');
        }
    });
}

$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip();    
});

loadProfileData();

function register(){
   window.location.href ='../register/';
}

function openFullScreen(image) 
{
const fullScreenImage = document.getElementById('fullScreenImage');
fullScreenImage.src = image.src;
$('#fullScreenModal').modal('show');
}


$.ajax({
url: 'services/getFirstLetter.php',  
method: 'POST', 
dataType: 'json', 
contentType: 'application/json', 
data: JSON.stringify({ request: "getFirstLetter" }), 
success: function(response) {
$('#firstLetter').text(response.firstLetter);
},
error: function(xhr, status, error) {
    console.error("Error: " + error); 
}
});


function logOut() {
    if (confirm("Are you sure you want to log out?")) {
        $.ajax({
            url: 'services/logout.php',  
            type: 'POST',
            success: function(response) {
                window.location.href = '../auth'; 
            },
            error: function(xhr, status, error) {
                alert('Failed to logout: ' + error);
            }
        });
    }
}
function refreshPage() {
    window.location.href = '../explore/'; 
}

function checkSessionStatus() {
    $.ajax({
        url: 'services/session_start.php', 
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.expired) {
                alert("Your session has expired. You will be redirected to the login page.");
                window.location.href = '../auth'; 
            }
        },
        error: function(xhr, status, error) {
            console.error("Failed to check session status:", error);
        }
    });
}

// Check session status every 5 minutes
setInterval(checkSessionStatus, 15 * 60 * 1000); 

function performSearch() {
    let query = $(".search-input").val().trim();
    let mobileQuery = $(".mobile-search-input").val().trim();
    let searchQuery = query || mobileQuery; // Use whichever input has a value

    let latitude = $("#latitude").val();
    let longitude = $("#longitude").val();

    const loadingSpinner = $('#loading-spinner');
    const businessListContainer = $('#business-list');
    const businessTitle = $('.business-title-head');

    businessTitle.hide();
    loadingSpinner.show();
    businessListContainer.empty();

    if (searchQuery) {
        $.ajax({
            url: "services/search.php",
            type: "POST",
            data: { query: searchQuery, latitude: latitude, longitude: longitude },
            success: function (response) {
                try {
                    const data = JSON.parse(response);

                    if (data.error) {
                        console.error(data.error);
                        $("#business-list").html("<p>Error: " + data.error + "</p>");
                    } else if (data.message) {
                        console.log(data.message);
                        $("#business-list").html("<p>" + data.message + "</p>");
                        loadingSpinner.hide();
                    } else {
                        displaySearchedBusinesses(data);
                    }
                } catch (error) {
                    console.error('Error parsing response:', error);
                    $("#business-list").html("<p style='text-align:center;'>Error displaying businesses. Please try again later.</p>");
                    loadingSpinner.hide();

                }
            },
            error: function () {
                $("#business-list").html("<p>Error retrieving data.</p>");
            }
        });
    } else {
        $("#business-list").html("<p style='text-align:center;'>Error: Empty Search Query</p>");
        loadingSpinner.hide();
    }
}


function displaySearchedBusinesses(businesses) {
    const loadingSpinner = $('#loading-spinner');
    const businessListContainer = $('#business-list');
    const businessTitle = $('.business-title-head');
    const categoryLabel = $('.business-category-container');

    businessTitle.hide();
    loadingSpinner.show();
    businessListContainer.empty();

    setTimeout(() => {
        if (Array.isArray(businesses)) {
            if (businesses.length === 0) {
                console.log("No businesses found.");
                businessListContainer.html('<p>No businesses found.</p>');
                loadingSpinner.hide();
                return;
            }
            let businessCards = `
                <section class="business-container" aria-labelledby="business-section" >
                    <div class="business-grid" role="list">
            `;

            businesses.forEach(business => {
                businessCards += `
                    <article class="business-card" role="listitem" aria-label="Business profile for ${business.name}" data-category="${business.category || 'Uncategorized'}">
                        <div class="profile-img" aria-hidden="true">
                            <img src="${business.businessLogo ? '/onemarket/public/images/' + business.profilePhoto : 'images/default-user-img.png'}" 
                                alt="Profile Photo" class="profile-img" 
                                style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div class="business-info">
                            <h3>${business.businessname} <i class="fa-solid fa-circle-check" style="color: green;"></i></h3>
                            <p style="text-transform:capitalize; color:#133340;"><i class="fas fa-tags"></i> ${business.businesscategory}</p>
                            <p><i class="fas fa-info-circle"></i> ${business.businessdescription || 'No description available.'}</p>
                            <p id="business-rating-${business.ID}" style="color:#F2C849;"></p> 

                                    <h5 class="distance text-muted"  style="text-transform:capitalize; font-size:15px;"><i class="fa-solid fa-shoe-prints"></i> ${Number(business.distance).toFixed(1)} km away</h5>
                        </div>
                         <div class="action-buttons">
                            <button class="explore-btn" data-id = ${business.ID} loadBusiness('${business.ID}')> 
                                  <a href ="../business?id=${business.ID}">🔎 Explore</a>
                            /button>                  
                         </div>
                    </article>
                `;
            });

            businessCards += `
                    </div>
                </section>
            `;

            businesses.forEach(business => {
                businessRatingsCards(business.ID);
            });

            businessListContainer.html(businessCards);
        } else {
            console.error('Expected an array of businesses but got:', businesses);
            businessListContainer.html('<p>Failed to load businesses. Please try again later.</p>');
        }

        loadingSpinner.hide();
    }, 1000);
}

$(".search-button").on("click", function () {
    performSearch();
});

// Search on Enter key press
$(".search-input").on("keypress", function (e) {
    if (e.which === 13) { // Enter key
        performSearch();
    } 
});

document.getElementById('category-select').addEventListener('change', function() {
  const selectedCategory = this.value;
  console.log(`Selected Category: ${selectedCategory}`); // Log selected category for debugging
  const businessTitle = $('.business-title-head');

  businessTitle.hide();
  const businessListContainer = document.getElementById('business-list');
  if (!businessListContainer) {
    console.error("Error: '#business-list' container not found in the DOM.");
    return;
  }

  // Select all items in #business-list with the class 'business-card'
  const businessItems = document.querySelectorAll('#business-list .business-card');
  console.log(`Found ${businessItems.length} business items in '#business-list'.`);

  if (businessItems.length === 0) {
    console.warn("Warning: No '.business-card' items found within '#business-list'.");
    return;
  }

  businessItems.forEach((item, index) => {
    const category = item.getAttribute('data-category');
    if (category === null) {
      console.error(`Error: 'data-category' attribute is missing on item at index ${index}.`, item);
      return; // Skip this item if data-category is missing
    } else {
      console.log(`Item ${index} - Category: ${category}`); // Log category for each item
    }

    // Normalize both the category and selectedCategory to lowercase
    const normalizedCategory = category.toLowerCase().trim();
    const normalizedSelectedCategory = selectedCategory.toLowerCase().trim();

    // Perform the display logic based on the selected category
    if (normalizedSelectedCategory === 'all' || normalizedCategory === normalizedSelectedCategory) {
      item.style.display = 'block'; // Show matching items
      console.log(`Item ${index} displayed`); // Log display action for debugging
    } else {
      item.style.display = 'none'; // Hide non-matching items
      console.log(`Item ${index} hidden`); // Log hide action for debugging
    }
  });
});


function GetRegData() {
    // Hide unnecessary elements
    $('.profile-section').hide();
    $('.business-container').hide();
    $('.feature-container').hide();
    $('.business-category-container').hide();
    $('#Getlocation-container').hide();
    $('.business-list').hide();
    $('.business-hero-section').hide();
    $('footer').show();
    $('.logos').hide();

    // Load the content dynamically using AJAX
    $.ajax({
        url: '../Business-reg/index.php',
        type: 'GET',
        success: function(response) {
            // Show the loaded data in the container
            $('#data-container').show().html(response);
    
        },
        error: function(xhr, status, error) {
            $('#data-container').show().html("Failed to load data: " + error); 
        }
    });

    // Hide other elements (optional)
    $('.business-category-container').hide();
}

function GetUserData(){
    $('.profile-section').hide();
    $('.business-container').hide();
    $(".logos").hide();
    $('.feature-container').hide();
    $('.business-category-container').hide();
    $('#Getlocation-container').hide();
    $('.business-hero-section').hide();

    $('.business-list').hide();
    // $('#registerModal').hide();
    $('footer').hide();

    $.ajax({
        url: '../users/index.php',  
        type: 'GET',
        success: function(response) {

            $('#data-container').show().html(response);    

           

        },
        error: function(xhr, status, error) {
            $('#data-container').show().html("Failed to load data: " + error); 
        }
    });
    $('.business-category-container').hide();

}


function toggleEvents() {
    $(".profile-section").show();
    $(".logos").show();
    $(".data-container").hide();
    $(".mobile-search-bar").hide();
    $(".business-container").hide();
    $('.business-hero-section').hide();
    $(".feature-container").hide();
    $(".business-category-container").hide();
    $("#Getlocation-container").hide();
    $(".business-list").hide();
}

$(document).ready(function() {
  $("#showEvents").click(function() {
    toggleEvents();
  });

});



