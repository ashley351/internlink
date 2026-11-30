<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organisation_directories', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        $now = now();
        $organisations = [
            'ApexDemo',
            'Airtel Uganda',
            'Bank of Uganda',
            'Centenary Bank',
            'dfcu Bank',
            'Equity Bank Uganda',
            'MTN Uganda',
            'National Social Security Fund',
            'Pearl Bank',
            'Stanbic Bank Uganda',
            'Uganda Communications Commission',
            'Uganda Electricity Distribution Company',
            'Uganda National Roads Authority',
            'Uganda Revenue Authority',
            'Uganda Airlines',
            'Uganda Development Bank',
            'National Water and Sewerage Corporation',
        ];

        DB::table('organisation_directories')->insert(array_map(fn (string $name): array => [
            'name' => $name,
            'created_at' => $now,
            'updated_at' => $now,
        ], $organisations));
    }

    public function down(): void
    {
        Schema::dropIfExists('organisation_directories');
    }
};
