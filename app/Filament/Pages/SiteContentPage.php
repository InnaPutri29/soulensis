<?php

namespace App\Filament\Pages;

use App\Models\SiteContent;
use App\Support\SiteContentSections;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use UnitEnum;

/**
 * "Teks Website": edit storefront copy (ID + EN) and the marquee phrases. Empty fields fall back to the
 * built-in text from lang/*.json, which is shown as the placeholder.
 */
class SiteContentPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Konten Situs';

    protected static ?string $navigationLabel = 'Teks Website';

    protected static ?string $title = 'Teks Website';

    protected static ?string $slug = 'site-content';

    protected static ?int $navigationSort = 10;

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(): void
    {
        $saved = SiteContent::allCached();
        $values = [];

        foreach (SiteContentSections::sections() as $keys) {
            foreach ($keys as $key) {
                $values[SiteContentSections::field($key)] = [
                    'id' => $saved[$key]['id'] ?? null,
                    'en' => $saved[$key]['en'] ?? null,
                ];
            }
        }

        $marquee = json_decode($saved[SiteContent::MARQUEE_KEY]['id'] ?? '', true);
        if (! is_array($marquee) || $marquee === []) {
            $id = SiteContentSections::defaults('id');
            $en = SiteContentSections::defaults('en');
            $marquee = [];
            for ($n = 1; isset($id["marquee.{$n}"]); $n++) {
                $marquee[] = ['id' => $id["marquee.{$n}"], 'en' => $en["marquee.{$n}"] ?? null];
            }
        }

        $this->form->fill(['values' => $values, 'marquee' => $marquee]);
    }

    public function form(Schema $schema): Schema
    {
        $idDefaults = SiteContentSections::defaults('id');
        $enDefaults = SiteContentSections::defaults('en');

        $tabs = [
            Tab::make('Marquee')->schema([
                Repeater::make('marquee')
                    ->hiddenLabel()
                    ->schema([
                        TextInput::make('id')->label('Indonesia')->required()->maxLength(60),
                        TextInput::make('en')->label('English (opsional)')->maxLength(60),
                    ])
                    ->columns(2)
                    ->reorderable()
                    ->addActionLabel('Tambah frasa')
                    ->minItems(1)
                    ->defaultItems(0),
            ]),
        ];

        foreach (SiteContentSections::sections() as $tab => $keys) {
            $tabs[] = Tab::make($tab)->schema(array_map(
                fn (string $key) => Fieldset::make(SiteContentSections::label($key))
                    ->columns(2)
                    ->schema([
                        Textarea::make('values.'.SiteContentSections::field($key).'.id')
                            ->label('Indonesia')
                            ->placeholder($idDefaults[$key] ?? '')
                            ->rows(2)
                            ->autosize(),
                        Textarea::make('values.'.SiteContentSections::field($key).'.en')
                            ->label('English')
                            ->placeholder($enDefaults[$key] ?? '')
                            ->rows(2)
                            ->autosize(),
                    ]),
                $keys,
            ));
        }

        return $schema
            ->components([
                Tabs::make('content')->tabs($tabs)->persistTabInQueryString(),
            ])
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Simpan Perubahan')->submit('save'),
                    ])->sticky(),
                ]),
        ]);
    }

    public function getSubheading(): ?string
    {
        return 'Kosongkan kolom untuk memakai teks bawaan (terlihat samar di dalam kolom).';
    }

    public function save(): void
    {
        $state = $this->form->getState();

        DB::transaction(function () use ($state) {
            foreach (SiteContentSections::sections() as $keys) {
                foreach ($keys as $key) {
                    $value = $state['values'][SiteContentSections::field($key)] ?? [];
                    $id = filled($value['id'] ?? null) ? trim($value['id']) : null;
                    $en = filled($value['en'] ?? null) ? trim($value['en']) : null;

                    if ($id === null && $en === null) {
                        SiteContent::whereKey($key)->delete();

                        continue;
                    }

                    SiteContent::updateOrCreate(['key' => $key], ['value_id' => $id, 'value_en' => $en]);
                }
            }

            $marquee = collect($state['marquee'] ?? [])
                ->map(fn (array $item) => ['id' => trim($item['id'] ?? ''), 'en' => filled($item['en'] ?? null) ? trim($item['en']) : null])
                ->filter(fn (array $item) => $item['id'] !== '')
                ->values()
                ->all();

            SiteContent::updateOrCreate(['key' => SiteContent::MARQUEE_KEY], ['value_id' => json_encode($marquee), 'value_en' => null]);
        });

        SiteContent::flushCache();

        Notification::make()->title('Teks website disimpan')->success()->send();
    }
}
