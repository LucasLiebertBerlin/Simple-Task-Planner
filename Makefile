.PHONY: start stop logs clean setup

# Start the application
start:
	@echo "🚀 Starting Task Planner..."
	@if ! command -v docker >/dev/null 2>&1; then \
		echo "❌ Docker not found. Please install Docker first."; \
		exit 1; \
	fi
	@if ! docker info >/dev/null 2>&1; then \
		echo "❌ Docker daemon not running. Please start Docker."; \
		exit 1; \
	fi
	@if [ ! -f backend/composer.lock ]; then \
		echo "📦 Creating composer.lock..."; \
		docker run --rm -v $$(pwd)/backend:/app -w /app composer:2.7 composer install --no-interaction --no-scripts --ignore-platform-reqs; \
		rm -rf backend/vendor; \
	fi
	@docker compose up -d --build
	@echo "⏳ Waiting for services to be ready..."
	@while ! curl -s http://localhost:8000/tasks >/dev/null 2>&1; do \
		echo "Still waiting for backend..."; \
		sleep 5; \
	done
	@echo "✅ Application is ready!"
	@echo "Frontend: http://localhost:5173"
	@echo "Backend: http://localhost:8000/tasks"
	@echo "API Docs: http://localhost:8000/api-docs"

# Stop the application
stop:
	@echo "🛑 Stopping Task Planner..."
	@docker compose down

# Show logs
logs:
	@docker compose logs -f

# Clean everything
clean:
	@echo "🧹 Cleaning up..."
	@docker compose down -v
	@docker system prune -f

# Setup for development
setup:
	@echo "🔧 Setting up development environment..."
	@if [ ! -f backend/composer.lock ]; then \
		docker run --rm -v $$(pwd)/backend:/app -w /app composer:2.7 composer install --no-interaction --no-scripts; \
		rm -rf backend/vendor; \
	fi
	@echo "✅ Setup complete. Run 'make start' to begin."
