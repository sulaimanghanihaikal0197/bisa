<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('todos', fn (Blueprint $t) => $t->unsignedBigInteger('user_id')->nullable());
    }
    public function down(): void {
        Schema::table('todos', fn (Blueprint $t) => $t->dropColumn('user_id'));
    }
};
