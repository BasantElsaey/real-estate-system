<?php
if(!function_exists('setting')){
    function setting($key,$default = null){
        return cache()->rememberForever('setting_'.$key, function() use ($key, $default) {
            // return the first matching setting from the database
            $setting = \App\Models\Setting::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }
}
