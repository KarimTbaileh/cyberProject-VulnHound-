<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vulnerabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scan_id')->constrained('scans')->cascadeOnDelete();
            $table->string('vulnerability_type');
            $table->enum('severity', ['critical', 'high', 'medium', 'low', 'info'])->default('info');
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('location')->nullable();
            $table->text('payload')->nullable();
            $table->text('remediation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vulnerabilities');
    }
};
