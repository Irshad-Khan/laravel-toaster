<?php

namespace Balouch\Toaster\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Balouch\Toaster\Services\Toaster success(string $message, array $options = [])
 * @method static \Balouch\Toaster\Services\Toaster error(string $message, array $options = [])
 * @method static \Balouch\Toaster\Services\Toaster warning(string $message, array $options = [])
 * @method static \Balouch\Toaster\Services\Toaster info(string $message, array $options = [])
 * @method static \Illuminate\Support\Collection get()
 * @method static \Balouch\Toaster\Services\Toaster clear()
 * @method static \Balouch\Toaster\Services\Toaster validationErrors($validator)
 * @method static \Balouch\Toaster\Services\Toaster flash()
 * @method static bool has()
 * @method static int count()
 * @method static string toJson()
 * @method static array toArray()
 *
 * @see \Balouch\Toaster\Services\Toaster
 */
class Toaster extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'toaster';
    }
}
