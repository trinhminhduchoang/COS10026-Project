<?php 
session_start();
if (!isset($_SESSION['user_id']) && empty($_SESSION['guest_mode'])) {
    header("Location: login.php");
    exit();
}
$active_page = 'careers';
require_once 'settings.php'; // [ADDED] Kết nối database
include 'header_en.inc';

// [ADDED] Đọc từ khóa tìm kiếm q từ URL GET và truy vấn danh sách việc làm từ MySQL
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
$jobsSql = "SELECT j.job_reference, j.salary_min, j.salary_max, j.salary_currency, j.salary_period,
                   jt.title, jt.success_heading, jt.success_description, jt.summary, jt.reports_to, jt.location
            FROM jobs j
            JOIN job_translations jt ON j.job_reference = jt.job_reference AND jt.locale = 'en'
            WHERE j.is_active = 1";
$jobParams = [];
$jobTypes = '';

if ($searchQuery !== '') {
    $jobsSql .= " AND (j.job_reference LIKE ? OR jt.title LIKE ? OR jt.summary LIKE ? OR jt.location LIKE ?)";
    $likeQ = '%' . $searchQuery . '%';
    $jobParams = [$likeQ, $likeQ, $likeQ, $likeQ];
    $jobTypes = 'ssss';
}
$jobsSql .= " ORDER BY j.job_reference ASC";

$jobStmt = $conn->prepare($jobsSql);
$jobsList = [];
if ($jobStmt) {
    if ($jobTypes !== '') {
        $jobStmt->bind_param($jobTypes, ...$jobParams);
    }
    $jobStmt->execute();
    $jobRes = $jobStmt->get_result();
    while ($jRow = $jobRes->fetch_assoc()) {
        $jobsList[] = $jRow;
    }
    $jobStmt->close();
}

// [ADDED] Lấy danh sách responsibilities và requirements theo locale 'en' từ database
$respByJob = [];
$respStmt = $conn->prepare("SELECT job_reference, description FROM job_responsibilities WHERE locale = 'en' ORDER BY position ASC");
if ($respStmt) {
    $respStmt->execute();
    $respRes = $respStmt->get_result();
    while ($rRow = $respRes->fetch_assoc()) {
        $respByJob[$rRow['job_reference']][] = $rRow['description'];
    }
    $respStmt->close();
}

$reqByJob = [];
$reqStmt = $conn->prepare("SELECT job_reference, requirement_type, description FROM job_requirements WHERE locale = 'en' ORDER BY position ASC");
if ($reqStmt) {
    $reqStmt->execute();
    $reqRes = $reqStmt->get_result();
    while ($qRow = $reqRes->fetch_assoc()) {
        $reqByJob[$qRow['job_reference']][$qRow['requirement_type']][] = $qRow['description'];
    }
    $reqStmt->close();
}
?>

  <main id="main" class="page-main" style="padding-top: 24px;">
    <header class="page-intro glass-panel">
      <p class="eyebrow">Careers at EduTechies</p>
      <h1>Do work that makes learning better.</h1>
      <p>Join a collaborative team building accessible digital learning tools for modern Vietnamese education. Read the role details and apply using the reference number shown.</p>
    </header>

    <!-- [ADDED] Thanh tìm kiếm việc làm lấy dữ liệu từ MySQL -->
    <section class="section roles-section glass-panel blue-panel" aria-label="Search open roles" style="margin: 0 auto 28px; padding: 20px;">
      <form class="search-form glass-panel" action="jobs_en.php" method="get" role="search" style="max-width: 100%; margin: 0;">
        <label for="jobs-page-search">Search roles from database</label>
        <div class="search-controls">
          <div class="search-input-wrapper">
            <input id="jobs-page-search" name="q" type="search" aria-describedby="jobs-search-hint" value="<?php echo htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Search by title, code (e.g. ED105), or location (e.g. Hanoi)...">
          </div>
          <button class="button button-dark" type="submit">Search</button>
          <?php if ($searchQuery !== ''): ?>
            <a class="button" href="jobs_en.php">Reset</a>
          <?php endif; ?>
        </div>
        <p id="jobs-search-hint" class="search-hint">Search by job reference (<code>ED105</code>, <code>UX204</code>), title (<code>developer</code>, <code>design</code>), summary keyword, or location (<code>Hanoi</code>, <code>remote</code>).</p>
      </form>
    </section>

    <div class="job-list">
      <?php if (!empty($jobsList)): ?>
        <?php foreach ($jobsList as $job): ?>
          <?php
            $ref = $job['job_reference'];
            $resps = $respByJob[$ref] ?? [];
            $essentials = $reqByJob[$ref]['essential'] ?? [];
            $preferables = $reqByJob[$ref]['preferable'] ?? [];
            $salaryText = htmlspecialchars($job['salary_currency']) . ' '
                . number_format((float)$job['salary_min'], 0) . '–'
                . number_format((float)$job['salary_max'], 0) . ' per '
                . htmlspecialchars($job['salary_period']) . ' + benefits';
          ?>
          <article class="job-card glass-panel" aria-labelledby="job-<?php echo htmlspecialchars($ref); ?>-title">
            <header class="job-card-header">
              <div>
                <p class="job-reference">Reference: <strong><?php echo htmlspecialchars($ref); ?></strong></p>
                <h2 id="job-<?php echo htmlspecialchars($ref); ?>-title"><?php echo htmlspecialchars($job['title']); ?></h2>
              </div>
              <a class="button button-primary" href="apply_en.php?ref=<?php echo urlencode($ref); ?>">Apply for this role</a>
            </header>
            <aside class="job-aside glass-panel blue-panel">
              <h3><?php echo htmlspecialchars($job['success_heading']); ?></h3>
              <p><?php echo htmlspecialchars($job['success_description']); ?></p>
            </aside>
            <p class="job-summary"><?php echo htmlspecialchars($job['summary']); ?></p>
            <dl class="job-facts glass-panel">
              <div><dt>Salary</dt><dd><?php echo $salaryText; ?></dd></div>
              <div><dt>Reports to</dt><dd><?php echo htmlspecialchars($job['reports_to']); ?></dd></div>
              <div><dt>Location</dt><dd><?php echo htmlspecialchars($job['location']); ?></dd></div>
            </dl>
            <section class="job-section">
              <h3>Key responsibilities</h3>
              <ol>
                <?php foreach ($resps as $respText): ?>
                  <li><?php echo htmlspecialchars($respText); ?></li>
                <?php endforeach; ?>
              </ol>
            </section>
            <div class="requirements-grid">
              <section class="job-section">
                <h3>Essential requirements</h3>
                <ul>
                  <?php foreach ($essentials as $essText): ?>
                    <li><?php echo htmlspecialchars($essText); ?></li>
                  <?php endforeach; ?>
                </ul>
              </section>
              <section class="job-section">
                <h3>Preferable requirements</h3>
                <ul>
                  <?php foreach ($preferables as $prefText): ?>
                    <li><?php echo htmlspecialchars($prefText); ?></li>
                  <?php endforeach; ?>
                </ul>
              </section>
            </div>
          </article>
        <?php endforeach; ?>
      <?php else: ?>
        <article class="job-card glass-panel">
          <p>No matching roles found for "<?php echo htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8'); ?>".</p>
        </article>
      <?php endif; ?>
    </div>

    <section class="country-note glass-panel" aria-labelledby="inclusion-heading">
      <div class="country-note-inner">
        <p class="eyebrow">Inclusive employment</p>
        <h2 id="inclusion-heading">We strongly encourage Aboriginal and Torres Strait Islander peoples to apply.</h2>
        <p>EduTechies is committed to building a team that reflects the diversity of the communities we serve. We strongly encourage Aboriginal and Torres Strait Islander peoples to apply for any of our roles. We recognise that Aboriginal and Torres Strait Islander peoples bring invaluable perspectives, knowledge and experience to education technology — and we are actively working to ensure our hiring practices, workplace culture and products are inclusive and welcoming.</p>
        <p>If you would like to discuss any aspect of your application or require support through the process, please reach out to us at <a href="mailto:info@edutechies.com">info@edutechies.com</a>. We are happy to help.</p>
      </div>
    </section>
  </main>

<?php
$conn->close(); // [ADDED] Đóng kết nối DB sau khi render xong
include 'footer_en.inc';
?>