<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Position;
use App\Models\Role;

use App\ARP\Role\Repositories\RoleRepository;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Symfony\Component\Console\Output\ConsoleOutput;

class CompanyRolePositionSeeder extends Seeder
{
    /**
     * @var RoleRepository
     */
    private $roleRepository;

    /**
     * @var string
     */
    protected $externalCompanyId = '';

    /**
     * @var array
     */
    private $companiesRolesPositions = [
        'default' => [
            Role::ROLE_STAFF => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA
            ],
            Role::ROLE_ADMIN => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA
            ],
        ],
        '1' => [
            Role::ROLE_STAFF => [
                 Position::POSITION_BOM,
                 Position::POSITION_BILLER,
                 Position::POSITION_ADMINISTRATOR_NHA
            ],
            Role::ROLE_ADMIN => [
                 Position::POSITION_BOM,
                 Position::POSITION_BILLER,
                 Position::POSITION_ADMINISTRATOR_NHA
            ],
        ],
        '12345' => [
            Role::ROLE_STAFF => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA
            ],
            Role::ROLE_ADMIN => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA
            ]
        ],
        '2' => [
             Role::ROLE_STAFF => [
                    Position::POSITION_ADBOM,
                    Position::POSITION_ADMINISTRATOR_NHA,
                    Position::POSITION_ADMISSIONS,
                    Position::POSITION_AR_SPECIALIST,
                    Position::POSITION_BOM,
                    Position::POSITION_CASE_MANAGER,
                    Position::POSITION_COLLECTOR,
                    Position::POSITION_MCO_BILLER,
                    Position::POSITION_MCR_BILLER,
                    Position::POSITION_MEDICAID_LIAISON,
                    Position::POSITION_VENT_MANAGER,
            ],
             Role::ROLE_ADMIN => [
                    Position::POSITION_ADBOM,
                    Position::POSITION_ADMINISTRATOR_NHA,
                    Position::POSITION_ADMISSIONS,
                    Position::POSITION_AR_SPECIALIST,
                    Position::POSITION_BOM,
                    Position::POSITION_CASE_MANAGER,
                    Position::POSITION_COLLECTOR,
                    Position::POSITION_MCO_BILLER,
                    Position::POSITION_MCR_BILLER,
                    Position::POSITION_MEDICAID_LIAISON,
                    Position::POSITION_VENT_MANAGER,
            ],
        ],
        '3' => [
             Role::ROLE_STAFF  => [
                    Position::POSITION_AUTHORIZATION_SPECIALIST,
                    Position::POSITION_BENEFITS_SPECIALIST,
                    Position::POSITION_COLLECTOR,
                    Position::POSITION_LITIGATION_CLAIMS_SPECIALIST,
                    Position::POSITION_PATIENT_AR_SPECIALIST,
                    Position::POSITION_WORK_COMP_SPECIALIST,
            ],
            Role::ROLE_ADMIN  => [
                    Position::POSITION_AUTHORIZATION_SPECIALIST,
                    Position::POSITION_BENEFITS_SPECIALIST,
                    Position::POSITION_COLLECTOR,
                    Position::POSITION_LITIGATION_CLAIMS_SPECIALIST,
                    Position::POSITION_PATIENT_AR_SPECIALIST,
                    Position::POSITION_WORK_COMP_SPECIALIST,
            ],
        ],
        '4' => [
             Role::ROLE_STAFF  => [
                 Position::POSITION_BILLER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BILLER,
            ],
        ],
        '5' => [
            Role::ROLE_STAFF => [
                 Position::POSITION_BOM,
                 Position::POSITION_BILLER,
                 Position::POSITION_ADMINISTRATOR_NHA
            ],
            Role::ROLE_ADMIN => [
                 Position::POSITION_BOM,
                 Position::POSITION_BILLER,
                 Position::POSITION_ADMINISTRATOR_NHA
            ],
        ],
        '6' => [
            Role::ROLE_STAFF => [
                Position::POSITION_ADBOM,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_ADMISSIONS,
                Position::POSITION_AR_SPECIALIST,
                Position::POSITION_BOM,
                Position::POSITION_CASE_MANAGER,
                Position::POSITION_COLLECTOR,
                Position::POSITION_MCO_BILLER,
                Position::POSITION_MCR_BILLER,
                Position::POSITION_MEDICAID_LIAISON,
                Position::POSITION_VENT_MANAGER,
            ],
            Role::ROLE_ADMIN => [
                Position::POSITION_ADBOM,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_ADMISSIONS,
                Position::POSITION_AR_SPECIALIST,
                Position::POSITION_BOM,
                Position::POSITION_CASE_MANAGER,
                Position::POSITION_COLLECTOR,
                Position::POSITION_MCO_BILLER,
                Position::POSITION_MCR_BILLER,
                Position::POSITION_MEDICAID_LIAISON,
                Position::POSITION_VENT_MANAGER,
            ],
        ],
        '8' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BILLER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BILLER,
            ],
        ],
        '9' => [
            Role::ROLE_STAFF => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA
            ],
            Role::ROLE_ADMIN => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA
            ],
        ],
        '17' => [
            Role::ROLE_STAFF => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MEDICAID_SPECIALIST,
            ],
            Role::ROLE_ADMIN => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MEDICAID_SPECIALIST,
            ],
        ],
        '18' => [
            Role::ROLE_STAFF => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MEDICAID_SPECIALIST,
            ],
            Role::ROLE_ADMIN => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MEDICAID_SPECIALIST,
            ],
        ],
        '19' => [
            Role::ROLE_STAFF => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCD_SPECIALIST,
                Position::POSITION_MEDICAID_SPECIALIST,
            ],
            Role::ROLE_ADMIN => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCD_SPECIALIST,
                Position::POSITION_MEDICAID_SPECIALIST,
            ],
        ],
        '22' => [
            Role::ROLE_STAFF => [
                Position::POSITION_ASSISTANT_CLINICAL_STAFF_DEVELOPMENT,
                Position::POSITION_BILLER,
                Position::POSITION_CLINICAL_DIRECTOR,
                Position::POSITION_DIR_OF_CLINICAL_STAFF_DEVELOPMENT,
                Position::POSITION_DIRECTOR_OF_QA,
                Position::POSITION_LIMPH,
                Position::POSITION_PAYROLL,
                Position::POSITION_INTAKE_AUTHORIZATION,
                Position::POSITION_INTAKE_COORDINATOR,
                Position::POSITION_RECRUITER,
                Position::POSITION_SCHEDULER,
                Position::POSITION_QUALITY_ASSURANCE,
                Position::POSITION_AUTHORIZATION_DEPARTMENT,
                Position::POSITION_STATE_DIRECTOR,
                Position::POSITION_CREDENTIALING,
            ],
            Role::ROLE_ADMIN => [
                Position::POSITION_ASSISTANT_CLINICAL_STAFF_DEVELOPMENT,
                Position::POSITION_BILLER,
                Position::POSITION_CLINICAL_DIRECTOR,
                Position::POSITION_DIR_OF_CLINICAL_STAFF_DEVELOPMENT,
                Position::POSITION_DIRECTOR_OF_QA,
                Position::POSITION_LIMPH,
                Position::POSITION_PAYROLL,
                Position::POSITION_INTAKE_AUTHORIZATION,
                Position::POSITION_INTAKE_COORDINATOR,
                Position::POSITION_RECRUITER,
                Position::POSITION_SCHEDULER,
                Position::POSITION_QUALITY_ASSURANCE,
                Position::POSITION_AUTHORIZATION_DEPARTMENT,
                Position::POSITION_STATE_DIRECTOR,
                Position::POSITION_CREDENTIALING,
            ],
        ],
        '23' => [
            Role::ROLE_STAFF => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA
            ],
            Role::ROLE_ADMIN => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA
            ],
        ],
        '24' => [
            Role::ROLE_STAFF  => [
                   Position::POSITION_AUTHORIZATION_SPECIALIST,
                   Position::POSITION_BENEFITS_SPECIALIST,
                   Position::POSITION_COLLECTOR,
                   Position::POSITION_LITIGATION_CLAIMS_SPECIALIST,
                   Position::POSITION_PATIENT_AR_SPECIALIST,
                   Position::POSITION_WORK_COMP_SPECIALIST,
           ],
           Role::ROLE_ADMIN  => [
                   Position::POSITION_AUTHORIZATION_SPECIALIST,
                   Position::POSITION_BENEFITS_SPECIALIST,
                   Position::POSITION_COLLECTOR,
                   Position::POSITION_LITIGATION_CLAIMS_SPECIALIST,
                   Position::POSITION_PATIENT_AR_SPECIALIST,
                   Position::POSITION_WORK_COMP_SPECIALIST,
           ],
       ],
        '28' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA
            ],
        ],
        '29' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA
            ],
        ],
        '30' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '31' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '32' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '33' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '34' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '35' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '36' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_TIER1_BILLER_TEAM_LEAD,
                Position::POSITION_TIER1_BILLER,
                Position::POSITION_TIER2_BILLER,
                Position::POSITION_BOM,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_ADMISSIONS_DIRECTOR,
                Position::POSITION_AR_MANAGER,
                Position::POSITION_AR_SPECIALIST_TIER1,
                Position::POSITION_AR_SPECIALIST_TIER2,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_TIER1_BILLER_TEAM_LEAD,
                Position::POSITION_TIER1_BILLER,
                Position::POSITION_TIER2_BILLER,
                Position::POSITION_BOM,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_ADMISSIONS_DIRECTOR,
                Position::POSITION_AR_MANAGER,
                Position::POSITION_AR_SPECIALIST_TIER1,
                Position::POSITION_AR_SPECIALIST_TIER2,
            ],
        ],
        '37' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '38' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '39' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '40' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '1234' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '41' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA
            ],
        ],
        '42' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '43' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '44' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '45' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '99999' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '46' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '47' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '48' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '49' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '50' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '51' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
        ],
        '52' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '53' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '54' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '55' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '56' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '57' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '58' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
       '59' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '60' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '61' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '62' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '63' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '64' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '65' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '1111' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '66' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '67' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '68' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '69' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '70' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '71' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
        '123' => [
            Role::ROLE_STAFF  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ],
            Role::ROLE_ADMIN  => [
                Position::POSITION_BOM,
                Position::POSITION_BILLER,
                Position::POSITION_ADMINISTRATOR_NHA,
                Position::POSITION_MCR_HMO_BILLER,
                Position::POSITION_TRACKER,
            ]
        ],
    ];

    /**
     * PositionSeeder constructor.
     * @param RoleRepository $roleRepository
     */
    public function __construct(RoleRepository $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(ConsoleOutput $consoleOutput)
    {
        $consoleOutput->writeln('Please, enter company external id:
            Eden Senior Care - external id: 1
            Demo Nursing Home - external id: 12345
            Legacy Healthcare OLD ver 1 - external id: 2
            Doctors of Physical Therapy - external id: 3
            Accolade Healthcare - external id: 4
            Provident Healthcare Management - external id: 5
            Legacy Healthcare OLD ver 2 - external id: 6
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
            $rolesData = $this->getRolesForCompany($consoleOutput);
            $rolesData === false ? : $this->attachCompanyRolePositions($company, $rolesData);
        } else {
            foreach ($this->companiesRolesPositions as $this->externalCompanyId => $rolespositions){
                $company = $this->getCompany($this->externalCompanyId);
                $rolesData = $this->getRolesForCompany($consoleOutput);
                $this->attachCompanyRolePositions($company, $rolesData);
            }
        }
    }

    /**
     * @param $company
     * @param $rolesData
     */
    private function attachCompanyRolePositions($company, $rolesData)
    {
        $rolesPositions = [];
        foreach ($rolesData as $role => $positions) {
            $role = $this->roleRepository->getBy('name', $role);

            $rolesPositions = array_merge($rolesPositions, array_map(function ($item){
                return array_combine(array_map(function($key) {
                        return array_values(['role_id','position_id'])[$key];
                }, array_keys($item)), array_values($item));
            }, Arr::crossJoin([$role->id], Position::whereIn('name', $positions)->pluck('id'))));

//            foreach ($positions as $positionName) {
//                $position = Position::firstWhere('name', $positionName);
//                $rolesPositions[$role->id] = ['position_id' => $position->id];
//            }
        }
        $company->rolePositions()->detach();
        $company->rolePositions()->attach($rolesPositions);
    }

    /**
     * @param ConsoleOutput $consoleOutput
     * @return array|array[]|ArrayAccess|bool|mixed
     */
    private function getRolesForCompany(ConsoleOutput $consoleOutput)
    {
        $companyRoles = Arr::get($this->companiesRolesPositions, $this->externalCompanyId, false);
        if(!$companyRoles){
            $consoleOutput->writeln('Roles absent for this company.
           Use default: 1
           Clear exist positions for company: 2
           To do nothing: 3
        ');
            $answer = readline();

            return $answer == 1 ? $this->companiesRolesPositions['default'] : ($answer == 2 ? [] : false) ;
        }
        return $companyRoles;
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
