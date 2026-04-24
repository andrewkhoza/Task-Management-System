<?php

namespace frontend\controllers;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use common\components\AccessRule;
use yii\filters\VerbFilter;
use common\models\User;
use app\models\UserInfo;
use app\models\BookedDevices;
use app\models\search\BookedDevicesSearch;

class HrController extends Controller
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
                            User::HR,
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
    public function actionDashboard($date_range = '', $user_id = '', $status = '')
    {
        // 1. Role Check
        if (!in_array(Yii::$app->user->identity->role, [10, 30])) {
            throw new \yii\web\ForbiddenHttpException('Access denied. HR only.');
        }        
        $this->layout = 'admin';       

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

        // 2. Fetch ALL Users
        $allUsers = \app\models\UserInfo::find()->with('user')->all();
        $users = [];
        foreach ($allUsers as $u) {
            $statusSuffix = ($u->user && $u->user->status == 10) ? '' : ' (Inactive)';
            $users[$u->user_id] = trim($u->name . ' ' . $u->lastname) . $statusSuffix;
        }

        // 3. Build Base HR Queries & KPIs
        $totalEmployees = \common\models\User::find()->where(['status' => 10])->count(); 
        
        // --- NEW: Blocked/Inactive Employees Count ---
        $blockedEmployees = \common\models\User::find()->where(['!=', 'status', 10])->count(); 
        
        $completedTasksQuery = \app\models\Task::find()->where(['status' => 'Completed']);
        $overdueTasksQuery = \app\models\Task::find()->where(['status' => 'Overdue']);
        $activeStrikesQuery = \app\models\MissedDeadlines::find()->where(['is_active' => 1]);
        
        $gridTasksQuery = \app\models\Task::find()->with(['employee'])->orderBy(['due_date' => SORT_ASC]);
        $recentActivityQuery = \app\models\TaskTimeline::find()->with(['user'])->orderBy(['created_at' => SORT_DESC])->limit(6);

        // --- NEW: Blocked Users Base Query ---
        // Joins the user table so we can check the status correctly
        $blockedUsersQuery = \app\models\UserInfo::find()
            ->joinWith('user')
            ->where(['!=', 'user.status', 10])
            ->orderBy(['user_info.id' => SORT_DESC]);

        // 4. Apply Date Filter
        if ($startDateOnly && $endDateOnly) {
            $completedTasksQuery->andWhere(['between', 'due_date', $startDateOnly, $endDateOnly]);
            $overdueTasksQuery->andWhere(['between', 'due_date', $startDateOnly, $endDateOnly]);
            $gridTasksQuery->andWhere(['between', 'due_date', $startDateOnly, $endDateOnly]);
            $activeStrikesQuery->andWhere(['between', 'date_created', $startDateTime, $endDateTime]);
            $recentActivityQuery->andWhere(['between', 'created_at', $startDateTime, $endDateTime]);
        }

        // 5. Apply User Filter
        if (!empty($user_id)) {
            $userInfo = \app\models\UserInfo::find()->where(['user_id' => $user_id])->one();
            $employee_id = $userInfo ? $userInfo->id : 0; 

            $completedTasksQuery->andWhere(['employee_id' => $employee_id]);
            $overdueTasksQuery->andWhere(['employee_id' => $employee_id]);
            $gridTasksQuery->andWhere(['employee_id' => $employee_id]);
            $activeStrikesQuery->andWhere(['user_id' => $employee_id]);
            $recentActivityQuery->andWhere(['user_id' => $user_id]);
            
            // Filter the blocked users table if a specific user is selected
            $blockedUsersQuery->andWhere(['user_info.user_id' => $user_id]);
        }

        // 6. Apply Status Filter
        if (!empty($status)) {
            $gridTasksQuery->andWhere(['status' => $status]);
        }

        // 7. Count KPIs
        $completedTasks = $completedTasksQuery->count();
        $overdueTasks = $overdueTasksQuery->count();
        $activeStrikes = $activeStrikesQuery->count();
        $recentActivity = $recentActivityQuery->all();

        // 8. Create ActiveDataProviders
        $tasksProvider = new \yii\data\ActiveDataProvider([
            'query' => $gridTasksQuery,
            'pagination' => ['pageSize' => 5],
            'sort' => false, 
        ]);
        
        // --- NEW: Blocked Users DataProvider ---
        $blockedUsersProvider = new \yii\data\ActiveDataProvider([
            'query' => $blockedUsersQuery,
            'pagination' => ['pageSize' => 5],
            'sort' => false, 
        ]);

        // 9. Render the View
        return $this->render('dashboard', [
            'date_range' => $date_range,
            'user_id' => $user_id,
            'status' => $status,
            'users' => $users,
            'totalEmployees' => $totalEmployees,
            'blockedEmployees' => $blockedEmployees,
            'completedTasks' => $completedTasks,
            'overdueTasks' => $overdueTasks,
            'activeStrikes' => $activeStrikes,
            'tasksProvider' => $tasksProvider,
            'blockedUsersProvider' => $blockedUsersProvider,
            'recentActivity' => $recentActivity,
        ]);  
    }   

}