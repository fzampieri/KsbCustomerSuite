<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Joomla\CMS\User\User;
use Knock\KnockSdk\Client as KnockClient;

class KsbKnockClient {
    private KnockClient $knockClient;
    private KsbComponentUtils $ksbUtil;

    public function __construct($config = array()) {
        $params = JComponentHelper::getParams('com_ksbcomponent');
        $knockClientKey = $params->get("knock_secret_key");
        $container = JFactory::getContainer();
        $this->ksbUtil = $container->get(KsbComponentUtils::class);
        $this->knockClient = new KnockClient($knockClientKey);
    }

    /**
     * Trigger several different Knock workflows to notify user, AE, and RM of new RFP
     *
     *
     * @param PumpProject $project
     * @return void
     * @throws Exception
     */
    public function sendRfpInitiatedNotifications(PumpProject $project): void {
        $user = JFactory::getApplication()->getIdentity();
        $this->triggerWorkflowWithDefaultProjectPayload("ksbx-rfp-requested", $user, $project);

        $appEngineerEmail = $project->application_engineer_username;
        if ($appEngineerEmail) {
            $this->triggerWorkflowWithDefaultProjectPayload('ksbx-rfp-requested-to-ae', $appEngineerEmail, $project);
        }

        $rmEmail = $this->ksbUtil->getUserProfileField($user->username, 'ksbprofile.regional_manager_email');;
        if ($rmEmail) {
            $this->triggerWorkflowWithDefaultProjectPayload('ksbx-rfp-updated-to-rm', $rmEmail, $project);
        }
    }

    public function sendRfpUpdatedNotifications(PumpProject $project): void {
        $user = JFactory::getApplication()->getIdentity();
        $this->triggerWorkflowWithDefaultProjectPayload("ksbx-rfp-requested", $user, $project);

        $appEngineerEmail = $project->application_engineer_username;
        if ($appEngineerEmail) {
            $this->triggerWorkflowWithDefaultProjectPayload('ksbx-rfp-updated-to-ae', $appEngineerEmail, $project);
        }

        $rmEmail = $this->ksbUtil->getUserProfileField($user->username, 'ksbprofile.regional_manager_email');;
        if ($rmEmail) {
            $this->triggerWorkflowWithDefaultProjectPayload('ksbx-rfp-updated-to-rm', $rmEmail, $project);
        }
    }

    public function sendRfpCancelledNotifications(PumpProject $project): void {
        $user = JFactory::getApplication()->getIdentity();
        $this->triggerWorkflowWithDefaultProjectPayload('ksbx-rfp-cancelled-to-user', $user, $project);

        $appEngineerEmail = $project->application_engineer_username;
        if ($appEngineerEmail) {
            $this->triggerWorkflowWithDefaultProjectPayload('ksb-rfp-cancelled-to-ae-rm', $appEngineerEmail, $project);
        }

        $rmEmail = $this->ksbUtil->getUserProfileField($user->username, 'ksbprofile.regional_manager_email');;
        if ($rmEmail) {
            $this->triggerWorkflowWithDefaultProjectPayload('ksb-rfp-cancelled-to-ae-rm', $rmEmail, $project);
        }
    }

    public function sendRfpCompleteNotification(PumpProject $project) {
        $client = $this->knockClient;
        $reviewerUser = JFactory::getApplication()->getIdentity();
        $projectCreatorUser = $project->creator;

        if (!$projectCreatorUser) {
            // unlikely, but AE could be reviewing project of a deleted user. No need to send notification
            return false;
        }

        $client->workflows()->trigger('ksbx-rfp-complete', [
            'recipients' => [
                [
                    'id' => $projectCreatorUser->username,
                    'name' => $projectCreatorUser->name,
                    'email' => $projectCreatorUser->username,
                ]
            ],
            'data' => array_merge($this->getWorkflowProjectPayload($project), ["reviewer_name" => $reviewerUser->name,
                "reviewer_email" => $reviewerUser->email,
            ])
        ]);
    }

    public function sendRfpAcceptedNotification(PumpProject $project): void {
        $projectCreatorUser = $project->creator;
        
        if (!$projectCreatorUser) {
            // unlikely, but AE could be accepting RFP of a deleted user. No need to send notification
            return;
        }
        
        $this->triggerWorkflowWithDefaultProjectPayload("ksbx-rfp-accepted", $projectCreatorUser, $project);
    }

    public function sendProjectDelayMessage(PumpProject $project, string $reason, ?string $note = null): void {
        $projectCreatorUser = $project->creator;

        if (empty($reason)) {
            return; // No need to send msg if the delay has been removed
        }
        if (!$projectCreatorUser) {
            // unlikely, but AE could be sending message for a deleted user. No need to send notification
            return;
        }
        
        $client = $this->knockClient;
        $client->workflows()->trigger('ksbx-send-delay-message', [
            'recipients' => [
                [
                    'id' => $projectCreatorUser->username,
                    'name' => $projectCreatorUser->name,
                    'email' => $projectCreatorUser->username,
                ]
            ],
            'data' => array_merge($this->getWorkflowProjectPayload($project), [
                'reason' => $reason,
                'note' => $note,
            ])
        ]);
    }

    private function getWorkflowProjectPayload(PumpProject $project): array {
        return [
            'project_name' => $project->project_name,
            'creator_name' => $project->creator->name ?? 'Unknown',
            'creator_id' => $project->creator->email ?? null,
            'project_id' => $project->project_id,
            'project_url' => \Joomla\CMS\Uri\Uri::base() . "projects#/project/$project->id",
        ];
    }

    private function triggerWorkflowWithDefaultProjectPayload(string $workflowName, User|string|stdClass $user, PumpProject $project): void {
        $client = $this->knockClient;
        if ($user instanceof \Joomla\CMS\User\User || $user instanceof stdClass) {
            $recipient = [
                'id' => $user->username,
                'name' => $user->name,
                'email' => $user->email,
            ];
        } else {
            $recipient = [
                'id' => $user,
                'email' => $user,
            ];
        }
        $client->workflows()->trigger($workflowName, [
            'recipients' => [$recipient],
            'data' => $this->getWorkflowProjectPayload($project)
        ]);
    }
}