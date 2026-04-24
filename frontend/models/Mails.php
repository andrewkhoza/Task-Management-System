<?php
namespace frontend\models;

use common\models\User;
use yii\base\Model;
use app\models\UserInfo;
use app\models\Quotations;
use app\models\EmailText;
use app\models\SysSettings;
use Yii;

/**
 * Password reset request form
 */
class Mails extends Model
{
    public $mailid;
    public $userid;
    public $fileid;
   

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['mailid', 'userid'], 'required'],
            [['fileid'], 'string'],
        ];
    }

    /**
     * Sends an email with a link, for resetting the password.
     *
     * @return boolean whether the email was send
     */
   
    public function sendEmail($mailid,$userid)
    {       
        $user = User::findOne($userid);
        if(empty($user)){
            return false;
        }
        $userinfo = UserInfo::findOne(['user_id' => $userid]);
        if(empty($userinfo)){
            return false;
        }
        $emailtxt = EmailText::findOne($mailid);
        if(empty($emailtxt)){
            return false;
        }
        $message = \Yii::$app->controller->renderPartial('../emails/'.$emailtxt->view,[
            'user'    =>  $user,
            'userinfo'    =>  $userinfo,
            'emailtxt'    =>  $emailtxt,
        ]);
        
        $subject = str_replace('[[sitename]]', \Yii::$app->params['siteName'], $emailtxt->email_subject);
        
        $send = \Yii::$app->mailer->compose()
            ->setFrom([\Yii::$app->params['websiteEmail'] => \Yii::$app->params['siteName']]);
        $send->setTo($user->email);
        $send->setSubject($subject);
        $send->setHtmlBody($message);

        $return = $send->send();
        return $return;
        
    }
    /**
     * Sends the assignment email using the database template.
     * @param int $mailid The ID of the EmailText template (e.g., 'Task Assignment')
     * @param int $userid The ID of the User receiving the email
     * @param int $taskid The ID of the Task being assigned
     */
    public function sendAssignmentEmail($mailid, $userid, $taskid)
    {   
        $userinfo = \app\models\UserInfo::findOne([$userid]);
        if(empty($userinfo)){
            return false;
        }

        $user = \common\models\User::findOne(['id' => $userinfo->user_id]);
        if(empty($user)){
            return false;
        }        

        $emailtxt = \app\models\EmailText::findOne($mailid);
        if(empty($emailtxt)){
            return false;
        }

        // 1. FETCH THE TASK (New)
        $task = \app\models\Task::findOne($taskid);
        if(empty($task)){
            return false;
        }

        // 2. PASS TASK TO VIEW (New)
        // Ensure your emailtxt->view points to the file we created (e.g., 'task-assignment')
        $message = \Yii::$app->controller->renderPartial('../emails/'.$emailtxt->view, [
            'user'      =>  $user,
            'userinfo'  =>  $userinfo,
            'emailtxt'  =>  $emailtxt,
            'task'      =>  $task, // <--- Critical: Pass task to the view
        ]);
        
        // 3. DYNAMIC SUBJECT LINE
        $subject = $emailtxt->email_subject;
        $subject = str_replace('[[sitename]]', \Yii::$app->params['siteName'], $subject);
        // Replace task placeholders in the Subject Line as well
        $subject = str_replace('[[tasktitle]]', $task->title, $subject);
        $subject = str_replace('[[managername]]', \Yii::$app->user->identity->userinfo->name ?? 'Manager', $subject);
        
        $send = \Yii::$app->mailer->compose()
            ->setFrom([\Yii::$app->params['websiteEmail'] => \Yii::$app->params['siteName']]);
        $send->setTo($user->email);
        $send->setSubject($subject);
        $send->setHtmlBody($message);

        $return = $send->send();
        return $return;
    }
    public function sendCompletionEmail($mailid, $userid, $taskid)
    {        
        // 1. Fetch Recipient (Manager)
        $manager = \common\models\User::findOne($userid);
        if(empty($manager)){
            return false;
        }

        $managerInfo = \app\models\UserInfo::findOne(['user_id' => $manager->id]);
        if(empty($managerInfo)){
            return false;
        }
        
        // 2. Fetch Template
        $emailtxt = \app\models\EmailText::findOne($mailid);
        if(empty($emailtxt)){
            return false;
        }

        // 3. Fetch Task
        $task = \app\models\Task::findOne($taskid);
        if(empty($task)){
            return false;
        }
        
        // 4. Fetch Employee (The person who completed the task)
        $employeeInfo = \app\models\UserInfo::findOne($task->employee_id);
        $empName = $employeeInfo ? $employeeInfo->name . ' ' . $employeeInfo->lastname : 'Employee';

        // 5. Pre-process Text Placeholders (Critical for the Body Content)
        // We replace these here so they render correctly in the View
        $emailtxt->text = str_replace('[[employeename]]', $empName, $emailtxt->text);
        $emailtxt->text = str_replace('[[completeddate]]', \Yii::$app->formatter->asDate($task->completed_at, 'php:d M Y H:i'), $emailtxt->text);
        $emailtxt->text = str_replace('[[tasktitle]]', $task->title, $emailtxt->text);

        // 6. Render View
        // We pass 'user' => $manager so the email says "Hello [Manager Name]"
        $message = \Yii::$app->controller->renderPartial('../emails/'.$emailtxt->view, [
            'user'      =>  $manager,
            'userinfo'  =>  $managerInfo,
            'emailtxt'  =>  $emailtxt,
            'task'      =>  $task,
        ]);
        
        // 7. Subject Line Replacements
        $subject = $emailtxt->email_subject;
        $subject = str_replace('[[sitename]]', \Yii::$app->params['siteName'], $subject);
        $subject = str_replace('[[tasktitle]]', $task->title, $subject);
        $subject = str_replace('[[employeename]]', $empName, $subject); // Shows "Completed by John Doe"
        
        // 8. Send
        $send = \Yii::$app->mailer->compose()
            ->setFrom([\Yii::$app->params['websiteEmail'] => \Yii::$app->params['siteName']])
            ->setTo($manager->email)
            ->setSubject($subject)
            ->setHtmlBody($message);

        return $send->send();
    }

    public function sendDeclineEmail($mailid, $managerId, $taskId)
    {     

        // 1. Fetch Manager (Recipient)
        $manager = \common\models\User::findOne($managerId);
        $managerInfo = \app\models\UserInfo::findOne(['user_id' => $managerId]);
        if(empty($manager) || empty($managerInfo)) return false;

        // 2. Fetch Template
        $emailtxt = \app\models\EmailText::findOne($mailid);
        if(empty($emailtxt)) return false;

        // 3. Fetch Task & Employee
        $task = \app\models\Task::findOne($taskId);
        $employeeInfo = \app\models\UserInfo::findOne($task->employee_id);
        $empName = $employeeInfo ? $employeeInfo->name . ' ' . $employeeInfo->lastname : 'Employee';

        // 4. Fetch Decline Reason
        $decline = \app\models\DeclineReason::findOne(['task_id' => $taskId]);
        $reasonText = $decline ? $decline->category . ": " . $decline->reason : "No reason provided";

        // 5. Pre-process Text Placeholders
        $emailtxt->text = str_replace('[[employeename]]', $empName, $emailtxt->text);
        $emailtxt->text = str_replace('[[tasktitle]]', $task->title, $emailtxt->text);
        // Replace [[reason]] in the text if you put the HTML card directly in the DB
        $emailtxt->text = str_replace('[[reason]]', $reasonText, $emailtxt->text);

        // 6. Render View
        $message = \Yii::$app->controller->renderPartial('../emails/'.$emailtxt->view, [
            'user'      => $manager,
            'userinfo'  => $managerInfo,
            'emailtxt'  => $emailtxt,
            'task'      => $task,
            'reason'    => $reasonText // Pass reason to view if you use the PHP file for layout
        ]);
        
        // 7. Subject Setup
        $subject = str_replace('[[sitename]]', \Yii::$app->params['siteName'], $emailtxt->email_subject);
        $subject = str_replace('[[tasktitle]]', $task->title, $subject);
        $subject = str_replace('[[employeename]]', $empName, $subject);
        
        // 8. Send
        return \Yii::$app->mailer->compose()
            ->setFrom([\Yii::$app->params['websiteEmail'] => \Yii::$app->params['siteName']])
            ->setTo($manager->email)
            ->setSubject($subject)
            ->setHtmlBody($message)
            ->send();
    }
    public function sendIssueEmail($mailid, $managerId, $taskId, $issue)
    {      
        // 1. Fetch Manager (Recipient)
        $manager = \common\models\User::findOne($managerId);
        $managerInfo = \app\models\UserInfo::findOne(['user_id' => $managerId]);
        if(empty($manager) || empty($managerInfo)) return false;

        // 2. Fetch Template
        $emailtxt = \app\models\EmailText::findOne($mailid);
        if(empty($emailtxt)) return false;

        // 3. Fetch Task & Employee
        $task = \app\models\Task::findOne($taskId);
        if(empty($task)) return false; // Added a quick safety check here just in case!

        $employeeInfo = \app\models\UserInfo::findOne($task->employee_id);
        $empName = $employeeInfo ? $employeeInfo->name . ' ' . $employeeInfo->lastname : 'Employee';

        // 4. Pre-process Text Placeholders
        $emailtxt->text = str_replace('[[employeename]]', $empName, $emailtxt->text);
        $emailtxt->text = str_replace('[[tasktitle]]', $task->title, $emailtxt->text);
        // FIXED: Replace [[issuedetails]] with the $issue parameter passed to the function
        $emailtxt->text = str_replace('[[issuedetails]]', $issue, $emailtxt->text); 

        // 5. Render View
        $message = \Yii::$app->controller->renderPartial('../emails/'.$emailtxt->view, [
            'user'      => $manager,
            'userinfo'  => $managerInfo,
            'emailtxt'  => $emailtxt,
            'task'      => $task,
            // FIXED: Pass $issue to the view instead of the undefined $reasonText
            'issue'     => $issue 
        ]);
        
        // 6. Subject Setup
        $subject = str_replace('[[sitename]]', \Yii::$app->params['siteName'], $emailtxt->email_subject);
        $subject = str_replace('[[tasktitle]]', $task->title, $subject);
        $subject = str_replace('[[employeename]]', $empName, $subject);
        
        // 7. Send
        return \Yii::$app->mailer->compose()
            ->setFrom([\Yii::$app->params['websiteEmail'] => \Yii::$app->params['siteName']])
            ->setTo($manager->email)
            ->setSubject($subject)
            ->setHtmlBody($message)
            ->send();
    }
    
     public function sendPassEmail($mailid,$userid)
    {
        $user = User::findOne($userid);
        if(empty($user)){
            return false;
        }
        $userinfo = UserInfo::findOne(['user_id' => $user->id]);
        if(empty($userinfo)){
            return false;
        }
        $emailtxt = EmailText::findOne($mailid);
        if(empty($emailtxt)){
            return false;
        }

        $resetLink = \Yii::$app->urlManager->createAbsoluteUrl(['site/reset-password', 'token' => $user->password_reset_token]);
        $message = \Yii::$app->controller->renderPartial('../emails/'.$emailtxt->view,[
            'user'    =>  $user,
            'userinfo'    =>  $userinfo,
            'resetLink'    =>  $resetLink,
            'emailtxt'    =>  $emailtxt,
        ]);
        
        $subject = str_replace('[[sitename]]', \Yii::$app->params['siteName'], $emailtxt->email_subject);
        
        return \Yii::$app->mailer->compose()
            ->setFrom([\Yii::$app->params['websiteEmail'] => \Yii::$app->params['siteName']])
            ->setTo([$user->email])
            ->setSubject($subject)
            ->setHtmlBody($message)
            ->send();
        
    }

}