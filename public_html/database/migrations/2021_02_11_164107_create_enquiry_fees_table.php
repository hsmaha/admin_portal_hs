<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEnquiryFeesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('enquiry_fees', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->decimal('amount', 12);
			$table->date('date');
			$table->text('purpose', 65535)->nullable();
			$table->integer('enquiry_id');
			$table->integer('user_id');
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
		Schema::drop('enquiry_fees');
	}

}
