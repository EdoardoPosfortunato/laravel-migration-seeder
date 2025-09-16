<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('trains', function (Blueprint $table) {

            $table->string('Azienda', 50);
            $table->string('Stazione_di_Partenza', 50);
            $table->string('Stazione_di_Arrivo', 50);
            $table->timestamp('Orario_di_Partenza')->nullable();
            $table->timestamp('Orario_di_Arrivo')->nullable();
            $table->string('Codice_Treno');
            $table->unsignedBigInteger('Totale_carrozze');
            $table->boolean('In_Orario')->default(true);
            $table->boolean('Cancellato')->default(false);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trains', function (Blueprint $table) {
            $table->dropColumn([
                'Azienda',
                'Stazione_di_Partenza',
                'Stazione_di_Arrivo',
                'Orario_di_Partenza',
                'Orario_di_Arrivo',
                'Codice_Treno',
                'Totale_carrozze',
                'In_Orario',
                'Cancellato',
            ]);
        });
    }

};
