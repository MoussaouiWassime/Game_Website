# SAE 2.01 - Déveoppement d'une application

## Auteurs :
- LOR Anthony (lor0041)
- MOUSSAOUI Wassime (mous0111)

## Configuration du projet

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

### 
