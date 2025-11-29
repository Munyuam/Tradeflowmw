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
        <title>Posts | <?= htmlspecialchars($row['businessname'])?></title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../business/public/css/styles.css">
        <link rel="stylesheet" href="../business/public/css/posts.css">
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
                        <h2>Posts -<?= htmlspecialchars($row['businessname'])?></h2>
                    </div> 
                    <div class="row action-buttons">
                        <div class="col col-6 col-sm-4 col-md-2 mb-3 ">
                            <button class="btn btn w-100 actn-btn" id="followBtn">
                                <i class="fa-solid fa-house-chimney"></i>
                                <a href="index.php?id=<?= htmlspecialchars($row['ID'])?>">Home</a>
                            </button>
                        </div>
                        <div class="col col-6 col-sm-4 col-md-2 mb-3">
                            <button class="btn btn w-100 actn-btn" data-micromodal-trigger="reviewModal">
                                <i class="fa-solid fa-person-walking-with-cane"></i> 
                                 Follow
                            </button>
                        </div>
                        <div class="col col-6 col-sm-4 col-md-2 mb-3">
                            <button class="btn btn w-100 actn-btn posts-btn"><i class="fa-solid fa-mountain-sun"></i> Posts</button>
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
    <main class="container mt-4">
        <!-- Image Gallery Section -->
        <section class="image-gallery">
            <div class="gallery-header mb-4">
                <h2 class="gallery-title">
                    <i class="fa-solid fa-blog"></i> Posts
                </h2>
                <div class="gallery-actions">
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="sortDropdown" data-bs-toggle="dropdown">
                            <i class="fas fa-sort"></i> Sort By
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" onclick="sortGallery('newest')">Newest First</a></li>
                            <li><a class="dropdown-item" href="#" onclick="sortGallery('oldest')">Oldest First</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <?php
            // Fetch image posts from trd_businessPoststbl
            $imagesSql = "SELECT * FROM `trd_businessPoststbl` WHERE `businessID` = $businessID ORDER BY `uploadedTime` DESC";
            $imagesResult = mysqli_query($conn, $imagesSql);
            
            if ($imagesResult && mysqli_num_rows($imagesResult) > 0) {
                echo '<div class="gallery-grid" id="galleryGrid">';
                while ($imagePost = mysqli_fetch_assoc($imagesResult)) {
                    if (empty($imagePost['image'])) continue;
            ?>
            <div class="gallery-item" data-date="<?= strtotime($imagePost['uploadedTime']) ?>">
                <div class="gallery-item-inner">
                    <img src="./bussines/<?= htmlspecialchars($imagePost['image']) ?>" 
                         class="gallery-image" 
                         alt="<?= !empty($imagePost['description']) ? htmlspecialchars(substr($imagePost['description'], 0, 50)) : 'Business image' ?>"
                         loading="lazy">
                    <div class="gallery-overlay">
                        <?php if (!empty($imagePost['description'])): ?>
                        <div class="gallery-caption">
                            <p><?= htmlspecialchars(substr($imagePost['description'], 0, 100)) ?></p>
                        </div>
                        <?php endif; ?>
                        <div class="gallery-meta">
                            <span class="post-date">
                                <i class="far fa-calendar-alt"></i> <?= date('M j, Y', strtotime($imagePost['uploadedTime'])) ?>
                            </span>
                            <button class="btn btn-sm btn-light view-btn" 
                                    data-image="./business/<?=htmlspecialchars($imagePost['image']) ?>"
                                    data-description="<?= htmlspecialchars($imagePost['description']) ?>">
                                <i class="fas fa-expand"></i> View
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                }
                echo '</div>';
            } else {
                echo '<div class="empty-gallery text-center py-5">
                        <i class="fas fa-camera fa-4x mb-3 text-muted"></i>
                        <h4>No images yet</h4>
                        <p class="text-muted">This business hasn\'t shared any images.</p>
                      </div>';
            }
            ?>
        </section>

        <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Image Preview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="" id="previewModalImage" class="img-fluid mb-3">
                        <p id="previewModalDescription" class="text-muted"></p>
                    </div>
                    <div class="modal-footer">
                        <div class="d-flex justify-content-between w-100">
                            <span class="text-muted" id="previewModalDate"></span>
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times"></i> Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                    <li><a href="../support/enquire">Support</a></li>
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
