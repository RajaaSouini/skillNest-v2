création des conteneurs
docker compose up -d --build
vérification 
docker compose ps


stopper : docker compose down -v
recreer et demarrer : docker compose up -d
lister : docker compose ps

docker compose exec db mysql -uroot -proot123 skillnest-v2

## Concepltion 
### Diagramme de cas d'utilisation 

un schéma UML qui représente les fonctionnalités d'un système du point de vue de ses utilisateurs externes, sans entrer dans le détail technique ni dans l'ordre exact des étapes

![alt text](docs/useCase.png)

### ERD

un schéma qui représente la structure logique d'une base de données

![alt text](docs/ERD.png)