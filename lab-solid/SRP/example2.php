<?php
// this example without SRP
class Task
{
    public $title;
    public $status;

    public function __construct($title, $status)
    {
        $this->title = $title;
        $this->status = $status;
    }

    public function showSummary($tasks)
    {
        $counts = [];

        // Count tasks by status
        foreach ($tasks as $task) {
            if (!isset($counts[$task->status])) {
                $counts[$task->status] = 0;
            }

            $counts[$task->status]++;
        }

        // Display the summary
        echo "Task summary\n";

        foreach ($counts as $status => $count) {
            echo "$status: $count\n";
        }
    }
}

$tasks = [
    new Task('Prepare sprint plan', 'todo'),
    new Task('Review the API', 'in_progress'),
    new Task('Estimate release', 'todo')
];

$task = new Task('', '');
$task->showSummary($tasks);
