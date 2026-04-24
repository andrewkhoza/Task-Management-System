<?php

use app\models\Task;
use app\models\UserInfo;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use kartik\grid\GridView;
use yii\bootstrap4\Modal; // Ensure you have this use statement
use yii\widgets\ActiveForm;
use frontend\widgets\Alert;
use kartik\daterange\DateRangePicker;

/** @var yii\web\View $this */
/** @var app\models\search\TaskSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'My Pending Tasks';
$this->params['breadcrumbs'][] = ['label' => 'Tasks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title">
                <i class="fas fa-clipboard-check text-primary"></i> <?= Html::encode($this->title) ?>
            </h4>
        </div>
        <div class="col-7 align-self-center">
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
                'summary' => 'Showing <b>{begin}-{end}</b> of <b>{totalCount}</b> tasks assigned to you.',
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    // A. Task Details
                    [
                        'attribute' => 'title',
                        'label' => 'Task',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return Html::a(Html::encode($model->title), ['view', 'id' => $model->id], [
                                'style' => 'font-weight:bold; color:#007bff; font-size:1.1em;'
                            ]) . '<br><small class="text-muted">' . Html::encode(substr($model->description, 0, 60)) . '...</small>';
                        },
                    ],
                    [
                        'attribute'=> 'manager_name',
                        'label' => 'Assigned By',
                        'value' => function($model){
                            $user = UserInfo::findOne(['user_id'=>$model->manager_id]);
                            return $user->name. ' '. $user->lastname;
                        },
                        // 'filter' => Html::textInput('TaskSearch[manager_name]', Yii::$app->request->get('TaskSearch')['manager_name'] ?? '', ['class' => 'form-control']),
                            'headerOptions' => ['style' => 'color: #0d6efd;']
                    ],

                    // B. Priority (Traffic Light)
                    [
                        'attribute' => 'priority',
                        'format' => 'raw',
                        'filter' => ['urgent'=>'Urgent', 'high'=>'High', 'medium'=>'Medium', 'low'=>'Low'],
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                        'value' => function ($model) {
                            $priority = strtolower(trim($model->priority));
                            $badgeClass = 'badge ';
                            
                            switch ($priority) {
                                case 'urgent': $badgeClass .= 'bg-danger'; break;       // Red
                                case 'high':   $badgeClass .= 'bg-warning text-dark'; break; // Yellow base
                                case 'medium': $badgeClass .= 'bg-info'; break;         // Blue
                                case 'low':    $badgeClass .= 'bg-success'; break;      // Green
                                default:       $badgeClass .= 'bg-secondary';
                            }

                            // Custom Orange for High
                            $style = 'padding:6px 12px; font-size:85%; text-transform:capitalize;';
                            if ($priority == 'high') {
                                $style .= 'background-color: #fd7e14 !important; color:white !important;';
                                $badgeClass = str_replace('bg-warning text-dark', '', $badgeClass);
                            }

                            return "<span class='{$badgeClass}' style='{$style}'>{$model->priority}</span>";
                        },
                    ],

                    // 5. STATUS
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                        'value' => function ($model) {
                            $status = $model->status ?? 'Pending';
                            // Added 'Overdue' to the color mapping so it turns red immediately
                            $colors = ['Completed'=>'text-success', 'In Progress'=>'text-primary', 'Declined'=>'text-danger', 'Pending'=>'text-warning', 'Overdue'=>'text-danger'];
                            $class = $colors[$status] ?? 'text-secondary';
                            return "<span class='{$class}' style='font-weight:bold; text-transform:uppercase; font-size:0.9em;'>{$status}</span>";
                        }
                    ],

                    // C. Deadline (Red if Overdue based strictly on status)
                    [
                        'attribute' => 'due_date',
                        'label' => 'Deadline',
                        'format' => 'raw',
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                        'filter' => DateRangePicker::widget([
                            'model' => $searchModel,
                            'attribute' => 'due_date',
                            'convertFormat' => true,
                            'presetDropdown' => false, 
                            'pluginOptions' => [
                                'locale' => [
                                    'format' => 'Y-m-d',
                                    'separator' => ' to ',
                                    'cancelLabel' => 'Clear' // Renames the cancel button to "Clear"
                                ],
                                'opens' => 'left',
                                'ranges' => [
                                    "Today" => [
                                        new \yii\web\JsExpression("moment().startOf('day')"), 
                                        new \yii\web\JsExpression("moment().endOf('day')")
                                    ],
                                    "Tomorrow" => [
                                        new \yii\web\JsExpression("moment().add(1, 'days').startOf('day')"), 
                                        new \yii\web\JsExpression("moment().add(1, 'days').endOf('day')")
                                    ],
                                    "Next 7 Days" => [
                                        new \yii\web\JsExpression("moment().startOf('day')"), 
                                        new \yii\web\JsExpression("moment().add(6, 'days').endOf('day')")
                                    ],
                                    "This Week" => [
                                        new \yii\web\JsExpression("moment().startOf('isoWeek')"), 
                                        new \yii\web\JsExpression("moment().endOf('isoWeek')")
                                    ],
                                    "Next Week" => [
                                        new \yii\web\JsExpression("moment().add(1, 'weeks').startOf('isoWeek')"), 
                                        new \yii\web\JsExpression("moment().add(1, 'weeks').endOf('isoWeek')")
                                    ],
                                    "This Month" => [
                                        new \yii\web\JsExpression("moment().startOf('month')"), 
                                        new \yii\web\JsExpression("moment().endOf('month')")
                                    ],
                                ],
                                'alwaysShowCalendars' => true, 
                            ],
                            // THE FIX: Force the input to update and trigger the GridView search
                            'pluginEvents' => [
                                "apply.daterangepicker" => "function(ev, picker) {
                                    $(this).val(picker.startDate.format('YYYY-MM-DD') + ' to ' + picker.endDate.format('YYYY-MM-DD')).trigger('change');
                                }",
                                "cancel.daterangepicker" => "function(ev, picker) {
                                    $(this).val('').trigger('change');
                                }"
                            ],
                        ]),
                        'value' => function ($model) {
                            if (empty($model->due_date)) return '<span class="text-muted">-</span>';
                            
                            $formattedDate = Yii::$app->formatter->asDate($model->due_date);
                            
                            if ($model->status === 'Overdue') {
                                return '<span class="text-danger" style="font-weight:bold;">
                                            <i class="fas fa-exclamation-triangle"></i> ' . $formattedDate . 
                                    '</span>';
                            }
                            
                            return '<span class="text-dark">' . $formattedDate . '</span>';
                        },
                    ],

                    // D. Actions
                    [
                        'class' => \yii\grid\ActionColumn::class,
                        'header' => 'Actions',
                        'headerOptions' => ['style' => 'width:190px; text-align:center;'],
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle; white-space:nowrap;'],
                        
                        'template' => '{view} {start} {decline} {flag} {done}',

                        'visibleButtons' => [
                            // 1. VIEW: Always visible
                            'view' => function ($model, $key, $index) { return true; },

                            // 2 & 3. START/DECLINE: Only if Pending
                            'start' => function ($model, $key, $index) { return $model->status === 'Pending'; },
                            'decline' => function ($model, $key, $index) { return $model->status === 'Pending'; },

                            // 4 & 5. FLAG/DONE: Only if In Progress
                            'flag' => function ($model, $key, $index) { return $model->status === 'In Progress'; },
                            'done' => function ($model, $key, $index) { return $model->status === 'In Progress'; },
                        ],

                        'buttons' => [
                            'view' => function ($url, $model) {
                                return \yii\helpers\Html::a('<i class="fas fa-eye"></i>', $url, [
                                    'title' => 'View Details',
                                    'class' => 'btn btn-sm btn-outline-secondary',
                                ]);
                            },
                            'start' => function ($url, $model) {
                                return \yii\helpers\Html::a('<i class="fas fa-play"></i>', ['start-task', 'id' => $model->id], [
                                    'title' => 'Accept & Start',
                                    'class' => 'btn btn-sm btn-primary',
                                    'style' => 'margin-left:4px;',
                                    'data-method' => 'post',
                                ]);
                            },
                            'decline' => function ($url, $model) {
                                return \yii\helpers\Html::button('<i class="fas fa-times"></i>', [
                                    'title' => 'Decline Task',
                                    'class' => 'btn btn-sm btn-outline-danger btn-decline',
                                    'style' => 'margin-left:4px;',
                                    'data-id' => $model->id,
                                    'data-title' => Html::encode($model->title), 
                                ]);
                            },
                            'flag' => function ($url, $model) {
                                return \yii\helpers\Html::button('<i class="fas fa-flag"></i>', [
                                    'title' => 'Report Issue',
                                    'class' => 'btn btn-sm btn-warning text-dark btn-issue',
                                    'style' => 'margin-left:4px;',
                                    'data-id' => $model->id,
                                    'data-title' => Html::encode($model->title), 
                                ]);
                            },
                            'done' => function ($url, $model) {
                                return \yii\helpers\Html::button('<i class="fas fa-check"></i>', [
                                    'class' => 'btn btn-sm btn-success btn-done-modal',
                                    'title' => 'Mark as Completed',
                                    'style' => 'margin-left:4px;',
                                    'data-id' => $model->id,
                                    'data-title' => Html::encode($model->title)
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

$doneBaseUrl = Url::to(['mark-done']);
// 3. THE DECLINE MODAL (Hidden by default)
Modal::begin([
    'title' => '<h4><i class="fas fa-times-circle text-danger"></i> Decline Task</h4>',
    'id' => 'declineModal',
    'size' => Modal::SIZE_DEFAULT,
    // FIX 1: Ensure top-right X works on Bootstrap 4 AND 5
   'closeButton' => [
        'label' => '<i class="fas fa-times"></i>', // Use a smooth icon instead of "x"
        'class' => 'close', 
        // This CSS removes the ugly box/border:
        'style' => 'background: transparent; border: none; font-size: 24px; color: #999; opacity: 0.8; line-height: 1;',
        'data-dismiss' => 'modal', 
        'data-bs-dismiss' => 'modal'
    ],
]);

    $form = ActiveForm::begin([
        'id' => 'decline-form',
        'action' => ['decline-task'], // Submits to TaskController::actionDeclineTask
        'method' => 'post',
    ]);

    // Hidden Input for Task ID
    echo Html::hiddenInput('task_id', '', ['id' => 'hiddenTaskId']);

    // Display Task Name (for confirmation)
    echo '<p>You are declining: <b><span id="modalTaskTitle"></span></b> task</p>';

    // Category Dropdown
    echo $form->field(new \app\models\DeclineReason(), 'category')->dropDownList([
        'Overloaded' => 'Workload is too high',
        'Skillset' => 'I lack the required skills',
        'Conflict' => 'Conflict of Interest',
        'Incorrect' => 'Assigned by mistake',
        'Other' => 'Other Reason'
    ], ['prompt' => 'Select a reason...', 'name' => 'decline_category', 'required'=>true]);

    // Reason Textarea
    echo $form->field(new \app\models\DeclineReason(), 'reason')->textarea([
        'rows' => 3, 
        'name' => 'decline_reason', 
        'required' => true,
        'placeholder' => 'Please explain why you cannot complete this task...'
    ]);

    // FIX 2 & 3: Styled Buttons (Modern Look)
    echo '<div class="text-right mt-4">';
    
    // Styled Cancel Button
    echo Html::button('<i class="fas fa-undo"></i> Cancel', [
        'class' => 'btn btn-outline-secondary', 
        'style' => 'border-radius: 20px; padding: 6px 20px; font-weight:500; margin-right: 10px;',
        'data-dismiss' => 'modal',      // For Bootstrap 4
        'data-bs-dismiss' => 'modal'    // For Bootstrap 5
    ]);

    // Styled Confirm Button
    echo Html::submitButton('<i class="fas fa-times"></i> Confirm Decline', [
        'class' => 'btn btn-danger shadow-sm',
        'style' => 'border-radius: 20px; padding: 6px 20px; font-weight:bold;'
    ]);
    
    echo '</div>';

    ActiveForm::end();

Modal::end();

// --- MARK DONE MODAL ---
Modal::begin([
    'title' => '<h4><i class="fas fa-check-circle text-success"></i> Complete Task</h4>',
    'id' => 'doneTaskModal',
    'size' => Modal::SIZE_DEFAULT,
    'closeButton' => [
        'label' => '<i class="fas fa-times"></i>', // Use a smooth icon instead of "x"
        'class' => 'close', 
        // This CSS removes the ugly box/border:
        'style' => 'background: transparent; border: none; font-size: 24px; color: #999; opacity: 0.8; line-height: 1;',
        'data-dismiss' => 'modal', 
        'data-bs-dismiss' => 'modal'
    ],]);

    // We set a base ID 'done-form'. The Action URL is updated via JS.
    $formDone = ActiveForm::begin([
        'id' => 'done-form', 
        'action' => ['mark-done'], // Default action
        'method' => 'post'
    ]);

    echo '<div class="text-center p-3">';
    echo '<p class="lead">Are you sure you want to complete this task?</p>';
    echo '<h5 class="text-primary font-weight-bold" id="modalDoneTitle"></h5>';
    echo '<p class="text-muted small">This will record the completion time and notify the manager.</p>';
    echo '</div>';

    echo '<div class="text-right mt-3">';
    // Styled Cancel Button
    echo Html::button('<i class="fas fa-undo"></i> Cancel', [
        'class' => 'btn btn-outline-secondary', 
        'style' => 'border-radius: 20px; padding: 6px 20px; font-weight:500; margin-right: 10px;',
        'data-dismiss' => 'modal',      // For Bootstrap 4
        'data-bs-dismiss' => 'modal'    // For Bootstrap 5
    ]);    echo Html::submitButton('<i class="fas fa-check"></i> Yes, Mark Completed', ['class' => 'btn btn-success shadow-sm',
        'style' => 'border-radius: 20px; padding: 6px 20px; font-weight:bold;'
    ]);
    echo '</div>';

    ActiveForm::end();

Modal::end();


// --- REPORT ISSUE MODAL ---
Modal::begin([
    'title' => '<h4><i class="fas fa-flag text-warning"></i> Report Issue / I\'m Stuck</h4>',
    'id' => 'issueModal',
    'size' => Modal::SIZE_DEFAULT,
    'closeButton' => [
        'label' => '<i class="fas fa-times"></i>', // Use a smooth icon instead of "x"
        'class' => 'close', 
        // This CSS removes the ugly box/border:
        'style' => 'background: transparent; border: none; font-size: 24px; color: #999; opacity: 0.8; line-height: 1;',
        'data-dismiss' => 'modal', 
        'data-bs-dismiss' => 'modal'
    ],]);

    $form2 = ActiveForm::begin([
        'id' => 'issue-form',
        'action' => ['report-issue'], // Make sure this action handles POST in TaskController
        'method' => 'post',
    ]);

    // Hidden ID
    echo Html::hiddenInput('task_id', '', ['id' => 'hiddenIssueTaskId']);
    
    // Instructions
    echo '<div class="alert alert-warning text-dark small">';
    echo '<strong>Task:</strong> <span id="modalIssueTaskTitle"></span><br>';
    echo 'Reporting an issue will flag this task for the manager but keep it "In Progress".';
    echo '</div>';

    // Issue Details Textarea (Using a dynamic model field name)
    echo '<div class="form-group">';
    echo '<label class="control-label">Describe the Problem</label>';
    echo Html::textarea('issue_details', '', [
        'class' => 'form-control',
        'rows' => 5,
        'required' => true,
        'placeholder' => 'e.g., I cannot access the server because the password is incorrect...'
    ]);
    echo '</div>';

    // Buttons
    echo '<div class="text-right mt-4">';
    echo Html::button('<i class="fas fa-undo"></i> Cancel', [
        'class' => 'btn btn-outline-secondary', 
        'style' => 'border-radius: 20px; padding: 6px 20px; font-weight:500; margin-right: 10px;',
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
// 4. JAVASCRIPT TO CONNECT BUTTON -> MODAL
$script = <<< JS
    $(document).on('click', '.btn-decline', function() {
        var taskId = $(this).data('id');
        var taskTitle = $(this).data('title');

        // Pass data to the modal
        $('#hiddenTaskId').val(taskId);
        $('#modalTaskTitle').text(taskTitle);

        // Open the modal
        $('#declineModal').modal('show');
    });

    // Report Issue Handler
    $(document).on('click', '.btn-issue', function() {
        var taskId = $(this).data('id');
        var taskTitle = $(this).data('title');
        
        // Pass data to Issue Modal
        $('#hiddenIssueTaskId').val(taskId);
        $('#modalIssueTaskTitle').text(taskTitle);
        
        // Clear previous text
        $('textarea[name="issue_details"]').val('');

        // Open Modal
        $('#issueModal').modal('show');
    });

    // OPEN MARK DONE MODAL
    $('.btn-done-modal').on('click', function() {
        var id = $(this).data('id');
        var title = $(this).data('title');

        // 1. Update the visual text
        $('#modalDoneTitle').text(title);

        // 2. Dynamically update the Form Action to include the ID
        // Result: /task/mark-done?id=123
        var finalUrl = '$doneBaseUrl' + '?id=' + id;
        $('#done-form').attr('action', finalUrl);

        // 3. Show Modal
        $('#doneTaskModal').modal('show');
    });
JS;
$this->registerJs($script);
?>