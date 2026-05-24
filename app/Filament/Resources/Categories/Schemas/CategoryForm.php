<?php
namespace App\Filament\Resources\Categories\Schemas;
use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make()->tabs([
                    Tab::make('English')->schema([
                        TextInput::make('name_en')->label('Name')
                            ->required()
                            ->live(debounce: 500)
                            ->afterStateUpdated(fn ($state, callable $set) =>
                                $set('slug', str($state)->slug())
                            ),
                        Textarea::make('description_en')->label('Description')
                            ->rows(3),
                    ]),
                    Tab::make('Arabic')->schema([
                        TextInput::make('name_ar')->label('Name'),
                        Textarea::make('description_ar')->label('Description')
                            ->rows(3),
                    ]),
                ]),

               Section::make('')->schema([
                    TextInput::make('slug')
                        ->required()
                        ->unique(ignoreRecord: true),
                    Select::make('parent_id')
                        ->label('Parent Category')
                        ->options(Category::pluck('name_en', 'id'))
                        ->searchable()
                        ->preload(),
                    FileUpload::make('icon')
                        ->image()
                        ->imageEditor()
                        ->directory('category-icons'),
                    Toggle::make('is_active')
                        ->label('Active')
                        ->default(true),
                ]),
            ]);
    }
}