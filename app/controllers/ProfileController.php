
<?php

class ProfileController
{
    private Student $studentModel;
    private Organisation $organisationModel;

    public function __construct(
        Student $studentModel,
        Organisation $organisationModel
    ) {
        $this->studentModel = $studentModel;
        $this->organisationModel = $organisationModel;
    }

    // Retrieve and clean a text field
    private function field($name)
    {
        $value = $_POST[$name] ?? '';

        return is_string($value)
            ? trim($value)
            : '';
    }

    // Validate a date
    private function validDate($date)
    {
        $parsed = DateTime::createFromFormat(
            '!Y-m-d',
            $date
        );

        return $parsed !== false
            && $parsed->format('Y-m-d') === $date;
    }

    // Student profile page
    public function studentProfile()
    {
        requireRole('student');

        $userId = $_SESSION['user_id'];

        $profile = $this->studentModel
            ->findByUserId($userId);

        if (!$profile) {
            http_response_code(404);
            exit('Student profile not found.');
        }

        $allSkills = $this->studentModel
            ->getAllSkills();

        $selectedSkills = array_map(
            'intval',
            $this->studentModel->getStudentSkills(
                $profile['student_id']
            )
        );

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            verifyCsrf();

            $data = [
                'full_name' =>
                    $this->field('full_name'),

                'registration_number' =>
                    $this->field('registration_number'),

                'programme' =>
                    $this->field('programme'),

                'location' =>
                    $this->field('location'),

                'available_from' =>
                    $this->field('available_from'),

                'available_to' =>
                    $this->field('available_to')
            ];

            // Validate submitted skills
            $rawSkills = $_POST['skills'] ?? [];

            $validSkillIds = array_map(
                'intval',
                array_column($allSkills, 'skill_id')
            );

            $selectedSkills = [];

            $invalidSkills = !is_array($rawSkills);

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

            // Validate required fields
            if (
                $data['full_name'] === ''
                || $data['registration_number'] === ''
                || $data['programme'] === ''
                || $data['location'] === ''
                || $data['available_from'] === ''
                || $data['available_to'] === ''
            ) {
                $error = 'Please complete all required fields.';

            } elseif (
                mb_strlen($data['full_name']) > 150
                || mb_strlen($data['registration_number']) > 30
                || mb_strlen($data['programme']) > 100
                || mb_strlen($data['location']) > 100
            ) {
                $error = 'One or more fields are too long.';

            } elseif (
                !$this->validDate($data['available_from'])
                || !$this->validDate($data['available_to'])
            ) {
                $error = 'Please enter valid availability dates.';

            } elseif (
                $data['available_to']
                < $data['available_from']
            ) {
                $error = 'The end date cannot be before the start date.';

            } elseif ($invalidSkills) {

                $error = 'An invalid skill was selected.';

            } elseif (
                $this->studentModel
                    ->registrationNumberExists(
                        $data['registration_number'],
                        $profile['student_id']
                    )
            ) {
                $error = 'This registration number is already registered.';

            } else {

                try {

                    $this->studentModel->updateProfile(
                        $userId,
                        $profile['student_id'],
                        $data,
                        $selectedSkills
                    );

                    $_SESSION['name'] = $data['full_name'];

                    $_SESSION['success'] =
                        'Your profile has been updated successfully.';

                    redirect('student-profile');

                } catch (PDOException $e) {

                    error_log($e->getMessage());

                    $error = 'Unable to save your profile. Please try again.';
                }
            }

            // Retain entered information after validation errors
            $profile = array_merge($profile, $data);
        }

        require __DIR__
            . '/../../views/student/profile.php';
    }

    // Organisation profile page
    public function organisationProfile()
    {
        requireRole('organisation');

        $userId = $_SESSION['user_id'];

        $profile = $this->organisationModel
            ->findByUserId($userId);

        if (!$profile) {
            http_response_code(404);
            exit('Organisation profile not found.');
        }

        $error = '';

        $editable = in_array(
            $profile['verification_status'],
            ['Draft', 'Rejected'],
            true
        );

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            verifyCsrf();

            $action = $this->field('action');

            $data = [
                'organisation_name' =>
                    $this->field('organisation_name'),

                'industry' =>
                    $this->field('industry'),

                'location' =>
                    $this->field('location'),

                'phone' =>
                    $this->field('phone'),

                'website' =>
                    $this->field('website'),

                'description' =>
                    $this->field('description')
            ];

            $submit = $action === 'submit';

            if (!$editable) {

                $error = 'This profile cannot currently be edited.';

            } elseif (
                !in_array($action, ['save', 'submit'], true)
            ) {
                $error = 'Invalid action.';

            } elseif ($data['organisation_name'] === '') {

                $error = 'Organisation name is required.';

            } elseif (
                mb_strlen($data['organisation_name']) > 150
                || mb_strlen($data['industry']) > 100
                || mb_strlen($data['location']) > 100
                || mb_strlen($data['phone']) > 30
                || mb_strlen($data['website']) > 255
                || mb_strlen($data['description']) > 3000
            ) {
                $error = 'One or more fields are too long.';

            } elseif (
                $data['website'] !== ''
                && (
                    !filter_var(
                        $data['website'],
                        FILTER_VALIDATE_URL
                    )
                    || !in_array(
                        strtolower(
                            parse_url(
                                $data['website'],
                                PHP_URL_SCHEME
                            ) ?? ''
                        ),
                        ['http', 'https'],
                        true
                    )
                )
            ) {
                $error = 'Enter a valid website URL beginning with https:// or http://.';

            } elseif (
                $submit
                && (
                    $data['industry'] === ''
                    || $data['location'] === ''
                    || $data['phone'] === ''
                    || $data['description'] === ''
                )
            ) {
                $error = 'Complete all required organisation details before submitting for verification.';

            } else {

                try {

                    $saved = $this->organisationModel
                        ->updateProfile(
                            $userId,
                            $data,
                            $submit
                        );

                    if (!$saved) {

                        $error = 'The profile status has changed. Please refresh the page.';

                    } else {

                        $_SESSION['name'] =
                            $data['organisation_name'];

                        $_SESSION['success'] = $submit
                            ? 'Organisation submitted for verification.'
                            : 'Organisation profile saved successfully.';

                        redirect('organisation-profile');
                    }

                } catch (PDOException $e) {

                    error_log($e->getMessage());

                    $error = 'Unable to save your profile. Please try again.';
                }
            }

            if ($editable) {
                $profile = array_merge($profile, $data);
            }
        }

        require __DIR__
            . '/../../views/organisation/profile.php';
    }
}
