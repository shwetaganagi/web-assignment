$(function () {
    const form = $('#applicationForm');

    function setFieldError(field, message) {
        const $field = $(field);
        const $container = $field.closest('.field');
        $container.addClass('invalid');
        const $error = $container.find('.error-message');
        if ($error.length) $error.text(message);
        $field.attr('aria-invalid', 'true');
    }

    function clearFieldError(field) {
        const $field = $(field);
        const $container = $field.closest('.field');
        $container.removeClass('invalid');
        const $error = $container.find('.error-message');
        if ($error.length) $error.text('');
        $field.removeAttr('aria-invalid');
    }

    function validDate(value) {
        if (!value) return false;
        const date = new Date(value + 'T00:00:00');
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        return !Number.isNaN(date.getTime()) && date < today;
    }

    function validateField(field) {
        const $field = $(field);
        const name = $field.attr('name');
        const value = $.trim($field.val() || '');
        let message = '';

        if ($field.is(':checkbox')) {
            if (!$field.is(':checked')) message = 'Please accept the declaration.';
        } else if ($field.is(':radio')) {
            if (!$(`input[name="${name}"]:checked`).length) message = 'Please select an option.';
        } else if ($field.prop('required') && value === '') {
            message = 'This field is required.';
        } else if (name === 'email' && value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            message = 'Enter a valid email address.';
        } else if (name === 'mobile' && value && !/^\d{10,15}$/.test(value.replace(/\s/g, ''))) {
            message = 'Mobile number must contain 10 to 15 digits.';
        } else if (name === 'pin_code' && value && !/^\d{4,10}$/.test(value)) {
            message = 'PIN code must contain 4 to 10 digits.';
        } else if (name === 'dob' && value && !validDate(value)) {
            message = 'Date of birth must be valid and before today.';
        } else if (name === 'percentage' && value !== '') {
            const number = Number(value);
            if (number < 0 || number > 100) message = 'Enter a value from 0 to 100.';
        }

        if (message) {
            setFieldError(field, message);
            return false;
        }
        clearFieldError(field);
        return true;
    }

    form.find('input, select, textarea').on('blur change', function () {
        validateField(this);
    });

    $('#additional_info').on('input', function () {
        $('#additionalCount').text($(this).val().length);
    });

    $('#declaration').on('change', function () {
        if (this.checked) {
            $('#declarationError').text('');
            $(this).removeAttr('aria-invalid');
        } else {
            $('#declarationError').text('Please accept the declaration.');
            $(this).attr('aria-invalid', 'true');
        }
    });

    form.on('submit', function (event) {
        let valid = true;
        const uniqueFields = [];

        form.find('[required]').each(function () {
            if (this.type === 'radio') {
                if (!uniqueFields.includes(this.name)) {
                    uniqueFields.push(this.name);
                    if (!validateField(this)) valid = false;
                }
            } else if (!validateField(this)) {
                valid = false;
            }
        });

        if (valid && !window.confirm('Submit this application? Please verify that all details are correct.')) {
            valid = false;
        }

        if (!valid) {
            event.preventDefault();
            const $invalid = form.find('[aria-invalid="true"]').first();
            if ($invalid.length) {
                $('html, body').animate({ scrollTop: $invalid.offset().top - 100 }, 400);
                $invalid.trigger('focus');
            }
        }
    });

    $('#resetButton').on('click', function (event) {
        if (!window.confirm('Clear all entered information?')) {
            event.preventDefault();
            return;
        }
        setTimeout(function () {
            form.find('.field').removeClass('invalid');
            form.find('.error-message').text('');
            form.find('[aria-invalid]').removeAttr('aria-invalid');
            $('#additionalCount').text('0');
        }, 0);
    });

    $('#printButton').on('click', function () {
        window.print();
    });
});
