<style>
input {
    min-height: 0;
}

 #hsInternshipForm input.form-control, #hsInternshipForm select.form-control {
    
    border: 1.5px solid #000 !important;
    border-radius: 0 !important;
    background: transparent !important;
    padding: 7px 0 !important;
    font-size: 14px !important;
    color: #000 !important;
    height: 38px !important;
    box-shadow: none !important;
    transition: border-color 0.22s ease !important;
    width: 100% !important;
    font-weight: bold;
}
</style>
<link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/intlTelInput.min.css')}}" />
<link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/internship-form.css')}}" />

<div class="right-panel">
    <div class="floating-div">
        <div class="yCmsComponent floating-div-style">
            <div class="opnfrm lightbox_wrap hs-intern-form">
                <div class="form-lbnew_wrap">
                    <div class="lb-xclose" onclick="loadOpenEnquiryPopup('close');" style="display:none">
                        <span class="glyphicon glyphicon-remove"></span>
                    </div>

                    <div class="rfrmtop">
                        @include('partials.alerts')
                        <div class="rfrmttl">HS Consultants Internship</div>
                        {{-- <div class="rfrmsttl">Complete all required fields. Shortlisted candidates will be contacted within&nbsp;2&nbsp;weeks.</div> --}}
                    </div>

                    <form id="hsInternshipForm" enctype="multipart/form-data" novalidate autocomplete="off">
                        @csrf

                        {{-- ══ PERSONAL INFORMATION ══════════════════════════ --}}
                        <div class="rfrmbtm">

                        <div class="hs-section-label">Personal Information</div>
                            <div style="display:flex; flex-di
                            rection:column; gap:15px;">

                                <div class="row opnfrm_full">
                                    <div class="floatingwrap">
                                        <div class="form-group">
                                            {{-- <label class="control-label" for="first_name">First name *</label> --}}
                                            <input id="first_name" name="first_name" type="text" class="form-control"
                                            placeholder="  Your first name" value="{{old('first_name')}}" autocomplete="given-name" />
                                            <span class="hs-error-msg"></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row opnfrm_full">
                                    <div class="floatingwrap">
                                        <div class="form-group">
                                            {{-- <label class="control-label" for="last_name">Last name *</label> --}}
                                            <input id="last_name" name="last_name" type="text" class="form-control"
                                            placeholder="  Your last name" value="{{old('last_name')}}" autocomplete="family-name" />
                                            <span class="hs-error-msg"></span>
                                        </div>
                                    </div>
                                </div>
                        </div>

                        <div class="row opnfrm_full">
                            <div class="floatingwrap">
                                <div class="form-group">
                                    {{-- <label class="control-label" for="email">Email address *</label> --}}
                                    <input id="email" name="email" type="email" class="form-control"
                                        placeholder="  example@gmail.com" value="{{old('email')}}" autocomplete="email" />
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row opnfrm_full">
                            <div class="floatingwrap">
                                <div class="form-group">
                                    {{-- <label class="control-label" for="mobile_number">Phone number *</label> --}}
                                    <input id="mobile_number" name="mobile_number" type="tel"
                                        value="{{old('mobile_number')}}" autocomplete="tel" />
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>
                    <div class="row opnfrm_full">
                                    <div class="floatingwrap ">
                                        <div class="form-group">
                                    {{-- <label class="control-label" for="city">City of residence *</label> --}}
                                        <select id="city" required name="city"
                                        class="form-control selection">
                                        <option value="" disabled selected>&nbsp; &nbsp;Select a City</option>
                                        <option value="1">Islamabad</option>
                                        <option value="1">Rawalpindi</option>
                                        <option value="3">Karachi</option>
                                        <option value="2">Lahore</option>
                                        <option value="10">Hyderabad</option>
                                       <option value="6">Faislabad</option>
                                                <option value="7">Gujranwala</option>
                                                <option value="8">Sheikhupura</option>
                                                <option value="9">Sialkot</option>
                                    </select>
                                    <span class="hs-error-msg"></span>
                                        </div>


                        {{-- ══ ACADEMIC BACKGROUND ════════════════════════════ --}}
                        <div class="hs-section-label">Academic Background</div>

                        <div class="row opnfrm_uname">
                            <div class="floatingwrap">
                                <div class="form-group">
                                    <label class="control-label" for="university">Current university / institution *</label>
                                    <input id="university" name="university" type="text" class="form-control"
                                        placeholder="  e.g. IBA Karachi" value="{{old('university')}}" />
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                            <div class="floatingwrap">
                                <div class="form-group">
                                    <label class="control-label" for="degree_program">Degree program *</label>
                                    <input id="degree_program" name="degree_program" type="text" class="form-control"
                                        placeholder="  e.g. BBA, BS Psychology" value="{{old('degree_program')}}" />
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row opnfrm_uname">
                            <div class="floatingwrap">
                                <div class="form-group">
                                    <label class="control-label" for="year_of_study">Year of study *</label>
                                    <select id="year_of_study" name="year_of_study" class="form-control">
                                        <option value=""> &nbsp; &nbsp;Select year</option>
                                        <option value="1st year"          {{old('year_of_study')=='1st year'?'selected':''}}>1st year</option>
                                        <option value="2nd year"          {{old('year_of_study')=='2nd year'?'selected':''}}>2nd year</option>
                                        <option value="3rd year"          {{old('year_of_study')=='3rd year'?'selected':''}}>3rd year</option>
                                        <option value="4th year"          {{old('year_of_study')=='4th year'?'selected':''}}>4th year</option>
                                        <option value="Recently graduated" {{old('year_of_study')=='Recently graduated'?'selected':''}}>Recently graduated</option>
                                    </select>
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                            <div class="floatingwrap">
                                <div class="form-group">
                                    <label class="control-label" for="cgpa">Current CGPA</label>
                                    <input id="cgpa" name="cgpa" type="text" class="form-control"
                                        placeholder="  e.g. 3.2 / 4.0" value="{{old('cgpa')}}" />
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row opnfrm_full">
                            <div class="floatingwrap">
                                <div class="form-group">
                                    <label class="control-label" for="graduation_date">Expected graduation date</label>
                                    <input id="graduation_date" name="graduation_date" type="month" class="form-control"
                                        value="{{old('graduation_date')}}" />
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        {{-- ══ INTERNSHIP PREFERENCES ═════════════════════════ --}}
                        <div class="hs-section-label " style="margin-top: 5px!important; margin-bottom:15px">Internship Preferences</div>

                        <div class="row opnfrm_full">
                            <div class="floatingwrap">
                                <div class="form-group">
                                    <label class="control-label" for="department">Which department are you applying for? *</label>
                                    <select id="department" name="department" class="form-control">
                                        <option value=""> &nbsp; &nbsp;Select a department</option>
                                        <option value="Student Counselling"         {{old('department')=='Student Counselling'?'selected':''}}>Student Counselling</option>
                                        <option value="Marketing & Social Media"    {{old('department')=='Marketing & Social Media'?'selected':''}}>Marketing &amp; Social Media</option>
                                        <option value="Operations & Administration" {{old('department')=='Operations & Administration'?'selected':''}}>Operations &amp; Administration</option>
                                        <option value="Finance"                     {{old('department')=='Finance'?'selected':''}}>Finance</option>
                                        <option value="Graphic Design"             {{old('department')=='Graphic Design'?'selected':''}}>Graphic Design</option>
                                        <option value="Open to any department"      {{old('department')=='Open to any department'?'selected':''}}>Open to any department</option>
                                    </select>
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row opnfrm_full">
                            <div class="floatingwrap" id="daysPerWeekWrap">
                                <div class="form-group">
                                    <label class="group-label">Days available per week *</label>
                                    <div class="hs-radio-group">
                                        <label><input type="radio" name="days_per_week" value="3" /> 3 days</label>
                                        <label><input type="radio" name="days_per_week" value="4"  /> 4 days</label>
                                        <label><input type="radio" name="days_per_week" value="5"  /> 5 days (full week)</label>
                                        <label><input type="radio" name="days_per_week" value="flex" /> Flexible / negotiable</label>
                                    </div>
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        {{-- ══ EXPERIENCE & SKILLS ════════════════════════════ --}}
                        <div class="hs-section-label" style="margin-top: 0px!important; margin-bottom:15px">Experience &amp; Skills</div>

                        <div class="row opnfrm_full">
                            <div class="floatingwrap">
                                <div class="form-group">
                                    <label class="group-label">Prior work or internship experience?</label>
                                    <div class="hs-radio-group">
                                        <label><input type="radio" name="has_experience" value="yes" id="expYes" {{old('has_experience')=='yes'?'checked':''}} /> Yes</label>
                                        <label><input type="radio" name="has_experience" value="no"  id="expNo"  {{old('has_experience')=='no'?'checked':''}}  /> No, this would be my first experience</label>
                                    </div>
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row opnfrm_full" id="expDescRow"
                            style="display:{{old('has_experience')=='yes' ? 'block' : 'none'}};">
                            <div class="floatingwrap">
                                <div class="form-group">
                                    <label class="control-label" for="experience_description">Briefly describe your experience</label>
                                    <textarea id="experience_description" name="experience_description"
                                        class="form-control" rows="3"
                                        placeholder="Role, organisation, duration, and key responsibilities...">{{old('experience_description')}}</textarea>
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row opnfrm_full">
                            <div class="floatingwrap">
                                <div class="form-group">
                                    <label class="group-label">Skills <small style="font-weight:400;color:#aaa;">(select all that apply)</small></label>
                                    <div class="hs-check-group">
                                        <label><input type="checkbox" name="skills[]" value="MS Office" autocomplete="off" /> MS Office (Word, Excel, PowerPoint)</label>
                                        <label><input type="checkbox" name="skills[]" value="Social media management" autocomplete="off" /> Social media management</label>
                                        <label><input type="checkbox" name="skills[]" value="Content writing / copywriting" autocomplete="off" /> Content writing / copywriting</label>
                                        <label><input type="checkbox" name="skills[]" value="Customer service or client interaction" autocomplete="off" /> Customer service or client interaction</label>
                                        <label><input type="checkbox" name="skills[]" value="Research and data entry" autocomplete="off" /> Research and data entry</label>
                                        <label><input type="checkbox" name="skills[]" value="Canva / basic graphic design" autocomplete="off" /> Canva / basic graphic design</label>
                                        <label><input type="checkbox" name="skills[]" value="Other" id="skillOtherCheck" autocomplete="off" /> Other</label>
                                    </div>
                                    <input type="text" id="otherSkillsInput" name="skills_other" class="form-control"
                                        placeholder="  Please specify your other skills..." value="{{old('skills_other')}}" />
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row opnfrm_full">
                            <div class="floatingwrap">
                                <div class="form-group">
                                    <label class="control-label" for="languages">Languages you are proficient in</label>
                                    <input id="languages" name="languages" type="text" class="form-control"
                                        placeholder="  e.g. English, Urdu, Arabic" value="{{old('languages')}}" />
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        {{-- ══ SHORT ANSWER QUESTIONS ═════════════════════════ --}}
                        <div class="hs-section-label" style="margin-top: 5px!important; margin-bottom:15px">Short Answer Questions</div>

                        <div class="row opnfrm_full">
                            <div class="floatingwrap">
                                <div class="form-group">
                                    <label class="control-label" for="why_hs">
                                        Why do you want to intern at HS Consultants? *
                                        <span class="field-hint">Max 200 words</span>
                                    </label>
                                    <textarea id="why_hs" name="why_hs" class="form-control" rows="4"
                                        placeholder="Tell us what draws you to this organisation and this role...">{{old('why_hs')}}</textarea>
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row opnfrm_full">
                            <div class="floatingwrap">
                                <div class="form-group">
                                    <label class="control-label" for="learning_goals">
                                        What do you hope to learn or achieve? *
                                        <span class="field-hint">Max 200 words</span>
                                    </label>
                                    <textarea id="learning_goals" name="learning_goals" class="form-control" rows="4"
                                        placeholder="Describe your learning goals and what success looks like for you...">{{old('learning_goals')}}</textarea>
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row opnfrm_full">
                            <div class="floatingwrap">
                                <div class="form-group">
                                    <label class="control-label" for="initiative_example">
                                        Describe a time you took initiative or solved a problem independently
                                        <span class="field-hint">Max 150 words</span>
                                    </label>
                                    <textarea id="initiative_example" name="initiative_example" class="form-control" rows="3"
                                        placeholder="This can be from academics, extracurriculars, or daily life...">{{old('initiative_example')}}</textarea>
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        {{-- ══ DOCUMENTS ══════════════════════════════════════ --}}
                        <div class="hs-section-label" style="margin-top: 5px!important; margin-bottom:15px">Documents</div>

                        <div class="row opnfrm_full">
                            <div class="floatingwrap" id="cvFileWrap">
                                <div class="form-group">
                                    <label class="control-label">Upload your CV / resume *</label>
                                    <label class="hs-file-trigger" for="cv_file" id="cvFileTrigger">
                                        <div class="hs-file-icon">
                                            <span class="glyphicon glyphicon-paperclip"></span>
                                        </div>
                                        <div class="hs-file-text">
                                            <strong>Choose file to upload</strong>
                                            PDF or Word format, max 5 MB
                                            <span class="hs-file-chosen" id="cvFileName"></span>
                                        </div>
                                    </label>
                                    <input id="cv_file" name="cv_file" type="file" accept=".pdf,.doc,.docx" />
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row opnfrm_full">
                            <div class="floatingwrap" id="pfFileWrap">
                                <div class="form-group">
                                    <label class="control-label">Upload your portfolio <small style="font-weight:400;color:#aaa;">(optional)</small></label>
                                    <label class="hs-file-trigger" for="portfolio_file" id="pfFileTrigger">
                                        <div class="hs-file-icon">
                                            <span class="glyphicon glyphicon-picture"></span>
                                        </div>
                                        <div class="hs-file-text">
                                            <strong>Choose file to upload</strong>
                                            PDF, image, or zip file, max 10 MB
                                            <span class="hs-file-chosen" id="pfFileName"></span>
                                        </div>
                                    </label>
                                    <input id="portfolio_file" name="portfolio_file" type="file"
                                        accept=".pdf,.doc,.docx,.zip,.png,.jpg,.jpeg" />
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row opnfrm_full">
                            <div class="floatingwrap">
                                <div class="form-group">
                                    <label class="control-label" for="source_of_visit">How did you hear about this internship?</label>
                                    <select id="source_of_visit" name="source_of_visit" class="form-control">
                                        <option value="">&nbsp; &nbsp; Select an option</option>
                                        <option value="Instagram / Social media"  {{old('source_of_visit')=='Instagram / Social media'?'selected':''}}>Instagram / Social media</option>
                                        <option value="University notice board"   {{old('source_of_visit')=='University notice board'?'selected':''}}>University notice board</option>
                                        <option value="Referred by someone"       {{old('source_of_visit')=='Referred by someone'?'selected':''}}>Referred by someone</option>
                                        <option value="LinkedIn"                  {{old('source_of_visit')=='LinkedIn'?'selected':''}}>LinkedIn</option>
                                        <option value="HS Consultants website"    {{old('source_of_visit')=='HS Consultants website'?'selected':''}}>HS Consultants website</option>
                                        <option value="Other"                     {{old('source_of_visit')=='Other'?'selected':''}}>Other</option>
                                    </select>
                                    <span class="hs-error-msg"></span>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="recaptcha" id="recaptcha">
                        <input type="hidden" name="social_source" value="{{request()->get('source')}}">
                        <input type="hidden" name="source_link" value="{{url()->current()}}">

                        <button type="submit" class="btn btn-default submit-btn" style="margin-top:0!important" id="submitInternshipBtn">
                            <span id="submitBtnText">Submit Application</span>
                            <span class="glyphicon glyphicon-menu-right pull-right"></span>
                        </button>

                        </div>{{-- end .rfrmbtm --}}
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
<div class="loader" id="internshipLoader" style="display:none;">
    <div class="sk-chase">
        <div class="sk-chase-dot"></div><div class="sk-chase-dot"></div>
        <div class="sk-chase-dot"></div><div class="sk-chase-dot"></div>
        <div class="sk-chase-dot"></div><div class="sk-chase-dot"></div>
    </div>
</div>

<script type="text/javascript" src="{{asset('assets/js/intlTelInput-jquery.min.js')}}"></script>
<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/10.9.1/sweetalert2.all.min.js"></script>
<script type="text/javascript" src="{{asset('assets/js/axios.min.js')}}"></script>

<script>
(function ($) {

    /* ── Phone (intlTelInput) ─────────────────────────── */
    var iti = $('#mobile_number').intlTelInput({
        preferredCountries: ['pk', 'ae', 'sa', 'us', 'ca'],
        initialCountry: 'auto',
        geoIpLookup: function (cb) {
            $.get('https://ipinfo.io', function () {}, 'jsonp').always(function (r) {
                cb((r && r.country) ? r.country : 'pk');
            });
        },
        utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.12/js/utils.min.js'
    });

    /* ── Show experience textarea ────────────────────── */
    $('[name="has_experience"]').on('change', function () {
        $('#expDescRow').toggle(this.value === 'yes');
    });

    /* ── Other skills reveal ─────────────────────────── */
    $('#skillOtherCheck').on('change', function () {
        $('#otherSkillsInput').toggle(this.checked);
        if (this.checked) $('#otherSkillsInput').focus();
    });

    /* ── File input — CV ─────────────────────────────── */
    $('#cv_file').on('change', function () {
        clearError('cvFileWrap');
        if (this.files && this.files.length) {
            var name = this.files[0].name;
            $('#cvFileName').text(name).show();
            $('#cvFileTrigger').addClass('has-file');
        } else {
            $('#cvFileName').hide();
            $('#cvFileTrigger').removeClass('has-file');
        }
    });

    /* ── File input — Portfolio ──────────────────────── */
    $('#portfolio_file').on('change', function () {
        clearError('pfFileWrap');
        if (this.files && this.files.length) {
            var name = this.files[0].name;
            $('#pfFileName').text(name).show();
            $('#pfFileTrigger').addClass('has-file');
        } else {
            $('#pfFileName').hide();
            $('#pfFileTrigger').removeClass('has-file');
        }
    });

    /* ── Clear error on input interaction ────────────── */
    $('#hsInternshipForm').on('input change', 'input, select, textarea', function () {
        var $wrap = $(this).closest('.floatingwrap');
        if ($wrap.hasClass('hs-error')) clearError($wrap.attr('id') || null, $wrap);
    });

    /* ── Helper: set / clear errors ─────────────────── */
    function setError(id, msg, $wrap) {
        var $w = $wrap || $('#' + id);
        $w.addClass('hs-error');
        $w.find('.hs-error-msg').first().text(msg);
    }
    function clearError(id, $wrap) {
        var $w = $wrap || $('#' + id);
        $w.removeClass('hs-error');
        $w.find('.hs-error-msg').first().text('');
    }

    /* ── Validation ──────────────────────────────────── */
    function validateForm() {
        // Clear all previous errors first
        $('.hs-intern-form .floatingwrap').removeClass('hs-error');
        $('.hs-intern-form .hs-error-msg').text('');

        var valid  = true;
        var $first = null;

        function fail($wrap, msg) {
            $wrap.addClass('hs-error');
            $wrap.find('.hs-error-msg').first().text(msg);
            if (!$first) $first = $wrap;
            valid = false;
        }
        function fieldWrap(id) {
            return $('#' + id).closest('.floatingwrap');
        }
        function radioWrap(name) {
            return $('[name="' + name + '"]').first().closest('.floatingwrap');
        }
        function words(str) {
            return $.trim(str).split(/\s+/).filter(Boolean).length;
        }

        /* Personal */
        if (!$.trim($('#first_name').val()))    fail(fieldWrap('first_name'),    'First name is required');
        if (!$.trim($('#last_name').val()))     fail(fieldWrap('last_name'),     'Last name is required');
        var email = $.trim($('#email').val());
        if (!email)                              fail(fieldWrap('email'), 'Email address is required');
        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email))
                                                 fail(fieldWrap('email'), 'Please enter a valid email address');
        if (!$('#mobile_number').intlTelInput('isValidNumber'))
                                                 fail(fieldWrap('mobile_number'), 'Please enter a valid phone number');
        if (!$.trim($('#city').val()))           fail(fieldWrap('city'),          'City of residence is required');

        /* Academic */
        if (!$.trim($('#university').val()))     fail(fieldWrap('university'),    'University / institution is required');
        if (!$.trim($('#degree_program').val())) fail(fieldWrap('degree_program'),'Degree program is required');
        if (!$('#year_of_study').val())          fail(fieldWrap('year_of_study'), 'Please select your year of study');

        /* Preferences */
        if (!$('#department').val())             fail(fieldWrap('department'),    'Please select a department');
        if (!$('[name="days_per_week"]:checked').val())
                                                 fail(radioWrap('days_per_week'), 'Please select your availability');

        /* Short answers */
        var whyHs = $.trim($('#why_hs').val());
        if (!whyHs)                              fail(fieldWrap('why_hs'), 'Please tell us why you want to intern at HS');
        else if (words(whyHs) > 200)             fail(fieldWrap('why_hs'), 'Please keep to 200 words or fewer (' + words(whyHs) + ' words)');

        var goals = $.trim($('#learning_goals').val());
        if (!goals)                              fail(fieldWrap('learning_goals'), 'Please describe your learning goals');
        else if (words(goals) > 200)             fail(fieldWrap('learning_goals'), 'Please keep to 200 words or fewer (' + words(goals) + ' words)');

        var initiative = $.trim($('#initiative_example').val());
        if (initiative && words(initiative) > 150)
                                                 fail(fieldWrap('initiative_example'), 'Please keep to 150 words or fewer (' + words(initiative) + ' words)');

        /* CV file */
        var cvInput = document.getElementById('cv_file');
        if (!cvInput.files || cvInput.files.length === 0) {
            fail($('#cvFileWrap'), 'Please upload your CV / resume');
        } else if (cvInput.files[0].size > 5 * 1024 * 1024) {
            fail($('#cvFileWrap'), 'CV file must be 5 MB or smaller');
        }

        /* Portfolio size */
        var pfInput = document.getElementById('portfolio_file');
        if (pfInput.files && pfInput.files.length > 0 && pfInput.files[0].size > 10 * 1024 * 1024) {
            fail($('#pfFileWrap'), 'Portfolio file must be 10 MB or smaller');
        }

        /* Scroll to first error */
        if ($first) {
            $('html, body').animate({ scrollTop: $first.offset().top - 80 }, 300);
        }
        return valid;
    }

    /* ── Submit ──────────────────────────────────────── */
    $('#hsInternshipForm').on('submit', function (e) {
        e.preventDefault();

        if (!validateForm()) return;

        var $btn = $('#submitInternshipBtn');
        $btn.prop('disabled', true);
        $('#submitBtnText').text('Submitting…');
        $('#internshipLoader').show();

        var formData = new FormData(this);
        formData.set('mobile_number', $('#mobile_number').intlTelInput('getNumber'));

        /*
         * ── API CALL ─────────────────────────────────────────────
         * TODO: replace '/api/internship/apply' with your endpoint.
         *
         * Payload keys sent:
         *   first_name, last_name, email, mobile_number, city,
         *   university, degree_program, year_of_study, cgpa, graduation_date,
         *   department, days_per_week,
         *   has_experience, experience_description,
         *   skills[] (array), skills_other, languages,
         *   why_hs, learning_goals, initiative_example,
         *   cv_file (File), portfolio_file (File),
         *   source_of_visit, recaptcha, social_source, source_link, _token
         */
        axios.post('/api/admin/internship/apply', formData, {
            headers: { 'X-CSRF-TOKEN': $('[name="_token"]').val() }
        })
        .then(function (response) {
            $('#internshipLoader').hide();
            $btn.prop('disabled', false);
            $('#submitBtnText').text('Submit Application');

            if (response.data && response.data.status === true) {
                Swal.fire({
                    icon: 'success',
                    title: 'Application Submitted!',
                    text: 'Thank you for applying. Shortlisted candidates will be contacted within 2 weeks.'
                }).then(function () {
                    document.getElementById('hsInternshipForm').reset();
                    $('#expDescRow').hide();
                    $('#otherSkillsInput').hide();
                    $('#cvFileName, #pfFileName').hide();
                    $('.hs-file-trigger').removeClass('has-file');
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Submission Failed',
                    text: (response.data && response.data.message) || 'Something went wrong. Please try again.'
                });
            }
        })
        .catch(function (error) {
            $('#internshipLoader').hide();
            $btn.prop('disabled', false);
            $('#submitBtnText').text('Submit Application');

            var html = '';
            if (error.response && error.response.status === 422 && error.response.data.errors) {
                $.each(error.response.data.errors, function (k, msgs) { html += '<p>' + msgs[0] + '</p>'; });
                Swal.fire({ icon: 'error', title: 'Validation Errors', html: html });
            } else {
                Swal.fire({
                    icon: 'error', title: 'Submission Failed',
                    text: (error.response && error.response.data && error.response.data.message)
                          || 'Something went wrong. Please try again.'
                });
            }
        });
    });

})(jQuery);
</script>

<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.sitekey') }}"></script>
<script>
grecaptcha.ready(function () {
    grecaptcha.execute('{{ config('services.recaptcha.sitekey') }}', { action: 'internship_form' })
        .then(function (token) { if (token) document.getElementById('recaptcha').value = token; });
});
</script>
@endpush
