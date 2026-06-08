<?php
namespace App\ARP\Resident\Services;

use App\Models\User;
use App\Models\Resident;

use Illuminate\Support\Arr;
use Auth;
use Illuminate\Http\Exceptions\HttpResponseException;
use phpDocumentor\Reflection\Types\Null_;

class ResidentInfoService
{

    public function __construct()
    {
    }

    /**
     * @param Resident $resident
     * @param $data
     * @return void
     */
    public function createInfo(Resident $resident, $data)
    {
        try {
            $resident->residentInfo()->create([
                'summary' => Arr::has($data, 'summary') ? $data['summary'] : NULL,
                'creator_id' => auth()->user()->id,
            ]);
        }  catch (Exception $e) {
            throw new HttpResponseException(response()->json(['message' => $e->getMessage()], $e->getCode()));
        }
    }

    /**
     * @param Resident $resident
     * @param $data
     * @return void
     */
    public function updateInfo(Resident $resident, $data)
    {
        try {
            $resident->residentInfo()->update([
                'summary' => Arr::has($data, 'summary') ? $data['summary'] : NULL,
                'editor_id' => auth()->user()->id,
            ]);
        }  catch (Exception $e) {
            throw new HttpResponseException(response()->json(['message' => $e->getMessage()], $e->getCode()));
        }
    }
}
