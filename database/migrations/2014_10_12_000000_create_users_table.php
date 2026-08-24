<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		error_log(sprintf('>>> Entering up()'));
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
		error_log(sprintf('<<< Exiting up()'));
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
		error_log(sprintf('>>> Entering down()'));
        Schema::dropIfExists('users');
		error_log(sprintf('<<< Exiting down()'));
    }
};
