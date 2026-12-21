@push('css')
<link rel="stylesheet" type="text/css" media="all"
    href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/10.9.1/sweetalert2.min.css" />
<link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/intlTelInput.min.css')}}" />
<style>
    .swal2-container {
        z-index: 106000000 !important;
    }

</style>
@endpush
<section style="    width: 100%;     background: #f7f7f7;">
    <div class="row">
        <div class="col-md-6  nmbrs ">
            <div class="row">
                <div class="col-xs-6 col-sm-6">
                    <div class="coutrbox ">
                        <i class="fa fa-university"></i>
                        <h1>100</h1>
                        <h3>Top Universities</h3>
                    </div>
                </div>
              <div class="col-xs-6 col-sm-6">
                    <div class="coutrbox ">
                        <i class="fa fa-university"></i>
                        <h1>11,632</h1>
                        <h3>Happy Students </h3>
                    </div>
                </div>
                <div class="col-xs-6 col-sm-6">
                    <div class="coutrbox ">
                        <i class="fa fa-graduation-cap"></i>
                        <h1>50%</h1>
                        <h3>Scholarships</h3>
                    </div>
                </div>
                <div class="col-xs-6 col-sm-6">
                    <div class="coutrbox ">
                        <i class="fa fa-graduation-cap"></i>
                        <h1>35M </h1>
                        <h3>Scholarships Offered</h3>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-md-6 rightfrm_cont no-space">
            <div class="opnfrm lightbox_wrap">
                <div class="form-lbnew_wrap">
                    <div class="lb-xclose" onclick="loadOpenEnquiryPopup('close');" style="display:none">
                        <span class="glyphicon glyphicon-remove"></span>
                    </div>
                    <div class="rfrmtop">
                        <div class="rfrmttl">Interested in studying abroad with HS?</div>
                        <div class="rfrmsttl">Enter your details below and we'll call you back when it suits you.</div>
                    </div>
                    <div id="errorResp"></div>
                    <form id="hsDynamicEnquiryForm" class="rfrmbtm clearfix hsEnquiryForm "
                        action="{{route('enquiry.submit')}}" method="post">
                        {{-- <input type="hidden" name="event_id" value="{{$eventId}}"> --}}
                        <input type="hidden" name="type" value="event">
                        @csrf

                        <h2 style="color: #2a61ff;">Register Now</h2>
                        <div class="row opnfrm_uname">
                            <div class="floatingwrap ">
                                <div class="form-group">
                                    <input id="firstName" name="first_name" required class=" form-control"
                                        type="text" value="{{old('first_name')}}" /><label
                                        class="control-label " for="firstName">
                                        First name*</label>
                                </div>

                            </div>
                            <div class="floatingwrap ">
                                <div class="form-group">
                                    <input id="last_name" name="last_name" required class=" form-control"
                                        type="text" value="{{old('last_name')}}" /><label class="control-label "
                                        for="lastName">
                                        Last name*</label>
                                </div>
                            </div>
                        </div>


                        <div class="row opnfrm_uname">
                            <div class="floatingwrap ">
                                <div class="form-group">
                                    <input id="mobile_number" name="mobile_number" required type="tel"
                                        value="{{old('mobile_number')}}" />
                                </div>
                            </div>
                            <div class="floatingwrap ">
                                <div class="form-group">
                                    <input id="email" name="email" class=" form-control" required type="email"
                                        value="{{old('email')}}" /><label class="control-label " for="email">
                                        Email address*</label>
                                </div>
                            </div>
                        </div>


                        <div class="row opnfrm_uname">
                            <div class="floatingwrap ">
                                <div class="form-group">
                                <select id="province_id" required name="province_id"
                                class="form-control floatselect ui fluid dropdown selection">
                                <option value="" disabled selected>Select a City</option>
                                <option value="3">Karachi</option>
                                <option value="2">Lahore</option>
                                <option value="1">Islamabad</option>
                                <option value="6">Faislabad</option>
                                <option value="7">Gujranwala</option>
                                <option value="8">Sheikhupura</option>
                                <option value="9">Sialkot</option>
                                <option value="10">Hyderabad</option>
                                {{-- @forelse ($provinces as $province)
                                <option value="{{$province->id}}">{{$province->name}}</option>
                                @empty
                                @endforelse --}}
                            </select>
                                    <label class="control-label " for="province_id">City*</label>
                                </div>
                            </div>

                            <div class="floatingwrap "  id="branchDropdown" style="display: none;">
                                <div class="form-group">
                                <select id="branch_id" required name="branch_id"
                                class="form-control floatselect ui fluid dropdown selection">
                                <option value="" disabled selected>Select a Branch</option>
                                <option value="4">Gulshan-e-Iqbal Branch Karachi</option>
                                <option value="3">DHA Branch Karachi</option>
                            </select>
                                    <label class="control-label" for="branch_id">Office location for your convenience*</label>
                                </div>
                            </div>

                            <div class="floatingwrap " id="eduDropdown" style="padding-left:19px">
                                <div class="form-group">
                                    <input id="last_qualif" required name="last_qualif"
                                     class=" form-control" type="text" value="{{old('last_qualif')}}" />
                                        <label class="control-label" for="firstName">
                                        Last education qualification*</label>
                                </div>
                            </div>
                        </div>


                        <!-- <div class="row opnfrm_uname">
                            <div class="floatingwrap ">
                                <div class="form-group">
                                    <select id="is_done_ielts" required name="year_completion"
                                        class="form-control floatselect ui dropdown selection">
                                      
                                        <option value=$year}}>$year}}</option>
                                        {{-- @endfor --}}
                                    </select>
                                    <label class="control-label " for="year_completion">
                                        Year of completion*</label>
                                </div>
                            </div>
                            <div class="floatingwrap ">
                                <div class="form-group">
                                    <select id="is_done_ielts" required name="is_done_ielts"
                                        class="form-control floatselect ui dropdown selection">
                                        <option value="" selected="selected">Select</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>

                                    </select><label class="control-label required" for="is_done_ielts">
                                        Have you done IELTS?</label>
                                </div>
                            </div>

                        </div> -->


                        <div class="row opnfrm_uname">
                            <div class="floatingwrap ">
                                    <div class="form-group">
                                                <select id="study_level" required name="study_level"
                                                    class="form-control floatselect ui dropdown selection">
                                                    <option value="" selected="selected">
                                                Select</option>
                                            <option value="Postgraduate">Postgraduate</option>
                                            <option value="Undergraduate">Undergraduate</option>
                                            <option value="Foundation">Foundation</option>
                                            <option value="Diploma">Diploma</option>
                                            <option value="Pre Masters">Pre Masters</option>
                                        </select><label class="control-label required" for="source_of_visit">
                                        Preferred study level</label>
                                        
                                    </div>
                            </div>
                                <div class="floatingwrap ">
                                    <div class="form-group">

                                        <select id="study_destination" required name="study_destination[]"
                                            class="form-control floatselect ui fluid dropdown selection" multiple>
                                            <option value="" selected="selected">Select</option>
                                            @forelse (\App\Country::all() as $country)
                                            <option value="{{$country->name}}">{{$country->name}}</option>
                                            @empty
                                            @endforelse

                                        </select><label class="control-label required" for="study_destination">
                                            Preferred study destination</label>
                                    </div>
                                   
                                </div>
                                <!-- <div class="floatingwrap ">
                                    <div class="form-group">
                                        <select id="preferedStudyDestination" required name="study_sponsor"
                                            class="form-control floatselect ui dropdown selection">
                                            <option value="" selected="selected">
                                                Select</option>
                                            <option value="Parents">Parents</option>
                                            <option value="Self">Self</option>
                                            <option value="Uncle/Aunt">Uncle/Aunt</option>
                                            <option value="Brother/Sister">Brother/Sister</option>
                                            <option value="Other">Other</option>
                                        </select><label class="control-label required" for="study_sponsor">
                                            Who will sponsor your studies?</label>
                                    </div>
                                </div> -->
                        </div>
                        
                        <div class="row opnfrm_uname">
                            <div class="floatingwrap ">
                                <div class="form-group">
                                    <select id="source_of_visit" required name="source_of_visit"
                                        class="form-control floatselect ui dropdown selection">
                                        <option value="" selected="selected">
                                            Select</option>
                                          
                                        <option value="Referral">Referral</option>
                                        <option value="Instagram">Instagram</option>
                                        <option value="Facebook">Facebook</option>
                                        <option value="Linkedin">Linkedin</option>
                                        <option value="Youtube">Youtube</option>
                                        <option value="Google">Google</option>
                                        <option value="Friends and Family">Friends and Family</option>
                                        <option value="SMS">SMS</option>
                                        <option value="Sign Board">Sign Board</option>
                                        <option value="Linkedin">Linkedin</option> 
                                        <option value="YouTube">YouTube</option> 
                                        <option value="TikTok">TikTok</option> 
                                        <option value="SnapChat">SnapChat</option> 
                                        <option value="Others">Others</option>
                            </select><label class="control-label required" for="source_of_visit">
                                How did your hear about HS?</label>
                                        
                                </div>

                            </div> 

                            <div class="floatingwrap " id="edu2Dropdown" style="display: none">
                                <div class="form-group">
                                    <input id="last_qualification" required name="last_qualification"
                                     class=" form-control" type="text" value="{{old('last_qualification')}}" />
                                        <label class="control-label" for="firstName">
                                        Last education qualification*</label>
                                </div>
                            </div>
                            <!-- <div class="floatingwrap " id="any_referral_comment" style="display:none;">
                                <div class="form-group">
                                    <select id="user_id" required name="user_id"
                                        class="form-control floatselect ui dropdown selection">
                                        <option value="" selected="selected">Select Referral Counselor</option>
                                    </select>
                                </div>
                            </div> -->
                        </div>
                        <input type="hidden" name="recaptcha" id="recaptcha">
                        <input type="hidden" id="social_source" name="social_source"
                            value="{{request()->get('source')}}">
                        <input type="hidden" name="source_link" value="{{url()->current()}}">
                        <button type="submit" class="btn btn-default" id="submitLeadButton"><span>Submit Now</span><span
                                class="glyphicon glyphicon-menu-right pull-right"></span></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@push('js')
<div class="loader">
    <div class="sk-chase">
        <div class="sk-chase-dot"></div>
        <div class="sk-chase-dot"></div>
        <div class="sk-chase-dot"></div>
        <div class="sk-chase-dot"></div>
        <div class="sk-chase-dot"></div>
        <div class="sk-chase-dot"></div>
    </div>
</div>
<script type="text/javascript" src="{{asset('assets/js/intlTelInput-jquery.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/js/formValidation.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/js/formValidationbootstrap.min.js')}}"></script>
<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/10.9.1/sweetalert2.all.min.js"></script>
<script type="text/javascript" src="{{asset('assets/js/axios.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/js/scripts.js')}}"></script>
<script>
    var iti = $('#hsDynamicEnquiryForm')
        .find('[name="mobile_number"]')
        .intlTelInput({
            preferredCountries: ['pk', 'ae', 'sa', 'us', 'ca'],
            initialCountry: "auto",
            geoIpLookup: function (callback) {
                $.get('https://ipinfo.io', function () {}, "jsonp").always(function (resp) {
                    var countryCode = (resp && resp.country) ? resp.country : "us";
                    callback(countryCode);
                });
            },
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.12/js/utils.min.js"
        });

        document.getElementById("province_id").addEventListener("change", function () {
            const provinceValue = this.value; // Get selected value
            const branchDropdown = document.getElementById("branchDropdown");
            const eduDropdown = document.getElementById("eduDropdown");
            const edu2Dropdown = document.getElementById("edu2Dropdown");

            
            if (provinceValue === "3") { // Check if 'Karachi' is selected
                branchDropdown.style.display = "block"; // Show branch dropdown
                edu2Dropdown.style.display = "block"; 
                eduDropdown.style.display = "none"; 
            }else if(provinceValue === "10") {
                    branchDropdown.style.display = "block"; // Show branch dropdown
                    edu2Dropdown.style.display = "block"; 
                    eduDropdown.style.display = "none"; 
            } else {
                branchDropdown.style.display = "none"; // Hide branch dropdown
                edu2Dropdown.style.display = "none"; // Show branch dropdown
                eduDropdown.style.display = "block"; // Show branch dropdown
            }
        });
 
</script>
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.sitekey') }}"></script>
<script>
    grecaptcha.ready(function () {
        grecaptcha.execute('{{ config('services.recaptcha.sitekey') }}', {
                action: 'website_form'
            }).then(function (token) {
            if (token) {
                document.getElementById('recaptcha').value = token;
            }
        });
    });

</script>

@endpush
