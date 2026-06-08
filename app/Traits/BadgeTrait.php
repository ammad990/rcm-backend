<?php
namespace App\Traits;

use App\Models\Note;
use Carbon\Carbon;
use Auth;
use Illuminate\Support\Arr;

trait BadgeTrait
{
    /**
     * @param $data
     * @param $format
     * @return mixed
     */
    public function updateBadgeField($badge, $typeName, $note, $notable_id=null)
    {
        $badgeNew = $badge;
        if($notable_id){
            $badgeNew['all'][$typeName]['count'] =  Note::where('notable_id', $notable_id)->count();
        }
        else{
            $badgeNew['all'][$typeName]['count'] +=1; 
        }
        $badgeNew['all'][$typeName]['updated_at'] = Carbon::parse($note->updated_at)->toDateTimeString();
        $badgeNew['all']['updated_at'] = Carbon::now()->toDateTimeString();
        if(Arr::has($badgeNew, Auth::user()->id) && Arr::has($badge[Auth::user()->id], $typeName)){
            if($notable_id)
                $badgeNew[Auth::user()->id][$typeName]['count'] = Note::where(['notable_id' =>  $notable_id, 'user_id'=>Auth::user()->id])->count();
            else 
                $badgeNew[Auth::user()->id][$typeName]['count'] += 1;            
            $badgeNew[Auth::user()->id][$typeName]['updated_at'] = Carbon::parse($note->updated_at)->toDateTimeString();
        } else {
            $badgeNew[Auth::user()->id][$typeName]['count'] = 1;
            $badgeNew[Auth::user()->id][$typeName]['updated_at'] = Carbon::parse($note->updated_at)->toDateTimeString();
            $badgeNew[Auth::user()->id]['updated_at'] = Carbon::now()->toDateTimeString();
        }

        return $badgeNew;
    }

    /**
     * @param $balance
     * @param $badges
     * @param $typeName
     * @param $note
     * @return mixed
     */
    public function updateBalanceBadgeField($balance, $badge, $typeName, $note)
    {
//        $badge = $balance->badges;
        $watched = $badge->count_users_watched_notes;

        switch ($typeName){
//            case 'EMR Notes':
//                $balance->count_emr_notes+=1;
//                $balance->save();
//                break;
            case 'Bucket Notes':
                $badge->count_bucket_notes = $balance->bucketNotes()->where('bucket_name_current', $note->bucket_name_current)->count();
                break;
            default:
                $badge->count_task_notes = $balance->notesByTasks->count();
                $badge->count_balance_notes = $balance->notes->count();
                break;
        }

        Arr::has($watched, Auth::user()->id) && Arr::has($watched[Auth::user()->id], $typeName) ?
            $watched[Auth::user()->id][$typeName]['count'] +=1 :
            $watched[Auth::user()->id][$typeName]['count'] = 1;
        $watched[Auth::user()->id][$typeName]['updated_at'] = Carbon::now()->toDateTimeString();
        $watched[Auth::user()->id]['updated_at'] = Carbon::now()->toDateTimeString();
        $badge->count_users_watched_notes = $watched;

        return $badge;
    }

    /**
     * @param $badge
     * @param $typeName
     * @return mixed
     */
    public function updateBadgeUserField( $badge, $typeName)
    {
        $badge[Auth::user()->id][$typeName] = $badge['all'][$typeName];
        $badge[Auth::user()->id]['updated_at'] = Carbon::now()->toDateTimeString();

        return $badge;
    }

    /**
     * @param $badge
     * @param $typeName
     * @param $balance
     * @param null $request
     * @return mixed
     */
    public function updateBalanceBadgeUserField( $badge, $typeName, $balance, $request = null)
    {
        $count = 0;
        switch ($typeName){
            case 'EMR Notes':
                $count = $balance->count_emr_notes;
                break;
            case 'Balance Notes':
                $count = $balance->notes->count();
                break;
            case 'Task Notes':
                $count = $balance->notesByTasks->count();
                break;
            case 'Bucket Notes':
                $count = $balance->bucketNotes()->where('bucket_name_current', $request['bucket_name'])->count();
                break;
        }

        $badge[Auth::user()->id][$typeName] = [
            'count'  => $count,
            'updated_at' => Carbon::now()->toDateTimeString()
        ];
        $badge[Auth::user()->id]['updated_at'] = Carbon::now()->toDateTimeString();

        return $badge;
    }

    /**
     * @param $badge
     * @return array
     */
    public function prepareBadgeData($badge)
    {
        if(Arr::has($badge, Auth::user()->id)){
            $total = array_sum(array_column($badge['all'],'count'));
            $viewed = array_sum(array_column($badge[Auth::user()->id],'count'));
            return [
                'total' => $total,
                'new' => $total-$viewed,
            ];
        } else {
            return [
                'total' => array_sum(array_column($badge['all'],'count')),
                'new' => array_sum(array_column($badge['all'],'count'))
            ];
        }
    }

    /**
     * @param array $counts
     * @param array $count_users_watched_notes
     * @return array
     */
    public function prepareBalanceBadgeData($counts = [], $count_users_watched_notes = [])
    {
        $total = array_sum($counts);

        if(Arr::has($count_users_watched_notes, Auth::user()->id)){
            $viewed = array_sum(array_column($count_users_watched_notes[Auth::user()->id],'count'));
            return [
                'total' => $total,
                'new' => $total-$viewed,
            ];
        } else {
            return [
                'total' => $total,
                'new' => $total
            ];
        }
    }
}
