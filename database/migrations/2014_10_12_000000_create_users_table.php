<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('vorname')->nullable();
            $table->string('nachname')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role');
            $table->json('survey_data')->nullable();
            $table->boolean('is_evaluable')->default(false);
            $table->boolean('is_available')->default(true);
            $table->datetime('last_login_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
            // $table->boolean('email_still_exists')->default(true);
            // $table->boolean('nutzungsbedingungen')->default(false);
            // $table->boolean('datenschutz')->default(false);
            // $table->boolean('teilnahmebedingungen')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
