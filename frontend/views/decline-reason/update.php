<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DeclineReason $model */

$this->title = 'Update Decline Reason: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Decline Reasons', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="decline-reason-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
