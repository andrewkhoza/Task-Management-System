<?php
use app\models\UserInfo;
use common\models\User;
use yii\helpers\Html;
use yii\helpers\Url;

$user = User::findOne(\Yii::$app->user->id);
$userinfo = UserInfo::findOne(['user_id' => \Yii::$app->user->id]);
?>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --header-bg: #ffffff;
    --header-height: 70px;
    --text-default: #555b6d;
    --primary-color: #F7941D;
    --border-color: #f1f1f1;
    --logo-box-width: 260px;
}

body {
    font-family: 'Outfit', sans-serif;
}

/* TOPBAR CONTAINER */
#page-topbar {
    position: fixed;
    top: 0;
    right: 0;
    left: 0;
    z-index: 1002;
    background-color: var(--header-bg);
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.04);
    height: var(--header-height);
    transition: all 0.2s;
}

.navbar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 0 auto;
    height: var(--header-height);
    padding: 0 20px 0 0;
}

/* LOGO BOX - FIXED WIDTH ON DESKTOP */
.navbar-brand-box {
    width: var(--logo-box-width);
    background: var(--header-bg);
    text-align: center;
    padding: 0 15px;
    height: var(--header-height);
    display: flex;
    align-items: center;
    justify-content: center;
    border-right: 1px solid var(--border-color);
    transition: width 0.3s;
}

.logo {
    line-height: 70px;
    text-decoration: none;
    display: block;
}

.logo img {
    height: 65px;
    width: auto;
}

/* LOGO VISIBILITY LOGIC */
.logo-sm {
    display: none;
}

/* Hide small logo by default */
.logo-lg {
    display: block;
}

/* Show large logo by default */

/* HAMBURGER BUTTON */
.btn-header-item {
    font-size: 20px;
    color: var(--text-default);
    border: none;
    background: transparent;
    height: var(--header-height);
    width: 60px;
    cursor: pointer;
    transition: 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-header-item:hover {
    color: var(--primary-color);
    background-color: #f8f9fa;
}

/* USER PROFILE */
.header-profile-user {
    height: 36px;
    width: 36px;
    background-color: #f3f6f9;
    padding: 3px;
    border-radius: 50%;
    object-fit: cover;
    color: var(--primary-color);
    border: 1px solid #e2e5e8;
}

.user-name-text {
    font-weight: 600;
    font-size: 0.9rem;
    margin-left: 8px;
    color: #495057;
    vertical-align: middle;
}

/* DROPDOWN MENU */
.dropdown-menu {
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border: none;
    border-radius: 12px;
    padding: 8px 0;
    min-width: 180px;
    animation: fadeDown 0.2s ease-out;
}

.dropdown-item {
    padding: 8px 20px;
    font-size: 0.9rem;
    color: #333;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: 0.2s;
}

.dropdown-item i {
    font-size: 1.1rem;
    color: #74788d;
    width: 20px;
    text-align: center;
}

.dropdown-item:hover {
    background-color: rgba(0, 123, 206, 0.06);
    color: var(--primary-color);
}

.dropdown-item:hover i {
    color: var(--primary-color);
}

.dropdown-item.text-danger:hover {
    background-color: #fef2f2;
    color: #dc2626;
}

.dropdown-item.text-danger i {
    color: #dc2626;
}

.dropdown-divider {
    border-top-color: #eff2f7;
    margin: 8px 0;
}

@keyframes fadeDown {
    from {
        opacity: 0;
        transform: translateY(10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* RESPONSIVE LOGO SWITCHING */
@media (max-width: 991px) {
    .navbar-brand-box {
        width: 70px;
        /* Shrink width on mobile */
        border-right: none;
        padding: 0;
    }

    .logo-lg {
        display: none !important;
    }

    /* Hide Large Text/Logo */
    .logo-sm {
        display: block !important;
    }

    /* Show Icon Logo */

    .user-name-text {
        display: none;
    }

    /* Hide user name on mobile */

    .logo img {
        height: 30px;
    }

    /* Smaller image on mobile */
}
</style>

<header id="page-topbar">
    <div class="navbar-header">

        <div class="d-flex align-items-center">

            <div class="navbar-brand-box">
                <a href="<?= \Yii::$app->request->baseurl ?>/" class="logo">
                    <span class="logo-sm">
                        <img src="<?= \Yii::$app->request->baseurl ?>/images/title-favicon.png" alt="RTech">
                    </span>
                    <span class="logo-lg">
                        <img src="<?= \Yii::$app->request->baseurl ?>/images/rtech-logo-admin.png" alt="Relevant Tech">
                    </span>
                </a>
            </div>

            <button type="button" class="btn-header-item" id="vertical-menu-btn">
                <i class="fa fa-fw fa-bars"></i>
            </button>

        </div>

        <div class="d-flex align-items-center">

            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item bg-transparent border-0 d-flex align-items-center"
                    id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                    <div class="header-profile-user d-flex align-items-center justify-content-center">
                        <i class="fa fa-user"></i>
                    </div>

                    <span class="d-none d-xl-inline-block ms-2 fw-medium user-name-text">
                        <?= Html::encode($userinfo->name . " " . $userinfo->lastname) ?>
                    </span>

                    <i class="fa fa-chevron-down d-none d-xl-inline-block ms-1"
                        style="font-size: 0.7rem; color: #999;"></i>
                </button>

                <div class="dropdown-menu dropdown-menu-end">
                    <h6 class="dropdown-header text-muted text-uppercase small px-3 py-2">
                        Account
                    </h6>
                    <a class="dropdown-item text-danger" href="<?= \Yii::$app->request->baseurl ?>/site/logout">
                        <i data-feather="log-out" class="align-middle me-1"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</header>