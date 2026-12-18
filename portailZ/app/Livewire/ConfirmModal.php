<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class ConfirmModal extends Component
{
    public bool $show = false;
    public string $title = '';
    public string $message = '';
    public string $dispatchEvent = '';
    public array $dispatchParams = [];
    public string $confirmLabel = '';
    public string $cancelLabel = '';
    public string $variant = 'danger'; // danger, warning, primary

    #[On('openConfirmModal')]
    public function open(
        string $title = '',
        string $message = '',
        string $dispatchEvent = '',
        array $dispatchParams = [],
        string $confirmLabel = '',
        string $cancelLabel = '',
        string $variant = 'danger'
    ): void {
        $this->title = $title ?: __('main.confirm_modal.title');
        $this->message = $message ?: __('main.confirm_modal.message');
        $this->dispatchEvent = $dispatchEvent;
        $this->dispatchParams = $dispatchParams;
        $this->confirmLabel = $confirmLabel ?: __('main.confirm_modal.confirm');
        $this->cancelLabel = $cancelLabel ?: __('main.confirm_modal.cancel');
        $this->variant = $variant;
        $this->show = true;
    }

    public function confirm(): void
    {
        if (! empty($this->dispatchEvent)) {
            $this->dispatch($this->dispatchEvent, ...$this->dispatchParams);
        }

        $this->close();
    }

    public function close(): void
    {
        $this->show = false;
        $this->reset(['dispatchEvent', 'dispatchParams']);
    }

    public function render()
    {
        return view('livewire.confirm-modal');
    }
}