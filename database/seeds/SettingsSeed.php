<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Setting;

use Illuminate\Database\Seeder;
use Symfony\Component\Console\Output\ConsoleOutput;
use Illuminate\Support\Arr;

class SettingsSeed extends Seeder
{
    /**
     * @var string
     */
    protected $externalCompanyId = '';

    private $settings = [
        //inbox-sorting
        [
            'category_name' => 'inbox-sorting',
            'name' => 'Due Date, then AR ($)',
            'detail' => '<ul>
              <li><b>Due Date</b>, then by</li>
              <li><b>AR ($)</b>, then by</li>
              <li><b>Resident</b> name, then by</li>
              <li><b>Workflow Task</b> number</li>
            </ul>',
            'state' => true,
            'code' => 1,
        ],
        [
            'category_name' => 'inbox-sorting',
            'name' => 'AR ($), then Due Date',
            'detail' => '<div>
                  <p><b>group 1</b>: <b>overdue</b>  tasks and <b> > $3,000</b>, sorted by:</p>
                  <ul>
                    <li><b>Due Date</b>, then by</li>
                    <li><b>AR ($)</b>, then by</li>
                    <li><b>Resident</b> name, then by</li>
                    <li><b>Workflow Task</b> number</li>
                  </ul>
                </div>
                <div>
                  <p><b>group 2</b>: <b>overdue</b> tasks and <b>no balance</b> (resident related), sorted by:</p>
                  <ul>
                    <li><b>Due Date</b>, then by</li>
                    <li><b>AR ($)</b>, then by</li>
                    <li><b>Resident</b> name, then by</li>
                    <li><b>Workflow Task</b> number</li>
                  </ul>
                </div>
                <div>
                  <p><b>group 3</b>: <b>ontime</b> tasks and <b>> $3,000</b>, sorted by:</p>
                  <ul>
                    <li> <b>Payer</b> (Payers are sorted by the sum of AR ($) for that Payer), then by</li>
                    <li><b>Due Date</b>, then by</li>
                    <li><b>AR ($)</b>, then by</li>
                    <li><b>Resident</b> name, then by</li>
                    <li><b>Workflow Task</b> number</li>
                  </ul>
                </div>
                <div>
                  <p><b>group 4</b>: <b>ontime</b> tasks and <b>no balance</b> (resident related), sorted by:</p>
                  <ul>
                    <li><b>Due Date</b>, then by</li>
                    <li><b>AR ($)</b>, then by</li>
                    <li><b>Resident</b> name, then by</li>
                    <li><b>Workflow Task</b> number</li>
                  </ul>
                </div>
                <div>
                  <p><b>group 5</b>: <b>overdue</b> tasks and <b> < $3,000</b>, sorted by:</p>
                  <ul>
                    <li><b>Due Date</b>, then by</li>
                    <li><b>AR ($)</b>, then by</li>
                    <li><b>Resident</b> name, then by</li>
                    <li><b>Workflow Task</b> number</li>
                  </ul>
                </div>
                <div>
                  <p><b>group 6</b>: <b>ontime</b> tasks and <b> < $3,000</b>, sorted by:</p>
                  <ul>
                    <li><b>Due Date</b>, then by</li>
                    <li><b>AR ($)</b>, then by</li>
                    <li><b>Resident</b> name, then by</li>
                    <li><b>Workflow Task</b> number</li>
                  </ul>
                </div>',
            'state' => false,
            'code' => 2,
        ],
        [
            'category_name' => 'inbox-sorting',
            'name' => 'Resident Name, then Workflow',
            'detail' => '<ul>
              <li><b>Resident Last Name (A to Z)</b>, then by</li>
              <li><b>Due Date</b>, then by</li>
              <li><b>AR ($)</b>, then by</li>
              <li><b>Workflow Task</b> number</li>
            </ul>',
            'state' => false,
            'code' => 3,
        ],
        //ar-aging-sorting
        [
            'category_name' => 'ar-aging-sorting',
            'name' => 'Total AR ($)',
            'detail' => '<div>
                <p>Sort by:</p>
                <ul>
                  <li><b>Total AR ($)</b>, then by</li>
                  <li><b>Resident name</b> (A to Z)</li>
                </ul>
            </div>',
            'state' => true,
            'code' => 4,
        ],
        [
            'category_name' => 'ar-aging-sorting',
            'name' => 'Payer Type, then Payer name, then Resident Name',
            'detail' => '<div>
                <p>Sort by:</p>
                <ul>
                  <li><b>Payer Type</b>, (ordered A to Z, or customize the order with the Payer Type selector), then by</li>
                  <li><b>Payer name</b> (A to Z), then by</li>
                  <li><b>Resident Name</b> (A to Z)</li>
                </ul>
            </div>',
            'state' => false,
            'code' => 5,
        ],
        [
            'category_name' => 'ar-aging-note-counter',
            'name' => 'when a Bucket is paid ($0.00) or has a credit balance (less than $0.00)',
            'detail' => '<p style="font-size: 18px;">
                <b>when a Bucket is paid</b> ($0.00) <b>or has a credit balance</b> (less than $0.00)
            </p>',
            'state' => false,
            'code' => 6
        ],
        [
            'category_name' => 'ar-aging-note-counter',
            'name' => 'when a Bucket is paid ($0.00) but not when it has a credit balance (less then $0.00)',
            'detail' => '<p style="font-size: 18px;">
                <b>when a Bucket is paid</b> ($0.00) but <b>not</b> when it has a credit balance (less than $0.00)
            </p>',
            'state' => true,
            'code' => 7
        ],
        [
            'category_name' => 'ar-aging-bucket-color',
            'name' => 'when a Bucket is paid ($0.00) or has a credit balance less',
            'detail' => '<p style="font-size: 18px;">
                <b>when a Bucket is paid</b> ($0.00) <b>or has a credit balance</b> (less than $0.00)
            </p>',
            'state' => true,
            'code' => 8
        ],
        [
            'category_name' => 'ar-aging-bucket-color',
            'name' => 'when a Bucket is paid ($0.00) but not when it has a credit balance (less then $0.00)',
            'detail' => '<p style="font-size: 18px;">
                <b>when a Bucket is paid</b> ($0.00) <b>but</b> not when it has a credit balance (less then $0.00)
            </p>',
            'state' => false,
            'code' => 9
        ]
    ];

    /**
     * @var array
     */
    private $companiesSettings = [
        '1' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '12345' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '2' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '3' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '4' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '5' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '6' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '8' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '9' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '10' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '11' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '12' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '13' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '14' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '15' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '16' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '17' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '18' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '19' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '20' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '21' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '22' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '23' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '24' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '25' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '26' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '27' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '28' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '29' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '30' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '31' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '32' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '33' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '34' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '35' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '36' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '37' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '38' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '39' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '40' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '41' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '42' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '43' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '44' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '45' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '46' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '99999' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '47' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '48' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '49' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '50' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '51' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '52' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '53' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '54' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '55' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '56' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '57' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '58' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '59' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '60' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '61' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '62' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '63' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '64' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '65' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '66' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '67' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '68' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '69' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '70' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '71' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '1111' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
        '123' => ['setting_codes' => [1, 2, 3, 4, 5, 6, 7, 8, 9]],
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(ConsoleOutput $consoleOutput)
    {
        $consoleOutput->writeln('Please, enter company external id:
            All Companies - external id : 0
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
            Symphony Network (Current): 27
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
        if ($this->externalCompanyId) {
            $company = $this->getCompany($this->externalCompanyId);

            $this->populateCompanySettings($company);
        } else {
            $companies = $this->allCompanies();
            foreach ($companies as $company) {
                $this->populateCompanySettings($company);
            }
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

    /**
     * @return mixed
     */
    private function allCompanies()
    {
        return Company::all();
    }

    /**
     * @param $company
     * @return void
     */
    private function populateCompanySettings($company)
    {
        $this->externalCompanyId = $company->external_id;

        foreach ($this->companiesSettings[$this->externalCompanyId]['setting_codes'] as $settingCode) {
            $settingData = Arr::last($this->settings, function ($settingData) use ($settingCode) {
                return $settingData['code'] == $settingCode;
            });
            $settingData['company_id'] = $company->id;

            $setting = Setting::firstWhere([
                'company_id' => $settingData['company_id'],
                'category_name' => $settingData['category_name'],
                'code' => $settingData['code'],
            ]);

            if ($setting) {
                $setting->update([
                    'name' => $settingData['name'],
                    'detail' => $settingData['detail'],
                ]);
            } else {
                Setting::create($settingData);
            }
        }

        Setting::where(['company_id' => $settingData['company_id']])
            ->whereNotIn('code', $this->companiesSettings[$this->externalCompanyId]['setting_codes'])
            ->delete();

    }
}
