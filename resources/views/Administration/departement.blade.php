@extends('template.template')
@section('content')

    <section class="d-flex justify-content-between align-items-center mb-4">
        <h2> Gestion des Départements </h2>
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
            <strong>Erreur lors de la création :</strong>
            <ul class="mb-0">
                @foreach ($errors->ajout->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    {{-- Tableau des départements --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle table-bordered">
            <thead class="table-light">
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    <th>Sigle</th>
                    <th>Description</th>
                    <th>Logo</th>
                    <th>Créé le</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($departments as $departement)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $departement->nom_departement }}</td>
                        <td>{{ $departement->sigle_departement }}</td>
                        <td>{{ $departement->description_departement ?? 'Aucune description disponible' }}</td>
                        <td>
                            @if ($departement->logo_departement)
                                <img src="{{ Storage::url($departement->logo_departement) }}"
                                     alt="{{ $departement->nom_departement }}"
                                     style="max-height:50px; max-width:80px;">
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $departement->created_at }}</td>
                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-sm btn-warning" title="Modifier"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEdition{{ $departement->id_departement }}">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" title="Supprimer"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalSuppression{{ $departement->id_departement }}">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Aucun département enregistré.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal de création --}}
    <div class="modal fade" id="modalCreation" tabindex="-1" aria-labelledby="modalCreationLabel" aria-hidden="true">
        <div class="modal-dialog">
            {{-- ⚠️ AJOUT DE enctype="multipart/form-data" ICI --}}
            <form class="modal-content" method="POST" action="{{ route('departement.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="modalCreationLabel">Ajouter un département</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="creation_nom_departement" class="form-label">
                            Nom <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="creation_nom_departement" name="nom_departement"
                               class="form-control @error('nom_departement', 'ajout') is-invalid @enderror"
                               maxlength="120" value="{{ old('nom_departement') }}" required>
                        @error('nom_departement', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="creation_sigle_departement" class="form-label">
                            Sigle <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="creation_sigle_departement" name="sigle_departement"
                               class="form-control @error('sigle_departement', 'ajout') is-invalid @enderror"
                               maxlength="20" value="{{ old('sigle_departement') }}" required>
                        @error('sigle_departement', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="creation_description_departement" class="form-label">Description</label>
                        <textarea id="creation_description_departement" name="description_departement"
                                  class="form-control @error('description_departement', 'ajout') is-invalid @enderror"
                                  rows="3" maxlength="255">{{ old('description_departement') }}</textarea>
                        @error('description_departement', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="creation_logo_departement" class="form-label">Logo</label>
                        <input type="file" id="creation_logo_departement" name="logo_departement"
                               accept="image/png, image/jpeg, image/gif, image/webp"
                               class="form-control @error('logo_departement', 'ajout') is-invalid @enderror">
                        <div class="form-text">Formats acceptés : JPG, PNG, JPEG, GIF, WEBP (2 Mo max).</div>
                        @error('logo_departement', 'ajout')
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
    @foreach ($departments as $departement)

        {{-- Modal d'édition --}}
        <div class="modal fade" id="modalEdition{{ $departement->id_departement }}" tabindex="-1"
             aria-labelledby="modalEditionLabel{{ $departement->id_departement }}" aria-hidden="true">
            <div class="modal-dialog">
                {{-- ⚠️ AJOUT DE enctype="multipart/form-data" ICI AUSSI --}}
                <form class="modal-content bg-white" method="POST" action="{{ route('departement.update', $departement) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditionLabel{{ $departement->id_departement }}">
                            Modifier le département
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="nom_departement"
                                   class="form-control @error('nom_departement', 'edition') is-invalid @enderror"
                                   maxlength="120" required value="{{ old('nom_departement', $departement->nom_departement) }}">
                            @error('nom_departement', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sigle <span class="text-danger">*</span></label>
                            <input type="text" name="sigle_departement"
                                   class="form-control @error('sigle_departement', 'edition') is-invalid @enderror"
                                   maxlength="20" required value="{{ old('sigle_departement', $departement->sigle_departement) }}">
                            @error('sigle_departement', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description_departement"
                                      class="form-control @error('description_departement', 'edition') is-invalid @enderror"
                                      rows="3" maxlength="255">{{ old('description_departement', $departement->description_departement) }}</textarea>
                            @error('description_departement', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="edition_logo_departement{{ $departement->id_departement }}" class="form-label">Logo</label>
                            <input type="file" id="edition_logo_departement{{ $departement->id_departement }}"
                                   name="logo_departement"
                                   accept="image/png, image/jpeg, image/gif, image/webp"
                                   class="form-control @error('logo_departement', 'edition') is-invalid @enderror">
                            <div class="form-text">Formats acceptés : JPG, PNG, JPEG, GIF, WEBP (2 Mo max).</div>
                            @error('logo_departement', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fa-solid fa-times"></i> Annuler
                        </button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal de confirmation de suppression --}}
        <div class="modal fade" id="modalSuppression{{ $departement->id_departement }}" tabindex="-1"
             aria-labelledby="modalSuppressionLabel{{ $departement->id_departement }}" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content bg-white" method="POST" action="{{ route('departement.delete', $departement) }}">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalSuppressionLabel{{ $departement->id_departement }}">
                            Confirmer la suppression
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        Voulez-vous vraiment supprimer le département
                        <strong>{{ $departement->nom_departement }}</strong> ?
                        Cette action est irréversible.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fa-solid fa-times"></i> Annuler
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fa-solid fa-trash"></i> Supprimer
                        </button>
                    </div>
                </form>
            </div>
        </div>

    @endforeach
@endsection
