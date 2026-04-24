<?php
use yii\helpers\Html;

$this->title = 'Home | ' . Yii::$app->params['siteName'];
$this->params['topmenu'] = 'Home';
?>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --primary-color: #007bce;
    --primary-hover: #006bb5;
    --accent-color: #ff4757;
    --bg-light: #f8f9fc;
    --text-dark: #1e272e;
    --card-radius: 16px;
}

body {
    font-family: 'Outfit', sans-serif;
    background-color: var(--bg-light);
    color: var(--text-dark);
}

/* HERO SECTION (Consistent with Shop) */
.modern-hero {
    background: linear-gradient(135deg, #007bce 0%, #005c99 100%);
    color: white;
    padding: 100px 0;
    border-radius: 0 0 30px 30px;
    margin-bottom: 60px;
    position: relative;
    overflow: hidden;
    text-align: center;
}

.modern-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 600px;
    height: 600px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 50%;
}

.hero-title {
    font-weight: 700;
    font-size: 3.5rem;
    margin-bottom: 1rem;
    letter-spacing: -1px;
}

.hero-subtitle {
    font-weight: 300;
    font-size: 1.4rem;
    opacity: 0.9;
    margin-bottom: 2rem;
}

/* BUTTONS */
.btn-glass-hero {
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.4);
    color: white;
    border-radius: 30px;
    padding: 12px 30px;
    font-weight: 500;
    transition: 0.3s;
}

.btn-glass-hero:hover {
    background: white;
    color: var(--primary-color);
    transform: translateY(-3px);
}

/* SOLUTIONS CARDS */
.solution-card {
    background: white;
    border-radius: var(--card-radius);
    padding: 30px 20px;
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    height: 100%;
    border: 1px solid rgba(0, 0, 0, 0.02);
}

.solution-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0, 123, 206, 0.15);
    border-color: var(--primary-color);
}

.solution-icon {
    color: var(--primary-color);
    background: rgba(0, 123, 206, 0.1);
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 1.8rem;
    transition: 0.3s;
}

.solution-card:hover .solution-icon {
    background: var(--primary-color);
    color: white;
    transform: rotateY(180deg);
}

/* CATEGORY CARDS */
.category-card {
    border-radius: var(--card-radius);
    overflow: hidden;
    border: none;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
    transition: 0.3s;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}

.category-img {
    height: 220px;
    object-fit: cover;
    /* Ensures image fills box nicely */
    width: 100%;
    transition: 0.5s;
}

.category-card:hover .category-img {
    transform: scale(1.05);
}

.category-overlay {
    padding: 15px;
    background: white;
    text-align: center;
    font-weight: 600;
    color: var(--text-dark);
}

/* PROMO BANNERS */
.promo-card {
    border-radius: 24px;
    overflow: hidden;
    position: relative;
    padding: 40px;
    color: white;
    height: 100%;
    transition: 0.3s;
    border: none;
}

.promo-card:hover {
    transform: scale(1.02);
}

.promo-bg-1 {
    background: linear-gradient(135deg, #2d3436, #636e72);
}

.promo-bg-2 {
    background: linear-gradient(135deg, #6c5ce7, #a29bfe);
}

.promo-img {
    filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.3));
    transform: rotate(-10deg);
    transition: 0.5s;
}

.promo-card:hover .promo-img {
    transform: rotate(0deg) scale(1.1);
}

/* ACCORDION (FAQ) */
.accordion-item {
    border: none;
    margin-bottom: 15px;
    border-radius: 12px !important;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
}

.accordion-button {
    background-color: white;
    font-weight: 600;
    color: var(--text-dark);
    padding: 20px 25px;
    box-shadow: none !important;
}

.accordion-button:not(.collapsed) {
    color: var(--primary-color);
    background-color: rgba(0, 123, 206, 0.05);
}

.accordion-body {
    background-color: white;
    color: #666;
    padding: 20px 25px;
    line-height: 1.6;
}

/* SECTION TITLES */
.section-title {
    font-weight: 700;
    margin-bottom: 10px;
    color: var(--text-dark);
}

.section-subtitle {
    color: #888;
    font-weight: 400;
    margin-bottom: 50px;
}
</style>

<section class="modern-hero">
    <div class="container position-relative z-1">
        <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill fw-bold text-uppercase"
            style="letter-spacing: 1px; font-size: 0.8rem;">Innovation Hub</span>
        <h1 class="hero-title">Relevant Technologies</h1>
        <p class="hero-subtitle">Revive. Refresh. Re-imagine Your Tech.</p>

        <div class="d-flex justify-content-center flex-wrap gap-3">
            <a href="<?= \Yii::$app->request->baseurl ?>/site/shop" class="btn btn-glass-hero">
                <i class="fas fa-rocket me-2"></i> Start Shopping
            </a>
            <a href="<?= \Yii::$app->request->baseurl ?>/site/promotions" class="btn btn-glass-hero"
                style="background: white; color: var(--primary-color);">
                <i class="fas fa-tags me-2"></i> Shop Promotions
            </a>
        </div>
    </div>
</section>

<section class="container mb-5" style="margin-top: -80px; position: relative; z-index: 2;">
    <div class="row g-4 justify-content-center">
        <div class="col-6 col-md-3">
            <a href="<?= \Yii::$app->request->baseurl ?>/site/repairs" class="text-decoration-none">
                <div class="solution-card text-center">
                    <div class="solution-icon"><i class="fas fa-tools"></i></div>
                    <h5 class="fw-bold text-dark mb-0">Repairs & Upgrades</h5>
                    <small class="text-muted">Hardware</small>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?= \Yii::$app->request->baseurl ?>/site/shop" class="text-decoration-none">
                <div class="solution-card text-center">
                    <div class="solution-icon"><i class="fas fa-shopping-bag"></i></div>
                    <h5 class="fw-bold text-dark mb-0">Tech Shop</h5>
                    <small class="text-muted">Buy Devices</small>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?= \Yii::$app->request->baseurl ?>/site/software" class="text-decoration-none">
                <div class="solution-card text-center">
                    <div class="solution-icon"><i class="fas fa-desktop"></i></div>
                    <h5 class="fw-bold text-dark mb-0">Software</h5>
                    <small class="text-muted">Installs & Support</small>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="#" class="text-decoration-none">
                <div class="solution-card text-center">
                    <div class="solution-icon"><i class="fas fa-headset"></i></div>
                    <h5 class="fw-bold text-dark mb-0">Support</h5>
                    <small class="text-muted">Expert Help</small>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="py-5 text-center">
    <div class="container">
        <h2 class="section-title">Shop By Category</h2>
        <p class="section-subtitle">Browse our wide range of premium tech products</p>

        <div class="row g-4">
            <?php foreach($categories as $category){ ?>
            <div class="col-12 col-sm-6 col-md-3">
                <a href="<?= Yii::$app->request->baseUrl . '/site/shop?category=' . $category->id ?>"
                    class="text-decoration-none">
                    <div class="card category-card h-100">
                        <div style="overflow: hidden;">
                            <img src="<?= \Yii::$app->request->baseurl ?>/uploads/category_back_pictures/<?= $category->id ?>/<?= $category->image_url ?>"
                                class="category-img" alt="<?= Html::encode($category->name) ?>" height="300">
                        </div>
                        <div class="category-overlay">
                            <?= Html::encode($category->name) ?> <i
                                class="fas fa-arrow-right ms-1 text-primary small"></i>
                        </div>
                    </div>
                </a>
            </div>
            <?php }?>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">New At Relevant Tech</h2>
            <p class="section-subtitle">Discover the latest arrivals and payment solutions</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <a href="<?= Yii::$app->request->baseUrl . '/site/shop?category=' . 18 ?>" class="text-decoration-none">
                    <div class="card promo-card promo-bg-1 shadow-lg">
                        <div class="row align-items-center h-100">
                            <div class="col-7">
                                <span class="badge bg-warning text-dark mb-2">New Arrival</span>
                                <h3 class="fw-bold mb-3">Latest Smartphones</h3>
                                <p class="opacity-75 mb-0">Upgrade to the latest tech. Stay connected with our new
                                    catalog.</p>
                            </div>
                            <div class="col-5 text-center">
                                <img src="<?= \Yii::$app->request->baseurl ?>/images/phones.png" alt="Phones"
                                    class="img-fluid promo-img" style="max-height: 220px;">
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-6">
                <a href="https://payflex.co.za/how-it-works/" class="text-decoration-none">
                    <div class="card promo-card promo-bg-2 shadow-lg">
                        <div class="row align-items-center h-100">
                            <div class="col-7">
                                <span class="badge bg-white text-primary mb-2">0% Interest</span>
                                <h3 class="fw-bold mb-3">Payflex Payments</h3>
                                <p class="opacity-75 mb-0">Buy now, pay later in 4 interest-free installments.</p>
                            </div>
                            <div class="col-5 text-center">
                                <img src="<?= \Yii::$app->request->baseurl ?>/images/payflex.png" alt="Payflex"
                                    class="img-fluid promo-img" style="max-height: 180px;">
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="section-title">How can we help?</h2>
                <p class="section-subtitle">Answers to common questions about our services</p>

                <div class="accordion text-start" id="accordionExample">

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne">
                                <i class="fas fa-tools me-3 text-primary"></i> Do you replace Broken Screens?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                We offer screen replacement for all laptop brands. Bring your laptop to our shop for
                                assessment and you will receive a quotation.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo">
                                <i class="fas fa-shopping-cart me-3 text-primary"></i> Can I buy from Relevant
                                Technologies Online?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                You can now buy laptops, parts, bags, and accessories from Relevant Technologies
                                Techshop. Scroll to our menu and click on Techshop or click the category you are looking
                                for to start shopping.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree">
                                <i class="fas fa-battery-full me-3 text-primary"></i> Do you sell laptop batteries?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                We offer battery replacement for all laptop brands. Bring your laptop to our shop for
                                assessment and you will receive a quotation.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFour">
                                <i class="fas fa-tachometer-alt me-3 text-primary"></i> What do I do if my laptop is
                                slow?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                The performance of a computer is determined by its different parts. We offer Performance
                                upgrade services (SSD upgrades, RAM upgrades) for all laptop Brands. Bring your laptop
                                to our shop for assessment.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFive">
                                <i class="fas fa-exchange-alt me-3 text-primary"></i> Can I trade in my laptop?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                We currently <strong>Do Not Buy</strong> or <strong>Accept trade-ins</strong> of
                                laptops, parts and accessories.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>