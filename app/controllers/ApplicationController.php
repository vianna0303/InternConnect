
<?php

class ApplicationController
{
    private Application $applicationModel;

    public function __construct(
        Application $applicationModel
    ) {
        $this->applicationModel = $applicationModel;
    }

    // Student application submission.

    public function apply()
    {
        requireRole('student');

        $userId = $_SESSION['user_id'];

        $id = applicationRequestId();

        $student = $this->applicationModel
            ->getStudent($userId);

        if (!$student) {

            redirect('student-profile');
        }

        $existing = $this->applicationModel
            ->existingApplication(
                $student['student_id'],
                $id
            );

        if ($existing) {

            $_SESSION['application_success'] =
                'You have already applied for this opportunity.';

            redirect('student-applications');
        }

        $opportunity = $this->applicationModel
            ->getAvailableOpportunity($id);

        if (!$opportunity) {

            http_response_code(404);

            exit('This opportunity is not available.');
        }

        $error = '';

        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            verifyCsrf();

            $input = $_POST['application_message'] ?? '';

            if (!is_string($input)) {

                $error = 'Invalid application message.';

            } else {

                $message = trim($input);

                if (mb_strlen($message) < 20) {

                    $error =
                        'Please enter at least 20 characters.';

                } elseif (mb_strlen($message) > 2000) {

                    $error =
                        'Your message must not exceed 2,000 characters.';

                } else {

                    $error = $this->applicationModel
                        ->submit(
                            $userId,
                            $id,
                            $message
                        );

                    if ($error === null) {

                        $_SESSION['application_success'] =
                            'Your application was submitted successfully!';

                        redirect('student-applications');
                    }
                }
            }
        }

        require __DIR__
            . '/../../views/student/apply.php';
    }

    // Student application tracking.

    public function studentList()
    {
        requireRole('student');

        $applications = $this->applicationModel
            ->studentApplications(
                $_SESSION['user_id']
            );

        $counts = applicationCounts($applications);

        $filter = applicationFilter();

        $applications = filterApplications(
            $applications,
            $filter
        );

        require __DIR__
            . '/../../views/student/applications.php';
    }

    // Organisation application management.

    public function organisationList()
    {
        requireRole('organisation');

        $applications = $this->applicationModel
            ->organisationApplications(
                $_SESSION['user_id']
            );

        $counts = applicationCounts($applications);

        $filter = applicationFilter();

        $applications = filterApplications(
            $applications,
            $filter
        );

        require __DIR__
            . '/../../views/organisation/applications.php';
    }

    // Review one applicant.

    public function applicant()
    {
        requireRole('organisation');

        $id = applicationRequestId();

        $userId = $_SESSION['user_id'];

        $application = $this->applicationModel
            ->findOwnedApplication($id, $userId);

        if (!$application) {

            http_response_code(404);

            exit('Application not found.');
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            verifyCsrf();

            $newStatus = $_POST['status'] ?? '';

            if (
                !is_string($newStatus)
                || !in_array(
                    $newStatus,
                    applicationStatuses(),
                    true
                )
            ) {
                $error = 'Invalid application status.';

            } else {

                $error = $this->applicationModel
                    ->updateStatus(
                        $id,
                        $userId,
                        $newStatus
                    );

                if ($error === null) {

                    $_SESSION['application_success'] =
                        'Application status updated successfully.';

                    header(
                        'Location: index.php?page=applicant&id='
                        . $id
                    );

                    exit;
                }
            }
        }

        $application = $this->applicationModel
            ->findOwnedApplication($id, $userId);

        if (!$application) {

            http_response_code(404);

            exit('Application not found.');
        }

        $skills = $this->applicationModel
            ->applicantSkills(
                $application['student_id']
            );

        require __DIR__
            . '/../../views/organisation/applicant.php';
    }

    // CDS read-only summaries.

    public function summaries()
    {
        requireRole('cds');

        $applications = $this->applicationModel
            ->allApplications();

        $totalApplications = count($applications);

        $counts = applicationCounts($applications);

        $acceptedStudents = $this->applicationModel
            ->acceptedStudentsCount();

        $organisationSummary = $this->applicationModel
            ->organisationSummary();

        $filter = applicationFilter();

        $applications = filterApplications(
            $applications,
            $filter
        );

        require __DIR__
            . '/../../views/cds/summaries.php';
    }
}
