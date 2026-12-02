<?php
session_start();
require_once "settings.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: apply_en.php");
    exit();
}

$readPostString = function ($key) {
    return isset($_POST[$key]) && is_string($_POST[$key])
        ? stripslashes(trim($_POST[$key]))
        : '';
};

$jobReference  = strtoupper($readPostString('jobReference'));
$firstName     = $readPostString('firstName');
$lastName      = $readPostString('lastName');
$dateOfBirth   = $readPostString('dateOfBirth');
$gender        = $readPostString('gender');
$streetAddress = $readPostString('streetAddress');
$suburb        = $readPostString('suburb');
$state         = $readPostString('state');
$postcode      = $readPostString('postcode');
$email         = $readPostString('email');
$phone         = $readPostString('phone');
$otherSkills   = $readPostString('otherSkills');

$errors = [];
$allowedSkills = [
    'web-development',
    'accessible-design',
    'learning-design',
    'user-research',
    'content-writing',
    'project-management'
];
$skillsArr = [];
if (isset($_POST['skills'])) {
    if (!is_array($_POST['skills'])) {
        $errors[] = "Please select valid skills.";
    } else {
        foreach ($_POST['skills'] as $skill) {
            if (!is_string($skill)) {
                $errors[] = "Please select valid skills.";
                continue;
            }
            $skill = stripslashes(trim($skill));
            if (!in_array($skill, $allowedSkills, true)) {
                $errors[] = "Please select valid skills.";
                continue;
            }
            $skillsArr[] = $skill;
        }
        $skillsArr = array_values(array_unique($skillsArr));
    }
}

$validStates = ['VIC', 'NSW', 'QLD', 'NT', 'WA', 'SA', 'TAS', 'ACT'];

if (!preg_match('/^[A-Za-z0-9]{5}$/', $jobReference)) {
    $errors[] = "Job reference must be exactly 5 alphanumeric characters.";
} else {
    $jobCheck = $conn->prepare("SELECT job_reference FROM jobs WHERE job_reference = ? AND is_active = 1 LIMIT 1");
    if (!$jobCheck) {
        $errors[] = "Unable to verify job reference at the moment.";
    } else {
        $jobCheck->bind_param("s", $jobReference);
        $jobCheck->execute();
        $jobCheck->store_result();
        if ($jobCheck->num_rows === 0) {
            $errors[] = "Application rejected: Job reference '{$jobReference}' does not exist or is no longer active. Please re-enter a valid reference code.";
        }
        $jobCheck->close();
    }
}
if (!preg_match('/^[A-Za-z]{1,20}$/', $firstName)) {
    $errors[] = "First name must contain 1 to 20 letters only.";
}
if (!preg_match('/^[A-Za-z]{1,20}$/', $lastName)) {
    $errors[] = "Last name must contain 1 to 20 letters only.";
}
if ($dateOfBirth === '') {
    $errors[] = "Date of birth is required.";
} else {
    $dobObj = DateTime::createFromFormat('Y-m-d', $dateOfBirth);
    if (!$dobObj) {
        $errors[] = "Invalid date of birth format.";
    } else {
        $age = $dobObj->diff(new DateTime())->y;
        if ($age < 15 || $age > 80) {
            $errors[] = "Applicant age must be between 15 and 80 years old.";
        }
    }
}
if (!in_array($gender, ['female', 'male', 'prefer-not-to-say'], true)) {
    $errors[] = "Please select a valid gender option.";
}
if ($streetAddress === '' || strlen($streetAddress) > 40) {
    $errors[] = "Street address is required (max 40 characters).";
}
if ($suburb === '' || strlen($suburb) > 40) {
    $errors[] = "Suburb/town is required (max 40 characters).";
}
if (!in_array($state, $validStates, true)) {
    $errors[] = "Please select a valid Australian state or territory.";
}
if (!preg_match('/^[0-9]{4}$/', $postcode)) {
    $errors[] = "Postcode must be exactly 4 digits.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}
if (!preg_match('/^[0-9]{8,12}$/', $phone)) {
    $errors[] = "Phone number must be 8 to 12 digits with no spaces.";
}

$cvPath = null;
if (isset($_FILES['cv']) && $_FILES['cv']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['cv']['error'] === UPLOAD_ERR_OK) {
        $allowedExt = ['pdf', 'jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            $errors[] = "CV file must be a PDF or image (JPG, PNG, WEBP).";
        } else {
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newFileName = uniqid("cv_", true) . "." . $ext;
            $targetFile  = $uploadDir . $newFileName;
            if (move_uploaded_file($_FILES['cv']['tmp_name'], $targetFile)) {
                $cvPath = $targetFile;
            } else {
                $errors[] = "Failed to save uploaded CV file.";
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

$conn->begin_transaction();
$stmt->bind_param(
    "sssssssssssss",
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
    $otherSkills,
    $cvPath
);

if (!$stmt->execute()) {
    $conn->rollback();
    die("Database insert error: " . htmlspecialchars($stmt->error));
}

$eoiNumber = $stmt->insert_id;
$skillStmt = $conn->prepare(
    "INSERT INTO eoi_skills (EOInumber, skill_id)
     SELECT ?, skill_id FROM skills WHERE skill_code = ?"
);
if (!$skillStmt) {
    $conn->rollback();
    die("Database prepare error: " . htmlspecialchars($conn->error));
}

foreach ($skillsArr as $skillCode) {
    $skillStmt->bind_param("is", $eoiNumber, $skillCode);
    if (!$skillStmt->execute()) {
        $conn->rollback();
        die("Database skill insert error: " . htmlspecialchars($skillStmt->error));
    }
}

if ($conn->commit()) {
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><title>Application Submitted</title></head><body style='font-family: Arial, sans-serif; padding: 30px;'>";
    echo "<h2>Application Submitted Successfully!</h2>";
    echo "<p>Thank you, <strong>" . htmlspecialchars($firstName . " " . $lastName) . "</strong>.</p>";
    echo "<p>Your EOI Reference Number is: <strong>#" . (int)$eoiNumber . "</strong></p>";
    echo "<p><a href='index_en.php'>Return to Home</a> | <a href='manage.php'>Manage Applications</a></p>";
    echo "</body></html>";
} else {
    $conn->rollback();
    echo "Database commit error: " . htmlspecialchars($conn->error);
}

$skillStmt->close();
$stmt->close();
$conn->close();