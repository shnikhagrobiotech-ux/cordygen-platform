<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
Route::prefix('v1')->group(function () {
    Route::get('/health', function () {
        $checks = [];
        try { DB::connection()->getPdo(); $checks['database'] = 'ok'; } catch (Throwable) { $checks['database'] = 'unavailable'; }
        try { Redis::connection()->ping(); $checks['redis'] = 'ok'; } catch (Throwable) { $checks['redis'] = 'unavailable'; }
        try { Storage::disk()->exists('.health'); $checks['storage'] = 'ok'; } catch (Throwable) { $checks['storage'] = 'unavailable'; }
        $ok = ! in_array('unavailable', $checks, true);
        return response()->json(['status' => $ok ? 'ok' : 'degraded', 'app' => 'backend', 'env' => app()->environment(), 'checks' => $checks], $ok ? 200 : 503);
    });
});
