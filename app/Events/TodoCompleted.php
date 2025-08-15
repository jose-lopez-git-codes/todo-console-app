<?php

namespace App\Events;

use App\Models\Todo;
use Thunk\Verbs\Event;

class TodoCompleted extends Event
{
    public function __construct(
        public int $todo_id,
    )
    {
    }

    public function handle()
    {
        Todo::find($this->todo_id)->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }
}
