<?php

namespace App\Filament\Resources\Beritas\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class BeritaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('kategori')
                    ->required(),
                FileUpload::make('gambar')
                    ->image()
                    ->directory('berita')
                    ->required(),
                Textarea::make('ringkasan')
                    ->required()
                    ->columnSpanFull(),
                RichEditor::make('isi')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('penulis')
                    ->required()
                    ->default('Tim OPANT'),
                Toggle::make('is_published')
                    ->required(),
                DateTimePicker::make('published_at'),
            ]);
    }
}
