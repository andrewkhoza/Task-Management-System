<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\MissedDeadlines $model */

$this->title = 'Update Missed Deadlines: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Missed Deadlines', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="missed-deadlines-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
