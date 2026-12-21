<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEnquiryRemarksTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('enquiry_remarks', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->integer('remarks_action_id');
			$table->text('remarks', 65535);
			$table->integer('user_id');
			$table->integer('enquiry_id');
			$table->date('visa_date')->nullable();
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
		Schema::drop('enquiry_remarks');
	}

}
