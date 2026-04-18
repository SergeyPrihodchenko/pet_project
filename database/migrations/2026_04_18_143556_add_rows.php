<?php
// database/migrations/2024_01_01_000000_add_missing_fields_to_owners.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('owners', function (Blueprint $table) {
            // Добавляем поле name, если его нет
            if (!Schema::hasColumn('owners', 'name')) {
                $table->string('name')->nullable();
            }
            // Добавляем поле email, если его нет
            if (!Schema::hasColumn('owners', 'email')) {
                $table->string('email')->nullable();
            }
            // Добавляем поле phone, если его нет
            if (!Schema::hasColumn('owners', 'phone')) {
                $table->string('phone')->nullable();
            }
        });
        
        Schema::table('developers', function (Blueprint $table) {
            // Добавляем поле name, если его нет
            if (!Schema::hasColumn('developers', 'name')) {
                $table->string('name')->nullable();
            }
            // Добавляем поле email, если его нет
            if (!Schema::hasColumn('developers', 'email')) {
                $table->string('email')->nullable();
            }
            // Добавляем поле phone, если его нет
            if (!Schema::hasColumn('developers', 'phone')) {
                $table->string('phone')->nullable();
            }
        });
    }
    
    public function down()
    {
        Schema::table('owners', function (Blueprint $table) {
            $table->dropColumn(['name', 'email', 'phone']);
        });
        
        Schema::table('developers', function (Blueprint $table) {
            $table->dropColumn(['name', 'email', 'phone']);
        });
    }
};