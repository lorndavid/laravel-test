<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('groom_name')->nullable(); // ឈ្មោះកូនកម្លោះ
            $table->string('bride_name')->nullable(); // ឈ្មោះកូនក្រមុំ
            $table->string('phone')->nullable();      // លេខទូរស័ព្ទ
            $table->text('address')->nullable();      // អាសយដ្ឋាន (ប្រើ text ព្រោះអាចវែង)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};