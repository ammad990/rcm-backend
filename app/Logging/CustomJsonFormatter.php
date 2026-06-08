<?php

namespace App\Logging;

use Illuminate\Support\Facades\Request;
use Monolog\Formatter\JsonFormatter;

class CustomJsonFormatter extends JsonFormatter
{
    public function format(array $record): string
    {
        $record['context']['ip'] = Request::ip();
        $record['context']['user_agent'] = Request::header('User-Agent');
        $record['context']['environment'] = app()->environment();
        $record['context']['memory_usage'] = memory_get_usage();
        $record['context']['request_url'] = Request::fullUrl();
        $record['context']['http_method'] = Request::method();

        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10);
        foreach ($trace as $index => $traceItem) {
            if (isset($traceItem['file']) && strpos($traceItem['file'], 'vendor/') === false) {
                $record['context']['file'] = $traceItem['file'];
                $record['context']['line'] = $traceItem['line'];
                if (isset($trace[$index + 1])) {
                    $record['context']['method'] = $trace[$index + 1]['function'];
                }
                break;
            }
        }

        if (isset($record['level_name'])) {
            $record['status'] = $record['level_name'];
            unset($record['level_name']);
        }

        if (auth()->check()) {
            $user = auth()->user();
            $company = $user->company;

            $record['context']['user'] = [
                'id' => $user->id,
                'email' => $user->email,
                'name' => $user->first_name . ' ' . $user->last_name,
            ];

            if ($company) {
                $record['context']['company'] = [
                    'external_id' => $company->external_id,
                    'name' => $company->name,
                ];
            }
        }

        $ordered = [
            'timestamp' => $record['datetime']->format('Y-m-d H:i:s'),
            'status' => $record['status'] ?? null,
            'message' => $record['message'] ?? null,
            'context' => $record['context'] ?? [],
            'level' => $record['level'] ?? null,
            'channel' => $record['channel'] ?? null,
            'extra' => $record['extra'] ?? [],
        ];

        return $this->toJson($ordered, true) . ($this->appendNewline ? "\n" : '');
    }
}
