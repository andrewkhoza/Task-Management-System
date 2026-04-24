<?php

use yii\helpers\Html;
use app\models\TaskTimeline;

/* @var $this yii\web\View */
/* @var $user common\models\User */
/* @var $userInfo app\models\UserInfo */
/* @var $tasks app\models\Task[] */

$employeeName = $userInfo ? $userInfo->name . ' ' . $userInfo->lastname : $user->username;
$this->title = 'Missed Tasks: ' . $employeeName;
$this->params['breadcrumbs'][] = ['label' => 'Tasks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="task-blocked-view">

    <div class="card shadow-sm mt-4 border-danger">
        <div class="card-header bg-danger text-white">
            <h5 class="card-title mb-0"><i class="fas fa-tasks"></i> Tasks with Missed Deadlines</h5>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($tasks)) { ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Task Details</th>
                            <th>Current Status</th>
                            <th>Task Timeline</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $index => $task) { ?>
                        <?php 
                                // Fetch the timeline for this specific task
                                $timelines = TaskTimeline::find()
                                    ->where(['task_id' => $task->id])
                                    ->orderBy(['created_at' => SORT_ASC]) 
                                    ->all();
                                    
                                // Determine Priority Color
                                $priorityClass = 'badge-secondary';
                                if (strtolower($task->priority) === 'high') $priorityClass = 'badge-danger';
                                elseif (strtolower($task->priority) === 'medium') $priorityClass = 'badge-warning text-dark';
                                elseif (strtolower($task->priority) === 'low') $priorityClass = 'badge-success';
                                
                                // Determine Status Color
                                $statusClass = 'badge-secondary';
                                switch(strtolower($task->status)) {
                                    case 'pending': $statusClass = 'badge-secondary'; break;
                                    case 'in progress': $statusClass = 'badge-primary'; break;
                                    case 'overdue': $statusClass = 'badge-danger'; break;
                                    case 'completed':
                                    case 'verified': $statusClass = 'badge-success'; break;
                                    case 'declined': $statusClass = 'badge-dark'; break;
                                }
                            ?>
                        <tr>
                            <td class="font-weight-bold"><?= $index + 1 ?></td>
                            <td>
                                <strong class="text-primary"
                                    style="font-size: 1.1em;"><?= Html::encode($task->title) ?></strong><br>
                                <span class="text-muted small">
                                    <strong>ID:</strong> <?= $task->id ?> |
                                    <strong>Priority:</strong> <span
                                        class="badge <?= $priorityClass ?>"><?= Html::encode(ucfirst($task->priority)) ?></span>
                                </span><br>
                                <div class="mt-1 p-1 bg-light rounded border-left border-danger"
                                    style="display: inline-block;">
                                    <span class="text-danger small font-weight-bold">
                                        <i class="fas fa-clock"></i> Due:
                                        <?= Yii::$app->formatter->asDatetime($task->due_date, 'php:d M Y, H:i') ?>
                                    </span>
                                </div>
                            </td>
                            <td class="align-middle">
                                <span class="badge <?= $statusClass ?> px-2 py-1"
                                    style="font-size: 0.9em;"><?= Html::encode($task->status) ?></span>
                            </td>
                            <td>
                                <?php if (!empty($timelines)) { ?>
                                <div style="max-height: 180px; overflow-y: auto; padding-right: 10px;">
                                    <ul class="list-unstyled mb-0 small">
                                        <?php foreach ($timelines as $tl) { 
                                            // Dynamic Timeline Action Colors
                                            $actionClass = 'badge-info';
                                            $actionText = strtolower($tl->action);
                                            $timelineColor = '#17a2b8'; // default info color
                                            
                                            if (strpos($actionText, 'strike') !== false || strpos($actionText, 'overdue') !== false) {
                                                $actionClass = 'badge-danger';
                                                $timelineColor = '#dc3545';
                                            } elseif (strpos($actionText, 'start') !== false || strpos($actionText, 'complet') !== false || strpos($actionText, 'verif') !== false) {
                                                $actionClass = 'badge-success';
                                                $timelineColor = '#28a745';
                                            } elseif (strpos($actionText, 'creat') !== false) {
                                                $actionClass = 'badge-primary';
                                                $timelineColor = '#007bff';
                                            } elseif (strpos($actionText, 'updat') !== false || strpos($actionText, 'report') !== false) {
                                                $actionClass = 'badge-warning text-dark';
                                                $timelineColor = '#ffc107';
                                            }
                                        ?>
                                        <li class="mb-2"
                                            style="border-left: 3px solid <?= $timelineColor ?>; padding-left: 10px; background-color: #fcfcfc; padding-top: 2px; padding-bottom: 2px;">
                                            <strong
                                                class="text-dark"><?= Yii::$app->formatter->asDatetime($tl->created_at, 'php:d M, H:i') ?></strong><br>
                                            <span
                                                class="badge <?= $actionClass ?>"><?= Html::encode($tl->action) ?></span>
                                            <span class="text-dark ml-1"><?= Html::encode($tl->description) ?></span>
                                        </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                                <?php } else { ?>
                                <span class="text-muted small"><i>No timeline events recorded.</i></span>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php } else { ?>
            <div class="p-5 text-center text-muted bg-light">
                <i class="fas fa-check-circle text-success mb-2" style="font-size: 2em;"></i>
                <p class="mb-0" style="font-size: 1.1em;">No missed tasks found for this user.</p>
            </div>
            <?php } ?>
        </div>
    </div>

</div>