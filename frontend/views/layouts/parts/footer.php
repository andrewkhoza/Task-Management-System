<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
/* 1. PREVENT CONTENT OVERLAP */
body {
    padding-bottom: 60px;
    /* Same height as footer */
}

/* 2. FOOTER STYLING */
.footer {
    position: fixed;
    /* Fixes it to the bottom of the viewport */
    bottom: 0;
    right: 0;
    left: 260px;
    /* Matches Sidebar Width */
    height: 60px;
    background-color: #ffffff;
    border-top: 1px solid #eff2f7;
    padding: 20px 24px;
    color: #74788d;
    font-family: 'Outfit', sans-serif;
    font-size: 0.85rem;
    transition: left 0.2s;
    /* Smooth slide when sidebar toggles */
    z-index: 1000;
    /* Ensures it sits above page content */
}

/* Adjust for mobile/collapsed sidebar */
@media (max-width: 991.98px) {
    .footer {
        left: 0;
        /* Full width on mobile */
    }
}

.footer-link {
    color: #74788d;
    text-decoration: none;
    font-weight: 600;
    transition: 0.2s;
}

.footer-link:hover {
    color: #007bce;
}
</style>

<footer class="footer">
    <div class="container-fluid">
        <div class="row align-items-center">

            <div class="col-sm-6">
                <?= date('Y') ?> © <strong>Figgup Projects</strong>.
            </div>

            <div class="col-sm-6">
                <div class="text-sm-end d-none d-sm-block">
                    Designed & Developed by
                    <a href="#" target="_blank" class="footer-link">Genesis Digital Solutions</a>
                </div>
            </div>

        </div>
    </div>
</footer>