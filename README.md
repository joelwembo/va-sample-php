# va-sample-php

Minimal PHP application used as a sample deployment target by the Valtunox
provisioner. Uses the `php:8.3-apache` image with a small rewrite rule to route
everything through `public/index.php`.

## Endpoints

| Method | Path      | Returns                                 |
|--------|-----------|-----------------------------------------|
| GET    | `/`       | HTML landing page (`public/index.html`) |
| GET    | `/health` | JSON health payload                     |

## Configuration

Apache listens on port 80 inside the container. Expose it on whatever host port
the Valtunox provisioner configures (typically `app_port`).

## Build and run

### Docker

```
docker build -t va-sample-php .
docker run --rm -p 8000:80 va-sample-php
```

Then open http://localhost:8000.

### Local

```
php -S 0.0.0.0:8000 -t public public/index.php
```

## License

MIT — see [LICENSE](LICENSE).
