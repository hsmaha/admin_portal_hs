<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCoursesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('courses', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->integer('user_id')->default(0);
			$table->string('image', 200)->nullable();
			$table->string('title', 200)->nullable();
			$table->string('slug', 200);
			$table->string('study_level_id', 50)->nullable();
			$table->string('subject', 200)->nullable();
			$table->string('country_id', 50)->nullable();
			$table->integer('university_id')->default(0);
			$table->integer('category_id')->nullable();
			$table->integer('subcategory_id')->nullable();
			$table->string('national_rank', 50)->nullable();
			$table->date('start_date');
			$table->string('qualification', 100)->nullable();
			$table->text('english_requirements', 65535)->nullable();
			$table->text('next_intake_details', 65535)->nullable();
			$table->string('world_ranking', 100)->nullable();
			$table->string('world_ranking_source')->nullable();
			$table->string('national_ranking_source')->nullable();
			$table->string('cricos_code', 50)->nullable();
			$table->string('ielts_score', 50)->nullable();
			$table->boolean('is_scholarship_available')->nullable()->default(0);
			$table->boolean('is_internship_available')->nullable()->default(0);
			$table->text('course_for_you')->nullable();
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
		Schema::drop('courses');
	}

}
