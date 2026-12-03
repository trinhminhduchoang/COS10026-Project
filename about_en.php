<?php 
session_start();
if (!isset($_SESSION['user_id']) && empty($_SESSION['guest_mode'])) {
    header("Location: login.php");
    exit();
}
$active_page = 'about';
require_once 'settings.php';
require_once 'db_helpers.php';
$teamMembers = fetchTeamMembers($conn, 'en');
$conn->close();
include 'header_en.inc';
?>

  <main id="main" class="page-main">
    <header class="page-intro glass-panel">
      <p class="eyebrow">The people behind the project</p>
      <h1>Meet the Quadro Techies.</h1>
      <p>We are a student team building an educational technology company concept focused on accessible, inclusive, and future-ready online learning for Vietnamese learners and communities.</p>
    </header>

    <section class="about-section glass-panel team-overview">
      <div>
        <p class="eyebrow">Our group</p>
        <h2>Curious minds, working together.</h2>
        <ul class="nested-details">
          <li><strong>Group:</strong> Quadro Techies
            <ul>
              <li><strong>Class day and time:</strong> COS10026 - Thursday morning.</li>
              <li><strong>Project scenario:</strong> G04 — Educational Technology (EdTech) Company</li>
            </ul>
          </li>
        </ul>
        <p>Our scenario imagines a technology company creating digital learning tools and platforms tailored to the realities of modern Vietnamese education. The team is building a clear, accessible web presence to introduce the company and its opportunities.</p>
      </div>
      <figure class="team-figure glass-panel">
        <img src="images/Team.jpg" width="720" height="460" alt="The four members of the Quadro Techies team">
        <figcaption>The Quadro Techies team.</figcaption>
      </figure>
    </section>

    <section class="about-section glass-panel">
      <div class="section-heading">
        <p class="eyebrow">People and contributions</p>
        <h2>Everyone brings a different strength.</h2><br>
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
              <dt><img class="member-photo" src="<?php echo htmlspecialchars($member['photo_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars('Portrait of ' . $fullName, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars("Member {$memberNum} — {$fullName}{$roleSuffix}", ENT_QUOTES, 'UTF-8'); ?></dt>
              <dd class="student-id">Student ID: <?php echo htmlspecialchars($member['student_id'], ENT_QUOTES, 'UTF-8'); ?></dd>
              <?php if (count($contributions) === 1): ?>
                <dd><strong>Contribution:</strong> <?php echo htmlspecialchars($contributions[0]['contribution_details'], ENT_QUOTES, 'UTF-8'); ?></dd>
              <?php elseif (count($contributions) > 1): ?>
                <?php foreach ($contributions as $contrib): ?>
                  <dd><strong><?php echo htmlspecialchars($contrib['project_name'], ENT_QUOTES, 'UTF-8'); ?> contribution:</strong> <?php echo htmlspecialchars($contrib['contribution_details'], ENT_QUOTES, 'UTF-8'); ?></dd>
                <?php endforeach; ?>
              <?php endif; ?>
              <dd><strong>First-language quote:</strong> <q lang="<?php echo htmlspecialchars($member['quote_language'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($member['quote_text'], ENT_QUOTES, 'UTF-8'); ?></q></dd>
              <dd><strong>English translation:</strong> <?php echo htmlspecialchars($member['quote_translation'], ENT_QUOTES, 'UTF-8'); ?></dd>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="member-entry glass-panel">
            <dd>Team member records are not available right now.</dd>
          </div>
        <?php endif; ?>
      </dl>
    </section>

    <section class="about-section glass-panel">
      <div class="section-heading">
        <p class="eyebrow">A few favourites</p>
        <h2>Fun facts about our team.</h2>
      </div>
      <div class="table-wrap glass-panel">
        <table class="facts-table" style="border-color: #176d56;">
          <caption>Quadro Techies — team fun facts</caption>
          <thead>
            <tr><th scope="col">Team member</th><th scope="col">Dream job</th><th scope="col">Coding snack</th><th scope="col">Hometown</th></tr>
          </thead>
          <tbody>
            <?php if (!empty($teamMembers)): ?>
              <?php foreach ($teamMembers as $index => $member): ?>
                <?php $memberNum = $index + 1; ?>
                <tr>
                  <th scope="row"><?php echo htmlspecialchars("Member {$memberNum} — {$member['full_name']}", ENT_QUOTES, 'UTF-8'); ?></th>
                  <td><?php echo htmlspecialchars($member['dream_job'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($member['coding_snack'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($member['hometown'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="4">No team member fun facts found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="country-note glass-panel" aria-labelledby="country-heading">
      <div class="country-note-inner">
        <p class="eyebrow">Acknowledgement of Country</p>
        <h2 id="country-heading">We acknowledge the Traditional Custodians of Country.</h2>
        <p>EduTechies acknowledges the Aboriginal and Torres Strait Islander peoples as the Traditional Custodians of the lands, waters and skies on which we live and work. We pay our respects to Elders past, present and emerging, and recognise their continuing connection to land, culture and community.</p>
        <p>As a team building educational technology, we recognise that knowledge, storytelling and learning have always been central to Aboriginal and Torres Strait Islander cultures. We are committed to developing inclusive platforms that respect and reflect those traditions, and we actively encourage Aboriginal and Torres Strait Islander peoples to contribute to, and participate in, our work.</p>
      </div>
    </section>
  </main>

<?php
include 'footer_en.inc';
?>
