ACC.eventForm = {
		
	bindAll : function() {
		this.eventtriggervalidation();
	},
	
	eventtriggervalidation : function() {
		$("#idpEventEnquiryForm  input[type=text]").blur(function(){
			var elementId = $(this).attr("id");		
			if((elementId == "eventEmailId" && !isValidEmail(getTrimText("eventEmailId"))) || (elementId == "eventPhoneNo" && !isPhoneNum(getTrimText("eventPhoneNo"))) || getTrimText(elementId) == "" ){
				showError(elementId);	  
			}else{
			  showSuccess(elementId);      
			}	
		});
		$("#idpEventEnquiryForm  input[type=text]").focus(function(){
			var elementId = $(this).attr("id");	
			if((elementId == "eventEmailId" && isValidEmail(getTrimText("eventEmailId"))) || (elementId == "eventPhoneNo" && isPhoneNum(getTrimText("eventPhoneNo"))) || (elementId != "eventPhoneNo" && elementId != "eventEmailId" && getTrimText(elementId) != "")){
			  showSuccess(elementId);			
			}    
		});
		$( "#idpEventEnquiryForm select" ).change(function(){	
			var elementId = $(this).attr("id");
			if(($(this).val() == null || $(this).val() == "")){
			  showError(elementId);	
			}else{
			  showSuccess(elementId);	  
			}	
		});
		$( "#idpEventEnquiryForm input[type=checkbox]" ).change(function(){		
			var elementId = $(this).attr("id");
			if(!hasChecked(elementId)){
			  showError(elementId);	
			}else{
			  showSuccess(elementId);	  
			}	
		});
	},
};

$(document).ready(function() {
	ACC.eventForm.bindAll();
});
function submitEventEnquiryForm(){
  $("#idpEventEnquiryForm > div,div div,.checkbox ").removeClass("rfrmerr");
  if(!validateEventForm()){
    return true;
  }
  return false; 
}

function validateEventForm(){
  var errMsg = false;
  if(!hasText("eventFirstName")){
	showError("eventFirstName");
	errMsg = true; 
  }
  if(!hasText("eventLastName")){
	showError("eventLastName");
	errMsg = true; 
  }
  if(!hasText("eventEmailId") || !isValidEmail(getTrimText("eventEmailId"))){
	showError("eventEmailId");
    errMsg = true; 
  }
  if(!hasText("eventDialCode")){
	showError("eventDialCode");
	errMsg = true; 
  }
  if(!isPhoneNum(getTrimText("eventPhoneNo"))){
	showError("eventPhoneNo");
    errMsg = true; 
  }
  if(isExist("eventPreferedStudyDestination") && !hasText("eventPreferedStudyDestination")){
		showError("eventPreferedStudyDestination");
	    errMsg = true;
  }
  if(isExist("eventPreferedStudyPlanDate") && !hasText("eventPreferedStudyPlanDate")){
		showError("eventPreferedStudyPlanDate");
	    errMsg = true; 
  }
  if(isExist("eventNationality") && !hasText("eventNationality")){
		showError("eventNationality");
	    errMsg = true; 
  }
  if(isExist("eventEducationFunding") && !hasText("eventEducationFunding")){
		showError("eventEducationFunding");
	    errMsg = true; 
  }
  if(isExist("eventStudyLevel") && !hasText("eventStudyLevel")){
		showError("eventStudyLevel");
	    errMsg = true; 
  }
  if(isExist("eventHowDidYouHear") && !hasText("eventHowDidYouHear")){
		showError("eventHowDidYouHear");
	    errMsg = true; 
  }
  if(isExist("eventOfficeName") && !hasText("eventOfficeName")){
		showError("eventOfficeName");
	    errMsg = true; 
  }
  if(!hasChecked("termsofAttendance")){
		$("#termsofAttendance").parent("div").addClass("rfrmerr");
	    errMsg = true; 
	  }
	  if(!hasChecked("eventContactMethod")){
		$("#eventContactMethod").parent("div").addClass("rfrmerr");
	    errMsg = true; 
	  }
	  if(!errMsg) {
		$("body").addClass("bdy_hid");
		$(".loadingdiv").css("display", "block");
	  }
  return errMsg;
}

function isExist(elementId) {
  if($("#"+elementId).length) {
	return true;
  }
  return false;
}

function hasText(elementId){
  var obj = $("#"+elementId);	    
  if (obj != undefined && obj != null) {			
	var value = getTrimText(elementId);
    return (value != "" && value.length > 0) ? true : false; 
  }
  return false;
}

function getTrimText(elementId) {
  if (elementId != undefined && elementId != null) {
    return $.trim($("#"+elementId).val());
  }  
}
function showError(elementId){  
  var obj = $("#"+elementId).parent("div")
  if($("#"+elementId).is("input[type=text]")){
    obj = obj.parent("div");  
  }
  if($("#"+elementId).is("select")){
    obj = obj.parent("div").parent("div");  
  }
  if($("#"+elementId).attr("readonly")){
	  $("#"+elementId).attr("readonly", false);
  }	
  obj.removeClass("rfrmsuc").addClass("rfrmerr");
  $("#"+elementId).next("label").addClass("tpzro"); 
  if(!hasText(elementId)){
    $("#"+elementId).next("label").removeClass("tpzro");  
  }
}
function showSuccess(elementId){  
  var obj = $("#"+elementId).parent("div");  
  if($("#"+elementId).is("input[type=text]")){
    obj = obj.parent("div");  
  }
  if($("#"+elementId).is("select")){
    obj = obj.parent("div").parent("div");  
  }
  obj.removeClass("rfrmerr").addClass("rfrmsuc");  
  $("#"+elementId).next("label").addClass("tpzro");    
}
function isValidEmail(email){
  if(email.search(/^\w+([-+.'']\w+)*@\w+([-.]\w+)*\.\w+([-.]\w+)*$/) == -1){
    return false;
  }
  return true;
}
function isPhoneNum(value) {
  var status = checkNumeric(value);
  var phoneLegth = getTrimText("eventPhoneLength");
  if (status && hasText('eventPhoneLength') && phoneLegth != "0"){
    status = false;
	phoneLegth = phoneLegth.split(",");
	for (i = 0; i < phoneLegth.length ; i++){
	  if(value.length == phoneLegth[i]) {
	    status = true;
		break; 
	  }
	}		
	$('#phn_null').hide();
	$('#phn_len').show();
	} else {
	  if(hasText('eventPhoneLength')&& phoneLegth != "0") {
	    $('#phn_null').show();
		$('#phn_len').hide();
	  }
	}
	return status;  
}

$( "#eventDialCode" ).change(function(){	
	var value = $("#eventDialCode option:selected"); 
	var isdCode = value.text().split(" ")[0];
	$.ajax({
		type: "POST",
		url: ACC.config.encodedContextPath+"/ses/phone-length/",
		data: {'code':isdCode},
        //async : false,
        success : function(response) {
        if(response != null && response != "") {
        	$("#eventPhoneLength").val(response);
        	var lenText = $("#eventPhoneLengthText").val();
        	$("#idpEventEnquiryForm #phn_len").html(lenText.replace("##", response));
        } else {
        	$("#eventPhoneLength").val('');
        }
        if(getTrimText("eventPhoneNo") != "") {
    		if(!isPhoneNum(getTrimText("eventPhoneNo"))){
    			showError("eventPhoneNo");	  
    		}else{
    		  showSuccess("eventPhoneNo");      
    		}
    	}
      }
   });
});