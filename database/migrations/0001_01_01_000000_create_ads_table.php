<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tableName = (string) config('moe-ads.table', 'ads');

        if (! Schema::hasTable($tableName)) {
            Schema::create($tableName, function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('client_name')->nullable();
                $table->string('image_url', 2048)->nullable();
                $table->string('link_url', 2048)->nullable();
                $table->string('placement', 64)->nullable()->index();
                $table->string('status', 32)->default('draft')->index();
                $table->decimal('budget', 14, 2)->default(0);
                $table->unsignedBigInteger('impressions')->default(0);
                $table->unsignedBigInteger('clicks')->default(0);
                $table->string('created_by')->nullable()->index();
                $table->timestamp('start_date')->nullable()->index();
                $table->timestamp('end_date')->nullable()->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists((string) config('moe-ads.table', 'ads'));
    }
};
