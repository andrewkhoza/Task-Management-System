<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\MissedDeadlines $model */

$this->title = 'Create Missed Deadlines';
$this->params['breadcrumbs'][] = ['label' => 'Missed Deadlines', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="missed-deadlines-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
