Q1 Cette exclusion permet de protéger les informations sensibles et d'éviter d'alourdir inutilement le dépôt GitHub.

Exo 2 : 
Route d'accueil : Route::get('/', function () {
    return view('welcome');
  });

  - DB_CONNECTION : sqlite

   Nombre de migrations : 3

   - Champs Fillable : name, email, password. 

   Q2 : Le code d'erreur obtenu est 404 (Not Found), car la route /helo n'est pas définie dans le fichier routes/web.php. Seule la route /hello existe. Laravel ne trouve donc aucune route correspondant à cette adresse.

   Q3: L'adresse /hello/a/b ne fonctionne pas et renvoie une erreur 404 (Not Found), car la route /hello/{name} accepte un seul segment après /hello, alors que l'adresse /hello/a/b en contient deux (a et b). Elle ne correspond donc à aucune route définie.

   Q4 : Le navigateur affiche Hello <marquee>Bob! sous forme de texte, sans animation. Les doubles accolades {{ }} de Blade échappent automatiquement les caractères HTML pour empêcher leur interprétation par le navigateur et protéger l'application contre les attaques XSS.