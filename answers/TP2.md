Q1 : Non, les noms des tickets ne sont généralement pas les mêmes, car Laravel utilise Faker pour générer des données fictives et aléatoires à chaque exécution du seeder. 

Q2 : L'adresse /tickets/999 renvoie une erreur 404 (Not Found), car aucun ticket ne possède l'identifiant 999. C'est le mécanisme Route Model Binding de Laravel, déclenché par le paramètre Ticket $ticket de la méthode show(), qui recherche automatiquement le ticket dans la base de données. 

Q3 : Laravel renvoie une erreur 404, car les routes sont examinées de haut en bas. La route /tickets/{ticket} étant placée avant /tickets/create, Laravel interprète create comme l'identifiant d'un ticket. Aucun ticket ne correspondant à cet identifiant, Laravel renvoie une erreur 404. 

Q4 : Sans @csrf, Laravel renvoie une erreur 419 (Page Expired). Le jeton CSRF protège l'application contre les attaques de type Cross-Site Request Forgery (falsification de requête intersites), qui consistent à faire exécuter une action non autorisée à un utilisateur à son insu.

Q5 : Le nom précédemment saisi reste affiché dans le formulaire malgré l'erreur de validation.La partie de la vue responsable est :
value="{{ old('name') }}"
La fonction old() permet de récupérer les données précédemment saisies, évitant ainsi à l'utilisateur de les saisir à nouveau.

Q6 : Il faut toujours valider les données côté serveur, car un utilisateur peut modifier le code HTML du formulaire ou contourner la validation du navigateur. Dans notre cas, la règle :
Rule::in(Ticket::TOPICS) vérifie que le sujet appartient à la liste des sujets autorisés et rejette la valeur Cooking. La validation côté serveur garantit donc la sécurité et l'intégrité des données enregistrées.

Q7 : 
- _token : contient le jeton CSRF qui protege contre les attaques CSRF.
- _method : contient DELETE et permet a Laravel d'interpreter la requete POST comme une requete DELETE.

Q8 : Les cinq routes conservent les mêmes URI, méthodes HTTP, noms et actions. Seule leur déclaration dans web.php change : cinq routes sont remplacées par une seule déclaration Route::resource.
Cette dernière fonctionne sans modification du contrôleur, car les méthodes index, create, store, show et destroy respectent les conventions REST de LaraveL

Questions de fin de TP2

 Q1 : 
Laravel interpretait create comme un identifiant de ticket dans la route /tickets/{ticket}. Aucun ticket correspondant ne pouvait etre trouve, ce qui provoquait une erreur 404.

 Q2
@csrf protege contre les attaques CSRF (Cross-Site Request Forgery). Sans ce jeton, Laravel renvoie normalement une erreur 419 - Page Expired.

Q3
La validation cote serveur est indispensable car un utilisateur peut modifier le formulaire HTML ou contourner les restrictions du navigateur. Elle garantit la securite et l'integrite des donnees.

## Exercice 7 - Comparaison des routes

Reconstitution des routes attendues avant regroupement :

GET|HEAD  tickets           tickets.index
GET|HEAD  tickets/create    tickets.create
POST      tickets           tickets.store
GET|HEAD  tickets/{ticket}  tickets.show
DELETE    tickets/{ticket}  tickets.destroy

Routes attendues apres regroupement avec Route::resource :

GET|HEAD  tickets           tickets.index
GET|HEAD  tickets/create    tickets.create
POST      tickets           tickets.store
GET|HEAD  tickets/{ticket}  tickets.show
DELETE    tickets/{ticket}  tickets.destroy

Les routes restent fonctionnellement identiques.
Seule leur declaration est simplifiee.

## Verification historique des routes

### Avant regroupement - TP2-CP6
<?php

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello from Laravel!';
});

Route::get('/hello/{name}', function (string $name) {
    return view('hello', ['name' => $name]);
});

Route::get('/tickets', [TicketController::class, 'index'])
    ->name('tickets.index');

Route::get('/tickets/create', [TicketController::class, 'create'])
    ->name('tickets.create');

Route::post('/tickets', [TicketController::class, 'store'])
    ->name('tickets.store');

Route::get('/tickets/{ticket}', [TicketController::class, 'show'])
    ->name('tickets.show');
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');

### Apres regroupement - TP2-CP7
<?php

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello from Laravel!';
});

Route::get('/hello/{name}', function (string $name) {
    return view('hello', ['name' => $name]);
});

Route::get('/tickets', [TicketController::class, 'index'])
    ->name('tickets.index');

Route::get('/tickets/create', [TicketController::class, 'create'])
    ->name('tickets.create');

Route::post('/tickets', [TicketController::class, 'store'])
    ->name('tickets.store');

Route::get('/tickets/{ticket}', [TicketController::class, 'show'])
    ->name('tickets.show');

Route::resource('tickets', TicketController::class)
    ->only(['index', 'create', 'store', 'show', 'destroy']);

### Routes de la version finale

  GET|HEAD        tickets ?O
  POST            tickets ?O
  GET|HEAD        tickets/create tickets.create ?G TicketController?O
  GET|HEAD        tickets/{ticket} tickets.show ?G TicketContro?O
  PUT|PATCH       tickets/{ticket} tickets.update ?G TicketControll?O
  DELETE          tickets/{ticket} tickets.destroy ?G TicketControlle?O

         Showing [6] routes


