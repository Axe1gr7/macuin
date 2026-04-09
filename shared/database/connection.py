# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

import os
from sqlalchemy import create_engine
from sqlalchemy.ext.declarative import declarative_base
from sqlalchemy.orm import sessionmaker
from dotenv import load_dotenv

# CARGAR EL ARCHIVO ".env" DE LA CARPETA RAÍZ DEL PROYECTO
load_dotenv()


# ---------------------
# | MOTOR DE CONEXIÓN |
# ---------------------

# OBTENER LA URL DE CONEXIÓN A LA BASE DE DATOS DEL ARCHIVO ".env"
DATABASE_URL = os.getenv("DATABASE_URL")

if not DATABASE_URL:
    raise ValueError("No se encontró la variable de entorno: 'DATABASE_URL' en el archivo .env")

# CREAR MOTOR DE CONEXIÓN
engine = create_engine(DATABASE_URL)

# CREAR FÁBRICA DE SESIONES
SessionLocal = sessionmaker(autocommit = False, autoflush = False, bind = engine)

# BASE PARA DECLARAR LOS MODELOS ORM
Base = declarative_base()

# FUNCIÓN PARA OBTENER LA BASE DE DATOS (Dependency Injection)
def get_db():
    db = SessionLocal()
    try:
        yield db
    finally:
        db.close()