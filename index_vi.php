<?php 
session_start();
if (!isset($_SESSION['user_id']) && empty($_SESSION['guest_mode'])) {
    header("Location: login.php");
    exit();
}
$active_page = 'home';
include 'header_vi.inc';
?>

    <main id="main">
        <section class="hero">
            <div class="hero-copy hero-card glass-panel">
                <p class="eyebrow">Công nghệ vì việc học tốt hơn</p>
                <h1>Để việc học mở ra cơ hội cho mọi người.</h1>
                <p class="hero-lede">Chúng tôi xây dựng các công cụ số thiết thực, hỗ trợ giáo viên giảng dạy và giúp mỗi người học tiến bộ theo cách phù hợp với mình.</p>
                <p>EduTechies là một doanh nghiệp công nghệ giáo dục phát triển nền tảng học tập dễ tiếp cận và tài nguyên trực tuyến hữu ích. Chúng tôi kết hợp thiết kế, phần mềm và giáo dục để việc học số trở nên rõ ràng, toàn diện và hấp dẫn hơn.</p>
                <!-- [EDITED] Đổi jobs.html sang jobs_vi.php -->
                <a class="button button-primary" href="jobs_vi.php">Xem vị trí đang tuyển</a>
            </div>
            <div class="hero-art hero-card glass-panel">
                <img class="hero-image" src="./images/images.jfif" width="640" height="480" alt="Minh họa người học sử dụng nền tảng học tập số EduTechies" style="border-radius: 12px;"><br>
                <p class="art-caption">Khơi gợi tò mò bằng công nghệ hữu ích.</p>
            </div>
        </section>

        <section class="section section-narrow glass-panel purpose-intro blue-panel">
            <div class="section-heading">
                <p class="eyebrow">Mục tiêu của chúng tôi</p>
                <h2>Công nghệ hữu ích. Giá trị thiết thực.</h2>
                <p>Chúng tôi xây dựng công cụ học tập số cho lớp học đa dạng tại Việt Nam, quan tâm đến nhu cầu học tập khác nhau, khả năng truy cập Internet và ngôn ngữ, trải nghiệm của người học địa phương.</p>
            </div>
        </section>

        <section class="purpose-list" aria-label="Các nguyên tắc của chúng tôi">
            <article class="purpose-row">
                <div class="purpose-card glass-panel">
                    <span class="purpose-number" aria-hidden="true">01</span>
                    <h3>Thiết kế dễ tiếp cận</h3>
                    <p>Chúng tôi chú trọng khả năng tiếp cận để nhiều người có thể tự tin tham gia học tập.</p>
                </div>
                <div class="purpose-card-img glass-panel">
                    <img class="purpose-img" src="./images/purpose_1.jpg" alt="Học sinh cùng học tập trong một lớp học hòa nhập.">
                </div>
            </article>
            <article class="purpose-row">
                <div class="purpose-card-img glass-panel blue-panel">
                    <img class="purpose-img" src="./images/purpose_2.jpg" alt="Giáo viên hướng dẫn học sinh sử dụng máy tính.">
                </div>
                <div class="purpose-card glass-panel blue-panel">
                    <span class="purpose-number" aria-hidden="true">02</span>
                    <h3>Cùng xây dựng với giáo viên</h3>
                    <p>Chúng tôi lắng nghe người dạy và người học trước khi quyết định công nghệ nên giải quyết vấn đề gì.</p>
                </div>
            </article>
            <article class="purpose-row">
                <div class="purpose-card glass-panel">
                    <span class="purpose-number" aria-hidden="true">03</span>
                    <h3>Không ngừng học hỏi</h3>
                    <p>Chúng tôi thử nghiệm, cải tiến và tiếp tục tìm cách giúp việc học số hiệu quả hơn cho mọi người.</p>
                </div>
                <div class="purpose-card-img glass-panel">
                    <img class="purpose-img" src="./images/purpose_3.jpg" alt="Nhóm đồng nghiệp cùng trao đổi ý tưởng trong một dự án số.">
                </div>
            </article>
        </section>

        <section class="section roles-section glass-panel blue-panel" aria-labelledby="roles-heading">
            <div class="section-heading">
                <p class="eyebrow">Cùng chúng tôi phát triển</p>
                <h2 id="roles-heading">Nơi bắt đầu cho ý tưởng tiếp theo của bạn.</h2>
                <p>Chúng tôi tìm kiếm những người quan tâm đến chất lượng, tinh thần hợp tác và trải nghiệm học tập tốt hơn.</p>
            </div>
            <!-- [EDITED] Đổi action="jobs.html" sang action="jobs_vi.php" -->
            <form class="search-form glass-panel" action="jobs_vi.php" method="get" role="search">
                <label for="job-search">Tìm vị trí phù hợp</label>
                <div class="search-controls">
                    <div class="search-input-wrapper">
                        <svg class="search-input-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg>
                        <input id="job-search" name="q" type="search" aria-describedby="job-search-hint" placeholder="Tìm theo tên vị trí, mã (VD: ED105) hoặc địa điểm (VD: Hà Nội)">
                    </div>
                    <button class="button button-dark" type="submit">Tìm kiếm</button>
                </div>
                <p id="job-search-hint" class="search-hint">Gợi ý: tìm theo mã vị trí (<code>ED105</code>, <code>UX204</code>), chức danh (<code>lập trình</code>, <code>thiết kế</code>), mô tả hoặc địa điểm (<code>Hồ Chí Minh</code>, <code>Hà Nội</code>, <code>từ xa</code>).</p>
            </form>
            <!-- [EDITED] Đổi jobs.html sang jobs_vi.php -->
            <p class="role-link"><a href="jobs_vi.php">Xem tất cả vị trí đang tuyển <span aria-hidden="true">→</span></a></p>
        </section>

        <section class="section section-narrow glass-panel" aria-labelledby="approach-heading">
            <div class="section-heading">
                <p class="eyebrow">Cách chúng tôi làm việc</p>
                <h2 id="approach-heading">Đội ngũ gắn kết, chung mục tiêu.</h2>
                <p>Công việc của chúng tôi kết nối con người, phương pháp và công cụ để tạo nên trải nghiệm học tập hỗ trợ tốt hơn.</p>
            </div>
            <div class="table-wrap glass-panel">
                <table class="purpose-table">
                    <caption>Cách công việc của chúng tôi hỗ trợ người học và giáo viên</caption>
                    <thead>
                        <tr><th scope="col">Đối tượng đồng hành</th><th scope="col">Sản phẩm tạo ra</th><th scope="col">Giá trị mang lại</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row" rowspan="2">Cộng đồng giáo dục</th>
                            <td>Nền tảng học tập dễ tiếp cận</td>
                            <td rowspan="2">Việc học trực tuyến toàn diện và hấp dẫn hơn</td>
                        </tr>
                        <tr><td>Tài nguyên số thiết thực</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="country-note glass-panel blue-panel" aria-labelledby="country-heading">
            <div class="country-note-inner">
                <p class="eyebrow">Công nhận Đất nước Bản địa</p>
                <h2 id="country-heading">Chúng tôi công nhận các Người Gìn Giữ Truyền Thống của Đất nước.</h2>
                <p>EduTechies công nhận các dân tộc bản địa Aboriginal và Torres Strait Islander là Người Gìn Giữ Truyền Thống của các vùng đất, nguồn nước và bầu trời nơi chúng tôi sinh sống và làm việc. Chúng tôi bày tỏ sự tôn trọng đối với các Bậc Trưởng Lão quá khứ, hiện tại và tương lai, đồng thời ghi nhận mối gắn kết bền vững của họ với đất đai, văn hóa và cộng đồng.</p>
            </div>
        </section>
    </main>

<?php
include 'footer_vi.inc';
?>