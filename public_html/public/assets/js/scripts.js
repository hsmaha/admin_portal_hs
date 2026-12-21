
 $('body').on('change', "#province_id", function () {
    var spinner = $(".loader");
    spinner.show();
    var province = $(this).val();
    axios.get('/ajax/counselors', {
        params:{
            id: province
        }
    }).then(resp => {
        var counselorEle = $("#user_id");
        $(counselorEle).html('<option value="" disabled="" selected=""></option>');
        $.each(resp.data, function (index, counselor) {
            $("<option/>", {
                value: counselor.id,
                text: counselor.name
            }).appendTo(counselorEle);
        });
    }).catch(error => {}).finally(() => {
        spinner.hide();
    })
})

$("#source_of_visit").change(function (e) {
    e.preventDefault();
    if ($(this).val() == "Any Referral") {
        $("#any_referral_comment").show();
    } else {
        $("#any_referral_comment").hide();
        $('.user_id').val('');
    }
});

if ($('.hsEnquiryForm').length > 0) {
    $('.hsEnquiryForm').formValidation(
        {
            framework: 'bootstrap',
            fields: {
                first_name: {
                    validators: {
                        notEmpty: {
                            message: 'The first name is required'
                        },
                        stringLength: {
                            max: 60,
                            message: 'The first name must be less than 60 characters long'
                        },
                    }
                },
                last_name: {
                    validators: {
                        notEmpty: {
                            message: 'The last name is required'
                        },
                        stringLength: {
                            max: 60,
                            message: 'The last name must be less than 60 characters long'
                        },
                    }
                },
                email: {
                    validators: {
                        // notEmpty: {
                        //     message: 'The email address is required'
                        // },
                        emailAddress: {
                            message: 'The input is not a valid email address'
                        },
                        stringLength: {
                            max: 60,
                            message: 'The email must be less than 60 characters long'
                        },
                    }
                },
                last_qualification: {
                    validators: {
                        notEmpty: {
                            message: 'Last Qualification is required'
                        },
                        stringLength: {
                            max: 100,
                            message: 'The Last Qualification must be less than 100 characters long'
                        },
                    }
                },
                province_id: {
                    validators: {
                        notEmpty: {
                            message: 'Nearest HS is required'
                        },
                    }
                },
                year_completion: {
                    validators: {
                        notEmpty: {
                            message: 'Year of completion is required'
                        },
                    }
                },
                is_done_ielts: {
                    validators: {
                        notEmpty: {
                            message: 'Have you done IELTS is required'
                        },
                    }
                },
                'study_destination[]': {
                    validators: {
                        notEmpty: {
                            message: 'Study Destinations is required'
                        },
                    }
                },
                study_sponsor: {
                    validators: {
                        notEmpty: {
                            message: 'Sponcor is required'
                        },
                    }
                },
                source_of_visit: {
                    validators: {
                        notEmpty: {
                            message: 'How did your hear about HS is required'
                        },
                    }
                },
                mobile_number: {
                    validators: {
                        callback: {
                            callback: function (value, validator, $field) {
                                var isValid = value === '' || $field.intlTelInput('isValidNumber'),
                                    err = $field.intlTelInput('getValidationError'),
                                    message = null;
                                switch (err) {
                                    case intlTelInputUtils.validationError.INVALID_COUNTRY_CODE:
                                        message = 'The country code is not valid';
                                        break;
        
                                    case intlTelInputUtils.validationError.TOO_SHORT:
                                        message = 'The phone number is too short';
                                        break;
        
                                    case intlTelInputUtils.validationError.TOO_LONG:
                                        message = 'The phone number is too long';
                                        break;
        
                                    case intlTelInputUtils.validationError.NOT_A_NUMBER:
                                        message = 'The value is not a number';
                                        break;
        
                                    default:
                                        message = 'The phone number is not valid';
                                        break;
                                }
                                return {
                                    valid: isValid,
                                    message: message
                                };
                            }
                        }
                    }
                },
            }
        }
    ).on('success.form.fv', function (e) {
            e.preventDefault();
            var $form = $(e.target);
            fv = $form.data('formValidation');
            var spinner = $(".loader");
            spinner.show();
            $('#errorResp').html('');
            axios.post($form.attr('action'), $form.serialize())
                .then(response => {
                    spinner.hide();
                    if (response.status == 500) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Unable to connect to the serve. Try again',
                        })
                    } else {
                        if (response.data.status === true) {
                            fbq('track', 'Lead', {currency: "USD", value: 0.5});
                            if (response.data.is_redirect) {

                                let timerInterval
                                Swal.fire({
                                    icon: 'success',
                                    title: response.data.message,
                                    text: response.data.message ,
                                    type: "success",
                                    html: 'Redirecting in <b></b> seconds.',
                                    timer: 6000,
                                    timerProgressBar: true,
                                    didOpen: () => {
                                        Swal.showLoading()
                                        timerInterval = setInterval(() => {
                                            const content = Swal.getContent()
                                            if (content) {
                                                const b = content.querySelector('b')
                                                if (b) {
                                                    var time = Swal.getTimerLeft() / 1000;
                                                    b.textContent = time.toFixed(1);
                                                }
                                            }
                                        }, 1000)
                                    },
                                    willClose: () => {
                                        clearInterval(timerInterval)
                                    }
                                }).then((result) => {
                                    /* Read more about handling dismissals below */
                                    if (result.dismiss === Swal.DismissReason.timer) {
                                        window.location.href = "https://hsconsultants.net";
                                    }
                                })

                            } else {
                                window.location.href = "https://hsconsultants.net/thank_you";
                                // Swal.fire({
                                //     type: "success",
                                //     icon: 'success',
                                //     title: 'Form Successfully Submitted.',
                                //     text: response.data.message,
                                // })
                            }
                            $form[0].reset();
                        } else if (response.data.status === false) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: response.data.message,
                            })
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Somethig went wrong. Try again',
                            })
                        }
                    }
                })
                .catch(error => {
                    console.log(error);
                    spinner.hide();
                    if (error.response.status === 422) {
                        var errorString = '';
                        $.each(error.response.data.errors, function (key, value) {
                            errorString += '<p>' + value + '</p>';
                        });
                        errorString += '';
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Errros',
                            text: 'Somethig went wrong. Try again',
                            html: errorString
                        })
                    }
                });

        }).on('err.field.fv', function (e, data) {
            if (data.fv.getSubmitButton()) {
                data.fv.disableSubmitButtons(false);
            }
        })
        .on('success.field.fv', function (e, data) {
            if (data.fv.getSubmitButton()) {
                data.fv.disableSubmitButtons(false);
            }
        });
}
