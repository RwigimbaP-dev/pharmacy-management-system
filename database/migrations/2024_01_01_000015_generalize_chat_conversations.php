<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('chat_conversations', function (Blueprint $table) {
            $table->foreignId('user_one_id')->nullable()->after('id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('user_two_id')->nullable()->after('user_one_id')->constrained('users')->cascadeOnDelete();
        });

        // Backfill existing doctor<->patient conversations onto the new
        // generic participant columns (stored in a consistent, sorted
        // order so lookups don't care who "started" the conversation).
        foreach (DB::table('chat_conversations')->get() as $conversation) {
            $doctorUserId = DB::table('doctors')->where('id', $conversation->doctor_id)->value('user_id');
            $patientUserId = DB::table('patients')->where('id', $conversation->patient_id)->value('user_id');

            if ($doctorUserId && $patientUserId) {
                $ids = [$doctorUserId, $patientUserId];
                sort($ids);
                DB::table('chat_conversations')->where('id', $conversation->id)->update([
                    'user_one_id' => $ids[0],
                    'user_two_id' => $ids[1],
                ]);
            }
        }

        // Foreign keys must be dropped before the composite unique index,
        // because MySQL/InnoDB requires an index to back each FK column,
        // and here that unique index is the only one covering doctor_id
        // and patient_id individually.
        Schema::table('chat_conversations', function (Blueprint $table) {
            $table->dropForeign(['doctor_id']);
            $table->dropForeign(['patient_id']);
        });

        Schema::table('chat_conversations', function (Blueprint $table) {
            $table->dropUnique(['doctor_id', 'patient_id']);
        });

        Schema::table('chat_conversations', function (Blueprint $table) {
            $table->dropColumn(['doctor_id', 'patient_id']);
            $table->unique(['user_one_id', 'user_two_id']);
        });
    }

    public function down(): void {
        Schema::table('chat_conversations', function (Blueprint $table) {
            $table->dropUnique(['user_one_id', 'user_two_id']);
            $table->dropConstrainedForeignId('user_one_id');
            $table->dropConstrainedForeignId('user_two_id');
        });
    }
};