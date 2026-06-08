<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        Commands\ImportARAgingReport::class,
        Commands\ImportARAgingKleinReport::class,
        Commands\ImportActionSummaryReport::class,
        Commands\ImportDetailedCensusReport::class,
        Commands\ImportPayerSetupInformationReport::class,
        Commands\ImportResidentInsuranceSetupReport::class,
        Commands\ImportARbyPayerCategoryandPayerReport::class,
        Commands\ImportAppointmentAnalysisReport::class,
        Commands\ImportEligibilityTransactionHistoryReport::class,
        Commands\ImportFacilityAddressReport::class,
        Commands\ImportARAgingHealthpacReport::class,
        Commands\ImportCentralReachReceivablesWithDefaultBucketsReport::class,
        Commands\ImportCentralReachContactsReport::class,
        Commands\ImportCentralReachReceivablesWithBucketsByDateOfService::class,
        Commands\TasksDueDateReminder::class,
        Commands\DevUpdateDemoTasksDueDate::class,
        Commands\StatisticsNotificationCommand::class,
        Commands\BalanceBucketsReverse::class,
        Commands\ImportKleinCensusReportCommand::class,
        Commands\ImportCentralReachAuthorizationReport::class,
        Commands\ImportPCCUBClaimsStuckInTrialsCommand::class,
        Commands\RejectedClaims::class,
        Commands\RejectedClaims2::class,
        Commands\WorkflowTemplateRuleActionSummaryCommand::class,
        Commands\ImportPCCUBClaimsInEditSubmitCommand::class,
        Commands\ImportPCCUBClaimsNotGeneratedCommand::class,
        Commands\ImportARAging24Report::class,
        Commands\ImportResidentListReport::class,
        Commands\ImportEmrNotesReport::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
         $schedule->command('import:ArAgingReport')->everyMinute();
         $schedule->command('import:ArAgingKleinReport')->everyMinute();
         $schedule->command('import:HealthpacTransformARAgingReport')->everyMinute();
         $schedule->command('import:ActionSummaryReport')->everyMinute();
         $schedule->command('import:DetailedCensusReport')->everyMinute();
         $schedule->command('import:PayerSetupInformationReport')->everyMinute();
         $schedule->command('import:ResidentInsuranceSetupReport')->everyMinute();
         $schedule->command('import:ARbyPayerCategoryandPayerReport')->everyMinute();
         $schedule->command('import:AppointmentAnalysisReport')->everyMinute();
         $schedule->command('import:CentralReachReceivableReport')->everyMinute();
         $schedule->command('import:CentralReachContactsReport')->everyMinute();
         $schedule->command('import:FacilityAddressReport')->hourly();
         $schedule->command('import:CentralReachReceivableReportByDateOfService')->everyMinute();
         $schedule->command('import:KleinCensusReport')->everyMinute();
         $schedule->command('import:CentralReachAuthorizationReport')->everyMinute();
         $schedule->command('import:PCCUBClaimsStuckInTrialsReport')->everyMinute();
         $schedule->command('import:PCCUBClaimsInEditSubmitReport')->everyMinute();
         $schedule->command('import:PCCUBClaimsNotGeneratedReport')->everyMinute();
         $schedule->command('import:EmrNotesReport')->everyMinute();
//         $schedule->command('import:EligibilityTransactionHistoryReport')->dailyAt('05:00');

         $schedule->command('remind:TasksDueDate')->dailyAt('13:00');
         $schedule->command('update:DemoTasksDueDate')->daily();
         $schedule->command('send:statistics')->dailyAt('11:00');
         $schedule->command('passport:purge')->daily();
         $schedule->command('trigger:RejectedClaims2')->weeklyOn(5, '6:00');
         $schedule->command('trigger:RejectedClaims')->weekdays()->dailyAt('6:00');
         $schedule->command('trigger:MonthlyReminderAging')->monthlyOn(1, '6:00');
         $schedule->command('trigger:LtcReport')->weeklyOn(1, '6:00');
         $schedule->command('trigger:AREndOfMonth')->monthly();
         $schedule->command('trigger:MonthlyReminderBilling')->monthlyOn(1, '6:00');
         $schedule->command('trigger:ActionSummaryWorkflow')->weekdays()->dailyAt('6:00');
         $schedule->command('trigger:TuesdayReminders')->weeklyOn(1, '19:00');
         $schedule->command('import:ArAging24Report')->everyMinute();
         $schedule->command('import:ResidentListReport')->everyMinute();
         $schedule->command('trigger:PatientRoaster')->monthly()->mondays()->at("6:00")
            ->when(function () {
                //Check if first monday of every month then run job otherwise skip
                return Carbon::parse('first monday of this month')->format("Y-m-d") == Carbon::now()->format('Y-m-d');
            });
        $schedule->command('trigger:BiWeeklyReminder')->twiceMonthly(1, 15, '6:00');
        $schedule->command('trigger:AllureBiWeeklyReminder')->twiceMonthly(1, 15, '6:00');
         // Remove temporary filter
        $schedule->command('remove:temporary-filter')->daily();
        $schedule->command('trigger:MonthlyResidentRoaster')->monthlyOn(5, '8:00');
        $schedule->command('trigger:WeeklyMediFiles')->weeklyOn(2, '9:00');
        $schedule->command('trigger:MonthlyMVP')->monthlyOn(5, '8:00');
        $schedule->command('trigger:GeneralStatement')->monthlyOn(25, '4:00');
        $schedule->command('trigger:MonthlyPremiumCheck')->monthlyOn(1, '6:00');
        $schedule->command('trigger:BucketDatabaseValues --param=')->dailyAt('6:00');
        $schedule->command('trigger:BucketDatabaseValues --param=588')->monthlyOn(3, '9:00')->timezone('America/New_York');
        $schedule->command('trigger:BucketDatabaseValues --param=639')->monthlyOn(3, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 639.');
        });
        $schedule->command('trigger:BucketDatabaseValues --param=684')->monthlyOn(3, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 684.');
        });
        $schedule->command('trigger:HmoPrep')->monthlyOn(28, '6:00')->timezone('America/New_York');
        $schedule->command('trigger:BucketDatabaseValues --param=589')->monthlyOn(15, '9:00')->timezone('America/New_York');
        $schedule->command('trigger:BucketDatabaseValues --param=640')->monthlyOn(15, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 640.');
        });
        $schedule->command('trigger:BucketDatabaseValues --param=655')->monthlyOn(15, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 655.');
        });
        $schedule->command('trigger:BucketDatabaseValues --param=669')->monthlyOn(3, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 669.');
        });
        $schedule->command('trigger:PrivatePay')->monthlyOn(20, '6:00')->timezone('America/New_York');
        $schedule->command('trigger:FacilityTrigger --companyCode=27 --templateCode=595')
        ->monthly()
        ->mondays()
        ->at("6:00")
        ->timezone('America/New_York')
        ->when(function () {
            // Check if today is first Monday in Eastern Standard Time (EST)
             return Carbon::parse('first monday of this month')->format("Y-m-d") == Carbon::now('America/New_York')->format('Y-m-d');
        });
        $schedule->command('trigger:FacilityTrigger --companyCode=57 --templateCode=829')
        ->monthly()
        ->mondays()
        ->at("00:00")
        ->when(function () {
            $now = Carbon::now();
            $timezone = 'America/Chicago'; // CST
            // Check if today is greater than 9/31/2024
            $currentDateCST = $now->copy()->timezone($timezone);
            $cutOffDate = Carbon::create(2024, 9, 30, 0, 0, 0, $timezone);
            if ($currentDateCST->greaterThan($cutOffDate)) {
                // Check if today is first Monday in (CST)
                return Carbon::parse('first monday of this month', $timezone)->format("Y-m-d") == $currentDateCST->format('Y-m-d');
            }
        });
        $schedule->command('trigger:FacilityTrigger --companyCode=27 --templateCode=596')
        ->monthly()
        ->mondays()
        ->at("6:00")
        ->timezone('America/New_York')
        ->when(function () {
            // Check if today is first Monday in Eastern Standard Time (EST)
             return Carbon::parse('first monday of this month')->format("Y-m-d") == Carbon::now('America/New_York')->format('Y-m-d');
        });
        $schedule->command('trigger:FacilityTrigger --companyCode=27 --templateCode=598')
        ->monthly()
        ->mondays()
        ->at("6:00")
        ->timezone('America/New_York')
        ->when(function () {
            // Check if today is first Monday in Eastern Standard Time (EST)
             return Carbon::parse('first monday of this month')->format("Y-m-d") == Carbon::now('America/New_York')->format('Y-m-d');
        });
        $schedule->command('trigger:FacilityTrigger --companyCode=27 --templateCode=599')
        ->monthlyOn(2, '6:00')
        ->timezone('America/New_York');
        $schedule->command('trigger:FacilityTrigger --companyCode=27 --templateCode=600')
        ->monthlyOn(4, '6:00')
        ->timezone('America/New_York');
        $schedule->command('trigger:FacilityTrigger --companyCode=27 --templateCode=602')
        ->monthlyOn(10, '6:00')
        ->timezone('America/New_York');
        $schedule->command('trigger:FacilityTrigger --companyCode=27 --templateCode=601')
        ->monthlyOn(5, '6:00')
        ->timezone('America/New_York');
        $schedule->command('trigger:FacilityTrigger --companyCode=27 --templateCode=603')
        ->monthlyOn(28, '6:00')
        ->timezone('America/New_York');
        $schedule->command('trigger:FacilityTrigger --companyCode=36 --templateCode=609')
        ->quarterly()->at('6:00');
        $schedule->command('trigger:FacilityTrigger --companyCode=51 --templateCode=604')
        ->monthly()
        ->mondays()
        ->at("6:00")
        ->timezone('America/New_York')
        ->when(function () {
            // Check if it's the first or second Monday of the month
            $currentDate = Carbon::now();
            $firstMonday = Carbon::parse('first monday of this month');
            $secondMonday = $firstMonday->copy()->addWeek();
            $firstMonday = $firstMonday->format("Y-m-d");
            $secondMonday = $secondMonday->format("Y-m-d");
            $today = $currentDate->format('Y-m-d');
            if($today == $firstMonday || $today == $secondMonday){
                return true;
            }
            return false;
        })->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 604');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=44 --templateCode=641')->monthlyOn(20, '6:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 641');
        });
        $schedule->command('trigger:FacilityTrigger --companyCode=59 --templateCode=834')
        ->monthly()
        ->mondays()
        ->at("00:00")
        ->when(function () {
            $now = Carbon::now();
            $timezone = 'America/Chicago';
            $currentDateCST = $now->copy()->timezone($timezone);
            // Check if today is first Monday in (CST)
            return Carbon::parse('first monday of this month', $timezone)->format("Y-m-d") == $currentDateCST->format('Y-m-d');
        })->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 834');
        });
        $schedule->command('trigger:FacilityTrigger --companyCode=44 --templateCode=642')
        ->monthly()
        ->mondays()
        ->at("6:00")
        ->timezone('America/New_York')
        ->when(function () {
            // Check if today is first Monday in Eastern Standard Time (EST)
             return Carbon::parse('first monday of this month')->format("Y-m-d") == Carbon::now('America/New_York')->format('Y-m-d');
        })->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 642');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=44 --templateCode=643')
        ->monthly()
        ->mondays()
        ->at("6:00")
        ->timezone('America/New_York')
        ->when(function () {
            // Check if today is first Monday in Eastern Standard Time (EST)
             return Carbon::parse('first monday of this month')->format("Y-m-d") == Carbon::now('America/New_York')->format('Y-m-d');
        })->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 643');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=44 --templateCode=644')
        ->monthly()
        ->mondays()
        ->at("6:00")
        ->timezone('America/New_York')
        ->when(function () {
            // Check if today is first Monday in Eastern Standard Time (EST)
             return Carbon::parse('first monday of this month')->format("Y-m-d") == Carbon::now('America/New_York')->format('Y-m-d');
        })->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 644');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=44 --templateCode=645')
        ->monthlyOn(2, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 645');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=44 --templateCode=646')
        ->monthlyOn(4, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 646');
        });
        $schedule->command('trigger:FacilityTrigger --companyCode=60 --templateCode=836')
        ->monthly()
        ->mondays()
        ->at("00:00")
        ->when(function () {
            $now = Carbon::now();
            $timezone = 'America/Chicago';
            $currentDateCST = $now->copy()->timezone($timezone);
            // Check if today is first Monday in (CST)
            return Carbon::parse('first monday of this month', $timezone)->format("Y-m-d") == $currentDateCST->format('Y-m-d');
        })->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 834');
        });
        $schedule->command('trigger:FacilityTrigger --companyCode=44 --templateCode=647')
        ->monthlyOn(5, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 647');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=44 --templateCode=648')
        ->monthlyOn(10, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 648');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=44 --templateCode=649')
        ->monthlyOn(28, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 649');
        });
        $schedule->command('run:TaskTemplateTriggerRules --param=')->hourly()->onFailure(function () {
            Log::info('Failed to execute TaskTemplateTriggerRules');
        });

        $schedule->command('trigger:BucketDatabaseValues --param=654')->monthlyOn(3, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 654.');
        });

        $schedule->command('trigger:BucketDatabaseValues --param=655')->monthlyOn(15, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 655.');
        });

        $schedule->command('trigger:BucketDatabaseValues --param=670')->monthlyOn(15, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 670.');
        });

        $schedule->command('trigger:BucketDatabaseValues --param=685')->monthlyOn(15, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 685.');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=50 --templateCode=656')->monthlyOn(20, '6:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 656');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=50 --templateCode=657')
        ->monthly()
        ->mondays()
        ->at("6:00")
        ->timezone('America/New_York')
        ->when(function () {
            // Check if today is first Monday in Eastern Standard Time (EST)
             return Carbon::parse('first monday of this month')->format("Y-m-d") == Carbon::now('America/New_York')->format('Y-m-d');
        })->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 657');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=50 --templateCode=658')
        ->monthly()
        ->mondays()
        ->at("6:00")
        ->timezone('America/New_York')
        ->when(function () {
            // Check if today is first Monday in Eastern Standard Time (EST)
             return Carbon::parse('first monday of this month')->format("Y-m-d") == Carbon::now('America/New_York')->format('Y-m-d');
        })->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 658');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=50 --templateCode=659')
        ->monthly()
        ->mondays()
        ->at("6:00")
        ->timezone('America/New_York')
        ->when(function () {
            // Check if today is first Monday in Eastern Standard Time (EST)
             return Carbon::parse('first monday of this month')->format("Y-m-d") == Carbon::now('America/New_York')->format('Y-m-d');
        })->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 659');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=50 --templateCode=660')
        ->monthlyOn(2, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 660');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=50 --templateCode=661')
        ->monthlyOn(4, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 661');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=50 --templateCode=662')
        ->monthlyOn(5, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 662');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=50 --templateCode=663')
        ->monthlyOn(10, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 663');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=50 --templateCode=664')
        ->monthlyOn(28, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 664');
        });
        /*
        *Scheduler for 43
        *Company Symphony RCM (Legacy, Momentum)
        */

        $schedule->command('trigger:FacilityTrigger --companyCode=43 --templateCode=688')->monthlyOn(20, '6:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 688');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=43 --templateCode=689')
        ->monthly()
        ->mondays()
        ->at("6:00")
        ->timezone('America/New_York')
        ->when(function () {
            // Check if today is first Monday in Eastern Standard Time (EST)
             return Carbon::parse('first monday of this month')->format("Y-m-d") == Carbon::now('America/New_York')->format('Y-m-d');
        })->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 689');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=43 --templateCode=690')
        ->monthly()
        ->mondays()
        ->at("6:00")
        ->timezone('America/New_York')
        ->when(function () {
            // Check if today is first Monday in Eastern Standard Time (EST)
             return Carbon::parse('first monday of this month')->format("Y-m-d") == Carbon::now('America/New_York')->format('Y-m-d');
        })->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 690');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=43 --templateCode=691')
        ->monthly()
        ->mondays()
        ->at("6:00")
        ->timezone('America/New_York')
        ->when(function () {
            // Check if today is first Monday in Eastern Standard Time (EST)
             return Carbon::parse('first monday of this month')->format("Y-m-d") == Carbon::now('America/New_York')->format('Y-m-d');
        })->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 691');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=43 --templateCode=692')
        ->monthlyOn(2, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 692');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=43 --templateCode=693')
        ->monthlyOn(4, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 693');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=43 --templateCode=694')
        ->monthlyOn(5, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 694');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=43 --templateCode=695')
        ->monthlyOn(10, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 695');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=43 --templateCode=696')
        ->monthlyOn(28, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 696');
        });
        /*
        *Scheduler for 51
        *Company Paradigm Healthcare
        */

        $schedule->command('trigger:FacilityTrigger --companyCode=51 --templateCode=672')->monthlyOn(20, '6:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 672');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=51 --templateCode=673')
        ->monthly()
        ->mondays()
        ->at("6:00")
        ->timezone('America/New_York')
        ->when(function () {
            // Check if today is first Monday in Eastern Standard Time (EST)
             return Carbon::parse('first monday of this month')->format("Y-m-d") == Carbon::now('America/New_York')->format('Y-m-d');
        })->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 673');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=51 --templateCode=674')
        ->monthly()
        ->mondays()
        ->at("6:00")
        ->timezone('America/New_York')
        ->when(function () {
            // Check if today is first Monday in Eastern Standard Time (EST)
             return Carbon::parse('first monday of this month')->format("Y-m-d") == Carbon::now('America/New_York')->format('Y-m-d');
        })->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 674');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=51 --templateCode=675')
        ->monthlyOn(2, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 675');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=51 --templateCode=676')
        ->monthlyOn(4, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 676');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=51 --templateCode=677')
        ->monthlyOn(5, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 677');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=51 --templateCode=678')
        ->monthlyOn(10, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 678');
        });

        $schedule->command('trigger:FacilityTrigger --companyCode=51 --templateCode=679')
        ->monthlyOn(28, '6:00')
        ->timezone('America/New_York')
        ->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 679');
        });
        //Non Billed - HMO (No color)
        $schedule->command('trigger:BucketDatabaseValues --param=698')->monthlyOn(15, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 698');
        });
        $schedule->command('trigger:BucketDatabaseValues --param=702')->monthlyOn(15, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 702');
        });
        $schedule->command('trigger:BucketDatabaseValues --param=701')->monthlyOn(15, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 701');
        });
        $schedule->command('trigger:BucketDatabaseValues --param=699')->monthlyOn(15, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 699');
        });
        $schedule->command('trigger:BucketDatabaseValues --param=700')->monthlyOn(15, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 700');
        });

        $schedule->command('trigger:BucketDatabaseValues --param=734')->monthlyOn(15, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 734.');
        });

        $schedule->command('trigger:BucketDatabaseValues --param=735')->monthlyOn(15, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 735.');
        });

        $schedule->command('trigger:BucketDatabaseValues --param=736')->monthlyOn(15, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 736.');
        });

        $schedule->command('trigger:BucketDatabaseValues --param=737')->monthlyOn(15, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 737.');
        });

        $schedule->command('trigger:BucketDatabaseValues --param=738')->monthlyOn(15, '9:00')->timezone('America/New_York')->onFailure(function () {
            Log::info('Failed to execute BucketDatabaseValues update for template code 738.');
        });
        $schedule->command('trigger:FacilityTrigger --companyCode=58 --templateCode=838')
        ->monthly()
        ->mondays()
        ->at("00:00")
        ->when(function () {
            $now = Carbon::now();
            $timezone = 'America/Chicago';
            $currentDateCST = $now->copy()->timezone($timezone);
            // Check if today is first Monday in (CST)
            return Carbon::parse('first monday of this month', $timezone)->format("Y-m-d") == $currentDateCST->format('Y-m-d');
        })->onFailure(function () {
            Log::info('Failed to execute FacilityTrigger update for template code 838');
        });

        $schedule->command('trigger:BucketDatabaseValues --param=997')
        ->at("5:00")
        ->when(function () {
            $today = Carbon::now();
            $timezone = 'America/Chicago';
            $currentDateCST = $today->copy()->timezone($timezone)->format('Y-m-d');
            // Get the first day of the current month in CST
            $firstDay = Carbon::now($timezone)->startOfMonth();
            // Find the first business day (Monday to Friday)
            while ($firstDay->isWeekend()) {
                $firstDay->addDay();
            }
            // Find the second business day
            $secondBusinessDay = clone $firstDay;
            do {
                $secondBusinessDay->addDay();
            } while ($secondBusinessDay->isWeekend());
            // Compare with today
            $dayMatched =  $secondBusinessDay->format('Y-m-d') === $currentDateCST;
            return $dayMatched;
        })
        ->onFailure(function () {
            Log::info('Failed to execute template code 997');
        });
        /**
        * @param $scheduler Object
        * @return Schedule
        */
        app('App\ARP\Workflow\Services\WorkflowBuilderService')->automateWorkflowSchedule($schedule);
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
