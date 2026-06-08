<?php

namespace App\Traits;

use App\Models\BucketDetail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
trait CustomFilterArAging
{
    private function buildFilters($items, string $groupCondition = 'AND')
    {
        $sql = '';

        foreach ($items as $index => $item) {
            // Add group condition if not the first item
            if ($index > 0) {
                $sql .= " $groupCondition ";
            }

            // Handle group items recursively
            if ($item['type'] === 'group') {
                $nestedGroupCondition = $item['condition'] === 'or' ? 'OR' : 'AND';
                $nestedSql = $this->buildFilters($item['items'], $nestedGroupCondition);
                $sql .= '(' . $nestedSql . ')';
            } // Handle filter items
            elseif ($item['type'] === 'filter' && $item['column']) {
                $sql .= $this->buildFilterCondition($item);
            }
        }
        return $sql;
    }

    private function buildFilterCondition($item)
    {
        $column = $item['column'];
        if ($column == 'payer_id') {
            $column = 'payers.id';
        }
        if (in_array($column, ['residents.admit', 'residents.discharged_date'])) {
            $value = $item['value'];
            $dates = is_array($value) ? $value : [$value];
            $from = isset($dates[0]) && $dates[0]
                ? Carbon::createFromFormat('m/d/Y', $dates[0])->format('Y-m-d')
                : null;
            $to = isset($dates[1]) && $dates[1]
                ? Carbon::createFromFormat('m/d/Y', $dates[1])->format('Y-m-d')
                : null;
            if ($from && $to) {
                $value = "$from,$to";
            } elseif ($from) {
                $value = "'$from'";
            }
            $column = DB::raw("STR_TO_DATE($column, '%Y-%m-%d')");
        } else {
            $value = is_array($item['value']) ? implode(',', $item['value']) : $item['value'];
        }
        switch ($item['condition']) {
            case 'in':
            case 'is_one_of':
                return $this->buildInCondition($column, $value);
            case 'between':
                return $this->buildBetweenCondition($column, $value);
            case 'contains':
                return $this->buildContainsCondition($column, $value);
            case 'less_than':
            case 'greater_than':
            case 'equals':
            case 'does_not_equal':
                $conditions = [
                    'less_than' => '<',
                    'greater_than' => '>',
                    'equals' => '=',
                    'does_not_equal' => '!=',
                ];
                return "$column {$conditions[$item['condition']]} $value";
            case 'color_is':
                return $this->buildColorIsCondition($column, $value);
            case 'color_is_not':
                return $this->buildColorIsNotCondition($column, $value);
            case 'by_bucket_workflow':
                return $this->buildBucketWorkflowCondition($column, $value);
            case 'by_balance_workflow':
                return $this->buildBalanceWorkflowCondition($column, $value);
            default:
                return '';
        }
    }


    private function buildInCondition($column, $value): string
    {
        $valuesArray = explode(',', $value);
        $valuesArray = array_map(function ($val) {
            return $val === "null" ? 'null' : "'$val'";
        }, $valuesArray);
        $valuesString = implode(',', $valuesArray);
        logger("$column IN ($valuesString)");
        return "$column IN ($valuesString)";
    }

    private function buildBetweenCondition($column, $value): string
    {
        $valuesArray = explode(',', $value);
        $valuesArray = array_map(function ($val) {
            return $val === "null" ? 'null' : "'$val'";
        }, $valuesArray);
        return "$column between {$valuesArray[0]} and {$valuesArray[1]}";
    }

    private function buildContainsCondition($column, $value): string
    {
        if ($column === 'residents.first_name') {
            return "(CONCAT(residents.first_name,' ', residents.last_name, ' ', residents.resident_id) LIKE '%$value%'
            or CONCAT(residents.last_name,' ', residents.first_name, ' ', residents.resident_id) LIKE '%$value%')";
        } else if ($column === 'payers.id') {
            // payer name case sensitive search
            return "payers.desc LIKE BINARY '%$value%' ";
        } else {
            return "$column LIKE '%$value%'";
        }
    }

    private function buildColorIsCondition($column, $value): string
    {
        if ($value === '#ffffff') {
            return "(bucket_details.id IS NULL OR bucket_details.color in ('#ffffff', '#fff', '#fffff') OR bucket_details.color IS NULL)
                AND (bucket_details.bucket_name_current = $column OR bucket_details.id IS NULL)";
        } else {
            return "bucket_details.color = '$value' and bucket_details.bucket_name_current = '$column'";
        }
    }

    private function buildColorIsNotCondition($column, $value): string
    {
        if ($value === '#ffffff') {
            return "bucket_details.color not in ('#ffffff', '#fff', '#fffff') AND bucket_details.bucket_name_current = '$column'";
        } else {
            $bucket_details = BucketDetail::where('bucket_name_current', $column)
                ->where('color', $value)
                ->whereHas('balance', function ($query) {
                    $query->where('company_id', \Auth::user()->company_id);
                })
                ->pluck('balance_id')
                ->toArray();
            if (empty($bucket_details)) {
                return "1 = 1";
            }

            $balanceList = implode("','", $bucket_details);
            return "balances.id NOT IN ('$balanceList')";
        }
    }

    private function buildBucketWorkflowCondition($column, $value): string
    {
        $workflowQuery = <<<SQL
EXISTS (
	SELECT
		1
	FROM
		workflow_buckets
	WHERE
		balances.id = workflow_buckets.balance_id
		AND bucket_name_current = '$column'
		AND EXISTS (
			SELECT
				1
			FROM
				workflows
			WHERE
				workflow_buckets.id = workflows.bucket_id
				AND workflow_template_id = '$value'
				AND workflows.deleted_at IS NULL
        )
)
SQL;
        return $workflowQuery;
    }

    private function buildBalanceWorkflowCondition($column, $value): string
    {
        $workflowQuery = <<<SQL
        EXISTS (
        select 1
        from
        workflows
        where
        balances.id = workflows.balance_id
        and workflow_template_id = '$value'
        and workflows.deleted_at IS NULL
        )
        SQL;

        return $workflowQuery;

    }

}
