<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('name');
            }
            if (!Schema::hasColumn('projects', 'short_description')) {
                $table->string('short_description')->nullable()->after('slug');
            }
            if (!Schema::hasColumn('projects', 'description')) {
                $table->text('description')->nullable()->after('short_description');
            }
            if (!Schema::hasColumn('projects', 'status')) {
                $table->string('status')->default('draft')->after('description');
            }
            if (!Schema::hasColumn('projects', 'project_date')) {
                $table->date('project_date')->nullable();
            }
            if (!Schema::hasColumn('projects', 'is_featured')) {
                $table->boolean('is_featured')->default(false);
            }
            if (!Schema::hasColumn('projects', 'project_url')) {
                $table->string('project_url')->nullable();
            }
            if (!Schema::hasColumn('projects', 'repository_url')) {
                $table->string('repository_url')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            //
        });
    }
};
