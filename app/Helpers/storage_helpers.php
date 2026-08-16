<?php

if (! function_exists('storage_public')) {
    /**
     * Format a date into a human-readable string.
     */
    function storage_public() : Illuminate\Contracts\Filesystem\Filesystem
    {
        return \Illuminate\Support\Facades\Storage::disk('public');
    }
}

if (! function_exists('storage_assets')) {
    /**
     * Format a date into a human-readable string.
     */
    function storage_assets() : Illuminate\Contracts\Filesystem\Filesystem
    {
        return \Illuminate\Support\Facades\Storage::disk('assets');
    }
}
