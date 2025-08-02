
# Services Sidebar (15 Services Spécifiques)

Ce projet inclut un **seeder** pour injecter automatiquement les 15 services fournis.
Après configuration de `.env` et connexion à la base, lance:

```bash
php artisan migrate --force
php artisan db:seed --class=ServiceSeeder --force
```

Ensuite, la **sidebar** affichera ces services dans **l'ordre demandé**.
