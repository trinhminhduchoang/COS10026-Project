USE edutechies;

INSERT INTO skills (skill_code, display_name) VALUES
    ('web-development', 'Web Development'),
    ('accessible-design', 'Accessible Design'),
    ('learning-design', 'Learning Design'),
    ('user-research', 'User Research'),
    ('content-writing', 'Content writing'),
    ('project-management', 'Project Management')
ON DUPLICATE KEY UPDATE display_name = VALUES(display_name);

INSERT INTO skill_translations (skill_id, locale, display_name)
SELECT s.skill_id, st.locale, st.display_name
FROM (
    SELECT 'web-development' AS skill_code, 'en' AS locale, 'Web Development' AS display_name
    UNION ALL SELECT 'web-development', 'vi', 'Phát triển web'
    UNION ALL SELECT 'accessible-design', 'en', 'Accessible Design'
    UNION ALL SELECT 'accessible-design', 'vi', 'Thiết kế dễ tiếp cận'
    UNION ALL SELECT 'learning-design', 'en', 'Learning Design'
    UNION ALL SELECT 'learning-design', 'vi', 'Thiết kế học tập'
    UNION ALL SELECT 'user-research', 'en', 'User Research'
    UNION ALL SELECT 'user-research', 'vi', 'Nghiên cứu người dùng'
    UNION ALL SELECT 'content-writing', 'en', 'Content writing'
    UNION ALL SELECT 'content-writing', 'vi', 'Viết nội dung'
    UNION ALL SELECT 'project-management', 'en', 'Project Management'
    UNION ALL SELECT 'project-management', 'vi', 'Quản lý dự án'
) AS st
JOIN skills AS s ON s.skill_code = st.skill_code
ON DUPLICATE KEY UPDATE display_name = VALUES(display_name);

INSERT INTO jobs
    (job_reference, salary_min, salary_max, salary_currency, salary_period)
VALUES
    ('ED105', 16500.00, 26500.00, 'AUD', 'year'),
    ('UX204', 13200.00, 20900.00, 'AUD', 'year'),
    ('UX307', 15400.00, 23700.00, 'AUD', 'year'),
    ('ED412', 12100.00, 18700.00, 'AUD', 'year')
ON DUPLICATE KEY UPDATE
    salary_min = VALUES(salary_min),
    salary_max = VALUES(salary_max),
    salary_currency = VALUES(salary_currency),
    salary_period = VALUES(salary_period);

INSERT INTO job_translations
    (job_reference, locale, title, success_heading, success_description, summary, reports_to, location)
VALUES
    ('ED105', 'en', 'Front-end Developer', 'What success looks like',
     'Learners can use the features you build across different devices and assistive technologies, while educators can focus on teaching instead of troubleshooting.',
     'Build responsive, accessible interfaces for online learning products used by educators and learners in a Vietnamese education context.',
     'Engineering Lead', 'Ho Chi Minh City · hybrid'),
    ('UX204', 'en', 'Learning Experience Designer', 'What success looks like',
     'Learners understand what they are working towards, can access the content in ways that suit them and feel supported as they progress.',
     'Shape inclusive digital learning journeys by combining instructional design, user research and thoughtful content for Vietnamese learners.',
     'Learning Design Manager', 'Ho Chi Minh City · hybrid'),
    ('UX307', 'en', 'UX Researcher', 'What success looks like',
     'New features are informed by real user needs, and the product evolves in ways that feel clear, useful and trustworthy.',
     'Turn learner and educator feedback into valuable insights that shape better digital experiences in a Vietnamese education setting.',
     'Product Lead', 'Hanoi · hybrid'),
    ('ED412', 'en', 'Content Strategist', 'What success looks like',
     'Content is clear, engaging and genuinely useful for learners, helping them progress with less confusion and more confidence.',
     'Plan and shape meaningful educational content that helps learners build skills and stay motivated in a Vietnamese context.',
     'Marketing and Product Director', 'Da Nang · remote-friendly'),
    ('ED105', 'vi', 'Lập trình viên Front-end', 'Kết quả mong đợi',
     'Người học sử dụng được các tính năng trên nhiều thiết bị và cùng công nghệ hỗ trợ; giáo viên có thể tập trung giảng dạy thay vì xử lý sự cố.',
     'Phát triển giao diện trực quan, dễ tiếp cận và tương thích nhiều kích thước màn hình cho sản phẩm học tập trực tuyến tại Việt Nam.',
     'Trưởng nhóm Kỹ thuật', 'TP. Hồ Chí Minh · kết hợp tại văn phòng và từ xa'),
    ('UX204', 'vi', 'Chuyên viên thiết kế trải nghiệm học tập', 'Kết quả mong đợi',
     'Người học hiểu mục tiêu, tiếp cận nội dung theo cách phù hợp và cảm thấy được hỗ trợ trong suốt quá trình học.',
     'Thiết kế hành trình học tập số toàn diện, kết hợp thiết kế giảng dạy, nghiên cứu người dùng và nội dung phù hợp với người học Việt Nam.',
     'Quản lý Thiết kế học tập', 'TP. Hồ Chí Minh · kết hợp tại văn phòng và từ xa'),
    ('UX307', 'vi', 'Chuyên viên nghiên cứu UX', 'Kết quả mong đợi',
     'Tính năng mới phản ánh nhu cầu thực tế và sản phẩm phát triển theo hướng rõ ràng, hữu ích, đáng tin cậy.',
     'Chuyển phản hồi của người học và giáo viên thành thông tin hữu ích để cải thiện trải nghiệm số trong môi trường giáo dục Việt Nam.',
     'Trưởng nhóm Sản phẩm', 'Hà Nội · kết hợp tại văn phòng và từ xa'),
    ('ED412', 'vi', 'Chuyên viên chiến lược nội dung', 'Kết quả mong đợi',
     'Nội dung rõ ràng, hấp dẫn và thực sự hữu ích, giúp người học tiến bộ tự tin hơn và ít bối rối hơn.',
     'Lập kế hoạch và phát triển nội dung giáo dục có ý nghĩa, giúp người học xây dựng kỹ năng và duy trì động lực.',
     'Giám đốc Tiếp thị và Sản phẩm', 'Đà Nẵng · có thể làm việc từ xa')
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    success_heading = VALUES(success_heading),
    success_description = VALUES(success_description),
    summary = VALUES(summary),
    reports_to = VALUES(reports_to),
    location = VALUES(location);

INSERT INTO job_responsibilities (job_reference, locale, position, description) VALUES
    ('ED105', 'en', 1, 'Develop and maintain responsive interfaces using HTML, CSS and JavaScript.'),
    ('ED105', 'en', 2, 'Work with designers and educators to turn learning needs into clear user experiences.'),
    ('ED105', 'en', 3, 'Review code, test accessibility and improve performance across supported browsers.'),
    ('UX204', 'en', 1, 'Design structured, engaging learning experiences for online courses and tools.'),
    ('UX204', 'en', 2, 'Partner with subject-matter experts to translate complex topics into clear content.'),
    ('UX204', 'en', 3, 'Gather learner feedback and use it to improve course flow and usability.'),
    ('UX307', 'en', 1, 'Conduct interviews, usability testing and surveys with learners and educators.'),
    ('UX307', 'en', 2, 'Analyse trends and identify opportunities to improve digital learning experiences.'),
    ('UX307', 'en', 3, 'Create clear research summaries to guide product decisions and design priorities.'),
    ('ED412', 'en', 1, 'Develop content plans aligned to learner needs, brand goals and education outcomes.'),
    ('ED412', 'en', 2, 'Write and refine educational copy for web pages, courses and marketing materials.'),
    ('ED412', 'en', 3, 'Work with teams across product and design to keep content consistent and user-focused.'),
    ('ED105', 'vi', 1, 'Phát triển và duy trì giao diện đáp ứng bằng HTML, CSS và JavaScript.'),
    ('ED105', 'vi', 2, 'Phối hợp với nhà thiết kế và giáo viên để chuyển nhu cầu học tập thành trải nghiệm rõ ràng.'),
    ('ED105', 'vi', 3, 'Rà soát mã nguồn, kiểm tra khả năng tiếp cận và cải thiện hiệu năng trên các trình duyệt được hỗ trợ.'),
    ('UX204', 'vi', 1, 'Thiết kế trải nghiệm học trực tuyến có cấu trúc và hấp dẫn.'),
    ('UX204', 'vi', 2, 'Phối hợp với chuyên gia để diễn giải chủ đề phức tạp thành nội dung dễ hiểu.'),
    ('UX204', 'vi', 3, 'Thu thập phản hồi và cải thiện luồng học cũng như khả năng sử dụng.'),
    ('UX307', 'vi', 1, 'Phỏng vấn, kiểm thử khả năng sử dụng và khảo sát người học, giáo viên.'),
    ('UX307', 'vi', 2, 'Phân tích xu hướng và tìm cơ hội cải thiện trải nghiệm học tập số.'),
    ('UX307', 'vi', 3, 'Viết báo cáo nghiên cứu rõ ràng để định hướng quyết định sản phẩm và thiết kế.'),
    ('ED412', 'vi', 1, 'Xây dựng kế hoạch nội dung phù hợp với nhu cầu người học, thương hiệu và mục tiêu giáo dục.'),
    ('ED412', 'vi', 2, 'Viết, biên tập nội dung giáo dục cho trang web, khóa học và tài liệu tiếp thị.'),
    ('ED412', 'vi', 3, 'Phối hợp với nhóm sản phẩm và thiết kế để nội dung nhất quán, tập trung vào người dùng.')
ON DUPLICATE KEY UPDATE description = VALUES(description);

INSERT INTO job_requirements
    (job_reference, locale, requirement_type, position, description)
VALUES
    ('ED105', 'en', 'essential', 1, 'Experience building web interfaces with semantic HTML and modern CSS.'),
    ('ED105', 'en', 'essential', 2, 'Working knowledge of JavaScript and accessible interaction patterns.'),
    ('ED105', 'en', 'essential', 3, 'Strong communication and a collaborative approach to problem-solving.'),
    ('ED105', 'en', 'preferable', 1, 'Experience with a component-based framework such as React or Vue.'),
    ('ED105', 'en', 'preferable', 2, 'Familiarity with WCAG accessibility guidance and automated testing.'),
    ('ED105', 'en', 'preferable', 3, 'Interest in education, learning platforms or digital inclusion.'),
    ('UX204', 'en', 'essential', 1, 'Experience in learning design, instructional design or digital education.'),
    ('UX204', 'en', 'essential', 2, 'Ability to write clear learning outcomes, activities and assessment guidance.'),
    ('UX204', 'en', 'essential', 3, 'Strong organisation skills and care for diverse learner needs.'),
    ('UX204', 'en', 'preferable', 1, 'Experience with a learning management system or authoring tools.'),
    ('UX204', 'en', 'preferable', 2, 'Knowledge of accessible digital content and inclusive design practices.'),
    ('UX204', 'en', 'preferable', 3, 'Experience evaluating learning materials with users or educators.'),
    ('UX307', 'en', 'essential', 1, 'Experience in user research, UX testing or product discovery.'),
    ('UX307', 'en', 'essential', 2, 'Ability to translate participant feedback into actionable product insights.'),
    ('UX307', 'en', 'essential', 3, 'Strong communication and presentation skills.'),
    ('UX307', 'en', 'preferable', 1, 'Experience working in education, public services or community-focused products.'),
    ('UX307', 'en', 'preferable', 2, 'Familiarity with research tools such as interviews, card sorting or analytics platforms.'),
    ('UX307', 'en', 'preferable', 3, 'Comfort exploring both qualitative and quantitative evidence.'),
    ('ED412', 'en', 'essential', 1, 'Strong writing and editing skills with a focus on clarity and accessibility.'),
    ('ED412', 'en', 'essential', 2, 'Experience in content planning, editorial workflows or education communications.'),
    ('ED412', 'en', 'essential', 3, 'Ability to adapt tone and structure for different audiences.'),
    ('ED412', 'en', 'preferable', 1, 'Experience creating education or training content for digital audiences.'),
    ('ED412', 'en', 'preferable', 2, 'Working knowledge of SEO, content strategy or campaign planning.'),
    ('ED412', 'en', 'preferable', 3, 'Interest in inclusive and learner-centred communication.'),
    ('ED105', 'vi', 'essential', 1, 'Có kinh nghiệm xây dựng giao diện web bằng HTML ngữ nghĩa và CSS hiện đại.'),
    ('ED105', 'vi', 'essential', 2, 'Nắm được JavaScript và các mẫu tương tác dễ tiếp cận.'),
    ('ED105', 'vi', 'essential', 3, 'Giao tiếp tốt, phối hợp hiệu quả để giải quyết vấn đề.'),
    ('ED105', 'vi', 'preferable', 1, 'Có kinh nghiệm với framework như React hoặc Vue.'),
    ('ED105', 'vi', 'preferable', 2, 'Hiểu hướng dẫn tiếp cận WCAG và kiểm thử tự động.'),
    ('ED105', 'vi', 'preferable', 3, 'Quan tâm đến giáo dục, nền tảng học tập hoặc hòa nhập số.'),
    ('UX204', 'vi', 'essential', 1, 'Có kinh nghiệm về thiết kế học tập, thiết kế giảng dạy hoặc giáo dục số.'),
    ('UX204', 'vi', 'essential', 2, 'Có khả năng viết mục tiêu, hoạt động và hướng dẫn đánh giá rõ ràng.'),
    ('UX204', 'vi', 'essential', 3, 'Có kỹ năng tổ chức tốt và quan tâm đến nhu cầu đa dạng của người học.'),
    ('UX204', 'vi', 'preferable', 1, 'Có kinh nghiệm với hệ thống quản lý học tập hoặc công cụ biên soạn.'),
    ('UX204', 'vi', 'preferable', 2, 'Am hiểu nội dung số dễ tiếp cận và thiết kế toàn diện.'),
    ('UX204', 'vi', 'preferable', 3, 'Đã đánh giá tài liệu học tập cùng người dùng hoặc giáo viên.'),
    ('UX307', 'vi', 'essential', 1, 'Có kinh nghiệm nghiên cứu người dùng, kiểm thử UX hoặc khám phá sản phẩm.'),
    ('UX307', 'vi', 'essential', 2, 'Biết chuyển phản hồi thành thông tin có thể áp dụng cho sản phẩm.'),
    ('UX307', 'vi', 'essential', 3, 'Kỹ năng giao tiếp và trình bày tốt.'),
    ('UX307', 'vi', 'preferable', 1, 'Có kinh nghiệm trong giáo dục, dịch vụ công hoặc sản phẩm cộng đồng.'),
    ('UX307', 'vi', 'preferable', 2, 'Quen thuộc với phỏng vấn, sắp xếp thẻ hoặc công cụ phân tích.'),
    ('UX307', 'vi', 'preferable', 3, 'Thoải mái đánh giá cả dữ liệu định tính và định lượng.'),
    ('ED412', 'vi', 'essential', 1, 'Kỹ năng viết và biên tập tốt, chú trọng sự rõ ràng và khả năng tiếp cận.'),
    ('ED412', 'vi', 'essential', 2, 'Có kinh nghiệm lập kế hoạch nội dung, quy trình biên tập hoặc truyền thông giáo dục.'),
    ('ED412', 'vi', 'essential', 3, 'Biết điều chỉnh giọng văn và cấu trúc theo từng nhóm độc giả.'),
    ('ED412', 'vi', 'preferable', 1, 'Có kinh nghiệm tạo nội dung giáo dục hoặc đào tạo cho môi trường số.'),
    ('ED412', 'vi', 'preferable', 2, 'Hiểu SEO, chiến lược nội dung hoặc lập kế hoạch chiến dịch.'),
    ('ED412', 'vi', 'preferable', 3, 'Quan tâm đến giao tiếp toàn diện, lấy người học làm trung tâm.')
ON DUPLICATE KEY UPDATE description = VALUES(description);

INSERT INTO team_members
    (full_name, student_id, team_role, photo_path, quote_text, quote_language, quote_translation, dream_job, coding_snack, hometown)
VALUES
    ('Trịnh Minh Đức Hoàng', 'SWS02219', 'Leader', 'images/Hoang.jpg',
     'Một bậc thầy chân chính là một học đồ vĩnh cửu.', 'vi',
     'A true master is an eternal student.', 'Lawyer', 'Cheeseballs', 'Ho Chi Minh City'),
    ('Lê Minh Nhật', 'SWS02419', 'Team member', 'images/Nhat.png',
     'Có làm thì mới có ăn.', 'vi',
     'No sweet without some sweat.', 'Software Developer', 'Potato Chips', 'Ho Chi Minh City'),
    ('Huỳnh Lê Minh Kha', 'SWS02179', 'Team member', 'images/Kha.jpg',
     'Suy nghĩ trước khi hành động. Nhưng đừng suy nghĩ quá lâu rồi không hành động.', 'vi',
     'Think before you act. But don''t think so long that you never act.', 'Software Developer', 'Tiramisu', 'Ho Chi Minh City'),
    ('Huỳnh Phan Minh Triết', 'SWS02372', 'Team member', 'images/Triet.jpg',
     'Áp lực tạo nên kim cương.', 'vi',
     'Pressure makes diamonds.', 'Cyber Security', 'Cookies', 'Ho Chi Minh City')
ON DUPLICATE KEY UPDATE
    full_name = VALUES(full_name),
    team_role = VALUES(team_role),
    photo_path = VALUES(photo_path),
    quote_text = VALUES(quote_text),
    quote_language = VALUES(quote_language),
    quote_translation = VALUES(quote_translation),
    dream_job = VALUES(dream_job),
    coding_snack = VALUES(coding_snack),
    hometown = VALUES(hometown);

INSERT INTO projects (project_number, project_name) VALUES
    (1, 'Project 1'),
    (2, 'Project 2')
ON DUPLICATE KEY UPDATE project_name = VALUES(project_name);

INSERT INTO member_contributions
    (member_id, project_id, contribution_title, contribution_details)
SELECT tm.member_id, p.project_id, c.contribution_title, c.contribution_details
FROM (
    SELECT 'SWS02219' AS student_id, 'Layout and styling' AS contribution_title,
           'Plain layout builder and style designer.' AS contribution_details
    UNION ALL SELECT 'SWS02419', 'Visual effects and main page', 'Visual effects and Main Page designer.'
    UNION ALL SELECT 'SWS02179', 'Application page', 'Apply page designer.'
    UNION ALL SELECT 'SWS02372', 'Additional functions and about page', 'Additional functions worker and About page designer.'
) AS c
JOIN team_members AS tm ON tm.student_id = c.student_id
JOIN projects AS p ON p.project_number = 1
ON DUPLICATE KEY UPDATE
    contribution_title = VALUES(contribution_title),
    contribution_details = VALUES(contribution_details);

INSERT INTO team_member_translations
    (member_id, locale, team_role, quote_translation, dream_job, coding_snack, hometown)
SELECT tm.member_id, tmt.locale, tmt.team_role, tmt.quote_translation, tmt.dream_job, tmt.coding_snack, tmt.hometown
FROM (
    SELECT 'SWS02219' AS student_id, 'en' AS locale, 'Leader' AS team_role,
           'A true master is an eternal student.' AS quote_translation,
           'Lawyer' AS dream_job, 'Cheeseballs' AS coding_snack, 'Ho Chi Minh City' AS hometown
    UNION ALL SELECT 'SWS02219', 'vi', 'Trưởng nhóm',
           'Bậc thầy thực thụ luôn là người học hỏi.',
           'Luật sư', 'Bánh phô mai', 'TP. Hồ Chí Minh'
    UNION ALL SELECT 'SWS02419', 'en', 'Team member',
           'No sweet without some sweat.',
           'Software Developer', 'Potato Chips', 'Ho Chi Minh City'
    UNION ALL SELECT 'SWS02419', 'vi', 'Thành viên',
           'Có làm thì mới có thành quả.',
           'Lập trình viên phần mềm', 'Khoai tây chiên', 'TP. Hồ Chí Minh'
    UNION ALL SELECT 'SWS02179', 'en', 'Team member',
           'Think before you act. But don''t think so long that you never act.',
           'Software Developer', 'Tiramisu', 'Ho Chi Minh City'
    UNION ALL SELECT 'SWS02179', 'vi', 'Thành viên',
           'Hãy suy nghĩ trước khi làm, nhưng đừng chần chừ đến mức không bắt đầu.',
           'Lập trình viên phần mềm', 'Tiramisu', 'TP. Hồ Chí Minh'
    UNION ALL SELECT 'SWS02372', 'en', 'Team member',
           'Pressure makes diamonds.',
           'Cyber Security', 'Cookies', 'Ho Chi Minh City'
    UNION ALL SELECT 'SWS02372', 'vi', 'Thành viên',
           'Áp lực có thể tạo nên điều quý giá.',
           'An ninh mạng', 'Bánh quy', 'TP. Hồ Chí Minh'
) AS tmt
JOIN team_members AS tm ON tm.student_id = tmt.student_id
ON DUPLICATE KEY UPDATE
    team_role = VALUES(team_role),
    quote_translation = VALUES(quote_translation),
    dream_job = VALUES(dream_job),
    coding_snack = VALUES(coding_snack),
    hometown = VALUES(hometown);

INSERT INTO member_contribution_translations
    (member_id, project_id, locale, contribution_title, contribution_details)
SELECT mc.member_id, mc.project_id, mct.locale, mct.contribution_title, mct.contribution_details
FROM (
    SELECT 'SWS02219' AS student_id, 'en' AS locale, 'Layout and styling' AS contribution_title,
           'Plain layout builder and style designer.' AS contribution_details
    UNION ALL SELECT 'SWS02219', 'vi', 'Bố cục và giao diện',
           'Xây dựng bố cục và thiết kế giao diện.'
    UNION ALL SELECT 'SWS02419', 'en', 'Visual effects and main page',
           'Visual effects and Main Page designer.'
    UNION ALL SELECT 'SWS02419', 'vi', 'Hiệu ứng hình ảnh và trang chủ',
           'Hiệu ứng hình ảnh và thiết kế trang chủ.'
    UNION ALL SELECT 'SWS02179', 'en', 'Application page',
           'Apply page designer.'
    UNION ALL SELECT 'SWS02179', 'vi', 'Trang ứng tuyển',
           'Thiết kế trang ứng tuyển.'
    UNION ALL SELECT 'SWS02372', 'en', 'Additional functions and about page',
           'Additional functions worker and About page designer.'
    UNION ALL SELECT 'SWS02372', 'vi', 'Tính năng bổ sung và trang giới thiệu',
           'Phát triển tính năng bổ sung và thiết kế trang giới thiệu nhóm.'
) AS mct
JOIN team_members AS tm ON tm.student_id = mct.student_id
JOIN projects AS p ON p.project_number = 1
JOIN member_contributions AS mc ON mc.member_id = tm.member_id AND mc.project_id = p.project_id
ON DUPLICATE KEY UPDATE
    contribution_title = VALUES(contribution_title),
    contribution_details = VALUES(contribution_details);
