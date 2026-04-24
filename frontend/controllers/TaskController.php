<?php

namespace frontend\controllers;

use Yii;
use app\models\Task;
use app\models\TaskTimeline;
use app\models\DeclineReason;
use app\models\search\TaskSearch;
use app\models\search\MissedDeadlinesSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\BadRequestHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\components\AccessRule;
use common\models\User;
use app\models\UserInfo;
use yii\helpers\ArrayHelper;

class TaskController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'ruleConfig' => ['class' => AccessRule::class],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => [User::ADMIN, User::HR, User::MANAGER, User::USER],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'decline-task' => ['POST'],
                    'start-task' => ['POST'],
                    'mark-done' => ['POST'],
                    'report-issue' => ['POST'],
                    'verify-task' => ['POST'],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        return true;
    }
    
    public function actionAdminIndex()   { return $this->genericIndex($this->getLayoutForRole()); }
    public function actionManagerIndex() { return $this->genericIndex($this->getLayoutForRole()); }
    public function actionHrIndex()      { return $this->genericIndex($this->getLayoutForRole()); }
    public function actionUserIndex()    { return $this->genericIndex($this->getLayoutForRole()); }

    protected function genericIndex($layout)
    {
        $this->layout = $layout;
        $searchModel = new TaskSearch();
        
        // 1. Get initial parameters
        $params = $this->request->queryParams;

        // 2. Apply Role-Specific Filters
        if (Yii::$app->user->identity->role == User::ADMIN) {
            $params['TaskSearch']['status'] = ['Pending', 'In Progress', 'Declined','Overdue'];

        } elseif (Yii::$app->user->identity->role == User::MANAGER) {
            $params['TaskSearch']['manager_id'] = Yii::$app->user->id;
            $params['TaskSearch']['status'] = ['Pending', 'In Progress', 'Declined','Overdue'];
        } elseif (Yii::$app->user->identity->role == User::HR) {
            $params['TaskSearch']['manager_id'] = Yii::$app->user->id;
            $params['TaskSearch']['status'] = ['Pending', 'In Progress', 'Declined','Overdue'];

        } elseif (Yii::$app->user->identity->role == User::USER) {
            // Added safety check for UserInfo
            $info = UserInfo::findOne(['user_id' => Yii::$app->user->id]);
            $params['TaskSearch']['employee_id'] = $info ? $info->id : null;
            $params['TaskSearch']['status'] = ['Pending', 'In Progress', 'Declined','Overdue'];
        }

        // 3. Run the Search
        $dataProvider = $searchModel->search($params);

        // 4. *** THE FIX ***
        // We must clear the status array from the model, otherwise the GridView
        // will try to print "['Pending', ...]" into the text filter box and crash.
        $searchModel->status = null;

        // 5. Render
        if (Yii::$app->user->identity->role == User::USER) {
            return $this->render('/user/index', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ]);
        } else {
            return $this->render('index', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ]);
        }
    }

    public function actionManagerTasks(){

        $this->layout = "admin";

        $searchModel = new TaskSearch();        
        // 1. Get initial parameters
        $params = $this->request->queryParams;

        $info = UserInfo::findOne(['user_id' => Yii::$app->user->id]);
        $params['TaskSearch']['employee_id'] = $info ? $info->id : null;
        $params['TaskSearch']['status'] = ['Pending', 'In Progress', 'Declined','Overdue'];

        $dataProvider = $searchModel->search($params);
        $searchModel->status = null;

        
        return $this->render('/user/index', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
        ]);

    }
    public function actionAdminTasks(){

        $this->layout = "admin";

        $searchModel = new TaskSearch();        
        // 1. Get initial parameters
        $params = $this->request->queryParams;

        $info = UserInfo::findOne(['user_id' => Yii::$app->user->id]);
        $params['TaskSearch']['employee_id'] = $info ? $info->id : null;
        $params['TaskSearch']['status'] = ['Pending', 'In Progress', 'Declined','Overdue'];

        $dataProvider = $searchModel->search($params);
        $searchModel->status = null;

        
        return $this->render('/user/index', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
        ]);

    }
    public function actionHrTasks(){

        $this->layout = "admin";

        $searchModel = new TaskSearch();        
        // 1. Get initial parameters
        $params = $this->request->queryParams;

        $info = UserInfo::findOne(['user_id' => Yii::$app->user->id]);
        $params['TaskSearch']['employee_id'] = $info ? $info->id : null;
        $params['TaskSearch']['status'] = ['Pending', 'In Progress', 'Declined','Overdue'];

        $dataProvider = $searchModel->search($params);
        $searchModel->status = null;

        
        return $this->render('/user/index', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
        ]);

    }

    public function actionVerified()
    {
        $this->layout = $this->getLayoutForRole();
        $managerId =  Yii::$app->user->id;
        
        $searchModel = new TaskSearch();
        $dataProvider = $searchModel->search(
            ArrayHelper::merge(
                $this->request->queryParams,
                [
                    'TaskSearch' => [
                        'status' => 'Verified',
                        'manager_id' => $managerId
                    ]
                ]
            )
        );

        return $this->render('reviews', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }    

    /**
     * Lists tasks pending manager review (Completed status)
     */
    public function actionReviews()
    {
        $this->layout = $this->getLayoutForRole();
        
        // Only managers and admins can access reviews
        if (!in_array(Yii::$app->user->identity->role, [User::ADMIN, User::MANAGER, User::HR])) {
            throw new ForbiddenHttpException('Access denied.');
        }
        
        $searchModel = new TaskSearch();
        $params = $this->request->queryParams;
        $params['TaskSearch']['status'] = 'Completed'; 
        $dataProvider = $searchModel->search($params);

        return $this->render('reviews', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $this->layout = $this->getLayoutForRole();
        $model = $this->findModel($id);
        
        $this->checkTaskAccess($model, 'view');
        
        $timeline = TaskTimeline::find()
            ->where(['task_id' => $id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('view', [
            'model' => $model,
            'timeline' => $timeline,
        ]);
    }

    public function actionCreate()
    {
        $this->layout = $this->getLayoutForRole();
        
        if (!$this->canCreateTask()) {
            throw new ForbiddenHttpException('You do not have permission to create tasks.');
        }
        
        $model = new Task();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                
                $model->manager_id = Yii::$app->user->id;
                $model->status = 'Pending';
                $model->created_at = date('Y-m-d H:i:s');
                $model->updated_at = date('Y-m-d H:i:s');

                $transaction = Yii::$app->db->beginTransaction();
                try {
                    if (!$model->save()) {
                        throw new \Exception('Validation failed: ' . json_encode($model->errors));
                    }
                    
                    if (!$this->logEvent($model->id, 'Created', 'Task created and assigned.')) {
                        throw new \Exception('Failed to log task creation.');
                    }
                    
                    $transaction->commit();
                    $email = new \frontend\models\Mails();
                    $return = $email->sendAssignmentEmail(7, $model->employee_id, $model->id); // 7 = 'Task Assignment' template ID
                    
                    
                    Yii::$app->session->setFlash('success', 'Task created successfully.');
                    return $this->redirectBasedOnRole();
                    
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::getLogger()->log($e->getMessage(), \yii\log\Logger::LEVEL_ERROR);
                    Yii::$app->session->setFlash('error', 'Failed to create task. Please try again.');
                }
            } else {
                Yii::$app->session->setFlash('danger', 'Please correct the form errors.');
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $this->layout = $this->getLayoutForRole();
        $model = $this->findModel($id);
        $currentAssigneeId = $model->employee_id; 
        $originalDueDate = $model->due_date;
        
        $this->checkTaskAccess($model, 'update');
        
        if (in_array($model->status, ['Verified', 'Completed'])) {
            Yii::$app->session->setFlash('warning', 'Cannot update a task that is already completed or verified.');
            return $this->redirect(['view', 'id' => $id]);
        }

        if ($this->request->isPost) {
            $originalManagerId = $model->manager_id;
            
            if ($model->load($this->request->post())) {
                $model->manager_id = $originalManagerId; 
                $model->updated_at = date('Y-m-d H:i:s');
                // Note: You are resetting status to 'Pending' on every update. 
                $model->status = 'Pending';                        

                $transaction = Yii::$app->db->beginTransaction();
                try {
                    // THE FIX: Append 18:00:00 to match your cron job deadline
                    $isOriginallyOverdue = strtotime($originalDueDate . ' 18:00:00') < time();
                    $isStillOverdue = strtotime($model->due_date . ' 18:00:00') < time();
                    $isFinishingTask = in_array($model->status, ['Completed', 'Verified']);

                    if ($isOriginallyOverdue && $isStillOverdue && !$isFinishingTask) {
                        $model->addError('due_date', 'This task is past its 18:00 deadline. Please extend the due date.');

                        if (Yii::$app->request->isAjax) {
                            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                            return \yii\widgets\ActiveForm::validate($model);
                        }
                        
                        return $this->render('update', ['model' => $model]);
                    }
                    
                    if (!$model->save()) {
                        throw new \Exception('Failed to save updates.');
                    }
                                        
                    $this->logEvent($model->id, 'Updated', 'Task details updated.');
                    $transaction->commit();
                    
                    $email = new \frontend\models\Mails();
                    if($currentAssigneeId != $model->employee_id){
                        $email->sendAssignmentEmail(7, $model->employee_id, $model->id); 
                    } else {
                        $email->sendAssignmentEmail(8, $model->employee_id, $model->id); 
                    }
                    
                    Yii::$app->session->setFlash('success', 'Task updated successfully.');
                    if ($this->request->isAjax) {
                        return "Success"; 
                    }
                    return $this->redirectBasedOnRole();
                    
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::getLogger()->log($e->getMessage(), \yii\log\Logger::LEVEL_ERROR);
                    Yii::$app->session->setFlash('danger', 'Failed to update task. Please try again.');
                }
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionReassignTask($id){
        $this->layout = $this->getLayoutForRole();
        $model = $this->findModel($id);
        
        $this->checkTaskAccess($model, 'update');
        
        // Prevent reassigning completed or verified tasks
        if (in_array($model->status, ['Verified', 'Completed'])) {
            Yii::$app->session->setFlash('warning', 'Cannot reassign a task that is already completed or verified.');
            return $this->redirect(['view', 'id' => $id]);
        }   
        
        if (in_array($model->status, ['Overdue'])) {
            Yii::$app->session->setFlash('danger', 'Cannot reassign a task that is Overdue.');
            return $this->redirect(['view', 'id' => $id]);
        }

        if ($this->request->isPost) {
            $newEmployeeId = Yii::$app->request->post('employee_id');
            if (!$newEmployeeId) {
                Yii::$app->session->setFlash('danger', 'Please select an employee to reassign the task to.');
                return $this->redirect(['view', 'id' => $id]);
            }

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $model->employee_id = $newEmployeeId;
                $model->status = 'Pending'; // Reset status to pending on reassignment
                $model->updated_at = date('Y-m-d H:i:s');
                
                if (!$model->save()) {
                    throw new \Exception('Failed to reassign task.');
                }
                
                if (!$this->logEvent($id, 'Reassigned', 'Task reassigned to a different employee.')) {
                    throw new \Exception('Failed to log reassignment.');
                }
                
                $transaction->commit();
                $email = new \frontend\models\Mails();
                $return = $email->sendAssignmentEmail(7, $model->employee_id, $model->id); // 7 = 'Task Assignment' template ID
                
                Yii::$app->session->setFlash('success', 'Task reassigned successfully.');
                return $this->redirect(['view', 'id' => $id]);
                
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::getLogger()->log($e->getMessage(), \yii\log\Logger::LEVEL_ERROR);
                Yii::$app->session->setFlash('danger', 'Failed to reassign task. Please try again.');
            }
        }

        // If not POST, just redirect back
        Yii::$app->session->setFlash('danger', 'Task reassigned is not regarded as post.');
        return $this->redirect(['view', 'id' => $id]);
    }

    // --- WORKFLOW ACTIONS ---

    public function actionStartTask($id)
    {
        if (!$this->request->isPost) {
            throw new BadRequestHttpException('Invalid request method.');
        }

        $role = Yii::$app->user->identity->role;        
        $model = $this->findModel($id);
        $employeeId = UserInfo::findOne(['user_id' => Yii::$app->user->id])->id;       
        
        // Authorization: Only assigned employee can start
        if ($model->employee_id != $employeeId   && !$this->isAdmin()) {
            throw new ForbiddenHttpException('You can only start tasks assigned to you.');
        }

        // Validate current status
        if ($model->status !== 'Pending') {
            $msg = ($model->status === 'In Progress') 
                ? 'Task is already in progress.' 
                : "Cannot start task with status: {$model->status}";
            Yii::$app->session->setFlash('info', $msg);
            return $this->redirect(['user-index']);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $model->status = 'In Progress';
            if (!$model->save(false)) {
                throw new \Exception('Failed to update task status.');
            }
            
            if (!$this->logEvent($id, 'Started', 'Employee started working on task.')) {
                throw new \Exception('Failed to log event.');
            }
            
            $transaction->commit();
            Yii::$app->session->setFlash('success', 'Task started successfully.');
            
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::getLogger()->log($e->getMessage(), \yii\log\Logger::LEVEL_ERROR);
            Yii::$app->session->setFlash('danger', 'Failed to start task. Please try again.');
        }

        if($role == 10){
            return $this->redirect(['admin-tasks']);
        }else if($role == 20){
            return $this->redirect(['manager-tasks']);
        }else if($role == 30){
            return $this->redirect(['hr-tasks']);
        }else{
            return $this->redirect(['user-index']);
        }

        return $this->redirect(['user-index']);
    }

    public function actionMarkDone($id)
    {
        if (!$this->request->isPost) {
            throw new BadRequestHttpException('Invalid request method.');
        }
        
        $model = $this->findModel($id);
        $employeeId = UserInfo::findOne(['user_id' => Yii::$app->user->id])->id;

        if ($model->employee_id != $employeeId  && !$this->isAdmin()) {
            throw new ForbiddenHttpException('You can only complete tasks assigned to you.');
        }

        if ($model->status !== 'In Progress') {
            Yii::$app->session->setFlash('danger', 'Task must be "In Progress" to mark as done.');
            return $this->redirect(['view', 'id' => $id]);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $model->status = 'Completed';
            $model->completed_at = date('Y-m-d H:i:s');

            if (!$model->save(false)) {
                throw new \Exception('Failed to save completion status.');
            }
            
            if (!$this->logEvent($id, 'Completed', 'Task marked as done and submitted for review.')) {
                throw new \Exception('Failed to log completion.');
            }
            
            $transaction->commit();
            $email = new \frontend\models\Mails();
            $email->sendCompletionEmail(9, $model->manager_id, $model->id); 
            
            // THE FIX: Check against the exact 18:00 cutoff
            if (strtotime($model->due_date . ' 18:00:00') < time()) {
                Yii::$app->session->setFlash('warning', 'Task completed (Note: Task was submitted past the 18:00 deadline).');
            } else {
                Yii::$app->session->setFlash('success', 'Task completed and submitted for review!');
            }
            
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::getLogger()->log($e->getMessage(), \yii\log\Logger::LEVEL_ERROR);
            Yii::$app->session->setFlash('danger', 'Failed to complete task. Please try again.');
        }

        return $this->redirect(['view', 'id' => $id]);
    }

    public function actionReportIssue()
    {
        if (!$this->request->isPost) {
            throw new BadRequestHttpException('Invalid request method.');
        }
        
        $taskId = Yii::$app->request->post('task_id');
        $issueDetails = Yii::$app->request->post('issue_details');

        $task = Task::findOne(['id'=>$taskId]);
        
        // Validate input
        if (!$taskId || empty(trim($issueDetails))) {
            Yii::$app->session->setFlash('danger', 'Please provide issue details.');
            return $this->redirect($taskId ? ['view', 'id' => $taskId] : ['user-index']);
        }
        
        $model = $this->findModel($taskId);
        $employeeId = UserInfo::findOne(['user_id' => Yii::$app->user->id])->id;
        
        // Authorization: Only assigned employee can report issues
        if ($model->employee_id != $employeeId  && !$this->isAdmin()) {
            throw new ForbiddenHttpException('You can only report issues on tasks assigned to you.');
        }
        
        // Can only report issues on in-progress tasks
        if ($model->status === 'In Progress') {
            if ($this->logEvent($model->id, 'Issue Reported', 'ISSUE: ' . $issueDetails)) {
                $email = new \frontend\models\Mails();
                $return = $email->sendIssueEmail(14, $task->manager_id, $taskId, $issueDetails);
                Yii::$app->session->setFlash('warning', 'Issue reported to manager successfully.');
            } else {
                Yii::$app->session->setFlash('danger', 'Failed to report issue. Please try again.');
            }
        } else {
            Yii::$app->session->setFlash('info', 'Can only report issues on tasks that are in progress.');
        }
        
        return $this->redirect(['view', 'id' => $taskId]);
    }

    public function actionDeclineTask()
    {
        if (!$this->request->isPost) {
            throw new BadRequestHttpException('Invalid request method.');
        }
        
        $role = Yii::$app->user->identity->role; 
        $request = Yii::$app->request;
        $taskId = $request->post('task_id');
        $category = $request->post('decline_category');
        $reason = $request->post('decline_reason');
        
        // Validate required inputs
        if (!$taskId || !$category || !$reason) {
            Yii::$app->session->setFlash('danger', 'Please provide all required information.');
            return $this->redirect($taskId ? ['view', 'id' => $taskId] : ['user-index']);
        }
        
        $task = $this->findModel($taskId);
        $employeeId = UserInfo::findOne(['user_id' => Yii::$app->user->id])->id;
        
        // Authorization: Only assigned employee can decline
        if ($task->employee_id != $employeeId  && !$this->isAdmin()) {
            throw new ForbiddenHttpException('You can only decline tasks assigned to you.');
        }
        
        // Validate status
        if ($task->status !== 'Pending') {
            Yii::$app->session->setFlash('warning', 'Only pending tasks can be declined.');
            return $this->redirect(['view', 'id' => $taskId]);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $task->status = 'Declined';
            if (!$task->save(false)) {
                throw new \Exception('Failed to update task status.');
            }

            $declineModel = new DeclineReason();
            $declineModel->task_id = $task->id;
            $declineModel->category = $category;
            $declineModel->reason = $reason;
            $declineModel->user_id = $task->employee_id;
            
            if (!$declineModel->save()) {
                throw new \Exception('Failed to save decline reason: ' . json_encode($declineModel->errors));
            }

            if (!$this->logEvent($taskId, 'Declined', "Category: $category, Reason: $reason")) {
                throw new \Exception('Failed to log decline event.');
            }
            
            $transaction->commit();
            $email = new \frontend\models\Mails();
            $return = $email->sendDeclineEmail(10, $task->manager_id, $task->id); // 10 = 'Task Declined' template ID
            Yii::$app->session->setFlash('warning', 'Task declined successfully.');
            
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::getLogger()->log($e->getMessage(), \yii\log\Logger::LEVEL_ERROR);
            Yii::$app->session->setFlash('danger', 'Failed to decline task. Please try again.');
            return $this->redirect(['view', 'id' => $taskId]);
        }

        if($role == 10){
                return $this->redirect(['admin-tasks']);
            }else if($role == 20){
                return $this->redirect(['manager-tasks']);
            }else if($role == 30){
                return $this->redirect(['hr-tasks']);
            }else{
                return $this->redirect(['user-index']);
            }

            return $this->redirect(['user-index']);
    }

    public function actionVerifyTask()
    {
        if (!$this->request->isPost) {
            throw new BadRequestHttpException('Invalid request method.');
        }
        
        $request = Yii::$app->request;
        $taskId = $request->post('task_id');
        $decision = $request->post('decision');
        $feedback = $request->post('feedback', '');
        
        // Validate inputs
        if (!$taskId || !$decision || !in_array($decision, ['approve', 'reject'])) {
            Yii::$app->session->setFlash('error', 'Invalid verification data.');
            return $this->redirect(['reviews']);
        }
        
        $task = $this->findModel($taskId);
        
        // Authorization: Only task manager can verify
        if ($task->manager_id != Yii::$app->user->id && !$this->isAdmin()) {
            throw new ForbiddenHttpException('You can only verify tasks you created.');
        }
        
        // Validate status
        if ($task->status !== 'Completed') {
            Yii::$app->session->setFlash('warning', 'Only completed tasks can be verified.');
            return $this->redirect(['reviews']);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($decision === 'approve') {
                $task->status = 'Verified';
                $description = 'Task approved and verified by manager.';
                $flashMessage = 'Task verified and closed successfully.';
                $flashType = 'success';
                
            } else { // reject
                $task->status = 'In Progress';
                $task->completed_at = null;
                $description = "Task returned for revision. Feedback: " . ($feedback ?: 'No feedback provided.');
                $flashMessage = 'Task returned to employee for revision.';
                $flashType = 'warning';
            }
            
            if (!$task->save(false)) {
                throw new \Exception('Failed to save verification status.');
            }
            
            if (!$this->logEvent($task->id, ucfirst($decision) . 'd', $description)) {
                throw new \Exception('Failed to log verification.');
            }
            
            $transaction->commit();
            Yii::$app->session->setFlash($flashType, $flashMessage);
            
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::getLogger()->log($e->getMessage(), \yii\log\Logger::LEVEL_ERROR);
            Yii::$app->session->setFlash('danger', 'Failed to process verification. Please try again.');
        }
        
        return $this->redirect(['reviews']);
    }

    // public function actionDelete($id)
    // {
    //     $model = $this->findModel($id);
        
    //     // Authorization: Only task creator (manager) or admin can delete
    //     if ($model->manager_id != Yii::$app->user->id && !$this->isAdmin()) {
    //         throw new ForbiddenHttpException('Only the task creator can delete this task.');
    //     }

    //     if ($model->delete()) {
    //         Yii::$app->session->setFlash('success', 'Task deleted successfully.');
    //     } else {
    //         Yii::$app->session->setFlash('danger', 'Failed to delete task. Please try again.');
    //     }

    //     return $this->redirectBasedOnRole();
    // }

    public function actionHistory()
    {
        $this->layout = $this->getLayoutForRole();
        $employeeId = UserInfo::findOne(['user_id' => Yii::$app->user->id])->id;
        
        // 1. Fetch Verified Tasks
        $verifiedTasks = Task::find()
            ->where(['employee_id' => $employeeId, 'status' => 'Verified'])
            ->all();

        // 2. Fetch Missed Deadlines
        $missedDeadlines = \app\models\MissedDeadlines::find()
            ->where(['user_id' => $employeeId])
            ->all();

        $mergedHistory = [];

        // 3. Map Verified Tasks into the array
        foreach ($verifiedTasks as $t) {
            $mergedHistory[] = [
                'record_type'  => 'Verified',
                'task_id'      => $t->id,
                'title'        => $t->title,
                'priority'     => $t->priority,
                'due_date'     => $t->due_date,
                'completed_at' => $t->completed_at,
                'event_date'   => $t->completed_at, // Used for sorting chronologically
            ];
        }

        // 4. Map Missed Deadlines into the array
        foreach ($missedDeadlines as $m) {
            // Find the related task to get the title and priority
            $relatedTask = Task::findOne($m->task_id);
            $title = $relatedTask ? $relatedTask->title : 'Task #' . $m->task_id;
            $priority = $relatedTask ? $relatedTask->priority : 'Medium';

            $mergedHistory[] = [
                'record_type'  => 'Missed',
                'task_id'      => $m->task_id,
                'title'        => $title,
                'priority'     => $priority,
                'due_date'     => $m->due_date, // The specific deadline they missed
                'completed_at' => null, // Never completed on time
                'event_date'   => $m->date_created, // When the cron job caught it
            ];
        }

        // 5. Sort the merged array by Date (Newest at the top)
        ArrayHelper::multisort($mergedHistory, 'event_date', SORT_DESC);

        // 6. Create the ArrayDataProvider
        $dataProvider = new \yii\data\ArrayDataProvider([
            'allModels' => $mergedHistory,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('/user/history', [
            'dataProvider' => $dataProvider,
            // Note: We no longer pass searchModel because ArrayDataProvider doesn't use it
        ]);
    }

    public function actionMissedDeadlines()
    {
        $this->layout = $this->getLayoutForRole();
                
        $searchModel = new MissedDeadlinesSearch();
        $params = $this->request->queryParams;
        $dataProvider = $searchModel->search($params);        

        return $this->render('strikes', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionResetStrike($id)
    {
        if (!in_array(Yii::$app->user->identity->role, [10, 30])) {
            throw new ForbiddenHttpException('You do not have permission to access this page.');
        }

        $user = \common\models\User::findOne($id);

        // 2. Safety Check: Does the user exist?
        if (!$user) {
            Yii::$app->session->setFlash('danger', 'User not found.');
            return $this->redirect(Yii::$app->request->referrer ?: Yii::$app->homeUrl);
        }

        // 3. Process the Reset
        if ($user->strike_count > 0) {
                        
            $user->strike_count = 0;  
            $user->status = 10; // Unblock the user (Active status)        

            if ($user->save()) {
                Yii::$app->session->setFlash('success', 'Strikes have been reset to 0 and the user is unblocked. (Historical missed deadlines remain on record).');
            } else {
                // Log the exact error if the save fails
                Yii::getLogger()->log('Failed to reset strikes: ' . json_encode($user->errors), \yii\log\Logger::LEVEL_ERROR);
                Yii::$app->session->setFlash('danger', 'Failed to reset strikes. Please try again.');
            }
            
        } else {
            Yii::$app->session->setFlash('info', 'This user already has 0 strikes.');
        }

        // 4. Safe Redirect with Fallback (in case referrer is null)
        return $this->redirect(Yii::$app->request->referrer ?: Yii::$app->homeUrl);
    }

    public function actionBlockedView($id)
    {
        $this->layout = $this->getLayoutForRole();
        
        $user = \common\models\User::findOne($id);
        if (!$user) {
            throw new \yii\web\NotFoundHttpException('User not found.');
        }

        $userInfo = \app\models\UserInfo::findOne(['user_id' => $id]);

        // 1. Extract all task IDs that have a missed deadline for this user
        $missedTaskIds = \app\models\MissedDeadlines::find()
            ->select('task_id')
            ->where(['user_id' => $userInfo->id])
            ->column();
            
        // 2. Fetch the actual Tasks using those IDs
        // If the user has no missed tasks, $missedTaskIds is empty, and this safely returns an empty array.
        $tasks = \app\models\Task::find()
            ->where(['id' => $missedTaskIds])
            ->all();

        return $this->render('blocked-view', [
            'user' => $user,
            'userInfo' => $userInfo,
            'tasks' => $tasks, // Passing the TASKS now instead of the missed records
            'userId' => $id
        ]);
    }

    // --- HELPERS ---

   
    
    protected function getLayoutForRole()
    {
        $role = Yii::$app->user->identity->role;
        switch ($role) {
            case User::ADMIN: return 'admin';
            case User::MANAGER: return 'admin';
            case User::HR: return 'admin';
            case User::USER: return 'admin';
            default: return 'main';
        }
    }
    
    protected function canCreateTask()
    {
        return in_array(Yii::$app->user->identity->role, [User::ADMIN, User::MANAGER, User::HR]);
    }
    
    protected function isAdmin()
    {
        return Yii::$app->user->identity->role === User::ADMIN;
    }
    
    protected function checkTaskAccess($task, $action)
    {
        $userId = Yii::$app->user->id;
        $employeeId = UserInfo::findOne(['user_id' => $userId])->id;
        if ($this->isAdmin()) return true;
        
        switch ($action) {
            case 'view':
                // Employee can view their tasks, manager can view tasks they created
                if (($task->employee_id != $employeeId && $task->manager_id != $userId) && Yii::$app->user->identity->role != 30) {
                    throw new ForbiddenHttpException('You do not have permission to view this task.');
                }
                break;
            case 'update':
            case 'delete':
                // Only task creator (manager) can modify
                if ($task->manager_id != $userId) {
                    throw new ForbiddenHttpException('Only the task creator can modify this task.');
                }
                break;
        }
        return true;
    }
    
    protected function findModel($id)
    {
        if (($model = Task::findOne(['id' => (int)$id])) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested task does not exist.');
    }

    protected function redirectBasedOnRole()
    {
        $role = Yii::$app->user->identity->role;
        switch ($role) {
            case User::ADMIN: return $this->redirect(['admin-index']);
            case User::MANAGER: return $this->redirect(['manager-index']);
            case User::HR: return $this->redirect(['hr-index']);
            default: return $this->redirect(['pending-user-index']);
        }
    }
    
    /**
     * Log task timeline event
     * 
     * @param int $taskId
     * @param string $action
     * @param string|null $description
     * @return bool True if successful, false otherwise
     */
    protected function logEvent($taskId, $action, $description = null)
    {
        $log = new TaskTimeline();
        $log->task_id = $taskId;
        $log->user_id = Yii::$app->user->id;
        $log->action = $action;
        $log->description = $description;
        $log->created_at = date('Y-m-d H:i:s');
        
        if (!$log->save()) {
            // Log the error but don't throw exception
            Yii::getLogger()->log(
                'Failed to save timeline event: ' . json_encode($log->errors), 
                \yii\log\Logger::LEVEL_WARNING
            );
            return false;
        }
        
        return true;
    }
}