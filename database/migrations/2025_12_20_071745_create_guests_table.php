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
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // ឈ្មោះភ្ញៀវ
            $table->string('address')->nullable(); // <--- បន្ថែមបន្ទាត់នេះ (បន្ទាប់ពីឈ្មោះ)
            $table->string('phone')->nullable(); // លេខទូរស័ព្ទ
            $table->decimal('amount_riel', 15, 2)->default(0); // ប្រាក់រៀល
            $table->decimal('amount_usd', 10, 2)->default(0); // ប្រាក់ដុល្លារ
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};