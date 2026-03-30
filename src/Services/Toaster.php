<?php

namespace Balouch\Toaster\Services;

use Illuminate\Session\Store as Session;
use Illuminate\Support\Collection;

class Toaster
{
    /**
     * Session key for storing toasts
     */
    const SESSION_KEY = 'toasts';

    /**
     * Session instance
     */
    protected Session $session;

    /**
     * Toast types
     */
    const TYPE_SUCCESS = 'success';
    const TYPE_ERROR = 'error';
    const TYPE_WARNING = 'warning';
    const TYPE_INFO = 'info';

    /**
     * Constructor
     */
    public function __construct(Session $session)
    {
        $this->session = $session;
    }

    /**
     * Add a success toast
     *
     * @param string $message
     * @param array $options
     * @return self
     */
    public function success(string $message, array $options = []): self
    {
        return $this->addToast(self::TYPE_SUCCESS, $message, $options);
    }

    /**
     * Add an error toast
     *
     * @param string $message
     * @param array $options
     * @return self
     */
    public function error(string $message, array $options = []): self
    {
        return $this->addToast(self::TYPE_ERROR, $message, $options);
    }

    /**
     * Add a warning toast
     *
     * @param string $message
     * @param array $options
     * @return self
     */
    public function warning(string $message, array $options = []): self
    {
        return $this->addToast(self::TYPE_WARNING, $message, $options);
    }

    /**
     * Add an info toast
     *
     * @param string $message
     * @param array $options
     * @return self
     */
    public function info(string $message, array $options = []): self
    {
        return $this->addToast(self::TYPE_INFO, $message, $options);
    }

    /**
     * Add a toast message
     *
     * @param string $type
     * @param string $message
     * @param array $options
     * @return self
     */
    protected function addToast(string $type, string $message, array $options = []): self
    {
        $toasts = $this->getToastsFromSession();

        $toasts[] = [
            'type' => $type,
            'message' => $message,
            'options' => array_merge($this->getDefaultOptions(), $options),
            'id' => uniqid('toast_', true),
            'timestamp' => now()->timestamp,
        ];

        $this->session->flash(self::SESSION_KEY, $toasts);

        return $this;
    }

    /**
     * Get all toast messages
     *
     * @return Collection
     */
    public function get(): Collection
    {
        return collect($this->getToastsFromSession());
    }

    /**
     * Get toasts from session
     *
     * @return array
     */
    protected function getToastsFromSession(): array
    {
        return $this->session->get(self::SESSION_KEY, []);
    }

    /**
     * Clear all toast messages
     *
     * @return self
     */
    public function clear(): self
    {
        $this->session->forget(self::SESSION_KEY);

        return $this;
    }

    /**
     * Get default options from config
     *
     * @return array
     */
    protected function getDefaultOptions(): array
    {
        return config('toaster', [
            'position' => 'top-right',
            'timeout' => 3000,
            'animation' => 'fade',
        ]);
    }

    /**
     * Add validation error toasts
     *
     * @param \Illuminate\Contracts\Validation\Validator|\Illuminate\Support\MessageBag $validator
     * @return self
     */
    public function validationErrors($validator): self
    {
        $messages = $validator instanceof \Illuminate\Contracts\Validation\Validator
            ? $validator->errors()
            : $validator;

        foreach ($messages->all() as $message) {
            $this->error($message);
        }

        return $this;
    }

    /**
     * Flash toasts for the next request
     *
     * @return self
     */
    public function flash(): self
    {
        $toasts = $this->getToastsFromSession();
        
        if (!empty($toasts)) {
            $this->session->flash(self::SESSION_KEY, $toasts);
        }

        return $this;
    }

    /**
     * Check if there are any toast messages
     *
     * @return bool
     */
    public function has(): bool
    {
        return !$this->get()->isEmpty();
    }

    /**
     * Get the count of toast messages
     *
     * @return int
     */
    public function count(): int
    {
        return $this->get()->count();
    }

    /**
     * Get toasts as JSON for API responses
     *
     * @return string
     */
    public function toJson(): string
    {
        return $this->get()->toJson();
    }

    /**
     * Get toasts as array for API responses
     *
     * @return array
     */
    public function toArray(): array
    {
        return $this->get()->toArray();
    }
}
