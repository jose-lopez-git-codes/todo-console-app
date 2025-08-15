<?php

namespace App\Console\Commands;

use App\Events\TodoAdded;
use App\Models\Todo;
use Illuminate\Console\Command;

class AddTodoCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'todo:add {task}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a To Do task';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $todo = TodoAdded::commit(task: $this->argument('task'));

        $this->info("Task {$todo->task} added");
    }
}
