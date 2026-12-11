<?php
// Start session so validation errors and old input can be passed back to index.php
session_start();

// Redirect direct GET access back to the registration form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

/**
 * Trim whitespace from POST input safely.
 */
function post_input(string $key): string {
    return trim($_POST[$key] ?? '');
}

/**
 * Escape output using htmlspecialchars to prevent HTML injection (XSS).
 */
function esc(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Collect all 14 submitted fields
$data = [
    'full_name'     => post_input('full_name'),
    'dob'           => post_input('dob'),
    'gender'        => post_input('gender'),
    'email'         => post_input('email'),
    'mobile'        => post_input('mobile'),
    'address'       => post_input('address'),
    'state'         => post_input('state'),
    'district'      => post_input('district'),
    'pin_code'      => post_input('pin_code'),
    'qualification' => post_input('qualification'),
    'institution'   => post_input('institution'),
    'score'         => post_input('score'),
    'course'        => post_input('course'),
    'study_mode'    => post_input('study_mode'),
];

$allowedGenders = ['Male', 'Female', 'Other'];
$allowedModes = ['Online', 'Offline'];
$allowedCourses = [
    'B.E. Computer Science & Engineering',
    'B.E. Information Science & Engineering',
    'B.E. Electronics & Communication Engineering',
    'BCA (Bachelor of Computer Applications)',
    'B.Sc. Computer Science',
    'MCA (Master of Computer Applications)',
];

$errors = [];

// Server-side validation for all fields
if ($data['full_name'] === '' || mb_strlen($data['full_name']) < 2) {
    $errors['full_name'] = 'Full Name is required (at least 2 characters).';
}

if ($data['dob'] === '') {
    $errors['dob'] = 'Date of Birth is required.';
} else {
    $dobObj = DateTime::createFromFormat('Y-m-d', $data['dob']);
    $today = new DateTime('today');
    if (!$dobObj || $dobObj->format('Y-m-d') !== $data['dob'] || $dobObj >= $today) {
        $errors['dob'] = 'Please enter a valid Date of Birth in the past.';
    }
}

if (!in_array($data['gender'], $allowedGenders, true)) {
    $errors['gender'] = 'Please select a valid gender.';
}

if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}

if (!preg_match('/^[0-9]{10}$/', $data['mobile'])) {
    $errors['mobile'] = 'Mobile Number must be exactly 10 digits.';
}

if ($data['address'] === '' || mb_strlen($data['address']) < 5) {
    $errors['address'] = 'Full Address is required (at least 5 characters).';
}

if ($data['state'] === '') {
    $errors['state'] = 'State is required.';
}

if ($data['district'] === '') {
    $errors['district'] = 'District is required.';
}

if (!preg_match('/^[0-9]{6}$/', $data['pin_code'])) {
    $errors['pin_code'] = 'PIN Code must be exactly 6 digits.';
}

if ($data['qualification'] === '') {
    $errors['qualification'] = 'Previous Qualification is required.';
}

if ($data['institution'] === '') {
    $errors['institution'] = 'School / College Name is required.';
}

if ($data['score'] === '') {
    $errors['score'] = 'Percentage or CGPA is required.';
}

if (!in_array($data['course'], $allowedCourses, true)) {
    $errors['course'] = 'Please select a valid course from the list.';
}

if (!in_array($data['study_mode'], $allowedModes, true)) {
    $errors['study_mode'] = 'Please select a preferred study mode.';
}

// If any server-side validation fails, do NOT show success; redirect back with errors and preserved input
if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['old_input'] = $data;
    header('Location: index.php#registration-section');
    exit;
}

$submittedAt = date('d M Y, h:i A');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Application Confirmation - Online Student Registration Portal.">
  <title>Application Submitted | Online Student Registration Portal</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/print.css" media="print">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <header class="site-header">
    <div class="container header-inner">
      <a class="site-logo" href="index.php">
        <span class="logo-mark" aria-hidden="true">SR</span>
        <span class="logo-text">Online Student Registration Portal</span>
      </a>

      <nav class="site-nav" aria-label="Primary">
        <ul class="site-menu site-menu-static">
          <li><a href="index.php">Back to Home</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main id="main-content" class="container page-main">
    <section class="form-card" aria-labelledby="confirm-heading">
      <!-- Success Message -->
      <div class="alert-banner alert-success" role="status">
        <span class="success-icon" aria-hidden="true">&#10003;</span>
        <div>
          <strong>Your application has been submitted successfully!</strong>
          <p class="alert-subtext">Submitted on <?php echo esc($submittedAt); ?>. Please review your details below.</p>
        </div>
      </div>

      <div class="confirm-header">
        <h1 id="confirm-heading">Application Summary</h1>
      </div>

      <!-- Section 1: Personal Information -->
      <div class="summary-section">
        <h2>1. Personal Information</h2>
        <dl class="summary-list">
          <div class="summary-row">
            <dt>Full Name</dt>
            <dd><?php echo esc($data['full_name']); ?></dd>
          </div>
          <div class="summary-row">
            <dt>Date of Birth</dt>
            <dd><?php echo esc(date('d M Y', strtotime($data['dob']))); ?></dd>
          </div>
          <div class="summary-row">
            <dt>Gender</dt>
            <dd><?php echo esc($data['gender']); ?></dd>
          </div>
          <div class="summary-row">
            <dt>Email Address</dt>
            <dd><?php echo esc($data['email']); ?></dd>
          </div>
          <div class="summary-row">
            <dt>Mobile Number</dt>
            <dd><?php echo esc($data['mobile']); ?></dd>
          </div>
        </dl>
      </div>

      <!-- Section 2: Address Information -->
      <div class="summary-section">
        <h2>2. Address Information</h2>
        <dl class="summary-list">
          <div class="summary-row">
            <dt>Full Address</dt>
            <dd><?php echo nl2br(esc($data['address'])); ?></dd>
          </div>
          <div class="summary-row">
            <dt>State</dt>
            <dd><?php echo esc($data['state']); ?></dd>
          </div>
          <div class="summary-row">
            <dt>District</dt>
            <dd><?php echo esc($data['district']); ?></dd>
          </div>
          <div class="summary-row">
            <dt>PIN Code</dt>
            <dd><?php echo esc($data['pin_code']); ?></dd>
          </div>
        </dl>
      </div>

      <!-- Section 3: Educational Information -->
      <div class="summary-section">
        <h2>3. Educational Information</h2>
        <dl class="summary-list">
          <div class="summary-row">
            <dt>Previous Qualification</dt>
            <dd><?php echo esc($data['qualification']); ?></dd>
          </div>
          <div class="summary-row">
            <dt>School / College Name</dt>
            <dd><?php echo esc($data['institution']); ?></dd>
          </div>
          <div class="summary-row">
            <dt>Percentage or CGPA</dt>
            <dd><?php echo esc($data['score']); ?></dd>
          </div>
        </dl>
      </div>

      <!-- Section 4: Application Information -->
      <div class="summary-section">
        <h2>4. Application Information</h2>
        <dl class="summary-list">
          <div class="summary-row">
            <dt>Course Applying For</dt>
            <dd><?php echo esc($data['course']); ?></dd>
          </div>
          <div class="summary-row">
            <dt>Preferred Study Mode</dt>
            <dd><?php echo esc($data['study_mode']); ?></dd>
          </div>
        </dl>
      </div>

      <div class="form-actions no-print">
        <button type="button" class="btn btn-primary" id="print-application-btn">Print Application</button>
        <a href="index.php" class="btn btn-secondary">Back to Home</a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <p>&copy; <span id="current-year"><?php echo date('Y'); ?></span> Online Student Registration Portal. All rights reserved.</p>
    </div>
  </footer>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <script src="js/script.js"></script>
</body>
</html>
