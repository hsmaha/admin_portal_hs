<?php
use Illuminate\Support\Facades\Http;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Broadcast::routes(['middleware' => ['auth:sanctum']]);
Route::get('/test-leads', function () {
    $PAGE_ID ='107657588152046'; // replace with your Facebook Lead Ad form ID
    $ACCESS_TOKEN ='EAAWbq9cZBSl0BPf3tzVFJiOWkqWugRkz6jj4KgBwOeZAmu9TILFyHtKUQtehH9hA9WDNdSqieeyKZAdZCv4ERpQubSRSeZCUBURfrZCmvLODWXZC33SZBEsPAgGHkkWxeWXAPI4cOhFawg5vxWMiawtLYtzFBGAXT5ZAuZAPpaUp0KnaPYShMcq8UR5pkqzh0ON75P2zFHZBUOAdBNKAAVnpGuRNweccOh9ix0sMQ6pz0leagZDZD';
    $url= "https://graph.facebook.com/v21.0/{$PAGE_ID}/leadgen_forms?access_token={$ACCESS_TOKEN}";
    $response = Http::get($url);
    $FORM_ID='778567431815492';
    $_url = "https://graph.facebook.com/v21.0/{$FORM_ID}/leads?access_token={$ACCESS_TOKEN}";

$_response = Http::get($_url);
return $_response->json();
// return $response->json();
});

Route::post('/broadcasting/auth', 'BroadCastingController@authenticate')->middleware('auth:sanctum');

// Pusher Webhooks
Route::post('/pusher/presence', 'BroadCastingController@pusherPresence');

Route::group(['prefix' => 'admin', 'namespace' => 'Admin', 'as' => 'admin.'], function () {
    Route::post('/authenticate', 'AuthController@authenticate')->name('authenticate');
    Route::post('/password/email', 'ForgotPasswordController@sendResetLinkEmail')->name('password.email');
    Route::post('/password/reset', 'ResetPasswordController@reset')->name('password.update');
    Route::get('/scheduler',function(){
        Artisan::call('schedule:run');
        Route::post('/timez', 'UsersController@timez')->name('timez');
    });
    Route::post('/verify-token', 'HSController@VerifyToken')->name('verifytoken');
    Route::post('/mentorship-contact', 'HSController@contactUs')->withoutMiddleware(['auth:sanctum']);
    // Route::post('/mentorship-contact', 'HSController@contactUs');
    // Route::post('/mentorship-contact', [HSController::class, 'contactUs'])
    // ->withoutMiddleware(['auth:sanctum']);
    Route::post('/receipt-email', 'HSController@receiptEmail')->name('receiptemail');

    Route::get('/get-mentorregis', 'HSController@MentorshipRegis')->name('getmentorregis');
    Route::post('/email-mentor-user', 'HeadController@MentorshipEmail')->name('emailmentoruser');
    Route::get('/get-response', 'HSController@getQues')->name('getresponse');
    Route::get('/get-user', 'HSController@getQuizUser')->name('getuser');
    Route::post('/email-rules', 'HSController@sendQuizChecklist')->name('emailrules');
    Route::post('/email-user', 'HSController@sendQuizAnnouncement')->name('emailuser');
    Route::post('/save-user', 'HSController@storeUser')->name('saveuser');
    Route::post('/save-answers', 'HSController@storeResponse')->name('savequiz');
    Route::get('/get-quiz', 'HSController@getQuestions')->name('getquiz');
    Route::get('/gettasks/{status}', 'TaskController@gettasks')->name('gettasks');
    Route::post('/addtask', 'TaskController@addtask')->name('addtask');
    Route::get('/updatetask/{id}', 'TaskController@updatetask')->name('updatetask');
    Route::get('/viewtask/{id}', 'TaskController@viewtask')->name('viewtask');
    Route::post('/addiscount', 'PaymentController@addiscount')->name('addiscount');
    Route::get('/test', 'PaymentController@test')->name('test');
    Route::get('/removedis/{id}', 'PaymentController@removedis')->name('removedis');
    Route::post('/addmore/{id}', 'PaymentController@addmore')->name('addmore');
    Route::get('/payinstallment/{id}', 'PaymentController@payinstallment')->name('payinstallment');
    Route::get('/getIncentive', 'IncentiveController@getIncentive')->name('getIncentive');
    Route::get('/pdfgenerate', 'IncentiveController@pdfgenerate')->name('pdfgenerate');
    Route::get('/pdfgeneratedata', 'IncentiveController@pdfgeneratedata')->name('pdfgeneratedata');
    Route::post('/editRecord', 'CommissionController@editRecord')->name('editRecord');
    
    Route::get('/visaCenterLink', 'IncentiveController@visaCenterLink')->name('visaCenterLink');
    
    Route::post('/approve/{id}', 'EnquiriesController@ApproveCommission')->name('ApproveCommission');
    Route::post('/update_enquiry/{id}', 'EnquiriesController@UpdateRecord')->name('UpdateRecord');

    Route::get('/currentMonth/{id}', 'IncentiveController@currentMonth')->name('currentMonth');
    Route::post('/commission_invoice/{id}', 'CommissionController@commission_invoice')->name('commission_invoice');
    Route::get('/commission_approved', 'EnquiriesController@CommiApproved')->name('CommiApproved');
    Route::post('/adjustInc/{id}', 'IncentiveController@adjustInc')->name('adjustInc');
    Route::post('/approveInc/{id}', 'IncentiveController@approveInc')->name('approveInc');
    Route::get('/Incinvoice/{id}', 'IncentiveController@Incinvoice')->name('Incinvoice');
    Route::get('/pIncinvoice/{id}', 'IncentiveController@pIncinvoice')->name('pIncinvoice');
    Route::get('/disaaprove/{id}', 'IncentiveController@disaaprove')->name('disaaprove');
    Route::get('/IncTotal/{id}', 'IncentiveController@IncTotal')->name('IncTotal');
    Route::get('/welcome', 'UserProfileController@welcome_email')->name('welcome_email');
    
    Route::get('/approveVInc/{id}','IncentiveController@approveVInc')->name('approveVInc');
    Route::post('/visaIncDisaaprove/{id}','IncentiveController@visaIncDisaaprove')->name('visaIncDisaaprove');
    Route::get('/vIncinvoice/{id}','IncentiveController@vIncinvoice')->name('vIncinvoice');

    Route::get('/incentiveWarningLetter/{id}', 'IncentiveController@warningLetter')->name('incentiveWarningLetter');
    Route::get('/incentiveTerminationLetter/{id}', 'IncentiveController@terminationLetter')->name('incentiveTerminationLetter');

    Route::post('/internship/apply', 'HSController@applyInternship')->name('internship.apply');

    Route::group(['middleware' => ['auth:sanctum']], function () {
        Route::get('/internships', 'HSController@getInternships')->name('internships.index');
        Route::post('/internships/{id}/status', 'HSController@updateInternshipStatus')->name('internships.status');
    });

    
    Route::group(['middleware' => ['auth:sanctum']], function () {
        Route::get('/pathwayVisaHolder/{id}', 'EnquiriesController@pathwayVisaHolder')->name('pathwayVisaHolder');
        Route::post('/VisaIncentive', 'IncentiveController@VisaIncentive')->name('VisaIncentive');
        Route::get('/UniversityVisaHolder/{id}', 'EnquiriesController@UniversityVisaHolder')->name('UniversityVisaHolder');
        Route::post('/addAgent', 'AgentController@addAgent')->name('addAgent');
        Route::get('/agentlist/{id}', 'AgentController@agentlist')->name('agentlist');
        Route::post('/logout', 'AuthController@logout')->name('logout');
        Route::post('/profile', 'UserProfileController@updateProfile')->name('profile');
        Route::get('/userget/{id}', 'UsersController@userget')->name('userget');
        
        Route::get('/profile', 'UserProfileController@getProfile')->name('profile.data');
        Route::post('/changepassword', 'UserProfileController@changePassword')->name('changepassword');
        // Route::middleware(['cors'])->group(function(){
        Route::post('/payEvidence/{id}', 'PaymentController@payEvidence')->name('payEvidence');
        Route::get('/currencies', 'AgentController@currencies')->name('currencies');
        Route::post('/updatePayment/{id}', 'AgentController@updatePayment')->name('updatePayment');
        Route::get('/agent_emails', 'AgentController@EmailList')->name('EmailList');
        Route::post('/emailCompose', 'AgentController@emailCompose')->name('emailCompose');
        Route::post('/deleteCom/{id}', 'AgentController@deleteCom')->name('deleteCom');
        Route::get('/getAgentCommRecord', 'AgentController@getAgentCommRecord')->name('getAgentCommRecord');
        Route::post('/sendComSlip', 'AgentController@sendComSlip')->name('sendComSlip');
        Route::get('/getAgentComm', 'AgentController@getAgentComm')->name('getAgentComm');
        Route::post('/editAgentComm/{id}', 'AgentController@editAgentComm')->name('editAgentComm');
        Route::post('/addAgentComm', 'AgentController@addAgentComm')->name('addAgentComm');
        Route::get('/enquires', 'EnquiriesController@index');
        Route::get('/Agentdues/{id}', 'AgentController@Agentdues')->name('Agentdues');
        Route::get('/getAgent/{id}', 'AgentController@getSingleAgent')->name('getSingleAgent');
        Route::post('/editAgent/{id}', 'AgentController@editAgent')->name('editAgent');
        Route::get('/deleteAgent/{id}', 'AgentController@deleteAgent')->name('deleteAgent');
        Route::get('/deleteAgent/{id}', 'AgentController@deleteAgent')->name('deleteAgent');
        Route::post('/fetchAgentEnq', 'AgentController@fetchAgentEnq')->name('fetchAgentEnq');
        Route::post('/bondAgent', 'EnquiriesController@bondAgent')->name('bondAgent');
        Route::get('/staff_commission', 'EnquiriesController@staff_commission')->name('staff_commission');
        Route::get('/testleads', 'EnquiriesController@testleads')->name('testleads');
        Route::get('/server_load', 'CommissionController@server_load')->name('server_load');
        Route::post('/updateStaffCom', 'CommissionController@updateStaffCom')->name('updateStaffCom');
        Route::get('/commPayments', 'CommissionController@commPayments')->name('commPayments');
        Route::get('/CompCommissiondues/{id}', 'CommissionController@CompCommissiondues')->name('CompCommissiondues');
        Route::post('/addComPayment', 'CommissionController@addComPayment')->name('addComPayment');
        Route::get('/allPaidCommissions', 'CommissionController@allPaidCommissions')->name('allPaidCommissions');
        Route::post('/updateComPayment/{id}', 'CommissionController@updateComPayment')->name('updateComPayment');
        Route::post('/updateComData/{id}', 'CommissionController@updateComData')->name('updateComData');
        Route::get('/agentSummary', 'CommissionController@agentSummary')->name('agentSummary');
        Route::post('/generatePdf', 'CommissionController@generatePdf')->name('generate.pdf');
        Route::get('/AllPaidComm', 'AgentController@AllPaidComm')->name('AllPaidComm');
        
        Route::delete('/deleteComm/{id}', 'CommissionController@deleteComm')->name('deleteComm');
        Route::delete('/deleteComPayment/{id}', 'CommissionController@deleteComPayment')->name('deleteComPayment');

        // });

        Route::get('/visa-center/enquiries', 'EnquiriesController@visaCenterEnquiries')->name('visacenter.enquiries');
        Route::get('/target-enquiries', 'EnquiriesController@targetEnquiries')->name('target.enquiries');
        Route::get('/enquiry/{id}', 'EnquiriesController@viewEnquiry')->name('enquiry.view');
        Route::post('/enquiry/delete', 'EnquiriesController@enquieryDelete')->name('enquiry.delete');
        Route::post('/enquiry/counselor/assign', 'EnquiriesController@assignCounselor')->name('enquiry.counselor.assign');

        Route::get('/dashboard/statistics', 'DashboardController@statistics')->name('dashboard.statistics');
        Route::get('/courses/expired', 'CoursesController@coursesExpired')->name('courses.expired');
        Route::get('/courses/countries', 'CoursesController@countries')->name('courses.countries');
        Route::get('/courses/subcategories', 'CoursesController@subcategories')->name('courses.subcategories');
        Route::post('/courses/changenextdate', 'CoursesController@changeNextDate')->name('courses.changenextdate');

        Route::post('/enquiries/import', 'EnquiriesController@importEnquiries')->name('enquiries.import');
        Route::post('/callCenterLeads', 'EnquiriesController@callCenterLeads')->name('callCenterLeads');
        Route::get('/getcall_leads', 'EnquiriesController@getcall_leads')->name('getcall_leads');
        Route::post('/incentive/request', 'IncentiveController@requestIncentive')->name('incentive.request');
        Route::post('/incentive/status', 'IncentiveController@updateIncentiveStatus')->name('incentive.status');
        Route::post('/councelorCommStatus', 'IncentiveController@councelorCommStatus')->name('councelorCommStatus');
        
        
        Route::get('/totalIncentives/{id}', 'IncentiveController@totalIncentives')->name('totalIncentives');
        Route::get('/allAgents', 'AgentController@allAgents')->name('allAgents');
        
        
        Route::resources([ 
            'courses' => 'CoursesController',
            'universities' => 'UniversitiesController',
            'categories' => 'CategoriesController',
            'events' => 'EventsController',
            'qrcodes' => 'QRCodesController',
            'users' => 'UsersController',
            'roles' => 'RolesController',
            'permissions' => 'PermissionsController',
            'remarks' => 'EnquiryRemarkController',
            'payments' => 'PaymentController',
            'credit-card' => 'CreditCardLogController',
            'posts' => 'PostsController',
            'tags' => 'TagsController',
            'locations' => 'LocationsController',
            'scholarships' => 'ScholarshipsController',
            'assesstments' => 'AssesstmentsController',
            'openchat' => 'OpenChatsController',
            'applications' => 'ApplicationsController',
        ]);
        Route::apiResources([
            'library' => 'CentralLibraryController',
            'target' => 'TargetController',
            'office-utilities' => 'OfficeUtilityController',
            'petty-cash' => 'PettyCashController',
            'banks' => 'BankController',
            'utilities' => 'UtilityController',
            'commissions' => 'CommissionController',
            'marketing-payments' => 'MarketingPaymentsLogController',
            'incentive' => 'IncentiveController',
            'slides' => 'SlideController',
        ]);
        // Employee Asset Management
        Route::apiResource('assets', 'AssetController');
        Route::post('assets/{asset}/assign', 'AssetAssignmentController@assign')->name('assets.assign');
        Route::post('assets/{asset}/transfer', 'AssetAssignmentController@transfer')->name('assets.transfer');
        Route::post('assets/{asset}/return', 'AssetAssignmentController@returnAsset')->name('assets.return');
        Route::get('assets/{asset}/assignments', 'AssetAssignmentController@history')->name('assets.assignments');
        Route::get('assets/{asset}/documents', 'AssetDocumentController@index')->name('assets.documents.index');
        Route::post('assets/{asset}/documents', 'AssetDocumentController@store')->name('assets.documents.store');
        Route::delete('asset-documents/{assetDocument}', 'AssetDocumentController@destroy')->name('asset-documents.destroy');
        Route::get('assets/{asset}/email-logs', 'AssetEmailLogController@index')->name('assets.email-logs.index');
        Route::post('assets/{asset}/resend-policy-email', 'AssetEmailLogController@resend')->name('assets.resend-policy-email');
        Route::post('asset-assignments/{assetAssignment}/accept-policy', 'AssetPolicyController@accept')->name('asset-assignments.accept-policy');
        Route::get('asset-employees/search', 'AssetEmployeeController@search')->name('asset-employees.search');
        Route::get('asset-employees/{hsEmployee}/assets', 'AssetEmployeeController@assetHistory')->name('asset-employees.assets');

        Route::get('/fetch/remarks/actions', 'EnquiryRemarkController@remarksActions')->name('remarks.actions');
        Route::get('/intial/permissions', 'PermissionsController@userPermissions');
        Route::get('/intial/roles', 'RolesController@userRoles');
        
        
        Route::get('/payment/enquires', 'PaymentController@paymentEnquiries')->name('payment.enquires');
        Route::get('/commission/enquiries', 'CommissionController@commissionEnquiries')->name('commission.enquiries');
        Route::get('/selection/enquiries', 'EnquiriesController@selectionEnquriries')->name('selection.enquiries');
        
        Route::get('/application/universities', 'ApplicationsController@applicationUniversities')->name('application.universities');
        Route::post('/application/status', 'ApplicationsController@applicationStatus')->name('application.status');
        Route::post('/application/sendemail', 'ApplicationsController@applicationSendEmail')->name('application.sendemail');
        Route::get('/application/enquiries', 'ApplicationsController@applicationEnquiries')->name('application.enquiries');
        Route::get('/notifications', 'NotificationsController@notifications')->name('notifications');
        Route::post('/notifications/read/{id}', 'NotificationsController@markAsRead')->name('notifications.markread');
        Route::post('/notifications/markallread', 'NotificationsController@markAllRead')->name('notifications.markallread');
        Route::get('/chat/mention-users', 'OpenChatsController@mentionsUsers')->name('chat.mention.users');
        Route::get('/openchats/online-users', 'OpenChatsController@onlineUsers')->name('chat.online.users');
        Route::get('/counselors', 'UsersController@counselors')->name('counselors');
        Route::post('/enquiry/store', 'EnquiriesController@addNewEnquiry')->name('enquiry.store');
        Route::post('/enquiry/update/{id}', 'EnquiriesController@updateEnquiry')->name('enquiry.update');
        Route::post('/visa-visacenter/update/{id}', 'EnquiriesController@visaCenterUpdate')->name('visacenter.update');
        Route::post('/enquires/close', 'EnquiriesController@closeEnquiry')->name('enquires.close');
        Route::post('/enquires/open', 'EnquiriesController@openEnquiry')->name('enquires.open');
        
        Route::post('/enquiry/status', 'EnquiriesController@chagneStatus')->name('enquiry.status');
        Route::post('/movetoVisaGrant/{id}', 'EnquiriesController@movetoVisaGrant')->name('movetoVisaGrant');
        Route::post('/enquiry/visa-status', 'EnquiriesController@changeVisaStatus')->name('enquiry.visa-status');
        Route::post('/enquiry/payment/status', 'EnquiriesController@updatePaymentStatus')->name('enquiry.payment.status');
        Route::post('/enquires/sendinvoice', 'EnquiriesController@sendInvoice')->name('enquiry.sendinvoice');
        Route::post('/enquiry/proccess-status', 'EnquiriesController@updateProcessStatus')->name('enquiry.process.status');
        Route::post('/enquiry/movet-to-visacenter/{id}', 'EnquiriesController@moveToVisaCenter')->name('enquiry.move-to-visacenter');
        Route::post('/enquiry/movet-to-visagrant/{id}', 'EnquiriesController@moveToAgentVisaGrant')->name('enquiry.move-to-visagrant');
        
        Route::post('/enquiry/target-status', 'EnquiriesController@changeTargetStatus')->name('enquiry.target-status');
        Route::post('/target-enquiry', 'EnquiriesController@storeTargetEnquiry')->name('target-enquiry.store');
        Route::post('/target-enquiry/update/{id}', 'EnquiriesController@updateTargetEnquiry')->name('target-enquiry.update');
        Route::get('/enquiry-details/{id}', 'EnquiriesController@enquiryDetails')->name('enquiry.details');
        
        Route::post('/visa-center/revert-back-to-target', 'EnquiriesController@visaCenterLeadRevertBackToTarget')->name('visa-center.revert-back-to-target');
        
        // targets
        Route::get('/target-fetch/{province}/{year}', 'TargetController@fetchTarget')->name('target.fetch');
        Route::post('/targets/new', 'TargetController@newTarget')->name('target.new');
        Route::post('/targets/update/{id}', 'TargetController@updateTarget')->name('target.update');

        Route::post('/enquiry/target/store', 'TargetController@enquiryTargetSave')->name('enquiry.target.store');
        Route::get('/target/edit/{id}', 'TargetController@fetchEditTarget')->name('target-enquiry.edit');
        Route::get('/enquiry/target-details/{id}', 'TargetController@enquiryTargetDetails')->name('enquiry.target-details');
        
        Route::post('/settings/target/store', 'TargetController@store')->name('settings.target.store');
        Route::put('/settings/target/update/{id}', 'TargetController@update')->name('settings.target.update');
        
        Route::post('/sendofficeaddress', 'LocationsController@sendOfficeAddress')->name('sendofficeaddress');
        Route::get('/provinces', 'UsersController@getProvinces')->name('provinces');
        Route::get('/branches', 'QRCodesController@branches')->name('branches');
        Route::get('/fetch/universities/trash', 'UniversitiesController@deletedUniversities')->name('universities.deleted');
        Route::post('/restore/university', 'UniversitiesController@restoreUniversities')->name('universities.restore');
        Route::post('/qrcode/statuschange', 'QRCodesController@statusChange')->name('qrcodes.statuschange');
        Route::get('/permanent/university/delete', 'UniversitiesController@permanenetDestroy')->name('universities.permanenet.delete');
        Route::get('/university/delete/image', 'UniversitiesController@removeImage')->name('universities.image.delete');
        Route::get('/course/delete/image', 'CoursesController@removeImage')->name('courses.image.delete');
        
        
        Route::post('/site-content/home/banner', 'StaticContentController@homeBannerUpdate')->name('home.static.banner');
        Route::get('/site-content/singlecontent/{key}', 'StaticContentController@getSingleContent')->name('home.static.singlecontent');
        
        Route::post('/site-content/home/ranked-unversities', 'StaticContentController@homeRankedUniversities')->name('home.static.rankedunversities');
        Route::post('/site-content/home/delete/ranked-unversities', 'StaticContentController@deleteRankedUniversity')->name('home.static.delete.rankedunversities');
        Route::post('/site-content/home/top-education', 'StaticContentController@homeTopEducation')->name('home.static.topeducation');
        Route::post('/site-content/home/delete/top-education', 'StaticContentController@deleteTopEducation')->name('home.static.delete.topeducation');
        Route::post('/site-content/home/reviews', 'StaticContentController@homeReviewsUpdate')->name('home.static.reviews');
        Route::post('/site-content/home/mainboxes', 'StaticContentController@homeMainBoxesUpdate')->name('home.static.mainboxes');
        
        // Attendance Logs
     
        Route::get('/attendance/logs', 'AttendanceLogsController@fetchAttendanceLogs')->name('attendance.logs');
        Route::post('/attendance/import', 'AttendanceLogsController@attendanceImport')->name('attendance.import');
        Route::post('/daily/attendance/import', 'AttendanceLogsController@dailyAttendanceImport')->name('daily-attendance.import');
        Route::post('/attendance/holidays', 'AttendanceLogsController@storeHolidays')->name('attendance.holidays');
        Route::get('/attendance/holidays', 'AttendanceLogsController@fetchHolidays')->name('attendance.fetch.holidays');
        Route::get('/attendance/calendar', 'AttendanceLogsController@fetchCalendarLogs')->name('attendance.calendar');
        
        // Salary
        Route::get('/salary/invoices', 'SalaryInvociesController@fetchSalaryInvoices')->name('salary.invoices');
        Route::get('/salary/invoice/{id}', 'SalaryInvociesController@salaryInvoiceDetails')->name('salary.invoice.details');
        Route::post('/salary/import', 'SalaryInvociesController@salaryInvoicesSheetImport')->name('salary.invoices.import');
        
        // Messages 
        Route::get('/messages', 'MessageController@fetchMessages')->name('messages.fetch');
        Route::get('/unseen-messages/{id}', 'MessageController@unSeenMessages')->name('unseen-messages');
        Route::get('/messages/users', 'MessageController@chatUsers')->name('message.users');
        Route::post('/messages/send', 'MessageController@sendMessage')->name('message.send');
        Route::delete('/message/{id}', 'MessageController@deleteMessage')->name('message.delete');
        
        // Settings
        
        Route::post('/settings/update', 'SettingsController@update')->name('settings.update');
        Route::get('/settings', 'SettingsController@fetch')->name('settings.fetch');
        Route::get('/keys-settings', 'SettingsController@fetchKeysSettings')->name('settings.keys');
        
        // messages
        Route::get('/active-users', 'UsersController@activeUsers')->name('active.users');
        
        Route::get('/search/{search_query}', SearchController::class)->name('full.search');

        Route::post('/getExpenses', 'HeadController@getExpenses')->name('getExpenses');
        Route::get('/getRemitAgainstCom', 'HeadController@getRemitAgainstCom')->name('getRemitAgainstCom');
        Route::get('/getStdComIncome', 'HeadController@getStdComIncome')->name('getStdComIncome');
        Route::get('/showExpense/{id}', 'HeadController@showExpense')->name('showExpense');
        Route::post('/UpdateExpense/{id}', 'HeadController@UpdateExpense')->name('UpdateExpense');
        Route::delete('/DeleteExpense/{id}', 'HeadController@DeleteExpense')->name('DeleteExpense');
        Route::post('/AddHeadExp', 'HeadController@AddHeadExp')->name('AddHeadExp');
        Route::post('/createAudit', 'UserProfileController@createAudit')->name('createAudit');
        Route::get('/getsocialAudit', 'UserProfileController@getsocialAudit')->name('getsocialAudit');
        Route::get('/getsocialAuditUser/{name}', 'UserProfileController@getsocialAuditUser')->name('getsocialAuditUser');
        Route::post('/socialAuditUser', 'UserProfileController@socialAuditUser')->name('socialAuditUser');
        Route::post('/AddSalaryExp', 'HeadController@AddSalaryExp')->name('AddSalaryExp');
        Route::get('/getSalaryExp', 'HeadController@getSalaryExp')->name('getSalaryExp');
        Route::post('/UpdateSalaryExpense/{id}', 'HeadController@UpdateSalaryExpense')->name('UpdateSalaryExpense');
        Route::delete('/DeleteSalaryExpense/{id}', 'HeadController@DeleteSalaryExpense')->name('DeleteSalaryExpense');
        Route::post('/AddStdComInc', 'HeadController@AddStdComInc')->name('AddStdComInc');
        Route::get('/getStdComIncome', 'HeadController@getStdComIncome')->name('getStdComIncome');
        Route::post('/UpdateStdComInc/{id}', 'HeadController@UpdateStdComInc')->name('UpdateStdComInc');
        Route::delete('/DeleteStdComInc/{id}', 'HeadController@DeleteStdComInc')->name('DeleteStdComInc');
        Route::get('/getRemitCom', 'HeadController@getRemitCom')->name('getRemitCom');
        Route::post('/AddRemittance', 'HeadController@AddRemittance')->name('AddRemittance');
        Route::post('/UpdateRemitCom/{id}', 'HeadController@UpdateRemitCom')->name('UpdateRemitCom');
        Route::delete('/DeleteRemitCom/{id}', 'HeadController@DeleteRemitCom')->name('DeleteRemitCom');
        Route::get('/getRemitAgainstMarket', 'HeadController@getRemitAgainstMarket')->name('getRemitAgainstMarket');
        Route::post('/AddRemitMarket', 'HeadController@AddRemitMarket')->name('AddRemitMarket');
        Route::post('/UpdateRemitMarket/{id}', 'HeadController@UpdateRemitMarket')->name('UpdateRemitMarket');
        Route::delete('/DeleteRemitMarket/{id}', 'HeadController@DeleteRemitMarket')->name('DeleteRemitMarket');
        Route::get('/getCounselorList', 'UsersController@getCounselorList')->name('getCounselorList');
        Route::post('/updateAsignCounselor/{id}', 'UsersController@updateAsignCounselor')->name('updateAsignCounselor');
        Route::post('/AddSalary', 'SalaryInvociesController@AddSalary')->name('AddSalary');
        Route::get('/SalaryList', 'SalaryInvociesController@SalaryList')->name('SalaryList');
        Route::post('/UpdateSalary/{id}', 'SalaryInvociesController@UpdateSalary')->name('UpdateSalary');
        Route::delete('/DeleteSalary/{id}', 'SalaryInvociesController@DeleteSalary')->name('DeleteSalary');
        Route::get('/UserIncTotal/{id}', 'IncentiveController@UserIncTotal')->name('UserIncTotal');
        Route::post('/generateSalSlip', 'SalaryInvociesController@generateSalSlip')->name('generateSalSlip');
        Route::get('/employeeList', 'UserProfileController@employeeList')->name('employeeList');
        Route::get('/getEmpSal/{id}', 'SalaryInvociesController@getEmpSal')->name('getEmpSal');
        Route::get('/salary/increment-context/{empId}', 'SalaryInvociesController@incrementContext')->name('salary.increment.context');
        Route::get('/salary/increments', 'SalaryInvociesController@incrementHistory')->name('salary.increments');
        Route::post('/salary/increments', 'SalaryInvociesController@addIncrement')->name('salary.increments.store');
        Route::put('/salary/increments/{id}', 'SalaryInvociesController@updateIncrement')->name('salary.increments.update');
        Route::delete('/salary/increments/{id}', 'SalaryInvociesController@deleteIncrement')->name('salary.increments.delete');
        Route::get('/salary/tax-report', 'SalaryInvociesController@taxReport')->name('salary.tax.report');
        Route::get('/salary/tax-overview', 'SalaryInvociesController@taxOverview')->name('salary.tax.overview');
        Route::get('/salary/tax-slabs', 'SalaryInvociesController@taxSlabs')->name('salary.tax.slabs');
        Route::post('/salary/tax-slabs', 'SalaryInvociesController@saveTaxSlabs')->name('salary.tax.slabs.save');
        Route::post('/salary/tax-slabs/apply', 'SalaryInvociesController@applyTaxSlabs')->name('salary.tax.slabs.apply');
        Route::get('/getCompanyBook', 'HeadController@getCompanyBook')->name('getCompanyBook');
        Route::post('/AddCompanyBook', 'HeadController@AddCompanyBook')->name('AddCompanyBook');
        Route::post('/UpdateRecord/{id}', 'HeadController@UpdateRecord')->name('UpdateRecord');
        Route::delete('/DeleteRecan/{id}', 'HeadController@DeleteRecan')->name('DeleteRecan');
        Route::post('/AddAllowance', 'HeadController@AddAllowance')->name('AddAllowance');
        Route::post('/getAllowance', 'HeadController@getAllowance')->name('getAllowance');
        Route::post('/UpdateAllowance/{id}', 'HeadController@UpdateAllowance')->name('UpdateAllowance');
        Route::delete('/DeleteAllow/{id}', 'HeadController@DeleteAllow')->name('DeleteAllow');
        Route::post('/getDifference', 'AttendanceLogsController@getDifference')->name('getDifference');
        Route::post('/AddAnnualBonus', 'HeadController@AddAnnualBonus')->name('AddAnnualBonus');
        Route::post('/UpdateAnnualBonus/{id}', 'HeadController@UpdateAnnualBonus')->name('UpdateAnnualBonus');
        Route::delete('/DeleteBonus/{id}', 'HeadController@DeleteBonus')->name('DeleteBonus');
        Route::get('/getAnnualBonus', 'HeadController@getAnnualBonus')->name('getAnnualBonus');
        Route::get('/getExpoExpenses', 'HeadController@getExpoExpenses')->name('getExpoExpenses');
        Route::post('/AddExpoExpense', 'HeadController@AddExpoExpense')->name('AddExpoExpense');
        Route::post('/UpdateExpoExpense/{id}', 'HeadController@UpdateExpoExpense')->name('UpdateExpoExpense');
        Route::delete('/DeleteExpoExpense/{id}', 'HeadController@DeleteExpoExpense')->name('DeleteExpoExpense');
        Route::get('/getMiscAllowance', 'HeadController@getMiscAllowance')->name('getMiscAllowance');
        Route::post('/AddMiscAllowance', 'HeadController@AddMiscAllowance')->name('AddMiscAllowance');
        Route::post('/UpdateMiscRecord/{id}', 'HeadController@UpdateMiscRecord')->name('UpdateMiscRecord');
        Route::delete('/DeleteMiscAllowance/{id}', 'HeadController@DeleteMiscAllowance')->name('DeleteMiscAllowance');
        Route::post('/claimFloorInc', 'IncentiveController@claimFloorInc')->name('claimFloorInc');
        Route::get('/getFloorInc', 'IncentiveController@getFloorInc')->name('getFloorInc');
        
        Route::get('/getAttendance/{id}', 'AttendanceLogsController@getAttendance')->name('getAttendance');
        Route::post('/AddEmpLoan', 'HeadController@AddEmpLoan')->name('AddEmpLoan');
        Route::get('/getEmpLoan', 'HeadController@getEmpLoan')->name('getEmpLoan');
        Route::get('/getUserloan/{id}', 'HeadController@getUserloan')->name('getUserloan');
        Route::get('/getUAllow/{id}', 'HeadController@getUAllow')->name('getUAllow');
        Route::get('/getUBonus/{id}', 'HeadController@getUBonus')->name('getUBonus');
        Route::get('/getFloorCom/{id}', 'IncentiveController@getFloorCom')->name('getFloorCom');
        Route::get('/getMiscAllow/{id}', 'HeadController@getMiscAllow')->name('getMiscAllow');
        Route::get('/getRegisRefund', 'HeadController@getRegisRefund')->name('getRegisRefund');
        Route::get('/getEmpRefund/{id}', 'HeadController@getEmpRefund')->name('getEmpRefund');
        Route::post('/AddEmpRefund', 'HeadController@AddEmpRefund')->name('AddEmpRefund');
        Route::post('/claimRefund', 'IncentiveController@claimRefund')->name('claimRefund');
        Route::get('/getStdRefund', 'IncentiveController@getStdRefund')->name('getStdRefund');
        Route::get('/getURegisRefund/{id}', 'HeadController@getURegisRefund')->name('getURegisRefund');
        
        Route::post('/updateAtten/{id}', 'AttendanceLogsController@updateAtten')->name('updateAtten');
        Route::post('/updateImg/{id}', 'PettyCashController@updateImg')->name('updateImg');
        Route::post('/CreateHead', 'HeadController@CreateHead')->name('CreateHead');
        Route::get('/getHead','HeadController@getHead')->name('getHead');
        Route::post('/UpdateHeadList/{id}', 'HeadController@UpdateHeadList')->name('UpdateHeadList');
        Route::delete('/DeleteHead/{id}', 'HeadController@DeleteHead')->name('DeleteHead');
        Route::get('/getPerm/{id}', 'AuthController@getPerm')->name('getPerm');
        Route::post('/assignPer', 'AuthController@assignPer')->name('assignPer');
        Route::get('/otherLeads/{id}', 'EnquiriesController@otherLeads')->name('otherLeads');
        Route::get('/getBranches','HeadController@getBranches')->name('getBranches');
        Route::get('/getUserByBranch/{id}','HeadController@getUserByBranch')->name('getUserByBranch');
        Route::get('/getReport/{id}','HeadController@getReport')->name('getReport');
        Route::get('/getSlider','HeadController@getSlider')->name('getSlider');
        Route::post('/createSlide','HeadController@createSlide')->name('createSlide');
        Route::get('/getTargetAlert','HeadController@getTargetAlert')->name('getTargetAlert');
        Route::post('/createTargetAlert','HeadController@createTargetAlert')->name('createTargetAlert');
        Route::get('/getSingleTargAlert/{id}','HeadController@getSingleTargAlert')->name('getSingleTargAlert');
        Route::post('/updateNotifStatus/{id}','HeadController@updateNotifStatus')->name('updateNotifStatus');
        Route::get('/updateUNotif/{id}','HeadController@updateUNotif')->name('updateUNotif');
        Route::post('/AddLead','EnquiriesController@AddLead')->name('AddLead');
        Route::get('/WalkInLead','EnquiriesController@WalkInLead')->name('WalkInLead');
        Route::post('/UpdateLeadStatus/{id}','EnquiriesController@UpdateLeadStatus')->name('UpdateLeadStatus');
        Route::post('/uploadSwift','EnquiriesController@uploadSwift')->name('uploadSwift');
        Route::get('/annual-target','HeadController@AnnualTarget')->name('AnnualTarget');
        Route::post('/updateStatus','EnquiriesController@updateStatus')->name('updateStatus');
        Route::get('/target-status','HeadController@target_status')->name('target_status');
        Route::get('/get-pathway','ApplicationsController@getPathway')->name('get_pathway');
        Route::get('/visa-letter','HeadController@getVisaLetter')->name('visa-letter');
        Route::get('/getbalances','HeadController@getbalances')->name('get-balance');
        Route::post('/dataimport','HeadController@DataImport')->name('data-import');
        Route::get('/getVisaInc', 'IncentiveController@getVisaInc')->name('getVisaInc');
        Route::get('/addLeave', 'AttendanceLogsController@addLeave')->name('addLeave');
        Route::post('/addWhatsappLead','EnquiriesController@addWhatsappLead')->name('addWhatsappLead');
        Route::post('/updateWhatsappLead/{id}','EnquiriesController@updateWhatsappLead')->name('updateWhatsappLead');
        Route::get('/whatsappLeads','EnquiriesController@whatsappLeads')->name('whatsappLeads');
        Route::post('/MoveLead','EnquiriesController@MoveLead')->name('MoveLead');
        Route::get('/getInstaLeads','EnquiriesController@getInstaLeads')->name('getInstaLeads');
        Route::get('/enquiry-summary','EnquiriesController@enquirySummary')->name('enquirySummary');
        Route::get('/exportEnq','EnquiriesController@exportEnq')->name('exportEnq');
        Route::get('/target-summary','EnquiriesController@targetSummary')->name('targetSummary');
        Route::get('/registration-audit','EnquiriesController@registrationAudit')->name('registration-audit');
        Route::get('/getLeave', 'AttendanceLogsController@getLeave')->name('getLeave');
        Route::post('/addLeaveApp', 'AttendanceLogsController@addLeaveApp')->name('addLeaveApp');
        
        Route::post('/UpdateLoanStatus/{id}','HeadController@UpdateLoanStatus')->name('update-loan');
        Route::get('/getActiveLoan','HeadController@getActiveLoan')->name('active-loan');
        Route::get('/getExtraDeduct/{id}','HeadController@getExtraDeduct')->name('getExtraDeduct');
        Route::post('/addInterviewHistory', 'EnquiriesController@addInterviewHistory')->name('addInterviewHistory');
        Route::get('/getInterviewHistory', 'EnquiriesController@getInterviewHistory')->name('getInterviewHistory');
        Route::get('/getInterviewHistory', 'EnquiriesController@getInterviewHistory')->name('getInterviewHistory');
        Route::get('/counselor-whatsapp-leads', 'LeadsController@counselorWhatsappLeads')->name('counselorWhatsappLeads');
        Route::post('/addcounselor-whatsapp-leads', 'LeadsController@addCounselorWhatsappLead')->name('addCounselorWhatsappLead'); 
        Route::post('/update-record', 'LeadsController@updateRecord')->name('updateRecord');     
    });
});