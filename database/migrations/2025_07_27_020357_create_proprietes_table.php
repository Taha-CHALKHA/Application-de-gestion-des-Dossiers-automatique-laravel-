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
        Schema::create('proprietes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('demande_id'); // Lien vers la demande
            $table->integer('numero_parcelle'); // رقم البقعة
            $table->string('type_propriete'); // الطبيعة العقارية
            $table->string('nom_proprietaire'); // اسم الملاك او المفترض انه الملاك
            $table->string('adresse_proprietaire'); // عنوان الملاك
            $table->decimal('superficie_hectare', 8, 2)->default(0); // المساحة - هكتار
            $table->decimal('superficie_are', 8, 2)->default(0); // المساحة - آر
            $table->decimal('superficie_centiare', 8, 2)->default(0); // المساحة - سنتيار
            $table->text('notes')->nullable(); // الملاحظات
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proprietes');
    }
};
