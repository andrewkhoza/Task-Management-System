<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use frontend\widgets\Alert;
use kartik\grid\GridView;
use kartik\daterange\DateRangePicker;
use yii\web\JsExpression; 

$this->title = 'My Dashboard | ' . Yii::$app->params['siteName'];

// Fallbacks
$date_range = $date_range ?? '';
$status = $status ?? '';
$totalTasks = $totalTasks ?? 0;
$completedTasks = $completedTasks ?? 0;
$dueTodayTasks = $dueTodayTasks ?? 0; 
$activeStrikes = $activeStrikes ?? 0;
$recentActivity = $recentActivity ?? [];

// Status array for the filter
$statusList = [
    'Pending' => 'Pending',
    'In Progress' => 'In Progress',
    'Completed' => 'Completed',
    'Overdue' => 'Overdue',
    'Declined' => 'Declined',
    'Verified' => 'Verified',
];
?>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --primary-color: #007bce;
    --secondary-color: #6c757d;
    --success-color: #10ac84;
    --danger-color: #ff4757;
    --warning-color: #ff9f43;
    --info-color: #0dcaf0;
    --bg-light: #f8f9fc;
    --card-radius: 16px;
}

.ops-dash {
    font-family: 'Outfit', sans-serif;
    padding: 20px 0 40px;
}

.dashboard-card {
    background: white;
    border-radius: var(--card-radius);
    padding: 25px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
    border: 1px solid rgba(0, 0, 0, 0.02);
    position: relative;
    z-index: 10;
}

.kpi-card {
    display: flex;
    align-items: center;
    transition: 0.3s;
    height: 100%;
}

.kpi-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
}

.kpi-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    margin-right: 20px;
    flex-shrink: 0;
}

.kpi-icon.primary {
    background: rgba(0, 123, 206, 0.1);
    color: var(--primary-color);
}

.kpi-icon.success {
    background: rgba(16, 172, 132, 0.1);
    color: var(--success-color);
}

.kpi-icon.danger {
    background: rgba(255, 71, 87, 0.1);
    color: var(--danger-color);
}

.kpi-icon.warning {
    background: rgba(255, 159, 67, 0.1);
    color: var(--warning-color);
}

.kpi-details h3 {
    font-size: 2rem;
    font-weight: 700;
    margin: 0;
    color: #2d3436;
}

.kpi-details span {
    color: #636e72;
    font-size: 0.9rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #f1f2f6;
}

.section-title {
    font-weight: 600;
    font-size: 1.2rem;
    color: #2d3436;
    margin: 0;
}

.dashboard-card form,
.dashboard-card a,
.dashboard-card select {
    position: relative;
    z-index: 50;
}

.custom-table th {
    font-weight: 600;
    color: #636e72;
    border-bottom: 2px solid #f1f2f6;
}

.custom-table td {
    vertical-align: middle;
    border-bottom: 1px solid #f1f2f6;
}

.timeline-item {
    position: relative;
    padding-left: 30px;
    margin-bottom: 20px;
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: var(--primary-color);
    border: 2px solid white;
    box-shadow: 0 0 0 3px rgba(0, 123, 206, 0.2);
}

.timeline-item::after {
    content: '';
    position: absolute;
    left: 5px;
    top: 20px;
    bottom: -20px;
    width: 2px;
    background: #e9ecef;
}

.timeline-item:last-child::after {
    display: none;
}
</style>

<div class="col-12" style="padding:0 20px;">
    <?= Alert::widget() ?>
</div>

<div class="container-fluid ops-dash">

    <div class="dashboard-card mb-4 p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="fw-bold mb-0">Welcome Back, <?= Html::encode($userInfo->name.' '.$userInfo->lastname ) ?>
                </h2>
                <p class="text-muted mb-0 mt-1">Manage your assigned tasks and keep track of your upcoming deadlines.
                </p>
            </div>

            <div class="d-flex align-items-center flex-wrap gap-2">

                <?php $form = ActiveForm::begin([
                    'id' => 'employee-filters',
                    'method' => 'get',
                    'action' => [''], 
                    'options' => ['class' => 'd-flex flex-wrap gap-2 mb-0 align-items-center']
                ]); ?>

                <div style="width: 230px;">
                    <?= DateRangePicker::widget([
                            'name' => 'date_range',
                            'value' => $date_range,
                            'presetDropdown' => true,
                            'options' => [
                                'class' => 'form-control rounded-pill bg-light border fw-500', 
                                'placeholder' => 'All Deadlines'
                            ],
                            'pluginOptions' => [
                                'locale' => [
                                    'format' => 'YYYY-MM-DD', 
                                    'separator' => ' to ', 
                                    'cancelLabel' => 'Clear'
                                ],
                                'opens' => 'left',
                                'autoUpdateInput' => false, 
                                'ranges' => [
                                    "Due Today" => [new JsExpression('moment()'), new JsExpression('moment()')],
                                    "Due Tomorrow" => [new JsExpression("moment().add(1, 'days')"), new JsExpression("moment().add(1, 'days')")],
                                    "Next 7 Days" => [new JsExpression('moment()'), new JsExpression("moment().add(6, 'days')")],
                                    "Next 30 Days" => [new JsExpression('moment()'), new JsExpression("moment().add(29, 'days')")],
                                ]
                            ],
                            'pluginEvents' => [
                                "apply.daterangepicker" => "function(ev, picker) { 
                                    $(this).val(picker.startDate.format('YYYY-MM-DD') + ' to ' + picker.endDate.format('YYYY-MM-DD')); 
                                    $('#employee-filters').submit(); 
                                }",
                                "cancel.daterangepicker" => "function(ev, picker) { 
                                    $(this).val(''); 
                                    $('#employee-filters').submit(); 
                                }"
                            ]
                        ]) ?>
                </div>

                <div style="width: 150px;">
                    <?= Html::dropDownList('status', $status, ['' => 'All Statuses'] + $statusList, [
                            'class' => 'form-select rounded-pill shadow-sm border text-dark fw-500 bg-light',
                            'onchange' => '$("#employee-filters").submit();'
                        ]) ?>
                </div>

                <?php if (!empty($date_range) || !empty($status)) { ?>
                <a href="<?= Url::to(['']) ?>"
                    class="btn btn-outline-danger rounded-pill px-3 shadow-sm d-flex align-items-center"
                    title="Clear Filters"><i class="fas fa-times"></i></a>
                <?php } ?>

                <?php ActiveForm::end(); ?>

                <div class="d-flex gap-2 ms-xl-2">
                    <a href="<?= Url::to(['/task/user-index']) ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="fas fa-list me-1"></i> My Task Board
                    </a>
                </div>

            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-card kpi-card">
                <div class="kpi-icon primary"><i class="fas fa-tasks"></i></div>
                <div class="kpi-details">
                    <h3><?= Html::encode($totalTasks) ?></h3>
                    <span>Assigned to Me</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-card kpi-card">
                <div class="kpi-icon success"><i class="fas fa-check-double"></i></div>
                <div class="kpi-details">
                    <h3><?= Html::encode($completedTasks) ?></h3>
                    <span>My Completed Tasks</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-card kpi-card">
                <div class="kpi-icon warning"><i class="fas fa-calendar-day"></i></div>
                <div class="kpi-details">
                    <h3><?= Html::encode($dueTodayTasks) ?></h3>
                    <span>Tasks Due Today</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-card kpi-card">
                <div class="kpi-icon danger"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="kpi-details">
                    <h3><?= Html::encode($activeStrikes) ?></h3>
                    <span>My Disciplinary Strikes</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-12 col-lg-8">
            <div class="dashboard-card h-100 d-flex flex-column">
                <div class="section-header">
                    <h4 class="section-title"><i class="fas fa-briefcase text-primary me-2"></i> My Assigned Tasks</h4>
                </div>

                <div class="table-responsive flex-grow-1">
                    <?php if (isset($tasksProvider)) { ?>
                    <?= GridView::widget([
                            'dataProvider' => $tasksProvider,
                            'summary' => false, 
                            'bordered' => false, 
                            'striped' => false, 
                            'hover' => true, 
                            'tableOptions' => ['class' => 'table custom-table table-hover mb-0'],
                            'emptyText' => '<div class="text-center text-muted py-4">No tasks found. You are all caught up! 🎉</div>',
                            'columns' => [
                                [
                                    'attribute' => 'title',
                                    'label' => 'Task',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        return '<span class="fw-500 text-dark">' . Html::encode($model->title) . '</span>';
                                    }
                                ],
                                [
                                    'attribute' => 'due_date',
                                    'label' => 'Deadline',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        $date = Yii::$app->formatter->asDate($model->due_date);
                                        $color = $model->status === 'Overdue' ? 'text-danger' : 'text-muted';
                                        return '<span class="fw-bold ' . $color . '"><i class="far fa-calendar-alt me-1"></i> ' . $date . '</span>';
                                    }
                                ],
                                [
                                    'attribute' => 'status',
                                    'label' => 'Status',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        $badges = [
                                            'Pending' => '<span class="badge bg-secondary rounded-pill">Pending</span>',
                                            'In Progress' => '<span class="badge bg-info text-dark rounded-pill">In Progress</span>',
                                            'Completed' => '<span class="badge bg-success rounded-pill">Completed</span>',
                                            'Overdue' => '<span class="badge bg-danger rounded-pill">Overdue</span>',
                                            'Declined' => '<span class="badge bg-warning text-dark rounded-pill">Declined</span>',
                                            'Verified' => '<span class="badge bg-primary rounded-pill">Verified</span>',
                                        ];
                                        return $badges[$model->status] ?? '<span class="badge bg-light text-dark rounded-pill">'.$model->status.'</span>';
                                    }
                                ],
                                [
                                    'label' => 'Action',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        return Html::a('View Task', ['/task/view', 'id' => $model->id], ['class' => 'btn btn-sm btn-outline-primary rounded-pill px-3']);
                                    }
                                ],
                            ],
                        ]); ?>
                    <?php } ?>
                </div>

            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="dashboard-card h-100 d-flex flex-column">
                <div class="section-header">
                    <h4 class="section-title"><i class="fas fa-history text-success me-2"></i> My Recent Activity</h4>
                </div>

                <div class="pt-2 flex-grow-1">
                    <?php if (empty($recentActivity)) { ?>
                    <p class="text-muted text-center">No recent activity on your account.</p>
                    <?php } else { ?>
                    <?php foreach ($recentActivity as $log) { ?>
                    <div class="timeline-item">
                        <h6 class="mb-1 fw-bold text-dark" style="font-size: 0.95rem;">
                            <?= Html::encode($log->action) ?>
                        </h6>
                        <p class="mb-1 small text-muted"><?= Html::encode($log->description) ?></p>
                        <small class="text-primary fw-500">
                            <?= Yii::$app->formatter->asRelativeTime($log->created_at) ?>
                        </small>
                    </div>
                    <?php } ?>
                    <?php } ?>
                </div>

            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="section-header border-bottom-0 pb-0">
                    <h4 class="section-title mb-0"><i class="fas fa-exclamation-triangle text-danger me-2"></i>
                        Missed Deadlines</h4>
                </div>

                <div class="table-responsive mt-3">
                    <?php if (isset($strikesProvider)) { ?>
                    <?= GridView::widget([
                            'dataProvider' => $strikesProvider,
                            'summary' => false, 
                            'bordered' => false, 
                            'striped' => false, 
                            'hover' => true, 
                            'tableOptions' => ['class' => 'table custom-table table-hover mb-0'],
                            'emptyText' => '<div class="text-center py-5">
                                                <i class="fas fa-check-circle text-success mb-2" style="font-size: 3rem; opacity: 0.8;"></i>
                                                <h5 class="fw-bold text-dark mt-2">Outstanding Work!</h5>
                                                <p class="text-muted">You currently have zero active strikes.</p>
                                            </div>',
                            'columns' => [
                                [
                                    'label' => 'Related Task',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        return '<span class="fw-bold text-dark">' . Html::encode($model->task->title ?? 'Unknown Task') . '</span>';
                                    }
                                ],
                                [
                                    'label' => 'Original Deadline',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        $date = Yii::$app->formatter->asDate($model->task->due_date ?? '');
                                        return '<span class="text-danger fw-500"><i class="far fa-calendar-times me-1"></i> ' . $date . '</span>';
                                    }
                                ],
                                [
                                    'attribute' => 'date_created',
                                    'label' => 'Strike Issued On',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        return '<span class="text-muted">' . Yii::$app->formatter->asDatetime($model->date_created, 'php:d M Y, H:i') . '</span>';
                                    }
                                ],
                                [
                                    'label' => 'Status',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        return '<span class="badge bg-danger rounded-pill px-3">Active Strike</span>';
                                    }
                                ],
                                [
                                    'label' => 'Action',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        return Html::a('View Task', ['/task/view', 'id' => $model->task_id], ['class' => 'btn btn-sm btn-outline-danger rounded-pill px-3']);
                                    }
                                ],
                            ],
                        ]); ?>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>