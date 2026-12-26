<?php
require_once __DIR__ . '/../config.php';

$maxYear = (int) date('Y');
$minYear = $maxYear - 70;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Online application and registration portal">
    <title>Online Application Portal</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="index.php" aria-label="Online Application Portal home">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 3 2.5 8 12 13l7.2-3.8V15H21V8L12 3Zm-6.7 8.2v5.2c0 1.7 3 3.6 6.7 3.6s6.7-1.9 6.7-3.6v-5.2L12 14.6l-6.7-3.4Z"/></svg>
                </span>
                <span>
                    <strong>Online Application Portal</strong>
                    <small>Application and Registration Form</small>
                </span>
            </a>
            <span class="secure-label"><span class="status-dot"></span> Secure application</span>
        </div>
    </header>

    <main class="page-shell">
        <section class="intro">
            <p class="eyebrow">Student Services</p>
            <h1>Application Registration</h1>
            <p>Complete all required sections below. Fields marked with <span class="required">*</span> are required.</p>
        </section>

        <form id="applicationForm" class="application-form" action="process.php" method="post" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <section class="form-section">
                <div class="section-heading">
                    <span class="section-number">01</span>
                    <div>
                        <h2>Personal Information</h2>
                        <p>Tell us about the applicant</p>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="field field-full">
                        <label for="full_name">Full Name <span class="required">*</span></label>
                        <input type="text" id="full_name" name="full_name" maxlength="100" autocomplete="name" required>
                        <small class="error-message"></small>
                    </div>
                    <div class="field">
                        <label for="dob">Date of Birth <span class="required">*</span></label>
                        <input type="date" id="dob" name="dob" required>
                        <small class="error-message"></small>
                    </div>
                    <fieldset class="field gender-field">
                        <legend>Gender <span class="required">*</span></legend>
                        <div class="radio-row">
                            <label><input type="radio" name="gender" value="Female" required> <span>Female</span></label>
                            <label><input type="radio" name="gender" value="Male"> <span>Male</span></label>
                            <label><input type="radio" name="gender" value="Other"> <span>Other</span></label>
                        </div>
                        <small class="error-message"></small>
                    </fieldset>
                    <div class="field">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" maxlength="150" autocomplete="email" required>
                        <small class="error-message"></small>
                    </div>
                    <div class="field">
                        <label for="mobile">Mobile Number <span class="required">*</span></label>
                        <input type="tel" id="mobile" name="mobile" maxlength="15" autocomplete="tel" inputmode="numeric" placeholder="10-digit number" required>
                        <small class="error-message"></small>
                    </div>
                    <div class="field">
                        <label for="nationality">Nationality <span class="required">*</span></label>
                        <input type="text" id="nationality" name="nationality" maxlength="60" required>
                        <small class="error-message"></small>
                    </div>
                    <div class="field field-full">
                        <label for="address">Address <span class="required">*</span></label>
                        <textarea id="address" name="address" rows="3" maxlength="300" required></textarea>
                        <small class="error-message"></small>
                    </div>
                    <div class="field">
                        <label for="city">City <span class="required">*</span></label>
                        <input type="text" id="city" name="city" maxlength="80" required>
                        <small class="error-message"></small>
                    </div>
                    <div class="field">
                        <label for="state">State <span class="required">*</span></label>
                        <input type="text" id="state" name="state" maxlength="80" required>
                        <small class="error-message"></small>
                    </div>
                    <div class="field">
                        <label for="pin_code">PIN Code <span class="required">*</span></label>
                        <input type="text" id="pin_code" name="pin_code" maxlength="10" inputmode="numeric" required>
                        <small class="error-message"></small>
                    </div>
                </div>
            </section>

            <section class="form-section">
                <div class="section-heading">
                    <span class="section-number">02</span>
                    <div>
                        <h2>Academic Information</h2>
                        <p>Provide your latest qualification details</p>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="field">
                        <label for="qualification">Highest Qualification <span class="required">*</span></label>
                        <select id="qualification" name="qualification" required>
                            <option value="">Select qualification</option>
                            <option value="Secondary / 10th">Secondary / 10th</option>
                            <option value="Higher Secondary / 12th">Higher Secondary / 12th</option>
                            <option value="Diploma">Diploma</option>
                            <option value="Bachelor's Degree">Bachelor's Degree</option>
                            <option value="Master's Degree">Master's Degree</option>
                            <option value="Doctorate / PhD">Doctorate / PhD</option>
                            <option value="Other">Other</option>
                        </select>
                        <small class="error-message"></small>
                    </div>
                    <div class="field">
                        <label for="institution">Institution / College Name <span class="required">*</span></label>
                        <input type="text" id="institution" name="institution" maxlength="150" required>
                        <small class="error-message"></small>
                    </div>
                    <div class="field">
                        <label for="board_university">Board / University <span class="required">*</span></label>
                        <input type="text" id="board_university" name="board_university" maxlength="150" required>
                        <small class="error-message"></small>
                    </div>
                    <div class="field">
                        <label for="passing_year">Passing Year <span class="required">*</span></label>
                        <select id="passing_year" name="passing_year" required>
                            <option value="">Select year</option>
                            <?php for ($year = $maxYear + 1; $year >= $minYear; $year--): ?>
                                <option value="<?= $year ?>"><?= $year ?></option>
                            <?php endfor; ?>
                        </select>
                        <small class="error-message"></small>
                    </div>
                    <div class="field">
                        <label for="percentage">Percentage / CGPA <span class="required">*</span></label>
                        <input type="number" id="percentage" name="percentage" min="0" max="100" step="0.01" inputmode="decimal" required>
                        <small class="error-message">Enter a value from 0 to 100.</small>
                    </div>
                </div>
            </section>

            <section class="form-section">
                <div class="section-heading">
                    <span class="section-number">03</span>
                    <div>
                        <h2>Application Details</h2>
                        <p>Choose the application and program details</p>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="field">
                        <label for="application_type">Application Type <span class="required">*</span></label>
                        <select id="application_type" name="application_type" required>
                            <option value="">Select type</option>
                            <option value="New Registration">New Registration</option>
                            <option value="Course Application">Course Application</option>
                            <option value="General Registration">General Registration</option>
                        </select>
                        <small class="error-message"></small>
                    </div>
                    <div class="field">
                        <label for="course">Course / Program Applied For <span class="required">*</span></label>
                        <input type="text" id="course" name="course" maxlength="150" required>
                        <small class="error-message"></small>
                    </div>
                    <fieldset class="field gender-field field-full">
                        <legend>Preferred Mode <span class="required">*</span></legend>
                        <div class="radio-row">
                            <label><input type="radio" name="preferred_mode" value="Online" required> <span>Online</span></label>
                            <label><input type="radio" name="preferred_mode" value="Offline"> <span>Offline</span></label>
                        </div>
                        <small class="error-message"></small>
                    </fieldset>
                    <div class="field field-full">
                        <div class="label-row">
                            <label for="additional_info">Additional Information</label>
                            <small><span id="additionalCount">0</span>/500</small>
                        </div>
                        <textarea id="additional_info" name="additional_info" rows="4" maxlength="500"></textarea>
                    </div>
                </div>
            </section>

            <section class="declaration">
                <label class="declaration-label" for="declaration">
                    <input type="checkbox" id="declaration" name="declaration" value="accepted" required>
                    <span>I hereby declare that the information provided in this application form is true and correct to the best of my knowledge. <span class="required">*</span></span>
                </label>
                <small class="error-message" id="declarationError"></small>
            </section>

            <div class="form-actions">
                <button type="reset" class="btn btn-secondary" id="resetButton">Reset Form</button>
                <button type="submit" class="btn btn-primary" id="submitButton">
                    <span>Submit Application</span>
                    <span aria-hidden="true">→</span>
                </button>
            </div>
        </form>
    </main>

    <footer class="site-footer">
        <p>Online Application Portal &copy; <?= date('Y') ?></p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
