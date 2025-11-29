<?php
session_start();
if (isset($_GET['id'])) {
    $businessID = htmlspecialchars($_GET['id']);

    include "../accessdb/dbtradeflowmw.php";
           
    echo '<div id="business-container" data-business-id="' . htmlspecialchars($businessID) . '"></div>';

    $sql = "SELECT * FROM `trd_businessestbl` WHERE `ID` = $businessID";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title> <?= htmlspecialchars($row['businessname'])?></title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../business/public/css/styles.css">
        <link rel="icon" href="images/TradeFlowFavicon & Brand Mark.svg" type="image/svg">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/micromodal/dist/micromodal.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
    <body>
    <header>
        <div class="header-container">
            <nav>
                <div class="init-container">
                    <div class="business-init-data d-none d-md-block">
                        <h2><?= htmlspecialchars($row['businessname'])?></h2>
                    </div> 
                    <div class="row action-buttons">
                        <div class="col col-6 col-sm-4 col-md-2 mb-3">
                            <button class="btn btn w-100 actn-btn" data-micromodal-trigger="reviewModal">
                                <a href="../explore/browse">
                                    <i class="fa-solid fa-magnifying-glass"></i> 
                                    Search
                                </a>
                            </button>
                        </div>
                        <div class="col col-6 col-sm-4 col-md-2 mb-3 ">
                            <button class="btn btn w-100 actn-btn" id="followBtn"><i class="fa-solid fa-person-walking-with-cane"></i> Follow</button>
                        </div>
                        <div class="col col-6 col-sm-4 col-md-2 mb-3">
                            <button class="btn btn w-100 actn-btn" data-micromodal-trigger="reviewModal"><i class="fa-solid fa-star-half-stroke"></i> Review</button>
                        </div>
                        <div class="col col-6 col-sm-4 col-md-2 mb-3">
                            <button class="btn btn w-100 actn-btn">
                                <i class="fa-solid fa-mountain-sun"></i> 
                                <a href=posts.php?id=<?= htmlspecialchars($row['ID'])?>>Posts</a>
                            </button>
                        </div>
                       <?php
                            if (isset($_SESSION['user_id'])) {
                                $loggedId = (int)$_SESSION['user_id']; 
                                $result = mysqli_query($conn, "SELECT 1 FROM `trd_businessestbl` WHERE `businessownerID` = $loggedId LIMIT 1");
                                
                                if (mysqli_num_rows($result)) {
                            ?>
                        <div class="col col-6 col-sm-4 col-md-2 mb-3">
                            <button class="btn btn w-100 actn-btn" style="background-color:#1A62BF;"><i class="fa-solid fa-user-pen"></i> Edit</button>
                        </div>
                        <div class="col col-6 col-sm-4 col-md-2 mb-3">
                            <button class="btn btn w-100 actn-btn" style="background-color:#1A62BF;" data-bs-toggle="modal" data-bs-target="#postModal"><i class="fa-solid fa-scroll"></i> publish</button>
                        </div>
                        <?php 
                            }
                            mysqli_free_result($result);
                        }
                        ?>
                    </div>
                </div> 
                <div class="user-content">
                    <div class="dropdown">
                        <img src="https://i.pinimg.com/736x/6c/e8/03/6ce803207a35f51f4e2dd063fb9a9072.jpg" class="nav-img-dropdown" alt="user-profile" />
                        <?php if($_SESSION['user_id']): ?>
                            <div class="dropdown-content">
                                <a href="#" onclick="GetUserData();">View Profile</a>
                                <a href="#" onclick="logOut();">Logout</a>
                            </div>
                        <?php else: ?>
                            <div class="dropdown-content">
                                <a href="../auth/">Login</a>    
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <button type="button" class="register-button d-none d-md-inline-block" onclick="register();">
                        <i class="fa-solid fa-plus"></i> Register
                    </button>
                </div>
            </nav>
            
            <!-- Business Name (Mobile) -->
            <div class="business-init-data d-md-none">
                <h2><?= htmlspecialchars($row['businessname'])?></h2>
            </div>
        </div>
    
    </header>
    <main>
    <!-- reviiew-modal -->
    <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-white">
                    <h5 class="modal-title" id="reviewModalLabel reviewBusiness-modal" style="color:black;">Submit Your Review</h5>
                    <button type="button" onclick="closeModal();" class="btn-close close-modal" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="reviewForm">
                        <div class="mb-3">
                            <label for="rating" class="form-label">Rating</label>
                            <div id="starRating">
                                <!-- Stars will be rendered here -->
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="reviewDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="reviewDescription" rows="3" placeholder="Write your review..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="closeModal();">Close</button>
                    <button type="button" class="btn btn-primary" id="submitReview">Submit Review</button>
                </div>
            </div>
        </div>
    </div>             
    <!-- Bootstrap Modal -->
    <div class="modal fade" id="postModal" tabindex="-1" aria-labelledby="postModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content post-modal-content">
                <div class="modal-header post-modal-header">
                    <h5 class="modal-title post-modal-title" id="postModalLabel">Create Post</h5>
                    <button type="button" onclick="closeModal();" class="btn-close close-modal post-close-button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body post-modal-body">
                    <form id="postForm" enctype="multipart/form-data">
                        <div class="mb-3 post-form-group">
                            <label for="description" class="post-label">Description:</label>
                            <textarea id="post-description" name="description" class="form-control post-textarea" placeholder="Write something..."></textarea>
                            </div>
                        <div class="mb-3 post-form-group">
                            <label for="imageUpload" class="post-label">Upload Image:</label>
                            <input type="file" id="imageUpload" name="image" class="form-control post-file-input">
                        </div>
                        <p id ="returnMessage"></p>
                        <div class="modal-footer post-modal-footer">
                            <button type="button" class="btn btn-secondary" id="post-close-btn" onclick="closeModal();" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn post-submit-btn" onclick="savePost();">Post</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="container my-4">
        <div class="row gy-4 align-items-center">
            <div class="spinner-border text-info" role="status" style="display:none;">
                <span class="visually-hidden"></span>
            </div>
                <div class="post-container">
        <div class="slider-container" id="slider-container-contained"></div>
    </div>             
        </div>
            <div class="col-md-3 business-section business-bio">
    <!-- BIO Section -->
        <div class="bio-card">
            <h4 class="section-title"> BIO</h4>
            <div class="section-content">
                <p class="business-description">
                <i class="fa-solid fa-circle-info"></i> <?= htmlspecialchars($row['businessdescription']) ?>
                </p>
            </div>
        </div>

    <!-- Category Section -->
    <div class="category-card">
        <h4 class="section-title"> Category</h4>
        <div class="section-content">
            <p>
                <span class="business-category">
                <i class="fas fa-tags" aria-hidden="true"></i> <?= htmlspecialchars($row['businesscategory']) ?>
                </span>
            </p>
        </div>
    </div>

    <!-- Contact Section -->
    <section class="contact-card">
        <h4 class="section-title"> Connect</h4>
        <div class="contact-links">
            <?php
            $businessId = mysqli_real_escape_string($conn, $row['ID']);
            $contactQuery = "SELECT * FROM `trd_businessownertbl` WHERE `businessID` = '$businessId'";
            $resultSet = mysqli_query($conn, $contactQuery);

            if ($resultSet && mysqli_num_rows($resultSet) > 0) :
                while ($contact = mysqli_fetch_assoc($resultSet)) : ?>
                    <?php if (!empty($contact['phone'])) : ?>
                        <a href="https://wa.me/265<?= htmlspecialchars($contact['phone']) ?>?text=Hello, I found your business on tradeflow.com" 
                        class="contact-link whatsapp-link" 
                        target="_blank" 
                        rel="noopener noreferrer">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a><br>
                    <?php endif; ?>


                    <?php if (!empty($contact['email'])) : ?>
                        <a href="mailto:<?= htmlspecialchars($contact['email']) ?>" 
                        class="contact-link email-link">
                            <i class="fa-solid fa-envelope"></i> Email
                        </a><br>
                    <?php endif; ?>
                <?php endwhile; ?>
            <?php else : ?>
                <p class="no-contacts">No contact information available</p>
            <?php endif; ?>
        </div>
          <?php if (!empty($row['URLS'])) : ?>
            <p>
                <a href="/<?= htmlspecialchars($row['URLS'])?>" target="_blank" class="contact-link web">
                     <i class="fa-solid fa-globe"></i>
                      Visit Shop
                </a>
            </p>
            <?php endif; ?>
    </section>
    <!-- Google Maps Embed -->
        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps?q=<?= htmlspecialchars($row['latitude']) ?>,<?= htmlspecialchars($row['longitude']) ?>&hl=en&z=14&output=embed" 
                class="business-map"
                allowfullscreen 
                loading="lazy">
            </iframe>
        </div>
    </div>

  <section class="related-post">
    <div class="lg-post">
        <img src="" alt="Large featured post image"> <!-- src will be set dynamically -->
    </div>
    <button type="button" class="prev"><i class="fa-solid fa-angle-left"></i></button>
    <button type="button" class="next"><i class="fa-solid fa-angle-right"></i></button>
    <div class="sm-post">
        <!-- Thumbnails will be inserted here dynamically -->
    </div>
</section>

<section class="related-business-section">
    <?php
        $category = mysqli_real_escape_string($conn, $row['businesscategory']);
        $thisId = mysqli_real_escape_string($conn, $row['ID']);
        
        $query = "SELECT * FROM `trd_businessestbl` WHERE `businesscategory` = '$category'  AND NOT `ID`= '$thisId' LIMIT 3";
        $result = mysqli_query($conn, $query);
        
        if($result && mysqli_num_rows($result) > 0) {
            while($queue = mysqli_fetch_assoc($result)) {
    ?> 
    <h4>Related Businesses</h4>
        <div class="card mb-3 related-businesses-card ">
        <div class="row g-0">
            <div class="col-md-4">
            <img src="<?= !empty($queue['Logo']) ? htmlspecialchars($queue['Logo']) : '../business/images/123.png' ?>" 
                class="img-fluid" 
                alt="<?= htmlspecialchars($queue['businessname']) ?>">
            </div>
            <div class="col-md-8">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($queue['businessname']) ?></h5>
                <p class="card-text">
                <strong><i class="fa-solid fa-circle-info"></i></strong> 
                <?= htmlspecialchars($queue['businessdescription']) ?>
                </p>
                <?php if(!empty($queue['ID'])): ?>
                <p class="card-text">
                    <small class="text-body-secondary">
                    <i class="fa-regular fa-window-restore"></i> 
                    <a href="?id=<?= htmlspecialchars($queue['ID']) ?>" class="text-decoration-none">Browse </a>
                    </small>
                <?php endif; ?>
                <?php if(!empty($queue['URLS'])): ?>
                    <small class="text-body-secondary">
                     <i class="fa-solid fa-globe"></i> 
                    <a href="<?= htmlspecialchars($queue['URLS']) ?>" target="_blank" class="text-decoration-none">Visit Shop</a>
                    </small>
                </p>
                <?php endif; ?>
            </div>
            </div>
        </div>
</div>
    <?php
        }
    } else {
        echo '
            <div class="related-businesses-card">
                <h5>No Related Businesses Found</h5>
            </div>
        ';
    }
    ?>
    </section>

    <section class="reviewsection">
            <div class="container py-5">
                <h3>Customer Review</h3>
                    <!-- Rating Summary -->
                    <div class="row">
                    <div class="col-md-6">
                        <div class="bg-white p-4 rounded ">
                        <h5>Rating Summary</h5>
                            <div id="progress-bar-container" class="bg-white p-4 rounded progress-bar-container-class">
                                <!-- Progress bars will be loaded here dynamically -->
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-center" id="rating-container">
                        <div class="p-4 rounded bg-rating">
                        <h1 class="text-warning" id="averageRatings">0.0</h1>
                        <p id="ratingstars" style="color:#F9C747;">loading...</p>
                        <p class="mb-0" id="totalRatings" style="color:#F9C747;"></p>
                        </div>
                    </div>
                    </div>
                        
                    <!-- Recent Feedbacks -->
                    <div class="row mt-4">
                    <div class="col-12 customer-feedback-container">
                        
                    </div>

                    </div>
                    <div class="d-grid gap-2" style="margin:10px;">
                        <button class="btn btn-warning" type="button" id="customer-review-btn"
                         onclick="loadCustomerReviews();
                            ">load customer reviews</button>
                    </div>
                </div>         
            </div>
    </section>
    </main>

  <footer class="site-footer">
    <div class="footer-container">
        <div class="footer-row">
            <div class="footer-col">
                <h3>TradeFlowmw</h3>
                <p>Shops, eats, services—all just around here!</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
            
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="../">Home</a></li>
                    <li><a href="../explore/browse">Explore</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="../support/enquires">Support</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Services</h3>
                <ul>
                    <li><a href="../marketplace/products">Marketplace</a></li>
                    <li><a href="../dev/api">Developer Api</a></li>
                    <li><a href="../register/">Register Business</a></li>
                    <li><a href="../support/careers">Careers</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Newsletter</h3>
                <p>Subscribe to our newsletter for the latest updates.</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Your Email" required>
                    <button type="submit">Subscribe</button>
                </form>
                <p class="server-message-error" id="server-message-error"></p>
                <p class="server-message-success" id="server-message-success"></p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy;<script>document.write(new Date().getFullYear())</script> TradeFlow. All Rights Reserved.</p>
            <div class="legal-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/micromodal/dist/micromodal.min.js"></script>
    <script src="../business/public/js/scripts.js"></script>
    </body>
</html>
<?php       
    }  
    else {
        echo "<p>Error: No business found for this ID.</p>";
    }
} else {
    echo "<p>Error: Failed to execute the SQL query.</p>";
}
} 
?>
