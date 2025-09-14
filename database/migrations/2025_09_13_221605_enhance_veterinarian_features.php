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
        // Create medical_records table for pet medical history
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pet_id');
            $table->unsignedBigInteger('vet_id');
            $table->unsignedBigInteger('appointment_id')->nullable();
            $table->date('visit_date');
            $table->text('symptoms')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('treatment_plan')->nullable();
            $table->text('prescriptions')->nullable();
            $table->text('lab_results')->nullable();
            $table->text('follow_up_notes')->nullable();
            $table->decimal('weight', 5, 2)->nullable();
            $table->decimal('temperature', 4, 1)->nullable();
            $table->string('heart_rate')->nullable();
            $table->string('blood_pressure')->nullable();
            $table->json('vital_signs')->nullable();
            $table->string('status')->default('active'); // active, archived
            $table->timestamps();

            $table->foreign('pet_id')->references('id')->on('pets')->onDelete('cascade');
            $table->foreign('vet_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('appointment_id')->references('id')->on('appointments')->onDelete('set null');
        });

        // Create treatment_logs table for detailed treatment tracking
        Schema::create('treatment_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('medical_record_id');
            $table->unsignedBigInteger('vet_id');
            $table->string('treatment_type'); // medication, procedure, follow_up, etc.
            $table->text('description');
            $table->text('instructions')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('dosage')->nullable();
            $table->string('frequency')->nullable();
            $table->boolean('is_completed')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('medical_record_id')->references('id')->on('medical_records')->onDelete('cascade');
            $table->foreign('vet_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Add new columns to appointments table (only if they don't exist)
        if (!Schema::hasColumn('appointments', 'vet_notes')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->text('vet_notes')->nullable();
            });
        }
        
        if (!Schema::hasColumn('appointments', 'confirmed_at')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->datetime('confirmed_at')->nullable();
            });
        }
        
        if (!Schema::hasColumn('appointments', 'completed_at')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->datetime('completed_at')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop new tables
        Schema::dropIfExists('treatment_logs');
        Schema::dropIfExists('medical_records');
        
        // Remove added columns from appointments table
        if (Schema::hasColumn('appointments', 'vet_notes')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->dropColumn('vet_notes');
            });
        }
        
        if (Schema::hasColumn('appointments', 'confirmed_at')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->dropColumn('confirmed_at');
            });
        }
        
        if (Schema::hasColumn('appointments', 'completed_at')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->dropColumn('completed_at');
            });
        }
    }
};
