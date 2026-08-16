<?php

namespace App\Filament\Guardian\Resources\Subscriptions\Pages;

use App\Enums\StudentStatusEnum;
use App\Filament\Guardian\Resources\Subscriptions\SubscriptionResource;
use App\Filament\Provider\Resources\Routes\Schemas\RouteForm;
use App\Models\Destination;
use App\Models\Location;
use App\Models\Student;
use App\Models\User;
use App\Traits\Location\HasLocationForm;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Components\EmptyState;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\HtmlString;

class CreateSubscription extends CreateRecord
{
    use CreateRecord\Concerns\HasWizard, HasLocationForm;

    protected static string $resource = SubscriptionResource::class;

    protected function getSteps(): array
    {
        return [
            Step::make('Route Selection')
                ->schema([
                    Select::make('student_id')
                        ->label(__('models.route_subscriptions.form.guardian.student_id'))
                        ->searchable()
                        ->preload()
                        ->options(fn() => $this->getOptions())
                        ->getSearchResultsUsing(fn(string $search) => $this->getOptions($search))
                        ->live()
                        ->allowHtml()
                        ->required(),
                    FusedGroup::make([
                        TextInput::make('destination_postcode')
                            ->label(__('models.destinations.postcode'))
                            ->prefix(__('models.destinations.postcode'))
                            ->live()
                            ->afterStateUpdated(function (?string $state, ?string $old, Set $set) {
                                if ($state !== $old) {
                                    $set('destination_id', null);
                                }
                            })
                            ->required(),
                        Select::make('destination_id')
                            ->options(fn(Get $get) => $this->getDestinationEloquentQuery($get('destination_postcode'))
                                ->get()
                                ->pluck('option_label', 'id')
                                ->all()
                            )
                            ->getSearchResultsUsing(fn(string $search, Get $get) => $this->getDestinationEloquentQuery($get('destination_postcode'))
                                ->whereLike('name', "%{$search}%")
                                ->get()
                                ->pluck('option_label', 'id')
                                ->all()
                            )
                            ->disabled(fn($get) => is_null($get('destination_postcode')))
                            ->preload()
                            ->searchable()
                            ->allowHtml()
                            ->required()
                    ])
                        ->label(__('models.route_subscriptions.form.guardian.destination'))
                        ->columns(['sm' => 2]),
                    FusedGroup::make([
                        TextInput::make('location_postcode')
                            ->label(__('models.locations.postcode'))
                            ->prefix(__('models.locations.postcode'))
                            ->live()
                            ->required(),
                        Select::make('location_id')
                            ->options(fn(Get $get) => $this->getLocationEloquentQuery($get('location_postcode'))
                                ->get()
                                ->pluck('option_label', 'id')
                                ->all()
                            )
                            ->getSearchResultsUsing(fn(string $search, Get $get) => $this->getLocationEloquentQuery($get('location_postcode'))
                                ->whereLike('name', "%{$search}%")
                                ->get()
                                ->pluck('option_label', 'id')
                                ->all()
                            )
                            ->disabled(fn($get) => is_null($get('location_postcode')))
                            ->preload()
                            ->searchable()
                            ->allowHtml()
                            ->required()
                    ])
                        ->label(__('models.route_subscriptions.form.guardian.location'))
                        ->columns(['sm' => 2])
                        ->afterLabel(
                            Action::make('location_not_exist')
                                ->label(__('components.actions.location_not_exist.label'))
                                ->link()
                                ->modal()
                                ->modalHeading(__('components.actions.location_not_exist.heading'))
                                ->schema([
                                    Text::make(__('components.actions.location_not_exist.description', ['app_name' => config('app.name')])),
                                    Text::make(__('components.actions.location_not_exist.instruction')),
                                    ...static::getLocationCreateOptionForm()
                                ])
                            ->action(fn(array $data) => $this->sendLocationRequest($data))

                        ),
                ])
        ];
    }

    public function sendLocationRequest(array $data): void
    {
dd($data);
    }

    public function getDestinationEloquentQuery(?int $postcode = null): Builder
    {
        return Destination::query()->where('postcode', $postcode);
    }

    public function getLocationEloquentQuery(?int $postcode = null): Builder
    {
        return Location::query()->where('postcode', $postcode);
    }

    public function getOptions(?string $search = null): array
    {

        return $this->getEloquentQuery()
            ->when($search, fn(Builder $query) => $query->where('name', 'LIKE', "%$search%"))
            ->get()
            ->pluck('name', 'id')
            ->all();
    }

    public function getEloquentQuery(): HasMany
    {
        /**
         * @var User $user
         */
        $user = Filament::auth()->user();

        return $user->guardian->children()
            ->where('status', StudentStatusEnum::ACTIVE);
    }
}
