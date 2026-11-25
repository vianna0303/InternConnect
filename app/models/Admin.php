
<?php

class Admin
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getUsers(
        string $search = '',
        string $role = '',
        string $status = ''
    ): array {
        $sql = "
            SELECT user_id, full_name, email,
                   role, is_active, created_at
            FROM users
            WHERE 1 = 1
        ";

        $params = [];

        if ($search !== '') {
            $sql .= "
                AND (
                    full_name LIKE :search_name
                    OR email LIKE :search_email
                )
            ";

            $params['search_name'] = '%' . $search . '%';
            $params['search_email'] = '%' . $search . '%';
        }

        if (in_array(
            $role,
            ['student', 'organisation', 'cds', 'admin'],
            true
        )) {
            $sql .= " AND role = :role";
            $params['role'] = $role;
        }

        if ($status === 'active') {
            $sql .= " AND is_active = 1";
        } elseif ($status === 'inactive') {
            $sql .= " AND is_active = 0";
        }

        $sql .= " ORDER BY created_at DESC, user_id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function getStatistics(): array
    {
        $stmt = $this->pdo->query("
            SELECT
                COUNT(*) AS total_users,

                COALESCE(SUM(
                    CASE WHEN is_active = 1
                    THEN 1 ELSE 0 END
                ), 0) AS active_users,

                COALESCE(SUM(
                    CASE WHEN is_active = 0
                    THEN 1 ELSE 0 END
                ), 0) AS inactive_users,

                COALESCE(SUM(
                    CASE WHEN role = 'student'
                    THEN 1 ELSE 0 END
                ), 0) AS students,

                COALESCE(SUM(
                    CASE WHEN role = 'organisation'
                    THEN 1 ELSE 0 END
                ), 0) AS organisations,

                COALESCE(SUM(
                    CASE WHEN role = 'cds'
                    THEN 1 ELSE 0 END
                ), 0) AS cds_officers,

                COALESCE(SUM(
                    CASE WHEN role = 'admin'
                    THEN 1 ELSE 0 END
                ), 0) AS administrators

            FROM users
        ");

        return $stmt->fetch();
    }

    public function findUser(int $userId): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT user_id, full_name, email,
                   role, is_active, created_at
            FROM users
            WHERE user_id = ?
        ");

        $stmt->execute([$userId]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*)
            FROM users
            WHERE email = ?
        ");

        $stmt->execute([$email]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function createCdsAccount(
        string $name,
        string $email,
        string $password
    ): int {
        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = $this->pdo->prepare("
            INSERT INTO users (
                full_name,
                email,
                password,
                role,
                is_active
            )
            VALUES (?, ?, ?, 'cds', 1)
        ");

        $stmt->execute([
            $name,
            $email,
            $hashedPassword
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function setAccountStatus(
        int $userId,
        bool $active,
        int $administratorId
    ): bool {
        if ($userId === $administratorId) {
            return false;
        }

        $stmt = $this->pdo->prepare("
            UPDATE users
            SET is_active = ?
            WHERE user_id = ?
            AND user_id != ?
            AND role != 'admin'
        ");

        $stmt->execute([
            $active ? 1 : 0,
            $userId,
            $administratorId
        ]);

        return $stmt->rowCount() > 0;
    }
}
