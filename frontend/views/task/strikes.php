<?php

use app\models\Task;
use app\models\UserInfo;
use app\models\MissedDeadlines;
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

/** @var yii\web\View $this */
/** @var app\models\search\TaskSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Missed Deadlines | ' . Yii::$app->params['siteName'];
$this->params['breadcrumbs'][] = $this->title;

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

            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-striped table-bordered table-hover'],                 
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    // 1. TITLE
                    [
                        'attribute' => 'title',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $task = Task::findOne(['id'=>$model->task_id]);
                            return Html::a($task->title, ['view', 'id' => $task->id], [
                                'style' => 'font-weight:bold; color:#007bff; text-decoration:underline;'
                            ]) . '<br><small class="text-muted">' . substr($task->description, 0, 50) . '...</small>';
                        },
                        'headerOptions' => ['style' => 'color: #0d6efd;']

                    ],

                    // 2. ASSIGNED BY
                    [   
                        'attribute' => 'manager_name',
                        'label' => 'Assigned By',
                        'value' => function($model) {
                            $task = Task::findOne(['id'=>$model->task_id]);
                            $user = \app\models\UserInfo::findOne(['user_id'=>$task->manager_id]);
                            return ($user)? $user->name.' '.$user->lastname : 'System';
                        },
                        // 'visible' => (Yii::$app->user->identity->role == 10),
                        'headerOptions' => ['style' => 'color: #0d6efd;']

                    ],

                    // 3. ASSIGNED TO
                    [
                        'attribute' => 'employee_name',
                        'label' => 'Deadline Missed By',
                        'value' => function($model) {
                            $task = MissedDeadlines::findOne(['task_id'=>$model->task_id]);
                            $user = \app\models\UserInfo::findOne(['id'=>$task->user_id]);
                            return ($user)? $user->name.' '.$user->lastname : 'Unassigned';
                        },
                        // 'visible' => (Yii::$app->user->identity->role == 10 || Yii::$app->user->identity->role == 20),
                        'headerOptions' => ['style' => 'color: #0d6efd;']

                    ],

                    // 4. PRIORITY
                    [
                        'attribute' => 'priority',
                        'format' => 'raw',
                        'filter' => ['urgent'=>'Urgent', 'high'=>'High', 'medium'=>'Medium', 'low'=>'Low'],
                        'value' => function ($model) {
                            $task = Task::findOne(['id'=>$model->task_id]);
                            $priority = strtolower(trim($task->priority));
                            $colors = ['urgent'=>'bg-danger', 'high'=>'bg-warning text-dark', 'medium'=>'bg-info', 'low'=>'bg-success'];
                            $color = $colors[$priority] ?? 'bg-secondary';
                            return "<span class='badge {$color}' style='font-size: 90%;'>{$task->priority}</span>";
                        },
                        'headerOptions' => ['style' => 'color: #0d6efd;']

                    ],                    
                    // [
                    //     'attribute' => 'assigned_by',
                    //     'label' => 'Assigned By',
                    //     'value' => function($model) {
                    //         $user = \app\models\UserInfo::findOne(['user_id'=>$model->manager_id]);
                    //         return ($user)? $user->name.' '.$user->lastname : 'System';
                    //     },
                    // ],
                    // [
                    //     'attribute' => 'assigned_to',
                    //     'label' => 'Assigned To',
                    //     'value' => function($model) {
                    //         $user = \app\models\UserInfo::findOne(['id'=>$model->employee_id]);
                    //         return ($user)? $user->name.' '.$user->lastname : 'Unassigned';
                    //     },
                    // ],

                    // 6. DEADLINE
                    [
                        'attribute' => 'due_date',
                        'label' => 'Deadline',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return "<span style='color:red; font-weight:bold;'><i class='fas fa-exclamation-circle'></i>" . Yii::$app->formatter->asDate($model->due_date) . "</span>";
                        },
                    ], 
                    ['class' => 'kartik\grid\ActionColumn',
                            'template' => '{View}',
                            'buttons' => [                                
                                 'View' => function($url, $model){
                                    return Html::a('<span class="fas fa-eye text-muted" style="margin-left:10px;"></span>', $url, [
                                            'title' => Yii::t('app', 'View Strikes'),
                                            // 'data-confirm' => "Are you sure? This cannot be undone.",
                                            // 'data-method' => "post",
                                        ]);
                                }
                            ],
                            'urlCreator' => function ($action, $model, $key, $index) { 
                                $task = Task::findOne(['id'=>$model->task_id]);                               
                                if ($action === 'View') {
                                    return Yii::$app->request->baseUrl.'/task/view/'.$task->id;
                                }
                                
                            },
                            'headerOptions' => ['style' => 'color: #0d6efd; min-width:180px;'] // Made wider to fit buttons
                        ],                  
                ],
            ]); ?>
        </div>
    </div>
</div>