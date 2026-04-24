<?php
namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use common\models\User;
use console\models\Task;
use console\models\TaskTimeline;
use console\models\Employee;
use console\models\Mails;
use console\models\MissedDeadlines;

/**
 * Cron controller
 */
class StrikeController extends Controller
{
    /**
     * Checks for overdue tasks and increments strikes.
     */
    public function actionCheckOverdue()
    {
        echo "Running Overdue Task Check...\n";

        // 1. Find tasks that are overdue and not finished
        $overdueTasks = Task::find()
            ->where(['<', 'due_date', date('Y-m-d H:i:s')])
            ->andWhere(['NOT IN', 'status', ['Completed', 'Verified', 'Declined']])
            ->andWhere(['strike_generated' => null])
            ->all();

        // FIX 1: Corrected the syntax for the status condition
        $completedTasks = Task::find()
            ->where(['<', 'due_date', date('Y-m-d H:i:s')])
            ->andWhere(['status' => 'Completed']) 
            ->all();

        if (empty($overdueTasks) && empty($completedTasks)) {
            echo "No new overdue or completed tasks to process.\n";
            return ExitCode::OK;
        }

        $strikeCount = 0;
        $verifiedCount = 0;

        // --- LOOP 1: OVERDUE TASKS (STRIKES) ---
        foreach ($overdueTasks as $task) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $alreadyMissed = MissedDeadlines::find()
                    ->where([
                        'task_id' => $task->id,
                        'user_id' => $task->employee_id,
                        'due_date' => $task->due_date
                    ])->exists();

                if ($alreadyMissed) {
                    $task->strike_generated = 1;
                    $task->status = 'Overdue';
                    $task->save(false);
                    $transaction->commit();
                    continue; 
                }

                $user = Employee::findOne(['id' => $task->employee_id]);
                $employee = User::findOne(['id' => $user->user_id]);

                if ($employee) {
                    $employee->strike_count += 1;

                    if($employee->strike_count == 1){
                        $email = new Mails();
                        $email->sendStrikeEmail(16, $employee->id, $task->id);
                    }
                    if($employee->strike_count == 2){
                        $email = new Mails();
                        $email->sendWarningEmail(11, $employee->id, $task->id);
                    }
                    if($employee->strike_count >= 3){
                        $employee->status = 20; // Deactivate user
                        $email = new Mails();
                        $email->sendDeactivationEmail(12, $employee->id, $task->id);
                    }
                    
                    if ($employee->save()) {
                        $deadline = new MissedDeadlines();
                        $deadline->user_id = $task->employee_id;
                        $deadline->task_id = $task->id;
                        $deadline->due_date = $task->due_date; 
                        $deadline->date_created = date('Y-m-d H:i:s');
                        $deadline->is_active = 1;
                        
                        if (!$deadline->save()) {
                            throw new \Exception("Failed to save Missed Deadline.");
                        }

                        $task->strike_generated = 1;
                        $task->status = 'Overdue';
                        if (!$task->save(false)) {
                            throw new \Exception("Failed to update Task status.");
                        }

                        $this->logEvent($task->id, 'Strike', "System applied strike and marked task as Overdue for deadline: " . $task->due_date, $task->employee_id);

                        echo "Strike added to {$user->name} and Task #{$task->id} marked Overdue\n";
                        $strikeCount++;
                    }
                }
                
                $transaction->commit();
            } catch (\Exception $e) {
                $transaction->rollBack();
                echo "Error processing Strike for Task #{$task->id}: " . $e->getMessage() . "\n";
            }
        }

        // --- LOOP 2: AUTO-VERIFY COMPLETED TASKS ---
        foreach($completedTasks as $task){
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $task->status = 'Verified';
                if (!$task->save(false)) {
                    throw new \Exception("Failed to Verify Task.");
                }
                
                // FIX 2 & 3: Corrected Action name, Description, and passed the required 4th parameter
                $this->logEvent($task->id, 'Verified', 'Task auto-verified by System (deadline passed without manager review).', $task->manager_id);

                // FIX 4: Added the missing commit
                $transaction->commit();
                
                echo "Task #{$task->id} Auto-Verified.\n";
                $verifiedCount++;

            } catch (\Exception $e) {
                $transaction->rollBack();
                echo "Error auto-verifying Task #{$task->id}: " . $e->getMessage() . "\n";
            }
        }

        echo "Process Complete. Strikes applied: {$strikeCount} | Tasks auto-verified: {$verifiedCount}\n";
        return ExitCode::OK;
    }

    /**
     * Helper to log to TaskTimeline
     */
    protected function logEvent($taskId, $action, $description, $employeeId)
    {
        $log = new TaskTimeline();
        $log->task_id = $taskId;
        $log->user_id = $employeeId; 
        $log->action = $action;
        $log->description = $description;
        $log->created_at = date('Y-m-d H:i:s');
        $log->save(false);
    }
}