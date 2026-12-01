Q1 : Non, les noms des tickets ne sont g�n�ralement pas les m�mes, car Laravel utilise Faker pour g�n�rer des donn�es fictives et al�atoires � chaque ex�cution du seeder. 

Q2 : L'adresse /tickets/999 renvoie une erreur 404 (Not Found), car aucun ticket ne poss�de l'identifiant 999. C'est le m�canisme Route Model Binding de Laravel, d�clench� par le param�tre Ticket $ticket de la m�thode show(), qui recherche automatiquement le ticket dans la base de donn�es. 

Q3 : Laravel renvoie une erreur 404, car les routes sont examin�es de haut en bas. La route /tickets/{ticket} �tant plac�e avant /tickets/create, Laravel interpr�te create comme l'identifiant d'un ticket. Aucun ticket ne correspondant � cet identifiant, Laravel renvoie une erreur 404. 

Q4 : Sans @csrf, Laravel renvoie une erreur 419 (Page Expired). Le jeton CSRF prot�ge l'application contre les attaques de type Cross-Site Request Forgery (falsification de requ�te intersites), qui consistent � faire ex�cuter une action non autoris�e � un utilisateur � son insu.

Q5 : Le nom pr�c�demment saisi reste affich� dans le formulaire malgr� l'erreur de validation.La partie de la vue responsable est :
value="{{ old('name') }}"
La fonction old() permet de r�cup�rer les donn�es pr�c�demment saisies, �vitant ainsi � l'utilisateur de les saisir � nouveau.

Q6 : Il faut toujours valider les donn�es c�t� serveur, car un utilisateur peut modifier le code HTML du formulaire ou contourner la validation du navigateur. Dans notre cas, la r�gle :
Rule::in(Ticket::TOPICS) v�rifie que le sujet appartient � la liste des sujets autoris�s et rejette la valeur Cooking. La validation c�t� serveur garantit donc la s�curit� et l'int�grit� des donn�es enregistr�es.

Q7 : 
- _token : contient le jeton CSRF qui protege contre les attaques CSRF.
- _method : contient DELETE et permet a Laravel d'interpreter la requete POST comme une requete DELETE.

Q8 : Les cinq routes conservent les m�mes URI, m�thodes HTTP, noms et actions. Seule leur d�claration dans web.php change : cinq routes sont remplac�es par une seule d�claration Route::resource.
Cette derni�re fonctionne sans modification du contr�leur, car les m�thodes index, create, store, show et destroy respectent les conventions REST de LaraveL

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


