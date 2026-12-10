@extends('template.template')
@section('content')

    <section class="d-flex justify-content-between align-items-center mb-4">
        <h2> Gestion des Filières </h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreation">
            <i class="fa-solid fa-plus"></i> Ajouter
        </button>
    </section>

    {{-- Messages flash --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    {{-- Affichage des erreurs de validation (Création) --}}
    @if ($errors->ajout->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Erreur lors de l'ajout :</strong>
            <ul class="mb-0">
                @foreach ($errors->ajout->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    {{-- Tableau des filières --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle table-bordered">
            <thead class="table-light">
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Durée</th>
                    <th>Département</th>
                    <th>Créé le</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($filieres as $filiere)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $filiere->nom_filiere }}</td>
                        <td>{{ $filiere->description_filiere ?? 'Aucune description disponible' }}</td>
                        <td>{{ $filiere->duree_filiere }}</td>
                        {{-- On affiche le nom du département via la relation (si elle existe dans le modèle) --}}
                        <td>{{ $filiere->departement->nom_departement ?? $filiere->id_departement }}</td>
                        <td>{{ $filiere->created_at }}</td>

                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-sm btn-warning" title="Modifier"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEdition{{ $filiere->code_filiere }}">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" title="Supprimer"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalSuppression{{ $filiere->code_filiere }}">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Aucune filière enregistrée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal de création (HORS DE LA BOUCLE) --}}
    <div class="modal fade" id="modalCreation" tabindex="-1" aria-labelledby="modalCreationLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" method="POST" action="{{ route('filiere.store') }}">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="modalCreationLabel">Ajouter une filière</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="creation_nom_filiere" class="form-label">
                            Nom <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="creation_nom_filiere" name="nom_filiere"
                            class="form-control @error('nom_filiere', 'ajout') is-invalid @enderror"
                            maxlength="120" value="{{ old('nom_filiere') }}" required>
                        @error('nom_filiere', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="creation_description_filiere" class="form-label">Description</label>
                        <textarea id="creation_description_filiere" name="description_filiere"
                            class="form-control @error('description_filiere', 'ajout') is-invalid @enderror"
                            rows="3" maxlength="255">{{ old('description_filiere') }}</textarea>
                        @error('description_filiere', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="creation_duree_filiere" class="form-label">
                            Durée <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="creation_duree_filiere" name="duree_filiere"
                            class="form-control @error('duree_filiere', 'ajout') is-invalid @enderror"
                            maxlength="120" value="{{ old('duree_filiere') }}" required>
                        @error('duree_filiere', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="creation_id_departement" class="form-label">
                            Département <span class="text-danger">*</span>
                        </label>
                        {{-- ⚠️ On utilise name="id_departement" et on récupère la clé primaire --}}
                        <select id="creation_id_departement" name="id_departement"
                                class="form-select @error('id_departement', 'ajout') is-invalid @enderror" required>
                            <option value="">Sélectionner un département</option>
                            @foreach ($departments as $departement)
                                <option value="{{ $departement->id_departement }}" {{ old('id_departement') == $departement->id_departement ? 'selected' : '' }}>
                                    {{ $departement->nom_departement }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_departement', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa-solid fa-times"></i> Annuler
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-plus"></i> Ajouter
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modals d'édition + suppression --}}
    @foreach ($filieres as $filiere)

        {{-- Modal d'édition --}}
        <div class="modal fade" id="modalEdition{{ $filiere->code_filiere }}" tabindex="-1"
             aria-labelledby="modalEditionLabel{{ $filiere->code_filiere }}" aria-hidden="true">
            <div class="modal-dialog">
                {{-- ⚠️ Ajout de l'ID dans l'URL --}}
                <form class="modal-content bg-white" method="POST" action="{{ route('filiere.update', $filiere) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditionLabel{{ $filiere->code_filiere }}">
                            Modifier la filière
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="nom_filiere"
                                   class="form-control @error('nom_filiere', 'edition') is-invalid @enderror"
                                   maxlength="120" required value="{{ old('nom_filiere', $filiere->nom_filiere) }}">
                            @error('nom_filiere', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description_filiere"
                                      class="form-control @error('description_filiere', 'edition') is-invalid @enderror"
                                      rows="3" maxlength="255">{{ old('description_filiere', $filiere->description_filiere) }}</textarea>
                            @error('description_filiere', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Durée <span class="text-danger">*</span></label>
                            <input type="text" name="duree_filiere"
                                   class="form-control @error('duree_filiere', 'edition') is-invalid @enderror"
                                   maxlength="120" required value="{{ old('duree_filiere', $filiere->duree_filiere) }}">
                            @error('duree_filiere', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="edition_id_departement{{ $filiere->code_filiere }}" class="form-label">
                                Département <span class="text-danger">*</span>
                            </label>
                            <select id="edition_id_departement{{ $filiere->code_filiere }}" name="id_departement"
                                    class="form-select @error('id_departement', 'edition') is-invalid @enderror" required>
                                <option value="">Sélectionner un département</option>
                                @foreach ($departments as $departement)
                                    <option value="{{ $departement->id_departement }}"
                                        {{ old('id_departement', $filiere->id_departement) == $departement->id_departement ? 'selected' : '' }}>
                                        {{ $departement->nom_departement }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_departement', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fa-solid fa-times"></i> Annuler</button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal de confirmation de suppression --}}
        <div class="modal fade" id="modalSuppression{{ $filiere->code_filiere }}" tabindex="-1"
             aria-labelledby="modalSuppressionLabel{{ $filiere->code_filiere }}" aria-hidden="true">
            <div class="modal-dialog">
                {{-- ⚠️ Ajout de l'ID dans l'URL --}}
                <form class="modal-content bg-white" method="POST" action="{{ route('filiere.delete', $filiere) }}">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalSuppressionLabel{{ $filiere->code_filiere }}">
                            Confirmer la suppression
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        Voulez-vous vraiment supprimer la filière
                        <strong>{{ $filiere->nom_filiere }}</strong> ?
                        Cette action est irréversible.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fa-solid fa-times"></i> Annuler</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fa-solid fa-trash"></i> Supprimer
                        </button>
                    </div>
                </form>
            </div>
        </div>

    @endforeach
@endsection
