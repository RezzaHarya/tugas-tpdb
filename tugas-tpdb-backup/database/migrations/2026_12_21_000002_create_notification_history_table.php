<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notification_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_akun');
            $table->string('event_key', 160);
            $table->string('title');
            $table->string('message');
            $table->string('kind', 30);
            $table->unsignedInteger('id_pesanan')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->foreign('id_akun')->references('id_akun')->on('akun')->cascadeOnDelete();
            $table->unique(['id_akun', 'event_key']);
            $table->index(['id_akun', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_history');
    }
};
