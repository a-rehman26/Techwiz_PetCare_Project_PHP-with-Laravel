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
        Schema::create('adopters', function (Blueprint $table) {
            $table->id();
            $table->integer("petid");
            $table->string("adopter_name");
            $table->string("adopter_email");
            $table->string("adopter_phone");
            $table->text("message");
            $table->string("status")->default("New");
            $table->text("shelter_notes")->default(null);
            $table->timestamp("inquiry_date");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adopters');
    }
};
