<?php

namespace Modules\Controllers\Services;

use Modules\Controllers\Models\Note;

/**
 * A small service class, injected into NoteStatsController by the container.
 * Keeping the queries here keeps the controller thin and the logic reusable.
 */
class NoteStatistics
{
    /**
     * @return array{total: int, longest_title: string|null, latest_at: string|null}
     */
    public function summary(): array
    {
        $latest = Note::query()->latest()->first();

        return [
            'total' => Note::query()->count(),
            'longest_title' => Note::query()->get(['title'])->sortByDesc(fn (Note $note): int => mb_strlen($note->title))->first()?->title,
            'latest_at' => $latest?->created_at?->diffForHumans(),
        ];
    }
}
