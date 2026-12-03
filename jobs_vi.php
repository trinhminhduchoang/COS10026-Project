<?php 
session_start();
if (!isset($_SESSION['user_id']) && empty($_SESSION['guest_mode'])) {
    header("Location: login.php");
    exit();
}
$active_page = 'careers';
require_once 'settings.php'; // [ADDED] Kết nối database
include 'header_vi.inc';

// [ADDED] Tìm kiếm việc làm từ MySQL (ưu tiên bản dịch locale 'vi', fallback sang 'en' nếu chưa có bản dịch vi)
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
$jobsSql = "SELECT j.job_reference, j.salary_min, j.salary_max, j.salary_currency, j.salary_period,
                   COALESCE(jtv.title, jte.title) AS title,
                   COALESCE(jtv.success_heading, jte.success_heading) AS success_heading,
                   COALESCE(jtv.success_description, jte.success_description) AS success_description,
                   COALESCE(jtv.summary, jte.summary) AS summary,
                   COALESCE(jtv.reports_to, jte.reports_to) AS reports_to,
                   COALESCE(jtv.location, jte.location) AS location
            FROM jobs j
            JOIN job_translations jte ON j.job_reference = jte.job_reference AND jte.locale = 'en'
            LEFT JOIN job_translations jtv ON j.job_reference = jtv.job_reference AND jtv.locale = 'vi'
            WHERE j.is_active = 1";
$jobParams = [];
$jobTypes = '';

if ($searchQuery !== '') {
    $jobsSql .= " AND (j.job_reference LIKE ? OR COALESCE(jtv.title, jte.title) LIKE ? OR COALESCE(jtv.summary, jte.summary) LIKE ? OR COALESCE(jtv.location, jte.location) LIKE ?)";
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

// [ADDED] Tải responsibilities & requirements từ DB (fallback 'en' nếu chưa có 'vi')
$respByJob = [];
$respStmt = $conn->prepare("SELECT job_reference, locale, description FROM job_responsibilities WHERE locale IN ('vi', 'en') ORDER BY position ASC");
if ($respStmt) {
    $respStmt->execute();
    $respRes = $respStmt->get_result();
    $tempResp = [];
    while ($rRow = $respRes->fetch_assoc()) {
        $tempResp[$rRow['job_reference']][$rRow['locale']][] = $rRow['description'];
    }
    foreach ($tempResp as $refCode => $byLoc) {
        $respByJob[$refCode] = $byLoc['vi'] ?? ($byLoc['en'] ?? []);
    }
    $respStmt->close();
}

$reqByJob = [];
$reqStmt = $conn->prepare("SELECT job_reference, locale, requirement_type, description FROM job_requirements WHERE locale IN ('vi', 'en') ORDER BY position ASC");
if ($reqStmt) {
    $reqStmt->execute();
    $reqRes = $reqStmt->get_result();
    $tempReq = [];
    while ($qRow = $reqRes->fetch_assoc()) {
        $tempReq[$qRow['job_reference']][$qRow['locale']][$qRow['requirement_type']][] = $qRow['description'];
    }
    foreach ($tempReq as $refCode => $byLoc) {
        $reqByJob[$refCode]['essential'] = $byLoc['vi']['essential'] ?? ($byLoc['en']['essential'] ?? []);
        $reqByJob[$refCode]['preferable'] = $byLoc['vi']['preferable'] ?? ($byLoc['en']['preferable'] ?? []);
    }
    $reqStmt->close();
}
?>

  <main id="main" class="page-main">
    <header class="page-intro glass-panel">
      <p class="eyebrow">Cơ hội nghề nghiệp tại EduTechies</p>
      <h1>Cùng tạo nên trải nghiệm học tập tốt hơn.</h1>
      <p>Gia nhập đội ngũ hợp tác xây dựng công cụ học tập số dễ tiếp cận cho giáo dục Việt Nam. Xem thông tin từng vị trí và sử dụng mã tham chiếu khi ứng tuyển.</p>
    </header>

    <!-- [ADDED] Thanh tìm kiếm vị trí tuyển dụng từ database -->
    <section class="section roles-section glass-panel blue-panel" aria-label="Tìm kiếm vị trí tuyển dụng" style="margin: 0 auto 28px; padding: 20px;">
      <form class="search-form glass-panel" action="jobs_vi.php" method="get" role="search" style="max-width: 100%; margin: 0;">
        <label for="jobs-vi-search">Tìm kiếm vị trí từ cơ sở dữ liệu</label>
        <div class="search-controls">
          <div class="search-input-wrapper">
            <input id="jobs-vi-search" name="q" type="search" aria-describedby="jobs-vi-search-hint" value="<?php echo htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Tìm theo tên vị trí, mã (VD: ED105) hoặc địa điểm (VD: Hà Nội)...">
          </div>
          <button class="button button-dark" type="submit">Tìm kiếm</button>
          <?php if ($searchQuery !== ''): ?>
            <a class="button" href="jobs_vi.php">Đặt lại</a>
          <?php endif; ?>
        </div>
        <p id="jobs-vi-search-hint" class="search-hint">Gợi ý: tìm theo mã vị trí (<code>ED105</code>, <code>UX204</code>), chức danh (<code>lập trình</code>, <code>thiết kế</code>), mô tả hoặc địa điểm (<code>Hồ Chí Minh</code>, <code>Hà Nội</code>, <code>từ xa</code>).</p>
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
            $periodLabels = ['year' => 'năm', 'month' => 'tháng', 'week' => 'tuần', 'hour' => 'giờ'];
            $salaryPeriod = $periodLabels[$job['salary_period']] ?? $job['salary_period'];
            $salaryText = number_format((float)$job['salary_min'], 0, ',', '.') . '–'
                . number_format((float)$job['salary_max'], 0, ',', '.') . ' '
                . htmlspecialchars($job['salary_currency']) . '/'
                . htmlspecialchars($salaryPeriod) . ' + phúc lợi';
          ?>
          <article class="job-card glass-panel" aria-labelledby="job-<?php echo htmlspecialchars($ref); ?>-title">
            <header class="job-card-header">
              <div>
                <p class="job-reference">Mã vị trí: <strong><?php echo htmlspecialchars($ref); ?></strong></p>
                <h2 id="job-<?php echo htmlspecialchars($ref); ?>-title"><?php echo htmlspecialchars($job['title']); ?></h2>
              </div>
              <a class="button button-primary" href="apply_vi.php?ref=<?php echo urlencode($ref); ?>">Ứng tuyển vị trí này</a>
            </header>
            <aside class="job-aside glass-panel blue-panel">
              <h3><?php echo htmlspecialchars($job['success_heading']); ?></h3>
              <p><?php echo htmlspecialchars($job['success_description']); ?></p>
            </aside>
            <p class="job-summary"><?php echo htmlspecialchars($job['summary']); ?></p>
            <dl class="job-facts glass-panel">
              <div><dt>Mức lương</dt><dd><?php echo $salaryText; ?></dd></div>
              <div><dt>Báo cáo cho</dt><dd><?php echo htmlspecialchars($job['reports_to']); ?></dd></div>
              <div><dt>Địa điểm</dt><dd><?php echo htmlspecialchars($job['location']); ?></dd></div>
            </dl>
            <section class="job-section">
              <h3>Trách nhiệm chính</h3>
              <ol>
                <?php foreach ($resps as $respText): ?>
                  <li><?php echo htmlspecialchars($respText); ?></li>
                <?php endforeach; ?>
              </ol>
            </section>
            <div class="requirements-grid">
              <section class="job-section">
                <h3>Yêu cầu bắt buộc</h3>
                <ul>
                  <?php foreach ($essentials as $essText): ?>
                    <li><?php echo htmlspecialchars($essText); ?></li>
                  <?php endforeach; ?>
                </ul>
              </section>
              <section class="job-section">
                <h3>Ưu tiên</h3>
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
          <p>Không tìm thấy vị trí phù hợp với từ khóa "<?php echo htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8'); ?>".</p>
        </article>
      <?php endif; ?>
    </div>

    <section class="country-note glass-panel" aria-labelledby="inclusion-heading">
      <div class="country-note-inner">
        <p class="eyebrow">Tuyển dụng toàn diện</p>
        <h2 id="inclusion-heading">Chúng tôi khuyến khích người Aboriginal và Torres Strait Islander nộp đơn.</h2>
        <p>EduTechies cam kết xây dựng một đội ngũ phản ánh sự đa dạng của các cộng đồng chúng tôi phục vụ. Chúng tôi đặc biệt khuyến khích người Aboriginal và Torres Strait Islander ứng tuyển vào bất kỳ vị trí nào. Chúng tôi nhận thức rằng họ mang đến những góc nhìn, tri thức và kinh nghiệm vô giá cho lĩnh vực công nghệ giáo dục — và chúng tôi đang tích cực đảm bảo quy trình tuyển dụng, văn hóa làm việc và sản phẩm của mình thực sự toàn diện và chào đón.</p>
        <p>Nếu bạn muốn trao đổi về bất kỳ khía cạnh nào của đơn ứng tuyển hoặc cần hỗ trợ trong quá trình ứng tuyển, vui lòng liên hệ với chúng tôi qua <a href="mailto:info@edutechies.com">info@edutechies.com</a>. Chúng tôi luôn sẵn sàng hỗ trợ.</p>
      </div>
    </section>
  </main>

<?php
$conn->close(); // [ADDED] Đóng kết nối DB sau khi render xong
include 'footer_vi.inc';
?>