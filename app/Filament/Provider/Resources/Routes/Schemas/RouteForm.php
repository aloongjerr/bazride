<?php

namespace App\Filament\Provider\Resources\Routes\Schemas;

use App\Data\Location\LocationData;
use App\Models\Destination;
use App\Models\Location;
use App\Rules\UniqueRoute;
use App\Traits\Location\HasLocationForm;
use App\Traits\Route\HasRouteForm;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class RouteForm
{
    use HasRouteForm, HasLocationForm;

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('models.routes.form.section.route_information'))
                    ->schema([
                        Select::make('location_id')
                            ->label(__('models.routes.location_id'))
                            ->options(Location::query()
                                ->limit(50)
                                ->get()
                                ->pluck('option_label', 'id')
                                ->all()
                            )
                            ->searchable()
                            ->preload()
                            ->getSearchResultsUsing(fn(string $search): array => Location::query()
                                ->whereAny([
                                    'name',
                                    'postcode',
                                    'city'
                                ], 'LIKE', "%{$search}%")
                                ->limit(50)
                                ->get()
                                ->pluck('option_label', 'id')
                                ->all()
                            )
                            ->createOptionForm(static::getLocationCreateOptionForm())
                            ->createOptionUsing(fn(array $data) => static::createLocationOptionUsing($data))
                            ->selectablePlaceholder(false)
                            ->allowHtml()
                            ->required(),
                        Select::make('destination_id')
                            ->label(__('models.routes.destination_id'))
                            ->relationship('destination', 'name')
                            ->getOptionLabelFromRecordUsing(fn(Destination $record) => $record->option_label)
                            ->searchable(['name', 'postcode'])
                            ->preload()
                            ->selectablePlaceholder(false)
                            ->allowHtml()
                            ->required()
                            ->rules([new UniqueRoute()]),
                        Textarea::make('remarks')
                            ->label(__('models.routes.remarks'))
                            ->placeholder(__('models.routes.form.placeholder.remarks'))
                            ->beforeLabel('(optional)')

                    ]),
                Section::make(__('models.routes.form.section.fee_structure'))
                    ->schema([
                        static::configureFeeComponent(TextInput::make('one_way_fee_amount'), __('models.routes.one_way_fee_amount'))
                            ->beforeLabel('(optional)')
                            ->belowContent(fn() => __('models.routes.form.below_content.one_way_fee_amount')),
                        static::configureFeeComponent(TextInput::make('round_trip_fee_amount'), __('models.routes.round_trip_fee_amount'))
                            ->required(),
                        Toggle::make('is_negotiable')
                            ->label('models.routes.form.is_negotiable')
                            ->translateLabel()
                            ->default(false)
                            ->onColor('success')
                            ->offColor('danger')
                            ->live()
                            ->columnSpanFull(),
                        Textarea::make('negotiation_notes')
                            ->label('models.routes.negotiation_notes')
                            ->translateLabel()
                            ->placeholder(fn() => __('models.routes.form.placeholder.negotiation_notes'))
                            ->rows(3)
                            ->columnSpanFull()
                            ->visible(fn(Get $get) => $get('is_negotiable') === true)
                    ])
                    ->columns(2)
                    ->columnSpan(2)
            ])
            ->columns(3);
    }

    public static function createLocationOptionUsing(array $data): int
    {
        $location = Location::query()->create(LocationData::prepareForCreate($data));

        return $location->getKey();
    }

}
