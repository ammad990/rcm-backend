<?php

namespace App\Console\Commands;

use App\Models\Company;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Carbon\Carbon;
use Symfony\Component\Console\Output\ConsoleOutput;

class DevCompanyDataRestore extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'restore:company';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Restore company data';

    private $tables = [
        'settings',
        'support',
        'imports',
        'company_position',
        'company_report',
        'company_role_position',
        'company_task_statuses',
        'workflows',
        'workflow_templates',
        'workflow_development_rules',
        'task_owner_rules',
        'balances',
        'residents',
        'contacts',
        'payers',
        'payer_types',
        'facilities',
        'users',
    ];
    private $relatedTables = [
        [
            'table' => 'balance_badges',
            'relation' => 'balances',
            'field' => 'balance_id',
        ],
        [
            'table' => 'bucket_notes',
            'relation' => 'balances',
            'field' => 'balance_id',
        ],
        [
            'table' => 'bucket_details',
            'relation' => 'balances',
            'field' => 'balance_id',
        ],
        [
            'table' => 'facility_user',
            'relation' => 'facilities',
            'field' => 'facility_id',
        ],
        [
            'table' => 'notes_emr',
            'relation' => 'residents',
            'field' => 'resident_id',
        ],
        [
            'table' => 'role_user',
            'relation' => 'users',
            'field' => 'user_id',
        ],
        [
            'table' => 'tasks',
            'relation' => 'residents',
            'field' => 'resident_id',
        ],
        [
            'table' => 'task_templates',
            'relation' => 'workflow_templates',
            'field' => 'workflow_template_id',
        ],
    ];
    private $throughRelatedTables = [
        [
            'table' => 'logs',
            'first_relation' => 'tasks',
            'first_field' => 'task_id',
            'second_relation' => 'residents',
            'second_first_field' => 'resident_id',
        ]
    ];
    private $morphManyRelatedTables = [
        [
        'table' => 'change_logs',
        'able' => [
                [
                    'type' => "App\WorkflowTemplate",
                    'first_relation' => 'workflow_templates',
                ],
                [
                    'type' => 'App\TaskTemplate',
                    'first_relation' => 'task_templates',
                    'second_relation' => 'workflow_templates',
                    'second_first_field' => 'workflow_template_id',
                ],
                [
                    'type' => 'App\TaskOwnerRule',
                    'first_relation' => 'task_owner_rules',
                    'second_relation' => 'users',
                    'second_first_field' => 'editor_id',
                ],
            ],
            'relation_type_column' => 'eventable_type',
            'relation_id_column' => 'eventable_id',
        ],
        [
        'table' => 'notes',
            'able' => [
                [
                    'type' => 'App\Task',
                    'first_relation' => 'tasks',
                    'second_relation' => 'residents',
                    'second_first_field' => 'resident_id',
                ],
                [
                    'type' => 'App\Resident',
                    'first_relation' => 'residents',
                ],
                [
                    'type' => 'App\Balance',
                    'first_relation' => 'balances',
                ],
            ],
            'relation_type_column' => 'notable_type',
            'relation_id_column' => 'notable_id',
        ]
    ];

    protected $company_id;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(ConsoleOutput $consoleOutput)
    {
        $consoleOutput->writeln('Please, enter company external id:
            Eden Senior Care - external id: 1
            Demo Nursing Home - external id: 12345
            Legacy Healthcare - external id: 2
            Doctors of Physical Therapy - external id: 3
            Accolade Healthcare - external id: 4');
        $externalCompanyId = readline();
        $this->company_id = $this->getCompany($externalCompanyId)->id;

        if($this->company_id){
            $consoleOutput->writeln('Please, enter action:
            to create company dump - create
            to clean company data - clean');
            $action = readline();
            if($action == 'create'){
                $this->createCompanyDump();
            } elseif($action == 'clean'){
//                DB::transaction(function () {
                    $this->cleanCompanyData();
//                });
            }
        }
        return 0;
    }

    private function cleanCompanyData()
    {
        foreach ($this->morphManyRelatedTables as $tableData) {
            $this->deleteByMorphManyRelatedTables($tableData, 'company_id', $this->company_id);
        }
        foreach ($this->throughRelatedTables as $tableData) {
            $this->deleteThroughRelatedTables($tableData, 'company_id', $this->company_id);
        }
        foreach ($this->relatedTables as $tableData){
            $this->deleteByRelationTable($tableData, 'company_id', $this->company_id);
        }
        foreach ($this->tables as $table){
            $this->deleteByTable($table, 'company_id', $this->company_id);
        }
//        $this->deleteByTable('companies', 'id', $this->company_id);
    }

    private function createCompanyDump()
    {
        $results = DB::select( DB::raw("select version()") );
        $mysql_version =  $results[0]->{'version()'};

        $sqlScript = "
        -- ------------------------------------------------------
        -- Server version	".$mysql_version."

        /*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
        /*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
        /*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
        /*!40101 SET NAMES utf8 */;
        /*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
        /*!40103 SET TIME_ZONE='+00:00' */;
        /*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
        /*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
        /*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
        /*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
        SET FOREIGN_KEY_CHECKS=0;
        ";

//        $sqlScript = $this->selectByTable($sqlScript, 'companies', 'id', $this->company_id);

        foreach ($this->tables as $table){
            $sqlScript = $this->selectByTable($sqlScript, $table, 'company_id', $this->company_id);
        }
        foreach ($this->relatedTables as $tableData){
            $sqlScript = $this->selectByRelationTable($sqlScript, $tableData, 'company_id', $this->company_id);
        }
        foreach ($this->throughRelatedTables as $tableData) {
            $sqlScript = $this->selectThroughRelatedTables($sqlScript, $tableData, 'company_id', $this->company_id);
        }
        foreach ($this->morphManyRelatedTables as $tableData) {
            $sqlScript = $this->selectByMorphManyRelatedTables($sqlScript, $tableData, 'company_id', $this->company_id);
        }

        $sqlScript .= "
            SET FOREIGN_KEY_CHECKS=1;
            /*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;
            /*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
            /*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
            /*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
            /*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
            /*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
            /*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
            /*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

            -- Dump completed on ".Carbon::now()->format('Y-m-d H:i:s');

        file_put_contents("dump_company_".$this->company_id.".sql", $sqlScript);
    }

    /**
     * @param $sqlScript
     * @param $tableName
     * @param $whereField
     * @param $whereValue
     * @return string
     */
    private function selectByTable($sqlScript, $tableName, $whereField, $whereValue)
    {
        $tableData = DB::table($tableName)->where($whereField, $whereValue)->get();

        return $this->generateSqlScriptQueries($tableData, $tableName, $sqlScript);
    }

    /**
     * @param $tableName
     * @param $whereField
     * @param $whereValue
     * @return string
     */
    private function deleteByTable($tableName, $whereField, $whereValue)
    {   dump($tableName);
        DB::table($tableName)->where($whereField, $whereValue)->delete();
    }

    /**
     * @param $sqlScript
     * @param $tableInfo
     * @param $whereField
     * @param $whereValue
     * @return string
     */
    private function selectByRelationTable($sqlScript, $tableInfo, $whereField, $whereValue)
    {
        $tableData = DB::table($tableInfo['table'])
            ->select($tableInfo['table'].'.*')
            ->join($tableInfo['relation'], $tableInfo['table'].'.'.$tableInfo['field'], '=', $tableInfo['relation'].'.id')
            ->where($tableInfo['relation'].'.'.$whereField, $whereValue)->get();

        return $this->generateSqlScriptQueries($tableData, $tableInfo['table'], $sqlScript);
    }

    /**
     * @param $tableInfo
     * @param $whereField
     * @param $whereValue
     * @return string
     */
    private function deleteByRelationTable($tableInfo, $whereField, $whereValue)
    {   dump($tableInfo['table']);
        DB::table($tableInfo['table'])
            ->join($tableInfo['relation'], $tableInfo['table'].'.'.$tableInfo['field'], '=', $tableInfo['relation'].'.id')
            ->where($tableInfo['relation'].'.'.$whereField, $whereValue)
            ->delete();
    }

    /**
     * @param $sqlScript
     * @param $tableInfo
     * @param $whereField
     * @param $whereValue
     * @return string
     */
    private function selectThroughRelatedTables($sqlScript, $tableInfo, $whereField, $whereValue)
    {
        $tableData = DB::table($tableInfo['table'])
            ->select($tableInfo['table'].'.*')
            ->join($tableInfo['first_relation'], $tableInfo['table'].'.'.$tableInfo['first_field'], '=', $tableInfo['first_relation'].'.id')
            ->join($tableInfo['second_relation'], $tableInfo['first_relation'].'.'.$tableInfo['second_first_field'], '=', $tableInfo['second_relation'].'.id')
            ->where($tableInfo['second_relation'].'.'.$whereField, $whereValue)->get();
        return $this->generateSqlScriptQueries($tableData, $tableInfo['table'], $sqlScript);
    }

    /**
     * @param $tableInfo
     * @param $whereField
     * @param $whereValue
     * @return string
     */
    private function deleteThroughRelatedTables($tableInfo, $whereField, $whereValue)
    {   dump($tableInfo['table']);
        DB::table($tableInfo['table'])
            ->join($tableInfo['first_relation'], $tableInfo['table'].'.'.$tableInfo['first_field'], '=', $tableInfo['first_relation'].'.id')
            ->join($tableInfo['second_relation'], $tableInfo['first_relation'].'.'.$tableInfo['second_first_field'], '=', $tableInfo['second_relation'].'.id')
            ->where($tableInfo['second_relation'].'.'.$whereField, $whereValue)
            ->delete();
    }

    /**
     * @param $sqlScript
     * @param $tableInfo
     * @param $whereField
     * @param $whereValue
     * @return string
     */
    private function selectByMorphManyRelatedTables($sqlScript, $tableInfo, $whereField, $whereValue)
    {
        foreach ($tableInfo['able'] as $able){
            $tableData = DB::table($tableInfo['table'])
                ->select($tableInfo['table'].'.*')

                ->join($able['first_relation'], $tableInfo['table'].'.'.$tableInfo['relation_id_column'], '=', $able['first_relation'].'.id');
            if(Arr::has($able, 'second_relation')){
                $tableData->join($able['second_relation'], $able['first_relation'].'.'.$able['second_first_field'], '=', $able['second_relation'].'.id')
                ->where([
                    $able['second_relation'].'.'.$whereField => $whereValue,
                    $tableInfo['table'].'.'.$tableInfo['relation_type_column'] => $able['type'],
                ]);
            } else {
                $tableData->where([
                    $able['first_relation'].'.'.$whereField => $whereValue,
                    $tableInfo['table'].'.'.$tableInfo['relation_type_column'] => $able['type'],
                ]);
            }
            $tableData = $tableData->get();
            $sqlScript = $this->generateSqlScriptQueries($tableData, $tableInfo['table'], $sqlScript);
        }

         return  $sqlScript;
    }

    /**
     * @param $tableInfo
     * @param $whereField
     * @param $whereValue
     * @return string
     */
    private function deleteByMorphManyRelatedTables($tableInfo, $whereField, $whereValue)
    {
        foreach ($tableInfo['able'] as $able){
            dump($tableInfo['table']);
            $tableData = DB::table($tableInfo['table'])
                ->join($able['first_relation'], $tableInfo['table'].'.'.$tableInfo['relation_id_column'], '=', $able['first_relation'].'.id');
            if(Arr::has($able, 'second_relation')){
                $tableData->join($able['second_relation'], $able['first_relation'].'.'.$able['second_first_field'], '=', $able['second_relation'].'.id')
                    ->where([
                        $able['second_relation'].'.'.$whereField => $whereValue,
                        $tableInfo['table'].'.'.$tableInfo['relation_type_column'] => $able['type'],
                    ]);
            } else {
                $tableData->where([
                    $able['first_relation'].'.'.$whereField => $whereValue,
                    $tableInfo['table'].'.'.$tableInfo['relation_type_column'] => $able['type'],
                ]);
            }
            $tableData->delete();
        }
    }

    /**
     * @param $tableData
     * @param $tableName
     * @param $sqlScript
     * @return string
     */
    private function generateSqlScriptQueries($tableData, $tableName, $sqlScript)
    {
        if($tableData->count()){
            $sqlScript .= "
            --
            -- Dumping data for table `".$tableName."`
            --

            LOCK TABLES `".$tableName."` WRITE;
            /*!40000 ALTER TABLE `".$tableName."` DISABLE KEYS */;";
            $countRows = $tableData->count();

            $sql = "";

            $tableData->each(function ($item, $key) use (&$sql, $tableName, &$sqlScript, $countRows){
                $key == 0 || strlen($sql)> 3000000 ? $sql = "INSERT INTO `".$tableName."` VALUES" : null;
                $sql .= "(". implode(',',
                        array_map(function($val){ return is_string($val) ?
                            sprintf("'%s'", addslashes($val)) : (is_null($val) ? sprintf("NULL", $val) : $val) ;},
                        array_values ((array)$item)));
                $key == $countRows -1 || strlen($sql)> 3000000 ? $sqlScript .= $sql.");\n" : $sql .= "),";
            });
            $sqlScript .= "/*!40000 ALTER TABLE `".$tableName."` ENABLE KEYS */;
            UNLOCK TABLES;\n";
        }
        return $sqlScript;
    }

    /**
     * @param $externalCompanyId
     * @return mixed
     */
    private function getCompany($externalCompanyId)
    {
        return Company::where('external_id', $externalCompanyId)->firstOrFail();
    }
}


//SET @company_id = id;
//
//SELECT count(*) FROM `settings`;
//SELECT count(*) FROM `settings` WHERE `company_id`=@company_id;
//
//SELECT count(*) FROM `support`;
//SELECT count(*) FROM `support` WHERE `company_id`= @company_id;
//
//SELECT count(*) FROM `company_position`;
//SELECT count(*) FROM `company_position` WHERE `company_id`= @company_id;
//
//SELECT count(*) FROM `company_report`;
//SELECT count(*) FROM `company_report` WHERE `company_id`= @company_id;
//
//SELECT count(*) FROM `company_role_position`;
//SELECT count(*) FROM `company_role_position` WHERE `company_id`= @company_id;
//
//
//SELECT count(*) FROM `company_task_statuses`;
//SELECT count(*) FROM `company_task_statuses` WHERE `company_id`= @company_id;
//
//SELECT count(*) FROM `workflow_templates`;
//SELECT count(*) FROM `workflow_templates` WHERE `company_id`= @company_id;
//
//SELECT count(*) FROM `workflow_development_rules`;
//SELECT count(*) FROM `workflow_development_rules` WHERE `company_id` = @company_id;
//
//SELECT count(*) FROM `task_owner_rules`;
//SELECT count(*) FROM `task_owner_rules` WHERE `company_id` = @company_id;
//
//SELECT count(*) FROM `residents`;
//SELECT count(*) FROM `residents` WHERE `company_id` = @company_id;
//
//SELECT count(*) FROM `facilities`;
//SELECT count(*) FROM `facilities` WHERE `company_id` = @company_id;
//
//SELECT count(*) FROM `users`;
//SELECT count(*) FROM `users` WHERE `company_id` = @company_id;
//
//
//SELECT count(*) FROM `role_user` ;
//SELECT count(*) FROM `role_user` JOIN users ON role_user.user_id = users.id WHERE users.company_id = @company_id;
//
//SELECT count(*) FROM `task_templates`;
//SELECT count(*) FROM `task_templates` JOIN workflow_templates ON task_templates.workflow_template_id = workflow_templates.id WHERE workflow_templates.company_id = @company_id;
//
//SELECT count(*) FROM `facility_user`;
//SELECT count(*) FROM `facility_user` JOIN facilities ON facility_user.facility_id = facilities.id WHERE facilities.company_id = @company_id;
//
//SELECT count(*) FROM `change_logs`;
//SELECT count(*) FROM `change_logs` JOIN users ON change_logs.editor_id = users.id WHERE users.company_id = @company_id;
//
//SELECT count(*) FROM `imports`;
//SELECT count(*) FROM `imports` WHERE `company_id` = @company_id;
//
//SELECT count(*) FROM workflows;
//SELECT count(*) FROM workflows WHERE company_id = @company_id;
//
//SELECT count(*) FROM balances;
//SELECT count(*) FROM balances WHERE company_id = @company_id;
//
//SELECT count(*) FROM contacts;
//SELECT count(*) FROM contacts WHERE company_id = @company_id;
//
//SELECT count(*) FROM payers;
//SELECT count(*) FROM payers WHERE company_id = @company_id;
//
//SELECT count(*) FROM payer_types;
//SELECT count(*) FROM payer_types WHERE company_id = @company_id;
//
//SELECT count(*) FROM `balance_badges`;
//SELECT count(*) FROM `balance_badges` JOIN balances ON balances.id = balance_badges.balance_id where balances.company_id = @company_id;
//
//
//SELECT count(*) FROM bucket_notes;
//SELECT count(*) FROM `bucket_notes`  JOIN balances ON balances.id = bucket_notes.balance_id where balances.company_id = @company_id;
//
//SELECT count(*) FROM `notes_emr`;
//SELECT count(*) FROM `notes_emr` JOIN residents on residents.id=notes_emr.resident_id WHERE residents.company_id = @company_id;
//
//SELECT count(*) FROM `bucket_details`;
//SELECT count(*) FROM `bucket_details` JOIN balances on balances.id=bucket_details.balance_id WHERE balances.company_id = @company_id;
//
//SELECT count(*) FROM `tasks`;
//SELECT count(*) FROM `tasks` JOIN  residents on residents.id=tasks.resident_id WHERE residents.company_id = @company_id;
//
//SELECT count(*) FROM `logs`;
//SELECT count(*) FROM `logs`  JOIN tasks on tasks.id=logs.task_id JOIN residents on residents.id = tasks.resident_id WHERE residents.company_id = @company_id;
//
//SELECT count(*) FROM `notes`;
//SELECT count(*) FROM `notes` JOIN tasks on tasks.id=notes.`notable_id` JOIN residents on residents.id = tasks.resident_id WHERE residents.company_id = @company_id and `notable_type` ='App\\Task';
//SELECT count(*) FROM `notes` JOIN residents on residents.id=notes.`notable_id`  WHERE residents.company_id = @company_id and `notable_type` ='App\\Resident';
//SELECT count(*) FROM `notes` JOIN balances on balances.id=notes.`notable_id` WHERE balances.company_id = @company_id and `notable_type` ='App\\Balances';
