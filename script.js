$(document).ready(function() {
    $('#regForm').submit(function(e) {
        let isValid = true;
        
        // Reset errors
        $('.error').text('').hide();

        // Validate Name
        let name = $('#fullname').val();
        if (name.length < 3) {
            $('#nameError').text('Name must be at least 3 characters.').show();
            isValid = false;
        }

        // Validate Email
        let email = $('#email').val();
        if (email === "") {
            $('#emailError').text('Email is required.').show();
            isValid = false;
        }

        // Validate Course
        let course = $('#course').val();
        if (course === "") {
            $('#courseError').text('Please select a course.').show();
            isValid = false;
        }

        // Prevent form submission if validation fails
        if (!isValid) {
            e.preventDefault();
        }
    });
});