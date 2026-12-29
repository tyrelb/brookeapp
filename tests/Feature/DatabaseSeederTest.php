<?php

use App\Models\Client;
use App\Models\WalletTransaction;
use Database\Seeders\DatabaseSeeder;

it('seeds the demo data on any day of the month', function (string $today) {
    $this->travelTo($today);

    $this->seed(DatabaseSeeder::class);

    expect(Client::query()->withoutGlobalScopes()->count())->toBeGreaterThan(0)
        ->and(WalletTransaction::query()->withoutGlobalScopes()->count())->toBeGreaterThan(0);
})->with(['2026-01-01 08:00', '2026-03-31 23:00', '2026-12-28 12:00']);
