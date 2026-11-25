
<?php

class Verification
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Retrieve organisations for CDS review
    public function getOrganisations()
    {
        $stmt = $this->pdo->query(
            "SELECT h.*, u.email, u.is_active
             FROM host_organisations h
             JOIN users u ON h.user_id = u.user_id
             WHERE h.verification_status != 'Draft'
             ORDER BY
                CASE
                    WHEN h.verification_status =
                        'Pending Verification' THEN 0
                    ELSE 1
                END,
                h.organisation_id DESC"
        );

        return $stmt->fetchAll();
    }

    // Approve or reject an organisation
    public function reviewOrganisation($id, $decision)
    {
        $statuses = [
            'approve' => 'Verified',
            'reject' => 'Rejected'
        ];

        if (!isset($statuses[$decision])) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            "UPDATE host_organisations h
             JOIN users u ON h.user_id = u.user_id
             SET h.verification_status = ?
             WHERE h.organisation_id = ?
             AND h.verification_status =
                 'Pending Verification'
             AND u.is_active = 1"
        );

        $stmt->execute([
            $statuses[$decision],
            $id
        ]);

        return $stmt->rowCount() > 0;
    }

    // Retrieve opportunities for CDS review
    public function getOpportunities()
    {
        $stmt = $this->pdo->query(
            "SELECT o.*, h.organisation_name,
                    h.verification_status,
                    u.is_active
             FROM opportunities o
             JOIN host_organisations h
                ON o.organisation_id = h.organisation_id
             JOIN users u
                ON h.user_id = u.user_id
             WHERE o.status != 'Draft'
             ORDER BY
                CASE
                    WHEN o.status =
                        'Pending Verification' THEN 0
                    WHEN o.status = 'Approved' THEN 1
                    ELSE 2
                END,
                o.created_at DESC"
        );

        return $stmt->fetchAll();
    }

    // Verify, reject or publish an opportunity
    public function reviewOpportunity($id, $decision)
    {
        $transitions = [
            'approve' => [
                'Pending Verification',
                'Approved'
            ],

            'reject' => [
                'Pending Verification',
                'Rejected'
            ],

            'publish' => [
                'Approved',
                'Published'
            ]
        ];

        if (!isset($transitions[$decision])) {
            return false;
        }

        [$oldStatus, $newStatus] =
            $transitions[$decision];

        $stmt = $this->pdo->prepare(
            "UPDATE opportunities o
             JOIN host_organisations h
                ON o.organisation_id = h.organisation_id
             JOIN users u
                ON h.user_id = u.user_id
             SET o.status = ?
             WHERE o.opportunity_id = ?
             AND o.status = ?
             AND h.verification_status = 'Verified'
             AND u.is_active = 1
             AND (
                ? = 'Rejected'
                OR o.application_deadline >= CURDATE()
             )"
        );

        $stmt->execute([
            $newStatus,
            $id,
            $oldStatus,
            $newStatus
        ]);

        return $stmt->rowCount() > 0;
    }
}
