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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();

            // Info baze per leads
            $table->string('salutation')->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->enum('gender', ['male', 'female', 'other', 'prefer_not_to_say'])->nullable();
            $table->string('job_title')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('country')->nullable();

            // Info per organizaten
            $table->string('organization_name')->nullable();
            $table->integer('no_of_employees')->nullable();
            $table->string('market_segment')->nullable();
            $table->string('industry')->nullable();
            $table->string('territory')->nullable();

            // Detaje te leads & kerkesave
            $table->string('lead_type')->nullable();
            $table->string('request_type')->nullable();
            $table->string('source')->nullable();
            $table->enum('status', ['new', 'contacted', 'qualified', 'lost'])->default('new');
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->unsignedBigInteger('owner_id')->nullable();

            $table->text('notes')->nullable();

            // Opsionale per avanc
            $table->integer('lead_score')->nullable();
            $table->dateTime('follow_up_date')->nullable();
            $table->string('tags')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
