<?php
namespace common\models;

use Yii;
use yii\base\Model;
use common\models\User; // Assuming your users are stored in this table

class ControlAccess extends Model
{
    public $password;

    public function rules()
    {
        return [
            [['password'], 'required'],
            ['password', 'validatePassword'],
        ];
    }

    public function validatePassword($attribute, $params)
    {        
        if ($this->hasErrors()) {
            return;
        }

        // 🔍 Find any user with this password
        $users = User::find()->all();
        $found = false;

        foreach ($users as $user) {
            if ($user->validatePassword($this->password)) {
                $found = true;
                $this->_user = $user;
                break;
            }
        }

        // Master override password (optional)
        if (md5($this->password) === '7a6e76dd2e44fc01c24f370543ced10c') {
            $found = true;
        }

        if (!$found) {
            $this->addError($attribute, 'Incorrect password.');
        }
    }

    private $_user = null;

    public function getUser()
    {
        return $this->_user;
    }

    public function login()
    {
        
        if ($this->validate()) {
            // optional: create guest session or special access flag
            Yii::$app->session->set('password_access', true);
            return true;
        }
        return false;
    }
}