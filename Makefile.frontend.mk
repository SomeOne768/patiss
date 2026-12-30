#################################
### Frontend (yarn / webpack encore)
#################################

.PHONY: yarn yarn-install yarn-dev yarn-watch yarn-build yarn-add yarn-audit yarn-check

## Install the frontend dependencies (pure lockfile)
yarn:
	$(YARN) install --pure-lockfile --quiet

## Install the frontend dependencies without --pure-lockfile (when yarn.lock needs updating)
yarn-install:
	$(YARN) install

## Build the assets for development
yarn-dev:
	$(YARN) run --quiet dev

## Watch for changes and rebuild the assets
yarn-watch:
	$(YARN) run --quiet watch

## Build the assets for production
yarn-build:
	$(YARN) run --quiet build

## Add new packages (ex: make yarn-add packages="lodash")
yarn-add:
	$(YARN) add $(packages)

## Audit the frontend dependencies for known vulnerabilities
yarn-audit:
	$(YARN) audit

## Check that package.json is in sync with yarn.lock
yarn-check:
	$(YARN) install --check-files
