-- Enable useful PostgreSQL extensions for Octoopo
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";
CREATE EXTENSION IF NOT EXISTS "pg_trgm";    -- Fast text search in exam questions
CREATE EXTENSION IF NOT EXISTS "unaccent";   -- Accent-insensitive search (Spanish)
