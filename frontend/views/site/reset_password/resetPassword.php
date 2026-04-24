<?php
use yii\helpers\Html;
use kartik\form\ActiveForm;
use frontend\widgets\Alert;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap4\ActiveForm */
/* @var $model \frontend\models\ResetPasswordForm */

$this->title = 'Reset Password | ' . Yii::$app->params['siteName'];
?>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --primary-color: rgb(247, 148, 29);
    --primary-hover: rgb(247, 148, 29);
    --text-dark: #1e272e;
    --card-radius: 24px;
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
}

/* HEADER */
.auth-header {
    text-align: center;
    padding: 40px 30px 10px;
}

.auth-logo {
    height: 60px;
    margin-bottom: 20px;
}

.auth-title {
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 5px;
    font-size: 1.5rem;
}

.auth-subtitle {
    color: #64748b;
    font-size: 0.95rem;
}

/* FORM BODY */
.auth-body {
    padding: 30px 40px 40px;
}

/* INPUT STYLING */
.input-group-text {
    background: white;
    border-right: none;
    border-color: #e2e8f0;
    color: #94a3b8;
    border-radius: 12px 0 0 12px;
    padding-left: 15px;
}

.form-control {
    border-left: none;
    border-color: #e2e8f0;
    border-radius: 0 12px 12px 0;
    padding: 12px 15px;
    font-size: 0.95rem;
    height: 50px;
}

.form-control:focus {
    box-shadow: none;
    border-color: var(--primary-color);
}

.input-group:focus-within .input-group-text,
.input-group:focus-within .form-control {
    border-color: var(--primary-color);
}

.input-group:focus-within .input-group-text {
    color: var(--primary-color);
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
    margin-top: 10px;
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
            <a href="<?= \Yii::$app->request->baseurl ?>/">
                <img src="<?= \Yii::$app->request->baseUrl ?>/images/rtech-logo-1.png" alt="Relevant Tech"
                    class="auth-logo">
            </a>
            <h4 class="auth-title">Reset Password</h4>
            <p class="auth-subtitle">Create a new, secure password for your account.</p>
        </div>

        <div class="auth-body">
            <?= Alert::widget() ?>

            <?php $form = ActiveForm::begin([
                'id' => 'reset-password-form',
                'options' => ['class' => 'form-horizontal'],
            ]); ?>

            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <?= $form->field($model, 'password')->passwordInput([
                        'class' => 'form-control',
                        'placeholder' => 'New Password',
                        'id' => 'new_password'
                    ])->label(false) ?>
                    <span class="input-group-text border-left-0"
                        style="border-radius: 0 12px 12px 0; border-left: none; cursor: pointer;"
                        onclick="togglePass('new_password', this)">
                        <i class="fas fa-eye text-muted"></i>
                    </span>
                </div>
            </div>

            <div class="mb-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                    <?= $form->field($model, 'password2')->passwordInput([
                        'class' => 'form-control',
                        'placeholder' => 'Confirm New Password',
                        'id' => 'confirm_password'
                    ])->label(false) ?>
                    <span class="input-group-text border-left-0"
                        style="border-radius: 0 12px 12px 0; border-left: none; cursor: pointer;"
                        onclick="togglePass('confirm_password', this)">
                        <i class="fas fa-eye text-muted"></i>
                    </span>
                </div>
                <div class="form-text text-muted small fst-italic mt-2">
                    Password must be at least 6 characters with uppercase, number & special char.
                </div>
            </div>

            <div class="form-group">
                <?= Html::submitButton('Set New Password', ['class' => 'btn-auth']) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <div class="text-center mt-4">
                <a href="<?= \Yii::$app->request->baseUrl ?>/site/login"
                    class="text-decoration-none text-muted small hover-primary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Login
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function togglePass(inputId, iconSpan) {
    const input = document.getElementById(inputId);
    const icon = iconSpan.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>