build:
	@docker compose build

up:
	@docker compose up -d
	@docker exec -it php-pqsql-policy composer install

down:
	@docker compose down

start:
	@docker compose start

stop:
	@docker compose stop

inside:
	@docker exec -it php-pqsql-policy bash

logs:
	@docker-compose logs -f