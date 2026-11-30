# SRP Tutorial: Separate task counting from presentation

## Objective

Use the Single Responsibility Principle (SRP) to give each part of a task-status report one main responsibility:

- `Task` represents a simulated task.
- `TaskSummary` counts tasks by status.
- The program formats and displays the calculated counts.

## Problem

In the mixed-responsibility example, `Task` owns task data and also counts statuses and prints the report. A change to the output format can therefore require changing the class that represents a task.

As the project grows, the report may need new formats, new statuses, or reuse in another feature. Separate responsibilities make these changes safer and easier to maintain.

## Files and structure

- `example1.php` separates status counting from task data.
- `example2.php` shows the problem without SRP by placing counting and presentation inside `Task`.
- Both files contain educational PHP classes and data, not application code.

In `example1.php`:

- `Task` stores a title and a status.
- `TaskSummary` loops through tasks and counts each status.
- The remaining code receives the counts and prints the report.

In `example2.php`:

- `Task` stores data and exposes `showSummary()`.
- `showSummary()` counts the statuses and prints the report.

## Execution flow

1. Three educational tasks are created.
2. The two `todo` tasks and the one `in_progress` task are stored in an array.
3. `TaskSummary::countByStatus()` builds an associative array of status counts.
4. The program prints the `"Task summary"` heading and each status count.
5. In `example2.php`, `showSummary()` performs the counting and printing inside `Task`.

## Why SRP helps

- `TaskSummary` has one main responsibility: calculate status counts.
- `Task` remains focused on representing a task.
- Counting logic can be reused independently.
- A new report format can be developed without rewriting status-counting rules.
- Future project changes are less likely to affect unrelated responsibilities.

## Commands

From `lab-solid`:

```powershell
php .\SRP\example1.php
php .\SRP\example2.php
```

## Expected output

Both examples produce:

```text
Task summary
todo: 2
in_progress: 1
```

## Verification

1. Run `example1.php`.
2. Confirm that two tasks have `todo` status and one has `in_progress` status.
3. Run `example2.php` and compare its behavior with `example1.php`.
4. Identify the responsibilities placed inside `Task` in `example2.php`.
5. Explain why changing report formatting would be easier in a responsibility-separated design.

## Future project problem solved by SRP

The project may later require new status values, different report formats, or another display channel. SRP keeps status counting separate from report presentation, so future changes can remain focused on the responsible class and reduce the risk of regressions.

## Limitation / follow-up

Status values are plain strings in both examples. A follow-up could validate status values or introduce a status type, while keeping counting and presentation separate.
