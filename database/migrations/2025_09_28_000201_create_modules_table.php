<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('parent_id')->nullable();
            $table->string('name');
            $table->string('display_name');
            $table->tinyInteger('create')->default(0);
            $table->tinyInteger('read')->default(1);
            $table->tinyInteger('update')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
