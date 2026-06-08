<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Facility;
use App\Models\Resident;
use App\Models\Workflow;
use App\Models\WorkflowTemplate;
use App\ARP\Import\Services\Imports\AbstractImport;

class UpdateWorkflowsMedicaidId extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:workflows-medicaid-id';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Workflow Details with Medicaid ID';

    /**
     * Company ID for which workflows are updated.
     *
     * @var int
     */
    private $companyId = 50;

    /**
     * Workflow template codes to filter workflows.
     *
     * @var array
     */
    private $templateCodes = [516, 611];

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        AbstractImport::authSystem();

        DB::beginTransaction();

        try {
            $this->updateWorkflows();
            DB::commit();
            Log::info('Workflows updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating workflows: ' . $e->getMessage());
        }
    }

    /**
     * Update workflow details with Medicaid ID.
     *
     * @return void
     */
    private function updateWorkflows()
    {
        $templateIds = $this->getTemplateIds();
        $workflows = $this->getWorkflows($templateIds);

        foreach ($workflows as $workflow) {
            $this->updateWorkflowDescription($workflow);
        }
    }

    /**
     * Get workflow template IDs based on predefined template codes.
     *
     * @return \Illuminate\Support\Collection
     */
    private function getTemplateIds()
    {
        return WorkflowTemplate::whereIn('code', $this->templateCodes)->pluck('id');
    }

    /**
     * Get workflows filtered by company ID and template IDs.
     *
     * @param \Illuminate\Support\Collection $templateIds
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getWorkflows($templateIds)
    {
        return Workflow::where('company_id', $this->companyId)
            ->whereIn('workflow_template_id', $templateIds)
            ->whereRaw("LOWER(description) LIKE '%medicaid id:%'")
            ->get();
    }

    /**
     * Update the workflow description with Medicaid ID if applicable.
     *
     * @param Workflow $workflow
     * @return void
     */
    private function updateWorkflowDescription(Workflow $workflow)
    {
        $resident = Resident::select('medicaid_id')->find($workflow->resident_id);

        if (!$resident || !$resident->medicaid_id) {
            return;
        }

        $medicaidId = $resident->medicaid_id;
        if ($workflow->description) {
            if (preg_match('/Medicaid ID: \d+/', $workflow->description)) {
                $workflow->description = preg_replace('/Medicaid ID: \d+/', 'Medicaid ID: ' . $medicaidId, $workflow->description);
            } else {
                $workflow->description .= '. Medicaid ID: ' . $medicaidId;
            }
            $workflow->save();
        }
    }
}
