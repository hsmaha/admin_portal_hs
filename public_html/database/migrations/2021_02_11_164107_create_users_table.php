<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateUsersTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('users', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->string('name', 40);
			$table->string('email', 60);
			$table->string('password', 100);
			$table->string('mobile', 30)->nullable();
			$table->string('designation', 40)->nullable();
			$table->date('joining_date')->nullable();
			$table->date('ending_date')->nullable();
			$table->boolean('years_of_experience')->nullable();
			$table->integer('successful_visa')->nullable();
			$table->string('granted_scholarship', 30)->nullable();
			$table->text('about', 65535)->nullable();
			$table->text('expertise')->nullable();
			$table->string('api_token', 100)->nullable();
			$table->boolean('status')->default(1);
			$table->string('avatar', 100)->nullable();
			$table->timestamps();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('users');
	}

}
