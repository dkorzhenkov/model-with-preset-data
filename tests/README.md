Build container:

[See Makefile](../Makefile)

```bash
docker compose build --no-cache
```

Starting container:

```bash
docker compose up -d
```

Installing dependencies:

```bash
docker compose exec php composer install
```

Running tests:

```bash
docker compose exec php vendor/bin/phpunit tests
```
