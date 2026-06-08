<?php


namespace App\ARP\Statistics;

use App\ARP\Task\Services\TaskService;
use App\ARP\Workflow\Services\WorkflowService;
use App\ARP\Balance\Services\BalanceService;

use QuickChart;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Exception;
use Illuminate\Support\Facades\Log;
use Auth;

class QuickChartStatistics
{

    protected $storageFolder = 'dashboard_graphs';

    /**
     * @var TaskRepository
     */
    protected $taskService;

    /**
     * @var WorkflowService
     */
    protected $workflowService;

    /**
     * @var BalanceService
     */
    protected $balanceService;

    protected $countTriesGenerateChart;

    protected $chartNames = [
        'AR per Incomplete Workflow',
        'AR Buckets per Incomplete Workflow',
        'AR (incomplete Workflow) per Facility',
        'AR per Facility',
        'AR($) in Incomplete Tasks, per Staff',
        'Count of Incomplete Tasks, per Staff',
        'AR per Payer',
        'AR per Incomplete Task',
    ];

    /**
     * TestMails constructor.
     */
    public function __construct(TaskService $taskService,
                                WorkflowService $workflowService,
                                BalanceService $balanceService)
    {
        $this->taskService = $taskService;
        $this->workflowService = $workflowService;
        $this->balanceService = $balanceService;
    }

    public function getCharts()
    {
        $charts = [];
        $this->countTriesGenerateChart = 0;
        $chart = $this->createChartObj();

        foreach ($this->chartNames as $key => $chartName){
            switch ($key) {
                case 0:
                    $charts[$chartName] = $this->ARPerIncompleteWorkflowBuild($chart);
                    break;
                case 1:
                    $charts[$chartName] = $this->ARBucketsPerIncompleteWorkflowBuild($chart);
                    break;

                case 2:
                    $charts[$chartName] = $this->ARIncompleteWorkflowPerFacilityBuild($chart);
                    break;
                case 3:
                    $charts[$chartName] = $this->ARPerFacilityBuild($chart);
                    break;
                case 4:
                    $charts[$chartName] = $this->ARInIncompleteTasksPerStaff($chart);
                    break;
                case 5:
                    $charts[$chartName] = $this->countOfIncompleteTasksPerStaff($chart);
                    break;
                case 6:
                    $charts[$chartName] = $this->ARPerPayerBuild($chart);
                    break;
                case 7:
                    $charts[$chartName] = $this->ARPerIncompleteTaskBuild($chart);
                    break;
                default:
                    break;

            }
            sleep(5);
        }
        return $charts;
    }

    /**
     * @param int $width
     * @param int $height
     * @return string
     */
    public function ARPerIncompleteWorkflowBuild($chart)
    {
        $ARPerIncompleteWorkflow = $this->workflowService->workflowIncompletePerBucketsBalancesTotal();
        $ARPerIncompleteWorkflow->count() > 1 ? : $ARPerIncompleteWorkflow->prepend((object)['name' => "", 'total' => 0]);

        $chart->setConfig("{
              type: 'horizontalBar',
              data: {
                labels: ['".str_replace(["\n", "\r"], '', $ARPerIncompleteWorkflow->take(10)->pluck('name')->join("', '"))."'],
                datasets: [{
                  'backgroundColor': '#4248ce',
                  data: ['".$ARPerIncompleteWorkflow->take(10)->pluck('total')->join("', '")."'],
                }]
              },
              options: {
                legend: {
                    'display': false,
                },
                scales: {
                    xAxes: [{
                        ".$this->getTicksSettingsForFormatNumber()."
                     }],
                     yAxes: [{
                        ".$this->getTicksSettingsForTrimString()."
                        gridLines : {
                            'color': 'transparent'
                        },
                    }]
                },
                ".$this->getTitleSettings('AR per Incomplete Workflow')."
             }
            }");

        return $this->storeImage($chart, __FUNCTION__);
    }

    /**
     * @param int $width
     * @param int $height
     * @return string
     */
    public function ARBucketsPerIncompleteWorkflowBuild($chart)
    {
        $ARBucketsPerIncompleteWorkflow = $this->workflowService->workflowIncompletePerBucketsBalancesTotal();

        $chart->setConfig("{
          type: 'bar',
          data: {
            labels: ['".str_replace(["\n", "\r"], '', $ARBucketsPerIncompleteWorkflow->take(10)->pluck('name')->join("', '"))."'],
            datasets: [
              {
                label: 'current',
                backgroundColor: '#466baa',
                data: ['".$this->digitsFilter($ARBucketsPerIncompleteWorkflow)->take(10)->pluck('current')->join("', '")."'],
              },
              {
                label: '30',
                backgroundColor: '#4fc7bb',
                data: ['".$this->digitsFilter($ARBucketsPerIncompleteWorkflow)->take(10)->pluck('bucket_30')->join("', '")."'],
              },
                    {
                label: '60',
                backgroundColor: '#c3f45f',
                data: ['".$this->digitsFilter($ARBucketsPerIncompleteWorkflow)->take(10)->pluck('bucket_60')->join("', '")."'],
              },
              {
                label: '90',
                backgroundColor: '#ff7978',
                data: ['".$this->digitsFilter($ARBucketsPerIncompleteWorkflow)->take(10)->pluck('bucket_90')->join("', '")."'],
              },
              {
                label: '120',
                backgroundColor: '#d44854',
                data: ['".$this->digitsFilter($ARBucketsPerIncompleteWorkflow)->take(10)->pluck('bucket_120')->join("', '")."'],
              },
              {
                label: '150',
                backgroundColor: '#e7df04',
                data: ['".$this->digitsFilter($ARBucketsPerIncompleteWorkflow)->take(10)->pluck('bucket_150')->join("', '")."'],
              },
              {
                label: '180',
                backgroundColor: '#168c64',
                data: ['".$this->digitsFilter($ARBucketsPerIncompleteWorkflow)->take(10)->pluck('bucket_180')->join("', '")."'],
              },
              {
                label: '210',
                backgroundColor: '#81e0e4',
                data: ['".$this->digitsFilter($ARBucketsPerIncompleteWorkflow)->take(10)->pluck('bucket_210')->join("', '")."'],
              },
              {
                label: '240',
                backgroundColor: '#f75db2',
                data: ['".$this->digitsFilter($ARBucketsPerIncompleteWorkflow)->take(10)->pluck('bucket_240')->join("', '")."'],
              },
                {
                label: '270',
                backgroundColor: '#4285f4',
                data: ['".$this->digitsFilter($ARBucketsPerIncompleteWorkflow)->take(10)->pluck('bucket_270')->join("', '")."'],
              },
              {
                label: '300',
                backgroundColor: '#f7c601',
                data: ['".$this->digitsFilter($ARBucketsPerIncompleteWorkflow)->take(10)->pluck('bucket_300')->join("', '")."'],
              },
                      {
                label: '330',
                backgroundColor: '#da5db5',
                data: ['".$this->digitsFilter($ARBucketsPerIncompleteWorkflow)->take(10)->pluck('bucket_330')->join("', '")."'],
              },
                      {
                label: '360+',
                backgroundColor: '#8eb8ff',
                data: ['".$this->digitsFilter($ARBucketsPerIncompleteWorkflow)->take(10)->pluck('bucket_360')->join("', '")."'],
              },
            ],
          },
          options: {
           legend: {
                text: 'legend',
                position: 'right',
                align: 'start',
            },
            scales: {
              xAxes: [{
                  ".$this->getTicksSettingsForTrimString()."
                  stacked: true,
                  gridLines: {
                     color: 'transparent'
                  },
                }],
              yAxes: [{
                  ".$this->getTicksSettingsForFormatNumber()."
                  stacked: true,
                }],
            },
            ".$this->getTitleSettings('AR Buckets per Incomplete Workflow')."
          },
        }
        ");

        return $this->storeImage($chart, __FUNCTION__);
    }

    /**
     * @param int $width
     * @param int $height
     * @return string
     */
    public function ARIncompleteWorkflowPerFacilityBuild($chart)
    {
        $ARIncompleteWorkflowPerFacility = $this->workflowService->workflowIncompletePerFacilityBalancesTotal();
        $chart->setConfig("{
              type: 'horizontalBar',
              data: {
                labels: ['".str_replace(["\n", "\r"], '', $ARIncompleteWorkflowPerFacility->take(10)->pluck('name')->join("', '"))."'],
                datasets: [
                    {
                       label: 'Ontime($)',
                       backgroundColor: '#ffd571',
                       data: ['".$ARIncompleteWorkflowPerFacility->take(10)->pluck('total_ontime')->join("', '")."'],
                    },
                    {
                       label: 'Overdue($)',
                       backgroundColor: '#ffbf27',
                       data: ['".$ARIncompleteWorkflowPerFacility->take(10)->pluck('total_overdue')->join("', '")."'],
                    },
                ]
              },
             options: {
                 legend: {
                    position: 'right',
                    align: 'start',
                },
                scales: {
                    xAxes: [{
                        ".$this->getTicksSettingsForFormatNumber()."
                        stacked: true,
                     }],
                    yAxes: [{
                         ".$this->getTicksSettingsForTrimString()."
                         stacked: true,
                         gridLines : {
                            color: 'transparent'
                         },
                    }]
                },
                ".$this->getTitleSettings('AR (incomplete Workflow) per Facility')."
             }
            }");

        return $this->storeImage($chart, __FUNCTION__);
    }

    /**
     * @param int $width
     * @param int $height
     * @return string
     */
    public function ARPerFacilityBuild($chart)
    {
        $ARPerFacility =  $this->balanceService->facilityBalancesTotal();
        $chart->setConfig("{
              type: 'horizontalBar',
              data: {
                labels: ['".str_replace(["\n", "\r"], '', $ARPerFacility->take(10)->pluck('name')->join("', '"))."'],
                datasets: [
                    {
                       backgroundColor: '#06c9c9',
                       data: ['".$ARPerFacility->take(10)->pluck('total')->join("', '")."'],
                    },
                ]
              },
             options: {
                 legend: {
                    display: false,
                },
                scales: {
                    xAxes: [{
                        ".$this->getTicksSettingsForFormatNumber()."
                     }],
                    yAxes: [{
                        ".$this->getTicksSettingsForTrimString()."
                         gridLines : {
                            color: 'transparent'
                         },
                    }]
                },
                ".$this->getTitleSettings('AR per Facility')."
             }
            }");

        return $this->storeImage($chart, __FUNCTION__);
    }

    /**
     * @param int $width
     * @param int $height
     * @return string
     */
    public function ARInIncompleteTasksPerStaff($chart)
    {
        $incompleteTasksPerStaff = $this->taskService->incompleteTasksPerStaff();
        $chart->setConfig("{
          type: 'bar',
          data: {
            labels: ['".$this->createFullName($incompleteTasksPerStaff)->take(10)->pluck('fullName')->join("', '")."'],
            datasets: [
              {
                label: 'Ontime($)',
                backgroundColor: '#f87676',
                data: ['".$incompleteTasksPerStaff->take(10)->pluck('total_ontime')->join("', '")."'],
              },
              {
                label: 'Overdue($)',
                backgroundColor: '#e73355',
                data: ['".$incompleteTasksPerStaff->take(10)->pluck('total_overdue')->join("', '")."'],
              },

            ],
          },
          options: {
           legend: {
                text: 'legend',
                position: 'right',
                align: 'start',
            },
            scales: {
              xAxes: [{
                  ".$this->getTicksSettingsForTrimString()."
                  stacked: true,
                  'gridLines': {
                     'color': 'transparent'
                  },
              }],
              yAxes: [{
                 ".$this->getTicksSettingsForFormatNumber()."
                 stacked: true,
             }],
            },
            ".$this->getTitleSettings('AR($) in Incomplete Tasks, per Staff')."
          },
        }
        ");

        return $this->storeImage($chart, __FUNCTION__);
    }

    /**
     * @param int $width
     * @param int $height
     * @return string
     */
    public function countOfIncompleteTasksPerStaff($chart)
    {
        $incompleteTasksPerStaff = $this->taskService->incompleteTasksPerStaff();
        $chart->setConfig("{
          type: 'bar',
          data: {
            labels: ['".$this->createFullName($incompleteTasksPerStaff->take(10))->pluck('fullName')->join("', '")."'],
            datasets: [
              {
                label: 'Ontime(Count)',
                backgroundColor: '#a6c6f1',
                data: ['".$incompleteTasksPerStaff->take(10)->pluck('count_ontime')->join("', '")."'],
              },
              {
                label: 'Overdue(Count)',
                backgroundColor: '#4285f4',
                data: ['".$incompleteTasksPerStaff->take(10)->pluck('count_overdue')->join("', '")."'],
              },
            ],
          },
          options: {
            legend: {
                text: 'legend',
                position: 'right',
                align: 'start',
            },
            scales: {
              xAxes: [{
                  ".$this->getTicksSettingsForTrimString()."
                  stacked: true,
                  'gridLines': {
                     'color': 'transparent'
                  },
              }],
              yAxes: [{
                    ".$this->getTicksSettingsForFormatNumber()."
                    stacked: true,
              }],
            },
            ".$this->getTitleSettings('Count of Incomplete Tasks, per Staff')."
          }
          }
        ");

        return $this->storeImage($chart, __FUNCTION__);
    }

    /**
     * @param int $width
     * @param int $height
     * @return string
     */
    public function ARPerPayerBuild($chart)
    {
        $ARPerPayer = $this->balanceService->payerBalancesTotal();
        $data = $ARPerPayer->take(28)->pluck('total')->push($ARPerPayer->skip(28)->sum('total'));
        $labels = $ARPerPayer->take(28)->pluck('desc')->push('Other');

        $chart->setConfig("{
              type: 'pie',
              data: {
                labels: ['".$labels->join("', '")."'],
                datasets: [
                  {
                    labels: ['".$labels->join("', '")."'],
                    data: [".$data->join(", ")."],
                   backgroundColor: [
                      '#466baa',
                      '#4fc7bb',
                      '#c3f45f',
                      '#ff7978',
                      '#d44854',
                      '#e7df04',
                      '#168c64',
                      '#81e0e4',
                      '#f75db2',
                      '#4285f4',
                      '#f7c601',
                      '#da5db5',
                      '#8eb8ff',
                      '#87deaa',
                      '#fdd26a',
                      '#7dabf7',
                      '#ed4f4e',
                      '#fdd256',
                      '#74c389',
                      '#ff9a50',
                      '#7fd1d7',
                      '#a3c4fa',
                      '#f4a29c',
                      '#fddf85',
                      '#466baa',
                      '#4fc7bb',
                      '#c3f45f',
                      '#ff7978',
                      '#d44854',
                    ],
                  },
                ],
              },
               options: {
               borderWidth: '20px',
                    ".$this->getTitleSettings('AR per Payer')."
                    legend: {
                        display: false,
                        text: 'legend',
                        position: 'right',
                        align: 'start',
                    },
                    plugins: {
                      datalabels: {
                        display: true,
                        rotation: 0,
                        align: 'center',
                        backgroundColor: 'transparent',
                        color: '#000',
                        borderRadius: 3,
                        anchor: 'end',
                        font: {
                            size: 14,
                        },
                        formatter: function(value, context) {
                            return context.dataset.labels[context.dataIndex].length > 20 ? context.dataset.labels[context.dataIndex].substring(0, 20 - 3) + '...' : context.dataset.labels[context.dataIndex]
                        },
                      },
                   },
               },
            }");

        return $this->storeImage($chart, __FUNCTION__);
    }

    /**
     * @param int $width
     * @param int $height
     * @return string
     */
    public function ARPerIncompleteTaskBuild($chart)
    {
        $ARPerIncompleteTask = $this->taskService->taskNotDoneBalanceTotal();

        $chart->setConfig('{
              type: "horizontalBar",
              data: {
                labels: ["'.str_replace(["\n", "\r"], '', $ARPerIncompleteTask->take(10)->pluck('name')->join('", "')).'"],
                datasets: [
                    {
                       backgroundColor: "#5ed36f",
                       data: ["'.$ARPerIncompleteTask->take(10)->pluck('total')->join('", "').'"],
                    },
                ]
              },
              options: {
                 legend: {
                    display: false,
                },
                scales: {
                    xAxes: [{
                      '.$this->getTicksSettingsForFormatNumber().'
                     }],
                    yAxes: [{
                         '.$this->getTicksSettingsForTrimString().'
                         gridLines : {
                            color: "transparent"
                         },
                    }]
                },
                '.$this->getTitleSettings("AR per Incomplete Task").'
             }
            }');

        return $this->storeImage($chart, __FUNCTION__);
    }

    /**
     * @param $array
     * @param int $limit
     * @return array|int[]
     */
    private function digitsFilter($collection, $limit = 0)
    {
        $collectionNew = $collection->map(function ($item) use ($limit){
            foreach ($item as $key => $value){
                is_numeric($value) && $value >= $limit ? : $item->{$key} = 0;
            }
            return $item;
        });
        return $collectionNew;
    }

    /**
     * @param $array
     */
    private function createFullName($collection)
    {
        $collectionNew = $collection->map(function ($item){
            $item->fullName = $item->first_name.' '.$item->last_name;
            return $item;
        });
        return $collectionNew;
    }

    /**
     * @param int $width
     * @param int $height
     * @param string $backgroundColor
     * @param string $format
     * @return QuickChart
     */
    private function createChartObj($width = 600, $height = 450, $backgroundColor = 'white', $format = 'png')
    {
        $chart = new QuickChart([
            'width' => $width,
            'height' => $height,
            'backgroundColor' => $backgroundColor,
            'format' => $format
        ]);
        return $chart;
    }

    /**
     * @param $title
     * @param string $color
     * @return string
     */
    private function getTitleSettings($title, $color = '#000')
    {
        return "title: {
                     display:  true,
                     text: '".$title."',
                     fontColor: '".$color."',
                     fontStyle: 'bold',
                     fontSize: 16,
                },";
    }

    /**
     * @param string $color
     * @return string
     */
    private function getTicksSettingsForFormatNumber($color = '#000'){
        return "ticks: {
                    fontColor: '".$color."',
                    callback: (val) => {
                        return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',')
                    },
               },";
    }

    /**
     * @param string $color
     * @return string
     */
    private function getTicksSettingsForTrimString($color = '#000'){
        return "ticks: {
                    fontColor: '".$color."',
                    callback: (val) => {
                       return val.length > 20 ? val.substring(0, 20 - 3) + '...' : val
                    },
               },";
    }

    /**
     * @param $chart
     * @return string
     */
    private function storeImage($chart, $methodName)
    {
        $content = '';

        try {
            $url = $chart->getUrl();
            $content = file_get_contents($url);
         } catch (Exception $e) {
            Log::warning(Auth::user()->id.' '.$methodName.' '.$e->getMessage());
            sleep(5);
            $this->countTriesGenerateChart > 3 ? : $this->chartRebuild($methodName);
        }

        $this->countTriesGenerateChart = 0;
        $path = $this->storageFolder.'/'.time().Str::random(10).'.'.$chart->format;
        Storage::disk('s3')->put($path, $content);
        return Storage::disk('s3')->url($path);
    }

    /**
     * @param $methodName
     */
    private function chartRebuild($methodName)
    {
        $this->countTriesGenerateChart++;
        $chart = $this->createChartObj();
        $this->{$methodName}($chart);
    }
}
