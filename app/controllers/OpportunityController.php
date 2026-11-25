
<?php

class OpportunityController
{
    private Opportunity $model;

    public function __construct(Opportunity $model)
    {
        $this->model = $model;
    }

    // Clean submitted text fields
    private function field($name, $source)
    {
        $value = $source[$name] ?? '';

        return is_string($value)
            ? trim($value)
            : '';
    }

    // Validate dates
    private function validDate($date)
    {
        $parsed = DateTime::createFromFormat(
            '!Y-m-d',
            $date
        );

        return $parsed !== false
            && $parsed->format('Y-m-d') === $date;
    }

    // Retrieve a valid URL identifier
    private function requestedId()
    {
        $id = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if (!$id) {

            http_response_code(404);

            exit('Opportunity not found.');
        }

        return $id;
    }

    // Retrieve the logged-in organisation
    private function organisation()
    {
        requireRole('organisation');

        $organisation = $this->model
            ->getOrganisation(
                $_SESSION['user_id']
            );

        if (!$organisation) {

            http_response_code(404);

            exit('Organisation profile not found.');
        }

        return $organisation;
    }

    // Organisation opportunity listing
    public function organisationList()
    {
        $organisation = $this->organisation();

        $opportunities = $this->model
            ->getByOrganisation(
                $organisation['organisation_id']
            );

        foreach ($opportunities as &$opportunity) {

            $opportunity['skills'] =
                $this->model->getSkillNames(
                    $opportunity['opportunity_id']
                );
        }

        unset($opportunity);

        require __DIR__
            . '/../../views/organisation/opportunities.php';
    }

    // Create or edit an opportunity
    public function form($editing = false)
    {
        $organisation = $this->organisation();

        if (
            $organisation['verification_status']
            !== 'Verified'
        ) {
            http_response_code(403);

            exit('Your organisation must be verified first.');
        }

        $organisationId =
            $organisation['organisation_id'];

        $id = null;

        $opportunity = [
            'title' => '',
            'description' => '',
            'required_programme' => '',
            'location' => $organisation['location'] ?? '',
            'start_date' => '',
            'end_date' => '',
            'application_deadline' => '',
            'status' => 'Draft'
        ];

        $selectedSkills = [];

        if ($editing) {

            $id = $this->requestedId();

            $opportunity = $this->model
                ->findOwned($id, $organisationId);

            if (!$opportunity) {

                http_response_code(404);

                exit('Opportunity not found.');
            }

            if (!in_array(
                $opportunity['status'],
                ['Draft', 'Rejected'],
                true
            )) {
                http_response_code(403);

                exit('This opportunity cannot currently be edited.');
            }

            $selectedSkills = array_map(
                'intval',
                $this->model->getSkillIds($id)
            );
        }

        $allSkills = $this->model->getAllSkills();

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            verifyCsrf();

            $action = $this->field(
                'action',
                $_POST
            );

            $fields = [
                'title',
                'description',
                'required_programme',
                'location',
                'start_date',
                'end_date',
                'application_deadline'
            ];

            $data = [];

            foreach ($fields as $field) {

                $data[$field] = $this->field(
                    $field,
                    $_POST
                );
            }

            $validSkillIds = array_map(
                'intval',
                array_column(
                    $allSkills,
                    'skill_id'
                )
            );

            $rawSkills = $_POST['skills'] ?? [];

            $invalidSkills = !is_array($rawSkills);

            $selectedSkills = [];

            if (is_array($rawSkills)) {

                foreach ($rawSkills as $skill) {

                    if (
                        !is_string($skill)
                        || !ctype_digit($skill)
                        || !in_array(
                            (int) $skill,
                            $validSkillIds,
                            true
                        )
                    ) {
                        $invalidSkills = true;

                        continue;
                    }

                    $selectedSkills[] = (int) $skill;
                }
            }

            $selectedSkills = array_values(
                array_unique($selectedSkills)
            );

            if (!in_array(
                $action,
                ['save', 'submit'],
                true
            )) {

                $error = 'Invalid action.';

            } elseif (in_array('', $data, true)) {

                $error = 'Please complete all required fields.';

            } elseif (
                mb_strlen($data['title']) > 150
                || mb_strlen($data['description']) > 5000
                || mb_strlen($data['required_programme']) > 100
                || mb_strlen($data['location']) > 100
            ) {

                $error = 'One or more fields are too long.';

            } elseif (
                !$this->validDate($data['start_date'])
                || !$this->validDate($data['end_date'])
                || !$this->validDate(
                    $data['application_deadline']
                )
            ) {

                $error = 'Please enter valid dates.';

            } elseif (
                $data['end_date'] < $data['start_date']
            ) {

                $error = 'The attachment end date cannot be before the start date.';

            } elseif (
                $data['application_deadline']
                > $data['start_date']
            ) {

                $error = 'The application deadline cannot be after the attachment start date.';

            } elseif (
                $action === 'submit'
                && $data['application_deadline']
                    < date('Y-m-d')
            ) {

                $error = 'The application deadline has already passed.';

            } elseif ($invalidSkills) {

                $error = 'An invalid skill was selected.';

            } else {

                try {

                    $savedId = $this->model->save(
                        $organisationId,
                        $id,
                        $data,
                        $selectedSkills,
                        $action === 'submit'
                    );

                    if ($savedId !== false) {

                        $_SESSION['success'] =
                            $action === 'submit'
                            ? 'Opportunity submitted for verification.'
                            : 'Opportunity saved as a draft.';

                        redirect('organisation-opportunities');

                    } else {

                        $error = 'This opportunity cannot currently be saved.';
                    }

                } catch (PDOException $e) {

                    error_log($e->getMessage());

                    $error = 'Unable to save the opportunity.';
                }
            }

            $opportunity = array_merge(
                $opportunity,
                $data
            );
        }

        require __DIR__
            . '/../../views/organisation/opportunity-form.php';
    }

    // Student opportunity discovery
    public function studentList()
    {
        requireRole('student');

        $search = mb_substr(
            $this->field('search', $_GET),
            0,
            150
        );

        $programme = mb_substr(
            $this->field('programme', $_GET),
            0,
            100
        );

        $location = mb_substr(
            $this->field('location', $_GET),
            0,
            100
        );

        $filters = $this->model->getFilters();

        $opportunities = $this->model
            ->searchPublished(
                $search,
                $programme,
                $location
            );

        foreach ($opportunities as &$opportunity) {

            $opportunity['skills'] =
                $this->model->getSkillNames(
                    $opportunity['opportunity_id']
                );
        }

        unset($opportunity);

        require __DIR__
            . '/../../views/student/opportunities.php';
    }

    // View an individual opportunity
    public function details()
    {
        requireLogin();

        $id = $this->requestedId();

        $role = $_SESSION['role'];

        if ($role === 'student') {

            $opportunity = $this->model
                ->findPublished($id);

            $roleLabel = 'Student';

            $backPage = 'student-opportunities';

        } elseif ($role === 'organisation') {

            $organisation = $this->organisation();

            $opportunity = $this->model
                ->findOwned(
                    $id,
                    $organisation['organisation_id']
                );

            $roleLabel = 'Host Organisation';

            $backPage = 'organisation-opportunities';

            if ($opportunity) {

                $opportunity['organisation_name'] =
                    $organisation['organisation_name'];
            }

        } else {

            http_response_code(403);

            exit('Access denied.');
        }

        if (!$opportunity) {

            http_response_code(404);

            exit('Opportunity not found or unavailable.');
        }

        $opportunity['skills'] =
            $this->model->getSkillNames($id);

        require __DIR__
            . '/../../views/layouts/opportunity-details.php';
    }
}
