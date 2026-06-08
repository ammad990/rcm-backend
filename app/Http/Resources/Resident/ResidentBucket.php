<?php

namespace app\Http\Resources\Resident;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use App\Models\Resident;

class ResidentBucket extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $balanceDetails = [
            'id' => $this->balance_id,
            'total' => $this->balance_total,
            'payer' => [
                'id' => $this->payer_id,
                'desc' => $this->payer_desc,
                'type' => $this->payer_types_name
            ],
        ];
        $bucketDetails = [[
            'name' => 'current',
            'desc' => 'Current',
            'total' => $this->bucket_current,
        ]];
        for ($bucket = 30; $bucket <= 690; $bucket += 30) {
            $bucketDetails[] = [
                'name' => 'bucket_'.$bucket,
                'desc' => $bucket.' days',
                'total' => $this->{'bucket_'.$bucket},
            ];
        }
        $balanceDetails['buckets'] = $bucketDetails;
        return $balanceDetails;
    }
}
