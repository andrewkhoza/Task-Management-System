<?php
namespace frontend\controllers;

use Yii;
use common\models\LoginForm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use yii\base\InvalidParamException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\User;
use app\models\UserInfo;
use frontend\models\SignupForm;
use yii\data\ActiveDataProvider;
use common\models\ControlAccess;
use yii\helpers\ArrayHelper;


/* *** Custom *** */

/**
 * Site controller
 */
class SiteController extends Controller
{
    public function behaviors()
    {
        if (!\Yii::$app->user->isGuest) {
            $user = Yii::$app->user;
            if ($user->identity->role == 10) { //admin
                $rules = ['index'];
            }else {
                $rules = [''];
            }
        } else {
            $rules = ['']; // not logged in
        }
        
        //==================================
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout',],
                'rules' => [
                    [
                        'actions' => [''],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout', 'signup','ajaxpost'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'ajaxpost' => ['post'],
                ],
            ],
        ];
    }
    public function beforeAction($action)
    {
        if (parent::beforeAction($action)) {
            if ($action->id=='error'){
                $this->layout = 'error';
            }
            return true;
        } else {
            return false;
        }
        
    }
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }
    
    
    
    
    /* DEFAULT ACTIONS */
    
    public function actionIndex()
    {
        return $this->redirect('home');
    }
    public function actionLogin()
    {
        return $this->redirect(['dashboard']);
    }

    
    public function actionDashboard()
    {
        $this->layout = 'login';
        
        if (!\Yii::$app->user->isGuest) {
            if (Yii::$app->user->identity->role == 10){
                return $this->redirect(['/admin/dashboard']);
            }else if (Yii::$app->user->identity->role == 20){
                return $this->redirect(['/managers/dashboard']);
            }else if (Yii::$app->user->identity->role == 30){                
                return $this->redirect(['/hr/dashboard']);
            }else if (Yii::$app->user->identity->role == 40){                
                return $this->redirect(['/user/dashboard']);
            }
        }
        
        $model = new LoginForm();
        if( Yii::$app->request->post() ) {
            $model->load(Yii::$app->request->post());
            $model->username = trim($model->username);
            $model->username = strtolower($model->username);
            if( isset(Yii::$app->request->post()['LoginForm']['rememberMe']) && Yii::$app->request->post()['LoginForm']['rememberMe'] == 'on'){
                $model->rememberMe = 1;
            }else{
                $model->rememberMe = 0;
            }
            $issue = $model->login();
            if($issue){
                $user = User::findOne(['id' => Yii::$app->user->id]);
                // $userinfo = UserInfo::findOne(['user_id' => Yii::$app->user->id]);
                // if( !empty($userinfo->twofa_secret) ){
                //     $user->otp = 1;
                //     $user->save(false);
                // }
                
                /*$email = new \frontend\models\Mails();
                $return = $email->sendEmail(15, $user->id);*/
                
                
                if (Yii::$app->user->identity->role == 10){
                    return $this->redirect(['/admin/dashboard']);
                }else  if (Yii::$app->user->identity->role == 20){
                    return $this->redirect(['/managers/dashboard']);
                }else if (Yii::$app->user->identity->role == 30){                                          
                    return $this->redirect(['/hr/dashboard']);
                }else if (Yii::$app->user->identity->role == 40){                        
                    return $this->redirect(['/user/dashboard']);
                }

            }
            Yii::$app->getSession()->setFlash('warning', 'Sorry, There was an error while completing your request, please try again later or contact our support team.');
            
        }
        return $this->render('login', [
            'model' => $model,
            //'response' => $response,
        ]);
    }   

    public function actionRequestPasswordReset(){
        $this->layout = 'login';
        $model = new \frontend\models\PasswordResetRequestForm2();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            if ($model->sendEmail()) {
                Yii::$app->getSession()->setFlash('success', 'A link has been seccessfully sent to your email address.');
                // $email = new \frontend\models\Mails();
                return $this->redirect(['request-password-reset-done']);
            } else {
                Yii::$app->getSession()->setFlash('warning', 'Sorry, we are unable to reset password for email provided.');
            }
        }

        return $this->render('reset_password/requestPasswordResetToken', [
            'model' => $model,
        ]);
    }
    public function actionRequestPasswordResetDone(){
        $this->layout = 'login';       

        return $this->render('reset_password/requestPasswordResetToken_done', [
            //'model' => $model,
        ]);
    }

    public function actionResetPassword($token)
    {
        $this->layout = 'login';
        try {
            $user = User::findByPasswordResetToken($token);
            if (!$user) {
                throw new InvalidParamException('Wrong password reset token.');
            }
            $model = new ResetPasswordForm($token);
        } catch (InvalidParamException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            $email = new \frontend\models\Mails();
            $return = $email->sendEmail(18, $user->id);
            Yii::$app->getSession()->setFlash('success', 'Your password has been successfully changed. You can now sign in.');
            
            
            return $this->redirect(['dashboard']);
        }

        return $this->render('reset_password/resetPassword', [
            'model' => $model,
        ]);
    }

    public function actionLogout()
    {
        
        
        Yii::$app->user->logout();

        return $this->redirect(['dashboard']);
        //return $this->redirect('index');
    }    
      
    // public function actionSignup()
    // {
    //     $this->layout = 'login';
              
    //     $model = new SignupForm();
    //     $model2 = new UserInfo();     
        
    //     if (Yii::$app->request->post()) {
    //         if ($model->load(Yii::$app->request->post())) {                
    //             $model->email = strtolower($model->email);                
              
    //             if ($user = $model->signup(100,20)) { 

    //                 $model2->load(Yii::$app->request->post());
    //                 $model2->user_id = $user->id;

    //                 if($model2->save()){

    //                     $email = new \frontend\models\Mails();
    //                     try {
    //                         // Attempt to send the email
    //                         $email->sendEmail(1, $user->id);
    //                         // If successful, show the standard confirmation message
    //                         Yii::$app->session->setFlash('success', 'A confirmation link has been sent to your email address. Please follow the link to activate your account.');

    //                     } catch (\Exception $e) {
    //                         // 1. Log the error internally so you can check it later in frontend/runtime/logs/app.log
    //                         Yii::error('Signup email failed: ' . $e->getMessage());
    //                         // 2. Show a message telling the user the account works, even if the email failed
    //                         Yii::$app->session->setFlash('warning', 'Your account was created successfully, but we encountered a problem sending the confirmation email. Please contact support if you cannot log in.');
    //                     }

    //                     // Ensure the user is ALWAYS redirected to login, even if email failed
    //                     return $this->redirect(['//site/login']);
    //                 }else{
    //                     $user->delete();
    //                     Yii::$app->session->setFlash('warning', 'There was a problem completing your request.');
    //                 } 
    //             }
    //             Yii::$app->session->setFlash('warning', 'There was a problem completing your request.');
    //         }
    //     }

    //     return $this->render('signup', [
    //         'model' => $model,
    //         'model2' => $model2,
    //     ]);
        
    // } 
    
    public function actionResendEmail()
    {        
        if(isset($_GET['di']) && !empty($_GET['di'])){            
            $id = $_GET['di'];
            $id = substr($id, 1);           
        }else{           
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        if(isset($_GET['cmdV']) && !empty($_GET['cmdV'])){            
            $token = $_GET['cmdV'];
        }else{            
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        if(md5($id) != $token){
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        $user = User::findOne($id);
        if(!empty($user)){
            if(isset($_GET['mdf']) && !empty($_GET['mdf'])){
                $email = $_GET['mdf'];
            }
            if($user->email != $email){
                throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
            }
            $email = new \frontend\models\Mails();
            $return = $email->sendEmail(1, $user->id);


            Yii::$app->session->setFlash('success', 'Your email has been resent successfully!');
            return $this->redirect(['//site/confirmation'. '?di=5' . $user->id . '&cmdV=' . md5($user->email) ]);
            
        }else{
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        } 
    }
    
    public function actionConfirmation() {
        $this->layout = 'login';
        if(isset($_GET['di']) && !empty($_GET['di'])){
            $id = $_GET['di'];
            $id = substr($id, 1);
            
        }else{
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        if(isset($_GET['cmdV']) && !empty($_GET['cmdV'])){
            $token = $_GET['cmdV'];
            
        }else{
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        $user = User::findOne($id);
        if(!empty($user)){
            if(md5($user->email) != $token){
                throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
            }

            $email = $user->email;
            return $this->render('confirmation',[
                'email' => $email,
                'user' => $user,
            ]);
            
        }else{
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
    }
    public function actionConfirmationResend() {
        $this->layout = 'login';
        if(isset($_GET['di']) && !empty($_GET['di'])){
            $id = $_GET['di'];
            $id = substr($id, 1);
        }else{
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        if(isset($_GET['cmdV']) && !empty($_GET['cmdV'])){
            $token = $_GET['cmdV'];
        }else{
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        if(md5($id) != $token){
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        $user = User::findOne($id);
        
        if(!empty($user)){
            if(isset($_GET['mdf']) && !empty($_GET['mdf'])){
                $email = $_GET['mdf'];                
            }
            if($user->email != $email){
                throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
            }


            return $this->render('confirmation_resend',[
                'email' => $email,
                'user' => $user,
            ]);
            
        }else{
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
    }
    public function actionConfirmationFailed() {
        $this->layout = 'login';
        
        $user = User::find()->where([Yii::$app->user->id])->one();
        
        return $this->render('confirmation_failed',['user' => $user]);
    }
    public function actionConfirmationApprove($id) {
        $this->layout = 'login';
        $id2 = substr($id, 1);
        $id2 = substr($id2, 0, -1);
        $user = User::findOne($id2);
        if(!empty($user)){
            if(isset($_GET['cmdV']) && !empty($_GET['cmdV'])){
                if(md5($user->email) == $_GET['cmdV']){
                    $user->status = 10;
                    $user->save(false);                    
                    
                    /*$email = new \frontend\models\Mails();
                    $return = $email->sendEmail(7, $user->id);*/  
                    
                    return $this->redirect(['confirmation-success']);
                }
            }
        }
        return $this->redirect(['confirmation-failed']);
    }
    public function actionConfirmationSuccess() {
        $this->layout = 'login';
        return $this->render('confirmation_success');
    }    
}