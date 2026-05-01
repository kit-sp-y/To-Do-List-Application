<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // First, change the column to string to remove enum constraints
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('status')->default('todo')->change();
        });

        // Migrate existing data to the new terminology
        DB::table('tasks')->where('status', 'doing')->update(['status' => 'in_progress']);
        DB::table('tasks')->where('status', 'done')->update(['status' => 'complete']);
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->enum('status', ['todo', 'doing', 'done'])->default('todo')->change();
        });
    }
};
