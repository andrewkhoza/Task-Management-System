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

class ManagersController extends Controller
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
        if (!in_array(Yii::$app->user->identity->role, [10, 20])) {
            throw new \yii\web\ForbiddenHttpException('Access denied. Managers only.');
        }        
        $this->layout = 'admin'; 

        // 1. Identify the Manager's System ID and their Employee Profile ID
        $managerId = Yii::$app->user->id;
        $myUserInfo = \app\models\UserInfo::find()->where(['user_id' => $managerId])->one();
        $myEmployeeId = $myUserInfo ? $myUserInfo->id : 0; 

        // THE MAGIC CONDITION: Tasks where I am the manager OR the assigned employee
        $taskCondition = ['or', ['task.manager_id' => $managerId], ['task.employee_id' => $myEmployeeId]];

        // 2. Calculate Date Range ONLY if one is provided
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

        // 3. Fetch Users for Dropdown (My team + Myself)
        $assignedEmployeeIds = \app\models\Task::find()
            ->select('employee_id')
            ->where(['manager_id' => $managerId])
            ->column();
            
        // Make sure the manager is in the filter list too!
        if ($myEmployeeId > 0 && !in_array($myEmployeeId, $assignedEmployeeIds)) {
            $assignedEmployeeIds[] = $myEmployeeId;
        }

        $allUsers = \app\models\UserInfo::find()
            ->with('user')
            ->where(['id' => $assignedEmployeeIds])
            ->all();

        $users = [];
        foreach ($allUsers as $u) {
            $statusSuffix = ($u->user && $u->user->status == 10) ? '' : ' (Inactive)';
            $users[$u->user_id] = trim($u->name . ' ' . $u->lastname) . $statusSuffix;
        }

        // 4. Build Base Queries (Using the OR condition)
        $totalTasksQuery = \app\models\Task::find()->where($taskCondition);
        $overdueTasksQuery = \app\models\Task::find()->where($taskCondition)->andWhere(['task.status' => 'Overdue']);
        
        $activeStrikesQuery = \app\models\MissedDeadlines::find()
            ->innerJoinWith('task')
            ->where($taskCondition)
            ->andWhere(['missed_deadlines.is_active' => 1]);
            
        $declinedTasksQuery = \app\models\DeclineReason::find()
            ->innerJoinWith('task')
            ->where($taskCondition)
            ->andWhere(['task.status' => 'Declined']);
        
        $gridTasksQuery = \app\models\Task::find()
            ->with(['employee'])
            ->where($taskCondition)
            ->orderBy(['task.due_date' => SORT_ASC]);
        
        $recentActivityQuery = \app\models\TaskTimeline::find()
            ->innerJoinWith('task') 
            ->with(['user'])
            ->where($taskCondition)
            ->orderBy(['task_timeline.created_at' => SORT_DESC])
            ->limit(6);

        // 5. Conditionally Apply Date Filter
        if ($startDateOnly && $endDateOnly) {
            $totalTasksQuery->andWhere(['between', 'task.due_date', $startDateOnly, $endDateOnly]);
            $overdueTasksQuery->andWhere(['between', 'task.due_date', $startDateOnly, $endDateOnly]);
            $declinedTasksQuery->andWhere(['between', 'task.due_date', $startDateOnly, $endDateOnly]);
            $gridTasksQuery->andWhere(['between', 'task.due_date', $startDateOnly, $endDateOnly]);
            
            $activeStrikesQuery->andWhere(['between', 'missed_deadlines.date_created', $startDateTime, $endDateTime]);
            $recentActivityQuery->andWhere(['between', 'task_timeline.created_at', $startDateTime, $endDateTime]);
        }

        // 6. Apply User Filter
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

        // 7. Apply Status Filter
        if (!empty($status)) {
            $gridTasksQuery->andWhere(['task.status' => $status]);
        }

        // 8. Execute Queries
        $totalTasks = $totalTasksQuery->count();
        $overdueTasks = $overdueTasksQuery->count();
        $activeStrikes = $activeStrikesQuery->count();
        $declinedTasks = $declinedTasksQuery->count();
        $recentActivity = $recentActivityQuery->all();

        $tasksProvider = new \yii\data\ActiveDataProvider([
            'query' => $gridTasksQuery,
            'pagination' => ['pageSize' => 5],
            'sort' => false, 
        ]);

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
 

}