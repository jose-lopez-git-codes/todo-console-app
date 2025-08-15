<?php

namespace App\Events;

use App\Models\Todo;
use Thunk\Verbs\Event;

class TodoAdded extends Event
{

    public function __construct(
        public string $task,
        public ?int $todo_id = null,
    ) {
        $this->todo_id ??= snowflake_id();
    }

    public function handle()
    {
        return Todo::updateOrCreate( ['id' => $this->id], [
            'task' => $this->task,
            'status' => 'pending'
        ]);
    }
}
