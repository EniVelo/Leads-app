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
        Schema::table('customers', function (Blueprint $table) {
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('organization_name')->nullable();
            $table->string('industry')->nullable();
            $table->text('notes')->nullable();
# $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
         #   $table->dropForeign(['owner_id']);
            $table->dropColumn([
                'city',
                'state',
                'country',
                'organization_name',
                'industry',
                'notes',
          #      'owner_id'
            ]);
        });
    }
};
