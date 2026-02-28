<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tenants
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['active', 'closed'])->default('active');
            $table->timestamps();
        });

        // Units
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('unit_number');
            $table->string('building')->nullable();
            $table->integer('floor')->nullable();
            $table->decimal('monthly_rent', 10, 2);
            $table->enum('status', ['occupied', 'available', 'maintenance'])->default('available');
            $table->timestamps();
        });

        // Tenancy Agreements
        Schema::create('tenancy_agreements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('unit_id')->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->decimal('security_deposit', 10, 2)->default(0);
            $table->decimal('monthly_rent', 10, 2);
            $table->enum('status', ['active', 'archived'])->default('active');
            $table->timestamps();
        });

        // Move-Out Requests
        Schema::create('move_out_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('unit_id')->constrained()->onDelete('cascade');
            $table->foreignId('agreement_id')->constrained('tenancy_agreements')->onDelete('cascade');
            $table->date('requested_move_out_date');
            $table->date('actual_move_out_date')->nullable();
            $table->text('reason')->nullable();
            $table->enum('status', [
                'pending',
                'inspection_scheduled',
                'inspection_done',
                'settlement_generated',
                'approved',
                'completed'
            ])->default('pending');

            // Inspection
            $table->foreignId('inspected_by')->nullable()->constrained('users');
            $table->timestamp('inspected_at')->nullable();
            $table->enum('inspection_result', ['ok', 'damages_found'])->nullable();
            $table->text('inspection_notes')->nullable();

            // Charges
            $table->decimal('prorated_rent', 10, 2)->default(0);
            $table->decimal('late_charges', 10, 2)->default(0);
            $table->decimal('damage_charges', 10, 2)->default(0);
            $table->decimal('other_charges', 10, 2)->default(0);
            $table->decimal('deposit_refund', 10, 2)->default(0);
            $table->decimal('total_deductions', 10, 2)->default(0);
            $table->decimal('net_refund', 10, 2)->default(0);

            // Approval
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->text('manager_notes')->nullable();

            $table->timestamps();
        });

        // Damage Items
        Schema::create('damage_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('move_out_request_id')->constrained()->onDelete('cascade');
            $table->string('description');
            $table->decimal('charge', 10, 2);
            $table->string('photo_path')->nullable();
            $table->timestamps();
        });

        // Activity Log
        Schema::create('move_out_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('move_out_request_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('action');
            $table->text('description')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('move_out_activities');
        Schema::dropIfExists('damage_items');
        Schema::dropIfExists('move_out_requests');
        Schema::dropIfExists('tenancy_agreements');
        Schema::dropIfExists('units');
        Schema::dropIfExists('tenants');
    }
};
