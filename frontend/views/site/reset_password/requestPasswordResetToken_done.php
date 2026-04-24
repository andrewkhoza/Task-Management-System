<?php
use yii\helpers\Html;
use frontend\widgets\Alert;

/* @var $this yii\web\View */

$this->title = 'Check Your Email | ' . Yii::$app->params['siteName'];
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
    background: url('<?= \Yii::$app->request->baseUrl ?>/images/login.png') no-repeat center center;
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
    /* Dark blue-grey overlay */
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
    max-width: 480px;
    overflow: hidden;
    text-align: center;
}

/* HEADER */
.auth-header {
    padding: 40px 30px 10px;
}

/* SUCCESS ICON ANIMATION */
.success-icon-wrapper {
    width: 80px;
    height: 80px;
    background: rgba(46, 204, 113, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: var(--success-color);
    font-size: 2.5rem;
    animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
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

/* BUTTON */
.btn-auth {
    background: var(--primary-color);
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
}

.btn-auth:hover {
    background: var(--primary-hover);
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0, 123, 206, 0.2);
    color: white;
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

.bg-circles li:nth-child(4) {
    left: 40%;
    width: 60px;
    height: 60px;
    animation-delay: 0s;
    animation-duration: 18s;
}

.bg-circles li:nth-child(5) {
    left: 65%;
    width: 20px;
    height: 20px;
    animation-delay: 0s;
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

@keyframes popIn {
    0% {
        transform: scale(0);
        opacity: 0;
    }

    100% {
        transform: scale(1);
        opacity: 1;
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
            <div class="success-icon-wrapper">
                <i class="fas fa-envelope-open-text"></i>
            </div>

            <h4 class="auth-title">Email Sent!</h4>

            <div class="auth-text">
                <p>We have sent a password reset link to your email address. Please check your inbox (and spam folder)
                    to proceed.</p>
            </div>
        </div>

        <div class="auth-body">
            <?= Alert::widget() ?>

            <a href="<?= \Yii::$app->request->baseurl ?>/site/login" class="btn-auth">
                Return to Sign In
            </a>

            <div class="mt-4">
                <small class="text-muted">Didn't receive it? <a
                        href="<?= \Yii::$app->request->baseUrl ?>/site/request-password-reset"
                        class="text-primary text-decoration-none fw-bold">Try again</a></small>
            </div>
        </div>
    </div>
</div>