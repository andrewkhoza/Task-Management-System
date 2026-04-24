<?php

use yii\helpers\Html;
use yii\grid\ActionColumn;
use kartik\grid\GridView;
use yii\bootstrap4\Modal;
use yii\widgets\ActiveForm;
use frontend\widgets\Alert;
use yii\helpers\ArrayHelper;
use app\models\UserInfo;

/** @var yii\web\View $this */
/** @var app\models\search\TaskSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = (Yii::$app->controller->action->id == 'verified') ? 'Verified Tasks' : 'Task Verification & Review';
$this->params['breadcrumbs'][] = ['label' => 'Tasks', 'url' => ['admin-index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title">
                <i class="fas fa-clipboard-check text-info"></i> <?= Html::encode($this->title) ?>
            </h4>
        </div>
        <div class="col-7 align-self-center">
            <div class="text-right text-muted small">
                Verify completed work before closing tasks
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
                'summary' => 'Tasks Pending Review: <b>{totalCount}</b>',
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    // 1. Task
                    [
                        'attribute' => 'title',
                        'label' => 'Task',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return Html::a($model->title, ['view', 'id' => $model->id], [
                                'style' => 'font-weight:bold; color:#007bff;'
                            ]);
                        },
                    ],

                    // 2. WHO REFUSED IT
                    [
                        'attribute' => 'employee_name',
                        'label' => 'Completed By',
                        'format' => 'raw', 
                        'value' => function ($model) {
                            $user = UserInfo::findOne(['id' => $model->employee_id]);
                            $name = ($user) ? $user->name . ' ' . $user->lastname : 'Unknown';
                            return '<i class="fas fa-user-times text-muted"></i> ' . $name;
                        },
                        'headerOptions' => ['style' => 'color: #0d6efd;']

                    ],

                    // 3. Timeliness (On Time vs Late)
                    [
                        'label' => 'Performance',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $due = strtotime($model->due_date);
                            $done = strtotime($model->completed_at);
                            
                            if ($done <= $due) {
                                return '<span class="badge bg-success">On Time</span>';
                            } else {
                                $days = ceil(($done - $due) / 86400);
                                return '<span class="badge bg-danger">Late (' . $days . ' days)</span>';
                            }
                        },
                    ],

                    // 4. Completed Date
                    [
                        'attribute' => 'completed_at',
                        'label' => 'Submitted On',
                        'format' => ['date', 'php:d M Y H:i'],
                    ],

                    // 5. REVIEW BUTTON (Triggers Modal)
                    [
                        'class' => ActionColumn::class,
                        'header' => 'Action',
                        'template' => '{review} {view}',
                        'buttons' => [
                            'review' => function ($url, $model) {

                            if ($model->status == 'Verified') {
                                return ''; // Return empty string to hide the button
                            }
                            return Html::button('<i class="fas fa-search-plus"></i> Verify', [
                                'class' => 'btn btn-sm btn-outline-success btn-verify',
                                'title' => 'Verify Completion',
                                'data-id' => $model->id,
                                'data-title' => $model->title
                            ]);
                                
                            },
                            'view' => function ($url, $model) {
                                return Html::a('<i class="fas fa-eye""></i>View', 
                                    ['view', 'id' => $model->id], [
                                    'title' => Yii::t('app', 'View'),
                                    'class' => 'btn btn-sm btn-outline-info',
                                    'data-pjax' => '0',
                                    // Updated confirmation message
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
// --- VERIFICATION MODAL ---
Modal::begin([
    'title' => '<h4><i class="fas fa-tasks text-primary"></i> Verify Task Completion</h4>',
    'id' => 'verifyModal',
    'size' => Modal::SIZE_DEFAULT,
    'closeButton' => ['label' => '<i class="fas fa-times"></i>', 'class' => 'close', 'style' => 'background: transparent; border: none; font-size: 24px; color: #999;', 'data-dismiss' => 'modal', 'data-bs-dismiss' => 'modal'],
]);

    $form = ActiveForm::begin(['action' => ['verify-task'], 'method' => 'post']);
    echo Html::hiddenInput('task_id', '', ['id' => 'hiddenVerifyTaskId']);
    
    echo '<div class="alert alert-secondary text-center mb-4">';
    echo 'Reviewing: <strong><span id="modalVerifyTitle"></span></strong>';
    echo '</div>';

    echo '<div class="form-group">';
    echo '<label>Manager Feedback (Optional)</label>';
    echo Html::textarea('feedback', '', [
        'class' => 'form-control', 
        'rows' => 3, 
        'placeholder' => 'Leave a comment regarding quality (required if rejecting)...'
    ]);
    echo '</div>';

    echo '<div class="d-flex justify-content-between mt-4">';
    
    // REJECT BUTTON (Red)
    echo Html::submitButton('<i class="fas fa-times"></i> Reject & Return', [
        'class' => 'btn btn-outline-danger',
        'name' => 'decision',
        'value' => 'reject',
        'data-confirm' => 'Are you sure you want to reject this task?'
    ]);

    // APPROVE BUTTON (Green)
    echo Html::submitButton('<i class="fas fa-check"></i> Approve & Close', [
        'class' => 'btn btn-success shadow',
        'name' => 'decision',
        'value' => 'approve'
    ]);

    echo '</div>';

    ActiveForm::end();

Modal::end();

// JS Handler
$script = <<< JS
    $('.btn-verify').on('click', function() {
        var taskId = $(this).data('id');
        var taskTitle = $(this).data('title');

        $('#hiddenVerifyTaskId').val(taskId);
        $('#modalVerifyTitle').text(taskTitle);
        
        $('#verifyModal').modal('show');
    });
JS;
$this->registerJs($script);
?>