<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "missed_deadlines".
 *
 * @property int $id
 * @property int $user_id
 * @property int $task_id
 * @property string $date_created
 * @property string $due_date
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
            [['user_id', 'task_id', 'date_created', 'due_date', 'is_active'], 'required'],
            [['user_id', 'task_id', 'is_active'], 'integer'],
            [['date_created', 'due_date'], 'safe'],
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
            'due_date' => 'Due Date',
            'is_active' => 'Is Active',
        ];
    }

    public function getTask()
    {
        // This tells Yii2: "Link the 'id' column in the Task table to the 'task_id' column in this table."
        return $this->hasOne(Task::class, ['id' => 'task_id']);
    }

    public function getManager(){
        return $this->hasOne(UserInfo::class,['id'=>'user_id']);
    }
    public function getEmployee(){
        return $this->hasOne(UserInfo::class,['id'=>'user_id']);
    }

}