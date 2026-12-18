<?php

namespace App\Livewire;

use App\Http\Requests\DataRequest;
use App\Livewire\Concerns\WithToast;
use App\Models\Data;
use Exception;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Models\User;
use App\Notifications\NewFileTransferNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;


class DataForm extends Component
{
    use WithToast;

    public bool $open = false;
    public ?int $dataId = null;
    public string $reference = '';
    public ?string $titre = '';
    public ?string $description = '';
    public ?string $fichier_nom = '';
    public ?string $fichier_taille = '';
    public ?string $extension = '';
    public ?string $nombre_lignes = '';
    public ?string $periode = '';
    public ?string $statut = '';
    public ?string $motif_rejet = '';
    public ?string $partenaire_id = '';
    public ?string $user_id = '';

    #[On('createRecord')]
    public function create(): void
    {
        $this->resetValidation();
        $this->reset(['dataId', 'reference', 'titre', 'description', 'fichier_nom', 'fichier_taille', 'extension', 'nombre_lignes', 'periode', 'statut', 'motif_rejet', 'partenaire_id', 'user_id']);
        $this->dispatch('open-data-modal');
    }

    #[On('editRecord')]
    public function edit(int $id): void
    {
        try {
            $this->resetValidation();
            $this->reset(['dataId', 'reference', 'titre', 'description', 'fichier_nom', 'fichier_taille', 'extension', 'nombre_lignes', 'periode', 'statut', 'motif_rejet', 'partenaire_id', 'user_id']);

            $data = Data::findOrFail($id);

            $this->dataId = $data->id;
            $this->reference = $data->reference ?? '';
            $this->titre = $data->titre ?? '';
            $this->description = $data->description ?? '';
            $this->fichier_nom = $data->fichier_nom ?? '';
            $this->fichier_taille = $data->fichier_taille ?? '';
            $this->extension = $data->extension ?? '';
            $this->nombre_lignes = $data->nombre_lignes ?? '';
            $this->periode = $data->periode ?? '';
            $this->statut = $data->statut ?? '';
            $this->motif_rejet = $data->motif_rejet ?? '';
            $this->partenaire_id = $data->partenaire_id ?? '';
            $this->user_id = $data->user_id ?? '';

            $this->dispatch('open-data-modal');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            $this->toastError(__('data.messages.unexpected_error'));
        }
    }

    #[On('deleteRecord')]
    public function delete(int $id): void
    {
        try {
            $data = Data::findOrFail($id);
            $data->delete();

            $this->toastSuccess(__('data.messages.deleted_success'));
            $this->dispatch('refresh-table');
        } catch (Exception $e) {
            $this->toastError(__('data.messages.unexpected_error'));
        }
    }

   /* public function save(): void
    {
        try {
            $validated = $this->validate();

            if ($this->dataId) {
                Data::findOrFail($this->dataId)->update($validated);
                $this->toastSuccess(__('data.messages.updated_success'));
            } else {
                Data::create($validated);
                
                $this->toastSuccess(__('data.messages.created_success'));
            }

            $this->close();
            $this->dispatch('refresh-table');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            $this->toastError(__('data.messages.unexpected_error'));
        }
    }*/

         public function save(): void
    {
        try {
            $validated = $this->validate();

            if ($this->dataId) {
                Data::findOrFail($this->dataId)->update($validated);
                $this->toastSuccess(__('data.messages.updated_success'));
            } else {
                $newData = Data::create($validated);

                // Notifier les utilisateurs ayant le rôle "admin"
                $sender = Auth::user();
                $senderStructure = $sender->partenaireName->nom ?? __('data.create.not_defined');

                $admins = User::whereHas('roleName', function ($query) {
                    $query->where('nom', 'admin');
                })->get();

                if ($admins->isNotEmpty()) {
                    Notification::send($admins, new NewFileTransferNotification(
                        senderName: $sender->name,
                        partnerName: $senderStructure,
                        filesCount: 1,
                        transferUrl: route('data.show', $newData)
                    ));
                }

                $this->toastSuccess(__('data.messages.created_success'));
            }

            $this->close();
            $this->dispatch('refresh-table');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            $this->toastError(__('data.messages.unexpected_error'));
        }
    }

    public function close(): void
    {
        $this->dispatch('close-data-modal');
        $this->resetValidation();
        $this->reset(['dataId', 'reference', 'titre', 'description', 'fichier_nom', 'fichier_taille', 'extension', 'nombre_lignes', 'periode', 'statut', 'motif_rejet', 'partenaire_id', 'user_id']);
    }

    public function render()
    {
        return view('livewire.data-form');
    }

    protected function rules(): array
    {
        return (new DataRequest)->rules($this->dataId);
    }

    protected function messages(): array
    {
        return (new DataRequest)->messages();
    }

    protected function validationAttributes(): array
    {
        return (new DataRequest)->attributes();
    }
}
