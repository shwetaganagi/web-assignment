<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$errors = [];
$data = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    $errors[] = 'This page only accepts form submissions.';
} else {
    $fields = [
        'full_name', 'dob', 'gender', 'email', 'mobile', 'nationality',
        'address', 'city', 'state', 'pin_code', 'qualification',
        'institution', 'board_university', 'passing_year', 'percentage',
        'application_type', 'course', 'preferred_mode', 'additional_info'
    ];

    foreach ($fields as $field) {
        $data[$field] = isset($_POST[$field]) ? trim((string) $_POST[$field]) : '';
    }

    $token = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : '';
    if (!verify_csrf_token($token)) {
        $errors[] = 'Your security token has expired or is invalid. Please refresh the form and try again.';
    }

    $required = [
        'full_name' => 'Full name',
        'dob' => 'Date of birth',
        'gender' => 'Gender',
        'email' => 'Email address',
        'mobile' => 'Mobile number',
        'nationality' => 'Nationality',
        'address' => 'Address',
        'city' => 'City',
        'state' => 'State',
        'pin_code' => 'PIN code',
        'qualification' => 'Highest qualification',
        'institution' => 'Institution / college name',
        'board_university' => 'Board / university',
        'passing_year' => 'Passing year',
        'percentage' => 'Percentage / CGPA',
        'application_type' => 'Application type',
        'course' => 'Course / program',
        'preferred_mode' => 'Preferred mode'
    ];

    foreach ($required as $field => $label) {
        if ($data[$field] === '') {
            $errors[] = $label . ' is required.';
        }
    }

    if ($data['full_name'] !== '' && !preg_match('/^[\p{L}][\p{L}\p{M}\s.\'-]{1,99}$/u', $data['full_name'])) {
        $errors[] = 'Enter a valid full name.';
    }
    if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if ($data['mobile'] !== '' && !preg_match('/^\d{10,15}$/', $data['mobile'])) {
        $errors[] = 'Mobile number must contain 10 to 15 digits.';
    }
    if ($data['pin_code'] !== '' && !preg_match('/^\d{4,10}$/', $data['pin_code'])) {
        $errors[] = 'PIN code must contain 4 to 10 digits.';
    }

    if ($data['dob'] !== '') {
        $dob = DateTime::createFromFormat('Y-m-d', $data['dob']);
        $dobValid = $dob && $dob->format('Y-m-d') === $data['dob'];
        $today = new DateTimeImmutable('today');
        if (!$dobValid) {
            $errors[] = 'Enter a valid date of birth.';
        } elseif ($dob >= $today) {
            $errors[] = 'Date of birth must be before today.';
        }
    }

    $allowedGenders = ['Female', 'Male', 'Other'];
    if ($data['gender'] !== '' && !in_array($data['gender'], $allowedGenders, true)) {
        $errors[] = 'Select a valid gender.';
    }
    $allowedModes = ['Online', 'Offline'];
    if ($data['preferred_mode'] !== '' && !in_array($data['preferred_mode'], $allowedModes, true)) {
        $errors[] = 'Select a valid preferred mode.';
    }

    $allowedTypes = ['New Registration', 'Course Application', 'General Registration'];
    if ($data['application_type'] !== '' && !in_array($data['application_type'], $allowedTypes, true)) {
        $errors[] = 'Select a valid application type.';
    }
    $allowedQualifications = [
        'Secondary / 10th', 'Higher Secondary / 12th', 'Diploma',
        "Bachelor's Degree", "Master's Degree", 'Doctorate / PhD', 'Other'
    ];
    if ($data['qualification'] !== '' && !in_array($data['qualification'], $allowedQualifications, true)) {
        $errors[] = 'Select a valid qualification.';
    }

    $currentYear = (int) date('Y');
    if ($data['passing_year'] !== '' && (!ctype_digit($data['passing_year']) || (int) $data['passing_year'] < $currentYear - 70 || (int) $data['passing_year'] > $currentYear + 1)) {
        $errors[] = 'Enter a valid passing year.';
    }
    if ($data['percentage'] !== '' && (!is_numeric($data['percentage']) || (float) $data['percentage'] < 0 || (float) $data['percentage'] > 100)) {
        $errors[] = 'Percentage / CGPA must be between 0 and 100.';
    }
    if (!isset($_POST['declaration']) || $_POST['declaration'] !== 'accepted') {
        $errors[] = 'You must accept the declaration.';
    }
    if (strlen($data['additional_info']) > 500) {
        $errors[] = 'Additional information cannot exceed 500 characters.';
    }

    $data['additional_info'] = $data['additional_info'] !== '' ? $data['additional_info'] : 'None provided';
}

if ($errors) {
    http_response_code(400);
}

if (!$errors) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    $submissionDate = new DateTimeImmutable('now');
    $referenceNumber = 'APP-' . $submissionDate->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $errors ? 'Submission Error' : 'Application Confirmation' ?> | Online Application Portal</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="<?= $errors ? 'error-page' : 'result-page' ?>">
    <header class="site-header no-print">
        <div class="header-inner">
            <a class="brand" href="index.php">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 3 2.5 8 12 13l7.2-3.8V15H21V8L12 3Zm-6.7 8.2v5.2c0 1.9 3 3.6 6.7 3.6s6.7-1.7 6.7-3.6v-5.2L12 14.6l-6.7-3.4Z"/></svg>
                </span>
                <span><strong>Online Application Portal</strong><small>Application and Registration Form</small></span>
            </a>
        </div>
    </header>

    <main class="page-shell result-shell">
        <?php if ($errors): ?>
            <section class="status-card error-card" role="alert">
                <div class="status-icon error-icon" aria-hidden="true">!</div>
                <p class="eyebrow">Submission not accepted</p>
                <h1>We could not process your application</h1>
                <ul class="error-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <a class="btn btn-primary" href="index.php">Return to Application Form</a>
            </section>
        <?php else: ?>
            <article class="application-document">
                <div class="document-toolbar no-print">
                    <span class="success-pill"><span class="status-dot"></span> Successfully Submitted</span>
                    <button type="button" class="btn btn-primary print-button" id="printButton">Print Application</button>
                </div>

                <header class="document-header">
                    <div>
                        <p class="eyebrow">Online Application Portal</p>
                        <h1>Application Submission Confirmation</h1>
                    </div>
                    <div class="document-status">
                        <span>Status</span>
                        <strong>Successfully Submitted</strong>
                    </div>
                </header>

                <div class="reference-bar">
                    <div><span>Application Reference Number</span><strong><?= e($referenceNumber) ?></strong></div>
                    <div><span>Submission Date</span><strong><?= e($submissionDate->format('d M Y, h:i A')) ?></strong></div>
                </div>

                <section class="document-section">
                    <h2>Personal Information</h2>
                    <dl class="info-grid">
                        <div><dt>Full Name</dt><dd><?= e($data['full_name']) ?></dd></div>
                        <div><dt>Date of Birth</dt><dd><?= e(date_create($data['dob'])->format('d M Y')) ?></dd></div>
                        <div><dt>Gender</dt><dd><?= e($data['gender']) ?></dd></div>
                        <div><dt>Email Address</dt><dd><?= e($data['email']) ?></dd></div>
                        <div><dt>Mobile Number</dt><dd><?= e($data['mobile']) ?></dd></div>
                        <div><dt>Nationality</dt><dd><?= e($data['nationality']) ?></dd></div>
                        <div><dt>Address</dt><dd><?= e($data['address']) ?></dd></div>
                        <div><dt>City</dt><dd><?= e($data['city']) ?></dd></div>
                        <div><dt>State</dt><dd><?= e($data['state']) ?></dd></div>
                        <div><dt>PIN Code</dt><dd><?= e($data['pin_code']) ?></dd></div>
                    </dl>
                </section>

                <section class="document-section">
                    <h2>Academic Information</h2>
                    <dl class="info-grid">
                        <div><dt>Highest Qualification</dt><dd><?= e($data['qualification']) ?></dd></div>
                        <div><dt>Institution / College</dt><dd><?= e($data['institution']) ?></dd></div>
                        <div><dt>Board / University</dt><dd><?= e($data['board_university']) ?></dd></div>
                        <div><dt>Passing Year</dt><dd><?= e($data['passing_year']) ?></dd></div>
                        <div><dt>Percentage / CGPA</dt><dd><?= e($data['percentage']) ?></dd></div>
                    </dl>
                </section>

                <section class="document-section">
                    <h2>Application Details</h2>
                    <dl class="info-grid">
                        <div><dt>Application Type</dt><dd><?= e($data['application_type']) ?></dd></div>
                        <div><dt>Course / Program</dt><dd><?= e($data['course']) ?></dd></div>
                        <div><dt>Preferred Mode</dt><dd><?= e($data['preferred_mode']) ?></dd></div>
                        <div class="span-two"><dt>Additional Information</dt><dd><?= e($data['additional_info']) ?></dd></div>
                    </dl>
                </section>

                <section class="declaration-summary">
                    <h2>Declaration</h2>
                    <p>I hereby declare that the information provided in this application form is true and correct to the best of my knowledge.</p>
                    <strong>Declaration Accepted</strong>
                </section>

                <footer class="document-footer">
                    <p>Thank you for submitting your application. Please retain this document for your records.</p>
                    <strong>Application Reference: <?= e($referenceNumber) ?></strong>
                </footer>
            </article>
            <a class="back-link no-print" href="index.php">← Submit another application</a>
        <?php endif; ?>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
