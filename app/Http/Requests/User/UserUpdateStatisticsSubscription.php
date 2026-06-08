<?php

namespace App\Http\Requests\User;

use App\Models\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Gate;

class UserUpdateStatisticsSubscription extends FormRequest
{
    private $state = [
        User::STATISTICS_SUBSCRIPTION_DISABLE,
        User::STATISTICS_SUBSCRIPTION_DAILY,
        User::STATISTICS_SUBSCRIPTION_WEEKLY,
        User::STATISTICS_SUBSCRIPTION_MONTHLY,
    ];

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $response = Gate::inspect('updateStatisticsSubscription', User::class);
        if (!$response->allowed()) {
            throw new HttpResponseException(response()->json(['message' => $response->message()], $response->code()));
        }
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'state' => 'required|integer|in:'.implode(',', $this->state),
        ];
    }
}
