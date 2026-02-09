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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id('id_notification');
            $table->string('titre_notification');
            $table->longText('message_notification');
            $table->date('date_notification');
            $table->time('heure_notification');
            $table->boolean('est_lue_notification')->default(false);
            $table->date('date_lecutre_notification');
            $table->time('heure_lecture_notification');
            $table->unsignedBigInteger('id_type_notification')->nullable();
            $table->foreign('id_type_notification')->references('id_type_notification')->on('type_notifications');
            $table->unsignedBigInteger('id_client')->nullable();
            $table->foreign('id_client')->references('id_client')->on('clients');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
