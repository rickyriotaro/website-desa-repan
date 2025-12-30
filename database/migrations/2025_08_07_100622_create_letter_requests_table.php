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
        Schema::create('letter_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique();
            $table->enum('letter_type', ['domisili', 'usaha', 'keterangan', 'pengantar', 'lainnya']);
            $table->string('applicant_name');
            $table->string('applicant_nik');
            $table->string('applicant_phone');
            $table->text('applicant_address');
            $table->text('purpose');
            $table->text('additional_data')->nullable(); // JSON untuk data tambahan sesuai jenis surat
            $table->enum('status', ['pending', 'processing', 'ready', 'completed', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->string('generated_file')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('letter_requests');
    }
};
