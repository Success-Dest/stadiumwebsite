<?php require APPROOT.'/views/inc/components/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-container">
        <div class="hero-content">
            <h1 class="hero-title">
                BOOK <span class="highlight">YOUR</span><br>
                SPORT GROUND
            </h1>
            
            <p class="hero-description">
                <?php echo $data['description']; ?>
            </p>

            <div class="hero-buttons">
                <a href="<?php echo URLROOT; ?>/stadiums/book" class="btn btn-primary">BOOK STADIUM</a>
                <a href="<?php echo URLROOT; ?>/rental" class="btn btn-secondary">RENT SPORT GEARS</a>
            </div>
        </div>

        <div class="hero-image">
            <img src="<?php echo URLROOT; ?>/images/basketball-player.png" alt="Basketball Player">
        </div>
    </div>

    <!-- Search Bar -->
    <div class="search-section">
        <h2>Search and Book Stadiums That Fit Your Needs and Price</h2>
        <form class="search-form" action="<?php echo URLROOT; ?>/stadiums/search" method="POST">
            <div class="search-inputs">
                <div class="input-group">
                    <label for="location">📍</label>
                    <input type="text" id="location" name="location" placeholder="Location">
                </div>

                <div class="input-group">
                    <label for="sport-type">⚽</label>
                    <select id="sport-type" name="sport_type">
                        <option value="">Sport Type</option>
                        <option value="basketball">Basketball</option>
                        <option value="football">Football</option>
                        <option value="cricket">Cricket</option>
                        <option value="tennis">Tennis</option>
                        <option value="badminton">Badminton</option>
                    </select>
                </div>

                <div class="input-group price-range">
                    <label>💰 Price Average</label>
                    <div class="price-slider">
                        <input type="range" id="price-min" name="price_min" min="500" max="5000" value="500">
                        <input type="range" id="price-max" name="price_max" min="500" max="5000" value="5000">
                        <div class="price-display">
                            <span>LKR <span id="min-price">500</span></span>
                            <span>LKR <span id="max-price">5000</span></span>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-search">Find Now</button>
            </div>
        </form>
    </div>
</section>

<!-- Partners Section -->
<section class="partners-section">
    <div class="container">
        <h2>Our Partners</h2>
        <div class="partners-grid">
            <div class="partner-logo">
                <img src="<?php echo URLROOT; ?>/images/partner1.png" alt="Partner 1">
            </div>
            <div class="partner-logo">
                <img src="<?php echo URLROOT; ?>/images/partner2.png" alt="Partner 2">
            </div>
            <div class="partner-logo">
                <img src="<?php echo URLROOT; ?>/images/partner3.png" alt="Partner 3">
            </div>
            <div class="partner-logo">
                <img src="<?php echo URLROOT; ?>/images/partner4.png" alt="Partner 4">
            </div>
        </div>
    </div>
</section>

<?php require APPROOT.'/views/inc/components/footer.php'; ?>