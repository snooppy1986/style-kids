<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use App\Imports\CategoriesImport;
use App\Imports\ProductsImport;
use App\Jobs\ImportProducts;
use App\Models\Product;
use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Log;
use Konnco\FilamentImport\Actions\ImportAction;
use Konnco\FilamentImport\Actions\ImportField;
use Maatwebsite\Excel\Facades\Excel;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Actions\Action::make('ImportProducts')
                ->label('Импорт продуктов')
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
                        ])
                ])
                ->action(function (array $data){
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
                        ->title('Импорт товаров запущен.')
                        ->success()
                        ->send();

                    Excel::queueImport(new ProductsImport, $path, null, \Maatwebsite\Excel\Excel::XLSX);
                })


        ];
    }
}
