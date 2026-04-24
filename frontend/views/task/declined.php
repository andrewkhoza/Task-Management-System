<?php

use yii\helpers\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\bootstrap4\Modal;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\UserInfo;
use frontend\widgets\Alert;
use kartik\select2\Select2; // <--- Make sure you have this use statement

/** @var yii\web\View $this */
/** @var app\models\search\TaskSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Global Declined Registry';
$this->params['breadcrumbs'][] = ['label' => 'Tasks', 'url' => ['admin-index']];
$this->params['breadcrumbs'][] = $this->title;

// PREPARE EMPLOYEE LIST FOR DROPDOWN
$employees = ArrayHelper::map(
    UserInfo::find()
        ->joinWith('user')
        ->andWhere(['user.status' => 10]) // Only active users
        ->all(), 
    'id', 
    function($model){
        return $model->name . ' ' . $model->lastname;
    }
);
?>

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title">
                <i class="fas fa-file-excel text-danger"></i> <?= Html::encode($this->title) ?>
            </h4>
        </div>
        <div class="col-7 align-self-center">
            <div class="text-right text-muted small">
                Audit log of all refused assignments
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

            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-striped table-bordered table-hover'],
                'summary' => 'Total Refusals: <b>{totalCount}</b>',
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    // 1. Task Title
                    [
                        'attribute' => 'title',
                        'label' => 'Task',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return Html::a($model->title, ['view', 'id' => $model->id], [
                                'style' => 'font-weight:bold; color:#d9534f;'
                            ]);
                        },
                    ],

                    // 2. WHO REFUSED IT
                    [
                        'attribute' => 'employee_id',
                        'label' => 'Refused By',
                        'format' => 'raw', 
                        'value' => function ($model) {
                            $user = UserInfo::findOne(['id' => $model->employee_id]);
                            $name = ($user) ? $user->name . ' ' . $user->lastname : 'Unknown';
                            return '<i class="fas fa-user-times text-muted"></i> ' . $name;
                        },
                    ],

                    // 3. WHO ASSIGNED IT
                    [
                        'attribute' => 'manager_id',
                        'label' => 'Original Manager',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $user = UserInfo::findOne(['user_id' => $model->manager_id]);
                            $name = ($user) ? $user->name . ' ' . $user->lastname : 'Unknown';
                            return '<i class="fas fa-user-cog text-muted"></i> ' . $name;
                        },
                    ],

                    // 4. THE REASON
                    [
                        'label' => 'Reason & Explanation',
                        'format' => 'raw',
                        'contentOptions' => ['style' => 'width:30%; vertical-align:middle;'],
                        'value' => function ($model) {
                            $reasonInfo = \app\models\DeclineReason::findOne(['task_id' => $model->id]);
                            if ($reasonInfo) {
                                $cat = Html::encode($reasonInfo->category);
                                $text = Html::encode($reasonInfo->reason);
                                return '<span class="badge bg-secondary mb-1">'.$cat.'</span><br><small class="text-dark" style="font-style:italic;">"' . $text . '"</small>';
                            }
                            return '<span class="text-muted small">No reason recorded</span>';
                        },
                    ],

                    // 5. Date
                    [
                        'attribute' => 'updated_at',
                        'label' => 'Date Declined',
                        'format' => ['date', 'php:d M Y'],
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                    ],

                    // 6. ACTIONS
                    [
                        'class' => ActionColumn::class,
                        'header' => 'Actions',
                        'template' => '{view} {reassign}',
                        'buttons' => [
                            'view' => function ($url, $model) {
                                return Html::a('<i class="fas fa-eye"></i>', $url, [
                                    'class' => 'btn btn-sm btn-outline-secondary',
                                    'title' => 'Review Details'
                                ]);
                            },
                            'reassign' => function ($url, $model) {
                                return Html::button('<i class="fas fa-user-edit"></i> Reassign', [
                                    'class' => 'btn btn-sm btn-outline-primary btn-reassign',
                                    'style' => 'margin-left:5px;',
                                    'title' => 'Assign to someone else',
                                    'data-id' => $model->id,
                                    'data-title' => $model->title,
                                    'data-current' => $model->employee_id
                                ]);
                            },
                        ],
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>

<?php
// --- REASSIGN MODAL ---
Modal::begin([
    'title' => '<h4><i class="fas fa-exchange-alt text-primary"></i> Reassign Task</h4>',
    'id' => 'reassignModal',
    'size' => Modal::SIZE_DEFAULT,
    'closeButton' => ['label' => '<i class="fas fa-times"></i>', 'class' => 'close', 'style' => 'background: transparent; border: none; font-size: 24px; color: #999;', 'data-dismiss' => 'modal', 'data-bs-dismiss' => 'modal'],
]);

    $form = ActiveForm::begin(['action' => ['reassign-task'], 'method' => 'post']);

    echo Html::hiddenInput('task_id', '', ['id' => 'hiddenTaskId']);

    echo '<div class="alert alert-info shadow-sm mb-4">';
    echo 'You are reassigning: <strong><span id="modalTaskTitle"></span></strong><br>';
    echo '<small>This will reset the status to "Pending" for the new user.</small>';
    echo '</div>';

    // --- REPLACED HTML DROPDOWN WITH SELECT2 WIDGET ---
    echo '<div class="form-group">';
    echo '<label>Select New Employee</label>';
    echo Select2::widget([
        'name' => 'new_employee_id',
        'data' => $employees,
        'options' => [
            'placeholder' => 'Select an employee...',
            'id' => 'employeeDropdown'
        ],
        'pluginOptions' => [
            'allowClear' => true,
            // CRITICAL for Modals: Forces the dropdown to render inside the modal so search works
            'dropdownParent' => '#reassignModal' 
        ],
    ]);
    echo '</div>';
    // --------------------------------------------------

    echo '<div class="text-right mt-4">';
    echo Html::button('Cancel', ['class' => 'btn btn-outline-secondary mr-2', 'data-dismiss' => 'modal', 'data-bs-dismiss' => 'modal']);
    echo Html::submitButton('<i class="fas fa-check"></i> Save & Reassign', ['class' => 'btn btn-primary']);
    echo '</div>';

    ActiveForm::end();

Modal::end();

// JS Handler
$script = <<< JS
    $('.btn-reassign').on('click', function() {
        var taskId = $(this).data('id');
        var taskTitle = $(this).data('title');
        var currentEmp = $(this).data('current');

        $('#hiddenTaskId').val(taskId);
        $('#modalTaskTitle').text(taskTitle);
        
        // Update Select2 Value using jQuery
        $('#employeeDropdown').val(currentEmp).trigger('change');

        $('#reassignModal').modal('show');
    });
JS;
$this->registerJs($script);
?>