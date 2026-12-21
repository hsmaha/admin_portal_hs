<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateQrcodesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('qrcodes', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->text('link', 65535)->nullable();
			$table->text('qrcode', 65535)->nullable();
			$table->integer('branch_id');
			$table->boolean('is_active');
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
		Schema::drop('qrcodes');
	}

}
