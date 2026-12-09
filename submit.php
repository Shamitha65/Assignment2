<?php
// submit.php - receives the form data and shows it nicely.

// Only accept data sent by the form (POST). If someone opens this file directly, send them back.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// Clean each value: trim() removes extra spaces,
// htmlspecialchars() stops anyone from injecting HTML/JavaScript into our page.
function clean($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

$name    = clean($_POST["name"]    ?? "");
$email   = trim($_POST["email"]    ?? "");
$phone   = trim($_POST["phone"]    ?? "");
$dob     = clean($_POST["dob"]     ?? "");
$gender  = clean($_POST["gender"]  ?? "");
$college = clean($_POST["college"] ?? "");
$year    = clean($_POST["year"]    ?? "");
$address = clean($_POST["address"] ?? "");
$topics  = $_POST["topics"] ?? [];
$agree   = $_POST["agree"] ?? "";

// Server-side check (in case JavaScript was switched off)
$errors = [];
if (strlen($name) < 3) $errors[] = "Name is too short.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email is not valid.";
if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) $errors[] = "Phone must be 10 digits.";
if ($dob == "" || $gender == "" || $college == "" || $year == "" || $address == "") $errors[] = "Please fill all fields.";
if (!is_array($topics) || count($topics) == 0) $errors[] = "Select at least one topic.";
if ($agree != "yes") $errors[] = "Please tick the confirmation box.";

// Make topics safe and join them as: HTML/CSS, JavaScript
$topicList = is_array($topics) ? implode(", ", array_map('clean', $topics)) : "";
$email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$phone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registration Result</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
<?php if (count($errors) > 0): ?>
  <h1>Registration failed</h1>
  <div class="errbox">
    <?php foreach ($errors as $err): ?>
      <p><?php echo $err; ?></p>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <h1>Registration Successful</h1>
  <p class="ok">Thank you, <?php echo $name; ?>! Your details are saved below.</p>
  <table>
    <tr><th>Full Name</th><td><?php echo $name; ?></td></tr>
    <tr><th>Email</th><td><?php echo $email; ?></td></tr>
    <tr><th>Phone</th><td><?php echo $phone; ?></td></tr>
    <tr><th>Date of Birth</th><td><?php echo $dob; ?></td></tr>
    <tr><th>Gender</th><td><?php echo $gender; ?></td></tr>
    <tr><th>College</th><td><?php echo $college; ?></td></tr>
    <tr><th>Year of Study</th><td><?php echo $year; ?></td></tr>
    <tr><th>Topics</th><td><?php echo $topicList; ?></td></tr>
    <tr><th>Address</th><td><?php echo nl2br($address); ?></td></tr>
  </table>
<?php endif; ?>
  <a class="back" href="index.html">Go back to form</a>
</div>
</body>
</html>
