<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maintenance_requests', function (Blueprint $table) {
            // Drop old columns
            $table->dropColumn(['requester_name', 'room_id', 'priority', 'admin_notes', 'completion_date']);
            
            // Add new column
            $table->unsignedBigInteger('tenant_id')->after('id');
            
            // Change status enum — drop first then re-add
            $table->dropColumn('status');
            $table->enum('status', ['pending', 'in_progress', 'resolved'])->default('pending')->after('request_date');
        });
    }

    public function down(): void
    {
        Schema::table('maintenance_requests', function (Blueprint $table) {
            // Rollback changes if needed
            $table->string('requester_name');
            $table->unsignedBigInteger('room_id')->nullable();
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->text('admin_notes')->nullable();
            $table->date('completion_date')->nullable();
            $table->dropColumn('tenant_id');
            $table->dropColumn('status');
            $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
        });
    }
};
