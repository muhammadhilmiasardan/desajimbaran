<?php

namespace App\Filament\Resources\DocumentResource\Pages;

use App\Filament\Resources\DocumentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

class EditDocument extends EditRecord
{
    protected static string $resource = DocumentResource::class;
    protected function getHeaderActions(): array { return [Actions\DeleteAction::make()]; }
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (!empty($data['file_path'])) {
            try {
                $data['file_size'] = Storage::size($data['file_path']) ?? 0;
            } catch (\Exception $e) {
                $data['file_size'] = $this->record->file_size ?? 0;
            }
        }
        return $data;
    }
}
