<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\bootstrap4\Modal; // Bootstrap 4 Modal
use yii\widgets\ActiveForm;
use frontend\widgets\Alert;
use app\models\UserInfo;
use app\models\Task; // Required for the dummy model
use kartik\select2\Select2;
use kartik\date\DatePicker;

/** @var yii\web\View $this */
/** @var app\models\Task $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Tasks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

// 1. HELPER: Determine User Role
$userRole = Yii::$app->user->identity->role ?? 40; 
$isAdmin = ($userRole == 10);
$isManager = ($userRole == 20);

$from = \app\models\UserInfo::findOne(['user_id' => $model->manager_id]);
$to = \app\models\UserInfo::findOne(['id' => $model->employee_id]);

// 2. SETUP DATA FOR UPDATE MODAL
$updateTask = new Task(); // Dummy model for form structure
$employees = ArrayHelper::map(
    UserInfo::find()
        ->joinWith('user')
        // ->where(['user.role' => [20, 30, 40]]) // Adjust roles as needed
        ->andWhere(['user.status' => 10])
        ->andWhere(['not', ['user.id' => Yii::$app->user->id]]) // Exclude current user
        ->all(), 
    'id', 
    function($model){ return $model->name . ' ' . $model->lastname; }
);
?>

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title"><?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col-7 align-self-center">
            <div class="d-flex no-block justify-content-end align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= \Yii::$app->request->baseUrl ?>/task/index">Tasks</a>
                        </li>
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

            <div class="task-view">

                <div class="card shadow-sm mb-4">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="m-0 text-dark">
                                <?php 
                                    $prio = strtolower($model->priority);
                                    $badge = 'secondary';
                                    if($prio=='urgent') $badge='danger';
                                    if($prio=='high') $badge='warning text-dark';
                                    if($prio=='medium') $badge='info';
                                    if($prio=='low') $badge='success';
                                    
                                    // Custom orange for High
                                    $prioStyle = 'font-size: 0.4em; vertical-align: middle; position:relative; top:-5px;';
                                    if ($prio == 'high') {
                                        $prioStyle .= ' background-color: #fd7e14 !important; color: white !important;';
                                        $badge = str_replace('warning text-dark', '', $badge);
                                    }
                                ?>
                                <span class="badge bg-<?= $badge ?>" style="<?= $prioStyle ?>">
                                    <?= $model->priority ?>
                                </span>
                            </h2>
                            <small class="text-muted">Created:
                                <?= Yii::$app->formatter->asDate($model->created_at, 'php:d M Y') ?></small>
                        </div>

                        <div class="btn-group">
                            <div class="btn-group">

                                <?php if ($isAdmin || ($isManager && $model->manager_id == Yii::$app->user->id)){ ?>

                                <?php if($model->status != 'Verified'){ ?>
                                <?= Html::button('<i class="fas fa-edit"></i> Edit', [
                                            'class' => 'btn btn-outline-primary btn-update',
                                            'data-id' => $model->id,
                                            'data-title' => $model->title,
                                            'data-desc' => $model->description,
                                            'data-prio' => $model->priority,
                                            'data-due' => $model->due_date,
                                            'data-emp' => $model->employee_id,
                                        ]) ?>


                                <?php } ?>

                                <?php } else { ?>

                                <?php 
                                        // THE FIX: Strict 18:00 check OR if the status is officially 'Overdue'
                                        $isOverdue = ($model->status === 'Overdue') || 
                                                     (strtotime($model->due_date . ' 18:00:00') < time() && !in_array($model->status, ['Completed', 'Verified'])); 
                                    ?>

                                <?php if (!$isOverdue){ ?>
                                <?php if ($model->status === 'Pending'){ ?>
                                <?= Html::a('<i class="fas fa-play"></i> Start Task', ['start-task', 'id' => $model->id], [
                                                        'class' => 'btn btn-primary',
                                                        'data-method' => 'post'
                                                    ]) ?>
                                <button type="button" class="btn btn-outline-danger btn-decline-view"
                                    data-id="<?= $model->id ?>" data-title="<?= Html::encode($model->title) ?>">
                                    <i class="fas fa-times"></i> Decline
                                </button>
                                <?php } elseif ($model->status === 'In Progress'){ ?>
                                <?= Html::button('<i class="fas fa-flag"></i> I\'m Stuck', [
                                                    'class' => 'btn btn-warning text-dark btn-report-issue',
                                                    'data-id' => $model->id,
                                                    'data-title' => Html::encode($model->title)
                                                ]) ?>

                                <?= Html::button('<i class="fas fa-check"></i> Mark Done', [
                                                    'class' => 'btn btn-success btn-done-modal',
                                                    'data-id' => $model->id,
                                                    'data-title' => Html::encode($model->title)
                                                ]) ?>
                                <?php } ?>
                                <?php } else { ?>
                                <button class="btn btn-secondary disabled" disabled>
                                    <i class="fas fa-lock"></i> Expired
                                </button>
                                <span class="text-danger ml-2"
                                    style="align-self: center; font-weight: bold; padding-left:10px;">
                                    <i class="fas fa-exclamation-circle"></i> Deadline Missed
                                </span>
                                <?php } ?>

                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if ($model->status === 'Declined'){ ?>
                <?php $declineInfo = \app\models\DeclineReason::findOne(['task_id' => $model->id]); ?>
                <?php if ($declineInfo){ ?>
                <div class="alert alert-danger shadow-sm border-danger">
                    <h5><i class="fas fa-exclamation-triangle"></i> Task Was Declined</h5>
                    <hr>
                    <strong>Reason:</strong> <?= Html::encode($declineInfo->category) ?><br>
                    <strong>Explanation:</strong> <?= Html::encode($declineInfo->reason) ?>
                </div>
                <?php } ?>
                <?php } ?>

                <div class="row">
                    <div class="col-md-8">
                        <div class="card shadow-sm h-100">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-muted"><i class="fas fa-align-left"></i> Description & Instructions
                                </h5>
                            </div>
                            <div class="card-body">
                                <div style="font-size: 1.1em; color: #333; line-height: 1.6;">
                                    <?= nl2br(Html::encode($model->description)) ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card shadow-sm mb-3">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-muted"><i class="fas fa-info-circle"></i> Details</h5>
                            </div>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Current Status</span>
                                    <?php 
                                        $statusColor = 'primary';
                                        if($model->status == 'Completed' || $model->status == 'Verified') $statusColor = 'success';
                                        if($model->status == 'Declined' || $model->status == 'Overdue') $statusColor = 'danger';
                                        if($model->status == 'Pending') $statusColor = 'warning';
                                    ?>
                                    <span class="badge bg-<?= $statusColor ?> p-2"><?= $model->status ?></span>
                                </li>
                                <li class="list-group-item">
                                    <small class="text-muted d-block">Deadline</small>
                                    <?php 
                                        // THE FIX: Strict 18:00 check for the Details Sidebar
                                        $isOverdueSidebar = ($model->status === 'Overdue') || 
                                                            (strtotime($model->due_date . ' 18:00:00') < time() && !in_array($model->status, ['Completed', 'Verified']));
                                        
                                        $dateStyle = $isOverdueSidebar ? 'color:red; font-weight:bold;' : 'font-weight:bold;';
                                        $icon = $isOverdueSidebar ? '<i class="fas fa-fire"></i> ' : '<i class="far fa-calendar-alt"></i> ';
                                    ?>
                                    <span style="font-size: 1.2em; <?= $dateStyle ?>">
                                        <?= $icon . Yii::$app->formatter->asDate($model->due_date, 'php:d M Y') ?>
                                    </span>

                                    <?php if($isOverdueSidebar){ ?>
                                    <br><span class="text-danger small">Overdue!</span>
                                    <?php } else { ?>
                                    <?php if (isset($model->completed_at)) { ?>
                                    <br><small class="text-success d-block mt-2">Date Completed</small>
                                    <span class="text-success" style="font-size: 1.2em; font-weight:bold;">
                                        <i class="far fa-calendar-alt"></i>
                                        <?= Yii::$app->formatter->asDate($model->completed_at, 'php:d M Y') ?>
                                    </span>
                                    <?php } ?>
                                    <?php } ?>
                                </li>
                                <li class="list-group-item">
                                    <small class="text-muted d-block">Assigned To</small>
                                    <div class="d-flex align-items-center mt-1">
                                        <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center"
                                            style="width:30px; height:30px; margin-right:10px;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <span
                                            class="font-weight-bold"><?= ($to) ? Html::encode($to->name.' '.$to->lastname) : 'Unassigned' ?></span>
                                    </div>
                                </li>
                                <li class="list-group-item">
                                    <small class="text-muted d-block">Assigned By</small>
                                    <span><?= ($from) ? Html::encode($from->name.' '.$from->lastname) : 'System' ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white border-bottom-0">
                                <h5 class="mb-0 text-primary"><i class="fas fa-history"></i> Task History & Timeline
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="timeline">
                                    <?php if (empty($timeline)){ ?>
                                    <p class="text-muted">No history available yet.</p>
                                    <?php } else { ?>
                                    <?php foreach ($timeline as $log){ ?>
                                    <?php 
                                                $icon = 'circle'; $color = 'secondary';
                                                switch($log->action) {
                                                    case 'Created': $icon='plus'; $color='info'; break;
                                                    case 'Started': $icon='play'; $color='primary'; break;
                                                    case 'Declined': $icon='times'; $color='danger'; break;
                                                    case 'Completed': $icon='check'; $color='success'; break;
                                                    case 'Issue': $icon='flag'; $color='warning'; break;
                                                    case 'Strike': $icon='fire'; $color='danger'; break;
                                                }
                                            ?>
                                    <div class="timeline-item">
                                        <div class="timeline-icon bg-<?= $color ?> text-white">
                                            <i class="fas fa-<?= $icon ?>"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <div class="d-flex justify-content-between">
                                                <strong><?= Html::encode($log->action) ?></strong>
                                                <small class="text-muted">
                                                    <?= Yii::$app->formatter->asDate($log->created_at, 'php:d M Y').' '.Yii::$app->formatter->asRelativeTime($log->created_at) ?>
                                                </small>
                                            </div>
                                            <p class="mb-0 text-muted small">
                                                <?= Html::encode($log->description) ?>
                                                <?php 
                                                        if($log->user_id){ 
                                                            $user = \app\models\UserInfo::findOne(['user_id' => $log->user_id]);
                                                            if($user) echo '<em class="d-block mt-1">by '.Html::encode($user->name.' '.$user->lastname).'</em>';
                                                        } 
                                                        ?>
                                            </p>
                                        </div>
                                    </div>
                                    <?php } ?>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php

// =========================================================
// MODALS
// =========================================================

// --- MARK DONE MODAL ---
Modal::begin([
    'title' => '<h4><i class="fas fa-check-circle text-success"></i> Complete Task</h4>',
    'id' => 'doneTaskModal',
    'size' => Modal::SIZE_DEFAULT,
    'closeButton' => [
        'label' => '<i class="fas fa-times"></i>',
        'class' => 'close', 
        'style' => 'background: transparent; border: none; font-size: 24px; color: #999; opacity: 0.8; line-height: 1;',
        'data-dismiss' => 'modal', 
        'data-bs-dismiss' => 'modal'
    ]
]);

    $formDone = ActiveForm::begin([
        'id' => 'done-form', 
        'action' => ['mark-done'],
        'method' => 'post'
    ]);

    echo '<div class="text-center p-3">';
    echo '<p class="lead">Are you sure you want to complete this task?</p>';
    echo '<h5 class="text-primary font-weight-bold" id="modalDoneTitle"></h5>';
    echo '<p class="text-muted small">This will record the completion time and notify the manager.</p>';
    echo '</div>';

    echo '<div class="text-right mt-3">';
    echo Html::button('<i class="fas fa-undo"></i> Cancel', [
        'class' => 'btn btn-outline-secondary mr-2', 
        'style' => 'border-radius: 20px; padding: 6px 20px; font-weight:500;',
        'data-dismiss' => 'modal',
        'data-bs-dismiss' => 'modal'
    ]);    
    echo Html::submitButton('<i class="fas fa-check"></i> Yes, Mark Completed', [
        'class' => 'btn btn-success shadow-sm',
        'style' => 'border-radius: 20px; padding: 6px 20px; font-weight:bold;'
    ]);
    echo '</div>';

    ActiveForm::end();
Modal::end();

// --- UPDATE TASK MODAL ---
Modal::begin([
    'title' => '<h4><i class="fas fa-edit text-primary"></i> Edit Task</h4>',
    'id' => 'updateTaskModal',
    'size' => Modal::SIZE_LARGE,
    'closeButton' => [
        'label' => '<i class="fas fa-times"></i>', 
        'class' => 'close', 
        'style' => 'background: transparent; border: none; font-size: 24px; color: #999; opacity: 0.8; line-height: 1;',
        'data-dismiss' => 'modal', 
        'data-bs-dismiss' => 'modal'
    ]
]);
    $formUpdate = ActiveForm::begin(['id' => 'update-form', 'action' => ['update'], 'method' => 'post']);
    
    echo '<div class="row">';
    echo '<div class="col-md-12">'.$formUpdate->field($updateTask, 'title')->textInput(['id' => 'upd-title'])->label('Task Title').'</div>';
    echo '<div class="col-md-12">'.$formUpdate->field($updateTask, 'description')->textarea(['rows' => 4, 'id' => 'upd-desc'])->label('Description').'</div>';
    echo '<div class="col-md-6">'.$formUpdate->field($updateTask, 'priority')->dropDownList(['Low'=>'Low', 'Medium'=>'Medium', 'High'=>'High', 'Urgent'=>'Urgent'], ['id' => 'upd-prio']).'</div>';
    
    echo '<div class="col-md-6">';
    echo $formUpdate->field($updateTask, 'due_date')->widget(DatePicker::classname(), [
        'type' => DatePicker::TYPE_COMPONENT_APPEND,
        'options' => ['id' => 'upd-due', 'autocomplete' => 'off'],
        'pluginOptions' => [
            'autoclose'=>true, 
            'format'=>'yyyy-mm-dd', 
            'startDate' => date('Y-m-d'),
            'todayHighlight'=>true, 
            'orientation'=>'auto bottom'
        ],
    ]);
    echo '</div>';

    echo '<div class="col-md-12">';
    echo $formUpdate->field($updateTask, 'employee_id')->widget(Select2::classname(), [
        'data' => $employees, 
        'options' => ['id' => 'upd-emp', 'placeholder' => 'Select an employee...'],
        'pluginOptions' => ['allowClear' => true, 'dropdownParent' => '#updateTaskModal'],
    ])->label('Assign To');
    echo '</div>';
    echo '</div>';

    echo '<div class="text-right mt-3">';
    echo Html::button('Cancel', ['class' => 'btn btn-outline-secondary mr-2', 'data-dismiss' => 'modal', 'data-bs-dismiss' => 'modal']);
    echo Html::submitButton('Save Changes', ['class' => 'btn btn-primary']);
    echo '</div>';

    ActiveForm::end();
Modal::end();

// --- DECLINE MODAL ---
Modal::begin([
    'title' => '<h4><i class="fas fa-times-circle text-danger"></i> Decline Task</h4>',
    'id' => 'declineModalView',
    'closeButton' => [
        'label' => '<i class="fas fa-times"></i>',
        'class' => 'close', 
        'style' => 'background: transparent; border: none; font-size: 24px; color: #999; opacity: 0.8; line-height: 1;',
        'data-dismiss' => 'modal', 
        'data-bs-dismiss' => 'modal'
    ]
]);
    $form = ActiveForm::begin(['action' => ['decline-task'], 'method' => 'post']);
    echo Html::hiddenInput('task_id', '', ['id' => 'hiddenTaskIdView']);
    echo '<p>You are declining: <b><span id="modalTaskTitleView"></span></b></p>';
    echo $form->field(new \app\models\DeclineReason(), 'category')->dropDownList([
        'Overloaded' => 'Workload is too high',
        'Skillset' => 'I lack the required skills',
        'Conflict' => 'Conflict of Interest',
        'Incorrect' => 'Assigned by mistake',
        'Other' => 'Other Reason'
    ], ['prompt' => 'Select a reason...', 'required'=>true]);
    echo $form->field(new \app\models\DeclineReason(), 'reason')->textarea(['rows' => 3, 'required' => true]);
    
    echo '<div class="text-right mt-4">';
    echo Html::button('Cancel', ['class' => 'btn btn-outline-secondary mr-2', 'data-dismiss' => 'modal', 'data-bs-dismiss' => 'modal']);
    echo Html::submitButton('<i class="fas fa-times"></i> Confirm Decline', ['class' => 'btn btn-danger shadow-sm']);
    echo '</div>';
    ActiveForm::end();
Modal::end();

// --- REPORT ISSUE MODAL ---
Modal::begin([
    'title' => '<h4><i class="fas fa-flag text-warning"></i> Report Issue / I\'m Stuck</h4>',
    'id' => 'issueModal',
    'size' => Modal::SIZE_DEFAULT,
    'closeButton' => [
        'label' => '<i class="fas fa-times"></i>',
        'class' => 'close', 
        'style' => 'background: transparent; border: none; font-size: 24px; color: #999; opacity: 0.8; line-height: 1;',
        'data-dismiss' => 'modal', 
        'data-bs-dismiss' => 'modal'
    ]
]);

    $form2 = ActiveForm::begin([
        'id' => 'issue-form',
        'action' => ['report-issue'],
        'method' => 'post',
    ]);

    echo Html::hiddenInput('task_id', '', ['id' => 'hiddenIssueTaskId']);
    
    echo '<div class="alert alert-warning text-dark small">';
    echo '<strong>Task:</strong> <span id="modalIssueTaskTitle"></span><br>';
    echo 'Reporting an issue will flag this task for the manager but keep it "In Progress".';
    echo '</div>';

    echo '<div class="form-group">';
    echo '<label class="control-label">Describe the Problem</label>';
    echo Html::textarea('issue_details', '', [
        'class' => 'form-control',
        'rows' => 5,
        'required' => true,
        'placeholder' => 'e.g., I cannot access the server because the password is incorrect...'
    ]);
    echo '</div>';

    echo '<div class="text-right mt-4">';
    echo Html::button('<i class="fas fa-undo"></i> Cancel', [
        'class' => 'btn btn-outline-secondary mr-2', 
        'style' => 'border-radius: 20px; padding: 6px 20px; font-weight:500;',
        'data-dismiss' => 'modal', 
        'data-bs-dismiss' => 'modal'
    ]);
    echo Html::submitButton('<i class="fas fa-paper-plane"></i> Submit Report', [
        'class' => 'btn btn-warning text-dark shadow-sm',
        'style' => 'border-radius: 20px; padding: 6px 20px; font-weight:bold;'
    ]);
    echo '</div>';

    ActiveForm::end();
Modal::end();

// --- REASSIGN TASK MODAL ---
Modal::begin([
    'title' => '<h4><i class="fas fa-exchange-alt text-info"></i> Reassign Task</h4>',
    'id' => 'reassignModal',
    'size' => Modal::SIZE_DEFAULT,
    'closeButton' => [
        'label' => '<i class="fas fa-times"></i>',
        'class' => 'close', 
        'style' => 'background: transparent; border: none; font-size: 24px; color: #999; opacity: 0.8; line-height: 1;',
        'data-dismiss' => 'modal', 
        'data-bs-dismiss' => 'modal'
    ]
]);
    $form2 = ActiveForm::begin(['action' => ['reassign-task'], 'method' => 'post']);
    echo Html::hiddenInput('task_id', '', ['id' => 'hiddenTaskId']);
    echo '<div class="alert alert-info small">Reassigning: <strong><span id="modalTaskTitle"></span></strong><br>Status will reset to "Pending".</div>';
    
    echo '<div class="form-group"><label>New Employee</label>';
    echo Select2::widget([
        'name' => 'new_employee_id',
        'data' => $employees,
        'options' => ['id' => 'reassignDropdown', 'placeholder' => 'Select...'],
        'pluginOptions' => ['allowClear' => true, 'dropdownParent' => '#reassignModal'],
    ]);
    echo '</div>';

    echo '<div class="text-right mt-3">'; 
    echo Html::button('Cancel', ['class' => 'btn btn-outline-secondary mr-2', 'data-dismiss' => 'modal', 'data-bs-dismiss' => 'modal']);
    echo Html::submitButton('Reassign', ['class' => 'btn btn-info']);
    echo '</div>';

    ActiveForm::end();
Modal::end();

// =========================================================
// JAVASCRIPT HANDLERS
// =========================================================
$updateUrl = Url::to(['update']); 
$doneBaseUrl = Url::to(['mark-done']);

$script = <<< JS
    // 1. OPEN DECLINE MODAL
    $('.btn-decline-view').on('click', function() {
        $('#hiddenTaskIdView').val($(this).data('id'));
        $('#modalTaskTitleView').text($(this).data('title'));
        $('#declineModalView').modal('show');
    });

    // 2. OPEN UPDATE MODAL
    $('.btn-update').on('click', function() {
        var id = $(this).data('id');
        $('#upd-title').val($(this).data('title'));
        $('#upd-desc').val($(this).data('desc'));
        $('#upd-prio').val($(this).data('prio'));
        $('#upd-due').val($(this).data('due'));
        $('#upd-emp').val($(this).data('emp')).trigger('change');

        $('#update-form').attr('action', '$updateUrl' + '?id=' + id);
        $('#updateTaskModal').modal('show');
    });

    // 3. REPORT ISSUE HANDLER
    $(document).on('click', '.btn-report-issue', function() {
        $('#hiddenIssueTaskId').val($(this).data('id'));
        $('#modalIssueTaskTitle').text($(this).data('title'));
        $('textarea[name="issue_details"]').val('');
        $('#issueModal').modal('show');
    });

    // 4. OPEN MARK DONE MODAL
    $('.btn-done-modal').on('click', function() {
        var id = $(this).data('id');
        $('#modalDoneTitle').text($(this).data('title'));
        $('#done-form').attr('action', '$doneBaseUrl' + '?id=' + id);
        $('#doneTaskModal').modal('show');
    });
JS;
$this->registerJs($script);
?>

<style>
/* TIMELINE CSS */
.timeline {
    position: relative;
    padding-left: 20px;
    border-left: 2px solid #e9ecef;
    margin-left: 10px;
    margin-top: 10px;
}

.timeline-item {
    position: relative;
    margin-bottom: 25px;
    padding-left: 20px;
}

.timeline-icon {
    position: absolute;
    left: -31px;
    top: 0;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    text-align: center;
    line-height: 24px;
    font-size: 12px;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #e9ecef;
}

.timeline-content {
    background: #f8f9fa;
    padding: 10px 15px;
    border-radius: 6px;
    position: relative;
}

.timeline-content::before {
    content: '';
    position: absolute;
    left: -6px;
    top: 10px;
    width: 0;
    height: 0;
    border-top: 6px solid transparent;
    border-bottom: 6px solid transparent;
    border-right: 6px solid #f8f9fa;
}
</style>