# Patiss

Marketplace de pâtisseries "fait maison / artisanat" — **Symfony 8.2** avec Docker, PHP 8.4 et outils de qualité.
Base construite à partir du template [symfony-template](https://github.com/SomeOne768/symfony-template).

> 📚 Voir [STACK.md](./STACK.md) pour le détail de la stack (Docker, Makefiles, outils qualité, tests, CI).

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

`make help` liste toutes les commandes disponibles. Les principales :

```bash
make up              # (re)start the containers
make down            # stop the containers
make vendor          # install PHP deps + build frontend assets
make yarn-watch      # detect changes on css/js files
make db-reset        # recreate the DEV database from the dump
make dump-generate   # update the dump
make phpunit         # PHPUnit (unit)
make phpunit-functional  # PHPUnit functional tests
make behat           # Behat tests
make qa-core         # code quality: cs-fixer + rector + phpstan + phparkitect + twigcs
make qa-test         # tests: phpunit + functional + behat
make qa-full         # qa-core + qa-test
make security        # composer audit
make consume-message # consume the async Messenger queue (redis)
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
