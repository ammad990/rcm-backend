<?php

namespace App\Http\Resources\Resident;

use Illuminate\Http\Resources\Json\JsonResource;

class ResidentWithBalance extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $residentsGroupByBalance = [];
        foreach ($this->all() as $resident){
            if(!count($residentsGroupByBalance)){
                    $residentsGroupByBalance = [
                        'id' =>$resident->resident_id,
                        'resident_id' => $resident->import_resident_id,
                        'first_name' => $resident->resident_first_name,
                        'last_name' => $resident->resident_last_name,
                        'facility_id' => $resident->facility_id,
                        'balances' => []
                    ];
            }
            if(!$resident->balance_deleted_at) {
                $balanceDetails = [
                    'id' => $resident->balance_id,
                    'total' => $resident->balance_total
                ];
                $bucketDetails = [[
                    'id' => 'current',
                    'desc' => 'Current',
                    'total' => $resident->bucket_current,
                ]];
                for ($bucket = 30; $bucket <= 690; $bucket += 30) {
                    $bucketDetails[] = [
                        'name' => 'bucket_'.$bucket,
                        'desc' => $bucket.' days',
                        'total' => $resident->{'bucket_'.$bucket},
                    ];
                }
                $balanceDetails['buckets'] = $bucketDetails;
                $residentsGroupByBalance['balances'][] = $balanceDetails;
            }
        }
        return $residentsGroupByBalance;
    }
}
