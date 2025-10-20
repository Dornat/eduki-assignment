# This is a livecoding assignment for the job interview for the eduki platform

This project uses **Laravel** for the backend with **nginx**. The database is **mysql**. **Behat** tests are provided by eduki.

### How to run it locally

* Open `docker-compose.yaml` and change all the appropriate ports if needed. The `Docker Desktop` is used for this config,
so if you don't use Docker Desktop than you need to change `xdebug.client_host` to your ip if you want to use xdebug.
* Change the database credentials in `docker-compose.yaml` also go to `.env` file and change the database credentials
there as well.
* Run `docker compose up -d`.
* Run `docker compose exec app sh`.
* Run `composer install`.
* Run `php artisan migrate`.
* Open `http://localhost:8013` (if you didn't change the port) in your browser to test whether everything works.
You should get a `404` response with a JSON object `{message: "Not Found"}`.
* Run `behat` tests by running `docker compose run tests`. Should be all green.

