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

Q5: La table tickets contient 7 colonnes : id, name, topic, description, status, created_at et updated_at.

Les colonnes created_at et updated_at sont générées automatiquement par Laravel grâce à la ligne :
$table->timestamps();

Elles permettent d'enregistrer respectivement la date de création et la date de dernière modification d'un ticket.
Q6 : MassAssignmentException. Laravel refuse l'affectation massive des champs qui ne sont pas autorises dans $fillable.

   Q7 : Mon ticket porte le numéro 4, car les tickets sont classés par ordre chronologique de création grâce à orderBy('created_at'). La variable $loop->iteration permet de numéroter automatiquement chaque ticket dans la liste. Mon ticket étant le dernier créé, il apparaît en quatrième position.

   BONUS : L'adresse /tickets/999 renvoie une erreur 404 (Not Found), car aucun ticket portant l'identifiant 999 n'existe dans la base de données. Laravel utilise le mécanisme Route Model Binding pour rechercher automatiquement le ticket correspondant à l'identifiant fourni.

   Question de fin de tp : 
   1. Lorsque l'on ouvre `/tickets`, la requête passe d'abord par `routes/web.php`, qui appelle la méthode `index()` du fichier `TicketController.php`. Le contrôleur utilise ensuite le modèle `Ticket.php` pour récupérer les tickets dans la base de données SQLite. Enfin, il transmet les données à la vue `tickets/index.blade.php`, qui utilise le layout `layouts/app.blade.php` pour afficher la page dans le navigateur.

   2. Une migration permet de créer, modifier ou supprimer des tables dans une base de données à partir du code. Elle est préférable à une création manuelle, car elle permet de versionner, automatiser et reproduire la structure de la base de données sur plusieurs ordinateurs.

3.  Laravel protège les modèles contre l'affectation massive non autorisée (Mass Assignment). Sans $fillable, les champs ne sont pas autorisés à être renseignés par la méthode create()L'ajout de $fillable permet d'autoriser explicitement les champs name, topic et description. 