# SAE 2.01 - Déveoppement d'une application

## Auteurs :
- LOR Anthony (lor0041)
- MOUSSAOUI Wassime (mous0111)


## Configurations générales

## Style de codage

### Installation par Composer de PHP CS Fixer

```
composer search fixer
composer require friendsofphp/php-cs-fixer --dev
php vendor/bin/php-cs-fixer
```

### Utilisation en ligne de commande

```
php vendor/bin/php-cs-fixer fix --dry-run
php vendor/bin/php-cs-fixer fix --dry-run --diff
php vendor/bin/php-cs-fixer fix
```

## Amélioration de la DX

### Création du shell (droits + execution)

```
setfacl -m u::rwx bin/run-server.sh

bin/run-server.sh
```

### Création script shell

#### Ajout des scripts json
```
"start:linux": "bin/run-server.sh"
"test:cs": "php vendor/bin/php-cs-fixer fix --dry-run",  
"fix:cs": "php vendor/bin/php-cs-fixer fix"
```

#### Modification de mypdo.ini

```
[mypdo]  
dsn =  
username =  
password =   
``` 

#### Modification dans le run-server.sh
```
APP_DIR="$PWD" php -d display_errors -S localhost:8000 -t public/  
```


## Fonctionnalité de l'application

### Page d'accueil

Il propose une liste de liens de genres et une liste de liens de catégories, de jeux vidéo.

### Page d'un genre / Page d'une catégorie

Lorsque l'on clique sur un lien cela nous mène vers une liste de jeux appartenant
à la catégorie ou à le genre. Chaque jeu possède un poster, un titre, l'année de sortie
et sa description. Un lien permet de voir l'ensemble des détails du jeu.

### Page d'un jeu

Le page du jeu propose est composé du poster, les OS compatible pour jouer, le developpeur de ce dernier,
mais également son prix, et sa métacritique. Le tout accompagné de sa description complète.
Un jeu possède plusieurs genres et catégories, qui sont représentés sous la forme de liens, qui mènent eux
mêmes vers les pages du genre ou catégorie sélectionné.
