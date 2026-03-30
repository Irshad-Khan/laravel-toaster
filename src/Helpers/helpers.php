<?php

if (!function_exists('toast')) {
    /**
     * Get the Toaster service instance
     *
     * @return \Balouch\Toaster\Services\Toaster
     */
    function toast()
    {
        return app('toaster');
    }
}

if (!function_exists('toaster')) {
    /**
     * Alias for toast() function
     *
     * @return \Balouch\Toaster\Services\Toaster
     */
    function toaster()
    {
        return toast();
    }
}

if (!function_exists('toast_success')) {
    /**
     * Quick success toast helper
     *
     * @param string $message
     * @param array $options
     * @return \Balouch\Toaster\Services\Toaster
     */
    function toast_success(string $message, array $options = [])
    {
        return toast()->success($message, $options);
    }
}

if (!function_exists('toast_error')) {
    /**
     * Quick error toast helper
     *
     * @param string $message
     * @param array $options
     * @return \Balouch\Toaster\Services\Toaster
     */
    function toast_error(string $message, array $options = [])
    {
        return toast()->error($message, $options);
    }
}

if (!function_exists('toast_warning')) {
    /**
     * Quick warning toast helper
     *
     * @param string $message
     * @param array $options
     * @return \Balouch\Toaster\Services\Toaster
     */
    function toast_warning(string $message, array $options = [])
    {
        return toast()->warning($message, $options);
    }
}

if (!function_exists('toast_info')) {
    /**
     * Quick info toast helper
     *
     * @param string $message
     * @param array $options
     * @return \Balouch\Toaster\Services\Toaster
     */
    function toast_info(string $message, array $options = [])
    {
        return toast()->info($message, $options);
    }
}

if (!function_exists('toast_validation_errors')) {
    /**
     * Quick validation errors toast helper
     *
     * @param \Illuminate\Contracts\Validation\Validator|\Illuminate\Support\MessageBag $validator
     * @return \Balouch\Toaster\Services\Toaster
     */
    function toast_validation_errors($validator)
    {
        return toast()->validationErrors($validator);
    }
}
