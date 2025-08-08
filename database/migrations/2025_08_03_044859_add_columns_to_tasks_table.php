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
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('priority')->default('Penting')->after('description'); // enum-like string
            $table->date('due_date')->nullable()->after('priority');
            $table->string('assigned_to')->nullable()->after('due_date');
            $table->boolean('is_completed')->default(false)->after('assigned_to');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['priority', 'due_date', 'assigned_to', 'is_completed']);
        });
    }
};
