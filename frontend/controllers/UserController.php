<?php

namespace frontend\controllers;

use Yii;
use yii\filters\AccessControl;
use common\components\AccessRule;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\User;
/* Custom */
use app\models\UserInfo;


/**
 * UserController implements the CRUD actions for ProductRange model.
 */
class UserController extends Controller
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
                            User::MANAGER,
                            User::HR,
                            User::USER,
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
    /*   ********************************* Main Actions ************************************************  */
    /*   ***********************************************************************************************  */
    
    public function actionLogin()
    {
        $this->redirect(['site/login']);
        return false;
    }
    public function actionDashboard($date_range = '', $status = '')
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else if(Yii::$app->user->identity->role == 40){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }

        $systemUserId = Yii::$app->user->id;
        
        $userInfo = \app\models\UserInfo::find()->where(['user_id' => $systemUserId])->one();
        $myEmployeeId = $userInfo ? $userInfo->id : 0;

        // 1. Calculate Date Range
        $startDateTime = null;
        $endDateTime = null;
        $startDateOnly = null;
        $endDateOnly = null;

        if (!empty($date_range) && strpos($date_range, ' to ') !== false) {
            list($start, $end) = explode(' to ', $date_range);
            $startDateTime = trim($start) . ' 00:00:00';
            $endDateTime = trim($end) . ' 23:59:59';
            $startDateOnly = trim($start);
            $endDateOnly = trim($end);
        }

        $today = date('Y-m-d'); 

        // 2. Build Base Employee Queries
        $totalTasksQuery = \app\models\Task::find()->where(['employee_id' => $myEmployeeId]);
        $completedTasksQuery = \app\models\Task::find()->where(['employee_id' => $myEmployeeId, 'status' => 'Completed']);
        $dueTodayTasksQuery = \app\models\Task::find()->where(['employee_id' => $myEmployeeId, 'due_date' => $today]);
        
        // --- UPDATED: Added with('task') so we can show task details in the new table ---
        $activeStrikesQuery = \app\models\MissedDeadlines::find()
            ->with(['task']) 
            ->where(['user_id' => $myEmployeeId, 'is_active' => 1])
            ->orderBy(['date_created' => SORT_DESC]);
            
        $gridTasksQuery = \app\models\Task::find()
            ->where(['employee_id' => $myEmployeeId])
            ->orderBy(['due_date' => SORT_ASC]);
        
        $recentActivityQuery = \app\models\TaskTimeline::find()
            ->where(['user_id' => $systemUserId])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(6);

        // 3. Conditionally Apply Date Filter
        if ($startDateOnly && $endDateOnly) {
            $totalTasksQuery->andWhere(['between', 'due_date', $startDateOnly, $endDateOnly]);
            $completedTasksQuery->andWhere(['between', 'due_date', $startDateOnly, $endDateOnly]);
            $dueTodayTasksQuery->andWhere(['between', 'due_date', $startDateOnly, $endDateOnly]);
            $gridTasksQuery->andWhere(['between', 'due_date', $startDateOnly, $endDateOnly]);
        }

        // 4. Apply Status Filter
        if (!empty($status)) {
            $gridTasksQuery->andWhere(['status' => $status]);
        }

        // 5. Execute Queries & Count KPIs
        $totalTasks = $totalTasksQuery->count();
        $completedTasks = $completedTasksQuery->count();
        $dueTodayTasks = $dueTodayTasksQuery->count(); 
        $activeStrikes = $activeStrikesQuery->count();
        $recentActivity = $recentActivityQuery->all();

        // 6. Create ActiveDataProviders
        $tasksProvider = new \yii\data\ActiveDataProvider([
            'query' => $gridTasksQuery,
            'pagination' => ['pageSize' => 5],
            'sort' => false, 
        ]);

        // --- NEW: Strikes DataProvider ---
        $strikesProvider = new \yii\data\ActiveDataProvider([
            'query' => $activeStrikesQuery,
            'pagination' => ['pageSize' => 5],
            'sort' => false, 
        ]);

        // 7. Render the View
        return $this->render('dashboard', [
            'date_range' => $date_range,
            'status' => $status,
            'userInfo' => $userInfo,
            'totalTasks' => $totalTasks,
            'completedTasks' => $completedTasks,
            'dueTodayTasks' => $dueTodayTasks,
            'activeStrikes' => $activeStrikes,
            'tasksProvider' => $tasksProvider,
            'strikesProvider' => $strikesProvider, // Pass the new provider
            'recentActivity' => $recentActivity,
        ]);
    }
    
    
    
    /*   ******************************* END Main Actions **********************************************  */
    /*   ***********************************************************************************************  */
    /*   ***************************** User Profile Actions ********************************************  */
    
   public function actionBlocked()
    {
        $this->layout = 'admin';
        
        $searchModel = new \app\models\search\UserInfoSearch();
        
        // 1. Get the DataProvider normally
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        
        // 2. FORCE the filter on the related table
        // 'user' is the name of the relation in your UserInfo model (getUser())
        // 'user.status' targets the status column in the joined user table
        $dataProvider->query->joinWith('user'); 
        $dataProvider->query->andWhere(['user.status' => 20]); 
        
        return $this->render('blocked', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionStrikedTasks(){
        
    }
    
    public function actionChangePassword($id){

        $this->layout = 'admin';     
        
        // Assuming $id is the ID of the user whose password is being changed
        $currentUserId = Yii::$app->user->id;

        // Throw an error if:
        // 1. They are not logged in AT ALL (isGuest)
        // 2. OR (They are NOT an admin/manager AND they are NOT editing their own profile)
        if (Yii::$app->user->isGuest || (!in_array(Yii::$app->user->identity->role, [10, 30]) && $currentUserId != $id)) {
            throw new \yii\web\ForbiddenHttpException('You do not have permission to change another user\'s password.');
        }
        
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
            }

            return $this->render('user/resetPassword', [
                'model' => $model,
            ]);
        }
    }
    public function actionProfile()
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
        
        return $this->render('user/profile', [
            'user' => $user,
            'userinfo' => $userinfo,
        ]);
       
    }
}