<?php

namespace App\Filament\Resources\CategoryResource\Pages;

use App\Filament\Resources\CategoryResource;
use App\Imports\CategoriesImport;
use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Maatwebsite\Excel\Facades\Excel;

class ListCategories extends ListRecords
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Actions\Action::make('ImportCategories')
                ->label('Импорт категорий')
                ->color('danger')
                ->form([
                    FileUpload::make('attachment')
                        ->label('Файл')
                        ->disk('public')
                        ->directory('tmp')
                        ->required()
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel',
                        ]),
                ])
                ->action(function (array $data) {
                    $attachment = $data['attachment'] ?? null;
                    if (is_array($attachment)) {
                        $attachment = reset($attachment) ?: null;
                    }

                    $path = filled($attachment) ? public_path('storage/'.$attachment) : null;

                    if (! $path || ! is_file($path)) {
                        Notification::make()
                            ->title('Файл импорта не найден.')
                            ->danger()
                            ->send();

                        return;
                    }

                    Notification::make()
                        ->title('Импорт категорий запущен.')
                        ->success()
                        ->send();

                    Excel::queueImport(new CategoriesImport, $path, null, \Maatwebsite\Excel\Excel::XLSX);
                }),
        ];
    }
}
