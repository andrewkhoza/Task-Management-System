<?php

use app\models\Task;
use app\models\UserInfo;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\grid\ActionColumn;
use kartik\grid\GridView;
use yii\bootstrap4\Modal; // <--- Reverted to Bootstrap 4
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use kartik\date\DatePicker;
use frontend\widgets\Alert;
use kartik\daterange\DateRangePicker;


/** @var yii\web\View $this */
/** @var app\models\search\TaskSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Task Manager' . ( (Yii::$app->user->identity->role == 10) ? ' (Super Admin)' : '' );
$this->params['breadcrumbs'][] = $this->title;

// 1. SETUP DATA FOR MODALS
$newTask = new Task(); 
$updateTask = new Task(); 

$employees = ArrayHelper::map(
    UserInfo::find()
        ->joinWith('user')
        // ->where(['user.role' => [20, 30, 40]])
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
                        <li class="breadcrumb-item"><a href="<?= \Yii::$app->request->baseUrl ?>/task/index">Tasks</a>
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

            <div class="d-flex justify-content-between mb-3">
                <?= Html::button('<i class="fas fa-plus"></i> Create Task', [
                    'class' => 'btn btn-success',
                    'id' => 'btn-create-task' 
                ]) ?>
            </div>

            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-striped table-bordered table-hover'], 
                'rowOptions' => function($model){
                    if($model->priority == 'High'){ return ['class' => 'table-danger']; }
                },
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    // 1. TITLE
                    [
                        'attribute' => 'title',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return Html::a($model->title, ['view', 'id' => $model->id], [
                                'style' => 'font-weight:bold; color:#007bff; text-decoration:underline;'
                            ]) . '<br><small class="text-muted">' . substr($model->description, 0, 50) . '...</small>';
                        },
                    ],

                    // 2. ASSIGNED BY
                    [   
                        'attribute' => 'manager_name',
                        'label' => 'Assigned By',
                        'value' => function($model) {
                            $user = \app\models\UserInfo::findOne(['user_id'=>$model->manager_id]);
                            return ($user)? $user->name.' '.$user->lastname : 'System';
                        },
                        'visible' => (Yii::$app->user->identity->role == 10),
                        'headerOptions' => ['style' => 'color: #0d6efd;']

                    ],

                    // 3. ASSIGNED TO
                    [
                        'attribute' => 'employee_name',
                        'label' => 'Assigned To',
                        'value' => function($model) {
                            $user = \app\models\UserInfo::findOne(['id'=>$model->employee_id]);
                            return ($user)? $user->name.' '.$user->lastname : 'Unassigned';
                        },
                        'visible' => (Yii::$app->user->identity->role == 10 || Yii::$app->user->identity->role == 20),
                        'headerOptions' => ['style' => 'color: #0d6efd;']

                    ],

                    // 4. PRIORITY
                    [
                        'attribute' => 'priority',
                        'format' => 'raw',
                        'filter' => ['urgent'=>'Urgent', 'high'=>'High', 'medium'=>'Medium', 'low'=>'Low'],
                        'value' => function ($model) {
                            $priority = strtolower(trim($model->priority));
                            $colors = ['urgent'=>'bg-danger', 'high'=>'bg-warning text-dark', 'medium'=>'bg-info', 'low'=>'bg-success'];
                            $color = $colors[$priority] ?? 'bg-secondary';
                            return "<span class='badge {$color}' style='font-size: 90%;'>{$model->priority}</span>";
                        },
                    ],

                    // 5. STATUS
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                        'value' => function ($model) {
                            $status = $model->status ?? 'Pending';
                            $colors = ['Completed'=>'text-success', 'In Progress'=>'text-primary', 'Declined'=>'text-danger','Overdue'=>'text-danger', 'Pending'=>'text-warning'];
                            $class = $colors[$status] ?? 'text-secondary';
                            return "<span class='{$class}' style='font-weight:bold; text-transform:uppercase; font-size:0.9em;'>{$status}</span>";
                        }
                    ],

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
                    // 7. ACTIONS (Update, Delete, Reassign)
                    [
                        'class' => ActionColumn::class,
                        'header' => 'Actions',
                        'template' => '{view} {update} {reassign}',
                        'buttons' => [
                            // UPDATE BUTTON (Now Triggers Modal)
                            'update' => function ($url, $model) {
                                return Html::button('<i class="fas fa-edit"></i>', [
                                    'class' => 'btn btn-sm btn-outline-primary btn-update',
                                    'title' => 'Edit Task',
                                    // Pass data to JS
                                    'data-id' => $model->id,
                                    'data-title' => $model->title,
                                    'data-desc' => $model->description,
                                    'data-prio' => $model->priority,
                                    'data-due' => $model->due_date,
                                    'data-emp' => $model->employee_id,
                                ]);
                            },
                            // REASSIGN BUTTON
                            'reassign' => function ($url, $model) {
                                return Html::button('<span class="fas fa-user-edit"></span>', [
                                    'title' => 'Quick Reassign',
                                    'class' => 'btn btn-sm btn-outline-info btn-reassign',
                                    'style' => 'margin-left:5px;',
                                    'data-id' => $model->id,
                                    'data-title' => $model->title,
                                    'data-current' => $model->employee_id
                                ]);
                            }
                        ],
                        'urlCreator' => function ($action, Task $model, $key, $index, $column) {
                            return Url::toRoute([$action, 'id' => $model->id]);
                        }
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>

<?php
// =========================================================
// MODAL A: CREATE NEW TASK (BOOTSTRAP 4)
// =========================================================
Modal::begin([
    'title' => '<h4><i class="fas fa-plus-circle text-success"></i> Create New Task</h4>',
    'id' => 'createTaskModal',
    'size' => Modal::SIZE_LARGE,
    'closeButton' => [
        'label' => '<i class="fas fa-times"></i>', // Use a smooth icon instead of "x"
        'class' => 'close', 
        // This CSS removes the ugly box/border:
        'style' => 'background: transparent; border: none; font-size: 24px; color: #999; opacity: 0.8; line-height: 1;',
        'data-dismiss' => 'modal', 
        'data-bs-dismiss' => 'modal'
    ],]);
    $form = ActiveForm::begin(['action' => ['create'], 'method' => 'post']);
    
    echo '<div class="row">';
    echo '<div class="col-md-12">'.$form->field($newTask, 'title')->textInput(['placeholder' => 'Enter task title...'])->label('Task Title').'</div>';
    echo '<div class="col-md-12">'.$form->field($newTask, 'description')->textarea(['rows' => 4, 'placeholder' => 'Instructions...'])->label('Description').'</div>';
    echo '<div class="col-md-6">'.$form->field($newTask, 'priority')->dropDownList(['Low'=>'Low', 'Medium'=>'Medium', 'High'=>'High', 'Urgent'=>'Urgent'], ['prompt'=>'Select...']).'</div>';
    
    echo '<div class="col-md-6">';
    echo $form->field($newTask, 'due_date')->widget(DatePicker::classname(), [
        'type' => DatePicker::TYPE_COMPONENT_APPEND,
        'pluginOptions' => [
            'autoclose' => true,
            'startDate' => date('Y-m-d'), // Ensure this is today's date
            'format' => 'yyyy-mm-dd',
            'todayHighlight' => true,
            'orientation' => 'auto bottom',
            'zIndexOffset' => 1050,
        ],
        'options' => ['autocomplete' => 'off']
    ]);
    echo '</div>';

    echo '<div class="col-md-12">'.$form->field($newTask, 'employee_id')->widget(Select2::classname(), [
        'data' => $employees, 
        'options' => ['placeholder' => 'Select an employee...'],
        'pluginOptions' => ['allowClear' => true, 'dropdownParent' => '#createTaskModal'],
    ])->label('Assign To').'</div>';
    echo '</div>';

    echo '<div class="text-right mt-3">'; // BS4: text-right
    echo Html::button('Cancel', ['class' => 'btn btn-outline-secondary mr-2', 'data-dismiss' => 'modal', 'data-bs-dismiss' => 'modal']);
    echo Html::submitButton('Create Task', ['class' => 'btn btn-success']);
    echo '</div>';

    ActiveForm::end();
Modal::end();

// =========================================================
// MODAL B: UPDATE TASK (BOOTSTRAP 4)
// =========================================================
Modal::begin([
    'title' => '<h4><i class="fas fa-edit text-primary"></i> Edit Task</h4>',
    'id' => 'updateTaskModal',
    'size' => Modal::SIZE_LARGE,
    'closeButton' => [
        'label' => '<i class="fas fa-times"></i>', // Use a smooth icon instead of "x"
        'class' => 'close', 
        // This CSS removes the ugly box/border:
        'style' => 'background: transparent; border: none; font-size: 24px; color: #999; opacity: 0.8; line-height: 1;',
        'data-dismiss' => 'modal', 
        'data-bs-dismiss' => 'modal'
    ],]);
    $formUpdate = ActiveForm::begin(
        ['id' => 'update-form', 
        'action' => ['update'],
        'method' => 'post', 
        'enableClientValidation' => true,
        'enableAjaxValidation' => false]);
    
    echo '<div class="row">';
    echo Html::hiddenInput('task_id', '', ['id' => 'hidden-task-id']);
    echo '<div class="col-md-12">'.$formUpdate->field($updateTask, 'title')->textInput(['id' => 'upd-title'])->label('Task Title').'</div>';
    echo '<div class="col-md-12">'.$formUpdate->field($updateTask, 'description')->textarea(['rows' => 4, 'id' => 'upd-desc'])->label('Description').'</div>';
    echo '<div class="col-md-6">'.$formUpdate->field($updateTask, 'priority')->dropDownList(['Low'=>'Low', 'Medium'=>'Medium', 'High'=>'High', 'Urgent'=>'Urgent'], ['id' => 'upd-prio']).'</div>';
    
    echo '<div class="col-md-6">';
    echo $formUpdate->field($updateTask, 'due_date')->widget(DatePicker::classname(), [
        'type' => DatePicker::TYPE_COMPONENT_APPEND,
        'options' => ['id' => 'upd-due', 'autocomplete' => 'off'],
        'pluginOptions' => [
            'autoclose' => true,
            'startDate' => date('Y-m-d'), // Ensure this is today's date
            'format' => 'yyyy-mm-dd',
            'todayHighlight' => true,
            'orientation' => 'auto bottom',
            'zIndexOffset' => 1050,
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

    echo '<div class="text-right mt-3">'; // BS4: text-right
    echo Html::button('Cancel', ['class' => 'btn btn-outline-secondary mr-2', 'data-dismiss' => 'modal', 'data-bs-dismiss' => 'modal']);
    echo Html::submitButton('Save Changes', ['class' => 'btn btn-primary']);
    echo '</div>';

    ActiveForm::end();
Modal::end();

// =========================================================
// MODAL C: REASSIGN TASK (BOOTSTRAP 4)
// =========================================================
Modal::begin([
    'title' => '<h4><i class="fas fa-exchange-alt text-info"></i> Reassign Task</h4>',
    'id' => 'reassignModal',
    'size' => Modal::SIZE_DEFAULT,
    'closeButton' => [
        'label' => '<i class="fas fa-times"></i>', // Use a smooth icon instead of "x"
        'class' => 'close', 
        // This CSS removes the ugly box/border:
        'style' => 'background: transparent; border: none; font-size: 24px; color: #999; opacity: 0.8; line-height: 1;',
        'data-dismiss' => 'modal', 
        'data-bs-dismiss' => 'modal'
    ],]);
    $form2 = ActiveForm::begin(['action' => ['reassign-task'], 'method' => 'post','options' => ['id' => 'reassign-form'] ]);
    echo Html::hiddenInput('task_id', '', ['id' => 'reassign-hidden-id']);
    echo '<div class="alert alert-info small">Reassigning: <strong><span id="modalTaskTitle"></span></strong><br>Status will reset to "Pending".</div>';
    
    echo '<div class="form-group"><label>New Employee</label>';
    echo Select2::widget([
        'name' => 'employee_id',
        'data' => $employees,
        'options' => ['id' => 'reassignDropdown', 'placeholder' => 'Select...'],
        'pluginOptions' => ['allowClear' => true, 'dropdownParent' => '#reassignModal'],
    ]);
    echo '</div>';

    echo '<div class="text-right mt-3">'; // BS4: text-right
    echo Html::button('Cancel', ['class' => 'btn btn-outline-secondary mr-2', 'data-dismiss' => 'modal', 'data-bs-dismiss' => 'modal']);
    echo Html::submitButton('Reassign', ['class' => 'btn btn-info']);
    echo '</div>';

    ActiveForm::end();
Modal::end();

// =========================================================
// JAVASCRIPT HANDLERS
// =========================================================
$updateUrl = Url::to(['update']); 
$reassignUrl = Url::to(['reassign-task']);

$script = <<< JS
    // 1. OPEN CREATE MODAL
    $('#btn-create-task').on('click', function() {
        $('#createTaskModal').modal('show');
    });

    // 2. OPEN REASSIGN MODAL
    $('.btn-reassign').on('click', function() {
    var taskId = $(this).data('id');
    var taskTitle = $(this).data('title');
    var currentEmp = $(this).data('current');

    // FIX: Match the ID from your PHP Html::hiddenInput
    $('#reassign-hidden-id').val(taskId); 
    
    $('#modalTaskTitle').text(taskTitle);
    $('#reassignDropdown').val(currentEmp).trigger('change');

    // Form Action Update (Now works because we fixed the PHP Form ID)
    var baseUrl = '$reassignUrl';
    var separator = baseUrl.indexOf('?') !== -1 ? '&' : '?';
    var finalUrl = baseUrl + separator + 'id=' + taskId;

    $('#reassign-form').attr('action', finalUrl);

    $('#reassignModal').modal('show');
    });
    // 3. OPEN UPDATE MODAL
    $('.btn-update').on('click', function() {
    var id = $(this).data('id');

    // Debug: Ensure ID exists
    if(!id) { console.error("Missing Task ID on button!"); return; }

    // Populate the new HIDDEN field
    $('#hidden-task-id').val(id);

    // Populate other fields
    $('#upd-title').val($(this).data('title'));
    $('#upd-desc').val($(this).data('desc'));
    $('#upd-prio').val($(this).data('prio'));
    $('#upd-due').val($(this).data('due'));
    $('#upd-emp').val($(this).data('emp')).trigger('change');

    $('#updateTaskModal').modal('show');
    });

    // 4. HANDLE AJAX FORM SUBMISSION
    $('#update-form').on('beforeSubmit', function(e) {
    var \$form = $(this);
    var \$btn = \$form.find('button[type="submit"]');

    // 1. Get the ID directly from our hidden field
    var id = $('#hidden-task-id').val();

    // 2. Manually construct the URL to ensure ID is present
    var baseUrl = '$updateUrl';
    var separator = baseUrl.indexOf('?') !== -1 ? '&' : '?';
    var finalUrl = baseUrl + separator + 'id=' + id;

    // Debug: Verify URL in console before sending
    console.log("Submitting to:", finalUrl);

    \$btn.prop('disabled', true);

    $.post(finalUrl, \$form.serialize())
    .done(function(result) {
    \$btn.prop('disabled', false);

    if (typeof result === 'object') {
    // Validation Error (JSON)
    \$form.yiiActiveForm('updateMessages', result, true);
    } else {
    // Success (HTML/Redirect)
    $('#updateTaskModal').modal('hide');
    location.reload();
    }
    })
    .fail(function(xhr, status, error) {
    \$btn.prop('disabled', false);
    console.error("Server Error:", xhr.responseText);
    alert("Error saving task. Check console for details.");
    });

    return false; // Prevent default form submission
    });
JS;
$this->registerJs($script);