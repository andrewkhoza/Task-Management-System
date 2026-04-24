<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use frontend\widgets\Alert;
use kartik\grid\GridView;
use kartik\select2\Select2;
use kartik\daterange\DateRangePicker;

$this->title = 'HR Dashboard | ' . Yii::$app->params['siteName'];

// Fallbacks
$date_range = $date_range ?? '';
$user_id = $user_id ?? '';
$status = $status ?? '';
$users = $users ?? [];
$totalEmployees = $totalEmployees ?? 0;
$blockedEmployees = $blockedEmployees ?? 0; // NEW FALLBACK
$completedTasks = $completedTasks ?? 0;
$overdueTasks = $overdueTasks ?? 0;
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

.kpi-icon.dark {
    background: rgba(33, 37, 41, 0.1);
    color: #212529;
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
    font-size: 0.85rem;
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
.dashboard-card select,
.dashboard-card .select2-container {
    position: relative;
    z-index: 50;
}

.select2-container--krajee-bs5 .select2-selection,
.select2-container--default .select2-selection--single {
    border-radius: 50rem !important;
    padding: 4px 15px;
    height: 38px;
    border: 1px solid #dee2e6;
    background-color: #f8f9fa;
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    top: 6px;
    right: 15px;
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
                <h2 class="fw-bold mb-0">HR & Performance</h2>
                <p class="text-muted mb-0 mt-1">Monitor workforce productivity and disciplinary strikes.</p>
            </div>

            <div class="d-flex align-items-center flex-wrap gap-2">

                <?php $form = ActiveForm::begin([
                    'id' => 'hr-filters',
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
                                'placeholder' => 'All Time (Select Range)'
                            ],
                            'pluginOptions' => [
                                'locale' => ['format' => 'Y-m-d', 'separator' => ' to ', 'cancelLabel' => 'Clear'],
                                'opens' => 'left',
                                'autoUpdateInput' => false, 
                            ],
                            'pluginEvents' => [
                                "apply.daterangepicker" => "function(ev, picker) { $(this).val(picker.startDate.format('YYYY-MM-DD') + ' to ' + picker.endDate.format('YYYY-MM-DD')); $('#hr-filters').submit(); }",
                                "cancel.daterangepicker" => "function(ev, picker) { $(this).val(''); $('#hr-filters').submit(); }"
                            ]
                        ]) ?>
                </div>

                <div style="width: 220px;">
                    <?= Select2::widget([
                            'name' => 'user_id',
                            'value' => $user_id,
                            'data' => $users,
                            'options' => ['placeholder' => 'Select Employee'],
                            'pluginOptions' => ['allowClear' => true],
                            'pluginEvents' => ['change' => 'function() { $("#hr-filters").submit(); }']
                        ]) ?>
                </div>

                <div style="width: 150px;">
                    <?= Html::dropDownList('status', $status, ['' => 'All Statuses'] + $statusList, [
                            'class' => 'form-select rounded-pill shadow-sm border text-dark fw-500 bg-light',
                            'onchange' => '$("#hr-filters").submit();'
                        ]) ?>
                </div>

                <?php if (!empty($date_range) || !empty($status) || !empty($user_id)) { ?>
                <a href="<?= Url::to(['']) ?>"
                    class="btn btn-outline-danger rounded-pill px-3 shadow-sm d-flex align-items-center"
                    title="Clear All Filters"><i class="fas fa-times"></i></a>
                <?php } ?>

                <?php ActiveForm::end(); ?>

                <div class="d-flex gap-2 ms-xl-2">
                    <a href="<?= Url::to(['export', 'date_range' => $date_range, 'user_id' => $user_id, 'status' => $status]) ?>"
                        class="btn btn-dark rounded-pill px-4 shadow-sm">
                        <i class="fas fa-file-export me-1"></i> Export Data
                    </a>
                </div>

            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-lg-4 col-xl">
            <div class="dashboard-card kpi-card">
                <div class="kpi-icon primary"><i class="fas fa-users"></i></div>
                <div class="kpi-details">
                    <h3><?= Html::encode($totalEmployees) ?></h3>
                    <span>Active Staff</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4 col-xl">
            <div class="dashboard-card kpi-card">
                <div class="kpi-icon dark"><i class="fas fa-user-lock"></i></div>
                <div class="kpi-details">
                    <h3><?= Html::encode($blockedEmployees) ?></h3>
                    <span>Blocked Users</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4 col-xl">
            <div class="dashboard-card kpi-card">
                <div class="kpi-icon success"><i class="fas fa-check-circle"></i></div>
                <div class="kpi-details">
                    <h3><?= Html::encode($completedTasks) ?></h3>
                    <span>Completed Tasks</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4 col-xl">
            <div class="dashboard-card kpi-card">
                <div class="kpi-icon warning"><i class="fas fa-clock"></i></div>
                <div class="kpi-details">
                    <h3><?= Html::encode($overdueTasks) ?></h3>
                    <span>Overdue Tasks</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4 col-xl">
            <div class="dashboard-card kpi-card">
                <div class="kpi-icon danger"><i class="fas fa-gavel"></i></div>
                <div class="kpi-details">
                    <h3><?= Html::encode($activeStrikes) ?></h3>
                    <span>Active Strikes</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-12 col-lg-8">
            <div class="dashboard-card h-100 d-flex flex-column">
                <div class="section-header">
                    <h4 class="section-title"><i class="fas fa-clipboard-list text-primary me-2"></i> Employee
                        Performance Overview</h4>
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
                            'emptyText' => '<div class="text-center text-muted py-4">No data found matching your filters.</div>',
                            'columns' => [
                                [
                                    'label' => 'Employee',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        $name = $model->employee ? $model->employee->name . ' ' . $model->employee->lastname : 'Unassigned';
                                        return '<span class="fw-bold"><i class="fas fa-user-circle text-muted me-1"></i> ' . Html::encode($name) . '</span>';
                                    }
                                ],
                                [
                                    'attribute' => 'title',
                                    'label' => 'Task Context',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        return '<span class="text-muted">' . Html::encode($model->title) . '</span>';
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
                                        ];
                                        return $badges[$model->status] ?? '<span class="badge bg-light text-dark rounded-pill">'.$model->status.'</span>';
                                    }
                                ],
                                [
                                    'label' => 'Disciplinary',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        $missed = \app\models\MissedDeadlines::find()->where(['task_id' => $model->id, 'is_active' => 1])->one();
                                        return $missed
                                            ? '<span class="badge bg-danger rounded-pill"><i class="fas fa-flag me-1"></i> Strike Issued</span>'
                                            : '<span class="badge bg-light text-muted rounded-pill">Clear</span>';
                                    }
                                ],
                                [
                                    'label' => 'Review',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        return Html::a('View', ['/task/view', 'id' => $model->id], ['class' => 'btn btn-sm btn-outline-primary rounded-pill px-3']);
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
                    <h4 class="section-title"><i class="fas fa-heartbeat text-danger me-2"></i> System Audit Pulse</h4>
                </div>

                <div class="pt-2 flex-grow-1">
                    <?php if (empty($recentActivity)) { ?>
                    <p class="text-muted text-center">No recent activity.</p>
                    <?php } else { ?>
                    <?php foreach ($recentActivity as $log) { ?>
                    <div class="timeline-item">
                        <h6 class="mb-1 fw-bold text-dark" style="font-size: 0.95rem;">
                            <?= Html::encode($log->user ? $log->user->name : 'System') ?>
                            <span class="text-muted fw-normal">| <?= Html::encode($log->action) ?></span>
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
                <div class="section-header">
                    <h4 class="section-title"><i class="fas fa-user-lock text-dark me-2"></i> Inactive & Blocked
                        Accounts</h4>
                </div>

                <div class="table-responsive">
                    <?php if (isset($blockedUsersProvider)) { ?>
                    <?= GridView::widget([
                            'dataProvider' => $blockedUsersProvider,
                            'summary' => false,
                            'bordered' => false,
                            'striped' => false,
                            'hover' => true,
                            'tableOptions' => ['class' => 'table custom-table table-hover mb-0'],
                            'emptyText' => '<div class="text-center text-muted py-4">No blocked or inactive users found.</div>',
                            'columns' => [
                                [
                                    'label' => 'Full Name',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        return '<span class="fw-bold text-dark">' . Html::encode($model->name . ' ' . $model->lastname) . '</span>';
                                    }
                                ],
                                [
                                    'attribute' => 'cell',
                                    'label' => 'Contact',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        return '<span class="text-muted"><i class="fas fa-phone-alt me-1"></i> ' . Html::encode($model->cell) . '</span>';
                                    }
                                ],
                                [
                                    'attribute' => 'user.email',
                                    'label' => 'Email Address',
                                    'format' => 'email',
                                ],
                                [
                                    'label' => 'Strikes',
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                        $strikes = $model->user->strike_count ?? 0;
                                        $color = 'success';
                                        if ($strikes == 1) $color = 'warning';
                                        if ($strikes == 2) $color = 'danger';
                                        if ($strikes >= 3) $color = 'dark';
                                        return '<span class="badge bg-' . $color . ' rounded-pill px-3">' . $strikes . ' / 3</span>';
                                    },
                                ],
                                [
                                    'attribute' => 'user.status',
                                    'label' => 'System Status',
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                        if ($model->user->status == 10) {
                                            return '<span class="badge bg-success rounded-pill px-3">Active</span>';
                                        } else {
                                            return '<span class="badge bg-danger rounded-pill px-3">Blocked</span>';
                                        }
                                    },
                                ],
                                [
                                    'class' => 'kartik\grid\ActionColumn',
                                    'header' => 'Admin Actions',
                                    'template' => '<div class="d-flex gap-2 justify-content-start">{View}</div>',
                                    'buttons' => [
                                        'View' => function($url, $model){
                                            return Html::a('<i class="fas fa-eye text-primary"></i>', Yii::$app->request->baseUrl.'/task/blocked-view/'.$model->user_id, [
                                                'class' => 'btn btn-sm btn-light border rounded-circle shadow-sm',
                                                'title' => Yii::t('app', 'View Details'),
                                            ]);
                                        },
                                        
                                    ],
                                ],
                            ],
                        ]); ?>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>