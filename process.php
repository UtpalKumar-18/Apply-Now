<?php
// process.php receives the submitted form using the POST method.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// Clean values before displaying them in the browser.
function clean($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, "UTF-8");
}

$fullName = clean($_POST["full_name"] ?? "");
$emailRaw = trim($_POST["email"] ?? "");
$email = clean($emailRaw);
$phoneRaw = trim($_POST["phone"] ?? "");
$phone = clean($phoneRaw);
$dob = clean($_POST["dob"] ?? "");
$gender = clean($_POST["gender"] ?? "");
$applicationType = clean($_POST["application_type"] ?? "");
$applyingFor = clean($_POST["applying_for"] ?? "");
$qualification = clean($_POST["qualification"] ?? "");
$address = clean($_POST["address"] ?? "");
$reason = clean($_POST["reason"] ?? "");
$declaration = isset($_POST["declaration"]);

$errors = [];
if (strlen($fullName) < 2) $errors[] = "Please enter a valid name.";
if (!filter_var($emailRaw, FILTER_VALIDATE_EMAIL)) $errors[] = "Please enter a valid email address.";
if (!preg_match('/^[0-9]{10}$/', $phoneRaw)) $errors[] = "Please enter a valid 10-digit mobile number.";
if (!$dob || $dob > date("Y-m-d")) $errors[] = "Please enter a valid date of birth.";
if (!$gender || !$applicationType || !$applyingFor || !$qualification || !$address) {
    $errors[] = "Please complete all required fields.";
}
if (!$declaration) $errors[] = "Please accept the declaration.";

function displayValue($value) {
    return $value === "" ? "Not provided" : $value;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application status | ApplyNow</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="topbar">
    <a class="logo" href="index.html"><span class="logo-icon">A</span> ApplyNow</a>
    <span class="top-note">ONLINE APPLICATION PORTAL</span>
  </header>
  <main class="container">
    <?php if (!empty($errors)): ?>
      <section class="result-card">
        <h1>Application not submitted</h1>
        <p class="result-intro">Please return to the form and correct these details:</p>
        <ul>
          <?php foreach ($errors as $error): ?>
            <li><?= clean($error) ?></li>
          <?php endforeach; ?>
        </ul>
        <a class="back-link" href="index.html">Back to application</a>
      </section>
    <?php else: ?>
      <section class="result-card">
        <div class="success-icon">✓</div>
        <p class="eyebrow">SUBMISSION COMPLETE</p>
        <h1>Application submitted!</h1>
        <p class="result-intro">Thank you, <?= $fullName ?>. Your information has been received. Here is your application summary.</p>
        <div class="result-grid">
          <div class="result-item"><small>Full name</small><strong><?= displayValue($fullName) ?></strong></div>
          <div class="result-item"><small>Email address</small><strong><?= displayValue($email) ?></strong></div>
          <div class="result-item"><small>Mobile number</small><strong><?= displayValue($phone) ?></strong></div>
          <div class="result-item"><small>Date of birth</small><strong><?= displayValue($dob) ?></strong></div>
          <div class="result-item"><small>Gender</small><strong><?= displayValue($gender) ?></strong></div>
          <div class="result-item"><small>Application type</small><strong><?= displayValue($applicationType) ?></strong></div>
          <div class="result-item"><small>Applying for</small><strong><?= displayValue($applyingFor) ?></strong></div>
          <div class="result-item"><small>Highest qualification</small><strong><?= displayValue($qualification) ?></strong></div>
          <div class="result-item wide"><small>Address</small><strong><?= displayValue($address) ?></strong></div>
          <div class="result-item wide"><small>Reason for applying</small><strong><?= displayValue($reason) ?></strong></div>
        </div>
        <a class="back-link" href="index.html">Submit another application</a>
      </section>
    <?php endif; ?>
    <footer>© 2026 ApplyNow · Online Application Portal</footer>
  </main>
</body>
</html>
