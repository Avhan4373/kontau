<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSettings extends Page
{
    protected string $view = 'filament.pages.manage-settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?string $title = 'Pengaturan Situs';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->loadSettings());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Beranda / Hero')
                    ->schema([
                        FileUpload::make('hero_image')
                            ->label('Gambar hero')
                            ->image()
                            ->disk('public')
                            ->directory('site'),
                        TextInput::make('hero_eyebrow')->label('Eyebrow'),
                        TextInput::make('hero_title')->label('Judul')->maxLength(255),
                        Textarea::make('hero_sub')->label('Subjudul')->rows(2),
                        TextInput::make('hero_button_label')->label('Label tombol'),
                        TextInput::make('hero_button_url')->label('URL tombol'),
                    ])
                    ->columns(2),
                Section::make('Katalog (beranda)')
                    ->schema([
                        TextInput::make('catalog_title')->label('Judul'),
                        TextInput::make('catalog_sub')->label('Subjudul'),
                        TextInput::make('catalog_button_label')->label('Label tombol katalog'),
                    ])
                    ->columns(2),
                Section::make('Ajakan kirim naskah')
                    ->schema([
                        TextInput::make('cta_eyebrow')->label('Eyebrow'),
                        TextInput::make('cta_title')->label('Judul'),
                        Textarea::make('cta_sub')->label('Subjudul')->rows(2),
                        TextInput::make('cta_button_label')->label('Label tombol'),
                        TextInput::make('cta_button_url')->label('URL tombol'),
                    ])
                    ->columns(2),
                Section::make('Kontak')
                    ->schema([
                        TextInput::make('contact_intro')->label('Intro'),
                        TextInput::make('contact_email')->label('Email')->email(),
                        TextInput::make('contact_whatsapp')->label('WhatsApp'),
                        TextInput::make('contact_address')->label('Alamat'),
                    ])
                    ->columns(2),
                Section::make('Jurnal & Meta')
                    ->schema([
                        FileUpload::make('site_logo')
                            ->label('Logo (header)')
                            ->image()
                            ->disk('public')
                            ->directory('site'),
                        TextInput::make('journal_url')->label('URL jurnal OJS')->url()
                            ->helperText('Kosongkan bila belum ada.'),
                        TextInput::make('site_url')->label('URL situs')->url(),
                        TextInput::make('site_title')->label('Judul situs'),
                        Textarea::make('site_description')->label('Deskripsi situs')->rows(2),
                        FileUpload::make('og_image')
                            ->label('Gambar OG')
                            ->image()
                            ->disk('public')
                            ->directory('site'),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        foreach ($this->form->getState() as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Notification::make()->title('Pengaturan disimpan')->success()->send();
    }

    /**
     * @return array<string, mixed>
     */
    private function loadSettings(): array
    {
        return Setting::query()->pluck('value', 'key')->all();
    }
}