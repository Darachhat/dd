<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
            Schema::create('contact_requests', function (Blueprint $table) {
                $table->id();
                $table->string('email');
                $table->string('name');
                $table->string('phone')->nullable();
                $table->enum('category', ['Design', 'Video', 'Website']);
                $table->text('message');
                $table->enum('status', ['Not yet', 'Done'])->default('Not yet');
                $table->timestamps();
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_requests');
    }
};
