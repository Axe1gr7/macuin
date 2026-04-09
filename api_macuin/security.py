# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

import secrets
from fastapi import Depends, HTTPException, status
from fastapi.security import HTTPBasic, HTTPBasicCredentials
from sqlalchemy.orm import Session
from api_macuin.config import settings
from shared.database.connection import get_db
from shared.database import models


# ---------------------------------------------------
# | CONFIGURAR SEGURIDAD DE ENDPOINTS CON HTTPBasic |
# ---------------------------------------------------

# INICIALIZAR INSTANCIA DE HTTPBasic
security = HTTPBasic()

def verificar_credenciales(
    credentials: HTTPBasicCredentials = Depends(security), 
    db: Session = Depends(get_db)
):  
    # 1) VALIDACIÓN DEL USUARIO MAESTRO (ACCESO DE DESARROLLADOR/ADMIN)
    # USAR "secrets.compare_digest" PARA EVITAR ATAQUES DE TEMPORIZACIÓN
    es_user_maestro = secrets.compare_digest(credentials.username, settings.MASTER_USER)
    es_password_maestro = secrets.compare_digest(credentials.password, settings.MASTER_PASSWORD)
    
    if es_user_maestro and es_password_maestro:
        return {
            "id_usuario": 0, 
            "nombre": "Administrador Maestro", 
            "correo": settings.MASTER_USER,
            "rol": "root"
        }

    # 2) VALIDACIÓN EN LA BASE DE DATOS (USUARIOS REGISTRADOS)
    # BUSCAR AL USUARIO POR SU CORREO ELECTRÓNICO (username EN HTTPBasic)
    usuario = db.query(models.Usuario).filter(
        models.Usuario.correo == credentials.username
    ).first()

    # SI EL USUARIO NO EXISTE EN LA BASE DE DATOS
    if not usuario:
        raise HTTPException(
            status_code = status.HTTP_401_UNAUTHORIZED,
            detail = "Credenciales incorrectas o usuario no encontrado",
            headers={"WWW-Authenticate": "Basic"},
        )
    
    # VERIFICAR LA CONTRASEÑA EN LA BASE DE DATOS
    password_correcta = secrets.compare_digest(usuario.contrasena, credentials.password)
    
    if not password_correcta:
        raise HTTPException(
            status_code = status.HTTP_401_UNAUTHORIZED,
            detail = "Contraseña incorrecta",
            headers = {"WWW-Authenticate": "Basic"},
        )
    
    # VERIFICAR QUE EL USUARIO ESTÉ ACTIVO (Usuario.activo DEBE SER True)
    if not usuario.activo:
        raise HTTPException(
            status_code = status.HTTP_403_FORBIDDEN,
            detail = "El usuario ha sido eliminado (lógicamente)"
        )

    # SI NADA FALLÓ, SE RETORNA EL OBJETO "usuario" de SQLAlchemy
    return usuario