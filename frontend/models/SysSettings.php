<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "sys_settings".
 *
 * @property int $id
 * @property string $system_name
 * @property string $system_email
 * @property int $inactive_time
 * @property string $max_strikes
 */
class SysSettings extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'sys_settings';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['inactive_time'], 'default', 'value' => 60],
            [['system_name', 'system_email', 'max_strikes'], 'required'],
            [['inactive_time'], 'integer'],
            [['system_name', 'system_email', 'max_strikes'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'system_name' => 'System Name',
            'system_email' => 'System Email',
            'inactive_time' => 'Inactive Time',
            'max_strikes' => 'Max Strikes',
        ];
    }

}
