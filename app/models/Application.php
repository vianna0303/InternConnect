
<?php

class Application
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getStudent($userId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT *
             FROM students
             WHERE user_id = ?"
        );

        $stmt->execute([$userId]);

        return $stmt->fetch();
    }

    public function getAvailableOpportunity($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT o.*, h.organisation_name
             FROM opportunities o
             JOIN host_organisations h
                ON o.organisation_id = h.organisation_id
             JOIN users u
                ON h.user_id = u.user_id
             WHERE o.opportunity_id = ?
               AND o.status = 'Published'
               AND h.verification_status = 'Verified'
               AND u.is_active = 1
               AND o.application_deadline >= CURDATE()"
        );

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function existingApplication(
        $studentId,
        $opportunityId
    ) {
        $stmt = $this->pdo->prepare(
            "SELECT *
             FROM applications
             WHERE student_id = ?
               AND opportunity_id = ?"
        );

        $stmt->execute([
            $studentId,
            $opportunityId
        ]);

        return $stmt->fetch();
    }

    public function submit(
        $userId,
        $opportunityId,
        $message
    ) {
        try {

            $stmt = $this->pdo->prepare(
                "INSERT INTO applications (
                    student_id,
                    opportunity_id,
                    application_message,
                    status
                )
                SELECT
                    s.student_id,
                    o.opportunity_id,
                    ?,
                    'Submitted'
                FROM students s
                JOIN users su
                    ON s.user_id = su.user_id
                JOIN opportunities o
                    ON o.opportunity_id = ?
                JOIN host_organisations h
                    ON o.organisation_id = h.organisation_id
                JOIN users hu
                    ON h.user_id = hu.user_id
                WHERE s.user_id = ?
                  AND su.role = 'student'
                  AND su.is_active = 1
                  AND o.status = 'Published'
                  AND h.verification_status = 'Verified'
                  AND hu.is_active = 1
                  AND o.application_deadline >= CURDATE()"
            );

            $stmt->execute([
                $message,
                $opportunityId,
                $userId
            ]);

            if ($stmt->rowCount() !== 1) {

                return 'This opportunity is no longer available.';
            }

            return null;

        } catch (PDOException $exception) {

            // MariaDB duplicate key error.

            if (
                (int) ($exception->errorInfo[1] ?? 0)
                === 1062
            ) {
                return 'You have already applied for this opportunity.';
            }

            throw $exception;
        }
    }

    public function studentApplications($userId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                a.*,
                o.title,
                o.location,
                o.start_date,
                o.end_date,
                h.organisation_name
             FROM applications a
             JOIN students s
                ON a.student_id = s.student_id
             JOIN opportunities o
                ON a.opportunity_id = o.opportunity_id
             JOIN host_organisations h
                ON o.organisation_id = h.organisation_id
             WHERE s.user_id = ?
             ORDER BY a.submitted_at DESC,
                      a.application_id DESC"
        );

        $stmt->execute([$userId]);

        return $stmt->fetchAll();
    }

    public function organisationApplications($userId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                a.*,
                o.title,
                u.full_name,
                s.programme,
                s.registration_number
             FROM applications a
             JOIN opportunities o
                ON a.opportunity_id = o.opportunity_id
             JOIN host_organisations h
                ON o.organisation_id = h.organisation_id
             JOIN students s
                ON a.student_id = s.student_id
             JOIN users u
                ON s.user_id = u.user_id
             WHERE h.user_id = ?
             ORDER BY a.submitted_at DESC,
                      a.application_id DESC"
        );

        $stmt->execute([$userId]);

        return $stmt->fetchAll();
    }

    public function findOwnedApplication(
        $applicationId,
        $organisationUserId
    ) {
        $stmt = $this->pdo->prepare(
            "SELECT
                a.*,
                o.title,
                u.full_name,
                u.email,
                s.registration_number,
                s.programme,
                s.location,
                s.available_from,
                s.available_to
             FROM applications a
             JOIN opportunities o
                ON a.opportunity_id = o.opportunity_id
             JOIN host_organisations h
                ON o.organisation_id = h.organisation_id
             JOIN students s
                ON a.student_id = s.student_id
             JOIN users u
                ON s.user_id = u.user_id
             WHERE a.application_id = ?
               AND h.user_id = ?"
        );

        $stmt->execute([
            $applicationId,
            $organisationUserId
        ]);

        return $stmt->fetch();
    }

    public function applicantSkills($studentId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT sk.skill_name
             FROM student_skills ss
             JOIN skills sk
                ON ss.skill_id = sk.skill_id
             WHERE ss.student_id = ?
             ORDER BY sk.skill_name"
        );

        $stmt->execute([$studentId]);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function updateStatus(
        $applicationId,
        $organisationUserId,
        $newStatus
    ) {
        $application = $this->findOwnedApplication(
            $applicationId,
            $organisationUserId
        );

        if (!$application) {

            return 'Application not found.';
        }

        $allowed = [

            'Submitted' => ['Under Review'],

            'Under Review' => [
                'Accepted',
                'Rejected'
            ],

            'Accepted' => [],

            'Rejected' => []
        ];

        $currentStatus = $application['status'];

        if (!in_array(
            $newStatus,
            $allowed[$currentStatus] ?? [],
            true
        )) {
            return 'This status change is not permitted.';
        }

        $stmt = $this->pdo->prepare(
            "UPDATE applications a
             JOIN opportunities o
                ON a.opportunity_id = o.opportunity_id
             JOIN host_organisations h
                ON o.organisation_id = h.organisation_id
             SET a.status = ?,
                 a.updated_at = CURRENT_TIMESTAMP
             WHERE a.application_id = ?
               AND h.user_id = ?
               AND a.status = ?"
        );

        $stmt->execute([
            $newStatus,
            $applicationId,
            $organisationUserId,
            $currentStatus
        ]);

        if ($stmt->rowCount() !== 1) {

            return 'The application has changed. Please refresh and try again.';
        }

        return null;
    }

    public function allApplications()
    {
        return $this->pdo->query(
            "SELECT
                a.application_id,
                a.status,
                a.submitted_at,
                a.updated_at,
                u.full_name,
                s.programme,
                o.title,
                h.organisation_name
             FROM applications a
             JOIN students s
                ON a.student_id = s.student_id
             JOIN users u
                ON s.user_id = u.user_id
             JOIN opportunities o
                ON a.opportunity_id = o.opportunity_id
             JOIN host_organisations h
                ON o.organisation_id = h.organisation_id
             ORDER BY a.submitted_at DESC,
                      a.application_id DESC"
        )->fetchAll();
    }

    public function acceptedStudentsCount()
    {
        return (int) $this->pdo->query(
            "SELECT COUNT(DISTINCT student_id)
             FROM applications
             WHERE status = 'Accepted'"
        )->fetchColumn();
    }

    public function organisationSummary()
    {
        return $this->pdo->query(
            "SELECT
                h.organisation_id,
                h.organisation_name,
                COUNT(a.application_id) AS total,
                SUM(
                    CASE WHEN a.status = 'Submitted'
                    THEN 1 ELSE 0 END
                ) AS submitted,
                SUM(
                    CASE WHEN a.status = 'Under Review'
                    THEN 1 ELSE 0 END
                ) AS under_review,
                SUM(
                    CASE WHEN a.status = 'Accepted'
                    THEN 1 ELSE 0 END
                ) AS accepted,
                SUM(
                    CASE WHEN a.status = 'Rejected'
                    THEN 1 ELSE 0 END
                ) AS rejected
             FROM host_organisations h
             LEFT JOIN opportunities o
                ON h.organisation_id = o.organisation_id
             LEFT JOIN applications a
                ON o.opportunity_id = a.opportunity_id
             GROUP BY h.organisation_id,
                      h.organisation_name
             ORDER BY h.organisation_name"
        )->fetchAll();
    }
}
