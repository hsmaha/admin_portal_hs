<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEnquiriesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('enquiries', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->integer('event_id')->nullable()->default(0);
			$table->integer('qrcode_id')->nullable()->default(0);
			$table->integer('user_id')->nullable()->default(0);
			$table->string('type', 20)->nullable()->default('pages');
			$table->string('first_name', 100)->default('0');
			$table->string('last_name', 100)->default('0');
			$table->string('email', 100)->default('0');
			$table->string('dialCode', 100)->nullable();
			$table->string('mobile_number', 30)->default('0');
			$table->string('study_destination')->default('0');
			$table->string('last_qualification', 100)->nullable()->default('0');
			$table->string('year_completion', 20)->nullable()->default('0');
			$table->string('is_done_ielts', 30)->nullable()->default('0');
			$table->string('study_sponsor', 50)->nullable()->default('0');
			$table->string('hs_office', 100)->nullable()->default('0');
			$table->string('source_of_visit', 50)->nullable()->default('0');
			$table->string('referral_comment')->nullable()->default('');
			$table->string('social_source', 50)->nullable()->default('0');
			$table->string('location', 50)->nullable()->default('0');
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
		Schema::drop('enquiries');
	}

}
