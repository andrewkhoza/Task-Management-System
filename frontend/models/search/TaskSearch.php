<?php

namespace app\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Task;

/**
 * TaskSearch represents the model behind the search form of `app\models\Task`.
 */
class TaskSearch extends Task
{

    public $employee_name;
    public $manager_name;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'manager_id', 'employee_id', 'strike_generated'], 'integer'],
            [['title', 'description', 'priority', 'status','employee_name','manager_name', 'due_date', 'completed_at', 'created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = Task::find()
                        ->joinWith(['employee e'])
                        ->joinWith(['manager m']);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'manager_id' => $this->manager_id,
            'employee_id' => $this->employee_id,
            'strike_generated' => $this->strike_generated,
            'completed_at' => $this->completed_at,
            'status' => $this->status, // <--- MOVED HERE
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['or',
                ['like', 'e.name', $this->employee_name],
                ['like', 'e.lastname', $this->employee_name]
            ])
            // 4. Use the new 'm' alias for manager searches
            ->andFilterWhere(['or',
                ['like', 'm.name', $this->manager_name],
                ['like', 'm.lastname', $this->manager_name]
            ])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'priority', $this->priority]);
            // Bulletproof Date Range Filtering Logic for VARCHAR columns
            if (!empty($this->due_date)) {
                if (strpos($this->due_date, ' to ') !== false) {
                    // It's a range: use BETWEEN on the exact YYYY-MM-DD strings
                    $dates = explode(' to ', $this->due_date);
                    $start_date = trim($dates[0]);
                    $end_date = trim($dates[1]);
                    $query->andFilterWhere(['between', 'task.due_date', $start_date, $end_date]);
                } else {
                    // It's a single exact date match
                    $query->andFilterWhere(['task.due_date' => trim($this->due_date)]);
                }
            }
        return $dataProvider;
    }
}