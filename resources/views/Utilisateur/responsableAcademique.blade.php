@extends('template.template')
@section('content')

    <section class="d-flex justify-content-between align-items-center mb-4">
        <h2> Gestion des Responsables Académiques </h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreation">
            <i class="fa-solid fa-plus"></i> Ajouter
        </button>
    </section>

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

    {{-- Tableau des responsables --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle table-bordered">
            <thead class="table-light">
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Matricule</th>
                    <th>Téléphone</th>
                    <th>Date naissance</th>
                    <th>Sexe</th>
                    <th>Département</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($responsables as $responsable)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $responsable->name_user }}</td>
                        <td>{{ $responsable->last_name_user ?? '—' }}</td>
                        <td>{{ $responsable->email }}</td>
                        <td>{{ $responsable->matricule }}</td>
                        <td>{{ $responsable->phone_number }}</td>
                        <td>{{ $responsable->date_of_birth }}</td>
                        <td>{{ $responsable->sexe }}</td>
                        <td>{{ $responsable->departement->nom_departement ?? '—' }}</td>
                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-sm btn-warning" title="Modifier"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEdition{{ $responsable->id_user }}">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" title="Supprimer"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalSuppression{{ $responsable->id_user }}">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">Aucun responsable académique enregistré.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- MODAL DE CRÉATION --}}
    <div class="modal fade" id="modalCreation" tabindex="-1" aria-labelledby="modalCreationLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            {{-- CORRECTION : route('responsableAcademique.store') --}}
            <form class="modal-content" method="POST" action="{{ route('responsableAcademique.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCreationLabel">Ajouter un responsable académique</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nom <span class="text-danger">*</span></label>
                        <input type="text" name="name_user" class="form-control @error('name_user', 'ajout') is-invalid @enderror" maxlength="255" value="{{ old('name_user') }}" required>
                        @error('name_user', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="last_name_user" class="form-control @error('last_name_user', 'ajout') is-invalid @enderror" maxlength="255" value="{{ old('last_name_user') }}">
                        @error('last_name_user', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email', 'ajout') is-invalid @enderror" maxlength="255" value="{{ old('email') }}" required>
                        @error('email', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Matricule <span class="text-danger">*</span></label>
                        <input type="text" name="matricule" class="form-control @error('matricule', 'ajout') is-invalid @enderror" maxlength="255" value="{{ old('matricule') }}" required>
                        @error('matricule', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Téléphone <span class="text-danger">*</span></label>
                        <input type="text" name="phone_number" class="form-control @error('phone_number', 'ajout') is-invalid @enderror" maxlength="255" value="{{ old('phone_number') }}" required>
                        @error('phone_number', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date de naissance <span class="text-danger">*</span></label>
                        <input type="date" name="date_of_birth" class="form-control @error('date_of_birth', 'ajout') is-invalid @enderror" value="{{ old('date_of_birth') }}" required>
                        @error('date_of_birth', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sexe <span class="text-danger">*</span></label>
                        <select name="sexe" class="form-select @error('sexe', 'ajout') is-invalid @enderror" required>
                            <option value="">-- Choisir --</option>
                            <option value="M" @selected(old('sexe') == 'M')>Masculin</option>
                            <option value="F" @selected(old('sexe') == 'F')>Féminin</option>
                        </select>
                        @error('sexe', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Département <span class="text-danger">*</span></label>
                        <select name="id_departement" class="form-select @error('id_departement', 'ajout') is-invalid @enderror" required>
                            <option value="">Sélectionner un département</option>
                            @foreach ($departements as $departement)
                                <option value="{{ $departement->id_departement }}" @selected(old('id_departement') == $departement->id_departement)>
                                    {{ $departement->nom_departement }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_departement', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mot de passe <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control @error('password', 'ajout') is-invalid @enderror" minlength="8" required>
                        @error('password', 'ajout')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODALS D'ÉDITION ET DE SUPPRESSION --}}
    @foreach ($responsables as $responsable)
        {{-- Modal d'édition --}}
        <div class="modal fade" id="modalEdition{{ $responsable->id_user }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content bg-white" method="POST" action="{{ route('responsableAcademique.update', $responsable->id_user) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Modifier le responsable académique</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="name_user" class="form-control @error('name_user', 'edition') is-invalid @enderror" maxlength="255" value="{{ old('name_user', $responsable->name_user) }}" required>
                            @error('name_user', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Prénom</label>
                            <input type="text" name="last_name_user" class="form-control @error('last_name_user', 'edition') is-invalid @enderror" maxlength="255" value="{{ old('last_name_user', $responsable->last_name_user) }}">
                            @error('last_name_user', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email', 'edition') is-invalid @enderror" maxlength="255" value="{{ old('email', $responsable->email) }}" required>
                            @error('email', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Matricule <span class="text-danger">*</span></label>
                            <input type="text" name="matricule" class="form-control @error('matricule', 'edition') is-invalid @enderror" maxlength="255" value="{{ old('matricule', $responsable->matricule) }}" required>
                            @error('matricule', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Téléphone <span class="text-danger">*</span></label>
                            <input type="text" name="phone_number" class="form-control @error('phone_number', 'edition') is-invalid @enderror" maxlength="255" value="{{ old('phone_number', $responsable->phone_number) }}" required>
                            @error('phone_number', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date de naissance <span class="text-danger">*</span></label>
                            <input type="date" name="date_of_birth" class="form-control @error('date_of_birth', 'edition') is-invalid @enderror" value="{{ old('date_of_birth', $responsable->date_of_birth) }}" required>
                            @error('date_of_birth', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sexe <span class="text-danger">*</span></label>
                            <select name="sexe" class="form-select @error('sexe', 'edition') is-invalid @enderror" required>
                                <option value="M" @selected(old('sexe', $responsable->sexe) == 'M')>Masculin</option>
                                <option value="F" @selected(old('sexe', $responsable->sexe) == 'F')>Féminin</option>
                            </select>
                            @error('sexe', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Département <span class="text-danger">*</span></label>
                            <select name="id_departement" class="form-select @error('id_departement', 'edition') is-invalid @enderror" required>
                                @foreach ($departements as $departement)
                                    <option value="{{ $departement->id_departement }}" @selected(old('id_departement', $responsable->id_departement) == $departement->id_departement)>
                                        {{ $departement->nom_departement }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_departement', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nouveau mot de passe (laisser vide pour conserver)</label>
                            <input type="password" name="password" class="form-control @error('password', 'edition') is-invalid @enderror" minlength="8">
                            @error('password', 'edition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-warning">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal de suppression --}}
        <div class="modal fade" id="modalSuppression{{ $responsable->id_user }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content bg-white" method="POST" action="{{ route('responsableAcademique.delete', $responsable->id_user) }}">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Voulez-vous vraiment supprimer le responsable académique <strong>{{ $responsable->name_user }} {{ $responsable->last_name_user }}</strong> ?
                        Cette action est irréversible.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection
