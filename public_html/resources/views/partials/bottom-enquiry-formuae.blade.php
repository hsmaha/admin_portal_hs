@push('css')
<link rel="stylesheet" type="text/css" media="all"
    href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/10.9.1/sweetalert2.min.css" />
<style>
    .swal2-container {
        z-index: 106000000 !important;
    }

</style>
@endpush
<section>
    <div class="yCmsContentSlot right-panel home-form">
        <div class="yCmsComponent">
            <script type="text/javascript" src="https://www.google.com/recaptcha/api.js?hl=en"></script>
            <div class="openenq_form">
                <div class="col-md-6  no-space">
                    <div class="opn_left_img">
                        <img src="https://www.hsconsultants.net/assets/images/enuiry-form-uae.jpg"
                            class="speak_expert_img" width="100%" alt="">
                    </div>
                </div>
                <div class="col-md-6 rightfrm_cont no-space">
                    <div class="opnfrm lightbox_wrap">
                        <div class="form-lbnew_wrap">
                            <div class="lb-xclose" onclick="loadOpenEnquiryPopup('close');" style="display:none">
                                <span class="glyphicon glyphicon-remove"></span>
                            </div>
                            <div class="rfrmtop">
                                <div class="rfrmttl">Start your Degree with Murdoch University Dubai this Jan 2021</div>
                                <div class="rfrmsttl">Please enter your details below and we will call you back for
                                    confirmation.</div>
                            </div>
                            <div id="errorResp"></div>
                            <form id="hsDynamicEnquhsiryForm1" class="rfrmbtm clearfix hsEnquiryForm" id
                                action="{{route('enquiry.event')}}" method="post">
                                @csrf
                                <input type="hidden" id="event_id" name="event_id" value="2">
                                <input type="hidden" id="type" name="events" value="1">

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
                                            <input id="email" name="email" class=" form-control" required type="email"
                                                value="{{old('email')}}" /><label class="control-label " for="email">
                                                Email address*</label>
                                        </div>

                                    </div>
                                    <div class="floatingwrap ">
                                        <div class="form-group">
                                            <input id="mobile_number" name="mobile_number" required
                                                class=" form-control" type="number" value="{{old('mobile_number')}}"
                                                maxlength="11"
                                                data-fv-stringlength-message="Please enter valid mobiler number e.g 03001234567"
                                                minlength="11" /><label class="control-label " for="mobile_number">
                                                Mobile Number e.g 03001234567*</label>
                                        </div>

                                    </div>
                                </div>

                                <div class="row opnfrm_uname">
                                    <div class="floatingwrap ">
                                        <div class="form-group">
                                            <input id="last_qualification" required name="last_qualification"
                                                class=" form-control" type="text"
                                                value="{{old('last_qualification')}}" /><label class="control-label "
                                                for="firstName">
                                                Last education qualification*</label>
                                        </div>

                                    </div>
                                    <div class="floatingwrap ">
                                        <div class="form-group">
                                            <select id="is_done_ielts" required name="year_completion"
                                                class="form-control floatselect ui dropdown selection">
                                                @for ($year = date('Y'); $year > date('Y', strtotime('-20 years')); $year--)
                                                <option value={{$year}}>{{$year}}</option>
                                                @endfor
                                            </select>
                                            <label class="control-label " for="year_completion">
                                                Year of completion*</label>
                                        </div>

                                    </div>
                                </div>


                                <div class="row opnfrm_uname">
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


                                <div class="row opnfrm_uname">
                                    <div class="floatingwrap ">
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

                                    </div>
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
                                    <!-- <div class="floatingwrap " id="any_referral_comment" style="display:none;">
                                        <div class="form-group">
                                            <select id="user_id" required name="user_id"
                                            class="form-control floatselect ui dropdown selection">
                                                <option value="" selected="selected">Select Referral Counselor</option>
                                                {{-- @forelse ($counselors as $counselor)
                                                    <option value="{{$counselor->id}}">{{$counselor->name}}</option>
                                                @empty
                                                @endforelse --}}
                                            </select>
                                        </div>
                                    </div> -->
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
                                </div>

                                <input type="hidden" id="social_source" name="social_source"
                                    value="{{request()->get('source')}}">
                                <button type="submit" class="btn btn-default"><span>Submit Now</span><span
                                        class="glyphicon glyphicon-menu-right pull-right"></span></button>
                            </form>
                        </div>
                    </div>
                    <div class="mobile_verification" style="display:none;">
                        <div class="mobconf_ovrly" id="socialOverlay"></div>
                        <div class="modal social-modal shrt-lbox1 otp-verify" tabindex="-1 " role="dialog"
                            style="display:block;">
                            <div class="modal-dialog " role="document ">
                                <div>
                                    <button type="button" class="close " data-dismiss="modal " aria-label="Close"
                                        onclick="giveSocialPopUp('moblie-close');">
                                        <span class="glyphicon">&#xe014;</span>
                                    </button>
                                    <div class="modal-content shrt-lbox">
                                        <div class="modal-header ">
                                            <h5 class="modal-title" id="mobile_verifcation_name">
                                                It seems we have a different mobile number for you. Would you like to
                                                use this mobile number instead?
                                            </h5>
                                        </div>
                                        <div class="rfrmbtm mob_cnf">
                                            <a href="javascript:void(0)" onclick="saveUpdatedMobileNumber();"
                                                class="btn btn-default"><span> OK</span><span
                                                    class="glyphicon glyphicon-menu-right pull-right"></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" value="" id="close_verification" />
                        <input type="hidden" value="" id="no_close_verification" />
                    </div>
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
<script>
document.getElementById("province_id").addEventListener("change", function () {
            const provinceValue = this.value; // Get selected value
            const branchDropdown = document.getElementById("branchDropdown");

            
            if (provinceValue === "3") { // Check if 'Karachi' is selected
                branchDropdown.style.display = "block"; 

            }else if(provinceValue === "10") {
                branchDropdown.style.display = "block"; 

            } else {
                branchDropdown.style.display = "none"; 
            }
        });

</script>
<script type="text/javascript" src="{{asset('assets/js/formValidation.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/js/formValidationbootstrap.min.js')}}"></script>
<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/10.9.1/sweetalert2.all.min.js"></script>
<script type="text/javascript" src="{{asset('assets/js/axios.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/js/scripts.js')}}"></script>

@endpush
