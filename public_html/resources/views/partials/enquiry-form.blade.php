<div class="col-md-6 rightfrm_cont no-space">
    <div class="opnfrm lightbox_wrap">
        <div class="form-lbnew_wrap">
            <div class="lb-xclose" onclick="loadOpenEnquiryPopup('close');" style="display:none">
                <span class="glyphicon glyphicon-remove"></span>
            </div>
            <div class="rfrmtop">
                @include('partials.alerts')
                <div class="rfrmttl">Interested&#x20;in&#x20;studying&#x20;abroad&#x20;with&#x20;HS&#x3f;</div>
                <div class="rfrmsttl">
                    Enter&#x20;your&#x20;details&#x20;below&#x20;and&#x20;we&#x27;ll&#x20;call&#x20;you&#x20;back&#x20;when&#x20;it&#x20;suits&#x20;you.
                </div>
            </div>
            @include('partials.alerts')
            <form id="hsDynamicEnquiryForm" class="rfrmbtm clearfix hsEnquiryForm" action="{{route('enquiry.submit')}}"
                method="post">
                @csrf
                <div class="row opnfrm_uname">
                    <div class="floatingwrap ">
                        <div class="form-group">
                            <input id="firstName" required name="first_name" class=" form-control" type="text"
                                value="{{old('first_name')}}" /><label class="control-label " for="firstName">
                                First name*</label>
                        </div>
                        <div class="help-block"><span class="errmsg">We'd love to know your name!</span> <span
                                class="glyphicon"></span></div>
                    </div>
                    <div class="floatingwrap ">
                        <div class="form-group">
                            <input id="lastName" required name="last_name" class=" form-control" type="text"
                                value="{{old('last_name')}}" /><label class="control-label " for="lastName">
                                Last name*</label>
                        </div>
                        <div class="help-block"><span class="errmsg">Please enter your last name</span> <span
                                class="glyphicon"></span></div>
                    </div>
                </div>
                <div class="floatingwrap opnfrm_email ">
                    <div class="form-group">
                        <input id="emailId" name="email" required class=" form-control" type="text"
                            value="{{old('email')}}" /><label class="control-label " for="emailId">
                            Email address*</label>
                    </div>
                    <div class="help-block"><span class="errmsg">We need an email we can contact you on</span> <span
                            class="glyphicon"></span></div>
                </div>
                <div class="row posrel">
                    <div class="col-md-4 col-xs-3 no-space">
                        <div class="floatingwrap ccode rfrmsuc">
                            <div class="form-group">
                                <input id="dialCode" name="dialCode" required class=" form-control" readonly="readonly"
                                    type="text" value="+92" /><label class="control-label tpzro hdn_lbl" for="dialCode">
                                    Dial code*</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 col-xs-9 no-space ">
                        <div class="floatingwrap ">
                            <div class="form-group">
                                <input id="phoneNo" name="mobile_number" required class=" form-control" type="text"
                                    value="{{old('mobile_number')}}" autocomplete="off" /><label class="control-label "
                                    for="phoneNo">
                                    Mobile number*</label>
                            </div>
                            <div class="help-block">
                                <span class="errmsg">
                                    <span id="phn_null">Please enter a valid phone number</span>
                                    <span id="phn_len">Please check the number – it should be 10 digits with no
                                        spaces.</span>
                                </span>
                                <span class="glyphicon"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row opnfrm_stdycntry">
                    <div class="floatingwrap frmdpdn selcntry ">
                        <div class="form-group">
                            @php
                            $countries = \App\Country::all();
                            @endphp
                            <select id="preferedStudyDestination" required name="study_destination"
                                class="form-control floatselect ui dropdown selection">
                                <option value="" selected="selected">
                                    Please select</option>

                                @foreach ($countries as $country)
                                <option value="{{$country->name}}" @if(old('study_destination')==$country->name)
                                    selected @endif>{{$country->name}}</option>
                                @endforeach

                            </select><label class="control-label required" for="preferedStudyDestination">
                               Preferred study destination</label>
                        </div>
                        <div class="help-block"><span class="errmsg">Got any ideal countries in mind?</span></div>
                    </div>
                </div>
                <div class="row dynamic-frm-fields">
                    <div class="floatingwrap frmdpdn">
                        <div class="form-group">
                            <div class="form-group">
                                <select id="officeName" name="hs_office" required
                                    class="form-control floatselect ui fluid dropdown selection">
                                    <option value="" selected="selected">
                                        Please select</option>
                                    <option value="HS Karachi" @if(old('hs_office')=="HS Karachi" ) selected @endif>HS
                                        Karachi</option>
                                    <option value="HS Lahore" @if(old('hs_office')=="HS Lahore" ) selected @endif>HS
                                        Lahore</option>
                                </select><label class="control-label required" for="officeName">
                                    City From</label>
                            </div>
                            <div class="help-block"><span class="errmsg">Please select your nearest HS Office</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="floatingwrap frmdpdn pref-time">
                    <div class="form-group">
                        <select id="preferredContactTime" name="preferredContactTime"
                            class="form-control floatselect ui dropdown selection">
                            <option value="anytime">Anytime</option>
                            <option value="9:30 am to 1:30 pm">9:30 am to 1:30 pm</option>
                            <option value="1:30 pm to 5:30 pm">1:30 pm to 5:30 pm</option>
                        </select><label class="control-label " for="preferredContactTime">
                            When can we call you back?*</label>
                    </div>
                </div>
                <div class="checkbox chk_title">HS will not share your details with others without your permission:
                </div>
                <div class="checkbox">
                    <input type="checkbox" class="styled-checkbox" id="termsandConditionsAcceptance"
                        name="termsandConditionsAcceptance" />
                    <label for="termsandConditionsAcceptance">
                        I agree to HS <a target="_blank" href="#">Terms</a> and <a target="_blank" href="#">privacy
                            policy</a></label>
                    <div class="help-block"><span class="errmsg">Please agree to our terms</span></div>
                </div>
                <div class="checkbox">
                    <input type="checkbox" name="contactMethod" id="contactMethod" class="styled-checkbox" />
                    <label for="contactMethod">Please contact me by phone or email to assist my enquiry</label>
                    <div class="help-block"><span class="errmsg">Can we call you to get started?</span></div>
                </div>
                <div class="checkbox">
                    <input type="checkbox" name="marketingPreferenceAcceptance" id="marketingPreferenceAcceptance"
                        class="styled-checkbox" />
                    <label for="marketingPreferenceAcceptance">
                        I'd love to get useful emails from HS about study abroad, scholarships and IELTS</label>
                </div>
                <input type="hidden" id="page" name="source_of_visit" value="{{request()->url()}}">
                <button type="submit" class="btn btn-default"><span>contact now</span><span
                        class="glyphicon glyphicon-menu-right pull-right"></span></button>
            </form><input type="hidden" id="phoneLength" value="10" />
        </div>
    </div>
    <div class="mobile_verification" style="display:none;">
        <div class="mobconf_ovrly" id="socialOverlay"></div>
        <div class="modal social-modal shrt-lbox1 otp-verify" tabindex="-1 " role="dialog" style="display:block;">
            <div class="modal-dialog " role="document ">
                <div>
                    <button type="button" class="close " data-dismiss="modal " aria-label="Close"
                        onclick="giveSocialPopUp('moblie-close');">
                        <span class="glyphicon">&#xe014;</span>
                    </button>
                    <div class="modal-content shrt-lbox">
                        <div class="modal-header ">
                            <h5 class="modal-title" id="mobile_verifcation_name">
                                It seems we have a different mobile number for you. Would you like to use this mobile
                                number instead?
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
<script type="text/javascript" src="{{asset('assets/js/formValidation.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/js/formValidationbootstrap.min.js')}}"></script>
<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/10.9.1/sweetalert2.all.min.js"></script>
<script type="text/javascript" src="{{asset('assets/js/axios.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/js/scripts.js')}}"></script>

@endpush
