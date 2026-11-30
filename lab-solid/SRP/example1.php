<?php

class Task
{
    public $title;
    public $status;

    public function __construct($title, $status)
    {
        $this->title = $title;
        $this->status = $status;
    }
}

class TaskSummary
{
    public function countByStatus($tasks)
    {
        $counts = [];

        foreach ($tasks as $task) {
            if (!isset($counts[$task->status])) {
                $counts[$task->status] = 0;
            }

            $counts[$task->status]++;
        }

        return $counts;
    }
}

$tasks = [
    new Task('Prepare sprint plan', 'todo'),
    new Task('Review the API', 'in_progress'),
    new Task('Estimate release', 'todo')
];

$summary = new TaskSummary();
$counts = $summary->countByStatus($tasks);

echo "Task summary\n";

foreach ($counts as $status => $count) {
    echo "$status: $count\n";
}
