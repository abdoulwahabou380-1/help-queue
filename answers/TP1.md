Q1 Cette exclusion permet de protéger les informations sensibles et d'éviter d'alourdir inutilement le dépôt GitHub.

Exo 2 : 
Route d'accueil : Route::get('/', function () {
    return view('welcome');
  });

  - DB_CONNECTION : sqlite

   Nombre de migrations : 3

   - Champs Fillable : name, email, password. 

   Q2 : Le code d'erreur obtenu est 404 (Not Found), car la route /helo n'est pas définie dans le fichier routes/web.php. Seule la route /hello existe. Laravel ne trouve donc aucune route correspondant à cette adresse.

   