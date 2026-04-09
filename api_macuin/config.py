# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

import os
from pydantic_settings import BaseSettings, SettingsConfigDict


# ---------------------------------
# | MODELOS DE DATOS CON pydantic |
# ---------------------------------

# OBTENER VARIABLES DE ENTORNO DEL ARCHIVO .env DE LA RAÍZ DEL PROYECTO
class Settings(BaseSettings):
    MASTER_USER: str
    MASTER_PASSWORD: str
    DATABASE_URL: str
    
    # CONFIGURACIÓN PARA LEER EL ARCHIVO .env
    model_config = SettingsConfigDict(
        env_file = os.path.join(os.path.dirname(__file__), "..", ".env"),
        env_file_encoding = 'utf-8',
        # IGNORAR LAS OTRAS VARIABLES QUE USE LARAVEL O FLASK
        extra = 'ignore'
    )

# INSTANCIA PARA IMPORTAR LA CONFIGURACIÓN EN OTROS ARCHIVOS
settings = Settings()