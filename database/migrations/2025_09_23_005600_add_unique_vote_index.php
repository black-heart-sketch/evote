<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            // Enforce one vote per user per poll
            if (!Schema::hasColumn('votes', 'poll_id') || !Schema::hasColumn('votes', 'voter_id')) {
                return; // defensive: skip if votes schema differs
            }
            $table->unique(['poll_id', 'voter_id'], 'votes_poll_voter_unique');
        });
    }

    public function down(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            $table->dropUnique('votes_poll_voter_unique');
        });
    }
};
