<?php

namespace App\Livewire\Concerns;

trait WithToast
{
    public function toastSuccess(string $message, ?string $title = null): void
    {
        $this->dispatch('toast-toast', [
            'message' => $message,
            'type'    => 'success',
            'icon'    => 'fas-check-circle',
            'title'   => $title ?? __('Success'),
        ]);
    }

    public function toastError(string $message, ?string $title = null): void
    {
        $this->dispatch('toast-toast', [
            'message' => $message,
            'icon'    => 'fas-exclamation-circle',
            'type'    => 'danger',
            'title'   => $title ?? __('Error'),
        ]);
    }


    public function toastWarning(string $message, ?string $title = null): void
    {
        $this->dispatch('toast-toast', [
            'message' => $message,
            'icon'    => 'fas-exclamation-triangle',
            'type'    => 'warning',
            'title'   => $title ?? __('Warning'),
        ]);
    }

    public function toastInfo(string $message, ?string $title = null): void
    {
        $this->dispatch('toast-toast', [
            'message' => $message,
            'icon'    => 'fas-info-circle',
            'type'    => 'info',
            'title'   => $title ?? __('Info'),
        ]);
    }
}