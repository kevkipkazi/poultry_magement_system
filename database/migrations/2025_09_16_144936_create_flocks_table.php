<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('flocks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['broiler', 'layer', 'breeder']);
            $table->integer('initial_count');
            $table->integer('current_count');
            $table->date('arrival_date');
            $table->integer('age_days');
            $table->string('source');
            $table->enum('status', ['active', 'sold', 'culled', 'completed']);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flocks');
    }
};