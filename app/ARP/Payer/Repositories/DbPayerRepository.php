<?php namespace App\ARP\Payer\Repositories;

use App\Models\Payer;

use App\ARP\DbRepository;

use App\Traits\TableFilters;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Auth;


class DbPayerRepository extends DbRepository implements PayerRepository
{
    use TableFilters;

    /** @var  User $model */
    protected $model;

    public function __construct(Payer $model)
    {
        parent::__construct($model);
    }

    public function fetchAllCompany($filters)
    {
        $selects = ['payers.id',
            'payers.desc',
            'payers.code',
            'payers.code2',
            'payers.account'];
        if(Arr::has($filters, 'payer_only')) {
            $query = DB::table('payers')
                ->select($selects);
        } else {
            $selects[] = 'payer_types.id as type_id';
            $selects[] = 'payer_types.name as type_name';
            $query = DB::table('payers')
                ->select($selects)
                ->leftJoin('payer_types', 'payers.type_id', 'payer_types.id');
        }
        $this->filterByCompany($query, false, 'payers');
        $this->searchByField($query, $filters, 'payer_desc', 'payers', 'desc');
        $this->searchByFullString($query, $filters, 'payer_type', 'payer_types', 'name');

        if(Arr::has($filters, 'search')){
            foreach ($filters['search'] as $value){
                $query->where(function($query) use ($value) {
                    $query->where( 'payers.desc', 'like', "%$value%");
                    $query->orWhere( 'payer_types.name', 'like', "%$value%");
                });
            }
        }

        if(Arr::has($filters, 'payer_only')) {
            $query->where('desc', 'not like', '')
                ->orderBy('desc')
                ->distinct();
        }

        return $query->get();
    }

    /**
     * @param array $where
     * @param array $data
     * @return mixed
     */
    public function updateOrCreate($where = [], $data = [])
    {
        return $this->model->updateOrCreate($where, $data);
    }

    /**
     * @param array $where
     * @param array $data
     * @return mixed
     */
    public function firstOrCreate($where = [], $data = [])
    {
        return $this->model::firstOrCreate($where, $data);
    }

    /**
     * @return mixed
     */
    public function getTotalGroupByPayer($companyId)
    {
//        $query = DB::table('payers')
//            ->select('payers.id', DB::raw('SUM(balances.total) as total'))
//            ->leftJoin('balances', 'payers.id', '=','balances.payer_id' )
//            ->where('company_id', $companyId)
//            ->groupBy('payers.id');
        $query = DB::table('payers')
            ->select('payers.id', 'active_ar_sum as total')
            ->where('company_id', $companyId);

        return $query->get();
    }

    /**
     * @param $id
     * @return mixed|void
     */
    public function getTotalForPayer($id)
    {
//        $query = DB::table('payers')
//            ->select( 'payers.id', DB::raw('SUM(balances.total) as total'))
//            ->leftJoin('balances', 'payers.id', '=','balances.payer_id' )
//            ->where('payers.id', $id)
//            ->groupBy('payers.id');
        $query = DB::table('payers')
            ->select( 'id', 'active_ar_sum as total')
            ->where('payers.id', $id);

        return $query->get();
    }
    /**
     * @param $where
     * @return mixed
     */
    public function getFirst($where = []){
        return Payer::where($where)->first();
    }
    /**
     * @param $where
     * @return mixed
     */
    public function getLast($where = []){
        return Payer::where($where)->orderBy('id', 'desc')->first();
    }
    /**
     * @param $where
     * @return mixed
     */
    public function getPayerWithTemplate($template, $companyId){
        return Payer::where('desc', 'LIKE', $template.'%')->where('company_id', $companyId)->first();
    }
}
