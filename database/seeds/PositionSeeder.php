<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Position;

use Illuminate\Database\Seeder;
use Symfony\Component\Console\Output\ConsoleOutput;
use Illuminate\Support\Arr;

class PositionSeeder extends Seeder
{
    /**
     * @var string
     */
    protected $externalCompanyId = '';

    /**
     * @var array[]
     */
    private $positions = [
        Position::POSITION_AUTHORIZATION_SPECIALIST => [
            'name' => Position::POSITION_AUTHORIZATION_SPECIALIST,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_AUTHORIZATION_SPECIALIST.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_AUTHORIZATION_SPECIALIST.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_AUTHORIZATION_SPECIALIST.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_BENEFITS_SPECIALIST => [
            'name' => Position::POSITION_BENEFITS_SPECIALIST,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_BENEFITS_SPECIALIST.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_BENEFITS_SPECIALIST.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_BENEFITS_SPECIALIST.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_COLLECTOR => [
            'name' => Position::POSITION_COLLECTOR,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_COLLECTOR.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_COLLECTOR.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_COLLECTOR.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_LITIGATION_CLAIMS_SPECIALIST => [
            'name' => Position::POSITION_LITIGATION_CLAIMS_SPECIALIST,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_LITIGATION_CLAIMS_SPECIALIST.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_LITIGATION_CLAIMS_SPECIALIST.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_LITIGATION_CLAIMS_SPECIALIST.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_PATIENT_AR_SPECIALIST => [
            'name' => Position::POSITION_PATIENT_AR_SPECIALIST,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_PATIENT_AR_SPECIALIST.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_PATIENT_AR_SPECIALIST.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_PATIENT_AR_SPECIALIST.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_WORK_COMP_SPECIALIST =>[
            'name' => Position::POSITION_WORK_COMP_SPECIALIST,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_WORK_COMP_SPECIALIST.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_WORK_COMP_SPECIALIST.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_WORK_COMP_SPECIALIST.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_ADMINISTRATOR_NHA => [
            'name' => Position::POSITION_ADMINISTRATOR_NHA,
            'one_per_facility' => 0,
            'required_per_facility' => 0,
            'popover' => '<p><b>'.Position::POSITION_ADMINISTRATOR_NHA.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_ADMINISTRATOR_NHA.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_ADMINISTRATOR_NHA.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_BILLER => [
            'name' => Position::POSITION_BILLER,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_BILLER.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_BILLER.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_BILLER.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_BOM => [
            'name' => Position::POSITION_BOM,
            'one_per_facility' => 1,
            'required_per_facility' => 1,
            'popover' => '<p><b> '.Position::POSITION_BOM.'(Business Office Manager)</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facility.</li>
                              <li>There can only be <b>one '.Position::POSITION_BOM.' per Facility</b></li>
                              <li>If the Facility you want to assign is grayed out, then first un-assign the existing '.Position::POSITION_BOM.' from this Facility. Then this Facility will be available to re-assign.</li>
                              <li>They will be assigned Tasks in Workflows if the Owner rule is: \''.Position::POSITION_BOM.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_ADBOM => [
            'name' => Position::POSITION_ADBOM,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_ADBOM.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_ADBOM.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_ADBOM.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_ADMISSIONS => [
            'name' => Position::POSITION_ADMISSIONS,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_ADMISSIONS.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_ADMISSIONS.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_ADMISSIONS.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_AR_SPECIALIST => [
            'name' => Position::POSITION_AR_SPECIALIST,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_AR_SPECIALIST.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_AR_SPECIALIST.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_AR_SPECIALIST.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_CASE_MANAGER => [
            'name' => Position::POSITION_CASE_MANAGER,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_CASE_MANAGER.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_CASE_MANAGER.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_CASE_MANAGER.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_MCO_BILLER => [
            'name' => Position::POSITION_MCO_BILLER,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_MCO_BILLER.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_MCO_BILLER.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_MCO_BILLER.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_MCR_BILLER => [
            'name' => Position::POSITION_MCR_BILLER,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_MCR_BILLER.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_MCR_BILLER.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_MCR_BILLER.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_MEDICAID_LIAISON => [
            'name' => Position::POSITION_MEDICAID_LIAISON,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_MEDICAID_LIAISON.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_MEDICAID_LIAISON.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_MEDICAID_LIAISON.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_VENT_MANAGER => [
            'name' => Position::POSITION_VENT_MANAGER,
            'one_per_facility' => 0,
            'required_per_facility' => 0,
            'popover' => '<p><b>'.Position::POSITION_VENT_MANAGER.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_VENT_MANAGER.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_VENT_MANAGER.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_MCD_SPECIALIST => [
            'name' => Position::POSITION_MCD_SPECIALIST,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_MCD_SPECIALIST.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_MCD_SPECIALIST.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_MCD_SPECIALIST.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_CLINICAL_DIRECTOR => [
            'name' => Position::POSITION_CLINICAL_DIRECTOR,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_CLINICAL_DIRECTOR.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_CLINICAL_DIRECTOR.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_CLINICAL_DIRECTOR.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_DIR_OF_CLINICAL_STAFF_DEVELOPMENT => [
            'name' => Position::POSITION_DIR_OF_CLINICAL_STAFF_DEVELOPMENT,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_DIR_OF_CLINICAL_STAFF_DEVELOPMENT.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_DIR_OF_CLINICAL_STAFF_DEVELOPMENT.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_DIR_OF_CLINICAL_STAFF_DEVELOPMENT.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_DIRECTOR_OF_QA => [
            'name' => Position::POSITION_DIRECTOR_OF_QA,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_DIRECTOR_OF_QA.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_DIRECTOR_OF_QA.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_DIRECTOR_OF_QA.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_LIMPH => [
            'name' => Position::POSITION_LIMPH,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_LIMPH.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_LIMPH.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_LIMPH.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_INTAKE_AUTHORIZATION => [
            'name' => Position::POSITION_INTAKE_AUTHORIZATION,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_INTAKE_AUTHORIZATION.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_INTAKE_AUTHORIZATION.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_INTAKE_AUTHORIZATION.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_INTAKE_COORDINATOR => [
            'name' => Position::POSITION_INTAKE_COORDINATOR,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_INTAKE_COORDINATOR.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_INTAKE_COORDINATOR.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_INTAKE_COORDINATOR.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_RECRUITER => [
            'name' => Position::POSITION_RECRUITER,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_RECRUITER.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_RECRUITER.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_RECRUITER.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_SCHEDULER => [
            'name' => Position::POSITION_SCHEDULER,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_SCHEDULER.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_SCHEDULER.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_SCHEDULER.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_QUALITY_ASSURANCE => [
            'name' => Position::POSITION_QUALITY_ASSURANCE,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_QUALITY_ASSURANCE.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_QUALITY_ASSURANCE.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_QUALITY_ASSURANCE.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_AUTHORIZATION_DEPARTMENT => [
            'name' => Position::POSITION_AUTHORIZATION_DEPARTMENT,
            'one_per_facility' => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_AUTHORIZATION_DEPARTMENT.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_AUTHORIZATION_DEPARTMENT.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_AUTHORIZATION_DEPARTMENT.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_MEDICAID_SPECIALIST => [
            'name' => Position::POSITION_MEDICAID_SPECIALIST,
            'one_per_facility'      => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_MEDICAID_SPECIALIST.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_MEDICAID_SPECIALIST.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_MEDICAID_SPECIALIST.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_PAYROLL => [
            'name' => Position::POSITION_PAYROLL,
            'one_per_facility'      => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_PAYROLL.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_PAYROLL.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_PAYROLL.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_ASSISTANT_CLINICAL_STAFF_DEVELOPMENT => [
            'name' => Position::POSITION_ASSISTANT_CLINICAL_STAFF_DEVELOPMENT,
            'one_per_facility'      => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_ASSISTANT_CLINICAL_STAFF_DEVELOPMENT.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_ASSISTANT_CLINICAL_STAFF_DEVELOPMENT.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_ASSISTANT_CLINICAL_STAFF_DEVELOPMENT.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_MCR_HMO_BILLER => [
            'name' => Position::POSITION_MCR_HMO_BILLER,
            'one_per_facility'      => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_MCR_HMO_BILLER.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_MCR_HMO_BILLER.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_MCR_HMO_BILLER.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_TIER1_BILLER => [
            'name' => Position::POSITION_TIER1_BILLER,
            'one_per_facility'      => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_TIER1_BILLER.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_TIER1_BILLER.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_TIER1_BILLER.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_TIER2_BILLER => [
            'name' => Position::POSITION_TIER2_BILLER,
            'one_per_facility'      => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_TIER2_BILLER.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_TIER2_BILLER.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_TIER2_BILLER.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_TIER1_BILLER_TEAM_LEAD => [
            'name' => Position::POSITION_TIER1_BILLER_TEAM_LEAD,
            'one_per_facility'      => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_TIER1_BILLER_TEAM_LEAD.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_TIER1_BILLER_TEAM_LEAD.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_TIER1_BILLER_TEAM_LEAD.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_TRACKER => [
            'name' => Position::POSITION_TRACKER,
            'one_per_facility'      => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_TRACKER.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_TRACKER.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_TRACKER.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_ADMISSIONS_DIRECTOR => [
            'name' => Position::POSITION_ADMISSIONS_DIRECTOR,
            'one_per_facility'      => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_ADMISSIONS_DIRECTOR.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_ADMISSIONS_DIRECTOR.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_ADMISSIONS_DIRECTOR.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_AR_MANAGER => [
            'name' => Position::POSITION_AR_MANAGER,
            'one_per_facility'      => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_AR_MANAGER.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_AR_MANAGER.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_AR_MANAGER.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_AR_SPECIALIST_TIER1 => [
            'name' => Position::POSITION_AR_SPECIALIST_TIER1,
            'one_per_facility'      => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_AR_SPECIALIST_TIER1.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_AR_SPECIALIST_TIER1.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_AR_SPECIALIST_TIER1.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_AR_SPECIALIST_TIER2 => [
            'name' => Position::POSITION_AR_SPECIALIST_TIER2,
            'one_per_facility'      => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_AR_SPECIALIST_TIER2.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_AR_SPECIALIST_TIER2.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_AR_SPECIALIST_TIER2.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_STATE_DIRECTOR => [
            'name' => Position::POSITION_STATE_DIRECTOR,
            'one_per_facility'      => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_STATE_DIRECTOR.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_STATE_DIRECTOR.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_STATE_DIRECTOR.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
        Position::POSITION_CREDENTIALING => [
            'name' => Position::POSITION_CREDENTIALING,
            'one_per_facility'      => 0,
            'required_per_facility' => 1,
            'popover' => '<p><b>'.Position::POSITION_CREDENTIALING.'</b></p>
                          <ul class="d-flex flex-column">
                              <li>Can access the selected Facilities.</li>
                              <li>There can be <b>multiple '.Position::POSITION_CREDENTIALING.'\'s per Facility</b>.</li>
                              <li>They will be assigned Tasks in a Workflow if the Owner Rule is: \''.Position::POSITION_CREDENTIALING.' for the Resident\'s Facility\'</li>
                          </ul>
            ',
        ],
    ];

    /**
     * @var array
     */
    private $companiesPositions = [];
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(ConsoleOutput $consoleOutput)
    {

        $this->companiesPositions = [
            'default' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA]
                ]
            ],
            '1' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA]
                ]
            ],
            '12345' => [ 'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA]
                ]
            ],
            '2' => [ 'positions' => [
                    $this->positions[Position::POSITION_ADBOM],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_ADMISSIONS],
                    $this->positions[Position::POSITION_AR_SPECIALIST],
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_CASE_MANAGER],
                    $this->positions[Position::POSITION_COLLECTOR],
                    $this->positions[Position::POSITION_MCO_BILLER],
                    $this->positions[Position::POSITION_MCR_BILLER],
                    $this->positions[Position::POSITION_MEDICAID_LIAISON],
                    $this->positions[Position::POSITION_VENT_MANAGER],
                ]
            ],
            '3' => [ 'positions' => [
                    $this->positions[Position::POSITION_AUTHORIZATION_SPECIALIST],
                    $this->positions[Position::POSITION_BENEFITS_SPECIALIST],
                    $this->positions[Position::POSITION_COLLECTOR],
                    $this->positions[Position::POSITION_LITIGATION_CLAIMS_SPECIALIST],
                    $this->positions[Position::POSITION_PATIENT_AR_SPECIALIST],
                    $this->positions[Position::POSITION_WORK_COMP_SPECIALIST],
                ]
            ],
            '4' => [ 'positions' => [
                    $this->positions[Position::POSITION_BILLER],
                ]
            ],
            '5' => [ 'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA]
                ]
            ],
            '6' => [ 'positions' => [
                $this->positions[Position::POSITION_ADBOM],
                $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                $this->positions[Position::POSITION_ADMISSIONS],
                $this->positions[Position::POSITION_AR_SPECIALIST],
                $this->positions[Position::POSITION_BOM],
                $this->positions[Position::POSITION_CASE_MANAGER],
                $this->positions[Position::POSITION_COLLECTOR],
                $this->positions[Position::POSITION_MCO_BILLER],
                $this->positions[Position::POSITION_MCR_BILLER],
                $this->positions[Position::POSITION_MEDICAID_LIAISON],
                $this->positions[Position::POSITION_VENT_MANAGER],
                ]
            ],
            '8' => [
                'positions' => [
                    $this->positions[Position::POSITION_BILLER],
                ]
            ],
            '9' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                ]
            ],
            '17' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MEDICAID_SPECIALIST],
                ]
            ],
            '18' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MEDICAID_SPECIALIST],
                ]
            ],
            '19' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MEDICAID_SPECIALIST],
                ]
            ],
            '22' => [
                'positions' => [
                    $this->positions[Position::POSITION_ASSISTANT_CLINICAL_STAFF_DEVELOPMENT],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_CLINICAL_DIRECTOR],
                    $this->positions[Position::POSITION_DIR_OF_CLINICAL_STAFF_DEVELOPMENT],
                    $this->positions[Position::POSITION_DIRECTOR_OF_QA],
                    $this->positions[Position::POSITION_LIMPH],
                    $this->positions[Position::POSITION_PAYROLL],
                    $this->positions[Position::POSITION_INTAKE_AUTHORIZATION],
                    $this->positions[Position::POSITION_INTAKE_COORDINATOR],
                    $this->positions[Position::POSITION_RECRUITER],
                    $this->positions[Position::POSITION_SCHEDULER],
                    $this->positions[Position::POSITION_QUALITY_ASSURANCE],
                    $this->positions[Position::POSITION_AUTHORIZATION_DEPARTMENT],
                    $this->positions[Position::POSITION_STATE_DIRECTOR],
                    $this->positions[Position::POSITION_CREDENTIALING],
                ]
            ],
            '23' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA]
                ]
            ],
            '24' => [ 'positions' => [
                    $this->positions[Position::POSITION_AUTHORIZATION_SPECIALIST],
                    $this->positions[Position::POSITION_BENEFITS_SPECIALIST],
                    $this->positions[Position::POSITION_COLLECTOR],
                    $this->positions[Position::POSITION_LITIGATION_CLAIMS_SPECIALIST],
                    $this->positions[Position::POSITION_PATIENT_AR_SPECIALIST],
                    $this->positions[Position::POSITION_WORK_COMP_SPECIALIST],
                ]
            ],
            '28' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA]
                ]
            ],
            '29' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA]
                ]
            ],
            '30' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '31' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '32' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '33' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '34' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '35' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '36' => [
                'positions' => [
                    $this->positions[Position::POSITION_TIER1_BILLER_TEAM_LEAD],
                    $this->positions[Position::POSITION_TIER1_BILLER],
                    $this->positions[Position::POSITION_TIER2_BILLER],
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_ADMISSIONS_DIRECTOR],
                    $this->positions[Position::POSITION_AR_MANAGER],
                    $this->positions[Position::POSITION_AR_SPECIALIST_TIER1],
                    $this->positions[Position::POSITION_AR_SPECIALIST_TIER2],
                ]
            ],
            '37' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '38' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '39' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '40' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '41' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                ]
            ],
            '42' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '43' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '44' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '45' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '99999' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '46' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '47' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '48' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '49' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '50' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '51' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '52' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '53' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '54' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '55' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '56' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '57' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '58' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
           '59' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '60' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '61' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '62' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '63' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '64' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '65' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '1111' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '66' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '67' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '68' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '69' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '70' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '71' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
            '123' => [
                'positions' => [
                    $this->positions[Position::POSITION_BOM],
                    $this->positions[Position::POSITION_BILLER],
                    $this->positions[Position::POSITION_ADMINISTRATOR_NHA],
                    $this->positions[Position::POSITION_MCR_HMO_BILLER],
                    $this->positions[Position::POSITION_TRACKER],
                ]
            ],
        ];

        $this->updatePositions();
        $consoleOutput->writeln('Please, enter company external id:
            Eden Senior Care - external id: 1
            Demo Nursing Home - external id: 12345
            Legacy Healthcare OLD ver 1 - external id: 2
            Doctors of Physical Therapy - external id: 3
            Accolade Healthcare - external id: 4
            Provident Healthcare Management - external id: 5
            Legacy Healthcare OLD ver 2- external id: 6
            Oasis - external id: 8
            LINK Home Therapy - external id: 9
            Pearl Healthcare (PCC) - external id: 10
            Pearl Healthcare (Klein) - external id: 11
            Hudson Wide Healthcare - external id: 12
            CommuniCare (Sandbox) - external id: 13
            Bedrock Healthcare - external id: 14
            The Springs - external id: 15
            Embassy Manor id: 16
            Paramount Care Centers (PCC): 17
            Paramount Care Centers (Klein): 18
            Axis Healthcare: 19
            Premier (Robert Kolman): 20
            Oasis Nursing Homes (PCC): 21
            Above and Beyond Therapy: 22
            Premier (Host Alliance) (PCC): 23
            Midwest Orthopedic Specialty Hospital PT (MOSH): 24
            Premier (Pen7): 25
            Symphony Network: 26
            Symphony Network (Current) 27
            Independence Healthcare Group: 28
            Ambassador Healthcare: 29
            Azure Healthcare Management (PCC): 30
            Best Care Services: 31
            Azure Healthcare Management (Klein): 32
            Pavilion Healthcare Group: 33
            Liberty Healthcare: 34
            Suncoast: 35
            Legacy Healthcare: 36
            Excelsior Care Group: 37
            Orlando 3: 38
            Tampa 3: 39
            Spring Creek Rehabilitation: 40
            EOM Healthcare Group: 41
            Widows Home of Dayton: 42
            Symphony RCM (Legacy, Momentum): 43
            Symphony RCM (Tower Hill): 44
            Palm Beach Health Partners: 45
            Ventura Services: 46
            Testing Company for QA: 99999
            Apex ABA Therapy: 47
            Allure Healthcare Services: 48
            Ventura Phoenix: 49
            Jenmax Group: 50
            Paradigm Healthcare: 51
            CareRite Centers: 52
            Woodlawn Care Center: 53
            Christian Care Nursing Center: 54
            HealthBridge of Arlington Heights: 55
            Reliant HCS: 56
            Aperion Care: 57
            Goldwater Care: 58
            Arcadia Care: 59
            Elevate Care: 60
            Reliant HCS (PCC): 61
            Harmony Care Group: 62
            Aliya Healthcare Consulting: 63
            Evercare Skilled Nursing: 64
            Axiom Healthcare: 65
            Accolade Healthcare: 66
            Serenity Healthcare: 67
            Sandstone Healthcare Group: 68
            Pointe Group Care: 69
            August Healthcare: 70
            CareLinks ABA: 71
            SCA Health SANDBOX: 1111
            Demo Health Provider: 123
        ');
        $this->externalCompanyId = readline();

        if($this->externalCompanyId){
            $company = $this->getCompany($this->externalCompanyId);
            $positionsData = $this->getPositionsForCompany($consoleOutput);
            $positionsData === false ? : $this->attachPositionsToCompany($company, $positionsData);
        }
//        else {
//            foreach ($this->companiesPositions as $this->externalCompanyId => $position){
//                $company = $this->getCompany($this->externalCompanyId);
//                $this->attachPositionsToCompany($company);
//            }
//        }
    }

    private function attachPositionsToCompany($company, $positionsData)
    {
        $positions = [];
        foreach ($positionsData as $positionData) {
            $position = Position::firstWhere(['name' => $positionData['name']]);
            !$position ?: $positions[$position->id] = $positionData;
        }

        $company->positions()->sync($positions);
    }

    /**
     * @param ConsoleOutput $consoleOutput
     * @return array|bool|mixed
     */
    private function getPositionsForCompany(ConsoleOutput $consoleOutput)
    {
        $companyPositions = Arr::get($this->companiesPositions, $this->externalCompanyId, false);
        if(!$companyPositions){
           $consoleOutput->writeln('Positions absent for this company.
           Use default: 1
           Clear exist positions for company: 2
           To do nothing: 3
       ');
           $answer = readline();
           return $answer == 1 ? $this->companiesPositions['default']['positions'] : ($answer == 2 ? [] : false) ;
       }
       return $companyPositions['positions'];
    }

    private function updatePositions()
    {
        foreach ($this->positions as $key => $position) {
            Position::updateOrCreate(
                [
                    'name' => $position['name']
                ],
                [
                    'one_per_facility' => $position['one_per_facility'],
                    'required_per_facility' => $position['required_per_facility'],
                    'popover' => $position['popover'],
                ]);
        }
    }

    /**
     * @param $externalCompanyId
     * @return mixed
     */
    private function getCompany($externalCompanyId)
    {
        return Company::firstWhere('external_id', $externalCompanyId);
    }
}
