FROM python:3.12-slim

# crear carpeta de trabajo 
WORKDIR /app

# Instalamos dependencias para psycopg2
RUN apt-get update && apt-get install -y libpq-dev gcc && rm -rf /var/lib/apt/lists/*

# copia de requerimientos 
COPY macuin_cliente/requirements.txt .

# instalarlos
RUN pip install --no-cache-dir -r requirements.txt

# copiar codigo del proyecto
COPY . .

# exponer puerto a trabajar 
EXPOSE 5010

# Comandos para ejecutar flask
CMD ["python", "-m", "flask", "run", "--host=0.0.0.0", "--port=5010"]