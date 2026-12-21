<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateWinkTagsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('wink_tags', function(Blueprint $table)
		{
			$table->char('id', 36)->primary();
			$table->string('slug')->unique();
			$table->string('name');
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
		Schema::drop('wink_tags');
	}

}
