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
include 'header_vi.inc';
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
  'jobReference' => ['Mã công việc', 'job-reference'],
  'firstName' => ['Tên', 'first-name'],
  'lastName' => ['Họ và tên đệm', 'last-name'],
  'dateOfBirth' => ['Ngày sinh', 'date-of-birth'],
  'gender' => ['Giới tính', 'gender-female'],
  'streetAddress' => ['Địa chỉ', 'street-address'],
  'suburb' => ['Phường hoặc quận', 'suburb'],
  'state' => ['Bang hoặc vùng lãnh thổ', 'state'],
  'postcode' => ['Mã bưu chính', 'postcode'],
  'email' => ['Email', 'email'],
  'phone' => ['Số điện thoại', 'phone'],
  'skills' => ['Kỹ năng', 'web'],
  'otherSkills' => ['Kỹ năng khác', 'other-skills'],
  'cv' => ['Tệp CV', 'cv-upload'],
];
$translatedErrors = [];
$translatedMessages = [
  'jobReference' => 'Vui lòng nhập mã công việc có trên trang vị trí tuyển dụng.',
  'firstName' => 'Tên cần có từ 1 đến 40 chữ cái.',
  'lastName' => 'Họ và tên đệm cần có từ 1 đến 40 chữ cái.',
  'dateOfBirth' => 'Vui lòng nhập ngày sinh hợp lệ. Người ứng tuyển cần từ 15 đến 80 tuổi.',
  'gender' => 'Vui lòng chọn một phương án.',
  'streetAddress' => 'Vui lòng nhập địa chỉ, tối đa 80 ký tự.',
  'suburb' => 'Vui lòng nhập phường hoặc quận, tối đa 80 ký tự.',
  'state' => 'Vui lòng chọn bang hoặc vùng lãnh thổ trong danh sách.',
  'postcode' => 'Mã bưu chính cần có từ 4 đến 6 chữ số.',
  'email' => 'Vui lòng nhập địa chỉ email hợp lệ.',
  'phone' => 'Số điện thoại cần có từ 8 đến 12 chữ số, không có khoảng trắng.',
  'skills' => 'Vui lòng chọn kỹ năng trong danh sách.',
  'otherSkills' => 'Vui lòng kiểm tra phần kỹ năng hoặc thông tin khác.',
  'cv' => 'Vui lòng chọn tệp CV dạng PDF, JPG, PNG hoặc WEBP, nhỏ hơn 5 MB.',
  '_form' => 'Không thể gửi đơn lúc này. Vui lòng thử lại.',
];
foreach ($applicationErrors as $fieldName => $message) {
  $translatedErrors[$fieldName] = $translatedMessages[$fieldName] ?? $message;
}
?>
  <main id="main" class="page-main">
    <header class="page-intro glass-panel">
      <p class="eyebrow">Gia nhập đội ngũ</p>
      <h1>Hãy chia sẻ đôi điều về bạn.</h1>
      <p>Điền các mục bắt buộc và nhập mã công việc gồm 5 ký tự từ <a href="jobs_vi.php">các vị trí đang tuyển</a>. Bạn có thể chọn tất cả kỹ năng phù hợp.</p>
    </header>
    <?php if ($translatedErrors): ?>
      <section id="application-errors" class="form-section glass-panel" role="alert" tabindex="-1" aria-labelledby="application-errors-title">
        <h2 id="application-errors-title">Vui lòng kiểm tra các mục sau:</h2>
        <ul>
          <?php foreach ($translatedErrors as $fieldName => $message): ?>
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

    <form class="application-form" action="apply_vi.php" method="post" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
      <fieldset class="form-section glass-panel">
        <legend>Vị trí ứng tuyển và thông tin liên hệ</legend>
        <div class="form-grid">

          <div class="form-field reference-field">
            <input class="form-input" id="job-reference" name="jobReference" type="text" pattern="[A-Za-z0-9]{5}" title="Nhập mã công việc gồm đúng 5 chữ cái hoặc chữ số." maxlength="5" autocomplete="off" placeholder=" " value="<?php echo $escapeFormValue('jobReference'); ?>" required>
            <label class="form-label" for="job-reference">
              <span class="form-label-char" style="--index: 0">M</span>
              <span class="form-label-char" style="--index: 1">ã</span>
              <span class="form-label-char" style="--index: 2">&nbsp;</span>
              <span class="form-label-char" style="--index: 3">c</span>
              <span class="form-label-char" style="--index: 4">ô</span>
              <span class="form-label-char" style="--index: 5">n</span>
              <span class="form-label-char" style="--index: 6">g</span>
              <span class="form-label-char" style="--index: 7">&nbsp;</span>
              <span class="form-label-char" style="--index: 8">v</span>
              <span class="form-label-char" style="--index: 9">i</span>
              <span class="form-label-char" style="--index: 10">ệ</span>
              <span class="form-label-char" style="--index: 11">c</span>
            </label>
            <small>Nhập 5 chữ cái hoặc chữ số, ví dụ: ED105</small>
          </div>

          <div class="form-field">
            <input class="form-input" id="first-name" name="firstName" type="text" pattern="[\p{L} ]{1,40}" title="Nhập từ 1 đến 40 chữ cái." maxlength="40" autocomplete="given-name" value="<?php echo $escapeFormValue('firstName'); ?>" required>
            <label class="form-label" for="first-name">
              <span class="form-label-char" style="--index: 0">T</span>
              <span class="form-label-char" style="--index: 1">ê</span>
              <span class="form-label-char" style="--index: 2">n</span>
            </label>
            <small>Chỉ nhập chữ cái, ví dụ: Minh</small>
          </div>

          <div class="form-field">
            <input class="form-input" id="last-name" name="lastName" type="text" pattern="[\p{L} ]{1,40}" title="Nhập từ 1 đến 40 chữ cái." maxlength="40" autocomplete="family-name" value="<?php echo $escapeFormValue('lastName'); ?>" required>
            <label class="form-label" for="last-name">
              <span class="form-label-char" style="--index: 0">H</span>
              <span class="form-label-char" style="--index: 1">ọ</span>
              <span class="form-label-char" style="--index: 2">&nbsp;</span>
              <span class="form-label-char" style="--index: 3">v</span>
              <span class="form-label-char" style="--index: 4">à</span>
              <span class="form-label-char" style="--index: 5">&nbsp;</span>
              <span class="form-label-char" style="--index: 6">t</span>
              <span class="form-label-char" style="--index: 7">ê</span>
              <span class="form-label-char" style="--index: 8">n</span>
              <span class="form-label-char" style="--index: 9">&nbsp;</span>
              <span class="form-label-char" style="--index: 10">đ</span>
              <span class="form-label-char" style="--index: 11">ệ</span>
              <span class="form-label-char" style="--index: 12">m</span>
            </label>
            <small>Ví dụ: Nguyễn Văn</small>
          </div>

          <div class="form-field">
            <input class="form-input" id="date-of-birth" name="dateOfBirth" type="date" title="Nhập ngày sinh theo định dạng ngày/tháng/năm." autocomplete="bday" value="<?php echo $escapeFormValue('dateOfBirth'); ?>" required>
            <label class="form-label" for="date-of-birth">
              <span class="form-label-char" style="--index: 0">N</span>
              <span class="form-label-char" style="--index: 1">g</span>
              <span class="form-label-char" style="--index: 2">à</span>
              <span class="form-label-char" style="--index: 3">y</span>
              <span class="form-label-char" style="--index: 4">&nbsp;</span>
              <span class="form-label-char" style="--index: 5">s</span>
              <span class="form-label-char" style="--index: 6">i</span>
              <span class="form-label-char" style="--index: 7">n</span>
              <span class="form-label-char" style="--index: 8">h</span>
            </label>
          </div>

          <fieldset class="form-field gender-field">
            <legend>Giới tính</legend>
            <div class="choice-row radio-group">
              <label class="liquid-radio variant-lavender">
                <input type="radio" id="gender-female" name="gender" value="female" <?php echo $formValues['gender'] === 'female' ? 'checked' : ''; ?> required>
                <span class="radio-visual" aria-hidden="true"></span>
                <span class="radio-label">Nữ</span>
              </label>
              <label class="liquid-radio variant-coral">
                <input type="radio" name="gender" value="male" <?php echo $formValues['gender'] === 'male' ? 'checked' : ''; ?>>
                <span class="radio-visual" aria-hidden="true"></span>
                <span class="radio-label">Nam</span>
              </label>
              <label class="liquid-radio variant-mint">
                <input type="radio" name="gender" value="prefer-not-to-say" <?php echo $formValues['gender'] === 'prefer-not-to-say' ? 'checked' : ''; ?>>
                <span class="radio-visual" aria-hidden="true"></span>
                <span class="radio-label">Không muốn trả lời</span>
              </label>
            </div>
          </fieldset>

          <div class="form-field">
            <input class="form-input" id="street-address" name="streetAddress" type="text" maxlength="80" autocomplete="street-address" value="<?php echo $escapeFormValue('streetAddress'); ?>" required>
            <label class="form-label" for="street-address">
              <span class="form-label-char" style="--index: 0">Đ</span>
              <span class="form-label-char" style="--index: 1">ị</span>
              <span class="form-label-char" style="--index: 2">a</span>
              <span class="form-label-char" style="--index: 3">&nbsp;</span>
              <span class="form-label-char" style="--index: 4">c</span>
              <span class="form-label-char" style="--index: 5">h</span>
              <span class="form-label-char" style="--index: 6">ỉ</span>
            </label>
            <small>Ví dụ: 12, Trần Hưng Đạo</small>
          </div>

          <div class="form-field">
            <input class="form-input" id="suburb" name="suburb" type="text" maxlength="80" autocomplete="address-level3" value="<?php echo $escapeFormValue('suburb'); ?>" required>
            <label class="form-label" for="suburb">
              <span class="form-label-char" style="--index: 0">P</span>
              <span class="form-label-char" style="--index: 1">h</span>
              <span class="form-label-char" style="--index: 2">ư</span>
              <span class="form-label-char" style="--index: 3">ờ</span>
              <span class="form-label-char" style="--index: 4">n</span>
              <span class="form-label-char" style="--index: 5">g</span>
              <span class="form-label-char" style="--index: 6">/</span>
              <span class="form-label-char" style="--index: 7">Q</span>
              <span class="form-label-char" style="--index: 8">u</span>
              <span class="form-label-char" style="--index: 9">ậ</span>
              <span class="form-label-char" style="--index: 10">n</span>
            </label>
            <small>Ví dụ: Phường Bến Nghé, Quận 1</small>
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
            <label class="form-label form-select-label" for="state">Bang hoặc vùng lãnh thổ</label>
          </div>

          <div class="form-field">
            <input class="form-input" id="postcode" name="postcode" type="text" inputmode="numeric" pattern="[0-9]{5,6}" title="Nhập mã bưu chính gồm 5 hoặc 6 chữ số." maxlength="6" autocomplete="postal-code" value="<?php echo $escapeFormValue('postcode'); ?>" required>
            <label class="form-label" for="postcode">
              <span class="form-label-char" style="--index: 0">M</span>
              <span class="form-label-char" style="--index: 1">ã</span>
              <span class="form-label-char" style="--index: 2">&nbsp;</span>
              <span class="form-label-char" style="--index: 3">b</span>
              <span class="form-label-char" style="--index: 4">ư</span>
              <span class="form-label-char" style="--index: 5">u</span>
              <span class="form-label-char" style="--index: 6">&nbsp;</span>
              <span class="form-label-char" style="--index: 7">c</span>
              <span class="form-label-char" style="--index: 8">h</span>
              <span class="form-label-char" style="--index: 9">í</span>
              <span class="form-label-char" style="--index: 10">n</span>
              <span class="form-label-char" style="--index: 11">h</span>
            </label>
            <small>Nhập mã bưu chính tại nơi bạn sinh sống</small>
          </div>

          <div class="form-field">
            <input class="form-input" id="email" name="email" type="email" autocomplete="email" value="<?php echo $escapeFormValue('email'); ?>" required>
            <label class="form-label" for="email">
              <span class="form-label-char" style="--index: 0">E</span>
              <span class="form-label-char" style="--index: 1">m</span>
              <span class="form-label-char" style="--index: 2">a</span>
              <span class="form-label-char" style="--index: 3">i</span>
              <span class="form-label-char" style="--index: 4">l</span>
            </label>
            <small>Ví dụ: minh@gmail.com</small>
          </div>

          <div class="form-field">
            <input class="form-input" id="phone" name="phone" type="tel" inputmode="numeric" pattern="0[0-9]{9}" title="Nhập số điện thoại Việt Nam gồm 10 chữ số, bắt đầu bằng số 0." maxlength="10" autocomplete="tel" value="<?php echo $escapeFormValue('phone'); ?>" required>
            <label class="form-label" for="phone">
              <span class="form-label-char" style="--index: 0">Đ</span>
              <span class="form-label-char" style="--index: 1">i</span>
              <span class="form-label-char" style="--index: 2">ệ</span>
              <span class="form-label-char" style="--index: 3">n</span>
              <span class="form-label-char" style="--index: 4">&nbsp;</span>
              <span class="form-label-char" style="--index: 5">t</span>
              <span class="form-label-char" style="--index: 6">h</span>
              <span class="form-label-char" style="--index: 7">o</span>
              <span class="form-label-char" style="--index: 8">ạ</span>
              <span class="form-label-char" style="--index: 9">i</span>
            </label>
            <small>Nhập số điện thoại gồm 10 chữ số</small>
          </div>

        </div>
      </fieldset>

      <fieldset class="form-section glass-panel skill-fieldset">
        <legend>Kỹ năng và kinh nghiệm</legend>
        <p class="field-hint">Chọn những kỹ năng phù hợp với bạn.</p>
        <div class="skill-grid">
          <label for="web"><input type="checkbox" id="web" name="skills[]" value="web-development" <?php echo in_array('web-development', $formSkills, true) ? 'checked' : ''; ?>>Phát triển web</label>
          <label for="access-des"><input type="checkbox" id="access-des" name="skills[]" value="accessible-design" <?php echo in_array('accessible-design', $formSkills, true) ? 'checked' : ''; ?>>Thiết kế dễ tiếp cận</label>
          <label for="learn-des"><input type="checkbox" id="learn-des" name="skills[]" value="learning-design" <?php echo in_array('learning-design', $formSkills, true) ? 'checked' : ''; ?>>Thiết kế học tập</label>
          <label for="user"><input type="checkbox" id="user" name="skills[]" value="user-research" <?php echo in_array('user-research', $formSkills, true) ? 'checked' : ''; ?>>Nghiên cứu người dùng</label>
          <label for="content"><input type="checkbox" id="content" name="skills[]" value="content-writing" <?php echo in_array('content-writing', $formSkills, true) ? 'checked' : ''; ?>>Viết nội dung</label>
          <label for="project"><input type="checkbox" id="project" name="skills[]" value="project-management" <?php echo in_array('project-management', $formSkills, true) ? 'checked' : ''; ?>>Quản lý dự án</label>
        </div>
        <div class="form-field">
          <label for="other-skills">Kỹ năng hoặc thông tin khác (không bắt buộc)</label>
          <textarea class="form-input form-textarea" id="other-skills" name="otherSkills" rows="4" placeholder="Chia sẻ thêm kỹ năng hoặc kinh nghiệm bạn muốn chúng tôi biết."><?php echo $escapeFormValue('otherSkills'); ?></textarea>
        </div>
        <div class="form-field">
          <label for="cv-upload">Vui lòng tải CV lên tại đây (chỉ chấp nhận ảnh hoặc PDF)</label>
          <input type="file" id="cv-upload" name="cv" accept=".pdf,image/*">
        </div>
      </fieldset>
      <button class="button button-primary submit-button" type="submit">Gửi hồ sơ ứng tuyển</button>
    </form>
    <?php if ($translatedErrors): ?>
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

<?php
include 'footer_vi.inc';
?>
