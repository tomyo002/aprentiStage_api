# SAE 4-01-api : ApprentiStage

## auteur
- Daret Tom (dare0005)
- Cordier Eugene (cord0048)
- Rolin Enzo (roli0007)
- Pazze Thomas (pazz0001)
- Sahin Ferdi (sahi0015)

## Langage et Framework
> **PHP**: 8.1  
> **Symfony**: 6.3.11  
> **PhpMyAdmin**: 5.2.1  
> **API**: 1.0.0
## Fonctionnalité du site
 
Ce site propose à un etudiant connecté de pouvoir s'inscrire à un stage et une alternance proposé en postant son cv.  
Un Administrateur est capable de modifier les données du site et aussi capable de gérer les inscriptions à fin de trier les cv.

## Installation / Configuration

configuration de composer
``` bash
composer install
```
## Serveur Web local

### Lancer le serveur web
Lancez le serveur Web local avec cette commande :
```bash
composer start
```
### Accès au serveur Web
Naviguez alors à partir de cette adresse : <http://localhost:8000>

## les tests
lancer tout les tests développé si dessous :
```shell
composer test
```

### Style de codage

Le code suit la recommandation [Symfony](https://symfony.com/doc/current/contributing/code/standards.html) :
- il peut être contrôlé avec
```shell
composer test:cs
```
- il peut être reformaté automatiquement avec :
```shell 
composer fix:cs
```

### les tests codeception
lance la construction de codeception avec :
```shell
composer build:codeception
```

Lance les tests codeception qui génère une nouvelle base avec :
```shell
composer test:codeception
```

## génération de la base de donnée
détruit l'ancienne et génère une nouvelle :
```shell
composer db
```


## lancement du docker
lancer le fichier run.sh

puis lancer la commande pour remplir la bd :
docker run --rm   --network=sae4-01-api_sae   -v ./docker:/request   mariadb:10.2.25   sh -c "mysql -h db -u user --password=MySuperPassw0rd sae_s4 < /request/dare0005_stage_sae4-01.sql"

