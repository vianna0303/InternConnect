
<?php

class MatchingController
{
    private MatchingService $matchingService;

    private Opportunity $opportunityModel;


    public function __construct(
        MatchingService $matchingService,
        Opportunity $opportunityModel
    ) {
        $this->matchingService = $matchingService;

        $this->opportunityModel = $opportunityModel;
    }


    // Display personalised student matches

    public function index()
    {
        requireRole('student');

        $userId = $_SESSION['user_id'];

        $student = $this->matchingService
            ->getStudent($userId);


        // Only retrieve available published opportunities.

        $opportunities = $this->opportunityModel
            ->searchPublished();


        // Evaluate opportunities.

        $matches = $this->matchingService
            ->matchAll(
                $userId,
                $opportunities
            );


        // Prepare classification totals.

        $counts = [
            'Full Match' => 0,
            'Partial Match' => 0,
            'No Confirmed Match' => 0
        ];

        foreach ($matches as $item) {

            $classification =
                $item['match']['classification'];

            $counts[$classification]++;
        }


        // Check whether matching information is complete.

        $missingFields = [];

        if (empty($student['programme'])) {

            $missingFields[] = 'programme';
        }

        if (empty($student['location'])) {

            $missingFields[] = 'preferred location';
        }

        if (
            empty($student['available_from'])
            || empty($student['available_to'])
        ) {
            $missingFields[] = 'availability';
        }

        $studentSkills = $student
            ? $this->matchingService->getStudentSkills(
                $student['student_id']
            )
            : [];

        if (empty($studentSkills)) {

            $missingFields[] = 'skills';
        }


        // Retrieve selected match filter.

        $filter = $_GET['match'] ?? 'all';

        $allowedFilters = [
            'all',
            'Full Match',
            'Partial Match',
            'No Confirmed Match'
        ];

        if (
            !is_string($filter)
            || !in_array(
                $filter,
                $allowedFilters,
                true
            )
        ) {
            $filter = 'all';
        }


        // Filter results without changing totals.

        if ($filter !== 'all') {

            $matches = array_values(
                array_filter(
                    $matches,
                    fn($item) =>
                        $item['match']['classification']
                        === $filter
                )
            );
        }


        // Load the student matching page.

        require __DIR__
            . '/../../views/student/matches.php';
    }
}
