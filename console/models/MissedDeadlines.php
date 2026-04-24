<?php

namespace console\models;

use Yii;

/**
 * This is the model class for table "missed_deadlines".
 *
 * @property int $id
 * @property int $user_id
 * @property int $task_id
 * @property string $date_created
 * @property int $is_active
 */
class MissedDeadlines extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'missed_deadlines';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'task_id', 'date_created', 'is_active','due_date'], 'required'],
            [['user_id', 'task_id', 'is_active'], 'integer'],
            [['date_created','due_date'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'task_id' => 'Task ID',
            'date_created' => 'Date Created',
            'is_active' => 'Is Active',
        ];
    }

}