# Sot Pecheur

```text
#####  ###  #####     ####  #####  #### #   # ##### #   # ####
#     #   #   #       #   # #     #     #   # #     #   # #   #
##### #   #   #       ####  ####  #     ##### ####  #   # ####
    # #   #   #       #     #     #     #   # #     #   # #  #
#####  ###    #       #     #####  #### #   # #####  ###  #   #
```

Sot Pecheur is a public, Laravel-based platform for running authorized phishing simulations. Companies can use it to assess how their team members respond to simulated phishing emails and train them to recognize and report suspicious messages.

## Local installation

You’ll need Git, PHP 8.3 or later with the PDO SQLite extension, and Composer 2.2 or later.

1. Clone the repository, install the PHP dependencies, and create your local configuration.

   ```sh
   git clone https://github.com/rpigu-i/Sot-Pecheur.git
   cd Sot-Pecheur
   composer install
   cp .env.example .env
   php artisan key:generate
   touch database/database.sqlite
   ```

2. Set `DB_CONNECTION=sqlite` in `.env` and remove the other `DB_*` entries. Laravel will use the `database/database.sqlite` file you created. If you prefer MySQL, create an empty database and set the existing `DB_*` entries to match your MySQL connection.

3. Run the migrations and start the local development server.

   ```sh
   php artisan migrate
   php artisan serve
   ```

   Open [the application](http://127.0.0.1:8000) in your browser.

## Sot Pêcheur riddle grid

The 8 × 8 letter grid below is from Andrée Pottié’s study of the Sot Pêcheur cryptogram. [Source, page 3](https://www.rennes-le-chateau-doc.fr/etudes%20et%20articles/SOT_PECHEUR_par_Andree_Pottie.pdf#page=3)

```text
A K X F P K C Z
P J I H Q T V Z
H D F Z Z Y Y R
F V H E N M Z F
Y E N S Z N U M
G L N P V U L R
R T K N Y T S M
R Y K V S T V O
```
