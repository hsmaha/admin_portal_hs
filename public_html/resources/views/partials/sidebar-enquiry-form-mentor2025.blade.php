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
                        <h3>REGISTER NOW!</h3>
                        <div class="rfrmsttl">Enter your details below:</div>
                    </div>
                    <form id="hsDynamicEnquiryForm" class="rfrmbtm clearfix hsEnquiryForm common-form-style"
                        action="">
                        @csrf
                        <input type="hidden" name="event_id" value="70">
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
                                      
                                      <input id="province_id" required name="province_id"
                                             class=" form-control" type="text" value="Karachi" readonly/>
                                         
                                            <label class="control-label " for="province_id">City*</label>
                                        </div>
                                    </div>

                                    

                                    <div class="floatingwrap " >
                                        <div class="form-group">
                                            <input id="NIC" required name="NIC" pattern="\d{13}" maxlength="13"
                                             class=" form-control" type="text" value="{{old('NIC')}}" />
                                                <label class="control-label" for="NIC">
                                                NIC/Smart Card (without dash)*</label>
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
                                            <option value="Matric">Matric</option>
                                            <option value="Matric">Intermediate</option>
                                            <option value="Matric">O Levels</option>
                                            <option value="AS">AS</option>
                                            <option value="A2">A2</option>
                                            <option value="Bachelors">Bachelors</option>
                                                    
                                    </select><label class="control-label required" for="source_of_visit">
                                   Current education</label>
                                    </div>
                                </div>

                                 {{-- <div class="floatingwrap"  id="branchDropdown" style="display: none;">
                                        <div class="form-group">
                                        <select id="semester" required name="semester"
                                        class="form-control floatselect ui fluid dropdown selection">
                                        <option value="" disabled selected>Select your current Semester</option>
                                        <option value="4">Gulshan-e-Iqbal Branch Karachi</option>
                                        <option value="3">DHA Branch Karachi</option>
                                    </select>
                                            <label class="control-label" for="semester">Office location for your convenience*</label>
                                        </div>
                                </div> --}}
                                <div class="floatingwrap">
                                <div class="form-group">
                                    <div id="branchDropdown" style="display: none;">
                                        <select id="semester" required name="semester"
                                        class="form-control floatselect ui fluid dropdown selection">
                                        <option value="" disabled selected>Select</option>
                                        <option value="1st Semester">1st Semester</option>
                                        <option value="2nd Semester">2nd Semester</option>
                                        <option value="3rd Semester">3rd Semester</option>
                                        <option value="4th Semester">4th Semester</option>
                                        <option value="5th Semester">5th Semester</option>

                                        <option value="6th Semester">6th Semester</option>
                                        <option value="7th Semester">7th Semester</option>
                                        <option value="8th Semester">8th Semester</option>

                                    </select>
                                    <label class="control-label" for="semester">Select your current semester*</label>
                                </div>
                                <div id="eduDropdown">
                                    <input id="institute" required name="institute"
                                    class="form-control" type="text" value="{{old('institute')}}" />
                                    <label class="control-label" for="institute">Institute (University/College)*</label>
                                </div>
                                </div>
                            </div> 

                        </div>
                         <div class="row opnfrm_uname">
                                    <div class="floatingwrap ">
                                        <div class="form-group">
                                      
                                      <input id="address" required name="address"
                                             class=" form-control" type="text" value="{{old('address')}}"/>
                                            <label class="control-label " for="address">Address*</label>
                                        </div>
                                    </div>

                                    <div class="floatingwrap " >
                                        <div class="form-group">
                                            <input id="DOB" required name="DOB"
                                             class=" form-control" type="date" value="{{old('DOB')}}" />
                                                <label class="control-label" for="DOB">
                                                Date of birth*</label>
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
                                                <option value="Friends and Family">Friends and Family</option>
                                                <option value="Others">Others</option>
                                                <option value="SMS">SMS</option>

                                    </select><label class="control-label required" for="source_of_visit">
                                        How did your hear about HS?</label>
                                </div>

                            </div> 
                            <div class="floatingwrap " id="edu2Dropdown" style="display: none">
                                        <div class="form-group" >
                                            <input id="institute2" required name="institute2"
                                             class=" form-control" type="text" value="{{old('institute')}}" />
                                                <label class="control-label" for="institute2">
                                                Institute (University/College)*</label>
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
                    
                        <p style="color: red;">*Once you fill this form our representative will contact you for Interview.</p>
                        <p style="color: red;">*On Selection you will receive a confirmation email with Account details to deposit your fee.</p>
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
const studyLevelSelect = document.getElementById("study_level");
    const semesterSelect = document.getElementById("semester");
    const branchDropdown = document.getElementById("branchDropdown");
    const eduDropdown = document.getElementById("eduDropdown");
    const edu2Dropdown = document.getElementById("edu2Dropdown");

    // Define the core logic function
    function updateDropdownVisibility() { 
        const eduValue = studyLevelSelect.value; 

        if (eduValue === "Bachelors") { 
            // 1. Show the branch dropdowns
            branchDropdown.style.display = "block"; 
            if (edu2Dropdown) edu2Dropdown.style.display = "block"; // Safely check for edu2Dropdown
            if (eduDropdown) eduDropdown.style.display = "none"; 

            // 2. Make the semester field REQUIRED
            if (semesterSelect) {
                semesterSelect.required = true;
            }
        } else {
            // 1. Hide the branch dropdowns
            branchDropdown.style.display = "none"; 
            if (edu2Dropdown) edu2Dropdown.style.display = "none"; 
            if (eduDropdown) eduDropdown.style.display = "block"; 

            // 2. Remove the required attribute and reset its value
            if (semesterSelect) {
                semesterSelect.required = false;
                semesterSelect.value = ""; // Clear selection to prevent submitting an empty/invalid value
            }
        }
    }

    // Attach the handler to the change event
    if (studyLevelSelect) { 
        studyLevelSelect.addEventListener("change", updateDropdownVisibility);
    }

    // Run once on load to handle pre-filled forms or initial state
    updateDropdownVisibility();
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
<script>
$('#hsDynamicEnquiryForm').on('submit', function(e) {
  e.preventDefault();

  // 1. Disable the button and show a "Submitting..." state
  const submitButton = $('#submitLeadButton');
  submitButton.prop('disabled', true).find('span:first').text('Submitting...'); 

  $.ajax({
    url: "{{ route('mentorreg.submit') }}",
    method: "POST",
    data: $(this).serialize(),
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    success: function(response) {
      if (response.status === 200) {
        Swal.fire({
          icon: 'success',
          title: 'Success!',
          text: response.message
        });
        $('#hsDynamicEnquiryForm')[0].reset();
      } else if (response.status === 422) {
        let errors = Object.values(response.errors).flat().join('<br>');
        Swal.fire({
          icon: 'error',
          title: 'Oops...',
          html: errors
        });
      }
    },
    error: function(xhr) {
      Swal.fire('Error', 'Server error occurred.', 'error');
    },
    complete: function() {
      // 2. Re-enable the button and reset text after the request is finished (success or error)
      submitButton.prop('disabled', false).find('span:first').text('Submit Now'); 
    }
  });
});
</script>

@endpush
