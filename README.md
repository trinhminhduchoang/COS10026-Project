# COS10026-Project

This is the GitHub repository for our team web project.

## Local database setup

1. Import `database/schema.sql` into the local MySQL server. It creates the `edutechies` database and normalized tables.
2. Import `database/seed.sql` into `edutechies` to add the job references, bilingual (English and Vietnamese) job-page content, application skill options, team data, and Project 1 contribution records.
3. Configure the local connection in `settings.php`. The default setup uses MySQL on `localhost`, user `root`, and a blank password.
4. To create the marker account, run `php database/seed_admin.php` from the project root using PHP CLI. It inserts `admin` / `admin` with a password hash and does not overwrite an existing account. Change this password after assessment.

The EOI stores each selected skill in `eoi_skills` rather than as a comma-separated value. Job requirements and responsibilities, and member contributions per project, are also stored as separate related rows to keep repeating values out of the parent tables.

The schema includes Project 2, but the repository does not yet contain the members' Project 2 contribution details. Add those to `member_contributions` once the team has confirmed the descriptions; no contribution details have been invented in the seed data.
