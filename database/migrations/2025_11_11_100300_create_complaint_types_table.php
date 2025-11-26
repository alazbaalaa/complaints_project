<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaint_types', function (Blueprint $table) {
            $table->id();
            
            // نوع الشكوى مرتبط بجهة حكومية
            $table->foreignId('government_agency_id')
                ->constrained('government_agencies')
                ->cascadeOnDelete();

            $table->string('name'); // مثل: "نظافة"، "صرف صحي"
            
            //  "أخرى" نسمح بها هنا
            $table->boolean('is_other_option')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaint_types');
    }
};

