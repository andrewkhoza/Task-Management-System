<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DeclineReason $model */

$this->title = 'Create Decline Reason';
$this->params['breadcrumbs'][] = ['label' => 'Decline Reasons', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="decline-reason-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
