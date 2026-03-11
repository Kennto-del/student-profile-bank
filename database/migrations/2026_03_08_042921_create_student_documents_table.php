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
    Schema::create('student_documents', function (Blueprint $table) {
        $table->id();
        // This links the document to the specific student
        $table->foreignId('student_id')->constrained()->onDelete('cascade');

        $table->string('document_name'); // e.g., "Birth Certificate"
        $table->string('file_path');    // Path to the image file
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_documents');
    }
};
