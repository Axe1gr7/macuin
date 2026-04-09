# USAR UNA IMAGEN LIGERA DE Python
FROM python:3.11-slim

# EVITAR QUE Python GENERE ARCHIVOS .pyc Y PERMITE VER LOGS EN TIEMPO REAL
ENV PYTHONDONTWRITEBYTECODE=1
ENV PYTHONUNBUFFERED=1

# ESTABLECER EL DIRECTORIO DE TRABAJO EN "/app" (RAÍZ DEL CONTENEDOR)
WORKDIR /app

# INSTALAR LAS DEPENDENCIAS NECESARIAS PARA PostgreSQL
RUN apt-get update && apt-get install -y build-essential libpq-dev && rm -rf /var/lib/apt/lists/*

# COPIAR EL ARCHIVO DE REQUERIMIENTOS ("requirements.txt") PRIMERO PARA APROVECHAR EL CACHÉ DE Docker
COPY api_macuin/requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# COPIAR TODO EL CONTENIDO DEL PROYECTO ("api_macuin" y "shared") AL CONTENEDOR
COPY . .

# EXPONER EL PUERTO CONFIGURADO EN EL ARCHIVO "docker-compose.yml" EN LA RAÍZ DEL PROYECTO
EXPOSE 8001

CMD ["python", "-m", "uvicorn", "api_macuin.main:app", "--host", "0.0.0.0", "--port", "8001", "--reload"]