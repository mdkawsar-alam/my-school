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
        Schema::create('events', function (Blueprint $table) {
             $table->id();
            $table->string('title');              // Event title
            $table->text('description')->nullable(); // Event description
            $table->date('start_date');           // Event start date
            $table->date('end_date')->nullable(); // Event end date
            $table->enum('type', ['event', 'holiday', 'notice'])->default('event');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade'); // Who created
            $table->foreignId('class_id')->nullable()->constrained('classes')->onDelete('cascade'); // Optional class-wise event
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
