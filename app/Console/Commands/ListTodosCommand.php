<?php

namespace App\Console\Commands;

use App\Models\Todo;
use Illuminate\Console\Command;

class ListTodosCommand extends Command
{
    protected $signature = 'todo:list {--all}';

    protected $description = 'Command description';

    public function handle()
    {
        $todos = Todo::query()
            ->select(['id', 'task', 'status', 'completed_at'])
//            ->unless($this->option('all'), fn ($query) => $query->where('status', 'pending'))
            ->get();

        $this->table(['ID', 'Task', 'Status', 'Completed At'], $todos);
    }
}
