<?php

use yii\helpers\Html;
use frontend\widgets\Alert;

$this->title = 'Confirmation Needed | ' . Yii::$app->params['siteName'];
$this->params['topmenu'] = 'Confirmation Needed';
?>

<div class="row g-0">
    <div class="col-12">
        <div class="auth-bg p-4 d-flex"
            style="position: relative; height: 100vh; background:url(<?= \Yii::$app->request->baseUrl ?>/images/login.png) no-repeat center center; background-size: cover;">
            <div class="col-xxl-6 col-lg-8 col-md-8 offset-xxl-3 offset-lg-2 offset-md-2 col-12 pt-5"
                style="z-index: 2;">
                <div class="d-flex card"
                    style="background-color: #fff; border: 1px solid #003366; border-radius: 16px;">
                    <div class="w-100 card-header p-1" style="text-align: center; border-top-left-radius: 14px; border-top-right-radius: 14px; border: none;
                                box-shadow: 0 0.2rem 0.5rem rgba(18, 38, 63, 0.3);
                                background: linear-gradient(90deg, #00AEEF 30%, #007FA3 100%);">
                        <a href="<?= \Yii::$app->request->baseUrl ?>/">
                            <img src="<?= \Yii::$app->request->baseUrl ?>/images/rtech-logo-1.png" alt="Logo"
                                height="80">
                        </a>
                    </div>
                    <div class="w-100 card-body">
                        <div class="d-flex p-5 pt-1 pb-2 flex-column h-100">
                            <div class="auth-content my-auto">
                                <div class="text-center">
                                    <h5 class="mb-3">Account Confirmation</h5>

                                    <?= Alert::widget() ?>

                                    <p class="mb-3">
                                        A message with a confirmation link has been sent to your email address.<br><br>
                                        Please follow the link to activate your account. Remember to check your spam
                                        folder if you can't find the email in your inbox.
                                    </p>

                                    <p>
                                        If you did not receive the email, please click below to resend.<br />
                                        <br />
                                        <a href="<?= \Yii::$app->request->baseurl ?>/site/resend-email?di=5<?= $user->id ?>&cmdV=<?= md5($user->id) ?>&mdf=<?= $user->email ?>"
                                            class="btn" style="background-color: #D32F2F; color: white;">Resend
                                            Email</a>
                                    </p>

                                    <p>
                                        Please contact us using the below details should you require any assistance.
                                    </p>
                                    <div class="form-group m-b-0 m-t-10">
                                        <div class="col-sm-12 text-center">
                                            <a href="<?= \Yii::$app->request->baseurl ?>/site/login"
                                                class="btn btn-block btn-lg"
                                                style="background-color: #003366; color: white;"><b>Contact Us</b></a>
                                        </div>
                                        <div class="col-sm-12 text-center" style="margin-top: 15px;">
                                            <a href="<?= \Yii::$app->request->baseurl ?>/site/login"
                                                class="btn btn-block btn-lg"
                                                style="background-color: #7CB342; color: white;"><b>SIGN IN</b></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <ul class="bg-bubbles" style="z-index: 0;">
                <li></li>
                <li></li>
                <li></li>
                <li></li>
                <li></li>
                <li></li>
                <li></li>
                <li></li>
                <li></li>
                <li></li>
            </ul>
        </div>
    </div>
</div>