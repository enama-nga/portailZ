<?php

namespace App\Livewire;

use App\Http\Requests\PartenaireRequest;
use App\Livewire\Concerns\WithToast;
use App\Models\Partenaire;
use Exception;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;

class PartenaireForm extends Component
{
    use WithToast;

    public bool $open = false;
    public ?int $partenaireId = null;
    public string $nom = '';
    public ?string $description = '';
    public ?string $secteur = '';
    public ?string $status = '';
    public ?string $pointsfocaux = '';

    #[On('createRecord')]
    public function create(): void
    {
        $this->resetValidation();
        $this->reset(['partenaireId', 'nom', 'description', 'secteur', 'status', 'pointsfocaux']);
        $this->dispatch('open-partenaire-modal');
    }

    #[On('editRecord')]
    public function edit(int $id): void
    {
        try {
            $this->resetValidation();
            $this->reset(['partenaireId', 'nom', 'description', 'secteur', 'status', 'pointsfocaux']);

            $partenaire = Partenaire::findOrFail($id);

            $this->partenaireId = $partenaire->id;
            $this->nom = $partenaire->nom ?? '';
            $this->description = $partenaire->description ?? '';
            $this->secteur = $partenaire->secteur ?? '';
            $this->status = $partenaire->status ?? '';
            $this->pointsfocaux = $partenaire->pointsfocaux ?? '';

            $this->dispatch('open-partenaire-modal');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            $this->toastError(__('partenaire.messages.unexpected_error'));
        }
    }

    #[On('deleteRecord')]
    public function delete(int $id): void
    {
        try {
            $partenaire = Partenaire::findOrFail($id);
            $partenaire->delete();

            $this->toastSuccess(__('partenaire.messages.deleted_success'));
            $this->dispatch('refresh-table');
        } catch (Exception $e) {
            $this->toastError(__('partenaire.messages.unexpected_error'));
        }
    }

    public function save(): void
    {
        try {
            $validated = $this->validate();

            if ($this->partenaireId) {
                Partenaire::findOrFail($this->partenaireId)->update($validated);
                $this->toastSuccess(__('partenaire.messages.updated_success'));
            } else {
                Partenaire::create($validated);
                $this->toastSuccess(__('partenaire.messages.created_success'));
            }

            $this->close();
            $this->dispatch('refresh-table');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            $this->toastError(__('partenaire.messages.unexpected_error'));
        }
    }

    public function close(): void
    {
        $this->dispatch('close-partenaire-modal');
        $this->resetValidation();
        $this->reset(['partenaireId', 'nom', 'description', 'secteur', 'status', 'pointsfocaux']);
    }

    public function render()
    {
        return view('livewire.partenaire-form');
    }

    protected function rules(): array
    {
        return (new PartenaireRequest)->rules($this->partenaireId);
    }

    protected function messages(): array
    {
        return (new PartenaireRequest)->messages();
    }

    protected function validationAttributes(): array
    {
        return (new PartenaireRequest)->attributes();
    }
}
