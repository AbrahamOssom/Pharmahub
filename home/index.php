<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userName   = $isLoggedIn ? htmlspecialchars($_SESSION['user_name']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - PharmaHub</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header with Navigation -->
    <header id="header">
        <div class="container">
            <div class="logo-container">
                <div class="logo-circle">
                    <h3 class="logo-icon">+</h3>
                </div>
                <h3 class="logo-text">PharmaHub</h3>
            </div>
            <nav id="navbar">
                <ul>
                    <li>
                        <a href="../shop 1/shop.html">Shop <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown">
                            <li><a href="../shop 1/shop.html">All Products</a></li>
                        </ul>
                    </li>
                    <li><a href="../pro web/index.html">MyHealth</a></li>
                    <li><a href="../about page/imdex.html">About</a></li>
                    <li><a href="../contact/contact.html">Connect</a></li>
                    <li class="login-btn">
                        <?php if ($isLoggedIn): ?>
                            <a href="../login_registers/login_register.php?logout=1">Logout (<?= $userName ?>)</a>
                        <?php else: ?>
                            <a href="../login_registers/index.php">Login</a>
                        <?php endif; ?>
                    </li>
                    <li class="cart-icon">
                        <a href="../cart/cart.html">
                            <i class="fa-solid fa-bag-shopping"></i>
                            <span class="cart-count">0</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h4 class="subtitle">Your Health, Our Priority</h4>
                <h1 class="title">Online Pharmaceutical Care</h1>
                <p class="description">Experience next-level healthcare with our organised selection of medicines and supplements</p>
                <div class="cta-buttons">
                    <a href="../shop 1/shop.html" class="btn primary-btn">Shop Now</a>
                    <a href="../pro web/index.html" class="btn secondary-btn">Learn More</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="img/medtakebackg.jpg" alt="Pharmacy">
            </div>
        </div>
    </section>

    <!-- Trust Indicators -->
    <section class="trust-indicators">
        <div class="container">
            <div class="trust-item"><i class="fas fa-shield-alt"></i><span>100% Genuine Products</span></div>
            <div class="trust-item"><i class="fas fa-truck"></i><span>Fast Delivery</span></div>
            <div class="trust-item"><i class="fas fa-lock"></i><span>Secure Checkout</span></div>
            <div class="trust-item"><i class="fas fa-headset"></i><span>24/7 Support</span></div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="section-p1">
        <div class="section-header">
            <h2>Why Choose PharmaHub</h2>
            <p>We combine pharmaceutical expertise with premium service</p>
        </div>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-home"></i></div>
                <h3>Doorstep Delivery</h3>
                <p>Get your medications delivered to your home or office</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-clock"></i></div>
                <h3>Same Day Dispatch</h3>
                <p>Orders placed before 3pm ship the same day</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-user-md"></i></div>
                <h3>Pharmacist Support</h3>
                <p>Consult with our licensed pharmacists anytime</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-pills"></i></div>
                <h3>Premium Selection</h3>
                <p>Carefully arranged range of quality medications</p>
            </div>
        </div>
    </section>

    <!-- Product Showcase -->
    <section id="products" class="section-p1">
        <div class="section-header">
            <h2>Featured Products</h2>
            <p>Premium medications for your health needs</p>
        </div>
        <div class="product-grid">
            <div class="product-card">
                <div class="product-image">
                    <img src="img/actilife.jpg" alt="ActiLife Nutritional Supplements">
                    <div class="quick-view" onclick="window.location='../shop 1/quick-view.html?id=actilife'">Quick View</div>
                </div>
                <div class="product-info">
                    <span class="category">Supplements</span>
                    <h3 class="name">ActiLife Premium</h3>
                    <div class="rating">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        <span class="review-count">(142)</span>
                    </div>
                    <div class="price">
                        <span class="current">Ghc200.00</span>
                        <span class="original">Ghc250.00</span>
                    </div>
                    <button class="add-to-cart"
                        data-id="actilife"
                        data-name="ActiLife Premium"
                        data-price="200.00"
                        data-image="img/actilife.jpg">Add to Cart</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="img/amoxcillin.jpg" alt="Amoxicillin">
                    <div class="quick-view" onclick="window.location='../shop 1/quick-view.html?id=amoxicillin'">Quick View</div>
                </div>
                <div class="product-info">
                    <span class="category">Antibiotics</span>
                    <h3 class="name">Amoxicillin Pro</h3>
                    <div class="rating">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i><i class="far fa-star"></i>
                        <span class="review-count">(87)</span>
                    </div>
                    <div class="price"><span class="current">Ghc150.00</span></div>
                    <button class="add-to-cart"
                        data-id="amoxicillin"
                        data-name="Amoxicillin Pro"
                        data-price="150.00"
                        data-image="img/amoxcillin.jpg">Add to Cart</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="img/aspirin.jpg" alt="Aspirin">
                    <div class="quick-view" onclick="window.location='../shop 1/quick-view.html?id=aspirin'">Quick View</div>
                </div>
                <div class="product-info">
                    <span class="category">Pain Relief</span>
                    <h3 class="name">Aspirin Plus</h3>
                    <div class="rating">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <span class="review-count">(203)</span>
                    </div>
                    <div class="price"><span class="current">Ghc200.00</span></div>
                    <button class="add-to-cart"
                        data-id="aspirin"
                        data-name="Aspirin Plus"
                        data-price="200.00"
                        data-image="img/aspirin.jpg">Add to Cart</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="img/vitam c.webp" alt="Vitamin C">
                    <div class="quick-view" onclick="window.location='../shop 1/quick-view.html?id=vitam-c'">Quick View</div>
                </div>
                <div class="product-info">
                    <span class="category">Vitamins</span>
                    <h3 class="name">Premium Vitamin C</h3>
                    <div class="rating">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        <span class="review-count">(176)</span>
                    </div>
                    <div class="price">
                        <span class="current">Ghc20.00</span>
                        <span class="original">Ghc30.00</span>
                    </div>
                    <button class="add-to-cart"
                        data-id="vitam-c"
                        data-name="Premium Vitamin C"
                        data-price="20.00"
                        data-image="img/vitam c.webp">Add to Cart</button>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="img/diclofenac.png" alt="Diclofenac">
                    <div class="quick-view" onclick="window.location='../shop 1/quick-view.html?id=diclofenac'">Quick View</div>
                </div>
                <div class="product-info">
                    <span class="category">Pain Relief</span>
                    <h3 class="name">Premium Diclofenac</h3>
                    <div class="rating">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        <span class="review-count">(176)</span>
                    </div>
                    <div class="price">
                        <span class="current">Ghc20.00</span>
                        <span class="original">Ghc30.00</span>
                    </div>
                    <button class="add-to-cart"
                        data-id="diclofenac"
                        data-name="Premium Diclofenac"
                        data-price="20.00"
                        data-image="img/diclofenac.png">Add to Cart</button>
                </div>
            </div>
        </div>

        <div class="view-all">
            <a href="../shop 1/shop.html" class="btn outline-btn">View All Products</a>
        </div>
    </section>

    <!-- Health Advisory -->
    <section class="health-advisory">
        <div class="container">
            <div class="advisory-content">
                <h2>Personalized Health Advisory</h2>
                <p>Our licensed pharmacists are available to provide personalized advice on medication management and wellness.</p>
                <a href="../contact/contact.html" class="btn primary-btn">Consult Now</a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials section-p1">
        <div class="section-header">
            <h2>What Our Customers Say</h2>
            <p>Trusted by thousands of satisfied customers</p>
        </div>
        <div class="testimonial-slider">
            <div class="testimonial-card">
                <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="quote">"PharmaHub has transformed how I manage my family's healthcare. The quality of products and service is unmatched."</p>
                <div class="customer"><div class="info"><h4>Ama Serwaa</h4><span>Accra</span></div></div>
            </div>
            <div class="testimonial-card">
                <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
                <p class="quote">"The convenience of having quality medications delivered to my door has been life-changing."</p>
                <div class="customer"><div class="info"><h4>Kwame Asante</h4><span>Kumasi</span></div></div>
            </div>
            <div class="testimonial-card">
                <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="quote">"I trust PharmaHub for all my medical needs. Their pharmacists are knowledgeable and always helpful."</p>
                <div class="customer"><div class="info"><h4>Esi Mensah</h4><span>Cape Coast</span></div></div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter">
        <div class="container">
            <div class="newsletter-content">
                <h2>Stay Informed</h2>
                <p>Subscribe to receive health tips, exclusive offers, and product updates</p>
                <form class="newsletter-form" onsubmit="return false;">
                    <input type="email" placeholder="Your email address" required>
                    <button type="submit" class="btn primary-btn">Subscribe</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="logo-container">
                    <div class="logo-circle"><span class="logo-icon">+</span></div>
                    <span class="logo-text">PharmaHub</span>
                </div>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <a href="#" class="back-to-top"><i class="fas fa-arrow-up"></i></a>

    <script src="home-cart.js"></script>
</body>
</html>
