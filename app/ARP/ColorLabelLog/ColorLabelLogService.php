<?php

namespace App\ARP\ColorLabelLog;

use App\Models\Balance;
use App\Models\BucketDetail;
use App\Models\ColorLabel;
use App\Models\UserPermission;
use App\Models\ColorLabelChangeLog;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ColorLabelLogService
{
    /**
     * @param Balance $balance
     * @param string|null $old_color
     * @param string|null $new_color
     * @param Authenticatable|null $user
     * @return void
     */
    public $_logs = [];
    public function saveBalanceLog(Balance $balance, BucketDetail $bucketDetail, ?string $old_color, ?string $new_color, ?string $bucket_date, ?Authenticatable $user = null)
    {
        if ($old_color == $new_color) return;
        $user = $user ?? Auth::user();
        $old_color = $this->getColorLabel($old_color, $balance->company_id);
        $new_color = $this->getColorLabel($new_color, $balance->company_id);

        $additionalData = $this->getAdditionalData($bucketDetail, $bucket_date);
        $additionalData['bucket_balance'] = $balance->{$bucketDetail->bucket_name_current};
        $bucketOrBalance = $bucketDetail->bucket_name_current === 'total' ? 'Balance' : 'Bucket';
        $balance->colorLogs()->create([
            'company_id' => $balance->company_id,
            'log_type' => ColorLabelChangeLog::TYPE_COLOR_CHANGED,
            'labeled_at' => now(),
            'description' => "{$bucketOrBalance} color changed from ['{$old_color->label}','{$old_color->hex_color}'] to ['{$new_color->label}', '{$new_color->hex_color}']",
            'additional_data' => json_encode($additionalData),
            'user_id' => $user->getAuthIdentifier()
        ]);
    }

    public function getAdditionalData(BucketDetail $bucketDetail, ?string $bucket_date = null)
    {
        $date = Carbon::now()->firstOfMonth();
        $subDays = preg_replace('/[^0-9]/', '', $bucketDetail->bucket_name_current) ?: 1;
        $data = [
            'bucket_date' => $bucket_date ?: $date->subMonths($subDays / 30)
        ];
        return array_merge($data, $bucketDetail->only(['bucket_balance', 'bucket_name', 'bucket_name_current', 'balance_id', 'color']));
    }

    /**
     * @param string|null $hex_color
     * @param int $company_id
     * @return ColorLabel
     */
    public function getColorLabel(?string $hex_color, int $company_id): ColorLabel
    {
        $color_label = ColorLabel::where('hex_color', $hex_color)->where('company_id', $company_id)->first();
        if (!$color_label) {
            $color_label = new ColorLabel();
            $color_label->hex_color = '#ffffff';
            $color_label->label = 'No Color';
            return $color_label;
        }
        return $color_label;
    }

    public function getLastColorLabelLog(int $company_id): ColorLabelChangeLog
    {
        return ColorLabelChangeLog::where('company_id', $company_id)->latest()->first();
    }
    public function getColorLabelDate($balanceId, $bucketName){
        $labelDate = null;
        $colorLog = ColorLabelChangeLog::where('log_type_id', $balanceId)
                    ->whereJsonContains('additional_data->bucket_name_current', $bucketName)
                    ->orderByDesc('created_at')->first();
        if($colorLog){
             $labelDate = Carbon::parse($colorLog->created_at)->format('D m/d/Y h:i:sa');
        }
        return $labelDate;
    }
    /**
     * @param BalanceId
     * @param $old_color Object
     * @param $new_color Object
     * @param Authenticatable|null $user
     * @param Bucket Name
     * @param Bucket Balance
     * @return void
     */
    public function saveColorChangeLogs(
    $balanceId,
    $bucketName,
    $bucketNameCurrent,
    $bucket_balance,
    $oldColorLabel,
    $newColorLabel,
    $bucket_date,
    $company_id,
    Authenticatable $user = null
    ) {
        if ($oldColorLabel->hex_color === $newColorLabel->hex_color && $oldColorLabel->label === $newColorLabel->label) {
            return;
        }
        $log = $this->getColorChangeLog($company_id, $balanceId, $bucketNameCurrent);
        $user = $user ?? Auth::user();
        $date = Carbon::now()->firstOfMonth();
        $subDays = preg_replace('/[^0-9]/', '', $bucketName) ?: 1;
        $bucket_date = $bucket_date ?: $date->subMonths($subDays / 30);
        $bucketOrBalance = $bucketName === 'total' ? 'Balance' : 'Bucket';
        $additionalData = [
            'bucket_balance' => $bucket_balance,
            'bucket_date' => $bucket_date,
            'color' =>$newColorLabel->hex_color,
            'balance_id' => $balanceId,
            'bucket_date' => $bucket_date,
            'bucket_name' => $bucketName,
            'bucket_name_current' =>$bucketNameCurrent,
        ];
        ColorLabelChangeLog::create([
            'log_type_type' => "App\Models\Balance",
            'log_type_id' => $balanceId,
            'company_id' => $company_id,
            'labeled_at' => $log->labeled_at ?? now(),
            'log_type' => ColorLabelChangeLog::TYPE_COLOR_CHANGED,
            'description' => "{$bucketOrBalance} color changed from ['{$oldColorLabel->label}', '{$oldColorLabel->hex_color}'] to ['{$newColorLabel->label}', '{$newColorLabel->hex_color}']",
            'additional_data' => json_encode($additionalData),
            'user_id' => $user->getAuthIdentifier(),
        ]);
        return $additionalData;
    }

    private function getColorChangeLog($company_id, $balanceId, $bucketNameCurrent) {
        return ColorLabelChangeLog::where('company_id', $company_id)
            ->where('log_type_type', 'App\\Models\\Balance')
            ->where('log_type_id', $balanceId)
            ->where('log_type', ColorLabelChangeLog::TYPE_COLOR_CHANGED)
            ->selectRaw('id, MAX(labeled_at) as labeled_at')
            ->whereRaw('JSON_UNQUOTE(JSON_EXTRACT(additional_data, "$.bucket_name_current")) = ?', [$bucketNameCurrent])
            ->first();
    }

    public function updateColorLabels($old_color, $new_color, $balances, $company_id){
        $now = now();
        $logs = $this->getColorLabelChangeLogs($company_id, $balances->pluck('balance_id'));
        foreach ($balances as $balance) {
            $this->updateMatchingLogs($logs, $balance, $old_color, $new_color, $now);
        }
        if(!empty($this->_logs)){
            ColorLabelChangeLog::insert($this->_logs);
        }
    }

    private function getColorLabelChangeLogs($company_id, $balanceIds) {
        return ColorLabelChangeLog::where('company_id', $company_id)
            ->where('log_type_type', 'App\\Models\\Balance')
            ->whereIn('log_type_id', $balanceIds)
            ->where('log_type', ColorLabelChangeLog::TYPE_COLOR_CHANGED)
            ->selectRaw('*, MAX(labeled_at) as labeled_at')
            ->groupBy(DB::raw('JSON_UNQUOTE(JSON_EXTRACT(additional_data, "$.bucket_name_current")), log_type_id'))
            ->orderByDesc('labeled_at')
            ->get();
    }

    private function updateMatchingLogs($logs, $balance, $old_color, $new_color, $now) {
        $matchingLogs = $logs->where('log_type_id', $balance->balance_id);
        if ($matchingLogs->isNotEmpty()) {
            foreach ($matchingLogs as $log) {
                $data = json_decode($log->additional_data, true);
                if ($data && isset($data['bucket_name_current']) && $balance->bucket_name_current == $data['bucket_name_current']) {
                    $this->createNewLog($log, $data, $new_color, $old_color, $now);
                }
            }
        }
    }

    private function createNewLog($log, $data, $new_color, $old_color, $now) {
        $newLog = $log->replicate();
        $newLog->additional_data = json_encode(array_merge($data, ['color' => $new_color->hex_color]));
        $newLog->created_at = $now;
        $newLog->updated_at = $now;
        $newLog->labeled_at = $log->labeled_at ?? $now;
        $newLog->log_type = ColorLabelChangeLog::TYPE_LABEL_CHANGED;
        $newLog->description = "The color label was edited on the palette and updated from ['{$old_color->label}', '{$old_color->hex_color}'], to ['{$new_color->label}', '{$new_color->hex_color}']";
        $this->_logs[] = $newLog->toArray();
    }
    /**
     * @param $validator
     * @return void
     */
    public function UserCanAccessColor($validator) {
        $user = Auth::user();
        $userPermissionService = app('App\ARP\User\Services\UserPermissionService');
        $allowed = $userPermissionService->getAllowedPermissionKey(UserPermission::getColorLabelKeys(), $user->id, $user->permissions);
        if($allowed != UserPermission::EDIT_COLOR_LABEL) {
            $validator->after(function ($validator) {
                $validator->errors()->add('permissions error', __('validation.do_not_have_permissions'));
            });
        }
    }
}
