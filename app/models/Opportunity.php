
<?php

class Opportunity
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Retrieve an organisation using its account ID
    public function getOrganisation($userId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT h.*, u.is_active
             FROM host_organisations h
             JOIN users u ON h.user_id = u.user_id
             WHERE h.user_id = ?"
        );

        $stmt->execute([$userId]);

        return $stmt->fetch();
    }

    // Retrieve all skills
    public function getAllSkills()
    {
        return $this->pdo->query(
            "SELECT skill_id, skill_name
             FROM skills
             ORDER BY skill_name"
        )->fetchAll();
    }

    // Retrieve skill identifiers for an opportunity
    public function getSkillIds($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT skill_id
             FROM opportunity_skills
             WHERE opportunity_id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Retrieve skill names for display
    public function getSkillNames($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT s.skill_name
             FROM opportunity_skills os
             JOIN skills s
                ON os.skill_id = s.skill_id
             WHERE os.opportunity_id = ?
             ORDER BY s.skill_name"
        );

        $stmt->execute([$id]);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Retrieve opportunities belonging to an organisation
    public function getByOrganisation($organisationId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT *
             FROM opportunities
             WHERE organisation_id = ?
             ORDER BY created_at DESC"
        );

        $stmt->execute([$organisationId]);

        return $stmt->fetchAll();
    }

    // Retrieve an individual organisation opportunity
    public function findOwned($id, $organisationId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT *
             FROM opportunities
             WHERE opportunity_id = ?
             AND organisation_id = ?"
        );

        $stmt->execute([
            $id,
            $organisationId
        ]);

        return $stmt->fetch();
    }

    // Create or update an opportunity
    public function save(
        $organisationId,
        $id,
        $data,
        $skillIds,
        $submit
    ) {
        $this->pdo->beginTransaction();

        try {

            // Confirm organisation verification
            $stmt = $this->pdo->prepare(
                "SELECT h.verification_status, u.is_active
                 FROM host_organisations h
                 JOIN users u ON h.user_id = u.user_id
                 WHERE h.organisation_id = ?
                 FOR UPDATE"
            );

            $stmt->execute([$organisationId]);

            $organisation = $stmt->fetch();

            if (
                !$organisation
                || !$organisation['is_active']
                || $organisation['verification_status']
                    !== 'Verified'
            ) {
                $this->pdo->rollBack();

                return false;
            }

            $status = $submit
                ? 'Pending Verification'
                : 'Draft';

            $values = [
                $data['title'],
                $data['description'],
                $data['required_programme'],
                $data['location'],
                $data['start_date'],
                $data['end_date'],
                $data['application_deadline'],
                $status
            ];

            if ($id === null) {

                // Create new opportunity
                $stmt = $this->pdo->prepare(
                    "INSERT INTO opportunities (
                        title,
                        description,
                        required_programme,
                        location,
                        start_date,
                        end_date,
                        application_deadline,
                        status,
                        organisation_id
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );

                $stmt->execute(
                    array_merge(
                        $values,
                        [$organisationId]
                    )
                );

                $id = (int) $this->pdo->lastInsertId();

            } else {

                // Check ownership and editable status
                $stmt = $this->pdo->prepare(
                    "SELECT status
                     FROM opportunities
                     WHERE opportunity_id = ?
                     AND organisation_id = ?
                     FOR UPDATE"
                );

                $stmt->execute([
                    $id,
                    $organisationId
                ]);

                $oldStatus = $stmt->fetchColumn();

                if (!in_array(
                    $oldStatus,
                    ['Draft', 'Rejected'],
                    true
                )) {
                    $this->pdo->rollBack();

                    return false;
                }

                // Update existing opportunity
                $stmt = $this->pdo->prepare(
                    "UPDATE opportunities
                     SET title = ?,
                         description = ?,
                         required_programme = ?,
                         location = ?,
                         start_date = ?,
                         end_date = ?,
                         application_deadline = ?,
                         status = ?
                     WHERE opportunity_id = ?
                     AND organisation_id = ?"
                );

                $stmt->execute(
                    array_merge(
                        $values,
                        [$id, $organisationId]
                    )
                );
            }

            // Replace previous skill requirements
            $stmt = $this->pdo->prepare(
                "DELETE FROM opportunity_skills
                 WHERE opportunity_id = ?"
            );

            $stmt->execute([$id]);

            $stmt = $this->pdo->prepare(
                "INSERT INTO opportunity_skills
                 (opportunity_id, skill_id)
                 VALUES (?, ?)"
            );

            foreach ($skillIds as $skillId) {

                $stmt->execute([
                    $id,
                    $skillId
                ]);
            }

            $this->pdo->commit();

            return $id;

        } catch (Throwable $e) {

            $this->pdo->rollBack();

            throw $e;
        }
    }

    // Base conditions for student-visible opportunities
    private function publicConditions()
    {
        return "o.status = 'Published'
                AND h.verification_status = 'Verified'
                AND u.is_active = 1
                AND o.application_deadline >= CURDATE()";
    }

    // Search and filter published opportunities
    public function searchPublished(
        $search = '',
        $programme = '',
        $location = ''
    ) {
        $sql = "SELECT o.*, h.organisation_name
                FROM opportunities o
                JOIN host_organisations h
                    ON o.organisation_id = h.organisation_id
                JOIN users u
                    ON h.user_id = u.user_id
                WHERE " . $this->publicConditions();

        $params = [];

        if ($search !== '') {

            $sql .= " AND (
                o.title LIKE ?
                OR o.description LIKE ?
                OR h.organisation_name LIKE ?
            )";

            $term = '%' . $search . '%';

            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        if ($programme !== '') {

            $sql .= " AND o.required_programme = ?";

            $params[] = $programme;
        }

        if ($location !== '') {

            $sql .= " AND o.location = ?";

            $params[] = $location;
        }

        $sql .= " ORDER BY o.created_at DESC";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // Retrieve available programme and location filters
    public function getFilters()
    {
        $opportunities = $this->searchPublished();

        $programmes = array_values(
            array_unique(
                array_column(
                    $opportunities,
                    'required_programme'
                )
            )
        );

        $locations = array_values(
            array_unique(
                array_column(
                    $opportunities,
                    'location'
                )
            )
        );

        sort($programmes);
        sort($locations);

        return [
            'programmes' => $programmes,
            'locations' => $locations
        ];
    }

    // Retrieve one publicly available opportunity
    public function findPublished($id)
    {
        $sql = "SELECT o.*, h.organisation_name,
                       h.industry
                FROM opportunities o
                JOIN host_organisations h
                    ON o.organisation_id = h.organisation_id
                JOIN users u
                    ON h.user_id = u.user_id
                WHERE o.opportunity_id = ?
                AND " . $this->publicConditions();

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([$id]);

        return $stmt->fetch();
    }
}
