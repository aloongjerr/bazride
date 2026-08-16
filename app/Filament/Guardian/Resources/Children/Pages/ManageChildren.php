<?php

namespace App\Filament\Guardian\Resources\Children\Pages;

use App\Data\Route\RouteScheduleData;
use App\Data\Student\StudentData;
use App\Filament\Guardian\Resources\Children\ChildResource;
use App\Filament\Provider\Resources\RouteSchedules\RouteScheduleResource;
use App\Models\RouteSchedule;
use App\Models\Student;
use App\Traits\HasIconHeading;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Contracts\Support\Htmlable;

class ManageChildren extends ManageRecords
{
    use HasIconHeading;

    protected static string $resource = ChildResource::class;

    public function getTitle(): Htmlable|string
    {
        return __('models.students.label_navigation.guardian');
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->createAnother(false)
                ->mutateDataUsing(fn(array $data) => StudentData::prepareForCreate($data)),
        ];
    }
}
