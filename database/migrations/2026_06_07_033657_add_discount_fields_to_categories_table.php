<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->decimal('discount_value', 10, 2)->nullable()->after('status');
            $table->enum('discount_type', ['percentage', 'fixed'])->nullable()->after('discount_value');
            $table->boolean('is_discount_active')->default(0)->after('discount_type');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['discount_value', 'discount_type', 'is_discount_active']);
        });
    }
};