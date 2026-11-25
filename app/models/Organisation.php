
<?php

class Organisation
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Retrieve the organisation's profile
    public function findByUserId($userId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT h.*, u.email
             FROM host_organisations h
             JOIN users u ON h.user_id = u.user_id
             WHERE h.user_id = ?"
        );

        $stmt->execute([$userId]);

        return $stmt->fetch();
    }

    // Save organisation information
    public function updateProfile(
        $userId,
        $data,
        $submit = false
    ) {
        $this->pdo->beginTransaction();

        try {

            // Lock the profile during the update
            $stmt = $this->pdo->prepare(
                "SELECT verification_status
                 FROM host_organisations
                 WHERE user_id = ?
                 FOR UPDATE"
            );

            $stmt->execute([$userId]);

            $status = $stmt->fetchColumn();

            // Only draft and rejected profiles are editable
            if (!in_array(
                $status,
                ['Draft', 'Rejected'],
                true
            )) {
                $this->pdo->rollBack();

                return false;
            }

            $newStatus = $submit
                ? 'Pending Verification'
                : 'Draft';

            // Update the organisation profile
            $stmt = $this->pdo->prepare(
                "UPDATE host_organisations
                 SET organisation_name = ?,
                     industry = ?,
                     location = ?,
                     phone = ?,
                     website = ?,
                     description = ?,
                     verification_status = ?
                 WHERE user_id = ?"
            );

            $stmt->execute([
                $data['organisation_name'],
                $data['industry'],
                $data['location'],
                $data['phone'],
                $data['website'],
                $data['description'],
                $newStatus,
                $userId
            ]);

            // Keep the account name consistent
            $stmt = $this->pdo->prepare(
                "UPDATE users
                 SET full_name = ?
                 WHERE user_id = ?
                 AND role = 'organisation'"
            );

            $stmt->execute([
                $data['organisation_name'],
                $userId
            ]);

            $this->pdo->commit();

            return true;

        } catch (Throwable $e) {

            $this->pdo->rollBack();

            throw $e;
        }
    }
}
