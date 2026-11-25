
<?php

class VerificationController
{
    private Verification $verificationModel;
    private Opportunity $opportunityModel;

    public function __construct(
        Verification $verificationModel,
        Opportunity $opportunityModel
    ) {
        $this->verificationModel = $verificationModel;
        $this->opportunityModel = $opportunityModel;
    }

    // Validate a submitted record identifier
    private function submittedId()
    {
        return filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
    }

    // CDS organisation verification
    public function organisations()
    {
        requireRole('cds');

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            verifyCsrf();

            $id = $this->submittedId();

            $decision = $_POST['decision'] ?? '';

            if (
                !$id
                || !in_array(
                    $decision,
                    ['approve', 'reject'],
                    true
                )
            ) {
                $error = 'Invalid verification request.';

            } else {

                try {

                    $updated = $this->verificationModel
                        ->reviewOrganisation(
                            $id,
                            $decision
                        );

                    if ($updated) {

                        $_SESSION['success'] =
                            $decision === 'approve'
                            ? 'Organisation verified successfully.'
                            : 'Organisation verification rejected.';

                        redirect('cds-organisations');

                    } else {

                        $error =
                            'This organisation cannot currently be reviewed.';
                    }

                } catch (PDOException $e) {

                    error_log($e->getMessage());

                    $error = 'Unable to process the decision.';
                }
            }
        }

        $organisations = $this->verificationModel
            ->getOrganisations();

        require __DIR__
            . '/../../views/cds/organisations.php';
    }

    // CDS opportunity verification and publication
    public function opportunities()
    {
        requireRole('cds');

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            verifyCsrf();

            $id = $this->submittedId();

            $decision = $_POST['decision'] ?? '';

            if (
                !$id
                || !in_array(
                    $decision,
                    ['approve', 'reject', 'publish'],
                    true
                )
            ) {
                $error = 'Invalid opportunity decision.';

            } else {

                try {

                    $updated = $this->verificationModel
                        ->reviewOpportunity(
                            $id,
                            $decision
                        );

                    if ($updated) {

                        $messages = [
                            'approve' =>
                                'Opportunity approved successfully.',

                            'reject' =>
                                'Opportunity rejected.',

                            'publish' =>
                                'Opportunity published successfully.'
                        ];

                        $_SESSION['success'] =
                            $messages[$decision];

                        redirect('cds-opportunities');

                    } else {

                        $error =
                            'This opportunity cannot currently be updated. Check its status, deadline and organisation verification.';
                    }

                } catch (PDOException $e) {

                    error_log($e->getMessage());

                    $error = 'Unable to process the decision.';
                }
            }
        }

        $opportunities = $this->verificationModel
            ->getOpportunities();

        foreach ($opportunities as &$opportunity) {

            $opportunity['skills'] =
                $this->opportunityModel->getSkillNames(
                    $opportunity['opportunity_id']
                );
        }

        unset($opportunity);

        require __DIR__
            . '/../../views/cds/opportunities.php';
    }
}
