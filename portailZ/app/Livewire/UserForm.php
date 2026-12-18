<?php

namespace App\Livewire;

use App\Http\Requests\UserRequest;
use App\Livewire\Concerns\WithToast;
use App\Models\Partenaire;
use App\Models\Role;
use App\Models\User;
use Exception;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;

class UserForm extends Component
{
    use WithToast;

    public bool $open = false;
    public ?int $userId = null;
    public string $name = '';
    public ?string $email = '';
    public ?string $password = '';
    public ?string $partenaire = '';
    public bool $active = true;
    public ?string $role = '';
    public ?string $lang = '';

    #[On('createRecord')]
    public function create(): void
    {
        $this->resetValidation();
        $this->reset(['userId', 'name', 'email', 'password', 'partenaire', 'active', 'role', 'lang']);
        $this->dispatch('open-user-modal');
    }

    #[On('editRecord')]
    public function edit(int $id): void
    {
        try {
            $this->resetValidation();
            $this->reset(['userId', 'name', 'email', 'password', 'partenaire', 'active', 'role', 'lang']);

            $user = User::findOrFail($id);

            $this->userId = $user->id;
            $this->name = $user->name ?? '';
            $this->email = $user->email ?? '';
            $this->password = $user->password ?? '';
            $this->partenaire = $user->partenaire ?? '';
            $this->active = (bool) $user->active;
            $this->role = $user->role ?? '';
            $this->lang = $user->lang ?? '';

            $this->dispatch('open-user-modal');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            $this->toastError(__('user.messages.unexpected_error'));
        }
    }

    #[On('deleteRecord')]
    public function delete(int $id): void
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();

            $this->toastSuccess(__('user.messages.deleted_success'));
            $this->dispatch('refresh-table');
        } catch (Exception $e) {
            $this->toastError(__('user.messages.unexpected_error'));
        }
    }

    public function save(): void
    {
        try {
            $validated = $this->validate();

            if ($this->userId) {
                User::findOrFail($this->userId)->update($validated);
                $this->toastSuccess(__('user.messages.updated_success'));
            } else {
                User::create($validated);
                $this->toastSuccess(__('user.messages.created_success'));
            }

            $this->close();
            $this->dispatch('refresh-table');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            $this->toastError(__('user.messages.unexpected_error'));
        }
    }

    public function close(): void
    {
        $this->dispatch('close-user-modal');
        $this->resetValidation();
        $this->reset(['userId', 'name', 'email', 'password', 'partenaire', 'active', 'role', 'lang']);
    }

    public function render()
    {
        return view('livewire.user-form', [
            'partenaires' => Partenaire::orderBy('nom')->get(['id', 'nom']),
            'roles' => Role::orderBy('nom')->get(['id', 'nom']),
        ]);
    }

    protected function rules(): array
    {
        return (new UserRequest)->rules($this->userId);
    }

    protected function messages(): array
    {
        return (new UserRequest)->messages();
    }

    protected function validationAttributes(): array
    {
        return (new UserRequest)->attributes();
    }
}
