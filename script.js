$(document).ready(function () {

    $("#registrationForm").submit(function (event) {

        let phone = $("#phone").val();

        if (!/^[0-9]{10}$/.test(phone)) {

            alert("Please enter a valid 10-digit phone number.");

            event.preventDefault();
            return;
        }

        let confirmSubmit = confirm(
            "Are you sure you want to submit the form?"
        );

        if (!confirmSubmit) {
            event.preventDefault();
        }

    });

});
