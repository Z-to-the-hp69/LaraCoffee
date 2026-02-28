<?php

namespace App\Http\Controllers;

use App\Models\{AppSetting, AuditLog, User};
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function auditLogs(Request $request)
    {
        $title = 'Audit Logs';

        $query = AuditLog::with('user')
            ->where('action', 'not like', 'admin.user_%')
            ->orderBy('created_at', 'desc');

        $action = trim((string)$request->query('action', ''));
        $entityType = trim((string)$request->query('entity_type', ''));
        $userId = $request->query('user_id');

        if ($action !== '') {
            $query->where('action', 'like', '%' . $action . '%');
        }

        if ($entityType !== '') {
            $query->where('entity_type', 'like', '%' . $entityType . '%');
        }

        if ($userId !== null && $userId !== '') {
            $query->where('user_id', (int)$userId);
        }

        $logs = $query->paginate(50)->withQueryString();
        $adminUsers = User::orderBy('username')->get(['id', 'username']);

        return view('admin/audit_logs', compact('title', 'logs', 'adminUsers', 'action', 'entityType', 'userId'));
    }

    public function couponSettings()
    {
        $title = 'Coupon Settings';
        $couponValueMmk = appSettingInt('coupon_value_mmk', 1000);

        return view('admin/coupon_settings', compact('title', 'couponValueMmk'));
    }

    public function couponSettingsUpdate(Request $request)
    {
        $validatedData = $request->validate([
            'coupon_value_mmk' => 'required|integer|min:0|max:100000000',
        ]);

        $value = (int) $validatedData['coupon_value_mmk'];

        AppSetting::updateOrCreate(
            ['key' => 'coupon_value_mmk'],
            ['value' => (string) $value]
        );

        auditLog(
            action: 'admin.coupon_settings_updated',
            description: 'Updated fixed coupon value',
            entityType: 'AppSetting',
            entityId: null,
            meta: ['coupon_value_mmk' => $value]
        );

        myFlasherBuilder(message: 'Coupon value updated successfully.', success: true);
        return back();
    }
}
