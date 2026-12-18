<?php

namespace App\Livewire;

use App\Http\Requests\RoleRequest;
use App\Livewire\Concerns\WithToast;
use App\Models\Role;
use Exception;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;

class RoleForm extends Component
{
    use WithToast;

    public bool $open = false;
    public ?int $roleId = null;
    public string $nom = '';
    public ?string $description = '';

    #[On('createRecord')]
    public function create(): void
    {
        $this->resetValidation();
        $this->reset(['roleId', 'nom', 'description']);
        $this->dispatch('open-role-modal');
    }

    #[On('editRecord')]
    public function edit(int $id): void
    {
        try {
            $this->resetValidation();
            $this->reset(['roleId', 'nom', 'description']);

            $role = Role::findOrFail($id);

            $this->roleId = $role->id;
            $this->nom = $role->nom ?? '';
            $this->description = $role->description ?? '';

            $this->dispatch('open-role-modal');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            $this->toastError(__('role.messages.unexpected_error'));
        }
    }

    #[On('deleteRecord')]
    public function delete(int $id): void
    {
        try {
            $role = Role::findOrFail($id);
            $role->delete();

            $this->toastSuccess(__('role.messages.deleted_success'));
            $this->dispatch('refresh-table');
        } catch (Exception $e) {
            $this->toastError(__('role.messages.unexpected_error'));
        }
    }

    public function save(): void
    {
        try {
            $validated = $this->validate();

            if ($this->roleId) {
                Role::findOrFail($this->roleId)->update($validated);
                $this->toastSuccess(__('role.messages.updated_success'));
            } else {
                Role::create($validated);
                $this->toastSuccess(__('role.messages.created_success'));
            }

            $this->close();
            $this->dispatch('refresh-table');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            $this->toastError(__('role.messages.unexpected_error'));
        }
    }

    public function close(): void
    {
        $this->dispatch('close-role-modal');
        $this->resetValidation();
        $this->reset(['roleId', 'nom', 'description']);
    }

    public function render()
    {
        return view('livewire.role-form');
    }

    protected function rules(): array
    {
        return (new RoleRequest)->rules($this->roleId);
    }

    protected function messages(): array
    {
        return (new RoleRequest)->messages();
    }

    protected function validationAttributes(): array
    {
        return (new RoleRequest)->attributes();
    }
}
