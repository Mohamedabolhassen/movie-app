<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
Schema::table('reviews', function (Blueprint $table) {
$table->dropForeign(['user_id']);
$table->dropForeign(['actor_id']);
$table->dropUnique('movie_id');
});

Schema::table('reviews', function (Blueprint $table) {
$table->dropColumn('actor_id');
});

Schema::table('reviews', function (Blueprint $table) {
$table->foreignId('movie_id')->after('user_id')->constrained()->cascadeOnDelete();
$table->unique(['user_id', 'movie_id']);
$table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
});
}

public function down(): void
{
Schema::table('reviews', function (Blueprint $table) {
$table->dropForeign(['user_id']);
$table->dropUnique(['user_id', 'movie_id']);
$table->dropConstrainedForeignId('movie_id');
});

Schema::table('reviews', function (Blueprint $table) {
$table->foreignId('actor_id')->nullable();
$table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
});
}
};