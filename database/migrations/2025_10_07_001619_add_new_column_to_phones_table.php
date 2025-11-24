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
            Schema::table('phones', function (Blueprint $table) {
                // Agregar columna barcode como nullable
                $table->string('barcode')->nullable()->after('phone_is_smartphone');

                // Agregar llave foránea hacia categories
                $table->foreignId('fk_category_phone')->nullable()->constrained('categories', 'id')->after('barcode');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('phones', function (Blueprint $table) {
            // Primero eliminar el constraint de la llave foránea
            $table->dropForeign(['fk_category_phone']);

            // Eliminar las columnas agregadas
            $table->dropColumn(['fk_category_phone', 'barcode']);
        });
    }
};
