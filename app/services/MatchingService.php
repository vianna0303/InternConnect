
<?php

class MatchingService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }


    // 1. Retrieve student profile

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


    // 2. Retrieve student skills

    public function getStudentSkills($studentId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT s.skill_name
             FROM student_skills ss
             JOIN skills s
                ON ss.skill_id = s.skill_id
             WHERE ss.student_id = ?
             ORDER BY s.skill_name"
        );

        $stmt->execute([$studentId]);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }


    // 3. Retrieve opportunity skills

    public function getOpportunitySkills($opportunityId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT s.skill_name
             FROM opportunity_skills os
             JOIN skills s
                ON os.skill_id = s.skill_id
             WHERE os.opportunity_id = ?
             ORDER BY s.skill_name"
        );

        $stmt->execute([$opportunityId]);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }


    // 4. Standardise text for comparison

    private function normalise($value)
    {
        $value = trim((string) $value);

        $value = preg_replace(
            '/\s+/u',
            ' ',
            $value
        );

        return mb_strtolower($value);
    }


    // 5. Create a criterion result

    private function result($status, $explanation)
    {
        return [
            'status' => $status,
            'explanation' => $explanation
        ];
    }


    // 6. Programme matching

    public function matchProgramme(
        $studentProgramme,
        $requiredProgramme
    ) {
        $studentProgramme =
            trim((string) $studentProgramme);

        $requiredProgramme =
            trim((string) $requiredProgramme);

        if (
            $studentProgramme === ''
            || $requiredProgramme === ''
        ) {
            return $this->result(
                'Not Assessed',
                'Programme information is incomplete.'
            );
        }

        if (
            $this->normalise($studentProgramme)
            ===
            $this->normalise($requiredProgramme)
        ) {
            return $this->result(
                'Met',
                'Your programme (' .
                $studentProgramme .
                ') meets the required programme (' .
                $requiredProgramme . ').'
            );
        }

        return $this->result(
            'Not Met',
            'Your programme is ' .
            $studentProgramme .
            ', while this opportunity requires ' .
            $requiredProgramme . '.'
        );
    }


    // 7. Skills matching

    public function matchSkills(
        array $studentSkills,
        array $requiredSkills
    ) {
        if (empty($requiredSkills)) {

            return $this->result(
                'Not Assessed',
                'The organisation has not specified any required skills.'
            );
        }

        if (empty($studentSkills)) {

            return $this->result(
                'Not Assessed',
                'You have not added any skills to your student profile.'
            );
        }

        $normalisedStudentSkills = array_map(
            fn($skill) => $this->normalise($skill),
            $studentSkills
        );

        $matchedSkills = [];
        $missingSkills = [];

        foreach ($requiredSkills as $skill) {

            if (in_array(
                $this->normalise($skill),
                $normalisedStudentSkills,
                true
            )) {

                $matchedSkills[] = $skill;

            } else {

                $missingSkills[] = $skill;
            }
        }

        if (empty($missingSkills)) {

            return $this->result(
                'Met',
                'You possess all required skills: ' .
                implode(', ', $matchedSkills) . '.'
            );
        }

        $explanation = '';

        if (!empty($matchedSkills)) {

            $explanation =
                'Matching skills: ' .
                implode(', ', $matchedSkills) .
                '. ';
        }

        $explanation .=
            'Required skills missing from your profile: ' .
            implode(', ', $missingSkills) . '.';

        return $this->result(
            'Not Met',
            $explanation
        );
    }


    // 8. Validate database dates

    private function validDate($value)
    {
        if (!$value) {

            return null;
        }

        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            (string) $value
        );

        if (
            $date === false
            || $date->format('Y-m-d') !== $value
        ) {
            return null;
        }

        return $date;
    }


    // 9. Availability matching

    public function matchAvailability(
        $studentFrom,
        $studentTo,
        $opportunityFrom,
        $opportunityTo
    ) {
        $availableFrom =
            $this->validDate($studentFrom);

        $availableTo =
            $this->validDate($studentTo);

        $startDate =
            $this->validDate($opportunityFrom);

        $endDate =
            $this->validDate($opportunityTo);

        if (
            !$availableFrom
            || !$availableTo
            || !$startDate
            || !$endDate
        ) {
            return $this->result(
                'Not Assessed',
                'Availability or attachment date information is incomplete.'
            );
        }

        // Student availability is month-based.

        $availableFrom = $availableFrom->modify(
            'first day of this month'
        );

        $availableTo = $availableTo->modify(
            'last day of this month'
        );

        if (
            $availableFrom > $availableTo
            || $startDate > $endDate
        ) {
            return $this->result(
                'Not Assessed',
                'The recorded date range is invalid.'
            );
        }

        if (
            $availableFrom <= $startDate
            && $availableTo >= $endDate
        ) {
            return $this->result(
                'Met',
                'Your availability from ' .
                $availableFrom->format('M Y') .
                ' to ' .
                $availableTo->format('M Y') .
                ' covers the entire attachment period.'
            );
        }

        return $this->result(
            'Not Met',
            'You are available from ' .
            $availableFrom->format('M Y') .
            ' to ' .
            $availableTo->format('M Y') .
            ', but the attachment runs from ' .
            $startDate->format('d M Y') .
            ' to ' .
            $endDate->format('d M Y') . '.'
        );
    }


    // 10. Location matching

    public function matchLocation(
        $studentLocation,
        $opportunityLocation
    ) {
        $studentLocation =
            trim((string) $studentLocation);

        $opportunityLocation =
            trim((string) $opportunityLocation);

        if (
            $studentLocation === ''
            || $opportunityLocation === ''
        ) {
            return $this->result(
                'Not Assessed',
                'Location information is incomplete.'
            );
        }

        if (
            $this->normalise($studentLocation)
            ===
            $this->normalise($opportunityLocation)
        ) {
            return $this->result(
                'Met',
                'The opportunity is located in your preferred town, ' .
                $studentLocation . '.'
            );
        }

        return $this->result(
            'Not Met',
            'Your preferred location is ' .
            $studentLocation .
            ', while the opportunity is located in ' .
            $opportunityLocation . '.'
        );
    }


    // 11. Determine overall classification

    public function classify(array $criteria)
    {
        $statuses = array_column(
            $criteria,
            'status'
        );

        if (
            count($statuses) === 4
            && count(array_unique($statuses)) === 1
            && $statuses[0] === 'Met'
        ) {
            return 'Full Match';
        }

        if (in_array('Met', $statuses, true)) {

            return 'Partial Match';
        }

        return 'No Confirmed Match';
    }


    // 12. Evaluate one opportunity

    public function evaluate(
        array $student,
        array $studentSkills,
        array $opportunity,
        array $requiredSkills
    ) {
        $criteria = [

            'Programme' => $this->matchProgramme(
                $student['programme'] ?? '',
                $opportunity['required_programme'] ?? ''
            ),

            'Skills' => $this->matchSkills(
                $studentSkills,
                $requiredSkills
            ),

            'Availability' => $this->matchAvailability(
                $student['available_from'] ?? null,
                $student['available_to'] ?? null,
                $opportunity['start_date'] ?? null,
                $opportunity['end_date'] ?? null
            ),

            'Location' => $this->matchLocation(
                $student['location'] ?? '',
                $opportunity['location'] ?? ''
            )
        ];

        return [
            'classification' => $this->classify(
                $criteria
            ),

            'criteria' => $criteria
        ];
    }


    // 13. Evaluate multiple opportunities

    public function matchAll(
        $userId,
        array $opportunities
    ) {
        $student = $this->getStudent($userId);

        if (!$student) {

            return [];
        }

        $studentSkills = $this->getStudentSkills(
            $student['student_id']
        );

        $matches = [];

        foreach ($opportunities as $opportunity) {

            $requiredSkills =
                $this->getOpportunitySkills(
                    $opportunity['opportunity_id']
                );

            $opportunity['skills'] = $requiredSkills;

            $opportunity['match'] = $this->evaluate(
                $student,
                $studentSkills,
                $opportunity,
                $requiredSkills
            );

            $matches[] = $opportunity;
        }

        // Group by classification, not a numerical score.

        $groups = [
            'Full Match' => [],
            'Partial Match' => [],
            'No Confirmed Match' => []
        ];

        foreach ($matches as $match) {

            $classification =
                $match['match']['classification'];

            $groups[$classification][] = $match;
        }

        return array_merge(
            $groups['Full Match'],
            $groups['Partial Match'],
            $groups['No Confirmed Match']
        );
    }


    // 14. Evaluate one opportunity for a student

    public function matchOne(
        $userId,
        array $opportunity
    ) {
        $student = $this->getStudent($userId);

        if (!$student) {

            $student = [];
            $studentSkills = [];

        } else {

            $studentSkills =
                $this->getStudentSkills(
                    $student['student_id']
                );
        }

        $requiredSkills =
            $this->getOpportunitySkills(
                $opportunity['opportunity_id']
            );

        return $this->evaluate(
            $student,
            $studentSkills,
            $opportunity,
            $requiredSkills
        );
    }
}
