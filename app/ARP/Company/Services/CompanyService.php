<?php
namespace App\ARP\Company\Services;

use App\Models\Company;

use App\ARP\Company\Repositories\CompanyRepository;

use Auth;

class CompanyService
{
    /**
     * @var CompanyRepository
     */
    protected $companyRepository;

    /**
     * @var FacilityUserService
     */
    protected $facilityUserService;
    /**
     * CompanyService constructor.
     */
    public function __construct(CompanyRepository $companyRepository)
    {
        $this->companyRepository = $companyRepository;
    }

    public function getAuthUserCompany()
    {
        return Auth::user()->company;
    }

    public static function get24BucketCompanies()
    {
        return cache()->remember('companies-24-buckets', now()->addHours(24), function () {
            return Company::Has24Buckets()->get(['id', 'name', 'external_id', 'created_at']);
        });
    }

    public static function is24BucketCompany($externalId)
    {
        $companies24buckets = self::get24BucketCompanies();
        $company = $companies24buckets->where('external_id', $externalId)->first();
        return $company ?? false;
    }

    public static function is24BucketCompanyByDbId($id)
    {
        $companies24buckets = self::get24BucketCompanies();
        $company = $companies24buckets->where('id', $id)->first();
        return $company ?? false;
    }

    public static function isDataRelayCompany($id)
    {
        return collect(Company::COMPANYDataRelay)->contains($id);
    }
}
