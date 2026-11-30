<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('room', function (Blueprint $table) {
            $table->uuid('public_id')->nullable()->after('id');
        });

        DB::table('room')->whereNull('public_id')->chunkById(200, function ($rooms) {
            foreach ($rooms as $room) {
                DB::table('room')->where('id', $room->id)->update(['public_id' => (string) Str::uuid()]);
            }
        });

        Schema::table('room', function (Blueprint $table) {
            $table->unique('public_id', 'room_public_id_unique');
            $table->dropUnique('room_room_code_unique');
            $table->unique(['branch_dorm_id', 'room_code'], 'room_branch_code_unique');
        });
    }

    public function down(): void
    {
        Schema::table('room', function (Blueprint $table) {
            $table->dropUnique('room_branch_code_unique');
            $table->dropUnique('room_public_id_unique');
            $table->dropColumn('public_id');
        });
    }
};
