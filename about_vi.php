<?php 
session_start();
if (!isset($_SESSION['user_id']) && empty($_SESSION['guest_mode'])) {
    header("Location: login.php");
    exit();
}
$active_page = 'about';
require_once 'settings.php';
require_once 'db_helpers.php';
$teamMembers = fetchTeamMembers($conn, 'vi');
$conn->close();
include 'header_vi.inc';
?>

  <main id="main" class="page-main">
    <header class="page-intro glass-panel">
      <p class="eyebrow">Những người đứng sau dự án</p>
      <h1>Gặp gỡ Quadro Techies.</h1>
      <p>Chúng tôi là nhóm sinh viên xây dựng ý tưởng doanh nghiệp công nghệ giáo dục, tập trung vào việc học trực tuyến dễ tiếp cận, toàn diện và sẵn sàng cho tương lai tại Việt Nam.</p>
    </header>

    <section class="about-section glass-panel team-overview">
      <div>
        <p class="eyebrow">Nhóm của chúng tôi</p>
        <h2>Cùng tò mò, cùng hợp tác.</h2>
        <ul class="nested-details">
          <li><strong>Tên nhóm:</strong> Quadro Techies
            <ul>
              <li><strong>Ngày và giờ học:</strong> Bổ sung ngày và giờ học của nhóm</li>
              <li><strong>Chủ đề dự án:</strong> G04 — Doanh nghiệp Công nghệ Giáo dục (EdTech)</li>
            </ul>
          </li>
        </ul>
        <p>Trong kịch bản dự án, chúng tôi hình dung một doanh nghiệp công nghệ tạo ra công cụ và nền tảng học tập số phù hợp với thực tế giáo dục hiện đại tại Việt Nam. Nhóm đang xây dựng website rõ ràng, dễ tiếp cận để giới thiệu doanh nghiệp và các cơ hội nghề nghiệp.</p>
      </div>
      <figure class="team-figure glass-panel">
        <img src="./images/Team.jpg" width="720" height="460" alt="Bốn thành viên của nhóm Quadro Techies">
        <figcaption>Đội ngũ Quadro Techies.</figcaption>
      </figure>
    </section>

    <section class="about-section glass-panel">
      <div class="section-heading">
        <p class="eyebrow">Thành viên và đóng góp</p>
        <h2>Mỗi người mang đến một thế mạnh riêng.</h2><br>
      </div>
      <dl class="member-list">
        <?php if (!empty($teamMembers)): ?>
          <?php foreach ($teamMembers as $index => $member): ?>
            <?php
              $memberNum = $index + 1;
              $fullName = $member['full_name'];
              $isLeader = strtolower($member['base_team_role']) === 'leader';
              $roleSuffix = $isLeader ? ' (' . $member['team_role'] . ')' : '';
              $contributions = $member['contributions'];
            ?>
            <div class="member-entry glass-panel">
              <dt><img class="member-photo" src="<?php echo htmlspecialchars($member['photo_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars('Chân dung ' . $fullName, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars("Thành viên {$memberNum} — {$fullName}{$roleSuffix}", ENT_QUOTES, 'UTF-8'); ?></dt>
              <dd class="student-id">Mã sinh viên: <?php echo htmlspecialchars($member['student_id'], ENT_QUOTES, 'UTF-8'); ?></dd>
              <?php if (count($contributions) === 1): ?>
                <dd><strong>Đóng góp:</strong> <?php echo htmlspecialchars($contributions[0]['contribution_details'], ENT_QUOTES, 'UTF-8'); ?></dd>
              <?php elseif (count($contributions) > 1): ?>
                <?php foreach ($contributions as $contrib): ?>
                  <dd><strong>Đóng góp (<?php echo htmlspecialchars($contrib['project_name'], ENT_QUOTES, 'UTF-8'); ?>):</strong> <?php echo htmlspecialchars($contrib['contribution_details'], ENT_QUOTES, 'UTF-8'); ?></dd>
                <?php endforeach; ?>
              <?php endif; ?>
              <dd><strong>Câu nói yêu thích:</strong> <q lang="<?php echo htmlspecialchars($member['quote_language'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($member['quote_text'], ENT_QUOTES, 'UTF-8'); ?></q></dd>
              <dd><strong>Dịch nghĩa:</strong> <?php echo htmlspecialchars($member['quote_translation'], ENT_QUOTES, 'UTF-8'); ?></dd>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="member-entry glass-panel">
            <dd>Hiện chưa có dữ liệu thành viên nhóm.</dd>
          </div>
        <?php endif; ?>
      </dl>
    </section>

    <section class="about-section glass-panel">
      <div class="section-heading">
        <p class="eyebrow">Một vài điều thú vị</p>
        <h2>Những sở thích của nhóm.</h2>
      </div>
      <div class="table-wrap glass-panel">
        <table class="facts-table" style="border-color: #176d56;">
          <caption>Thông tin vui về Quadro Techies</caption>
          <thead><tr><th scope="col">Thành viên</th><th scope="col">Nghề nghiệp mơ ước</th><th scope="col">Đồ ăn khi lập trình</th><th scope="col">Quê quán</th></tr></thead>
          <tbody>
            <?php if (!empty($teamMembers)): ?>
              <?php foreach ($teamMembers as $index => $member): ?>
                <?php $memberNum = $index + 1; ?>
                <tr>
                  <th scope="row"><?php echo htmlspecialchars("Thành viên {$memberNum} — {$member['full_name']}", ENT_QUOTES, 'UTF-8'); ?></th>
                  <td><?php echo htmlspecialchars($member['dream_job'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($member['coding_snack'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($member['hometown'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="4">Không tìm thấy thông tin thành viên.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="country-note glass-panel" aria-labelledby="country-heading">
      <div class="country-note-inner">
        <p class="eyebrow">Công nhận Đất nước Bản địa</p>
        <h2 id="country-heading">Chúng tôi công nhận các Người Gìn Giữ Truyền Thống của Đất nước.</h2>
        <p>EduTechies công nhận các dân tộc bản địa Aboriginal và Torres Strait Islander là Người Gìn Giữ Truyền Thống của các vùng đất, nguồn nước và bầu trời nơi chúng tôi sinh sống và làm việc. Chúng tôi bày tỏ sự tôn trọng đối với các Bậc Trưởng Lão quá khứ, hiện tại và tương lai, đồng thời ghi nhận mối gắn kết bền vững của họ với đất đai, văn hóa và cộng đồng.</p>
        <p>Là đội ngũ xây dựng công nghệ giáo dục, chúng tôi nhận thức rằng tri thức, truyền miệng và học tập luôn là những giá trị cốt lõi trong văn hóa Aboriginal và Torres Strait Islander. Chúng tôi cam kết phát triển các nền tảng toàn diện, tôn trọng và phản ánh những truyền thống đó, đồng thời tích cực khuyến khích người Aboriginal và Torres Strait Islander đóng góp và tham gia vào công việc của chúng tôi.</p>
      </div>
    </section>
  </main>

<?php
include 'footer_vi.inc';
?>