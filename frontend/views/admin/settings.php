<?php
use yii\helpers\Html;
use kartik\form\ActiveForm;
use frontend\widgets\Alert;

$this->title = 'Global System Settings';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title"><?= Html::encode($this->title) ?></h4>
            <div class="d-flex align-items-center">
            </div>
        </div>
        <div class="col-7 align-self-center">
            <div class="d-flex no-block justify-content-end align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item active" aria-current="page"><?= Html::encode($this->title) ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<div class="col-12" style="padding:0 20px;">
    <?= Alert::widget() ?>
</div>
<div class="card card-body">

    <div class="row">
        <div class="col-12">

            <div class="card">
                <div class="card-body">

                    <?php $form = ActiveForm::begin(); ?>

                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="text-muted mb-3">General Information</h5>
                            <?= $form->field($model, 'system_name')->textInput(['maxlength' => true]) ?>

                            <?= $form->field($model, 'system_email')->textInput(['maxlength' => true]) 
                                ->hint('This email will be used as the "Sender" for system notifications.') ?>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-muted mb-3">Security & Timeouts</h5>
                            <?= $form->field($model, 'inactive_time')->textInput(['type' => 'number']) 
                                ->hint('Users will be logged out automatically after this many minutes of inactivity.') ?>
                        </div>

                        <div class="col-md-6">
                            <h5 class="text-muted mb-3">Accountability Rules</h5>
                            <?= $form->field($model, 'max_strikes')->textInput(['type' => 'number']) 
                                ->hint('The number of strikes allowed before an employee account is automatically blocked.') ?>
                        </div>
                    </div>

                    <div class="form-group mt-4 text-end">
                        <?= Html::submitButton('<i class="fas fa-save"></i> Save Changes', ['class' => 'btn btn-success btn-lg']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>
        </div>
    </div>
</div>