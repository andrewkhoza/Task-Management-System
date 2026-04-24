<?php
namespace console\models;

use common\models\User;
use yii\base\Model;

/**
 * Password reset request form
 */
class Mails extends Model
{
    public $mailid;
    public $userid;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['mailid', 'userid'], 'required'],
        ];
    }

    /**
     * Sends an email with a link, for resetting the password.
     *
     * @return boolean whether the email was send
     */

    public function sendDeactivationEmail($mailid,$userid,$taskid)
    {        
        $user = User::findOne($userid);
        $userinfo = Employee::findOne(['user_id' => $userid]);
        
        if(empty($user) || empty($userinfo)) return false;

        $emailtxt = EmailText::findOne($mailid);
        if(empty($emailtxt)) return false;

        $message = \Yii::$app->controller->renderPartial('../emails/'.$emailtxt->view, [
            'user'      => $user,
            'userinfo'  => $userinfo,
            'emailtxt'  => $emailtxt,
        ]);
        
        $subject = str_replace('[[sitename]]', \Yii::$app->params['siteName'], $emailtxt->email_subject);
        
        return \Yii::$app->mailer->compose()
            ->setFrom([\Yii::$app->params['websiteEmail'] => \Yii::$app->params['siteName']])
            ->setTo($user->email)
            ->setSubject($subject)
            ->setHtmlBody($message)
            ->send();
                
    }    


    public function sendWarningEmail($mailid,$userid,$taskid)
    {       
        // 1. Fetch User (Recipient)
        $user = User::findOne($userid);
        $userinfo = Employee::findOne(['user_id' => $userid]);
        
        if(empty($user) || empty($userinfo)) return false;

        // 2. Fetch Template
        $emailtxt = EmailText::findOne($mailid);
        if(empty($emailtxt)) return false;

        // 3. Fetch the Task that caused the strike
        $task = Task::findOne($taskid);
        
        // 4. Render View
        $message = \Yii::$app->controller->renderPartial('../emails/'.$emailtxt->view, [
            'user'      => $user,
            'userinfo'  => $userinfo,
            'emailtxt'  => $emailtxt,
            'task'      => $task, 
        ]);
        
        // 5. Subject Replacements
        $subject = $emailtxt->email_subject;
        $subject = str_replace('[[sitename]]', \Yii::$app->params['siteName'], $subject);
        $subject = str_replace('[[tasktitle]]', $task->title, $subject);
        
        // 6. Send
        return \Yii::$app->mailer->compose()
            ->setFrom([\Yii::$app->params['websiteEmail'] => \Yii::$app->params['siteName']])
            ->setTo($user->email)
            ->setSubject($subject)
            ->setHtmlBody($message)
            ->send();
    }    
    public function sendStrikeEmail($mailid,$userid,$taskid)
    {       
        // 1. Fetch User (Recipient)
        $user = User::findOne($userid);
        $userinfo = Employee::findOne(['user_id' => $userid]);
        
        if(empty($user) || empty($userinfo)) return false;

        // 2. Fetch Template
        $emailtxt = EmailText::findOne($mailid);
        if(empty($emailtxt)) return false;

        // 3. Fetch the Task that caused the strike
        $task = Task::findOne($taskid);
        
        // 4. Render View
        $message = \Yii::$app->controller->renderPartial('../emails/'.$emailtxt->view, [
            'user'      => $user,
            'userinfo'  => $userinfo,
            'emailtxt'  => $emailtxt,
            'task'      => $task, 
        ]);
        
        // 5. Subject Replacements
        $subject = $emailtxt->email_subject;
        $subject = str_replace('[[sitename]]', \Yii::$app->params['siteName'], $subject);
        $subject = str_replace('[[tasktitle]]', $task->title, $subject);
        
        // 6. Send
        return \Yii::$app->mailer->compose()
            ->setFrom([\Yii::$app->params['websiteEmail'] => \Yii::$app->params['siteName']])
            ->setTo($user->email)
            ->setSubject($subject)
            ->setHtmlBody($message)
            ->send();
    }    
    
}