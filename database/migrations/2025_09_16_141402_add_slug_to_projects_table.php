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
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });
        // Backfill slugs for existing projects
        \App\Models\Project::query()->each(function($p){
            $base = \Illuminate\Support\Str::slug($p->name);
            $slug = $base;
            $i = 1;
            while(\App\Models\Project::where('slug', $slug)->where('id', '!=', $p->id)->exists()){
                $slug = $base.'-'.(++$i);
            }
            $p->slug = $slug ?: ('project-'.$p->id);
            $p->saveQuietly();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
