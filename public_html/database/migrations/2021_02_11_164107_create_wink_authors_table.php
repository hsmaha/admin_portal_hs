<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateWinkAuthorsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('wink_authors', function(Blueprint $table)
		{
			$table->char('id', 36)->primary();
			$table->string('slug')->unique();
			$table->string('name');
			$table->string('email')->unique();
			$table->string('password');
			$table->text('bio', 65535);
			$table->string('avatar')->nullable();
			$table->string('remember_token', 100)->nullable();
			$table->timestamps();
			$table->text('meta', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('wink_authors');
	}

}
