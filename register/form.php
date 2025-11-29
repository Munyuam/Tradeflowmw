<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tradeflow | Form</title>
    <link rel="stylesheet" href="resources/css/form.css">
    <link rel="icon" href="resources/images/TradeFlowFavicon & Brand Mark.svg" type="image/svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
</head>
<body>
    <div class="form-container">
        <!-- Form Header -->
        <div class="form-header">
            <h2>Business Registration</h2>
            <p>Complete the form to register your business on TradeFlow</p>
        </div>
        
        <!-- Progress Bar -->
        <div class="form-progress">
            <div class="progress-bar" id="form-progress-bar"></div>
        </div>
        
        <!-- Form Navigation -->
        <div class="form-navigation">
            <div class="nav-item active" data-target="basic-info">
                <span class="step-number">1</span>
                Basic Information
            </div>
            <div class="nav-item" data-target="contact-details">
                <span class="step-number">2</span>
                Contact Details
            </div>
            <div class="nav-item" data-target="business-details">
                <span class="step-number">3</span>
                Business Details
            </div>
            <div class="nav-item" data-target="more-details">
                <span class="step-number">4</span>
                More Details
            </div>
        </div>
        
        <!-- Form Content -->
        <div class="form-content">
            <form id="business-form" novalidate>
                <!-- Basic Info Section -->
                <div class="form-section active" id="basic-info">
                    <h3 class="section-title"><i class="fas fa-id-card"></i> Basic Information</h3>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Owner FirstName <span class="required">*</span></label>
                            <input type="text" class="form-control" name="fname" placeholder="John" required>
                            <p class="error-message" id="message-fname"></p>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Owner SurName <span class="required">*</span></label>
                            <input type="text" class="form-control" name="sname" placeholder="Doe" required>
                            <p class="error-message" id="message-sname"></p>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Business Name <span class="required">*</span></label>
                            <input type="text" class="form-control" name="business_name" placeholder="My Business Inc." required>
                            <p class="error-message" id="message-business_name"></p>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Business Category <span class="required">*</span></label>
                        <select class="form-control" name="category" required>
                            <option value="" disabled selected>Select category</option>
                            <option value="Electronics">Electronics</option>
                            <option value="Food">Food & Beverage</option>
                            <option value="Retail">Retail</option>
                            <option value="Services">Services</option>
                            <option value="Manufacturing">Manufacturing</option>
                            <option value="Agriculture">Agriculture</option>
                            <option value="Technology">Technology</option>
                            <option value="Healthcare">Healthcare</option>
                        </select>
                        <p class="error-message" id="message-category"></p>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline btn-prev" disabled>
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <button type="button" class="btn btn-primary btn-next" data-next="contact-details">
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Contact Section -->
                <div class="form-section" id="contact-details">
                    <h3 class="section-title"><i class="fas fa-envelope"></i> Contact Details</h3>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Email Address <span class="required">*</span></label>
                            <input type="email" class="form-control" name="email" placeholder="contact@business.com" required>
                            <p class="error-message" id="message-email"></p>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Phone Number <span class="required">*</span></label>
                            <div class="phone-input">
                                <span class="phone-prefix">+265</span>
                                <input type="tel" class="form-control" name="phone" placeholder="123 456 789" required>
                            </div>
                            <p class="error-message" id="message-phone"></p>
                        </div>
                    </div>
                                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline btn-prev" data-prev="basic-info">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <button type="button" class="btn btn-primary btn-next" data-next="business-details">
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Business Details Section -->
                <div class="form-section" id="business-details">
                    <h3 class="section-title"><i class="fas fa-building"></i> Business Details</h3>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Profile URL</label>
                            <input type="url" class="form-control" name="business_url" placeholder="https://www.mybusiness.com">
                            <p class="error-message" id="message-business_url"></p>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Business Description <span class="required">*</span></label>
                        <textarea class="form-control" name="description" placeholder="Describe your business in a few words..." required></textarea>
                        <div class="word-count">Maximum 30 words</div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Upload Logo (Optional)</label>
                        <input type="file" class="form-control" name="logo" accept="image/*">
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline btn-prev" data-prev="contact-details">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <button type="button" class="btn btn-primary btn-next" data-next="more-details">
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- More Details Section -->
                <div class="form-section" id="more-details">
                    <h3 class="section-title"><i class="fas fa-info-circle"></i> More Details</h3>
                
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Hostel Name (Optional)</label>
                            <input type="text" class="form-control" name="hostel_name" placeholder="e.g.,Mpingwe">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Room Number (Optional)</label>
                            <input type="text" class="form-control" name="room_number" placeholder="e.g., Room B13">
                        </div>
                    </div>
                                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline btn-prev" data-prev="business-details">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <button type="submit" class="btn btn-primary btn-submit" id="submitBtn">
                            <i class="fas fa-check-circle"></i> Submit Registration
                        </button>
                    </div>
                </div>
                
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">
            </form>
        </div>
    </div>

    <section class="payment-gateways">
        <div class="tnm-mpamba">
            <img src="resources/images/tnm-mpamba.png" alt="tnm" title="tnm mpamba">
        </div>
        <div class="airtel-money">
            <img src="resources/images/airtel-money.png" alt="airtel" title="airtel money">
        </div>
        <div class="credit-card">
            <img src="resources/images/credit-card.png" alt="creditCard" title="credit card">
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>    
    <script src="resources/js/form.js"></script>
    <script>
        $(document).ready(function() {
            $('.form-section').not('.active').hide();
            
            $('.btn-next').click(function() {
                const currentSection = $(this).closest('.form-section').attr('id');
                if (!validateSection(currentSection)) return false;
                const nextSection = $(this).data('next');
                navigateToSection(nextSection);
            });
            
            $('.btn-prev').click(function() {
                const prevSection = $(this).data('prev');
                navigateToSection(prevSection);
            });
            
            $('.nav-item').click(function() {
                if (!$(this).hasClass('active')) {
                    const targetSection = $(this).data('target');
                    if (validateAllPreviousSections(targetSection)) {
                        navigateToSection(targetSection);
                    }
                }
            });
            
            $('#business-form').submit(function(e) {
                e.preventDefault();
                registerBusiness(e);
            });
            
            // Word count for description
            $('[name="description"]').on('input', function() {
                const wordCount = $(this).val().trim() === '' ? 0 : 
                    $(this).val().split(/\s+/).filter(word => word.trim().length > 0).length;
                $('.word-count').text(`${wordCount}/30 words`);
            });
            
            // Helper functions
            function validateSection(sectionId) {
                let isValid = true;
                $(`#${sectionId} [required]`).each(function() {
                    if (!$(this).val().trim()) {
                        const fieldName = $(this).attr('name');
                        $(`#message-${fieldName}`).text('This field is required.').show();
                        isValid = false;
                    }
                });
                return isValid;
            }
            
            function validateAllPreviousSections(targetSection) {
                const sections = ['basic-info', 'contact-details', 'business-details', 'more-details'];
                const targetIndex = sections.indexOf(targetSection);
                
                for (let i = 0; i < targetIndex; i++) {
                    if (!validateSection(sections[i])) {
                        navigateToSection(sections[i]);
                        return false;
                    }
                }
                return true;
            }
            
            function navigateToSection(sectionId) {
                $('.form-section').removeClass('active').hide();
                $('#' + sectionId).addClass('active').show();
                
                $('.nav-item').removeClass('active completed');
                let completed = true;
                $('.nav-item').each(function() {
                    const itemTarget = $(this).data('target');
                    if (itemTarget === sectionId) {
                        $(this).addClass('active');
                        completed = false;
                    } else if (completed) {
                        $(this).addClass('completed');
                    }
                });
                
                updateProgressBar(sectionId);
                updateButtonStates(sectionId);
            }
            
            function updateProgressBar(sectionId) {
                const progressMap = {
                    'basic-info': 25,
                    'contact-details': 50,
                    'business-details': 75,
                    'more-details': 100
                };
                $('#form-progress-bar').css('width', progressMap[sectionId] + '%');
            }
            
            function updateButtonStates(sectionId) {
                $('.btn-prev').prop('disabled', sectionId === 'basic-info');
            }
            
            
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    position => {
                        $('#latitude').val(position.coords.latitude);
                        $('#longitude').val(position.coords.longitude);
                    },
                    error => {
                        console.error("Geolocation error:", error);
                    }
                );
            }
        });
    </script>
</body>
</html>