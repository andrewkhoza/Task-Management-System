<?php

namespace frontend\controllers;

use Yii;
use yii\filters\AccessControl;
use common\components\AccessRule;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\User;
use yii\web\UploadedFile;
/* Custom */
use app\models\UserInfo;
use app\models\search\UserInfoSearch;
use app\models\Task;
use app\models\MissedDeadlines;
use app\models\DeclineReason;
use app\models\TaskTimeline;
use yii\data\ActiveDataProvider; // <-- Add this import



/**
 * AdminController implements the CRUD actions for ProductRange model.
 */
class AdminController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' =>  AccessControl::className(),
                'ruleConfig' => [
                    'class' => AccessRule::className(),
                ],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => [
                            User::ADMIN,
                        ],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                                        
                ],
            ],
        ];
    }
    public function beforeAction($action)
    {
        if (!\Yii::$app->user->isGuest) {
            $session = Yii::$app->getSession();
            $settings = \app\models\SysSettings::findOne(1);
            $authtime = 3600;
            if(!empty($settings->inactive_time)){
                $authtime = (int)$settings->inactive_time*60;
            }
            \Yii::$app->user->authTimeout = $authtime;
            $timetologout = $session->get(\Yii::$app->user->authTimeoutParam);
            if($timetologout >= time()){
                if (\Yii::$app->user->authTimeout !== null) {
                    $session->set(\Yii::$app->user->authTimeoutParam, time() + \Yii::$app->user->authTimeout);
                }
                if (\Yii::$app->user->absoluteAuthTimeout !== null) {
                    $session->set(\Yii::$app->user->absoluteAuthTimeoutParam, time() + \Yii::$app->user->absoluteAuthTimeout);
                }
            }
            if($timetologout <= time()){
                $this->redirect(['site/logout']);
                return false;
            }
        }
        if(\Yii::$app->user->isGuest){
            $this->redirect(['site/login']);
            return false;
        }
        
        return true;
    }

     /*   ***********************************************************************************************  */
    /* Admin Section Actions */   
    
    public function actionDashboard($date_range = '', $user_id = '', $status = '')
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }

        // 1. Calculate Date Range ONLY if one is provided
        $startDateTime = null;
        $endDateTime = null;
        $startDateOnly = null;
        $endDateOnly = null;

        if (!empty($date_range) && strpos($date_range, ' to ') !== false) {
            list($start, $end) = explode(' to ', $date_range);
            
            // Format for DATETIME columns (like task_timeline.created_at)
            $startDateTime = trim($start) . ' 00:00:00';
            $endDateTime = trim($end) . ' 23:59:59';
            
            // Format for VARCHAR/DATE columns (like task.due_date)
            $startDateOnly = trim($start);
            $endDateOnly = trim($end);
        }

        // 2. Fetch ALL Users (for Kartik Select2 dropdown)
        $allUsers = \app\models\UserInfo::find()->with('user')->all();
        $users = [];
        foreach ($allUsers as $u) {
            $statusSuffix = ($u->user && $u->user->status == 10) ? '' : ' (Inactive)';
            $users[$u->user_id] = trim($u->name . ' ' . $u->lastname) . $statusSuffix;
        }

        // 3. Build Base Queries (No date restrictions yet)
        $totalTasksQuery = \app\models\Task::find();
        $overdueTasksQuery = \app\models\Task::find()->where(['status' => 'Overdue']);
        $activeStrikesQuery = \app\models\MissedDeadlines::find()->where(['is_active' => 1]);
        $declinedTasksQuery = \app\models\DeclineReason::find()->innerJoinWith('task')->where(['task.status' => 'Declined']);
        
        // GridView Base Query — LEFT JOIN missed_deadlines so tasks with strike history are included.
        // groupBy prevents duplicate rows when a task has multiple missed deadline records.
        $gridTasksQuery = \app\models\Task::find()
            ->with(['employee'])
            ->leftJoin('missed_deadlines', 'missed_deadlines.task_id = task.id')
            ->groupBy('task.id')
            ->orderBy(['task.due_date' => SORT_ASC]);
        
        // Timeline Base Query
        $recentActivityQuery = \app\models\TaskTimeline::find()->with(['user'])->orderBy(['created_at' => SORT_DESC])->limit(6);

        // 4. Conditionally Apply Date Filter
        if ($startDateOnly && $endDateOnly) {
            $totalTasksQuery->andWhere(['between', 'task.due_date', $startDateOnly, $endDateOnly]);
            $overdueTasksQuery->andWhere(['between', 'task.due_date', $startDateOnly, $endDateOnly]);
            $declinedTasksQuery->andWhere(['between', 'task.due_date', $startDateOnly, $endDateOnly]);
            $gridTasksQuery->andWhere(['between', 'task.due_date', $startDateOnly, $endDateOnly]);
            
            $activeStrikesQuery->andWhere(['between', 'missed_deadlines.date_created', $startDateTime, $endDateTime]);
            $recentActivityQuery->andWhere(['between', 'task_timeline.created_at', $startDateTime, $endDateTime]);
        }

        // 5. Apply User Filter
        if (!empty($user_id)) {
            $userInfo = \app\models\UserInfo::find()->where(['user_id' => $user_id])->one();
            $employee_id = $userInfo ? $userInfo->id : 0; 

            $totalTasksQuery->andWhere(['task.employee_id' => $employee_id]);
            $overdueTasksQuery->andWhere(['task.employee_id' => $employee_id]);
            $declinedTasksQuery->andWhere(['task.employee_id' => $employee_id]);
            $gridTasksQuery->andWhere(['task.employee_id' => $employee_id]);
            
            $activeStrikesQuery->andWhere(['missed_deadlines.user_id' => $employee_id]);
            $recentActivityQuery->andWhere(['task_timeline.user_id' => $user_id]);
        }

        // 6. Apply Status Filter
        if (!empty($status)) {
            $gridTasksQuery->andWhere(['task.status' => $status]);
        }

        // 7. Execute Queries & Count KPIs
        $totalTasks = $totalTasksQuery->count();
        $overdueTasks = $overdueTasksQuery->count();
        $activeStrikes = $activeStrikesQuery->count();
        $declinedTasks = $declinedTasksQuery->count();
        $recentActivity = $recentActivityQuery->all();

        // 8. Create ActiveDataProvider for the GridView
        $tasksProvider = new \yii\data\ActiveDataProvider([
            'query' => $gridTasksQuery,
            'pagination' => [
                'pageSize' => 5, 
            ],
            'sort' => false, 
        ]);

        // 9. Render the View
        return $this->render('dashboard', [
            'date_range' => $date_range,
            'user_id' => $user_id,
            'status' => $status,
            'users' => $users,
            'totalTasks' => $totalTasks,
            'overdueTasks' => $overdueTasks,
            'activeStrikes' => $activeStrikes,
            'declinedTasks' => $declinedTasks,
            'tasksProvider' => $tasksProvider,
            'recentActivity' => $recentActivity,
        ]);  
        
    }

    public function actionManagerIndex()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }

        // print_r('<pre>');
        // print_r(Yii::$app->user->identity->strike_count);
        // die;

        $searchModel = new UserInfoSearch();
        $params = Yii::$app->request->queryParams;
        $params['UserInfoSearch']['role'] = 20;
        $dataProvider = $searchModel->search2($params);

        return $this->render('users/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);        
    }
    public function actionHrIndex()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }

        $searchModel = new UserInfoSearch();
        $params = Yii::$app->request->queryParams;
        $params['UserInfoSearch']['role'] = 30;
        $dataProvider = $searchModel->search2($params);

        return $this->render('users/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);        
    }
    public function actionUserIndex()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }

        $searchModel = new UserInfoSearch();
        $params = Yii::$app->request->queryParams;
        $params['UserInfoSearch']['role'] = 40;
        $dataProvider = $searchModel->search2($params);

        return $this->render('users/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);        
    }

    public function actionAdminIndex()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        $searchModel = new UserInfoSearch();
        $params = Yii::$app->request->queryParams;
        $params['UserInfoSearch']['role'] = 10;
        $dataProvider = $searchModel->search2($params);

        return $this->render('users/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    public function actionAdminCreate()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        $model = new \frontend\models\SignupForm2();
        $model2 = new UserInfo();
        
        if ( Yii::$app->request->post() ) {
            $model->load(Yii::$app->request->post());
            $model->test = strtolower($model->test);
            $model2->load(Yii::$app->request->post());
            
            $model->status = 10;
            
            
            if( $user = $model->signup($model->role, $model->status) ){
                $model2->user_id = $user->id;

                $model2->save();

                /*$email = new \frontend\models\Mails();
                $return = $email->sendEmail(44, 1);*/

                Yii::$app->getSession()->setFlash('success', 'User Saved.');
                return $this->redirect(['dashboard']);
            }
            
        }

        return $this->render('users/admin/create', [
            'model' => $model,
            'model2' => $model2,
        ]);
    }
    public function actionAdminUpdate($id)
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        $model2 = UserInfo::findOne(['user_id'=>$id]);
        $model = User::findOne(['id'=>$model2->user_id]);
        $model2->scenario = 'adminsave';

        if ( Yii::$app->request->post() ) {
            $model->load(Yii::$app->request->post());
            $model->email = strtolower($model->email);
            $model2->load(Yii::$app->request->post());
            if($id != 1){
                if($model->statusselect == 1){
                    $model->status = 10;
                }else{
                    $model->status = 20;
                }
            }else{
                $model->status = 10;
            }
            
            
            if( $model->save() ){
                $model2->save(false);
                Yii::$app->getSession()->setFlash('success', 'Admin Updated.');
                return $this->redirect(['admin-index']);
            }
        }
        
        return $this->render('user_admin/update', [
            'model' => $model,
            'model2' => $model2,
        ]);
    }

    // public function actionAdminDelete($id)
    // {
    //     if(Yii::$app->user->identity->role == 10){
    //         $this->layout = 'admin';
    //     }else{
    //         throw new NotFoundHttpException('Page Not Found', 403);
    //     }
    //     $info = UserInfo::findOne(['user_id'=>$id]);
    //     if(!empty($info)){
    //         $model = User::findOne(['id'=>$info->user_id]);
    //         if(!empty($model)){
    //             $info = UserInfo::findOne(['user_id' => $model->id]);

    //             if($id != 1){
    //                 /*$email = new \frontend\models\Mails();
    //                 if($model->role == 10){
    //                     $return = $email->sendEmail(42, 1);
    //                 }
    //                 if($model->role == 20){
    //                     $return = $email->sendEmail(41, 1);
    //                 }
    //                 if($model->role == 30 || $model->role == 40){
    //                     $return = $email->sendEmail(40, 1);
    //                 }*/
    //                 $info->delete();
    //                 $model->delete();
    //             }else{
    //                 Yii::$app->getSession()->setFlash('warning', 'Cannot Delete Main User.');
    //             }
    //         }
    //     }

    //     return $this->redirect(['admin-index']);
    // }

    public function actionAdminProfile()
    {
        $this->layout = 'admin';
        
        $user = User::findOne(\Yii::$app->user->id);
        $userinfo = UserInfo::findOne(['user_id' => \Yii::$app->user->id]);
        
        if ( Yii::$app->request->post() ) {
            $user->load(Yii::$app->request->post());
            $userinfo->load(Yii::$app->request->post());
            
            $user->username = $user->email;
            
            $user->save();
            $userinfo->save();
            
            Yii::$app->getSession()->setFlash('success', 'Details Updated.');
            return $this->redirect(['profile']);
        }
        
        return $this->render('users/profile', [
            'user' => $user,
            'userinfo' => $userinfo,
        ]);
       
    } 
    
    
    /*   ***********************************************************************************************  */
    /* User Section Actions */    
    
    public function actionChangePassword(){

        $this->layout = 'admin';       
        
        $model = new \frontend\models\ResetPasswordFormAdmin(NULL);
        
        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            $temp = Yii::$app->request->post();
            $user = User::findOne(\Yii::$app->user->id);
            
            Yii::$app->getSession()->setFlash('success', 'New password was saved.');
            if($user->role == 10){
                return $this->redirect(['admin-index']);            
            }
        }

        return $this->render('users/resetPassword', [
            'model' => $model,
        ]);
    }
    public function actionChangeuserpassword($id){

            $this->layout = 'admin';        
        
        $info = UserInfo::findOne(['user_id'=>$id]);
        if(!empty($info)){
            $model = new \frontend\models\ResetPasswordFormAdmin(NULL,NULL,$info->user_id);
            if (Yii::$app->request->isAjax){
                Yii::$app->response->format = 'json';
                $model->load(Yii::$app->request->post());

                return \kartik\widgets\ActiveForm::validate($model);
            }
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
                $temp = Yii::$app->request->post();
                $user = User::findOne($info->user_id);
                $user->save(false);

                Yii::$app->getSession()->setFlash('success', 'New password was saved.');

                if($user->role == 10){
                    return $this->redirect(['admin-index']);
                }
            }

            return $this->render('users/resetPassword', [
                'model' => $model,
            ]);
        }
    }   
    

    public function actionDisableAccount($id)
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        $user = User::findOne(['id' => $id]);
        $user->status = 20;

        if($user->save(false)){        
            Yii::$app->getSession()->setFlash('success', 'Account Has Been Successfully Disabled.');
        }else{
            Yii::$app->getSession()->setFlash('warning', 'Failed To Disable User Account.');   
        }

        return $this->redirect(Yii::$app->request->referrer ?: ['index']);

    }
    public function actionEnableAccount($id)
    {
        if(in_array(Yii::$app->user->identity->role,[10,30])){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        $user = User::findOne(['id' => $id]);
        $user->status = 10;

        if($user->save(false)){        
            Yii::$app->getSession()->setFlash('success', 'Account Has Been Successfully Enabled.');
        }else{
            Yii::$app->getSession()->setFlash('warning', 'Failed To Enable User Account.');   
        }

        return $this->redirect(Yii::$app->request->referrer ?: ['index']);

    }

    public function actionSysSettings()
    {
        // 1. Security Check: Only Super Admin (10)
        if (Yii::$app->user->identity->role != 10) {
            throw new \yii\web\ForbiddenHttpException('You do not have permission to access global settings.');
        }

        $this->layout = 'admin';

        // 2. Load the singleton record (ID 1)
        $model = \app\models\SysSettings::findOne(1);
        
        // Safety net: If ID 1 was deleted, recreate it
        if (!$model) {
            $model = new \app\models\SysSettings();
            $model->id = 1;
            $model->save();
        }

        // 3. Handle Form Save
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'System settings have been updated.');
            return $this->refresh();
        }

        return $this->render('settings', [
            'model' => $model,
        ]);
    }
   
}

// 