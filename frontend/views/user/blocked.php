<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use frontend\widgets\Alert;
use yii\grid\ActionColumn;
use yii\helpers\Url;
use app\models\UserInfo;



/* @var $this yii\web\View */
/* @var $searchModel app\models\search\DivisionsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->title = 'Blocked Users';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title"><?= Html::encode($this->title) ?></h4>
            <div class="d-flex align-items-center">
            </div>
        </div>
        <div class="col-7 align-self-center">
            <div class="d-flex no-block justify-content-end align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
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
                'responsiveWrap' => false,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                        // 'id',
                        // 'user_id',
                        'name',
                        'lastname',
                        'cell',
                        [
                            'attribute' =>'user.email',
                            'headerOptions' => ['style' => 'color: #0d6efd;']

                        ],
                        [
                            'label' => 'Strikes',
                            'attribute' => 'user.strike_count',
                            'format' => 'raw',
                            'value' => function ($model) {
                                $strikes = $model->user->strike_count ?? 0;
                                
                                // Color Logic: 0=Green, 1=Yellow, 2=Orange, 3=Red
                                $color = 'success';
                                if ($strikes == 1) $color = 'warning';
                                if ($strikes == 2) $color = 'danger'; // Orange/Red
                                if ($strikes >= 3) $color = 'dark';

                                return '<span class="badge bg-' . $color . '" style="font-size:12px;">' 
                                    . $strikes . ' / 3</span>';
                            },
                            'headerOptions' => ['style' => 'color: #0d6efd; text-align:center;'],
                            'contentOptions' => ['style' => 'text-align:center;'],
                        ],
                        [
                            'attribute' => 'user.status',
                            'format' => 'raw',
                            'headerOptions' => ['style' => 'color: #0d6efd;'],
                            'value' => function ($model) {
                                if ($model->user->status == 10) {
                                    return '<span class="badge bg-success">Active</span>';
                                } else {
                                    // Show "Blocked" with the date if available
                                    return '<span class="badge bg-danger">Blocked</span>';
                                }
                            },
                        ],

                        ['class' => 'kartik\grid\ActionColumn',
                            'template' => '{View} {Update} {Password} {ResetStrike} {Disable} {Enable} ',
                            'buttons' => [
                                // ... (Keep View, Update, Password as you have them) ...
                                'Password' => function ($url, $model) {
                                    if(Yii::$app->user->identity->role == 10){
                                        return Html::a('<span class="fas fa-briefcase" style="margin-right:4px;"></span>', $url, [
                                                    'title' => Yii::t('app', 'Password'),
                                                    //'class' => 'open-modal',
                                                    'data-id' => $model->user_id,
                                                    'aria-label' => "Change User Password",
                                                    'data-pjax' => "0",
                                        ]);
                                    }else{
                                        return '';
                                    }
                                },
                            
                                // --- NEW BUTTON: RESET STRIKES ---
                                'ResetStrike' => function ($url, $model) {
                                    // Only show if user has strikes
                                    if ($model->user->strike_count > 0) {
                                        return Html::a('<span class="fas fa-refresh text-success" style="margin-right:4px;"></span>', $url,[
                                            'title' => Yii::t('app', 'Reset Strikes'),
                                            // Updated confirmation message
                                            'data-confirm' => "Are you sure you want to reset strikes from this user?",
                                            'data-method' => "post",
                            ]);
                                    }
                                    return '';
                                },
                                // --- EXISTING DISABLE/ENABLE (Keep your logic) ---
                                'Disable' => function ($url, $model) {
                                    if(Yii::$app->user->identity->role == 10 && $model->user->status == 10){
                                        return Html::a('<span class="fas fa-ban text-danger" style="margin-right:4px;"></span>', $url, [
                                            'title' => Yii::t('app', 'Disable/Block'),
                                            'data-confirm' => "Block this user access?",
                                        ]);
                                    }
                                    return '';
                                },
                                'Enable' => function ($url, $model) {
                                    if(in_array(Yii::$app->user->identity->role,[10,30]) && $model->user->status != 10){
                                        return Html::a('<span class="fas fa-check text-success" style="margin-right:4px;"></span>', $url, [
                                            'title' => Yii::t('app', 'Unblock/Enable'),
                                            'data-confirm' => "Restore access for this user?",
                                        ]);
                                    }
                                    return '';
                                },
                                
                                // --- RESTORE DELETE (Super Admins need this for cleanup) ---
                                'Delete' => function ($url, $model) {
                                    if(Yii::$app->user->identity->role == 10){
                                        return Html::a('<span class="fas fa-trash-alt text-muted" style="margin-left:10px;"></span>', $url, [
                                            'title' => Yii::t('app', 'Delete Permanently'),
                                            'data-confirm' => "Are you sure? This cannot be undone.",
                                            'data-method' => "post",
                                        ]);
                                    }
                                    return '';
                                },
                                'View' => function($url, $model){
                                    return Html::a('<span class="fas fa-eye text-muted" style="margin-left:10px;"></span>', $url, [
                                            'title' => Yii::t('app', 'View Strikes'),
                                            // 'data-confirm' => "Are you sure? This cannot be undone.",
                                            // 'data-method' => "post",
                                        ]);
                                }
                            ],
                            'urlCreator' => function ($action, $model, $key, $index) {
                                if ($action === 'ResetStrike') {
                                    return Yii::$app->request->baseUrl.'/task/reset-strike/'.$model->user_id;
                                }
                                if ($action === 'Disable') {
                                    return Yii::$app->request->baseUrl.'/admin/disable-account?id='.$model->user_id;
                                }
                                if ($action === 'Enable') {
                                    return Yii::$app->request->baseUrl.'/admin/enable-account?id='.$model->user_id;
                                }
                                if ($action === 'Password') {
                                    return Yii::$app->request->baseUrl.'/user/change-password/'.$model->user_id;
                                }
                                if ($action === 'Update') {
                                    return Yii::$app->request->baseUrl.'/admin/admin-update?id='.$model->user_id; // Check your update route
                                }
                                if ($action === 'View') {
                                    return Yii::$app->request->baseUrl.'/task/blocked-view/'.$model->user_id;
                                }
                                // if ($action === 'Delete') {
                                //     return Yii::$app->request->baseUrl.'/admin/delete?id='.$model->user_id;
                                // }
                            },
                            'headerOptions' => ['style' => 'color: #0d6efd; min-width:180px;'] // Made wider to fit buttons
                        ],
                    ]
            ]); ?>
        </div>
    </div>
</div>