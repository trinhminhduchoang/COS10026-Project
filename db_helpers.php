<?php

/**
 * Fetch team members with localized role, quote translation, and fun facts,
 * along with each member's project contributions ordered by project number.
 *
 * @return array<int, array<string, mixed>>
 */
function fetchTeamMembers(mysqli $conn, string $locale): array
{
    $sql = "SELECT tm.member_id,
                   tm.full_name,
                   tm.student_id,
                   tm.team_role AS base_team_role,
                   COALESCE(tmt.team_role, tm.team_role) AS team_role,
                   tm.photo_path,
                   tm.quote_text,
                   tm.quote_language,
                   COALESCE(tmt.quote_translation, tm.quote_translation) AS quote_translation,
                   COALESCE(tmt.dream_job, tm.dream_job) AS dream_job,
                   COALESCE(tmt.coding_snack, tm.coding_snack) AS coding_snack,
                   COALESCE(tmt.hometown, tm.hometown) AS hometown
            FROM team_members tm
            LEFT JOIN team_member_translations tmt
                ON tm.member_id = tmt.member_id AND tmt.locale = ?
            ORDER BY tm.member_id ASC";

    $members = [];
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("s", $locale);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $row['contributions'] = [];
            $members[(int)$row['member_id']] = $row;
        }
        $stmt->close();
    }

    if (empty($members)) {
        return [];
    }

    $contribSql = "SELECT mc.member_id,
                          p.project_number,
                          p.project_name,
                          COALESCE(mct.contribution_title, mc.contribution_title) AS contribution_title,
                          COALESCE(mct.contribution_details, mc.contribution_details) AS contribution_details
                   FROM member_contributions mc
                   JOIN projects p ON mc.project_id = p.project_id
                   LEFT JOIN member_contribution_translations mct
                       ON mc.member_id = mct.member_id
                      AND mc.project_id = mct.project_id
                      AND mct.locale = ?
                   ORDER BY p.project_number ASC";

    $contribStmt = $conn->prepare($contribSql);
    if ($contribStmt) {
        $contribStmt->bind_param("s", $locale);
        $contribStmt->execute();
        $contribRes = $contribStmt->get_result();
        while ($cRow = $contribRes->fetch_assoc()) {
            $memberId = (int)$cRow['member_id'];
            if (isset($members[$memberId])) {
                $members[$memberId]['contributions'][] = $cRow;
            }
        }
        $contribStmt->close();
    }

    return array_values($members);
}

/**
 * Fetch available skills with localized display names, falling back to skills.display_name.
 *
 * @return array<int, array<string, string>>
 */
function fetchSkills(mysqli $conn, string $locale): array
{
    $sql = "SELECT s.skill_id,
                   s.skill_code,
                   COALESCE(st.display_name, s.display_name) AS display_name
            FROM skills s
            LEFT JOIN skill_translations st
                ON s.skill_id = st.skill_id AND st.locale = ?
            ORDER BY s.skill_id ASC";

    $skills = [];
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("s", $locale);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $skills[] = $row;
        }
        $stmt->close();
    }

    return $skills;
}

/**
 * Fetch active job references and localized titles for application form suggestions.
 *
 * @return array<int, array<string, string>>
 */
function fetchActiveJobReferences(mysqli $conn, string $locale): array
{
    $sql = "SELECT j.job_reference,
                   COALESCE(jt_loc.title, jt_en.title, j.job_reference) AS title
            FROM jobs j
            LEFT JOIN job_translations jt_loc
                ON j.job_reference = jt_loc.job_reference AND jt_loc.locale = ?
            LEFT JOIN job_translations jt_en
                ON j.job_reference = jt_en.job_reference AND jt_en.locale = 'en'
            WHERE j.is_active = 1
            ORDER BY j.job_reference ASC";

    $jobs = [];
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("s", $locale);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $jobs[] = $row;
        }
        $stmt->close();
    }

    return $jobs;
}
