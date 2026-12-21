<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateWinkPostsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('wink_posts', function(Blueprint $table)
		{
			$table->char('id', 36)->primary();
			$table->string('slug')->unique();
			$table->string('title');
			$table->text('excerpt', 65535);
			$table->text('body', 65535);
			$table->boolean('published')->default(0);
			$table->dateTime('publish_date')->default('2018-10-10 00:00:00');
			$table->string('featured_image')->nullable();
			$table->string('featured_image_caption');
			$table->char('author_id', 36)->index();
			$table->timestamps();
			$table->text('meta', 65535)->nullable();
			$table->boolean('markdown')->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('wink_posts');
	}

}
