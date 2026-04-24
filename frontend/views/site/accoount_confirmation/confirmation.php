<?php

use yii\helpers\Html;
use frontend\widgets\Alert;

/* Assumed $user is passed from controller, as per your original code */

$this->title = 'Confirmation Needed | ' . Yii::$app->params['siteName'];
$this->params['topmenu'] = 'Confirmation Needed';
?>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --primary-color: rgb(247, 148, 29);
    --primary-hover: rgb(247, 148, 29);
    --text-dark: rgb(247, 148, 29);
    --card-radius: 24px;
    --success-color: #2ecc71;
}


body {
    font-family: 'Outfit', sans-serif;
    background-color: #f8f9fc;
}

/* FULL SCREEN BACKGROUND */
.auth-bg {
    min-height: 100vh;
    background: url('<?= \Yii::$app->request->baseUrl ?>/images/login.jpg') no-repeat center center;
    background-size: cover;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 15px;
}

/* Dark Overlay */
.auth-bg::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 23, 42, 0.6);
    z-index: 1;
}

/* GLASS CARD */
.auth-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(12px);
    border-radius: var(--card-radius);
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    border: 1px solid rgba(255, 255, 255, 0.5);
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 500px;
    overflow: hidden;
    text-align: center;
}

/* HEADER */
.auth-header {
    padding: 40px 30px 10px;
}

/* ICON ANIMATION */
.icon-wrapper {
    width: 80px;
    height: 80px;
    background: rgba(14, 165, 233, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: var(--info-color);
    font-size: 2.5rem;
    position: relative;
}

/* Subtle pulse effect */
.icon-wrapper::after {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    border: 2px solid var(--info-color);
    opacity: 0;
    animation: pulse-ring 2s infinite;
}

.auth-title {
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 10px;
    font-size: 1.5rem;
}

.auth-text {
    color: #64748b;
    font-size: 1rem;
    line-height: 1.6;
    margin-bottom: 30px;
}

/* FORM BODY */
.auth-body {
    padding: 0 40px 40px;
}

/* BUTTONS */
.btn-resend {
    background: var(--info-color);
    color: white;
    font-weight: 600;
    border-radius: 12px;
    padding: 14px;
    width: 100%;
    border: none;
    transition: 0.3s;
    font-size: 1.1rem;
    display: inline-block;
    text-decoration: none;
    box-shadow: 0 4px 15px rgba(14, 165, 233, 0.3);
}

.btn-resend:hover {
    background: #0284c7;
    /* Darker blue */
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(14, 165, 233, 0.4);
    color: white;
}

.btn-back {
    color: #64748b;
    text-decoration: none;
    font-size: 0.9rem;
    margin-top: 20px;
    display: inline-block;
    transition: 0.2s;
}

.btn-back:hover {
    color: var(--text-dark);
}

/* ANIMATED BUBBLES */
.bg-circles {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: 0;
}

.bg-circles li {
    position: absolute;
    display: block;
    list-style: none;
    width: 20px;
    height: 20px;
    background: rgba(255, 255, 255, 0.2);
    animation: floatUp 25s linear infinite;
    bottom: -150px;
}

.bg-circles li:nth-child(1) {
    left: 25%;
    width: 80px;
    height: 80px;
    animation-delay: 0s;
}

.bg-circles li:nth-child(2) {
    left: 10%;
    width: 20px;
    height: 20px;
    animation-delay: 2s;
    animation-duration: 12s;
}

.bg-circles li:nth-child(3) {
    left: 70%;
    width: 20px;
    height: 20px;
    animation-delay: 4s;
}

@keyframes floatUp {
    0% {
        transform: translateY(0) rotate(0deg);
        opacity: 1;
    }

    100% {
        transform: translateY(-1000px) rotate(720deg);
        opacity: 0;
    }
}

@keyframes pulse-ring {
    0% {
        transform: scale(0.8);
        opacity: 0.5;
    }

    100% {
        transform: scale(1.3);
        opacity: 0;
    }
}
</style>

<div class="auth-bg">

    <ul class="bg-circles">
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
    </ul>

    <div class="auth-card">

        <div class="auth-header">
            <div class="icon-wrapper">
                <i class="fas fa-envelope"></i>
            </div>

            <h4 class="auth-title">Verify Your Email</h4>

            <div class="auth-text">
                <p>We've sent a confirmation link to your email address. Please click the link to activate your account.
                </p>
                <p class="small text-muted mb-0">Can't find it? Check your spam folder.</p>
            </div>
        </div>

        <div class="auth-body">
            <?= Alert::widget() ?>

            <?php 
                // Ensure $user exists before accessing properties to prevent errors
                if (isset($user)) {
                    $resendUrl = \Yii::$app->request->baseurl . '/site/resend-email2?di=5' . $user->id . '&token=' . md5($user->id) . '&mdf=' . $user->email;
                } else {
                    $resendUrl = '#'; // Fallback if user data is missing
                }
            ?>

            <a href="<?= $resendUrl ?>" class="btn-resend">
                <i class="fas fa-paper-plane me-2"></i> Resend Confirmation Email
            </a>

            <div class="mt-3">
                <a href="<?= \Yii::$app->request->baseurl ?>/site/login" class="btn-back">
                    Back to Sign In
                </a>
            </div>
        </div>
    </div>
</div>