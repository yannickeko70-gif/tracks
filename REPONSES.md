# TP API REST - Réponses

## Résultats des tests

| Test | Requête | Code | Corps obtenu |
|---|---|---|---|
| T1 | POST /salles | 201 | Message « Salle créée avec succès. » et la salle (id 1) |
| T2 | GET /salles?batiment=Bâtiment A | 200 | total : 2 (Amphi 300, Salle 101) |
| T3 | GET /salles/1 | 200 | Amphi 300, 300 places, Bâtiment A |
| T4 | GET /salles/9999 | 404 | "No query results for model [App\Models\Salle] 9999" |
| T5 | POST /salles {"nbre_place": -4} | 422 | Erreurs sur libelle_salle, nbre_place, batiment_salle |
| T6 | PATCH /salles/1 {"nbre_place": 280} | 200 | Salle modifiée, nbre_place : 280 |
| T7 | PUT /salles/1 {"nbre_place": 280} | 422 | libelle_salle et batiment_salle obligatoires |
| T8 | DELETE /salles/2 puis GET /salles/2 | 204 puis 404 | Corps vide, puis salle introuvable |

**En-tête Accept (1.3)** : avec `Accept: text/html`, T5 renvoyait une redirection 302 vers la page d'accueil. Après `shouldRenderJsonWhen`, il renvoie 422 en JSON, et T4 renvoie 404 en JSON.

## Réflexion 1
Le groupe `web` gère les cookies, la session, le partage des erreurs, la vérification CSRF et le route model binding. Le groupe `api` ne contient par défaut que le route model binding (SubstituteBindings).
L'attaque CSRF exploite le cookie de session que le navigateur envoie automatiquement. L'API est sans état et ne s'authentifie pas avec ce cookie, donc le jeton CSRF n'y est pas exigé.

## Réflexion 2
`create()` et `edit()` servent à afficher des formulaires HTML. Une API ne renvoie que des données : c'est le client (web, mobile) qui construit ses formulaires, puis appelle `store` ou `update`.

## Réflexion 3
PATCH modifie seulement les champs envoyés (T6 : 200). PUT attend la ressource complète (T7 : 422).
La différence vient de `$partiel = $request->isMethod('patch');`, utilisé par `$requis = $partiel ? 'sometimes' : 'required';`.

## Réflexion 4
409 Conflict signifie que la requête est correcte mais incompatible avec l'état actuel de la ressource. 400 désignerait une requête mal formée, et 500 un bug du serveur.
Sans ce test, la suppression en cascade effacerait sans avertissement toutes les séances de la salle.

## Réflexion 5
Ce n'est pas réaliste : deux bâtiments peuvent avoir chacun une « Salle 101 ». L'unicité doit porter sur le couple (libellé, bâtiment) :

```php
Rule::unique('salle', 'libelle_salle')
    ->where(fn ($q) => $q->where('batiment_salle', request('batiment_salle')))
    ->ignore($salle?->id_salle, 'id_salle'),
```

Pour que la règle reste valable en PATCH, il faut ajouter dans `update()`, avant la validation :

```php
if ($request->isMethod('patch')) {
    $request->mergeIfMissing($salle->only(['libelle_salle', 'batiment_salle']));
}
```
## Tests de la Partie 2

| Ressource | Résultats |
|---|---|
| Départements | liste 200, création 201, sigle déjà pris 422, PATCH 200, suppression 204, introuvable 404, utilisateurs rattachés 409, filières rattachées 409 |
| Filières | filtre 200, création 201, détail 200, PATCH 200, code modifié 422, UE rattachée 409, suppression 204, introuvable 404 |
| Niveaux | liste 200, création 201, détail 200, PUT 200, filière inexistante 422, classe rattachée 409, suppression 204 |

## Réflexion 6
Le paramètre déduit est `{niveau}`. `apiResource` met le nom de la ressource au singulier avec `Str::singular()`, qui applique les règles de l'anglais. `->parameters(['niveaux' => 'niveau'])` impose le nom du paramètre.
L'écrire explicitement est prudent, car les règles anglaises peuvent mal traiter un mot français. Le paramètre ne correspondrait alors plus à la variable `$niveau` et le route model binding ne chargerait pas le bon modèle.

## Réflexion 7
La façon de répondre a changé : redirection avec message flash côté web, JSON avec code 409 ou 204 côté API. Les vérifications (utilisateurs, filières) sont identiques.
Cette règle est donc une règle métier : elle devrait vivre à un seul endroit (modèle ou service) utilisé par les deux contrôleurs, pour éviter la duplication.

## Réflexion 8
`$primaryKey = 'code_filiere'` indique la colonne recherchée, `$incrementing = false` que la clé n'est pas un auto-incrément, et `$keyType = 'string'` qu'elle est une chaîne.
Pour un `code_filiere` envoyé dans une modification, je réponds 422 : l'ignorer en silence ferait croire au client que le code a été changé.

## Réflexion 9
`attach()` tenterait de réinsérer les mêmes liens au deuxième PUT, ce qui violerait la clé primaire de `filiere_niveau` (erreur 500).
`syncWithoutDetaching()` ne créerait pas de doublon, mais ne retirerait jamais les filières absentes de la liste.
`sync()` remplace la liste par celle envoyée : c'est le comportement attendu d'un PUT, avec le même résultat à chaque envoi.

## Tests de la Partie 3

Ajout 302 vers la liste avec message de succès ; modification sans mot de passe : le hash en base reste identique ; e-mail déjà pris : erreur affichée dans le modal d'édition ; suppression d'un utilisateur sans inscription ni séance : réussie ; avec inscriptions ou séances : refusée avec un message.

## Réflexion 10
`User::create($data)` reçoit la clé `roles`, mais la table `users` n'a pas de colonne `roles`. Cela ne provoque pas d'erreur SQL parce que Laravel ne garde que les attributs listés dans `$fillable` : les autres sont ignorés en silence. `roles` n'y figure pas, donc elle n'atteint jamais la requête INSERT. Les rôles sont enregistrés à part, avec `$user->roles()->sync(...)`.
`$fillable` protège contre l'attaque par assignation de masse (mass assignment). Sans lui, un utilisateur malveillant pourrait ajouter dans la requête des champs que le formulaire ne propose pas (par exemple `email_verified_at`) et les voir écrits en base.
La validation joue aussi un rôle : `validate()` ne renvoie que les clés qui ont des règles, donc les champs en trop sont déjà écartés avant `create()`.

## Réflexion 11
`$hidden` retire des attributs (ici `password` et `remember_token`) lorsque le modèle est converti en tableau ou en JSON. Une vue Blade lit les attributs un par un (`{{ $user->name_user }}`) et n'affiche que ce qu'on lui demande : le hash n'apparaît pas, sauf si on écrit `$user->password`.
Une route `GET /api/users` ferait `response()->json($users)`, c'est-à-dire sérialiser tout le modèle. Sans `$hidden`, le hash du mot de passe de chaque utilisateur serait envoyé à n'importe quel client, et l'API est publique pour l'instant. `$hidden` est donc une protection essentielle dès que les modèles sont renvoyés en JSON.
