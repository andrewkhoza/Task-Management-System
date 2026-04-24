<?php

use yii\helpers\Html;
use kartik\form\ActiveForm;
use frontend\widgets\Alert;
use yii\helpers\ArrayHelper;
use common\models\User; // Ensure you have this for the dropdowns
use kartik\widgets\Select2;
use app\models\UserInfo;
use kartik\widgets\DatePicker;



/* @var $this yii\web\View */
/* @var $model app\models\Task */
/* @var $form yii\widgets\ActiveForm */

?>
<div class="card card-body">
    <div class="row">
        <div class="col-12">

            <?php $form = ActiveForm::begin(); ?>

            <div class="row">
                <div class="col-md-12">
                    <h5 class="text-muted mb-3">General Information</h5>

                    <div class="row">
                        <div class="col-md-8">
                            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
                        </div>
                        <div class="col-md-4">
                            <?= $form->field($model, 'priority')->dropDownlist(
                                [
                                    'Low'=>'Low',
                                    'Medium'=>'Medium',
                                    'High'=>'High',
                                    'Urgent'=>'Urgent',

                                ],
                                ['prompt'=>'Choose priority level...']

                            ) ?>
                        </div>
                    </div>

                    <?= $form->field($model, 'description')->textArea(['maxlength' => true]) ?>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-6">
                    <h5 class="text-muted mb-3">Assignment</h5>
                    <div class="mb-4">
                        <?php if(Yii::$app->user->identity->role == 10){ ?>
                        <?= $form->field($model, 'employee_id')->widget(Select2::classname(), [
                            'data' => ArrayHelper::map(
                                UserInfo::find()
                                    ->joinWith('user')
                                    ->andWhere(['user.status' => 10])
                                    ->all(), 
                                'id', 
                                function($model){
                                    return $model->name . ' ' . $model->lastname;
                                }
                                ),
                                'options' => ['placeholder' => 'Select user...', 'id' => 'user-name'],
                                'pluginOptions' => ['allowClear' => true],
                            ])->label('Select User') 
                        ?>
                        <?php } else { ?>
                        <?= $form->field($model, 'employee_id')->widget(Select2::classname(), [
                        'data' => ArrayHelper::map(UserInfo::find()
                            ->joinWith('user')
                            ->where(['user.role' => [20, 30, 40]]) // Adjust roles as needed
                            ->andWhere(['user.status' => 10])
                            ->all(),  
                            'id', function($model){
                                return $model->name . ' ' . $model->lastname;
                            }),
                        'options' => ['placeholder' => 'Select user...', 'id' => 'user-name'],
                        'pluginOptions' => ['allowClear' => true],
                    ])->label('Select User') ?>
                        <?php } ?>
                    </div>
                </div>
                <div class="col-md-6 mt-1">
                    <h5 class="text-muted">Timeline</h5>
                    <?= $form->field($model, 'due_date')->widget(DatePicker::classname(), [
                        'type' => DatePicker::TYPE_COMPONENT_APPEND,
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'dd-M-yyyy',
                            'startDate' => date('d-M-Y'), // Prevents selection of past dates
                            'todayHighlight' => true, 
                            'orientation' => 'bottom',
                        ],
                        'options' => [
                            'class' => 'form-control mt-1', 
                            'placeholder' => 'Select date...'
                        ],
                    ])->label('Due Date') ?>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>

<div class="form-group mt-4 text-end">
    <?= Html::submitButton('<i class="fas fa-save"></i> Save Task', ['class' => 'btn btn-success btn-lg']) ?>
</div>

<?php ActiveForm::end(); ?>

</div>
</div>
</div>