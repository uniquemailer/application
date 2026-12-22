<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use BackedEnum;

class GenerateApiKey extends Page
{
    protected static  string | BackedEnum | null $navigationIcon = 'heroicon-o-key';

    protected static ?int $navigationSort = 14;

    protected  string $view = 'filament.pages.generate-api-key';

    public string $key;

    public bool $hasGeneratedKey = false;

    public function mount()
    {
        $this->key = '**********************************';
        $this->hasGeneratedKey = false;
    }

    public function generateApiKey()
    {
        $user = Auth::user();
        $created_token = $user->createToken('api-client', ['send']);
        $this->key = $created_token->plainTextToken;
        $this->hasGeneratedKey = true;
    }
}
