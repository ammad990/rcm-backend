<?php

namespace app\Http\Controllers\API;

use App\ARP\ExternalReport\Services\ExternalReportService;
use App\Http\Controllers\Controller;
use App\Http\Resources\ExternalReport\ExternalReport as ExternalReportResource;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Microsoft\Kiota\Authentication\Oauth\ClientCredentialContext;
use Microsoft\Kiota\Authentication\PhpLeagueAccessTokenProvider;
use App\Http\Requests\GlCode\GlCodeRequest;
use Illuminate\Http\JsonResponse;
class ExternalReportController extends Controller
{
  private $externalReportService;

  public function __construct(ExternalReportService $externalReportService)
  {
    $this->externalReportService = $externalReportService;
  }

    public function getExternalReports() {
        return ExternalReportResource::collection($this->externalReportService->getExternalReports());
    }

    public function getReportToken(string $groupId, string $reportId) {
        $context = new ClientCredentialContext(
            env('PCC_TENANT_ID'),
            env('PCC_CLIENT_ID'),
            env('PCC_CLIENT_SECRET')
        );

        $tokenProvider = new PhpLeagueAccessTokenProvider($context, [env('PCC_SCOPE')]);
        $token = $tokenProvider->getAuthorizationTokenAsync(env('PCC_ACCESS_ENDPOINT'))->wait();

        $reportUrl = env('PCC_TOKEN_ENDPOINT')."/groups/{$groupId}/reports/{$reportId}/GenerateToken";
        $report_token = Http::acceptJson()->withToken($token)->post($reportUrl, ['accessLevel' => 'View']);
        $user = auth()->user();
        Log::info("Dashboard - Power BI - Data visualization at {$user->company?->name} ({$user->company?->external_id}) by {$user->name}");
        return response()->json([
            'accessToken' => $report_token->body()
        ], 200);
    }

    public function manageGlCodes(GlCodeRequest $request) {
        $this->externalReportService->createUpdateGlCode($request->gl_codes);
        return new JsonResponse(['message' => 'Changes saved successfully']);
    }
}
