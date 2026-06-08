<?php
namespace App\Traits;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Models\Company;
use Auth;
use App\ARP\Company\Services\CompanyService;

trait DateTrait
{
    /**
     * @param $data
     * @param $format
     * @return mixed
     */
    public function checkDataFormat($data, $format)
    {
        Carbon::macro('checkDate', function ($date) use ($format) {
            if (isset($this)) {
                throw new RuntimeException('Carbon::checkDate() must be called statically.');
            }

            if($format == 'm/d/Y'){
                [$month, $day, $year] = explode('/', $date);
            }
            return checkdate($month, $day, $year);
        });

        return Carbon::checkDate($data);
    }

    public function getCompanyId()
    {
        $company = Company::where('id', Auth::user()->company_id)->first();
        $companyId = $company->external_id;

        return $companyId;
    }

    public function getBucketsDataArray()
    {
        $iterations = 12; //buckets

        if (CompanyService::is24BucketCompany($this->getCompanyId())) {
            $iterations = 23;
        }
        $data = [];
        $data['current'] = Carbon::now(request()->headers->get('timezone'))->format('M`y');
        for ($i = 1; $i <= $iterations; $i++) {
            $data['bucket_' . ($i * 30)] = Carbon::now(request()->headers->get('timezone'))->subMonthsNoOverflow($i)->endOfMonth()->format('M`y');
        }
        return $data;
    }
}
