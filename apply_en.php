<?php
session_start();
if (!isset($_SESSION['user_id']) && empty($_SESSION['guest_mode'])) {
    header("Location: login.php");
    exit();
}

$active_page = 'apply';
require_once 'security.php';
include 'header_en.inc';

$eoiErrors = $_SESSION['eoi_errors'] ?? [];
$eoiOld = $_SESSION['eoi_old'] ?? [];
unset($_SESSION['eoi_errors'], $_SESSION['eoi_old']);

if (!empty($eoiErrors)) {
    echo "<div class='alert-error' role='alert' tabindex='-1' id='eoi-errors'><h2>Please fix the following fields:</h2><ul>";
    foreach ($eoiErrors as $field => $message) {
        echo "<li><a href='#" . htmlspecialchars($field, ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . "</a></li>";
    }
    echo "</ul></div>";
}
?>
<main id="main" class="page-main">
    <header class="page-intro glass-panel">
        <p class="eyebrow">Join the team</p>
        <h1>Tell us a little about yourself.</h1>
        <p>Complete the required fields and enter a valid reference from our <a href="jobs_en.php">current opportunities</a>. You can select any skills that apply.</p>
    </header>

    <form class="application-form" action="process_eoi.php" method="post" enctype="multipart/form-data" style="margin: 20px auto;">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
        <fieldset class="form-section glass-panel">
            <legend>Role and contact details</legend>
            <div class="form-grid">
                <div class="form-field reference-field">
                    <input class="form-input" id="job-reference" name="jobReference" type="text" pattern="[A-Za-z0-9]{5}" title="Enter exactly five letters or numbers." maxlength="5" autocomplete="off" placeholder=" " required value="<?php echo htmlspecialchars($eoiOld['jobReference'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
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
                    <small>Enter 5 letters, e.g. ED105</small>
                </div>

                <div class="form-field">
                    <input class="form-input" id="first-name" name="firstName" type="text" pattern="[A-Za-z]{1,20}" title="Use 1 to 20 letters only." maxlength="20" autocomplete="given-name" required value="<?php echo htmlspecialchars($eoiOld['firstName'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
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
                    <input class="form-input" id="last-name" name="lastName" type="text" pattern="[A-Za-z]{1,20}" title="Use 1 to 20 letters only." maxlength="20" autocomplete="family-name" required value="<?php echo htmlspecialchars($eoiOld['lastName'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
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
                    <input class="form-input" id="date-of-birth" name="dateOfBirth" type="date" title="Enter a date in dd/mm/yyyy format." required value="<?php echo htmlspecialchars($eoiOld['dateOfBirth'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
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
                            <input type="radio" name="gender" value="female" required <?php echo (isset($eoiOld['gender']) && $eoiOld['gender'] === 'female') ? 'checked' : ''; ?>>
                            <span class="radio-visual" aria-hidden="true"></span>
                            <span class="radio-label">Female</span>
                        </label>
                        <label class="liquid-radio variant-coral">
                            <input type="radio" name="gender" value="male" <?php echo (isset($eoiOld['gender']) && $eoiOld['gender'] === 'male') ? 'checked' : ''; ?>>
                            <span class="radio-visual" aria-hidden="true"></span>
                            <span class="radio-label">Male</span>
                        </label>
                        <label class="liquid-radio variant-mint">
                            <input type="radio" name="gender" value="prefer-not-to-say" <?php echo (isset($eoiOld['gender']) && $eoiOld['gender'] === 'prefer-not-to-say') ? 'checked' : ''; ?>>
                            <span class="radio-visual" aria-hidden="true"></span>
                            <span class="radio-label">Prefer not to say</span>
                        </label>
                    </div>
                </fieldset>

                <div class="form-field">
                    <input class="form-input" id="street-address" name="streetAddress" type="text" maxlength="40" autocomplete="street-address" required value="<?php echo htmlspecialchars($eoiOld['streetAddress'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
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
                    <input class="form-input" id="suburb" name="suburb" type="text" maxlength="40" autocomplete="address-level2" required value="<?php echo htmlspecialchars($eoiOld['suburb'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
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
                        <option value="VIC" <?php echo (isset($eoiOld['state']) && $eoiOld['state'] === 'VIC') ? 'selected' : ''; ?>>VIC</option>
                        <option value="NSW" <?php echo (isset($eoiOld['state']) && $eoiOld['state'] === 'NSW') ? 'selected' : ''; ?>>NSW</option>
                        <option value="QLD" <?php echo (isset($eoiOld['state']) && $eoiOld['state'] === 'QLD') ? 'selected' : ''; ?>>QLD</option>
                        <option value="NT" <?php echo (isset($eoiOld['state']) && $eoiOld['state'] === 'NT') ? 'selected' : ''; ?>>NT</option>
                        <option value="WA" <?php echo (isset($eoiOld['state']) && $eoiOld['state'] === 'WA') ? 'selected' : ''; ?>>WA</option>
                        <option value="SA" <?php echo (isset($eoiOld['state']) && $eoiOld['state'] === 'SA') ? 'selected' : ''; ?>>SA</option>
                        <option value="TAS" <?php echo (isset($eoiOld['state']) && $eoiOld['state'] === 'TAS') ? 'selected' : ''; ?>>TAS</option>
                        <option value="ACT" <?php echo (isset($eoiOld['state']) && $eoiOld['state'] === 'ACT') ? 'selected' : ''; ?>>ACT</option>
                    </select>
                    <label class="form-label form-select-label" for="state">State or territory</label>
                </div>

                <div class="form-field">
                    <input class="form-input" id="postcode" name="postcode" type="text" inputmode="numeric" pattern="[0-9]{4}" title="Enter exactly four digits." maxlength="4" autocomplete="postal-code" required value="<?php echo htmlspecialchars($eoiOld['postcode'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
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
                    <input class="form-input" id="email" name="email" type="email" autocomplete="email" required value="<?php echo htmlspecialchars($eoiOld['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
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
                    <input class="form-input" id="phone" name="phone" type="tel" inputmode="numeric" pattern="[0-9]{8,12}" title="Enter 8 to 12 digits, with no spaces or symbols." maxlength="12" autocomplete="tel" required value="<?php echo htmlspecialchars($eoiOld['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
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
                <label for="web"><input type="checkbox" id="web" name="skills[]" value="web-development" <?php echo (isset($eoiOld['skills']) && in_array('web-development', $eoiOld['skills'])) ? 'checked' : ''; ?>>Web Development</label>
                <label for="access-des"><input type="checkbox" id="access-des" name="skills[]" value="accessible-design" <?php echo (isset($eoiOld['skills']) && in_array('accessible-design', $eoiOld['skills'])) ? 'checked' : ''; ?>>Accessible Design</label>
                <label for="learn-des"><input type="checkbox" id="learn-des" name="skills[]" value="learning-design" <?php echo (isset($eoiOld['skills']) && in_array('learning-design', $eoiOld['skills'])) ? 'checked' : ''; ?>>Learning Design</label>
                <label for="user"><input type="checkbox" id="user" name="skills[]" value="user-research" <?php echo (isset($eoiOld['skills']) && in_array('user-research', $eoiOld['skills'])) ? 'checked' : ''; ?>>User Research</label>
                <label for="content"><input type="checkbox" id="content" name="skills[]" value="content-writing" <?php echo (isset($eoiOld['skills']) && in_array('content-writing', $eoiOld['skills'])) ? 'checked' : ''; ?>>Content writing</label>
                <label for="project"><input type="checkbox" id="project" name="skills[]" value="project-management" <?php echo (isset($eoiOld['skills']) && in_array('project-management', $eoiOld['skills'])) ? 'checked' : ''; ?>>Project Management</label>
            </div>

            <div class="form-field">
                <label for="other-skills">Other skills or information &lpar;Optional&rpar;</label>
                <textarea class="form-input form-textarea" id="other-skills" name="otherSkills" rows="4" placeholder="Share your any other skills or experience you'd like us to know about."><?php echo htmlspecialchars($eoiOld['otherSkills'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <div class="form-field">
                <label for="cv-upload">Please upload your CV here &#40;Image or PDF only&#41;</label>
                <input type="file" id="cv-upload" name="cv" accept=".pdf, image/*">
            </div>
        </fieldset>

        <button class="button button-primary submit-button" id="submit" type="submit">Submit application</button>
    </form>
</main>
<?php include 'footer_en.inc'; ?>