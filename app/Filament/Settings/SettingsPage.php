<?php

declare(strict_types=1);

namespace App\Filament\Settings;

use App\Models\Config;
use App\Support\AdminSettings;
use App\Support\AdminUpload;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use UnitEnum;

/** @property-read \Filament\Schemas\Schema $form */
abstract class SettingsPage extends Page
{
    /** @var array<string, mixed>|null */
    public ?array $data = [];
    protected static string $settingsGroup;

    protected static string|UnitEnum|null $navigationGroup = 'admin.website_settings';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected string $view = 'filament.settings';

    public function getTitle(): string
    {
        return translate(static::$title ?? 'admin.website_settings');
    }

    public static function getNavigationLabel(): string
    {
        return translate(static::$title ?? 'admin.website_settings');
    }

    public static function getNavigationGroup(): ?string
    {
        return is_string(static::$navigationGroup) ? translate(static::$navigationGroup) : null;
    }

    public function mount(): void
    {
        $values = Config::whereIn('name', array_column(AdminSettings::GROUPS[static::$settingsGroup], 0))->get()->keyBy('name');
        $data   = [];

        foreach (AdminSettings::GROUPS[static::$settingsGroup] as $field) {
            $data[AdminSettings::key($field[0])] = $values->get($field[0])->value ?? config($field[0], '');
        }

        $this->form->fill($data);
    }

    public function form(Schema $schema): Schema
    {
        $fields = [];

        foreach (AdminSettings::GROUPS[static::$settingsGroup] as $definition) {
            [$name, $label] = $definition;
            $key            = AdminSettings::key($name);
            $type           = $definition[2] ?? 'text';
            $options        = array_map(fn (string $option): string => translate($option), $definition[3] ?? []);

            $field = match ($type) {
                'textarea' => Textarea::make($key)->rows(4)->columnSpanFull(),
                'bool'     => Radio::make($key)->options(['true' => translate('admin.yes'), 'false' => translate('admin.no')])->inline()->required(),
                'radio'    => Radio::make($key)->options($options)->inline(),
                'select'   => Select::make($key)->options($options)->native(false),
                'checkbox' => CheckboxList::make($key)->options($options)->required()->minItems(1),
                default    => TextInput::make($key)->maxLength(255),
            };

            if ($type === 'secret') {
                $field->password()->revealable();
            } elseif ($type === 'email') {
                $field->email();
            } elseif ($type === 'port') {
                $field->integer()->minValue(1)->maxValue(65535);
            } elseif ($type === 'integer') {
                $field->integer()->minValue(0);
            } elseif ($type === 'timezone') {
                $field->required()->rules(['timezone:all_with_bc']);
            } elseif ($type === 'image') {
                $field->helperText(translate('admin.qr_code_help'))->suffixAction(
                    Action::make('uploadQrCode')->label(translate('admin.upload_qr_code'))->icon('heroicon-o-arrow-up-tray')
                        ->schema([
                            FileUpload::make('image')->label(translate('admin.qr_code'))->image()->acceptedFileTypes(['image/jpeg', 'image/png'])
                                ->maxSize(2048)->storeFiles(false)->required(),
                        ])
                        ->action(function (array $data, Set $set) use ($key): void {
                            $set($key, AdminUpload::store($data['image'], 'images'));
                        })
                );
            }

            $fields[] = $field->label(translate($label));
        }

        return $schema->components($fields)->columns(2)->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        DB::transaction(function () use ($data): void {
            foreach (AdminSettings::GROUPS[static::$settingsGroup] as $field) {
                $name    = $field[0];
                $value   = $data[AdminSettings::key($name)] ?? '';
                $setting = Config::firstOrNew(['name' => $name]);

                // ComposerServiceProvider loads settings with IDs greater than 100.
                if (!$setting->exists) {
                    $lastId      = Config::withTrashed()->max('id');
                    $setting->id = max(100, is_numeric($lastId) ? (int) $lastId : 100) + 1;
                }

                if (is_int($value) || is_float($value)) {
                    $value = (string) $value;
                }

                if (!is_string($value) && !is_array($value)) {
                    throw ValidationException::withMessages(['data.' . AdminSettings::key($name) => translate('admin.invalid_setting_value_format')]);
                }

                $setting->value = $value;
                $setting->save();
            }
        });

        Artisan::call('config:clear');
        Notification::make()->title(translate('admin.settings_saved'))->success()->send();

        $locale = $data['app_locale'] ?? null;

        if (is_string($locale) && $locale !== app()->getLocale()) {
            $this->redirect(static::getUrl());
        }
    }
}
