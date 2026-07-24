<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('servers', function (Blueprint ) {
            ->uuid('id')->primary();
            ->string('name');
            ->string('ip_address');
            ->integer('ssh_port')->default(22);
            ->string('status')->default('pending');
            ->softDeletes();
            ->timestamps();
        });

        Schema::create('agents', function (Blueprint ) {
            ->uuid('id')->primary();
            ->foreignUuid('server_id')->constrained()->onDelete('cascade');
            ->string('version')->nullable();
            ->string('status')->default('offline');
            ->timestamp('last_heartbeat')->nullable();
            ->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('agents');
        Schema::dropIfExists('servers');
    }
};
