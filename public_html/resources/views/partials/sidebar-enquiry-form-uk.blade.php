<link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/intlTelInput.min.css')}}" />
<style>
.uk-phone-field .iti__flag-container {
    right: auto !important;
    left: 0 !important;
}
.uk-phone-field .iti__flag-box {
    transform: scale(1.3);
    transform-origin: center;
}
.uk-phone-field input[type="tel"] {
    padding-left: 42px !important;
    padding-right: 6px !important;
}
</style>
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

                        <div class="rfrmttl">Interested in Studying in Germany,Australia and New Zealand with HS?</div>
                        <div class="rfrmsttl">Enter your details below.</div>
                    </div>
                    <form id="hsDynamicEnquiryForm" class="rfrmbtm clearfix hsEnquiryForm "
                        action="{{route('uk.submit')}}" method="post">
                        @csrf
                        <input type="hidden" name="event_id" value="76">
                        <input type="hidden" name="type" value="event">
                        <input type="hidden" name="province_id" value="3">
                        <input type="hidden" name="branch_id" value="4">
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
                            <div class="floatingwrap uk-phone-field">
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
                                    <input id="last_qualification" required name="last_qualification"
                                        class=" form-control" type="text" value="{{old('last_qualification')}}" /><label
                                        class="control-label " for="last_qualification">
                                        Last/Current Qualification*</label>
                                </div>
                            </div>
                            <div class="floatingwrap ">
                                <div class="form-group">
                                    <input id="other_university" required name="other_university"
                                        class=" form-control" type="text" value="{{old('other_university')}}" /><label
                                        class="control-label " for="other_university">
                                        Last/Current Institution*</label>
                                </div>
                            </div>
                        </div>
                        <div class="row opnfrm_uname">
                            <div class="floatingwrap ">
                                <div class="form-group">
                                    @php
                                        $priorityCountries = ['Australia', 'Germany', 'New Zealand'];
                                        $sortedCountries = \App\Country::all()->sortBy(function ($country) use ($priorityCountries) {
                                            $priorityIndex = array_search($country->name, $priorityCountries);
                                            return $priorityIndex === false ? count($priorityCountries) : $priorityIndex;
                                        })->values();
                                    @endphp
                                    <select id="study_destination" required name="study_destination[]"
                                                class="form-control floatselect ui fluid dropdown selection" multiple>
                                                <option value="" selected="selected">Select</option>
                                                @forelse ($sortedCountries as $country)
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
            onlyCountries: ['gb'],
            initialCountry: "gb",
            allowDropdown: false,
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.12/js/utils.min.js"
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
