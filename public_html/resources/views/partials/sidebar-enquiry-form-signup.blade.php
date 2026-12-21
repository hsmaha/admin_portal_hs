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
                        <div class="rfrmttl">FILL OUT THE GIVEN FORM</div>
                    </div>
                    <form id="hsDynamicEnquiryForm" class="rfrmbtm clearfix hsEnquiryForm"
                        action="{{route('enquiry.event')}}" method="post">
                        @csrf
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
                                    <input id="email" name="email" class=" form-control" required type="email"
                                        value="{{old('email')}}" /><label class="control-label " for="email">
                                        Email address*</label>
                                </div>

                            </div>
                            <div class="floatingwrap ">
                                <div class="form-group">
                                    <input id="mobile_number" name="mobile_number" required type="tel" />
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
                            <div class="floatingwrap " id="eduDropdown">
                                <div class="form-group">
                                    <input id="last_qualif" required name="last_qualif"
                                    class=" form-control" type="text" value="{{old('last_qualif')}}" />
                                       <label class="control-label" for="firstName">
                                       Last education qualification*</label>
                                </div>
                            </div>

                            {{-- <div class="floatingwrap ">
                                <div class="form-group">
                                    <input id="last_qualification" required name="last_qualification"
                                        class=" form-control" type="text" value="{{old('last_qualification')}}" /><label
                                        class="control-label " for="firstName">
                                        Last education qualification*</label>
                                </div>

                            </div> --}}
                        </div>
                        <div class="row opnfrm_uname">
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
                        </div>

                        <input type="hidden" name="is_redirect" value="true">
                        <input type="hidden" name="type" value="qrcode">
                        <input type="hidden" name="qrcode_id" value="{{$qrcode->id}}">

                        <div class="row opnfrm_uname">
                            <div class="floatingwrap ">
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
                                        </select>
                                        <label class="control-label required" for="source_of_visit">
                                            How did your hear about HS?</label>
                                    </div>

                                </div> 
                                <!-- <div class="floatingwrap " id="any_referral_comment" style="display:none;">
                                    <div class="form-group">
                                        <select id="user_id" required class="form-control ">
                                            <option value="" selected="selected">Select Referral Counselor</option>
                                            {{-- @forelse ($counselors as $counselor)
                                            @if( $counselor->is_avatar_public) --}}
                                            <option value="$counselor->id}}" data-imagesrc="$counselor->avatar}}"
                                                data-description="$counselor->name}}"></option>
                                            {{-- @else --}}
                                            <option value="$counselor->id}}"
                                                data-imagesrc=" Avatar::create($counselor->name)->toBase64() }}"
                                                data-description="$counselor->name}}"></option>
                                            {{-- @endif --}}
                                            {{-- @empty --}}
                                            {{-- @endforelse --}}
                                        </select>
                                        <input type="hidden" name="user_id" class="user_id">
                                    </div>
                                </div> -->
                            </div>
                        </div>
                        {{--  <div class="row opnfrm_uname">
                            <div class="floatingwrap ">
                                <div class="form-group">
                                    <select id="location" required name="location"
                                        class="form-control floatselect ui fluid dropdown ">
                                        <option value="" selected="selected">
                                            Select</option>
                                        <option value="Karachi" @if($location=="karachi" ) selected @endif>Karachi
                                        </option>
                                        <option value="Hyderabad">Hyderabad</option>
                                        <option value="Lahore" @if($location=="lahore" ) selected @endif>Lahore</option>
                                        <option value="Islamabad" @if($location=="islamabad" ) selected @endif>Islamabad
                                        </option>
                                        <option value="Other">Other</option>
                                    </select><label class="control-label required" for="officeName">
                                        Where are you located?</label>
                                </div>

                            </div>
                        </div>  --}}
                        <div class="row opnfrm_uname">
                            <div class="floatingwrap " id="edu2Dropdown" style="display: none">
                                <div class="form-group">
                                    <input id="last_qualification" required name="last_qualification"
                                     class=" form-control" type="text" value="{{old('last_qualification')}}" />
                                        <label class="control-label" for="firstName">
                                        Last education qualification*</label>
                                </div>
                            </div>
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
<script type="text/javascript" src="{{asset('assets/js/jquery.ddslick.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/js/formValidation.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/js/formValidationbootstrap.min.js')}}"></script>
<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/10.9.1/sweetalert2.all.min.js"></script>
<script type="text/javascript" src="{{asset('assets/js/axios.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/js/scripts.js')}}"></script>
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.sitekey') }}"></script>
<script>
    grecaptcha.ready(function () {
        grecaptcha.execute('{{ config('
            services.recaptcha.sitekey ') }}', {
                action: 'qrcode_form'
            }).then(function (token) {
            if (token) {
                document.getElementById('recaptcha').value = token;
            }
        });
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
            } else if (provinceValue === "10") { // Check if 'Karachi' is selected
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
<script>
    $('#user_id').ddslick({
        width: 300,
        height: 200,
        onSelected: function (data) {
            var userId = data.selectedData.value;
            $('.user_id').val(userId);
        }
    });
    $('#hsDynamicEnquiryForm')
        .find('[name="mobile_number"]')
        .intlTelInput({
            onlyCountries: ["pk"],
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.12/js/utils.min.js"
        });

</script>
@endpush
