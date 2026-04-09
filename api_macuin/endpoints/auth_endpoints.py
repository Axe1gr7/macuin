# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

from fastapi import APIRouter, Depends, HTTPException, status
from sqlalchemy.orm import Session
from shared.database.connection import get_db
from shared.database import models
from api_macuin.crud import grl_crud
from api_macuin.schemas import auth_schemas
from api_macuin.security import verificar_credenciales


# ---------------------------------
# | CONFIGURAR ROUTER PARA LA API |
# ---------------------------------

router = APIRouter(
    prefix = "/v1/auth",
    tags = ["AUTENTICACIÓN"],
    dependencies = [Depends(verificar_credenciales)]
)


# -------------
# | ENDPOINTS |
# -------------

# LOGIN
@router.post("/login", response_model = auth_schemas.LoginResponse)
def login(credenciales: auth_schemas.LoginRequest, db: Session = Depends(get_db)):
    
    # BUSCAR USUARIO POR MEDIO DE SU CORREO ELECTRÓNICO
    usuario_db = grl_crud.get_by_field(db, models.Usuario, "correo", credenciales.correo)
    
    if not usuario_db:
        raise HTTPException(
            status_code = status.HTTP_401_UNAUTHORIZED,
            detail = "No hay ningún usuario registrado con el correo electrónico proporcionado"
        )
    
    # HASHEAR LA CONTRASEÑA RECIBIDA CON LA MISMA LÓGICA DE CREACIÓN
    input_hash = grl_crud.hash_password(credenciales.contrasena)
    
    # VALIDAR QUE LAS CONTRASEÑAS COINCIDAN
    if input_hash != usuario_db.contrasena:
        raise HTTPException(
            status_code = status.HTTP_401_UNAUTHORIZED,
            detail = "Contraseña incorrecta"
        )
    
    # VERIFICAR QUE EL USUARIO ESTÉ ACTIVO (Usuario.activo DEBE SER True)
    if hasattr(usuario_db, 'activo') and not usuario_db.activo:
        raise HTTPException(
            status_code = status.HTTP_403_FORBIDDEN,
            detail = "Esta cuenta está desactivada"
        )
    
    # DEVOLVER LOS DATOS DEL USUARIO MAPEADOS AL LoginResponse
    return usuario_db