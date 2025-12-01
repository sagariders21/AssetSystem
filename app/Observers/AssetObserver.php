<?php

namespace App\Observers;

use App\Models\Asset;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AssetObserver
{
    /**
     * Handle the Asset "created" event.
     */
    public function created(Asset $asset): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => Asset::class,
            'model_id' => $asset->id,
            'new_values' => $asset->toArray(),
            'description' => "Created asset: {$asset->name}",
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Handle the Asset "updated" event.
     */
    public function updated(Asset $asset): void
    {
        $oldValues = $asset->getOriginal();
        $newValues = $asset->toArray();

        // Only log if there are actual changes
        if ($this->hasChanges($oldValues, $newValues)) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'updated',
                'model_type' => Asset::class,
                'model_id' => $asset->id,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'description' => "Updated asset: {$asset->name}",
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
            ]);
        }
    }

    /**
     * Handle the Asset "deleted" event.
     */
    public function deleted(Asset $asset): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => Asset::class,
            'model_id' => $asset->id,
            'old_values' => $asset->toArray(),
            'description' => "Deleted asset: {$asset->name}",
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Handle the Asset "restored" event.
     */
    public function restored(Asset $asset): void
    {
        //
    }

    /**
     * Handle the Asset "force deleted" event.
     */
    public function forceDeleted(Asset $asset): void
    {
        //
    }

    /**
     * Check if there are actual changes between old and new values
     */
    private function hasChanges(array $oldValues, array $newValues): bool
    {
        // Remove timestamps from comparison
        unset($oldValues['created_at'], $oldValues['updated_at']);
        unset($newValues['created_at'], $newValues['updated_at']);

        return $oldValues !== $newValues;
    }
}
