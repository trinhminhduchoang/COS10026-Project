<?php
session_start();
require_once 'security.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/process_eoi.php';
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$active_page = 'apply';
include 'header_en.inc';
$applicationErrors = $applicationErrors ?? [];
$formValues = [];
foreach (['jobReference', 'firstName', 'lastName', 'dateOfBirth', 'gender', 'streetAddress', 'suburb', 'state', 'postcode', 'email', 'phone', 'otherSkills'] as $fieldName) {
    $formValues[$fieldName] = isset($_POST[$fieldName]) && is_string($_POST[$fieldName]) ? $_POST[$fieldName] : '';
}
$formSkills = isset($_POST['skills']) && is_array($_POST['skills'])
    ? array_values(array_filter($_POST['skills'], 'is_string'))
    : [];
$escapeFormValue = static function (string $fieldName) use (&$formValues): string {
    return htmlspecialchars($formValues[$fieldName] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$errorLabels = [
    'jobReference' => ['Job code', 'job-reference'],
    'firstName' => ['First name', 'first-name'],
    'lastName' => ['Last name', 'last-name'],
    'dateOfBirth' => ['Date of birth', 'date-of-birth'],
    'gender' => ['Gender', 'gender-female'],
    'streetAddress' => ['Street address', 'street-address'],
    'suburb' => ['Suburb or town', 'suburb'],
    'state' => ['State or territory', 'state'],
    'postcode' => ['Postcode', 'postcode'],
    'email' => ['Email address', 'email'],
    'phone' => ['Phone number', 'phone'],
    'skills' => ['Skills', 'web'],
    'otherSkills' => ['Other skills', 'other-skills'],
    'cv' => ['CV file', 'cv-upload'],
];
?>
<main id="main" class="page-main">
    <header class="page-intro glass-panel">
        <p class="eyebrow">Join the team</p>
        <h1>Tell us a little about yourself.</h1>
        <p>Complete the required fields and enter the five-character job code shown on our <a href="jobs_en.php">Careers page</a>. Select any skills that apply.</p>
    </header>

    <?php if ($applicationErrors): ?>
        <section id="application-errors" class="form-section glass-panel" role="alert" tabindex="-1" aria-labelledby="application-errors-title">
            <h2 id="application-errors-title">Please check these fields:</h2>
            <ul>
                <?php foreach ($applicationErrors as $fieldName => $message): ?>
                    <li>
                        <?php if (isset($errorLabels[$fieldName])): ?>
                            <a href="#<?php echo htmlspecialchars($errorLabels[$fieldName][1], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"><?php echo htmlspecialchars($errorLabels[$fieldName][0], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></a>:
                        <?php endif; ?>
                        <?php echo htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <form class="application-form" action="apply_en.php" method="post" enctype="multipart/form-data" style="margin: 20px auto;">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
        <fieldset class="form-section glass-panel">
            <legend>Role and contact details</legend>
            <div class="form-grid">
                <div class="form-field reference-field">
                    <input class="form-input" id="job-reference" name="jobReference" type="text" pattern="[A-Za-z0-9]{5}" title="Enter the five-letter-or-number job code shown on the Careers page." maxlength="5" autocomplete="off" placeholder=" " value="<?php echo $escapeFormValue('jobReference'); ?>" required>
                    <label class="form-label" for="job-reference">
                        <span class="form-label-char" style="--index: 0">J</span>
                        <span class="form-label-char" style="--index: 1">o</span>
                        <span class="form-label-char" style="--index: 2">b</span>
                        <span class="form-label-char" style="--index: 3">&nbsp;</span>
                        <span class="form-label-char" style="--index: 4">r</span>
                        <span class="form-label-char" style="--index: 5">e</span>
                        <span class="form-label-char" style="--index: 6">f</span>
                        <span class="form-label-char" style="--index: 7">e</span>
                        <span class="form-label-char" style="--index: 8">r</span>
                        <span class="form-label-char" style="--index: 9">e</span>
                        <span class="form-label-char" style="--index: 10">n</span>
                        <span class="form-label-char" style="--index: 11">c</span>
                        <span class="form-label-char" style="--index: 12">e</span>
                    </label>
                    <small>Enter 5 letters or numbers, e.g. ED105</small>
                </div>

                <div class="form-field">
                    <input class="form-input" id="first-name" name="firstName" type="text" pattern="[A-Za-z]{1,20}" title="Use 1 to 20 letters only." maxlength="20" autocomplete="given-name" value="<?php echo $escapeFormValue('firstName'); ?>" required>
                    <label class="form-label" for="first-name">
                        <span class="form-label-char" style="--index: 0">F</span>
                        <span class="form-label-char" style="--index: 1">i</span>
                        <span class="form-label-char" style="--index: 2">r</span>
                        <span class="form-label-char" style="--index: 3">s</span>
                        <span class="form-label-char" style="--index: 4">t</span>
                        <span class="form-label-char" style="--index: 5">&nbsp;</span>
                        <span class="form-label-char" style="--index: 6">n</span>
                        <span class="form-label-char" style="--index: 7">a</span>
                        <span class="form-label-char" style="--index: 8">m</span>
                        <span class="form-label-char" style="--index: 9">e</span>
                    </label>
                    <small>Enter only letters, e.g. Minh</small>
                </div>

                <div class="form-field">
                    <input class="form-input" id="last-name" name="lastName" type="text" pattern="[A-Za-z]{1,20}" title="Use 1 to 20 letters only." maxlength="20" autocomplete="family-name" value="<?php echo $escapeFormValue('lastName'); ?>" required>
                    <label class="form-label" for="last-name">
                        <span class="form-label-char" style="--index: 0">L</span>
                        <span class="form-label-char" style="--index: 1">a</span>
                        <span class="form-label-char" style="--index: 2">s</span>
                        <span class="form-label-char" style="--index: 3">t</span>
                        <span class="form-label-char" style="--index: 4">&nbsp;</span>
                        <span class="form-label-char" style="--index: 5">n</span>
                        <span class="form-label-char" style="--index: 6">a</span>
                        <span class="form-label-char" style="--index: 7">m</span>
                        <span class="form-label-char" style="--index: 8">e</span>
                    </label>
                    <small>E.g. Nguyen</small>
                </div>

                <div class="form-field">
                    <input class="form-input" id="date-of-birth" name="dateOfBirth" type="date" title="Enter your date of birth." value="<?php echo $escapeFormValue('dateOfBirth'); ?>" required>
                    <label class="form-label" for="date-of-birth">
                        <span class="form-label-char" style="--index: 0">D</span>
                        <span class="form-label-char" style="--index: 1">a</span>
                        <span class="form-label-char" style="--index: 2">t</span>
                        <span class="form-label-char" style="--index: 3">e</span>
                        <span class="form-label-char" style="--index: 4">&nbsp;</span>
                        <span class="form-label-char" style="--index: 5">o</span>
                        <span class="form-label-char" style="--index: 6">f</span>
                        <span class="form-label-char" style="--index: 7">&nbsp;</span>
                        <span class="form-label-char" style="--index: 8">b</span>
                        <span class="form-label-char" style="--index: 9">i</span>
                        <span class="form-label-char" style="--index: 10">r</span>
                        <span class="form-label-char" style="--index: 11">t</span>
                        <span class="form-label-char" style="--index: 12">h</span>
                    </label>
                </div>

                <fieldset class="form-field gender-field">
                    <legend>Gender</legend>
                    <div class="choice-row radio-group">
                        <label class="liquid-radio variant-lavender">
                            <input type="radio" id="gender-female" name="gender" value="female" <?php echo $formValues['gender'] === 'female' ? 'checked' : ''; ?> required>
                            <span class="radio-visual" aria-hidden="true"></span>
                            <span class="radio-label">Female</span>
                        </label>
                        <label class="liquid-radio variant-coral">
                            <input type="radio" name="gender" value="male" <?php echo $formValues['gender'] === 'male' ? 'checked' : ''; ?>>
                            <span class="radio-visual" aria-hidden="true"></span>
                            <span class="radio-label">Male</span>
                        </label>
                        <label class="liquid-radio variant-mint">
                            <input type="radio" name="gender" value="prefer-not-to-say" <?php echo $formValues['gender'] === 'prefer-not-to-say' ? 'checked' : ''; ?>>
                            <span class="radio-visual" aria-hidden="true"></span>
                            <span class="radio-label">Prefer not to say</span>
                        </label>
                    </div>
                </fieldset>

                <div class="form-field">
                    <input class="form-input" id="street-address" name="streetAddress" type="text" maxlength="40" autocomplete="street-address" value="<?php echo $escapeFormValue('streetAddress'); ?>" required>
                    <label class="form-label" for="street-address">
                        <span class="form-label-char" style="--index: 0">S</span>
                        <span class="form-label-char" style="--index: 1">t</span>
                        <span class="form-label-char" style="--index: 2">r</span>
                        <span class="form-label-char" style="--index: 3">e</span>
                        <span class="form-label-char" style="--index: 4">e</span>
                        <span class="form-label-char" style="--index: 5">t</span>
                        <span class="form-label-char" style="--index: 6">&nbsp;</span>
                        <span class="form-label-char" style="--index: 7">a</span>
                        <span class="form-label-char" style="--index: 8">d</span>
                        <span class="form-label-char" style="--index: 9">d</span>
                        <span class="form-label-char" style="--index: 10">r</span>
                        <span class="form-label-char" style="--index: 11">e</span>
                        <span class="form-label-char" style="--index: 12">s</span>
                        <span class="form-label-char" style="--index: 13">s</span>
                    </label>
                    <small>E.g. 12, Tran Hung Dao</small>
                </div>

                <div class="form-field">
                    <input class="form-input" id="suburb" name="suburb" type="text" maxlength="40" autocomplete="address-level2" value="<?php echo $escapeFormValue('suburb'); ?>" required>
                    <label class="form-label" for="suburb">
                        <span class="form-label-char" style="--index: 0">S</span>
                        <span class="form-label-char" style="--index: 1">u</span>
                        <span class="form-label-char" style="--index: 2">b</span>
                        <span class="form-label-char" style="--index: 3">u</span>
                        <span class="form-label-char" style="--index: 4">r</span>
                        <span class="form-label-char" style="--index: 5">b</span>
                        <span class="form-label-char" style="--index: 6">&nbsp;</span>
                        <span class="form-label-char" style="--index: 7">/</span>
                        <span class="form-label-char" style="--index: 8">&nbsp;</span>
                        <span class="form-label-char" style="--index: 9">t</span>
                        <span class="form-label-char" style="--index: 10">o</span>
                        <span class="form-label-char" style="--index: 11">r</span>
                        <span class="form-label-char" style="--index: 12">m</span>
                    </label>
                    <small>E.g. District 1, Ho Chi Minh</small>
                </div>

                <div class="form-field">
                    <select class="form-select form-input" id="state" name="state" autocomplete="address-level1" required>
                        <option value="" selected disabled></option>
                        <option value="VIC" <?php echo $formValues['state'] === 'VIC' ? 'selected' : ''; ?>>VIC</option>
                        <option value="NSW" <?php echo $formValues['state'] === 'NSW' ? 'selected' : ''; ?>>NSW</option>
                        <option value="QLD" <?php echo $formValues['state'] === 'QLD' ? 'selected' : ''; ?>>QLD</option>
                        <option value="NT" <?php echo $formValues['state'] === 'NT' ? 'selected' : ''; ?>>NT</option>
                        <option value="WA" <?php echo $formValues['state'] === 'WA' ? 'selected' : ''; ?>>WA</option>
                        <option value="SA" <?php echo $formValues['state'] === 'SA' ? 'selected' : ''; ?>>SA</option>
                        <option value="TAS" <?php echo $formValues['state'] === 'TAS' ? 'selected' : ''; ?>>TAS</option>
                        <option value="ACT" <?php echo $formValues['state'] === 'ACT' ? 'selected' : ''; ?>>ACT</option>
                    </select>
                    <label class="form-label form-select-label" for="state">State or territory</label>
                </div>

                <div class="form-field">
                    <input class="form-input" id="postcode" name="postcode" type="text" inputmode="numeric" pattern="[0-9]{4}" title="Enter exactly four digits." maxlength="4" autocomplete="postal-code" value="<?php echo $escapeFormValue('postcode'); ?>" required>
                    <label class="form-label" for="postcode">
                        <span class="form-label-char" style="--index: 0">P</span>
                        <span class="form-label-char" style="--index: 1">o</span>
                        <span class="form-label-char" style="--index: 2">s</span>
                        <span class="form-label-char" style="--index: 3">t</span>
                        <span class="form-label-char" style="--index: 4">c</span>
                        <span class="form-label-char" style="--index: 5">o</span>
                        <span class="form-label-char" style="--index: 6">d</span>
                        <span class="form-label-char" style="--index: 7">e</span>
                    </label>
                    <small>E.g. 7000</small>
                </div>

                <div class="form-field">
                    <input class="form-input" id="email" name="email" type="email" autocomplete="email" value="<?php echo $escapeFormValue('email'); ?>" required>
                    <label class="form-label" for="email">
                        <span class="form-label-char" style="--index: 0">E</span>
                        <span class="form-label-char" style="--index: 1">m</span>
                        <span class="form-label-char" style="--index: 2">a</span>
                        <span class="form-label-char" style="--index: 3">i</span>
                        <span class="form-label-char" style="--index: 4">l</span>
                        <span class="form-label-char" style="--index: 5">&nbsp;</span>
                        <span class="form-label-char" style="--index: 6">a</span>
                        <span class="form-label-char" style="--index: 7">d</span>
                        <span class="form-label-char" style="--index: 8">d</span>
                        <span class="form-label-char" style="--index: 9">r</span>
                        <span class="form-label-char" style="--index: 10">e</span>
                        <span class="form-label-char" style="--index: 11">s</span>
                        <span class="form-label-char" style="--index: 12">s</span>
                    </label>
                    <small>E.g. minh@gmail.com</small>
                </div>

                <div class="form-field">
                    <input class="form-input" id="phone" name="phone" type="tel" inputmode="numeric" pattern="[0-9]{8,12}" title="Enter 8 to 12 digits, with no spaces or symbols." maxlength="12" autocomplete="tel" value="<?php echo $escapeFormValue('phone'); ?>" required>
                    <label class="form-label" for="phone">
                        <span class="form-label-char" style="--index: 0">P</span>
                        <span class="form-label-char" style="--index: 1">h</span>
                        <span class="form-label-char" style="--index: 2">o</span>
                        <span class="form-label-char" style="--index: 3">n</span>
                        <span class="form-label-char" style="--index: 4">e</span>
                        <span class="form-label-char" style="--index: 5">&nbsp;</span>
                        <span class="form-label-char" style="--index: 6">n</span>
                        <span class="form-label-char" style="--index: 7">u</span>
                        <span class="form-label-char" style="--index: 8">m</span>
                        <span class="form-label-char" style="--index: 9">b</span>
                        <span class="form-label-char" style="--index: 10">e</span>
                        <span class="form-label-char" style="--index: 11">r</span>
                    </label>
                </div>
            </div>
        </fieldset>

        <fieldset class="form-section glass-panel skill-fieldset">
            <legend>Skills and experience</legend>
            <p class="field-hint">Select any skills that apply.</p>
            <div class="skill-grid">
                <label for="web"><input type="checkbox" id="web" name="skills[]" value="web-development" <?php echo in_array('web-development', $formSkills, true) ? 'checked' : ''; ?>>Web Development</label>
                <label for="access-des"><input type="checkbox" id="access-des" name="skills[]" value="accessible-design" <?php echo in_array('accessible-design', $formSkills, true) ? 'checked' : ''; ?>>Accessible Design</label>
                <label for="learn-des"><input type="checkbox" id="learn-des" name="skills[]" value="learning-design" <?php echo in_array('learning-design', $formSkills, true) ? 'checked' : ''; ?>>Learning Design</label>
                <label for="user"><input type="checkbox" id="user" name="skills[]" value="user-research" <?php echo in_array('user-research', $formSkills, true) ? 'checked' : ''; ?>>User Research</label>
                <label for="content"><input type="checkbox" id="content" name="skills[]" value="content-writing" <?php echo in_array('content-writing', $formSkills, true) ? 'checked' : ''; ?>>Content writing</label>
                <label for="project"><input type="checkbox" id="project" name="skills[]" value="project-management" <?php echo in_array('project-management', $formSkills, true) ? 'checked' : ''; ?>>Project Management</label>
            </div>

            <div class="form-field">
                <label for="other-skills">Other skills or information &lpar;Optional&rpar;</label>
                <textarea class="form-input form-textarea" id="other-skills" name="otherSkills" rows="4" placeholder="Share your any other skills or experience you'd like us to know about."><?php echo $escapeFormValue('otherSkills'); ?></textarea>
            </div>

            <div class="form-field">
                <label for="cv-upload">Please upload your CV here &#40;Image or PDF only&#41;</label>
                <input type="file" id="cv-upload" name="cv" accept=".pdf, image/*">
            </div>
        </fieldset>

        <button class="button button-primary submit-button" type="submit">Submit application</button>
    </form>
    <?php if ($applicationErrors): ?>
        <script>
            const firstErrorLink = document.querySelector('#application-errors a[href]');
            const firstInvalidField = firstErrorLink
                ? document.querySelector(firstErrorLink.getAttribute('href'))
                : document.getElementById('application-errors');
            if (firstInvalidField) {
                firstInvalidField.focus({ preventScroll: true });
                firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        </script>
    <?php endif; ?>
</main>
<?php include 'footer_en.inc'; ?>