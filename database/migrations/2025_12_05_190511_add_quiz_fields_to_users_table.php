<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nom')->after('id')->nullable(); // Nullable au cas où des users existent déjà
            $table->enum('role', ['PROF', 'ETUDIANT'])->default('ETUDIANT')->after('password');
            $table->string('matricule')->nullable()->after('role');
            $table->foreignId('groupe_id')->nullable()->constrained('groupes')->nullOnDelete()->after('matricule');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['groupe_id']);
            $table->dropColumn(['nom', 'role', 'matricule', 'groupe_id']);
        });
    }
};
