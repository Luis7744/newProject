.PHONY: up down restart bash artisan tinker migrate seed fresh test logs flutter-run flutter-build

up:
	docker compose up -d

down:
	docker compose down

restart:
	docker compose restart

bash:
	docker compose exec app sh

artisan:
	docker compose exec app php artisan $(cmd)

tinker:
	docker compose exec app php artisan tinker

migrate:
	docker compose exec app php artisan migrate

seed:
	docker compose exec app php artisan db:seed

fresh:
	docker compose exec app php artisan migrate:fresh --seed

test:
	docker compose exec app php artisan test

logs:
	docker compose logs -f

flutter-run:
	cd frontend && flutter run -d chrome --web-port=3000

flutter-build:
	cd frontend && flutter build web
