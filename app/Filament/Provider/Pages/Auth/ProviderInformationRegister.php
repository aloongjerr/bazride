<?php

namespace App\Filament\Provider\Pages\Auth;

use App\Enums\ProviderType;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Concerns;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use LogicException;

class ProviderInformationRegister extends Page implements HasSchemas
{
    use Concerns\CanUseDatabaseTransactions, InteractsWithSchemas;

    protected string $view = 'filament.provider.pages.auth.provider-information-register';
    protected static string $layout = 'filament-panels::components.layout.simple';
    protected static bool $shouldRegisterNavigation = false;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function getUser(): Authenticatable|Model
    {
        $user = Filament::auth()->user();

        if (!$user instanceof Model) {
            throw new LogicException('The authenticated user object must be an Eloquent model to allow the provider page to update it.');
        }

        return $user;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getProviderTypeFormComponent(),
                $this->getBusinessNameFormComponent(),
                $this->getBusinessSsmFormComponent(),
                ...$this->getBusinessAddressFormComponent(),

            ])
            ->columns(2)

            ->statePath('data');
    }

    protected function getProviderTypeFormComponent(): Component
    {
        return Select::make('type')
            ->options(ProviderType::class)
            ->columnSpanFull();
    }

    protected function getBusinessNameFormComponent(): Component
    {
        return TextInput::make('business_name');
    }

    protected function getBusinessSsmFormComponent(): Component
    {
        return TextInput::make('business_ssm');
    }

    protected function getBusinessAddressFormComponent(): array
    {
        return [
            Textarea::make('business_address')
                ->placeholder(fn() => "Address line 1,\nAddress line 2,")
                ->rows(3)
                ->columnSpanFull(),
            TextInput::make('business_address_postcode')
                ->numeric(),
            TextInput::make('business_address_city'),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent()
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make($this->getFormActions())
                    ->alignment(Alignment::Right)
//                    ->fullWidth(false)
                    ->key('form-actions'),
            ]);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save')
                ->submit('save')
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        dd($data);
    }

    public static function canAccess(): bool
    {
        return Filament::auth()->user() !== null;
    }

    public function getMaxContentWidth(): Width
    {
        return Width::ExtraLarge;
    }

    public function getExtraBodyAttributes(): array
    {
        return [
            'class' => 'provider-information-register-page',
        ];
    }
}
