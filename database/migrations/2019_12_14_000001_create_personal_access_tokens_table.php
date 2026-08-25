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
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->morphs('tokenable');
            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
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
        Schema::dropIfExists('personal_access_tokens');
		error_log(sprintf('<<< Exiting down()'));
    }
};
