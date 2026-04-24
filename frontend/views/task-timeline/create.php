<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\TaskTimeline $model */

$this->title = 'Create Task Timeline';
$this->params['breadcrumbs'][] = ['label' => 'Task Timelines', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="task-timeline-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
