<link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/intlTelInput.min.css')}}" />
<div class="right-panel">
    <div class="floating-div">
        <div class="yCmsComponent floating-div-style">
            <script type="text/javascript" src="../../../../www.google.com/recaptcha/apifef7.js?hl=en"></script>
            <div class="opnfrm lightbox_wrap">
                <div class="form-lbnew_wrap">
                    <div class="lb-xclose" onclick="loadOpenEnquiryPopup('close');" style="display:none">
                        <span class="glyphicon glyphicon-remove"></span>
                    </div>
                    <div class="rfrmtop">
                        @include('partials.alerts')

                        <div class="rfrmttl">Interested in Studying in Australia and NewZealand?</div>
                        <div class="rfrmsttl">Enter your details below and we'll call you back when it suits you.</div>
                    </div>
                    <form id="hsDynamicEnquiryForm" class="rfrmbtm clearfix hsEnquiryForm "
                        action="{{route('ucas.submit')}}" method="post">
                        @csrf
                        <input type="hidden" name="event_id" value="68">
                        <input type="hidden" name="type" value="event">
                        <div class="row opnfrm_uname">
                            <div class="floatingwrap ">
                                <div class="form-group">
                                    <input id="firstName" name="first_name" required class=" form-control" type="text"
                                        value="{{old('first_name')}}" /><label class="control-label " for="firstName">
                                        First name*</label>
                                </div>

                            </div>
                            <div class="floatingwrap ">
                                <div class="form-group">
                                    <input id="last_name" name="last_name" required class=" form-control" type="text"
                                        value="{{old('last_name')}}" /><label class="control-label " for="lastName">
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
                                        <option value="1">Islamabad</option>
                                        <option value="1">Rawalpindi</option>
                                        <option value="3">Karachi</option>
                                        <option value="2">Lahore</option>
                                        
                                        
                                        
                                        <option value="10">Hyderabad</option>
                                        
                                        
                                       <option value="6">Faislabad</option>
                                                <option value="7">Gujranwala</option>
                                                <option value="8">Sheikhupura</option>
                                                <option value="9">Sialkot</option>
                                                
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

                                    <div class="floatingwrap " id="eduDropdown" >
                                        <div class="form-group">
                                            <input id="last_qualif" required name="last_qualif"
                                             class=" form-control" type="text" value="{{old('last_qualif')}}" />
                                                <label class="control-label" for="firstName">
                                                Last education qualification*</label>
                                        </div>
                                    </div>
                                </div>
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
                                    <!-- <select id="counselling_mode" required name="counselling_mode"
                                        class="form-control floatselect ui dropdown selection">
                                       <option value="" selected>Select</option>
                                       <option value="In-Person">In-Person</option>
                                       <option value="Virtual Counselling">Virtual Counselling</option>
                                    </select>
                                    <label class="control-label " for="counselling_mode">
                                        Preferred mode of counselling *</label> -->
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
                                   <!--  <select id="program" required name="program"
                                        class="form-control floatselect ui dropdown selection">
                                       <option value="" selected>Select</option>
                                        <option value="Foundation">Foundation</option>
                                        <option value="Diploma">Diploma</option>
                                        <option value="Pre Master's">Pre Masters</option>
                                        <option value="Bachelor's">Bachelors</option>
                                        <option value="Master's">Masters</option>
                                    </select><label class="control-label required" for="program">
                                        Preferred study level</label>-->
                                </div>
                            </div> 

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
                        <button type="submit" class="btn btn-default submit-btn" id="submitLeadButton"><span>Submit Now</span><span
                                class="glyphicon glyphicon-menu-right pull-right"></span></button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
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
            }else {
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
