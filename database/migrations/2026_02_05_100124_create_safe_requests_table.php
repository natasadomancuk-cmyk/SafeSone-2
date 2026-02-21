<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
   
{
    Schema::create('safe_requests', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->integer('age');
        $table->string('contact');
        $table->string('type'); 
        $table->text('description')->nullable();
        $table->timestamps(); 
    });
}
   
    public function down(): void
    {
        Schema::dropIfExists('safe_requests');
        
    }
};
