<?php

namespace console\models;

use Yii;

/**
 * This is the model class for table "task".
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property string $priority
 * @property int $manager_id
 * @property int $employee_id
 * @property string $status
 * @property int|null $strike_generated
 * @property string $due_date
 * @property string|null $completed_at
 * @property string $created_at
 * @property string $updated_at
 */
class Task extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'task';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['strike_generated', 'completed_at'], 'default', 'value' => null],
            [['priority'], 'default', 'value' => 'medium'],
            [['title', 'description', 'manager_id', 'employee_id', 'status', 'due_date', 'created_at', 'updated_at'], 'required'],
            [['manager_id', 'employee_id', 'strike_generated'], 'integer'],
            [['completed_at', 'created_at', 'updated_at'], 'safe'],
            [['title', 'priority', 'status', 'due_date'], 'string', 'max' => 255],
            [['description'], 'string', 'max' => 2048],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'description' => 'Description',
            'priority' => 'Priority',
            'manager_id' => 'Manager ID',
            'employee_id' => 'Employee ID',
            'status' => 'Status',
            'strike_generated' => 'Strike Generated',
            'due_date' => 'Due Date',
            'completed_at' => 'Completed At',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

}