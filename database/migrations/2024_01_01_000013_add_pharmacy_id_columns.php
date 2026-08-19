<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Pharmacists belong to one pharmacy; admins stay unscoped (null).
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('pharmacy_id')->nullable()->after('role')->constrained()->nullOnDelete();
        });

        // Every medicine belongs to exactly one pharmacy's inventory.
        Schema::table('medicines', function (Blueprint $table) {
            $table->foreignId('pharmacy_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });

        // Orders (including carts) are scoped to a single pharmacy, so a
        // patient shopping from two pharmacies has two separate carts.
        Schema::table('medicine_orders', function (Blueprint $table) {
            $table->foreignId('pharmacy_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void {
        Schema::table('medicine_orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pharmacy_id');
        });
        Schema::table('medicines', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pharmacy_id');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pharmacy_id');
        });
    }
};
