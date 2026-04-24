<?php

use yii\helpers\Html;
use kartik\widgets\ActiveForm;

$this->title = 'Contact Us | ' . Yii::$app->params['siteName'];
$this->params['topmenu'] = 'Contact Us';
?>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --primary-color: #007bce;
    --primary-dark: #005c99;
    --bg-light: #f8f9fc;
    --text-dark: #1e272e;
    --card-radius: 20px;
}

body {
    font-family: 'Outfit', sans-serif;
    background-color: var(--bg-light);
    color: var(--text-dark);
}

/* HERO SECTION */
.modern-hero {
    background: linear-gradient(135deg, #007bce 0%, #005c99 100%);
    color: white;
    padding: 100px 0 120px;
    /* Extra padding bottom for overlap */
    border-radius: 0 0 30px 30px;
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
    font-size: 3rem;
    margin-bottom: 1rem;
    letter-spacing: -1px;
}

.hero-subtitle {
    font-weight: 300;
    font-size: 1.2rem;
    opacity: 0.9;
}

/* CONTACT CARD WRAPPER */
.contact-wrapper {
    margin-top: -80px;
    /* Pull up over hero */
    position: relative;
    z-index: 10;
    margin-bottom: 60px;
    animation: fadeInUp 0.8s ease-out;
}

.contact-card {
    border: none;
    border-radius: var(--card-radius);
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
    background: white;
}

/* LEFT INFO PANEL */
.info-panel {
    background: var(--primary-dark);
    color: white;
    padding: 50px 40px;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

/* Decorative circles */
.circle-deco {
    position: absolute;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.c1 {
    width: 150px;
    height: 150px;
    bottom: -50px;
    right: -50px;
}

.c2 {
    width: 80px;
    height: 80px;
    top: 30px;
    left: -20px;
}

.info-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 30px;
    position: relative;
    z-index: 2;
}

.info-icon {
    width: 50px;
    height: 50px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.info-text h6 {
    font-weight: 600;
    margin-bottom: 5px;
    opacity: 0.9;
}

.info-text p {
    font-size: 0.95rem;
    opacity: 0.8;
    margin: 0;
    line-height: 1.5;
}

/* RIGHT FORM PANEL */
.form-panel {
    padding: 50px 40px;
    background: white;
}

.form-title {
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 5px;
}

.form-subtitle {
    color: #888;
    font-size: 0.95rem;
    margin-bottom: 30px;
}

/* FORM INPUTS */
.form-control,
.form-select {
    border: 1px solid #eee;
    background-color: #fcfcfc;
    border-radius: 12px;
    padding: 12px 15px;
    font-size: 0.95rem;
    margin-bottom: 5px;
    /* Spacing handled by form-group usually, but safe to have */
    transition: all 0.3s;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 4px rgba(0, 123, 206, 0.1);
    background-color: white;
}

.form-label {
    font-weight: 500;
    font-size: 0.9rem;
    color: var(--text-dark);
    margin-bottom: 8px;
    margin-top: 10px;
}

/* BUTTON */
.btn-submit {
    background: var(--primary-color);
    color: white;
    border: none;
    border-radius: 12px;
    padding: 14px;
    font-weight: 600;
    letter-spacing: 0.5px;
    width: 100%;
    transition: 0.3s;
    margin-top: 10px;
}

.btn-submit:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0, 123, 206, 0.2);
    color: white;
}

/* ANIMATIONS */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<section class="modern-hero">
    <div class="container position-relative z-1">
        <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill fw-bold text-uppercase"
            style="letter-spacing: 1px; font-size: 0.8rem;">Support Center</span>
        <h1 class="hero-title">Get In Touch</h1>
        <p class="hero-subtitle">Revive. Refresh. Re-imagine Your Tech.</p>
    </div>
</section>

<div class="container contact-wrapper">
    <div class="card contact-card">
        <div class="row g-0">

            <div class="col-lg-5 info-panel">
                <div class="circle-deco c1"></div>
                <div class="circle-deco c2"></div>

                <div class="mb-5 position-relative z-2">
                    <h3 class="fw-bold mb-2">Contact Information</h3>
                    <p class="opacity-75">Fill out the form or contact us directly via the details below.</p>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                    <div class="info-text">
                        <h6>Phone</h6>
                        <p>+27 67 676 5757</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div class="info-text">
                        <h6>Email</h6>
                        <p>admin@rtechsa.com</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="info-text">
                        <h6>Location</h6>
                        <p>HG 02 Absa Square Building 20 Paul Kruger Street<br>Mbombela, South Africa</p>
                    </div>
                </div>

                <div class="mt-auto pt-4 position-relative z-2 d-flex gap-3">
                    <a href="#" class="text-white opacity-75 hover-opacity-100"><i
                            class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-white opacity-75 hover-opacity-100"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-white opacity-75 hover-opacity-100"><i
                            class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-white opacity-75 hover-opacity-100"><i
                            class="fab fa-linkedin fa-lg"></i></a>
                </div>
            </div>

            <div class="col-lg-7 form-panel">
                <?php $form = ActiveForm::begin([
                    'id' => 'contact-form', // This MUST match the JS selector
                    'options' => ['class' => 'needs-validation']
                ]); ?>

                <h4 class="form-title">Send us a Message</h4>
                <p class="form-subtitle">How can we help you today?</p>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'name')->textInput([
                            'placeholder' => 'Relevant Technologies',
                            'class' => 'form-control'
                        ])->label('Full Name', ['class' => 'form-label']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'phone')->textInput([
                            'placeholder' => '067 676 5757',
                            'class' => 'form-control',
                            'type' => 'tel', // Triggers numeric keypad on mobile
                            'oninput' => "this.value = this.value.replace(/[^0-9]/g, '')" // Removes non-digits immediately
                        ])->label('Phone Number', ['class' => 'form-label']) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'email')->textInput([
                            'placeholder' => 'admin@rtechsa.com',
                            'class' => 'form-control'
                        ])->label('Email Address', ['class' => 'form-label']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'type')->dropDownList([
                            'Sales' => 'Sales Inquiry',
                            'Repairs' => 'Repair Service',
                            'Support' => 'Technical Support',
                            'Other' => 'Other'
                        ], ['class' => 'form-select'])->label('Subject', ['class' => 'form-label']) ?>
                    </div>
                </div>

                <?= $form->field($model, 'message')->textarea([
                    'rows' => 4,
                    'placeholder' => 'Tell us more about your request...',
                    'class' => 'form-control'
                ])->label('Message', ['class' => 'form-label']) ?>

                <div class="mt-3">
                    <?= Html::submitButton('<i class="fas fa-paper-plane me-2"></i> Send Message', [
                        'class' => 'btn-submit'
                    ]) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>

        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php 
$this->registerJs("
$('#contact-form').on('beforeSubmit', function (e) {
    var form = $(this);
    var submitButton = form.find('.btn-submit');
    
    // 1. Show the Spinner & Disable Button
    submitButton.prop('disabled', true).html('<i class=\"fas fa-spinner fa-spin me-2\"></i> Sending...');

    $.ajax({
        url: form.attr('action'),
        type: 'post',
        data: form.serialize(),
        success: function (res) {
            if (res.success) {
                // 2. Success Scenario
                Swal.fire({
                    title: 'Sent!',
                    text: res.message,
                    icon: 'success',
                    confirmButtonColor: '#007bce'
                }).then(function() {
                    // Reset form or redirect
                    form[0].reset();
                    submitButton.prop('disabled', false).html('<i class=\"fas fa-paper-plane me-2\"></i> Send Message');
                });
            } else {
                // 3. Error Scenario (Validation or System)
                Swal.fire('Error', res.message, 'error');
                
                // Show validation errors on the inputs
                if (res.errors) {
                    form.yiiActiveForm('updateMessages', res.errors, true);
                }
                
                // Reset button so they can try again
                submitButton.prop('disabled', false).html('<i class=\"fas fa-paper-plane me-2\"></i> Send Message');
            }
        },
        error: function () {
            Swal.fire('Error', 'Internal Server Error. Please try again later.', 'error');
            submitButton.prop('disabled', false).html('<i class=\"fas fa-paper-plane me-2\"></i> Send Message');
        }
    });
    
    return false; // Prevent the 'Normal' submit that causes the raw JSON screen
});
"); 
?>