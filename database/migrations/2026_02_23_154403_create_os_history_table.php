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
        Schema::create('os_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('os_id')->constrained('service_orders')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->string('action_type'); // [Criação, Edição, Aprovação Arte, Início Produção, Finalização Produção, Aprovação Gerência]
            $table->text('notes')->nullable();
            $table->string('approval_password_hash')->nullable();
            $table->timestamp('action_date')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('os_history');
    }
};
