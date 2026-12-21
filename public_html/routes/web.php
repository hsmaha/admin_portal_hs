<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */
use Illuminate\Support\Facades\Artisan;

Route::get('/storage-link', function () {
    Artisan::call('storage:link');
});
Route::get('/interview/confirm/{id}', 'PagesController@confirmAttendance')
    ->name('interview.confirm')
    ->middleware('signed');
Route::get('/email', 'PagesController@sendTestEmail');
Route::get('/clear', function () {
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('config:cache');
});
Route::get('/pdf', 'HomeController@pdf');
Route::get('/', 'PagesController@index')->name('home');
Route::get('/how-to-choose-a-course', 'PagesController@how_to_choose_a_course')->name('how_to_choose_a_course');
Route::get('/university-rankings', 'PagesController@university_rankings')->name('university_rankings');
Route::get('/uk_universities', 'PagesController@uk_universities')->name('uk_universities');
Route::get('/usa_universities', 'PagesController@usa_universities')->name('usa_universities');
Route::get('/destinations', 'PagesController@destinations')->name('destinations');
Route::get('/scholarships', 'PagesController@scholarships')->name('scholarships');
Route::get('/scholarship-search', 'ScholarshipSearchController@index')->name('scholarship_search');
Route::post('/scholarship-search', 'ScholarshipSearchController@search')->name('scholarship_search.submit');
Route::get('/post_study_work', 'PagesController@post_study_work')->name('post_study_work');
Route::get('/personal_statement_assistance', 'PagesController@personal_statement_assistance')->name('personal_statement_assistance');
Route::get('/professional_training', 'PagesController@professional_training')->name('professional_training');
Route::get('/australia_universities', 'PagesController@australia_universities')->name('australia_universities');
Route::get('/newlanding', 'PagesController@newlanding')->name('newlanding');
Route::get('/canada_universities', 'PagesController@canada_universities')->name('canada_universities');
Route::get('/new_zealand_universities', 'PagesController@new_zealand_universities')->name('new_zealand_universities');
Route::get('/dubai_universities', 'PagesController@dubai_universities')->name('dubai_universities');
Route::get('/ireland_universities', 'PagesController@ireland_universities')->name('ireland_universities');
Route::get('/germany_universities', 'PagesController@germany_universities')->name('germany_universities');
Route::get('/germany', 'PagesController@germany')->name('germany');
Route::get('/ireland', 'PagesController@ireland')->name('ireland');
Route::get('/thank_you', 'PagesController@thank_you')->name('thank_you');
Route::get('/sweden_universities', 'PagesController@sweden_universities')->name('sweden_universities');
Route::get('/malaysia_universities', 'PagesController@malaysia_universities')->name('malaysia_universities');
Route::get('/refund_policy', 'PagesController@refund_policy')->name('refund_policy');
Route::get('/ukadmission', 'PagesController@ukadmission')->name('ukadmission');
Route::get('/uaeadmission', 'PagesController@uaeadmission')->name('uaeadmission');
Route::get('/signup/{location}', 'PagesController@signup')->name('signup');
Route::get('/sign', 'PagesController@sign')->name('sign');
Route::get('/about_uow', 'PagesController@about_uow')->name('about_uow');
Route::get('/uow', 'PagesController@uow')->name('uow');
Route::get('/karachi', 'PagesController@karachi')->name('karachi');
Route::get('/karachicommission', 'PagesController@karachi')->name('karachicommission');
Route::get('/visa_grant_karachi', 'PagesController@visa_grant_karachi')->name('visa_grant_karachi');
Route::get('/visa_grant_lahore', 'PagesController@visa_grant_lahore')->name('visa_grant_lahore');
Route::get('/visa_grant_isl', 'PagesController@visa_grant_isl')->name('visa_grant_isl');
Route::get('/monthly_inc_link', 'PagesController@monthly_inc_link')->name('monthly_inc_link');
Route::get('/expoislamabad', 'PagesController@expoislamabad')->name('expoislamabad');
Route::get('/isbfair', 'PagesController@isbfair')->name('isbfair');
Route::get('/expolahore', 'PagesController@expolahore')->name('expolahore');
Route::get('/internship', 'PagesController@internship')->name('internship');
Route::get('/hyderabad', 'PagesController@hyderabad')->name('hyderabad');
Route::get('/mentorship', 'PagesController@mentorship')->name('mentorship');
Route::get('/europeexpo', 'PagesController@europeexpo')->name('europeexpo');
Route::get('/expokarachi', 'PagesController@expokarachi')->name('expokarachi');
Route::get('/uk', 'PagesController@uk')->name('uk');
Route::get('/expo', 'PagesController@expo')->name('expo');
Route::get('/commission_invoice', 'PagesController@commission_invoice')->name('commission_invoice');
Route::get('/ApproveInc', 'PagesController@ApproveInc')->name('ApproveInc');
Route::get('/welcome', 'PagesController@welcome')->name('welcome');
Route::get('/slipView', 'PagesController@slipView')->name('slipView');


Route::get('/islamabad', 'PagesController@islamabad')->name('islamabad');
Route::get('/lahore', 'PagesController@lahore')->name('lahore');
Route::get('/scu', 'PagesController@scu')->name('scu');
Route::get('/ucas', 'PagesController@ucas')->name('ucas');
Route::get('/australia', 'PagesController@australia')->name('australia');
Route::get('/usa', 'PagesController@usa')->name('usa');
Route::get('/uowcollege', 'PagesController@uowcollege')->name('uowcollege');
Route::get('/diploma_of_business', 'PagesController@diploma_of_business')->name('diploma_of_business');
Route::get('/diploma_of_engineering', 'PagesController@diploma_of_engineering')->name('diploma_of_engineering');
Route::get('/diploma_of_information_technology', 'PagesController@diploma_of_information_technology')->name('diploma_of_information_technology');
Route::get('/diploma_of_science', 'PagesController@diploma_of_science')->name('diploma_of_science');
Route::post('/enquiry', 'PagesController@enquirySubmit')->name('enquiry.submit');
Route::post('/enquiry/event', 'PagesController@enquiryEvent')->name('enquiry.event');
Route::get('/contact', 'PagesController@contact')->name('contact');
Route::get('/covid19', 'PagesController@covid19')->name('covid19');
Route::get('/term-of-use', 'PagesController@termOfUse')->name('termsofuse');
Route::get('/privacy-policy', 'PagesController@privacyPolicy')->name('privacy-policy');
Route::get('/course/search/autocomplete', 'PagesController@searchCourseAutocomplete')->name('search.course.autocomplete');
Route::get('/university/{slug}', 'PagesController@universityDetails')->name('university.deatils');
Route::get('/courses/search', 'PagesController@coursesSearch')->name('courses.search');
Route::get('/find-courses', 'PagesController@findCourses')->name('find.courses');
Route::get('/all-courses/{slug}', 'PagesController@viewAllCourses')->name('all.courses');
Route::get('/course/{slug}', 'PagesController@courseDetails')->name('course.details');
// Route::get('/what-we-do/index', 'PagesController@whatWeDoIndex')->name('what.we.do.index');
Route::get('/what-we-do/{slug}', 'PagesController@whatWeDo')->name('what.we.do');
Route::get('/sign-up/{city}', 'PagesController@signUpByCity')->name('sign-up');
Route::get('/sign-up/{city}/registration', 'PagesController@signUpByCityRegistration')->name('sign-up-registration');

Route::get('/about/{slug}', 'PagesController@about')->name('about');

// Route::get('/study-abroad/index', 'PagesController@studyAbroadIndex')->name('study-abroad.index');
Route::get('/study-abroad/{slug}', 'PagesController@studyAbroad')->name('study-abroad');

// Route::get('/ielts/index', 'PagesController@ieltsIndex')->name('ielts.index');
Route::get('/ielts/{slug}', 'PagesController@ielts')->name('ielts');
Route::get('/store-finder/{postion?}', 'PagesController@storeFinder')->name('store.finder');
// Route::get('/store-finder/noPosition', 'PagesController@noPositionStores')->name('store.noposition');

Route::get('/blogs', 'BlogController@blogs')->name('blogs');
Route::get('/blog/{slug}', 'BlogController@details')->name('blog.details');

Route::get('/studydestinations/{page}/{page2?}', 'PagesController@studyDestinations')->name('study.destinations');


Route::get('/qrcode/{name}', 'PagesController@displayQRCode')->name('show.qrcode');
Route::get('/ajax/counselors', 'PagesController@getCounselors');


Route::post('/ucas/form', 'FormsController@ucasFormSubmit')->name('ucas.submit');
Route::post('/uk/form', 'FormsController@ukFormSubmit')->name('uk.submit');
Route::post('/mentorship/registration', 'FormsController@mentorshipFormSubmit')->name('mentorreg.submit');


Auth::routes();

Route::get('/admin-backup', 'HomeController@index')->name('admin-backup');

Route::get('/salary-slip', 'PagesController@salary_slip')->name('salary-slip');
    Route::get('/account_confirmation', 'PagesController@ConfirmAccount')->name('ConfirmAccount');


// Admin Panel
Route::group(['prefix' => 'admin'], function () {
    Route::get('/{vue?}', function () {
        return view('layouts.vue-app');
    })->where('vue', '[\/\w\.-]*');
});
Route::get('/leave_approve', 'PagesController@leave_approve')->name('leave_approve');
