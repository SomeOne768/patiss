# Patiss

Marketplace de pâtisseries "fait maison / artisanat" — Symfony 7.4 avec Docker, PHP 8.4 et outils de qualité.
Base construite à partir du template [symfony-template](https://github.com/SomeOne768/symfony-template).

> État : fondation (scaffolding). Aucune fonctionnalité métier implémentée. Voir [SPEC.md](./SPEC.md) pour le cahier des charges.

## Structure

- `docker/` : conteneurs PHP, Nginx, MySQL, Node
- `service-app/` : application Symfony

## Installation

Prérequis : [docker](https://docs.docker.com/engine/install/)

Configurez votre fichier d'environnement (peut se faire plus tard) :

```bash
cp service-app/.env.dist service-app/.env
```

Laissez le Makefile faire le travail :

```bash
make init
```

### Ajouter un hostname et HTTPS (optionnel)

Pour tester sur `https://patiss.local` :

#### Installer une autorité de certification
```bash
sudo apt install mkcert
sudo apt install libnss3-tools
mkcert -install
```

#### Générer votre certificat
```bash
mkcert patiss.local
mv patiss.local.pem docker/nginx/certs/patiss.local.pem
mv patiss.local-key.pem docker/nginx/certs/patiss.local-key.pem
```

#### Ajouter le hostname dans /etc/hosts
```bash
sudo nano /etc/hosts
# Ajouter :  127.0.0.1 patiss.local
```

Redémarrez ensuite votre navigateur.

## Commandes utiles

```bash
make up              # (re) start the application
make php-cs-fixer    # PHP-CS-Fixer
make phpstan         # PHPStan
make rector          # Rector
make twigcs          # TwigCS
make arkitect        # PHPArkitect
make qa-core         # Full QA CI
make qa-test         # Full test CI
make qa-full         # Full QA + Test CI
make vendor          # install/build dependencies
make yarn-watch      # detect changes on css/js files
make dump-load       # Recreate the db with the data
make dump-generate   # Update the dump
make behat           # Run Behat test
...
```

## Garder le template à jour (fork)

```bash
make fetch-template-update   # add remote branch reference
make merge-template-update   # merge updates
```

## Troubleshooting

### Port déjà utilisé

Soit vous changez le port utilisé, soit vous arrêtez le service qui l'utilise.

Exemple d'erreur :

```bash
Error response from daemon: ... failed to bind host port 0.0.0.0:80/tcp: address already in use
```

Qui utilise le port ?

```bash
sudo lsof -i :80
```

Arrêter Apache et retirer le démarrage auto :

```bash
sudo systemctl stop apache2.service
sudo systemctl disable apache2.service
```

Ou changez le port d'entrée de nginx dans `docker-compose.yml` :

```yaml
  nginx:
    ports:
      - "443:443"
      - "80:80"   # -> "8080:80"
```
