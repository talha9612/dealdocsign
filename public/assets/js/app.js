$(document).ready(function() {
    // Function to show the correct step
    function showStep(step) {
        $('.document-step').removeClass('active');
        $('.document-step-' + step).addClass('active');
        $('.document-step-indicator').removeClass('completed');
        for (var i = 1; i <= step; i++) {
            $('.document-step-indicator-' + i).addClass('completed');
        }
    }

    // Function to validate current step
    function validateStep(step) {
        var isValid = true;
        $('.document-step-' + step + ' input[required]').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                $(this).addClass('error');
                $(this).next('.error-message').remove();
                $(this).after('<span class="error-message">Please fill out this field.</span>');
            } else {
                $(this).removeClass('error');
                $(this).next('.error-message').remove();
            }
        });
        return isValid;
    }

    // Next button click
    $('.document-next-btn').on('click', function() {
        var currentStep = $('.document-step.active').index() + 1;
        if (validateStep(currentStep)) {
            showStep(currentStep + 1);
        }
    });

    // Previous button click
    $('.document-prev-btn').on('click', function() {
        var currentStep = $('.document-step.active').index() + 1;
        showStep(currentStep - 1);
    });

    // File input change
    $('#document-choose-file').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $('#document-file-name').val(fileName);
    });

    // Remove error message on input change
    $('input[required]').on('input', function() {
        $(this).removeClass('error');
        $(this).next('.error-message').remove();
    });
});


const sign_in_btn = document.querySelector("#sign-in-btn");
const sign_up_btn = document.querySelector("#sign-up-btn");
const container = document.querySelector(".container");

sign_up_btn.addEventListener("click", () => {
  container.classList.add("sign-up-mode");
});

sign_in_btn.addEventListener("click", () => {
  container.classList.remove("sign-up-mode");
});





