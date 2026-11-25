
<?php

class Student
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Retrieve a student's profile
    public function findByUserId($userId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT s.*, u.full_name, u.email
             FROM students s
             JOIN users u ON s.user_id = u.user_id
             WHERE s.user_id = ?"
        );

        $stmt->execute([$userId]);

        return $stmt->fetch();
    }

    // Retrieve all available skills
    public function getAllSkills()
    {
        $stmt = $this->pdo->query(
            "SELECT skill_id, skill_name
             FROM skills
             ORDER BY skill_name"
        );

        return $stmt->fetchAll();
    }

    // Retrieve skills selected by a student
    public function getStudentSkills($studentId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT skill_id
             FROM student_skills
             WHERE student_id = ?"
        );

        $stmt->execute([$studentId]);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Check whether a registration number is already used
    public function registrationNumberExists(
        $registrationNumber,
        $studentId
    ) {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM students
             WHERE registration_number = ?
             AND student_id != ?"
        );

        $stmt->execute([
            $registrationNumber,
            $studentId
        ]);

        return $stmt->fetchColumn() > 0;
    }

    // Update the student's profile and skills
    public function updateProfile(
        $userId,
        $studentId,
        $data,
        $skillIds
    ) {
        $this->pdo->beginTransaction();

        try {

            // Update the student's name
            $stmt = $this->pdo->prepare(
                "UPDATE users
                 SET full_name = ?
                 WHERE user_id = ?
                 AND role = 'student'"
            );

            $stmt->execute([
                $data['full_name'],
                $userId
            ]);

            // Update academic and availability details
            $stmt = $this->pdo->prepare(
                "UPDATE students
                 SET registration_number = ?,
                     programme = ?,
                     location = ?,
                     available_from = ?,
                     available_to = ?
                 WHERE student_id = ?
                 AND user_id = ?"
            );

            $stmt->execute([
                $data['registration_number'],
                $data['programme'],
                $data['location'],
                $data['available_from'],
                $data['available_to'],
                $studentId,
                $userId
            ]);

            // Remove previously selected skills
            $stmt = $this->pdo->prepare(
                "DELETE FROM student_skills
                 WHERE student_id = ?"
            );

            $stmt->execute([$studentId]);

            // Save the newly selected skills
            $stmt = $this->pdo->prepare(
                "INSERT INTO student_skills
                 (student_id, skill_id)
                 VALUES (?, ?)"
            );

            foreach ($skillIds as $skillId) {

                $stmt->execute([
                    $studentId,
                    $skillId
                ]);
            }

            $this->pdo->commit();

        } catch (Throwable $e) {

            $this->pdo->rollBack();

            throw $e;
        }
    }
}
