<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "task_timeline".
 *
 * @property int $id
 * @property int $task_id
 * @property int $user_id
 * @property string $action
 * @property string $description
 * @property string $created_at
 */
class TaskTimeline extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'task_timeline';
    }

    /**
     * FIX 1: Add TimestampBehavior
     * This automatically sets 'created_at' to the current date/time 
     * whenever a new record is created.
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at'],
                ],
                // formatting it for MySQL DATETIME/TIMESTAMP column
                'value' => new Expression('NOW()'), 
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // FIX 2: Removed 'created_at' from required. 
            // It is now handled automatically by the behavior above.
            [['task_id', 'user_id', 'action', 'description'], 'required'],
            
            [['task_id', 'user_id'], 'integer'],
            [['description'], 'string'],
            [['created_at'], 'safe'],
            [['action'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'task_id' => 'Task ID',
            'user_id' => 'User ID',
            'action' => 'Action',
            'description' => 'Description',
            'created_at' => 'Timestamp',
        ];
    }

    /**
     * Relation to User (Required for the timeline view to show names)
     */
    public function getUser()
    {
        return $this->hasOne(UserInfo::class, ['user_id' => 'user_id']); // Adjust 'UserInfo' if your class is named differently
    }
    public function getTask()
    {
        return $this->hasOne(Task::class, ['id' => 'task_id']); // Adjust 'UserInfo' if your class is named differently
    }
}