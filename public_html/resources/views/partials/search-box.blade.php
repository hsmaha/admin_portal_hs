<div class="srch_ovly">
    <div class="nsrch_wrp nsrch_wrp_vw">
        <span class="glyphicon glyphicon-remove srcls"></span>
        <div class="srtabs">
            <ul class="nav">
                <li class="active"><a href="#course" data-toggle="tab"><span>Search for courses</span></a></li>
                <li><a href="#Institution" data-toggle="tab"><span>Find a university</span></a></li>
            </ul>
            <div class="tab-content clearfix segment">
                <div class="tab-pane active fade in" id="course">
                    <div class="row ">
                        <div class="form-group search_bx">
                            @php
                            $studyLevels = \App\StudyLevel::all();
                            @endphp
                            <select multiple="" class="form-control floatselect ui fluid dropdown selection multiple" id="study-level">
                                <option value="">Select study level</option>
                                @foreach ($studyLevels as $studyLevel)
                                <option value="{{$studyLevel->slug}}">{{$studyLevel->title}}</option>
                                @endforeach
                              
                            </select>
                            <div class="err_msg" id="quali-err">
                                <p>
                                    Please select a level of study</p>
                            </div>
                        </div>
                    </div>
                    <div class="srch_wrapm ui-front">
                        <div class="ui fluid input">
                            <input type="text" aria-label="Course subject e.g. law" title='Search' id="js-course-search-input-light"
                                class="form-control js-course-search-input-light" name="text" value="" maxlength="100" placeholder='Course subject e.g. law'>
                            <input type="hidden" value="" id="course-url" />
                        </div>
                        <div class="err_msg" id="course-err">
                            <p>
                                Enter subject, choose from the list or hit search</p>
                        </div>
                        <ul class="ui-autocomplete ui-front type_limit" id="search-course" tabindex="0">
                            <li class="category ui-menu-item" tabindex="-1">
                                <p class="name">
                                    Start typing, choose from the list or hit search</p>
                            </li>
                        </ul>
                        <ul class="ui-autocomplete ui-front type_limit" id="enterText-course">
                            <li class="category ui-menu-item" tabindex="-1">
                                <p class="name">
                                    Enter subject, choose from the list or or hit search</p>
                            </li>
                        </ul>
                    </div>
                    <div class="clr">
                        <button class="ui button srbtn fr" id="course-search-button" title='Find my ideal course'>
                            <span>Find my ideal course</span>
                        </button>
                    </div>
                </div>
                <div class="tab-pane fade" id="Institution">
                    <div class="srch_wrapm ui-front">
                        <div class="ui fluid input">
                            <input type="text" aria-label='University name (start typing)' title='Search' id="js-institution-search-input-light"
                                class="form-control js-institution-search-input-light" name="text" value="" maxlength="100" placeholder='University name (start typing)'>
                            <input type="hidden" value="" id="institution-url" />
                        </div>
                        <div class="err_msg" id="institution-err">
                            <p>
                                Please type and select an institution</p>
                        </div>
                        <ul class="ui-autocomplete ui-front type_limit" id="search-institution" tabindex="0">
                            <li class="category ui-menu-item" tabindex="-1">
                                <p class="name">
                                    Type 3 characters of a university name and select from the list</p>
                            </li>
                        </ul>
                        <ul class="ui-autocomplete ui-front type_limit" id="enterText-institution">
                            <li class="category ui-menu-item" tabindex="-1">
                                <p class="name">
                                    Enter a university or school name and select from the list</p>
                            </li>
                        </ul>
                    </div>
                    <div class="clr">
                        <button class="ui button srbtn fr" id="institution-search-button" title='Go to university'>
                            <span>Go to university</span>
                        </button>
                    </div>
                </div>
            </div>
            <div id="popular_course_target"></div>
        </div>
    </div>
</div>
