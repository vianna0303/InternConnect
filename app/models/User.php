
<?php

class User
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByEmail($email)
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);

        return $stmt->fetch();
    }

    public function findById($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM users WHERE user_id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function register($name, $email, $password, $role)
    {
        $this->pdo->beginTransaction();

        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO users
                (full_name, email, password, role)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $name,
                $email,
                password_hash($password, PASSWORD_DEFAULT),
                $role
            ]);

            $id = $this->pdo->lastInsertId();

            if ($role === 'student') {
                $stmt = $this->pdo->prepare(
                    "INSERT INTO students (user_id)
                    VALUES (?)"
                );
                $stmt->execute([$id]);
            }

            if ($role === 'organisation') {
                $stmt = $this->pdo->prepare(
                    "INSERT INTO host_organisations
                    (user_id, organisation_name)
                    VALUES (?, ?)"
                );
                $stmt->execute([$id, $name]);
            }

            $this->pdo->commit();

            return $id;

        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
