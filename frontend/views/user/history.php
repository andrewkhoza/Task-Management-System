<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use frontend\widgets\Alert;

$this->title = 'My Work History';
$this->params['breadcrumbs'][] = ['label' => 'Tasks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title">
                <i class="fas fa-history text-primary"></i> <?= Html::encode($this->title) ?>
            </h4>
        </div>
        <div class="col-7 align-self-center">
            <div class="text-right text-muted small">
                Showing your combined verified tasks and missed deadlines.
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
                // filterModel removed because we are using a merged ArrayDataProvider
                'tableOptions' => ['class' => 'table table-striped table-bordered table-hover'],
                'summary' => 'Total History Records: <b>{totalCount}</b>',
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    // 1. Task Title
                    [
                        'attribute' => 'title',
                        'label' => 'Task Name',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return Html::a(Html::encode($model['title']), ['view', 'id' => $model['task_id']], [
                                'style' => 'font-weight:bold; color:#555;'
                            ]);
                        },
                    ],

                    // 2. Priority
                    [
                        'attribute' => 'priority',
                        'format' => 'raw',
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                        'value' => function ($model) {
                            $priority = strtolower(trim($model['priority']));
                            $badgeClass = 'badge ';
                            switch ($priority) {
                                case 'urgent': $badgeClass .= 'bg-danger'; break;
                                case 'high':   $badgeClass .= 'bg-warning text-dark'; break;
                                case 'medium': $badgeClass .= 'bg-info'; break;
                                case 'low':    $badgeClass .= 'bg-success'; break;
                                default:       $badgeClass .= 'bg-secondary';
                            }
                            return "<span class='{$badgeClass}' style='padding:5px 10px;'>{$model['priority']}</span>";
                        },
                    ],

                    // 3. Dates Comparison
                    [
                        'label' => 'Timeline',
                        'format' => 'raw',
                        'contentOptions' => ['style' => 'font-size:0.9em;'],
                        'value' => function ($model) {
                            $due = Yii::$app->formatter->asDate($model['due_date'], 'php:d M Y');
                            
                            if ($model['record_type'] === 'Missed') {
                                return "Deadline: <b>{$due}</b><br><span class='text-danger'>Did not complete</span>";
                            }

                            $done = Yii::$app->formatter->asDate($model['completed_at'], 'php:d M Y');
                            return "Due: <b>{$due}</b><br><span class='text-muted'>Done: {$done}</span>";
                        }
                    ],

                    // 4. PERFORMANCE & STATUS
                    [
                        'label' => 'Status & Performance',
                        'format' => 'raw',
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                        'value' => function ($model) {
                            // If it's a Missed Deadline Record
                            if ($model['record_type'] === 'Missed') {
                                return '<span class="text-danger font-weight-bold"><i class="fas fa-times-circle"></i> Missed Deadline</span><br>' . 
                                       '<span class="badge bg-danger mt-1"><i class="fas fa-fire"></i> Strike Applied</span>';
                            }

                            // If it's a Verified Task Record
                            $due = strtotime($model['due_date'] . ' 18:00:00');
                            $done = strtotime($model['completed_at']);

                            $perfHtml = '';
                            if ($done <= $due) {
                                $perfHtml = '<span class="badge bg-success mt-1">On Time</span>';
                            } else {
                                $daysLate = ceil(($done - $due) / (60 * 60 * 24));
                                $perfHtml = '<span class="badge bg-warning text-dark mt-1">Late ('.$daysLate.' days)</span>';
                            }

                            return '<span class="text-primary font-weight-bold"><i class="fas fa-check-double"></i> Verified</span><br>' . $perfHtml;
                        },
                    ],      

                    // 5. Action (Only View)
                    [
                        'class' => ActionColumn::class,
                        'header' => 'Actions',
                        'template' => '{view}',
                        'buttons' => [
                            'view' => function ($url, $model) {
                                return Html::a('<i class="fas fa-search"></i> View Task', ['view', 'id' => $model['task_id']], [
                                    'class' => 'btn btn-sm btn-outline-secondary',
                                ]);
                            },
                        ],
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>