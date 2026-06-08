<?php

namespace App\Imports\Helpers;

use App\Jobs\Import\CompanyReportsImportJob; // do we need this one here?
use Carbon\Carbon;

trait RowShiftDetector
{
    /**
     * @var int
     */
    protected $row_shift = 0;
    protected $row_left_shift = 0;

    /**
     * @var int
     */

    protected $non_zero_row_update = 0;
    /**
     * @param array $oldBalance
     * @param array $newBalance
     * @return void
     */
    protected function shiftMatch(array $oldBalance, array $newBalance)
    {
        $comparableBalance = $this->generateComparableBalance($oldBalance, $newBalance);
        $oldBucketBalance = $comparableBalance[0];
        $newBucketBalance = $comparableBalance[1];
        if (!$this->nonZeroRow($oldBucketBalance, $newBucketBalance)) return;

        $this->non_zero_row_update++;
        // Initialize an empty array to store the results
        $results = [];
        // Loop through the keys of the new bucket balance array

        $result_left_shift = [];

        $keys = array_keys($newBucketBalance);
        for ($i = 0; $i < count($keys) - 3; $i++) {
            $currentKey = $keys[$i];
            $nextKey = $keys[$i + 1];

            // Check if the balance in this bucket has moved to the next bucket
            if ((float)$oldBucketBalance[$currentKey] != (float)$newBucketBalance[$currentKey] &&
                isset($newBalance[$nextKey]) &&
                (float)$oldBucketBalance[$currentKey] == (float)$newBucketBalance[$nextKey]) {
                $results[] = "$currentKey balance has moved to the next bucket. $nextKey";
            }

            if ((float)$oldBucketBalance[$currentKey] != (float)$newBucketBalance[$currentKey] &&
                isset($oldBucketBalance[$nextKey]) &&
                (float)$oldBucketBalance[$nextKey] == (float)$newBucketBalance[$currentKey]) {
                $result_left_shift[] = "$nextKey balance has moved to the previous bucket. $currentKey";
            }
        }

        // Print the results
        // right now if any of the row shift is matched, we count it as shift
        // we can change the value at anytime we like to
        if (count($results) > 0) {
            $this->row_shift += 1;
        }

        if (count($result_left_shift) > 0) {
            $this->row_left_shift += 1;
        }

    }

    private function generateComparableBalance(array $oldBalance, array $newBalance)
    {
        // append bucket_0 with current value $oldBalance
        $oldBalance = array_merge(array('bucket_0' => $oldBalance['current']), $oldBalance);

        // append bucket_0 with current value at $newBalance
        $newBalance = array_merge(array('bucket_0' => $newBalance['current']), $newBalance);

        // Filter out the bucket keys from the old balance array
        $oldBucketBalance = array_filter($oldBalance, function ($key) {
            return strpos($key, 'bucket_') === 0;
        }, ARRAY_FILTER_USE_KEY);

        // Filter out the bucket keys from the new balance array
        $newBucketBalance = array_filter($newBalance, function ($key) {
            return strpos($key, 'bucket_') === 0;
        }, ARRAY_FILTER_USE_KEY);

        return [$oldBucketBalance, $newBucketBalance];
    }

    /**
     * Sum both argument and compare if any of the array sum is not zero
     *
     * @param array $oldBalance = [bucket_0=>0.00, bucket_30=>20.00, bucket_60=> 0.0, ....]
     * @param array $newBalance = [bucket_0=>0.00, bucket_30=>20.00, bucket_60=> 0.0, ....]
     * @return bool
     */
    private function nonZeroRow(array $oldBalance, array $newBalance): bool
    {
        // Exclude the last two values from both arrays
        $oldBalance = array_slice($oldBalance, 0, -2);
        $newBalance = array_slice($newBalance, 0, -2);

        $oldSum = collect($oldBalance)->sum(function ($value) {
            return (float)$value;
        });
        $newSum = collect($newBalance)->sum(function ($value) {
            return (float)$value;
        });
        if (!in_array((float)'0.00', [$oldSum, $newSum])) {
            return true;
        }
        return false;
    }

    public function colorShiftAllowDate(): bool
    {
        $currentDate = Carbon::now();
        $isLastDayOfMonth = $currentDate->isLastOfMonth();
        $isFirstThreeDaysOfMonth = $currentDate->day <= 3;

        return  $isFirstThreeDaysOfMonth || $isLastDayOfMonth;
    }
}
