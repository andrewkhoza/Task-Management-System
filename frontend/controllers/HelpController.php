<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;

class HelpController extends Controller
{
    /**
     * Enforce strict login requirements for the manual.
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // '@' means all authenticated (logged-in) users
                    ],
                ],
            ],
        ];
    }

    /**
     * Renders the User Manual.
     */
    public function actionManual()
    {
        $role = Yii::$app->user->identity->role;

        // Load the 'admin' layout for Super Admin (10), HR (20), and Managers (30)
        if (in_array($role, [10, 20, 30,40])) {
            $this->layout = 'admin';
        }

        return $this->render('manual');
    }
}