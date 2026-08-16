<?php

namespace App\Filament\Guardian\Pages\Auth;

use App\Data\Guardian\GuardianData;
use App\Enums\GuardianStatusEnum;
use App\Enums\LegalDocumentEnum;
use App\Filament\Schemas\Components\PostcodeFieldSet;
use App\Models\Guardian;
use App\Models\LegalDocument;
use App\Models\User;
use App\ValueObjects\PendingUser;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns;
use Filament\Pages\Dashboard;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use LogicException;

/**
 * @property Schema $form
 */
class GuardianInformationRegister extends Page implements HasSchemas
{
    use Concerns\CanUseDatabaseTransactions, InteractsWithSchemas;

    protected string $view = 'filament.guardian.pages.auth.guardian-information-register';
    protected static string $layout = 'filament-panels::components.layout.simple';
    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $slug = 'onboarding/pending-guardian-information';

    public ?array $data = [];

    public function mount(): void
    {
        $guardian = $this->getPendingRegistration();
        $this->form->fill($guardian?->toArray());
    }

    public function getPendingRegistration(): Guardian|null
    {
        $user = $this->getUser();

        return Guardian::query()
            ->where('status', GuardianStatusEnum::PENDING_REGISTRATION)
            ->firstWhere('pending_user->email', $user->email);
    }

    public function getUser(): User|Model
    {
        $user = Filament::auth()->user();

        if (!$user instanceof Model) {
            throw new LogicException('The authenticated user object must be an Eloquent model to allow the guardian page to update it.');
        }

        return $user;
    }

    public function getTitle(): string|Htmlable
    {
        return __('pages.guardian_information_register.title');
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('pages.guardian_information_register.subheading');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Text::make(new HtmlString(__('pages.guardian_information_register.form_note')))
                    ->columnSpanFull(),
                $this->getAddressFormComponent(),
                $this->getPhoneFormComponent(),
                $this->getTncAcceptanceComponent(),
            ])
            ->columns(2)
            ->statePath('data');
    }

    protected function getAddressFormComponent(): PostcodeFieldSet
    {
        return PostcodeFieldSet::make()
            ->prependSchema([
                Textarea::make('address')
                    ->label('models.guardians.address')
                    ->translateLabel()
                    ->placeholder(fn() => __('pages.guardian_information_register.form.address_placeholder'))
                    ->rows(3)
                    ->required()
                    ->columnSpanFull(),
            ])
            ->configurePostcodeFieldsUsing(fn(TextInput $postcode_field) => $postcode_field->required())
            ->configureCityFieldsUsing(fn(TextInput $city_field) => $city_field->required())
            ->configureStateFieldsUsing(fn(Select $state_field) => $state_field->required())
            ->label('models.guardians.address')
            ->translateLabel()
            ->columnSpanFull();
    }

    public function getPhoneFormComponent(): TextInput
    {
        return TextInput::make('phone')
            ->label('models.guardians.phone')
            ->translateLabel()
            ->default('+60')
            ->required();
    }

    public function getTncAcceptanceComponent()
    {
        return Text::make(fn() => new HtmlString(__('pages.guardian_information_register.form.tnc_acceptance', [
            'terms_providers_link' => LegalDocumentEnum::TERMS_FOR_USERS->getUrl(),
            'terms_providers_title' => LegalDocumentEnum::TERMS_FOR_USERS->getLabel()
        ])))
            ->columnSpanFull();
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
                    ->fullWidth()
                    ->key('form-actions'),
            ]);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('general.continue')
                ->translateLabel()
                ->submit('save')
        ];
    }

    public function save(): void
    {
        $record = $this->getPendingRegistration();
        $data = $this->form->getState();

        $guardian = $this->wrapInDatabaseTransaction(function () use ($data, $record) {

            $data['tnc_accepted'] = true;
            $data['legal_document_id'] = LegalDocument::query()
                ->firstWhere('name', LegalDocumentEnum::TERMS_FOR_USERS)
                ?->getKey();

            if ($record) {

                $data['pending_user'] = null;
                $data['status'] = GuardianStatusEnum::ACTIVE;
                $data['invited_at'] = $record->invited_at;
                $data['registered_at'] = now();

                $preparedData = GuardianData::prepareForUpdate($data);

                $record->update($preparedData);

                return $record;
            }
            dd($data);
            $preparedData = GuardianData::prepareForCreate($data);

            /** @var User $user */
            $user = filament()->auth()->user();

            return $user->guardian()->create($preparedData);
        });

        Notification::make('saved_guardian_information')
            ->title(fn() => __('pages.guardian_information_register.notification.title'))
            ->body(fn() => __('pages.guardian_information_register.notification.body'))
            ->icon(Heroicon::DocumentCheck)
            ->success()
            ->send();

        $this->redirect(Dashboard::getUrl(panel: filament()->getCurrentPanel()->getId()));
    }
}
