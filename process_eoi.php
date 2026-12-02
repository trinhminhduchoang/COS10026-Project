<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once "security.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: apply_en.php");
    exit();
}


$jobReference  = isset($_POST['jobReference']) ? strtoupper(trim($_POST['jobReference'])) : '';
$firstName     = isset($_POST['firstName']) ? trim($_POST['firstName']) : '';
$lastName      = isset($_POST['lastName']) ? trim($_POST['lastName']) : '';
$dateOfBirth   = isset($_POST['dateOfBirth']) ? trim($_POST['dateOfBirth']) : '';
$gender        = isset($_POST['gender']) ? trim($_POST['gender']) : '';
$streetAddress = isset($_POST['streetAddress']) ? trim($_POST['streetAddress']) : '';
$suburb        = isset($_POST['suburb']) ? trim($_POST['suburb']) : '';
$state         = isset($_POST['state']) ? trim($_POST['state']) : '';
$postcode      = isset($_POST['postcode']) ? trim($_POST['postcode']) : '';
$email         = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone         = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$otherSkills   = isset($_POST['otherSkills']) ? trim($_POST['otherSkills']) : '';


$skillsArr = (isset($_POST['skills']) && is_array($_POST['skills'])) ? $_POST['skills'] : [];
$skillsStr = implode(", ", array_map('trim', $skillsArr));


$errors = [];
$validStates = ['VIC', 'NSW', 'QLD', 'NT', 'WA', 'SA', 'TAS', 'ACT'];

if (!preg_match('/^[A-Za-z0-9]{5}$/', $jobReference)) {
    $errors[] = "Job reference must be exactly 5 alphanumeric characters.";
}
if (preg_match("/\A[\p{L}][\p{L} .'-]{0,39}\z/u", $firstName) !== 1) {
    $errors['firstName'] = "Use 1 to 40 letters for your first name. Spaces, periods, hyphens, and apostrophes are okay.";
}
if (preg_match("/\A[\p{L}][\p{L} .'-]{0,39}\z/u", $lastName) !== 1) {
    $errors['lastName'] = "Use 1 to 40 letters for your last name. Spaces, periods, hyphens, and apostrophes are okay.";
}

$dob = DateTimeImmutable::createFromFormat('!Y-m-d', $dateOfBirth);
$dobErrors = DateTimeImmutable::getLastErrors();
if (
    $dateOfBirth === ''
    || $dob === false
    || ($dobErrors !== false && ($dobErrors['warning_count'] > 0 || $dobErrors['error_count'] > 0))
    || ($dob !== false && $dob->format('Y-m-d') !== $dateOfBirth)
) {
    $errors['dateOfBirth'] = "Enter a real date of birth.";
} else {
    $today = new DateTimeImmutable('today');
    $age = $dob->diff($today);
    if ($dob > $today || $age->y < 15 || $age->y > 80) {
        $errors['dateOfBirth'] = "You must be between 15 and 80 years old to apply.";
    }
}

if (!in_array($gender, ['female', 'male', 'prefer-not-to-say'], true)) {
    $errors['gender'] = "Choose one of the options.";
}

$textLength = static function (string $value): int {
    $length = preg_match_all('/./us', $value);
    return $length === false ? PHP_INT_MAX : $length;
};

foreach ([$streetAddress, $suburb, $otherSkills] as $textValue) {
    if (preg_match('//u', $textValue) !== 1) {
        $errors['otherSkills'] = "Some text could not be read. Please re-enter it.";
        break;
    }
}

if ($streetAddress === '' || $textLength($streetAddress) > 80) {
    $errors['streetAddress'] = "Enter your street address (up to 80 characters).";
}
if ($suburb === '' || $textLength($suburb) > 80) {
    $errors['suburb'] = "Enter your suburb or town (up to 80 characters).";
}
if (!in_array($state, $validStates, true)) {
    $errors['state'] = "Choose an Australian state or territory from the list.";
}
if (!preg_match('/^[0-9]{4,6}$/', $postcode)) {
    $errors['postcode'] = "Enter a postcode with 4 to 6 digits.";
}
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Enter an email address in the usual format, such as name@example.com.";
}
if (!preg_match('/^[0-9]{8,12}$/', $phone)) {
    $errors['phone'] = "Enter a phone number using 8 to 12 digits, with no spaces.";
}


$cvPath = null;
if (isset($_FILES['cv']) && $_FILES['cv']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['cv']['error'] === UPLOAD_ERR_OK) {
        $allowedExt = ['pdf', 'jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            $errors[] = "CV file must be a PDF or image (JPG, PNG, WEBP).";
        } else {
            $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = $fileInfo ? finfo_file($fileInfo, $file['tmp_name']) : false;
            if ($fileInfo) {
                finfo_close($fileInfo);
            }

            $mimeExtensions = [
                'application/pdf' => 'pdf',
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];
            if (!is_string($mimeType) || !isset($mimeExtensions[$mimeType])) {
                $errors['cv'] = "Your CV must be a PDF, JPG, PNG, or WEBP file.";
            } else {
                $upload = [
                    'temporary_path' => $file['tmp_name'],
                    'extension' => $mimeExtensions[$mimeType],
                ];
            }
        }
    } else {
        $errors[] = "Error uploading CV file.";
    }
}


if (!empty($errors)) {
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><title>Application Error</title></head><body style='font-family: Arial, sans-serif; padding: 30px;'>";
    echo "<h2>Please fix the following errors:</h2><ul>";
    foreach ($errors as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }
    echo "</ul><p><a href='javascript:history.back()'>← Go back and fix</a></p></body></html>";
    exit();
}


$sql = "INSERT INTO eoi (
            job_reference, first_name, last_name, dob, gender,
            street, suburb, state, postcode, email, phone,
            other_skills, cv_path
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Database prepare error: " . htmlspecialchars($conn->error));
}

$stmt->bind_param(
    "ssssssssssssss",
    $jobReference,
    $firstName,
    $lastName,
    $dateOfBirth,
    $gender,
    $streetAddress,
    $suburb,
    $state,
    $postcode,
    $email,
    $phone,
    $skillsStr,
    $otherSkills,
    $cvPath
);

if ($stmt->execute()) {
    $eoiNumber = $stmt->insert_id;
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><title>Application Submitted</title></head><body style='font-family: Arial, sans-serif; padding: 30px;'>";
    echo "<h2>Application Submitted Successfully!</h2>";
    echo "<p>Thank you, <strong>" . htmlspecialchars($firstName . " " . $lastName) . "</strong>.</p>";
    echo "<p>Your EOI Reference Number is: <strong>#" . (int)$eoiNumber . "</strong></p>";
    echo "<p><a href='index_en.php'>Return to Home</a> | <a href='manage.php'>Manage Applications</a></p>";
    echo "</body></html>";
} else {
    echo "Database insert error: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Submitted</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 30px;">
    <h2>Application Submitted Successfully!</h2>
    <p>Thank you, <strong><?php echo htmlspecialchars($firstName . ' ' . $lastName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></strong>.</p>
    <p>Your application number is: <strong>#<?php echo (int) $eoiNumber; ?></strong></p>
    <p><a href="index.php">Return to Home</a></p>
</body>
</html>
<?php exit(); ?>