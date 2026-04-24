<?php

use app\models\Task;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use frontend\widgets\Alert;

/** @var yii\web\View $this */
/** @var app\models\search\TaskSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Completed Tasks';
$this->params['breadcrumbs'][] = ['label' => 'Tasks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title">
                <i class="fas fa-check-double text-success"></i> <?= Html::encode($this->title) ?>
            </h4>
        </div>
        <div class="col-7 align-self-center">
        </div>
    </div>
</div>

<div class="col-12" style="padding:0 20px;">
    <?php foreach (Yii::$app->session->getAllFlashes() as $key => $message){ 
        $cssClass = ($key === 'error') ? 'danger' : $key; ?>
    <div class="alert alert-<?= $cssClass ?> alert-dismissible fade show shadow-sm" role="alert">
        <?= $message ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"
            style="background:transparent; border:none; float:right;">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php } ?>
</div>

<div class="card card-body">
    <div class="row">
        <div class="col-12">

            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-striped table-bordered table-hover'],
                'summary' => 'Showing <b>{begin}-{end}</b> of <b>{totalCount}</b> completed tasks.',
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    // 1. Task Title
                    [
                        'attribute' => 'title',
                        'label' => 'Task',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return Html::a($model->title, ['view', 'id' => $model->id], [
                                'style' => 'font-weight:bold; color:#555; text-decoration:line-through;'
                            ]) . '<br><small class="text-muted">Managed by: ' . ($model->manager->username ?? 'Unknown') . '</small>';
                        },
                    ],

                    // 2. Priority
                    [
                        'attribute' => 'priority',
                        'format' => 'raw',
                        'filter' => ['urgent'=>'Urgent', 'high'=>'High', 'medium'=>'Medium', 'low'=>'Low'],
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                        'value' => function ($model) {
                            $priority = strtolower(trim($model->priority));
                            $badgeClass = 'badge ';
                            switch ($priority) {
                                case 'urgent': $badgeClass .= 'bg-danger'; break;
                                case 'high':   $badgeClass .= 'bg-warning text-dark'; break;
                                case 'medium': $badgeClass .= 'bg-info'; break;
                                case 'low':    $badgeClass .= 'bg-success'; break;
                                default:       $badgeClass .= 'bg-secondary';
                            }
                            return "<span class='{$badgeClass}' style='padding:5px 10px;'>{$model->priority}</span>";
                        },
                    ],

                    // 3. Due Date
                    [
                        'attribute' => 'due_date',
                        'label' => 'Due Date',
                        'format' => ['date', 'php:d M Y'],
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                    ],

                    // 4. Completed Date & Performance Check
                    [
                        'attribute' => 'completed_at',
                        'label' => 'Completion Status',
                        'format' => 'raw',
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                        'value' => function ($model) {
                            if (empty($model->completed_at)) return '-';
                            
                            $due = strtotime($model->due_date);
                            $done = strtotime($model->completed_at);
                            $dateStr = Yii::$app->formatter->asDate($model->completed_at, 'php:d M Y');

                            // Logic: Did they finish before the deadline?
                            if ($done <= $due) {
                                return '<span class="text-success font-weight-bold"><i class="fas fa-check-circle"></i> On Time</span><br><small>'.$dateStr.'</small>';
                            } else {
                                return '<span class="text-danger font-weight-bold"><i class="fas fa-history"></i> Late</span><br><small>'.$dateStr.'</small>';
                            }
                        },
                    ],

                    // 5. Actions (Only View needed for history)
                    [
                        'class' => ActionColumn::class,
                        'header' => 'Actions',
                        'headerOptions' => ['style' => 'width:80px; text-align:center;'],
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                        'template' => '{view}',
                        'buttons' => [
                            'view' => function ($url, $model) {
                                return Html::a('<i class="fas fa-eye"></i>', $url, [
                                    'title' => 'Review Details',
                                    'class' => 'btn btn-sm btn-outline-secondary',
                                ]);
                            },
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