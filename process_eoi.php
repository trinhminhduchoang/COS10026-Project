<?php
session_start();
require_once "settings.php";
require_once "security.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: apply_en.php");
    exit();
}

if (!csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    die("Invalid or expired security token.");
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
        $errors['skills'] = "Please select valid skills.";
    } else {
        foreach ($_POST['skills'] as $skill) {
            if (!is_string($skill)) {
                $errors['skills'] = "Please select valid skills.";
                continue;
            }
            $skill = stripslashes(trim($skill));
            if (!in_array($skill, $allowedSkills, true)) {
                $errors['skills'] = "Please select valid skills.";
                continue;
            }
            $skillsArr[] = $skill;
        }
        $skillsArr = array_values(array_unique($skillsArr));
    }
}

$validStates = ['VIC', 'NSW', 'QLD', 'NT', 'WA', 'SA', 'TAS', 'ACT'];

if (!preg_match('/^[A-Za-z0-9]{5}$/', $jobReference)) {
    $errors['job-reference'] = "Job reference must be exactly 5 alphanumeric characters.";
} else {
    $jobCheck = $conn->prepare("SELECT job_reference FROM jobs WHERE job_reference = ? AND is_active = 1 LIMIT 1");
    if (!$jobCheck) {
        $errors['job-reference'] = "Unable to verify the job reference right now.";
    } else {
        $jobCheck->bind_param("s", $jobReference);
        $jobCheck->execute();
        $jobCheck->store_result();
        if ($jobCheck->num_rows === 0) {
            $errors['job-reference'] = "This job reference does not exist or is no longer active.";
        }
        $jobCheck->close();
    }
}
if (!preg_match('/^[A-Za-z]{1,20}$/', $firstName)) {
    $errors['first-name'] = "First name must contain 1 to 20 English letters only.";
}
if (!preg_match('/^[A-Za-z]{1,20}$/', $lastName)) {
    $errors['last-name'] = "Last name must contain 1 to 20 English letters only.";
}
if ($dateOfBirth === '') {
    $errors['date-of-birth'] = "Date of birth is required.";
} else {
    $dobObj = DateTime::createFromFormat('Y-m-d', $dateOfBirth);
    $dobObjErrors = DateTime::getLastErrors();
    if (!$dobObj || ($dobObjErrors && ($dobObjErrors['warning_count'] || $dobObjErrors['error_count']))) {
        $errors['date-of-birth'] = "Invalid date of birth format.";
    } else {
        $age = $dobObj->diff(new DateTime())->y;
        if ($age < 15 || $age > 80) {
            $errors['date-of-birth'] = "Applicant age must be between 15 and 80 years old.";
        }
    }
}
if (!in_array($gender, ['female', 'male', 'prefer-not-to-say'], true)) {
    $errors['gender'] = "Please select a valid gender option.";
}
if ($streetAddress === '' || strlen($streetAddress) > 40) {
    $errors['street-address'] = "Street address is required (max 40 characters).";
}
if ($suburb === '' || strlen($suburb) > 40) {
    $errors['suburb'] = "Suburb/town is required (max 40 characters).";
}
if (!in_array($state, $validStates, true)) {
    $errors['state'] = "Please select a valid Australian state or territory.";
}
if (!preg_match('/^[0-9]{4}$/', $postcode)) {
    $errors['postcode'] = "Postcode must be exactly 4 digits.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Please enter a valid email address.";
}
if (!preg_match('/^[0-9]{8,12}$/', $phone)) {
    $errors['phone'] = "Phone number must be 8 to 12 digits with no spaces.";
}

$cvPath = null;
if (isset($_FILES['cv']) && $_FILES['cv']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['cv']['error'] === UPLOAD_ERR_OK) {
        $allowedExt = ['pdf', 'jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            $errors['cv-upload'] = "CV file must be a PDF or image (JPG, PNG, WEBP).";
        } else {
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newFileName = uniqid("cv_", true) . "." . $ext;
            $targetFile = $uploadDir . $newFileName;
            if (move_uploaded_file($_FILES['cv']['tmp_name'], $targetFile)) {
                $cvPath = $targetFile;
            } else {
                $errors['cv-upload'] = "Failed to save uploaded CV file.";
            }
        }
    } else {
        $errors['cv-upload'] = "Error uploading CV file.";
    }
}

if (!empty($errors)) {
    $_SESSION['eoi_errors'] = $errors;
    $_SESSION['eoi_old'] = $_POST;
    $firstField = array_key_first($errors);
    header("Location: apply_en.php#" . rawurlencode($firstField));
    exit();
}

$sql = "INSERT INTO eoi (
            job_reference, first_name, last_name, dob, gender,
            street, suburb, state, postcode, email, phone,
            other_skills, cv_path
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    $_SESSION['eoi_errors'] = ['submit' => 'Your application could not be submitted right now. Please try again.'];
    header("Location: apply_en.php#submit");
    exit();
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
    $_SESSION['eoi_errors'] = ['submit' => 'Your application could not be saved. Please try again.'];
    $_SESSION['eoi_old'] = $_POST;
    header("Location: apply_en.php#submit");
    exit();
}

$eoiNumber = $stmt->insert_id;
$skillStmt = $conn->prepare(
    "INSERT INTO eoi_skills (EOInumber, skill_id)
     SELECT ?, skill_id FROM skills WHERE skill_code = ?"
);
if (!$skillStmt) {
    $conn->rollback();
    $_SESSION['eoi_errors'] = ['submit' => 'Your application could not be saved. Please try again.'];
    $_SESSION['eoi_old'] = $_POST;
    header("Location: apply_en.php#submit");
    exit();
}

foreach ($skillsArr as $skillCode) {
    $skillStmt->bind_param("is", $eoiNumber, $skillCode);
    if (!$skillStmt->execute()) {
        $conn->rollback();
        $_SESSION['eoi_errors'] = ['submit' => 'Your application could not be saved. Please try again.'];
        $_SESSION['eoi_old'] = $_POST;
        header("Location: apply_en.php#submit");
        exit();
    }
}

if ($conn->commit()) {
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><title>Application Submitted</title></head><body style='font-family: Arial, sans-serif; padding: 30px;\">";
    echo "<h2>Application Submitted Successfully!</h2>";
    echo "<p>Thank you, <strong>" . htmlspecialchars($firstName . " " . $lastName) . "</strong>.</p>";
    echo "<p>Your EOI Reference Number is: <strong>#" . (int)$eoiNumber . "</strong></p>";
    echo "<p><a href='index_en.php'>Return to Home</a> | <a href='manage.php'>Manage Applications</a></p>";
    echo "</body></html>";
} else {
    $conn->rollback();
    $_SESSION['eoi_errors'] = ['submit' => 'Your application could not be completed. Please try again.'];
    $_SESSION['eoi_old'] = $_POST;
    header("Location: apply_en.php#submit");
    exit();
}

$skillStmt->close();
$stmt->close();
$conn->close();