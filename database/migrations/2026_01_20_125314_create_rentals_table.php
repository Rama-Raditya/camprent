<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('equipment_id')
                ->constrained('equipments')
                ->onDelete('cascade');

            $table->date('start_date');
            $table->date('end_date');
            $table->date('return_date')->nullable();
            $table->integer('quantity');
            $table->decimal('total_price', 10, 2);
            $table->decimal('security_deposit', 10, 2);
            $table->decimal('fine', 10, 2)->default(0);
            $table->enum('status', [
                'pending',
                'paid',
                'ready_for_pickup',
                'on_rent',
                'returned',
                'completed',
                'cancelled'
            ])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
