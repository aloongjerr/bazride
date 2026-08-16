<?php

namespace App\Filament\Actions;

use App\Models\Route;
use Filament\Actions\Action;
use Illuminate\Database\Eloquent\Model;

class StatusToggleAction extends Action
{
    public bool $shouldArchive = false;
    public static function getDefaultName(): ?string
    {
        return 'status-toggle';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(fn(Model $record) => $record->status->toggle()->getActionLabel())
            ->color(fn(Model $record) => $record->status->toggle()->getColor())
            ->icon(fn(Model $record) => $record->status->toggle()->getIcon())
            ->action(function (Model $record) {
                $record->status = $this->shouldArchive ? $record->status->toggle($this->shouldArchive) : $record->status->toggle();
                $record->save();
            });
    }

    public function archive(): static
    {
        $this->shouldArchive = true;
        $this->name('archive-toggle')
            ->label(fn(Model $record) => $record->status->toggle($this->shouldArchive)->getActionLabel())
            ->color(fn(Model $record) => $record->status->toggle($this->shouldArchive)->getColor())
            ->icon(fn(Model $record) => $record->status->toggle($this->shouldArchive)->getIcon());
        return $this;
    }
}
