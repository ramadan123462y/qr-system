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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('full_name');
            $table->string('phone');
            $table->string('university');
            $table->string('major');
            $table->enum('academic_year', ['freshman', 'sophomore', 'junior', 'senior', 'graduate']);
            $table->enum('governorate', [
                'cairo', 'giza', 'alexandria', 'port_said', 'suez', 'ismailia',
                'damietta', 'dakahlia', 'sharqia', 'qalyubia', 'kafr_el_sheikh',
                'gharbia', 'monufia', 'beheira', 'fayoum', 'beni_suef', 'minya',
                'asyut', 'sohag', 'qena', 'luxor', 'aswan', 'red_sea', 'new_valley',
                'matrouh', 'north_sinai', 'south_sinai'
            ]);
            $table->enum('subscription_type', ['daypass', 'full', 'premium', 'elite', 'mock']);
            $table->string('payment_screenshot');
            $table->text('comment')->nullable();
            $table->enum('status', ['pending', 'registered'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
