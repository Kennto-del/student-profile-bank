<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('students', function (Blueprint $table) {
        $table->id();
        $table->string('school_number')->unique();
        $table->string('profile_photo')->nullable();

        // Personal Data
        $table->string('last_name');
        $table->string('first_name');
        $table->string('middle_name')->nullable();
        $table->date('birthdate');
        $table->string('gender');
        $table->string('civil_status');
        $table->string('card_number')->nullable();
        $table->string('place_birth');
        $table->text('current_address');
        $table->string('nationality');
        $table->string('religion');
        $table->string('mobile_number');
        $table->string('email');

        // Parents & Guardian Data
        $table->string('father_name')->nullable();
        $table->string('father_occupation')->nullable();
        $table->string('mother_name')->nullable();
        $table->string('mother_occupation')->nullable();
        $table->text('parents_address')->nullable();
        $table->string('parents_tel')->nullable();
        $table->string('guardian_name')->nullable();
        $table->text('guardian_address')->nullable();
        $table->string('guardian_tel')->nullable();

        // Admission
        $table->string('basis_of_admission');
        $table->date('date_of_admission');
        $table->string('encoded_by');
        $table->string('last_updated_by')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
