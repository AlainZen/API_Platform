# Symfony + Docker + Caddy Skeleton

## 1. Build & start containers
```
docker-compose up -d --build
```

## 2. Create Symfony project inside PHP container
```
docker-compose exec php bash
composer create-project symfony/skeleton .
```

## 3. Access project
Open: http://localhost
