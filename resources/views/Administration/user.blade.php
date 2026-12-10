@extends('template.template')
@section('content')

    <section class="d-flex justify-content-between align-items-center mb-4">
        <h2> Gestion des Utilisateurs </h2>
        <button type="button" id="btnAjout" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreation">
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

    {{-- Erreurs de validation (Création) --}}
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

    {{-- Erreurs de validation (Modification) --}}
    @if ($errors->edition->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Erreur lors de la modification :</strong>
            <ul class="mb-0">
                @foreach ($errors->edition->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    {{-- Tableau des utilisateurs --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle table-bordered">
            <thead class="table-light">
                <tr>
                    <th>N°</th>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>E-mail</th>
                    <th>Département</th>
                    <th>Rôles</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->matricule }}</td>
                        <td>{{ $user->name_user }} {{ $user->last_name_user }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->departement->sigle_departement ?? $user->departement->nom_departement ?? '—' }}</td>
                        <td>
                            @forelse ($user->roles as $role)
                                <span class="badge text-bg-secondary">{{ $role->libelle }}</span>
                            @empty
                                <span class="text-muted">Aucun</span>
                            @endforelse
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-info" title="Voir la fiche">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-warning" title="Modifier"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEdition{{ $user->id_user }}">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" title="Supprimer"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalSuppression{{ $user->id_user }}">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Aucun utilisateur enregistré.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal de création --}}
    <div class="modal fade" id="modalCreation" tabindex="-1" aria-labelledby="modalCreationLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content bg-white" method="POST" action="{{ route('users.store') }}">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="modalCreationLabel">Ajouter un utilisateur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prénom / nom <span class="text-danger">*</span></label>
                            <input type="text" name="name_user" maxlength="120" required
                                   class="form-control @error('name_user', 'ajout') is-invalid @enderror"
                                   value="{{ old('name_user') }}">
                            @error('name_user', 'ajout')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Autre nom</label>
                            <input type="text" name="last_name_user" maxlength="120"
                                   class="form-control @error('last_name_user', 'ajout') is-invalid @enderror"
                                   value="{{ old('last_name_user') }}">
                            @error('last_name_user', 'ajout')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">E-mail <span class="text-danger">*</span></label>
                            <input type="email" name="email" maxlength="190" required
                                   class="form-control @error('email', 'ajout') is-invalid @enderror"
                                   value="{{ old('email') }}">
                            @error('email', 'ajout')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Matricule <span class="text-danger">*</span></label>
                            <input type="text" name="matricule" maxlength="30" required
                                   class="form-control @error('matricule', 'ajout') is-invalid @enderror"
                                   value="{{ old('matricule') }}">
                            @error('matricule', 'ajout')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Téléphone <span class="text-danger">*</span></label>
                            <input type="text" name="phone_number" maxlength="20" required
                                   class="form-control @error('phone_number', 'ajout') is-invalid @enderror"
                                   value="{{ old('phone_number') }}">
                            @error('phone_number', 'ajout')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Date de naissance <span class="text-danger">*</span></label>
                            <input type="date" name="date_of_birth" required
                                   class="form-control @error('date_of_birth', 'ajout') is-invalid @enderror"
                                   value="{{ old('date_of_birth') }}">
                            @error('date_of_birth', 'ajout')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Sexe <span class="text-danger">*</span></label>
                            <select name="sexe" required
                                    class="form-select @error('sexe', 'ajout') is-invalid @enderror">
                                <option value="">-- Choisir --</option>
                                <option value="M" @selected(old('sexe') === 'M')>Masculin</option>
                                <option value="F" @selected(old('sexe') === 'F')>Féminin</option>
                            </select>
                            @error('sexe', 'ajout')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Département <span class="text-danger">*</span></label>
                            <select name="id_departement" required
                                    class="form-select @error('id_departement', 'ajout') is-invalid @enderror">
                                <option value="">-- Choisir --</option>
                                @foreach ($departements as $departement)
                                    <option value="{{ $departement->id_departement }}"
                                            @selected(old('id_departement') == $departement->id_departement)>
                                        {{ $departement->nom_departement }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_departement', 'ajout')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rôles</label>
                            <select name="roles[]" multiple size="4"
                                    class="form-select @error('roles', 'ajout') is-invalid @enderror">
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id_role }}"
                                            @selected(in_array($role->id_role, old('roles', [])))>
                                        {{ $role->libelle }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Ctrl + clic pour en choisir plusieurs.</div>
                            @error('roles', 'ajout')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mot de passe <span class="text-danger">*</span></label>
                            <input type="password" name="password" minlength="8" required autocomplete="new-password"
                                   class="form-control @error('password', 'ajout') is-invalid @enderror">
                            @error('password', 'ajout')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirmation <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" minlength="8" required
                                   autocomplete="new-password" class="form-control">
                        </div>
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
    @foreach ($users as $user)
        @php
            // Les anciennes valeurs ne s'appliquent qu'au formulaire qui a échoué
            $echec = (string) old('edit_id') === (string) $user->id_user;
            $val   = fn ($champ, $actuel) => $echec ? old($champ, $actuel) : $actuel;
            $rolesChoisis = $echec
                ? old('roles', [])
                : $user->roles->pluck('id_role')->all();
        @endphp

        {{-- Modal d'édition --}}
        <div class="modal fade" id="modalEdition{{ $user->id_user }}" tabindex="-1"
             aria-labelledby="modalEditionLabel{{ $user->id_user }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form class="modal-content bg-white" method="POST" action="{{ route('users.update', $user) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="edit_id" value="{{ $user->id_user }}">

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditionLabel{{ $user->id_user }}">
                            Modifier l'utilisateur
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Prénom / nom <span class="text-danger">*</span></label>
                                <input type="text" name="name_user" maxlength="120" required
                                       class="form-control @if($echec) @error('name_user', 'edition') is-invalid @enderror @endif"
                                       value="{{ $val('name_user', $user->name_user) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Autre nom</label>
                                <input type="text" name="last_name_user" maxlength="120"
                                       class="form-control @if($echec) @error('last_name_user', 'edition') is-invalid @enderror @endif"
                                       value="{{ $val('last_name_user', $user->last_name_user) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">E-mail <span class="text-danger">*</span></label>
                                <input type="email" name="email" maxlength="190" required
                                       class="form-control @if($echec) @error('email', 'edition') is-invalid @enderror @endif"
                                       value="{{ $val('email', $user->email) }}">
                                @if ($echec)
                                    @error('email', 'edition')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Matricule <span class="text-danger">*</span></label>
                                <input type="text" name="matricule" maxlength="30" required
                                       class="form-control @if($echec) @error('matricule', 'edition') is-invalid @enderror @endif"
                                       value="{{ $val('matricule', $user->matricule) }}">
                                @if ($echec)
                                    @error('matricule', 'edition')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Téléphone <span class="text-danger">*</span></label>
                                <input type="text" name="phone_number" maxlength="20" required
                                       class="form-control @if($echec) @error('phone_number', 'edition') is-invalid @enderror @endif"
                                       value="{{ $val('phone_number', $user->phone_number) }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Date de naissance <span class="text-danger">*</span></label>
                                <input type="date" name="date_of_birth" required
                                       class="form-control @if($echec) @error('date_of_birth', 'edition') is-invalid @enderror @endif"
                                       value="{{ $val('date_of_birth', optional($user->date_of_birth)->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Sexe <span class="text-danger">*</span></label>
                                <select name="sexe" required class="form-select">
                                    <option value="M" @selected($val('sexe', $user->sexe) === 'M')>Masculin</option>
                                    <option value="F" @selected($val('sexe', $user->sexe) === 'F')>Féminin</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Département <span class="text-danger">*</span></label>
                                <select name="id_departement" required class="form-select">
                                    @foreach ($departements as $departement)
                                        <option value="{{ $departement->id_departement }}"
                                                @selected($val('id_departement', $user->id_departement) == $departement->id_departement)>
                                            {{ $departement->nom_departement }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Rôles</label>
                                <select name="roles[]" multiple size="4" class="form-select">
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id_role }}"
                                                @selected(in_array($role->id_role, $rolesChoisis))>
                                            {{ $role->libelle }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text">Ctrl + clic pour en choisir plusieurs.</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nouveau mot de passe</label>
                                <input type="password" name="password" minlength="8" autocomplete="new-password"
                                       class="form-control @if($echec) @error('password', 'edition') is-invalid @enderror @endif">
                                <div class="form-text">Laisser vide pour ne pas changer.</div>
                                @if ($echec)
                                    @error('password', 'edition')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirmation</label>
                                <input type="password" name="password_confirmation" minlength="8"
                                       autocomplete="new-password" class="form-control">
                            </div>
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
        <div class="modal fade" id="modalSuppression{{ $user->id_user }}" tabindex="-1"
             aria-labelledby="modalSuppressionLabel{{ $user->id_user }}" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content bg-white" method="POST" action="{{ route('users.delete', $user) }}">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalSuppressionLabel{{ $user->id_user }}">
                            Confirmer la suppression
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        Voulez-vous vraiment supprimer l'utilisateur
                        <strong>{{ $user->name_user }} {{ $user->last_name_user }}</strong> ?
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

    {{-- Rouvre le bon modal quand la validation a échoué --}}
    @if ($errors->ajout->any() || $errors->edition->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                @if ($errors->ajout->any())
                    document.getElementById('btnAjout').click();
                @elseif (old('edit_id'))
                    var bouton = document.querySelector('[data-bs-target="#modalEdition{{ old('edit_id') }}"]');
                    if (bouton) { bouton.click(); }
                @endif
            });
        </script>
    @endif
@endsection
