@extends('template.template')
@section('content')

    <section class="d-flex justify-content-between align-items-center mb-4">
        <h2>Fiche de l'utilisateur</h2>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Retour à la liste
        </a>
    </section>

    {{-- Identité --}}
    <div class="card mb-4">
        <div class="card-header"><strong>Identité</strong></div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Nom</dt>
                <dd class="col-sm-9">{{ $user->name_user }} {{ $user->last_name_user }}</dd>

                <dt class="col-sm-3">Matricule</dt>
                <dd class="col-sm-9">{{ $user->matricule }}</dd>

                <dt class="col-sm-3">E-mail</dt>
                <dd class="col-sm-9">{{ $user->email }}</dd>

                <dt class="col-sm-3">Téléphone</dt>
                <dd class="col-sm-9">{{ $user->phone_number }}</dd>

                <dt class="col-sm-3">Date de naissance</dt>
                <dd class="col-sm-9">{{ optional($user->date_of_birth)->format('d/m/Y') }}</dd>

                <dt class="col-sm-3">Sexe</dt>
                <dd class="col-sm-9">{{ $user->sexe === 'F' ? 'Féminin' : 'Masculin' }}</dd>
            </dl>
        </div>
    </div>

    {{-- Département et rôles --}}
    <div class="card mb-4">
        <div class="card-header"><strong>Département et rôles</strong></div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Département</dt>
                <dd class="col-sm-9">
                    {{ $user->departement->nom_departement ?? '—' }}
                    @if ($user->departement?->sigle_departement)
                        ({{ $user->departement->sigle_departement }})
                    @endif
                </dd>

                <dt class="col-sm-3">Rôles</dt>
                <dd class="col-sm-9">
                    @forelse ($user->roles as $role)
                        <span class="badge text-bg-secondary">{{ $role->libelle }}</span>
                    @empty
                        <span class="text-muted">Aucun rôle attribué</span>
                    @endforelse
                </dd>
            </dl>
        </div>
    </div>

    {{-- Inscriptions --}}
    <div class="card mb-4">
        <div class="card-header"><strong>Inscriptions</strong></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>N°</th>
                            <th>Classe</th>
                            <th>Année académique</th>
                            <th>Date d'inscription</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($user->inscriptions as $inscription)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $inscription->classe->code_classe ?? '—' }}</td>
                                <td>{{ $inscription->annee_academique->libelle_annee_academique ?? '—' }}</td>
                                <td>{{ optional($inscription->date_inscription)->format('d/m/Y') }}</td>
                                <td>{{ $inscription->statut_inscription }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Aucune inscription.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
