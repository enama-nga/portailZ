<?php

namespace App\Livewire;

use App\Http\Requests\EnvironmentRequest;
use App\Livewire\Concerns\WithToast;
use App\Models\Environment;
use Exception;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Validation\ValidationException;

class EnvironmentForm extends Component
{
    use WithToast;

    public bool $open = false;
    public ?int $environmentId = null;
    public string $name = '';
    public ?string $description = '';


    #[On('createRecord')]
    public function create(): void
    {
        $this->resetValidation();
        $this->reset(['environmentId', 'name', 'description']);
        $this->dispatch('open-environment-modal');
    }

    #[On('editRecord')]
    public function edit(int $id): void
    {
        try {

            $this->resetValidation();
            $this->reset(['environmentId', 'name', 'description']);

            $environment = Environment::findOrFail($id);

            $this->environmentId = $environment->id;
            $this->name = $environment->name;
            $this->description = $environment->description ?? '';

            $this->dispatch('open-environment-modal');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            $this->toastError(__('Error unexpected'));
        }
    }

    #[On('deleteRecord')]
    public function delete(int $id): void
    {
        try {
            $environment = Environment::findOrFail($id);
            $environment->delete(); // Suppression douce (remplit la colonne deleted_at)

            $this->toastSuccess(__('Environment deleted successfully.'));
            $this->dispatch('refresh-table');
        } catch (Exception $e) {
            $this->toastError(__('Error unexpected'));
        }
    }

    public function save(): void
    {
        try {
            $validated = $this->validate();

            if ($this->environmentId) {
                Environment::findOrFail($this->environmentId)->update($validated);
                $this->toastSuccess(__('Environment updated successfully.'));
            } else {
                Environment::create($validated);
                $this->toastSuccess(__('Environment created successfully.'));
            }

            $this->close();
            $this->dispatch('refresh-table');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            $this->toastError(__('Error unexpected'));
        }
    }


    public function close(): void
    {
         $this->dispatch('close-environment-modal');
        $this->resetValidation();
        $this->reset(['environmentId', 'name', 'description']);
    }

    public function render()
    {
        return view('livewire.environment-form');
    }

    protected function rules(): array
    {
        return (new EnvironmentRequest)->rules($this->environmentId);
    }

    protected function messages(): array
    {
        return (new EnvironmentRequest)->messages();
    }

    protected function validationAttributes(): array
    {
        return (new EnvironmentRequest)->attributes();
    }
}
