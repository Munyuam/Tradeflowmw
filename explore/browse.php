<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TradeFlow - Explore</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="resources/css/styles.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://cdn.jsdelivr.net/npm/@floating-ui/core@1.6.8"></script>
    <script src="https://cdn.jsdelivr.net/npm/@floating-ui/dom@1.6.12"></script>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="resources/imgs/TradeFlowFavicon & Brand Mark.svg" type="image/svg">
</head>
<body>

<header class="navbar" id="header">
    <div class="logo">
        <a href="../"><img src="resources/imgs/TradeFlowHorizontal Logo .png" alt="TradeFlow Logo" class="logo-icon"></a>
    </div>    
    <nav class="nav-icons" id="nav">
           <!-- Profile Icon with Dropdown Menu -->
        <div class="dropdown">
            <img src="https://i.pinimg.com/736x/6c/e8/03/6ce803207a35f51f4e2dd063fb9a9072.jpg" class="nav-img-dropdown" alt="user-profile" />
            <?php      
                if($_SESSION['user_id']){
                echo '
                <div class="dropdown-content">
                    <a href="#" onclick="GetUserData();">View Profile</a>
                    <a href="#" onclick="logOut();">Logout</a>
                </div>';
                }else{
                echo '
                    <div class="dropdown-content">
                    <a href="../auth/index.php">Login</a>    
                </div>';
                }
            ?>
            </div>
            <!-- Dropdown for Add Business Profile -->
            <button type="button" class="register-button" onclick="register();"><i class="fa-solid fa-plus"></i> Register</button>         
        </div>
    </nav>

    <!-- Three Dots Icon for Smaller Screens -->
    <div class="three-dots-menu" onclick="toggleMobileMenu()">
            <i class="fa-solid fa-bars"></i>
    </div>
    <!-- Mobile Dropdown Menu -->
    <div class="mobile-dropdown-menu" id="mobileDropdownMenu">
        <a href="#" aria-label="Home" onclick="refreshPage();">Home</a>
        <div class="dropdown">
            <a href="#" aria-label="Profile" onclick="notFound();">Register Business</a>
        </div>
        <div class="dropdown">
            <a href="#" aria-label="Profile" onclick="toggleProfileDropdown()">Profile</a>
            <div class="profile-dropdown-content" id="profileDropdownContent">
                <a href="#" onclick="GetUserData();">View Profile</a>
                <a href="#" onclick="logOut();">Logout</a>
            </div>
        </div>
    </div>
</header>

<main>
    <section class="business-hero-section" id="business-hero-section">
    <div class="hero-header">
        <h1>Collections</h1>
        <p>Explore curated lists of top businesses near you.</p>
    </div>
    <div class="hero-cards">
        <div class="hero-card">
        <img src="https://i.pinimg.com/736x/74/a5/09/74a509fb01e4cc2c36ddb8ce91cb75c2.jpg" alt="Food & products">
        <div class="card-overlay">
            <h3>Food and Products Businesses</h3>
            <p><span class="business-count" id="business-count-Health">Explore</span> Options</p>
        </div>
        </div>
        <div class="hero-card">
        <img src="https://i.pinimg.com/736x/fb/94/ca/fb94cab6d7c260b8c5952385d5dfee94.jpg" alt="Health and Beauty">
        <div class="card-overlay">
            <h3>Health and Beauty Businesses</h3>
            <p><span class="business-count" id="business-count-Health">Explore</span> Options</p>
        </div>
        </div>

        <div class="hero-card">
        <img src="https://i.pinimg.com/736x/32/17/db/3217dbc0fb3f6622c3e6f00f8982e9a4.jpg" alt="Electronics">
        <div class="card-overlay">
            <h3>Technological Businesses</h3>
            <p><span class="business-count" id="business-count-electronics">Explore</span> Options</p>
        </div>
        </div>

        <div class="hero-card">
        <img src="https://i.pinimg.com/736x/af/7f/c2/af7fc29e69254ecb26c719c1154ab7f4.jpg" alt="Hostels and Accommodation">
        <div class="card-overlay">
            <h3>Hostels and Accomodation</h3>
            <p><span class="business-count" id="business-count-hostels">Explore</span> Options</p>
        </div>
        </div>

        <div class="hero-card">
        <img src="https://i.pinimg.com/736x/8c/17/e4/8c17e43d76a82097122f32d09ee9e219.jpg" alt="Taxis and Transportaion">
        <div class="card-overlay">
            <h3>Taxis and Transportation</h3>
            <p><span class="business-count" id="business-count-transportation">Explore</span> Options</p>
        </div>
        </div>
    </div>
    </section>

    <section class="search-bar profile-section">
        <input type="text" placeholder="Search Businesses..." aria-label="Search" class="search-input">
        <button class="search-button" onclick="performSearch();">
            <i class="fa fa-search"></i>
        </button>
    </section>


    <div class="mobile-search-bar profile-section">
        <input type="text" placeholder="Search Businesses..." aria-label="Search" class="mobile-search-input">
        <button class="search-button" onclick="performSearch();">
            <i class="fa fa-search"></i>
        </button>
    </div>


    <div class="business-category-container" style="display: none; margin: top 10px;">
        <label for="category-select" class="category-label">Sort Businesses By Category</label>
        <select id="category-select" class="business-dropdown">
            <option value="all">All</option>
            <option value="Transportation">Transportation</option>
            <option value="Clothing">Clothing</option>
            <option value="Electronics">Electronics</option>
            <option value="Health & Beauty">Health & Beauty</option>
            <option value="School Essentials">School Essentials</option>
            <option value="Accommodation">Accommodation</option>
        </select>
    </div>


    <section class="business-container" aria-labelledby="business-section">      
        <div class="business-list" id="business-list">

        </div> 
        <div id="loading-spinner" style="display: none;">
            <div class="spinner-border text-dark" role="status">
                <span class="loader"></span>
            </div>
        </div>
    </section>


    <div class="mb-3" id="Getlocation-container">
        <!-- <label for="latitude" class="form-label">Latitude</label> -->
        <input type="hidden" class="form-control" name="latitude" id="latitude" value="" required readonly>
    </div>
    <div class="mb-3">
        <!-- <label for="longitude" class="form-label">Longitude</label> -->
        <input type="hidden" class="form-control" name="longitude" id="longitude" value="" required readonly>
    </div>

    <div class="feature-container">
        <div class="feature-box">
            <div class="feature-icon">
            <i class="fas fa-search"></i>

            </div>
            <div class="feature-text">
                Search the Business that will meet the services you require
            </div>
        </div>
        <div class="feature-box">
            <div class="feature-icon">
            <i class="fas fa-home"></i>

            </div>
            <div class="feature-text">
                Great! these Business are not far from home .
            </div>
        </div>
    </div>
    </div>

    <div id="notification-box" class="notification-box">
    <a href="#header"  data-toggle="tooltip" data-placement="bottom" title="go back" aria-label="back">
         <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
  <path d="M5 9l7-7 7 7M12 22V3"/>
</svg>
    </a>
    </div>
</main>

    <!-- Footer -->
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
                    <li><a href="#">Explore</a></li>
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
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="resources/js/script.js"></script>
</body>
</html>
