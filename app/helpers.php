<?php

use App\Models\AppSetting;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Session;

function myFlasherBuilder($message, $success = false, $failed = false)
{
    if ($success == true) {
        $status = "success";
        $logo = "check-circle-fill";
    } else if ($failed == true) {
        $status = "danger";
        $logo = "exclamation-triangle-fill";
    }

    Session::flash('message', '<div class="alert alert-' . $status . ' d-flex justify-content-between align-items-center mt-3" role="alert">
        <i class="bi bi-' . $logo . ' me-2" style="font-size:1.5rem"></i>
        <div>' . $message . '</div>
        <button type="button" class="btn-close ms-auto p-2 bd-highlight" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>');
}

function auditLog(
    string $action,
    ?string $description = null,
    ?string $entityType = null,
    $entityId = null,
    array $meta = [],
    ?int $userId = null
): void {
    try {
        $request = request();

        AuditLog::create([
            'user_id' => $userId ?? optional(auth()->user())->id,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => $description,
            'meta' => empty($meta) ? null : $meta,
            'ip_address' => $request ? $request->ip() : null,
            'user_agent' => $request ? $request->userAgent() : null,
        ]);
    } catch (\Throwable $th) {
        // Keep primary request flow safe even if audit write fails.
    }
}

function appSettingValue(string $key, $default = null)
{
    static $cache = [];

    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }

    try {
        $value = AppSetting::where('key', $key)->value('value');
        $cache[$key] = $value !== null ? $value : $default;
    } catch (\Throwable $th) {
        $cache[$key] = $default;
    }

    return $cache[$key];
}

function appSettingInt(string $key, int $default = 0): int
{
    return (int) appSettingValue($key, $default);
}
