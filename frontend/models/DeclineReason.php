<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "decline_reason".
 *
 * @property int $id
 * @property int $task_id
 * @property string $category
 * @property string $reason
 */
class DeclineReason extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'decline_reason';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['task_id','user_id', 'category', 'reason'], 'required'],
            [['task_id'], 'integer'],
            [['category'], 'string', 'max' => 255],
            [['reason'], 'string', 'max' => 2048],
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
            'category' => 'Category',
            'reason' => 'Reason',
        ];
    }

    public function getTask(){
        return $this->hasOne(Task::class,['id'=>'task_id']);
    }

}