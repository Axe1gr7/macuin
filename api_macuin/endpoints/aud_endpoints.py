# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

from fastapi import APIRouter, Depends, HTTPException, status
from sqlalchemy.orm import Session
from typing import List
from shared.database.connection import get_db
from shared.database import models
from api_macuin.crud import grl_crud
from api_macuin.schemas import aud_schemas
from api_macuin.security import verificar_credenciales


# ---------------------------------
# | CONFIGURAR ROUTER PARA LA API |
# ---------------------------------

router = APIRouter(
    prefix = "/v1/aud",
    tags = ["AUDITORÍA"],
    dependencies = [Depends(verificar_credenciales)]
)


# -------------
# | ENDPOINTS |
# -------------

# AUDITORÍAS
@router.get("/logs", response_model = List[aud_schemas.AuditoriaResponse])
def listar_auditoria(db: Session = Depends(get_db)):
    return grl_crud.get_all(db, models.AuditoriaGlobal)

@router.get("/logs/{id_auditoria}", response_model=aud_schemas.AuditoriaResponse)
def obtener_log_especifico(id_auditoria: int, db: Session = Depends(get_db)):
    try:
        registro = db.query(models.AuditoriaGlobal).filter(
            models.AuditoriaGlobal.id_auditoria == id_auditoria
        ).first()
        if not registro:
            raise HTTPException(
                status_code = status.HTTP_404_NOT_FOUND,
                detail = f"No existe el registro con ID: {id_auditoria}"
            )    
        return registro
    
    except HTTPException:
        raise
    except Exception as e:
        raise HTTPException(
            status_code = status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail = f"Error al buscar el registro: {str(e)}"
        )