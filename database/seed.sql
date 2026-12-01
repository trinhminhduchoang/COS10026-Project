USE edutechies;

INSERT INTO skills (skill_code, display_name) VALUES
    ('web-development', 'Web Development'),
    ('accessible-design', 'Accessible Design'),
    ('learning-design', 'Learning Design'),
    ('user-research', 'User Research'),
    ('content-writing', 'Content writing'),
    ('project-management', 'Project Management')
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
     'Marketing and Product Director', 'Da Nang · remote-friendly')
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
    ('ED412', 'en', 3, 'Work with teams across product and design to keep content consistent and user-focused.')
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
    ('ED412', 'en', 'preferable', 3, 'Interest in inclusive and learner-centred communication.')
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
