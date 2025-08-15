<?php

namespace App\Console\Commands;

use App\Events\TodoCompleted;
use App\Models\Todo;
use Illuminate\Console\Command;

class CompleteTodoCommand extends Command
{
    protected $signature = 'todo:complete {id}';

    protected $description = 'Complete Todo task';

    public function handle()
    {
        TodoCompleted::commit(todo_id: (int) $this->argument('id'));

        $this->info("Todo completed!");
    }
}
