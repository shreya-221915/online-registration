<?php
// Start PHP session to retrieve server-side validation errors and preserved input (if redirected back from submit.php)
session_start();

$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['old_input'] ?? [];

// Clear flash session data after reading
unset($_SESSION['form_errors'], $_SESSION['old_input']);

/**
 * Safely escape and return previously entered form values.
 */
function old_val(array $old, string $key): string {
    return htmlspecialchars($old[$key] ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Return server-side error message for a given field, if any.
 */
function err_msg(array $errors, string $key): string {
    return $errors[$key] ?? '';
}

$courses = [
    'B.E. Computer Science & Engineering',
    'B.E. Information Science & Engineering',
    'B.E. Electronics & Communication Engineering',
    'BCA (Bachelor of Computer Applications)',
    'B.Sc. Computer Science',
    'MCA (Master of Computer Applications)',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Online Student Registration Portal for submitting student admission applications.">
  <title>Online Student Registration Portal</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/print.css" media="print">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <!-- Header & Responsive Navigation Bar -->
  <header class="site-header">
    <div class="container header-inner">
      <a class="site-logo" href="index.php">
        <span class="logo-mark" aria-hidden="true">SR</span>
        <span class="logo-text">Online Student Registration Portal</span>
      </a>

      <nav class="site-nav" aria-label="Primary">
        <button
          class="menu-button"
          type="button"
          popovertarget="site-menu"
          popovertargetaction="toggle"
          aria-controls="site-menu"
          aria-expanded="false"
        >
          <svg class="menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
          </svg>
          <span>Menu</span>
        </button>

        <ul id="site-menu" class="site-menu" popover="auto">
          <li><a href="#home" aria-current="page">Home</a></li>
          <li><a href="#instructions">Instructions</a></li>
          <li><a href="#registration-section">Apply Now</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main id="main-content">
    <!-- Page 1 Section: Welcome Hero -->
    <section class="hero-section" id="home">
      <div class="container hero-grid">
        <div class="hero-content">
          <p class="eyebrow">Academic Admissions</p>
          <h1>Online Student Registration Portal</h1>
          <p class="lead">
            Welcome to the official Online Student Registration Portal. Submit your personal,
            address, educational, and course application details quickly and securely in one place.
          </p>
          <div class="cta-group">
            <a href="#registration-section" class="btn btn-primary" id="apply-now-btn">Apply Now</a>
            <a href="#instructions" class="btn btn-secondary">Read Instructions</a>
          </div>
        </div>

        <aside class="info-card" aria-label="Portal Highlights">
          <h2>Application Highlights</h2>
          <ul class="highlight-list">
            <li>Simple 4-step structured form</li>
            <li>Instant client-side &amp; PHP validation</li>
            <li>Formatted confirmation summary</li>
            <li>One-click print-ready application copy</li>
          </ul>
        </aside>
      </div>
    </section>

    <!-- Registration Instructions -->
    <section class="section" id="instructions">
      <div class="container">
        <div class="section-header">
          <h2>Registration Instructions</h2>
          <p>Please review these guidelines before filling out the application form.</p>
        </div>
        <div class="cards-grid">
          <article class="card">
            <h3>1. Accurate Details</h3>
            <p>
              Ensure your full name, date of birth, and educational scores match your official
              academic records.
            </p>
          </article>
          <article class="card">
            <h3>2. Valid Contact Info</h3>
            <p>
              Provide an active email address and a 10-digit mobile number along with your 6-digit
              postal PIN code.
            </p>
          </article>
          <article class="card">
            <h3>3. Required Fields</h3>
            <p>
              All fields marked with <span class="req-star">*</span> are mandatory. The form checks
              both in your browser and on the PHP server.
            </p>
          </article>
          <article class="card">
            <h3>4. Print Confirmation</h3>
            <p>
              After successful submission, review your formatted application summary and use the
              Print Application button for your records.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- Page 2 Section: Application Form -->
    <section class="section section-alt" id="registration-section" aria-labelledby="form-heading">
      <div class="container">
        <div class="form-card">
          <div class="form-header">
            <h2 id="form-heading">Student Application Form</h2>
            <p>Fields marked with <span class="req-star" aria-hidden="true">*</span> are required.</p>
          </div>

          <?php if (!empty($errors)): ?>
            <div class="alert-banner alert-error" role="alert" id="server-error-summary" tabindex="-1">
              <strong>Please correct the following server validation errors:</strong>
              <ul>
                <?php foreach ($errors as $msg): ?>
                  <li><?php echo htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <div id="client-error-summary" class="alert-banner alert-error" role="alert" hidden tabindex="-1">
            <strong>Please fix the highlighted fields below before submitting.</strong>
          </div>

          <form id="registration-form" action="submit.php" method="POST" novalidate>
            <!-- Section A: Personal Information -->
            <fieldset class="section-fieldset">
              <legend class="section-legend">1. Personal Information</legend>
              <div class="form-grid">
                <div class="form-group form-group-full">
                  <label for="full_name">Full Name <span class="req-star" aria-hidden="true">*</span></label>
                  <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="<?php echo old_val($old, 'full_name'); ?>"
                    placeholder="Enter your full name"
                    autocomplete="name"
                    maxlength="100"
                    required
                    aria-invalid="<?php echo err_msg($errors, 'full_name') ? 'true' : 'false'; ?>"
                    data-error="full_name_error"
                  >
                  <div id="full_name_error" class="error-msg" <?php echo err_msg($errors, 'full_name') ? '' : 'hidden'; ?>>
                    <span role="img" aria-label="Error">!</span>
                    <span class="error-text"><?php echo htmlspecialchars(err_msg($errors, 'full_name') ?: 'Please enter your full name (at least 2 characters).', ENT_QUOTES, 'UTF-8'); ?></span>
                  </div>
                </div>

                <div class="form-group">
                  <label for="dob">Date of Birth <span class="req-star" aria-hidden="true">*</span></label>
                  <input
                    type="date"
                    id="dob"
                    name="dob"
                    value="<?php echo old_val($old, 'dob'); ?>"
                    autocomplete="bday"
                    required
                    aria-invalid="<?php echo err_msg($errors, 'dob') ? 'true' : 'false'; ?>"
                    data-error="dob_error"
                  >
                  <div id="dob_error" class="error-msg" <?php echo err_msg($errors, 'dob') ? '' : 'hidden'; ?>>
                    <span role="img" aria-label="Error">!</span>
                    <span class="error-text"><?php echo htmlspecialchars(err_msg($errors, 'dob') ?: 'Please select a valid date of birth in the past.', ENT_QUOTES, 'UTF-8'); ?></span>
                  </div>
                </div>

                <div class="form-group">
                  <fieldset class="radio-fieldset">
                    <legend>Gender <span class="req-star" aria-hidden="true">*</span></legend>
                    <div class="radio-group">
                      <?php
                      $selectedGender = $old['gender'] ?? '';
                      foreach (['Male', 'Female', 'Other'] as $g):
                          $gid = 'gender_' . strtolower($g);
                      ?>
                        <label class="radio-option" for="<?php echo $gid; ?>">
                          <input
                            type="radio"
                            id="<?php echo $gid; ?>"
                            name="gender"
                            value="<?php echo $g; ?>"
                            <?php echo ($selectedGender === $g) ? 'checked' : ''; ?>
                            required
                          >
                          <span><?php echo $g; ?></span>
                        </label>
                      <?php endforeach; ?>
                    </div>
                    <div id="gender_error" class="error-msg" <?php echo err_msg($errors, 'gender') ? '' : 'hidden'; ?>>
                      <span role="img" aria-label="Error">!</span>
                      <span class="error-text"><?php echo htmlspecialchars(err_msg($errors, 'gender') ?: 'Please select your gender.', ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                  </fieldset>
                </div>

                <div class="form-group">
                  <label for="email">Email Address <span class="req-star" aria-hidden="true">*</span></label>
                  <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo old_val($old, 'email'); ?>"
                    placeholder="e.g., student@example.com"
                    autocomplete="email"
                    autocorrect="off"
                    autocapitalize="none"
                    spellcheck="false"
                    required
                    aria-invalid="<?php echo err_msg($errors, 'email') ? 'true' : 'false'; ?>"
                    data-error="email_error"
                  >
                  <div id="email_error" class="error-msg" <?php echo err_msg($errors, 'email') ? '' : 'hidden'; ?>>
                    <span role="img" aria-label="Error">!</span>
                    <span class="error-text"><?php echo htmlspecialchars(err_msg($errors, 'email') ?: 'Please enter a valid email address.', ENT_QUOTES, 'UTF-8'); ?></span>
                  </div>
                </div>

                <div class="form-group">
                  <label for="mobile">Mobile Number <span class="req-star" aria-hidden="true">*</span></label>
                  <input
                    type="tel"
                    id="mobile"
                    name="mobile"
                    value="<?php echo old_val($old, 'mobile'); ?>"
                    placeholder="10-digit mobile number"
                    inputmode="numeric"
                    autocomplete="tel-national"
                    maxlength="10"
                    required
                    aria-invalid="<?php echo err_msg($errors, 'mobile') ? 'true' : 'false'; ?>"
                    data-error="mobile_error"
                  >
                  <div id="mobile_error" class="error-msg" <?php echo err_msg($errors, 'mobile') ? '' : 'hidden'; ?>>
                    <span role="img" aria-label="Error">!</span>
                    <span class="error-text"><?php echo htmlspecialchars(err_msg($errors, 'mobile') ?: 'Please enter a valid 10-digit mobile number.', ENT_QUOTES, 'UTF-8'); ?></span>
                  </div>
                </div>
              </div>
            </fieldset>

            <!-- Section B: Address Information -->
            <fieldset class="section-fieldset">
              <legend class="section-legend">2. Address Information</legend>
              <div class="form-grid">
                <div class="form-group form-group-full">
                  <label for="address">Full Address <span class="req-star" aria-hidden="true">*</span></label>
                  <textarea
                    id="address"
                    name="address"
                    rows="3"
                    placeholder="House No., Street, Village / Locality"
                    autocomplete="street-address"
                    maxlength="300"
                    required
                    aria-invalid="<?php echo err_msg($errors, 'address') ? 'true' : 'false'; ?>"
                    data-error="address_error"
                  ><?php echo old_val($old, 'address'); ?></textarea>
                  <div id="address_error" class="error-msg" <?php echo err_msg($errors, 'address') ? '' : 'hidden'; ?>>
                    <span role="img" aria-label="Error">!</span>
                    <span class="error-text"><?php echo htmlspecialchars(err_msg($errors, 'address') ?: 'Please enter your full address (at least 5 characters).', ENT_QUOTES, 'UTF-8'); ?></span>
                  </div>
                </div>

                <div class="form-group">
                  <label for="state">State <span class="req-star" aria-hidden="true">*</span></label>
                  <input
                    type="text"
                    id="state"
                    name="state"
                    value="<?php echo old_val($old, 'state'); ?>"
                    placeholder="e.g., Karnataka"
                    autocomplete="address-level1"
                    maxlength="80"
                    required
                    aria-invalid="<?php echo err_msg($errors, 'state') ? 'true' : 'false'; ?>"
                    data-error="state_error"
                  >
                  <div id="state_error" class="error-msg" <?php echo err_msg($errors, 'state') ? '' : 'hidden'; ?>>
                    <span role="img" aria-label="Error">!</span>
                    <span class="error-text"><?php echo htmlspecialchars(err_msg($errors, 'state') ?: 'Please enter your state.', ENT_QUOTES, 'UTF-8'); ?></span>
                  </div>
                </div>

                <div class="form-group">
                  <label for="district">District <span class="req-star" aria-hidden="true">*</span></label>
                  <input
                    type="text"
                    id="district"
                    name="district"
                    value="<?php echo old_val($old, 'district'); ?>"
                    placeholder="e.g., Udupi"
                    autocomplete="address-level2"
                    maxlength="80"
                    required
                    aria-invalid="<?php echo err_msg($errors, 'district') ? 'true' : 'false'; ?>"
                    data-error="district_error"
                  >
                  <div id="district_error" class="error-msg" <?php echo err_msg($errors, 'district') ? '' : 'hidden'; ?>>
                    <span role="img" aria-label="Error">!</span>
                    <span class="error-text"><?php echo htmlspecialchars(err_msg($errors, 'district') ?: 'Please enter your district.', ENT_QUOTES, 'UTF-8'); ?></span>
                  </div>
                </div>

                <div class="form-group">
                  <label for="pin_code">PIN Code <span class="req-star" aria-hidden="true">*</span></label>
                  <input
                    type="text"
                    id="pin_code"
                    name="pin_code"
                    value="<?php echo old_val($old, 'pin_code'); ?>"
                    placeholder="6-digit PIN code"
                    inputmode="numeric"
                    autocomplete="postal-code"
                    maxlength="6"
                    required
                    aria-invalid="<?php echo err_msg($errors, 'pin_code') ? 'true' : 'false'; ?>"
                    data-error="pin_code_error"
                  >
                  <div id="pin_code_error" class="error-msg" <?php echo err_msg($errors, 'pin_code') ? '' : 'hidden'; ?>>
                    <span role="img" aria-label="Error">!</span>
                    <span class="error-text"><?php echo htmlspecialchars(err_msg($errors, 'pin_code') ?: 'Please enter a valid 6-digit PIN code.', ENT_QUOTES, 'UTF-8'); ?></span>
                  </div>
                </div>
              </div>
            </fieldset>

            <!-- Section C: Educational Information -->
            <fieldset class="section-fieldset">
              <legend class="section-legend">3. Educational Information</legend>
              <div class="form-grid">
                <div class="form-group">
                  <label for="qualification">Previous Qualification <span class="req-star" aria-hidden="true">*</span></label>
                  <input
                    type="text"
                    id="qualification"
                    name="qualification"
                    value="<?php echo old_val($old, 'qualification'); ?>"
                    placeholder="e.g., 12th / Pre-University / Diploma"
                    maxlength="100"
                    required
                    aria-invalid="<?php echo err_msg($errors, 'qualification') ? 'true' : 'false'; ?>"
                    data-error="qualification_error"
                  >
                  <div id="qualification_error" class="error-msg" <?php echo err_msg($errors, 'qualification') ? '' : 'hidden'; ?>>
                    <span role="img" aria-label="Error">!</span>
                    <span class="error-text"><?php echo htmlspecialchars(err_msg($errors, 'qualification') ?: 'Please enter your previous qualification.', ENT_QUOTES, 'UTF-8'); ?></span>
                  </div>
                </div>

                <div class="form-group">
                  <label for="institution">School / College Name <span class="req-star" aria-hidden="true">*</span></label>
                  <input
                    type="text"
                    id="institution"
                    name="institution"
                    value="<?php echo old_val($old, 'institution'); ?>"
                    placeholder="Enter your school or college name"
                    maxlength="150"
                    required
                    aria-invalid="<?php echo err_msg($errors, 'institution') ? 'true' : 'false'; ?>"
                    data-error="institution_error"
                  >
                  <div id="institution_error" class="error-msg" <?php echo err_msg($errors, 'institution') ? '' : 'hidden'; ?>>
                    <span role="img" aria-label="Error">!</span>
                    <span class="error-text"><?php echo htmlspecialchars(err_msg($errors, 'institution') ?: 'Please enter your school or college name.', ENT_QUOTES, 'UTF-8'); ?></span>
                  </div>
                </div>

                <div class="form-group">
                  <label for="score">Percentage or CGPA <span class="req-star" aria-hidden="true">*</span></label>
                  <input
                    type="text"
                    id="score"
                    name="score"
                    value="<?php echo old_val($old, 'score'); ?>"
                    placeholder="e.g., 91% or 8.8 CGPA"
                    maxlength="30"
                    required
                    aria-invalid="<?php echo err_msg($errors, 'score') ? 'true' : 'false'; ?>"
                    data-error="score_error"
                  >
                  <div id="score_error" class="error-msg" <?php echo err_msg($errors, 'score') ? '' : 'hidden'; ?>>
                    <span role="img" aria-label="Error">!</span>
                    <span class="error-text"><?php echo htmlspecialchars(err_msg($errors, 'score') ?: 'Please enter your percentage or CGPA.', ENT_QUOTES, 'UTF-8'); ?></span>
                  </div>
                </div>
              </div>
            </fieldset>

            <!-- Section D: Application Information -->
            <fieldset class="section-fieldset">
              <legend class="section-legend">4. Application Information</legend>
              <div class="form-grid">
                <div class="form-group">
                  <label for="course">Course Applying For <span class="req-star" aria-hidden="true">*</span></label>
                  <select
                    id="course"
                    name="course"
                    required
                    aria-invalid="<?php echo err_msg($errors, 'course') ? 'true' : 'false'; ?>"
                    data-error="course_error"
                  >
                    <option value="">-- Select a Course --</option>
                    <?php
                    $selectedCourse = $old['course'] ?? '';
                    foreach ($courses as $courseOption):
                    ?>
                      <option value="<?php echo htmlspecialchars($courseOption, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($selectedCourse === $courseOption) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($courseOption, ENT_QUOTES, 'UTF-8'); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                  <div id="course_error" class="error-msg" <?php echo err_msg($errors, 'course') ? '' : 'hidden'; ?>>
                    <span role="img" aria-label="Error">!</span>
                    <span class="error-text"><?php echo htmlspecialchars(err_msg($errors, 'course') ?: 'Please select the course you are applying for.', ENT_QUOTES, 'UTF-8'); ?></span>
                  </div>
                </div>

                <div class="form-group">
                  <fieldset class="radio-fieldset">
                    <legend>Preferred Study Mode <span class="req-star" aria-hidden="true">*</span></legend>
                    <div class="radio-group">
                      <?php
                      $selectedMode = $old['study_mode'] ?? '';
                      foreach (['Online', 'Offline'] as $mode):
                          $mid = 'mode_' . strtolower($mode);
                      ?>
                        <label class="radio-option" for="<?php echo $mid; ?>">
                          <input
                            type="radio"
                            id="<?php echo $mid; ?>"
                            name="study_mode"
                            value="<?php echo $mode; ?>"
                            <?php echo ($selectedMode === $mode) ? 'checked' : ''; ?>
                            required
                          >
                          <span><?php echo $mode; ?></span>
                        </label>
                      <?php endforeach; ?>
                    </div>
                    <div id="study_mode_error" class="error-msg" <?php echo err_msg($errors, 'study_mode') ? '' : 'hidden'; ?>>
                      <span role="img" aria-label="Error">!</span>
                      <span class="error-text"><?php echo htmlspecialchars(err_msg($errors, 'study_mode') ?: 'Please select a preferred study mode.', ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                  </fieldset>
                </div>
              </div>
            </fieldset>

            <div class="form-actions">
              <button type="submit" class="btn btn-primary" id="submit-btn">Submit Application</button>
              <button type="reset" class="btn btn-secondary" id="reset-btn">Reset</button>
            </div>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <p>&copy; <span id="current-year"><?php echo date('Y'); ?></span> Online Student Registration Portal. All rights reserved.</p>
      <div class="footer-links">
        <a href="#home">Back to Top &uarr;</a>
      </div>
    </div>
  </footer>

  <div id="live-announcer" class="visually-hidden" aria-live="polite"></div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <script src="js/script.js"></script>
</body>
</html>
