<?php

namespace App\Filament\Schemas\Components;

use App\Enums\MalaysiaStateEnum;
use Closure;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Facades\Http;

class PostcodeFieldSet extends FusedGroup
{
    protected string $postcode_name = 'postcode';
    protected string $city_name = 'city';
    protected string $state_name = 'state';

    protected TextInput $postcode_field;
    protected TextInput $city_field;
    protected Select $state_field;

    protected array $prepend_schema = [];
    protected array $append_schema = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->postcode_field = $this->postcodeField();
        $this->city_field = $this->cityField();
        $this->state_field = $this->stateField();

        $this->label(fn() => __('components.postcode_field_set.label'));
        $this->columns(2);

        $this->schema($this->getSchema());
    }

    protected function getSchema(): array
    {
        return [
            ...$this->prepend_schema,
            $this->postcode_field,
            $this->city_field,
            $this->state_field,
            ...$this->append_schema
        ];
    }

    public function appendSchema(array | Closure $fields): static
    {
        $append_components  = $this->evaluate($fields);

        $this->append_schema = $append_components;
        $this->schema($this->getSchema());

        return $this;
    }

    public function prependSchema(array | Closure $fields): static
    {
        $prepend_components = $this->evaluate($fields);

        $this->prepend_schema = $prepend_components;
        $this->schema($this->getSchema());

        return $this;
    }

    public function configurePostcodeFieldsUsing(?Closure $callback): static
    {
        $this->postcode_field = $this->evaluate($callback);
        return $this;
    }

    public function configureCityFieldsUsing(?Closure $callback): static
    {
        $this->city_field = $this->evaluate($callback);
        return $this;
    }

    public function configureStateFieldsUsing(?Closure $callback): static
    {
        $this->state_field = $this->evaluate($callback);
        return $this;
    }

    protected function handlePostcodeStateUpdate(Set $set, ?string $state): void
    {
        $response = collect(Http::get(route('bazride.api.postcode', ['postcode' => $state]))->json());

        if ($response->count() > 0) {
            $set('city', $response->get('city'));
            $set('state', $response->get('state'));
        } else {
            $set('city', '');
            $set('state', '');
        }
    }

    protected function postcodeField(): TextInput
    {
        return TextInput::make($this->postcode_name)
            ->label(fn() => __('components.postcode_field_set.postcode.label'))
            ->placeholder(fn() => __('components.postcode_field_set.postcode.label'))
            ->numeric()
            ->length(5)
            ->live(true)
            ->afterStateUpdated(fn(Set $set, ?string $state) => $this->handlePostcodeStateUpdate($set, $state));
    }

    protected function cityField(): TextInput
    {
        return TextInput::make($this->city_name)
            ->label(fn() => __('components.postcode_field_set.city.label'))
            ->placeholder(__('components.postcode_field_set.city.label'))
            ->autocapitalize('words');
    }

    protected function stateField(): Select
    {
        return Select::make($this->state_name)
            ->label(fn() => 'components.postcode_field_set.state.label')
            ->options(MalaysiaStateEnum::class)
            ->placeholder(__('components.postcode_field_set.state.label'))
            ->searchable()
            ->columnSpanFull();
    }

    public function markAsRequired(bool | Closure | null $condition = true): static
    {
        $this->isMarkedAsRequired = $this->evaluate($condition);

        $this->postcode_field->required($this->isMarkedAsRequired());
        $this->city_field->required($this->isMarkedAsRequired());
        $this->state_field->required($this->isMarkedAsRequired());

        return $this;
    }

    protected function resolveDefaultClosureDependencyForEvaluationByName(string $parameterName): array
    {
        return match ($parameterName) {
            'postcode_field' => [$this->postcode_field],
            'city_field' => [$this->city_field],
            'state_field' => [$this->state_field],
            default => parent::resolveDefaultClosureDependencyForEvaluationByName($parameterName),
        };
    }

    protected function resolveDefaultClosureDependencyForEvaluationByType(string $parameterType): array
    {
        return match ($parameterType) {
            TextInput::class => [$this->postcode_field, $this->city_field],
            Select::class => [$this->state_field],
            default => parent::resolveDefaultClosureDependencyForEvaluationByType($parameterType),
        };
    }
}
