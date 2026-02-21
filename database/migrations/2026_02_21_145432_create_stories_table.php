<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('stories', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('start');
    $table->text('flags'); 
    $table->text('end')->nullable();
    $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('stories');
    }
};
