<?php

namespace App\Managers;

use Carbon\Carbon;
use App\Models\Task;
use App\Models\User;
use App\Models\Resident;
use App\Models\workflow;
use App\Models\TaskTemplate;
use App\Models\TaskOwnerRule;

class TemplateRuleManager
{
    /**
     * @param string|null $format
     * @return string
     */
    public static function now(?string $format = 'Y-m-d H:i'): string
    {
        return Carbon::now()->format($format);
    }

    /**
     * @param string|null $hour
     * @param string|null $minutes
     * @param string|null $format
     * @return string
     */
    public static function setSpecificTime(?string $hour = '12', ?string $minutes = '00',?string $format = 'H:i'): string
    {
        return Carbon::now()->setHour($hour)->setMinutes($minutes)->format($format);
    }

    /**
     * @return string
     */
    public static function lastDayOfMonth(): string
    {
        return Carbon::now()->subMonths((Carbon::now()->day < 7) ? 2 : 1)->endOfMonth()->format('n/j/Y');
    }

     /**
     * @return string
     */
    public static function lastDayOfLastMonth(): string
    {
        return Carbon::now()->subMonth()->endOfMonth()->format('n/j/Y');
    }
    
    /**
     * @return string
     */
    public static function lastDayOfLastTwoMonth(): string
    {
        return Carbon::now()->subMonths(2)->endOfMonth()->format('n/j/Y');

    }
    /**
     * @return string
     */
    public static function firstDayOfLastMonth(): string
    {
        return Carbon::now()->subMonth()->startOfMonth()->format('n/j/Y');
    }
    /**
     * @return array
     */

    public static function getTaskOwner($templateId, $workflow_id, $ownerRuleId)
    {
        //Get owner rules code to get order as per the business rule
        $ruleOrder = TaskOwnerRule::where('id', $ownerRuleId)->first();

        if(!$ruleOrder) {
            return null;
        }
        $order = self::getTaskOrder($ruleOrder->code);
        $task = Task::where('workflow_id', $workflow_id)
                    ->where('order', $order)
                    ->first();
        $template = TaskTemplate::where('workflow_template_id', $templateId)
                    ->where('order', $order)
                    ->first();
        if ($template) {
            $owner = TaskOwnerRule::where('id', $template->owner_rule_id)->first();
            if ($task && ($task->owner_id != $owner->owner_id)) {
                $userEmail = User::select('email')->where('id', $task->owner_id)->first();
                $ownerArray = $owner->toArray();
                $ownerArray['owner_type'] = 'user'; //This rule should be user type
                $ownerArray['owner_id'] = $task->owner_id;
                $ownerArray['id'] = -1;
                /* replace the email in the rule */
                $taskOwnerRuleDecoded = $ownerArray['rule'];
                if (isset($taskOwnerRuleDecoded['if']['then']['emails'][0])) {
                    $taskOwnerRuleDecoded['if']['then']['emails'][0] = $userEmail;
                }
                $ownerArray['rule'] = json_encode($taskOwnerRuleDecoded);
                return $ownerArray;
            }
            return $owner->toArray();
        }
        return null;
    }
    /**
     * @return array
    */
    public static function getTaskUser($templateId, $workflow_id, $ownerRuleId)
    {
        //Get owner rules code to get user as per the business rule
        $ruleOrder = TaskOwnerRule::where('id', $ownerRuleId)->first();

        if(!$ruleOrder) {
            return null;
        }
        $user = self::getUserByEmail($ruleOrder->code);
        if (!$user) {
            return null;
        }
        $workflow = Workflow::where('id', $workflow_id)->first();
        if (!$workflow) {
            return null;
        }
        //Find the resident to get facility code
        $resident = Resident::where('id', $workflow->resident_id)->first();
        if (!$resident) {
            return null;
        }
        list($facility_code, $resident_id) = explode('_', $resident->facility_code_resident_id);
        $owner = TaskOwnerRule::where('owner_id', $user->id)->first();
        if($facility_code == 90) {
            //Use BOM for Medicaid Pending WF with code 290 in case of facility 90
            $owner = TaskOwnerRule::where('code', 290)->first();
        }
        if (!$owner) {
            return null;
        }
        $ownerArray = $owner->toArray();
        $taskOwnerRuleDecoded = $ownerArray['rule'];
        if (isset($taskOwnerRuleDecoded['if']['then']['emails'][0])) {
            $taskOwnerRuleDecoded['if']['then']['emails'][0] = $user->email;
        }
        $ownerArray['rule'] = json_encode($taskOwnerRuleDecoded);
        return $ownerArray;
    }

    /**
     * @param  $code
     * @return $order
     */
    public static function getTaskOrder($code) {
        switch ($code) {
            case 253: //Medicaid Pending
                $order = 3;
                break;
            case 282: //Medicaid Pending 2
                $order = 2;
                break;
            case 283: //Medicaid Pending 3
                $order = 1;
                break;
            default:
                $order = 0;
                break;
        }
        return $order;
    }
    /**
     * Get user by email.
     *
     * @param int $code
     * @return User|null
     */
    public static function getUserByEmail($code)
    {
        $codeToEmail = [
            284 => 'sjones@legacyhc.com', // Medicaid Pending Warren Barr Buffalo Grove
        ];

        if (!isset($codeToEmail[$code])) {
            return null;
        }
        return User::where('email', $codeToEmail[$code])->first();
    }
}
