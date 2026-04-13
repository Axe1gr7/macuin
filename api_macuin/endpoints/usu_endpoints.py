# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

from fastapi import APIRouter, Depends
from sqlalchemy.orm import Session
from typing import List
from shared.database.connection import get_db
from shared.database import models
from api_macuin.crud import grl_crud
from api_macuin.schemas import usu_schemas
from api_macuin.security import verificar_credenciales


# ---------------------------------
# | CONFIGURAR ROUTER PARA LA API |
# ---------------------------------

router = APIRouter(
    prefix = "/v1/usu",
    tags = ["USUARIOS"],
    dependencies = [Depends(verificar_credenciales)]
)


# -------------
# | ENDPOINTS |
# -------------

# USUARIOS
@router.get("/usuarios", response_model = List[usu_schemas.UsuarioResponse])
def listar_usuarios(db: Session = Depends(get_db)):
    return grl_crud.get_all(db, models.Usuario)

@router.get("/usuarios/{usuario_id}", response_model = usu_schemas.UsuarioResponse)
def obtener_usuario(usuario_id: int, db: Session = Depends(get_db)):
    return grl_crud.get_by_id(db, models.Usuario, usuario_id)

@router.post("/usuarios", response_model = usu_schemas.UsuarioResponse)
def crear_usuario(usuario: usu_schemas.UsuarioCreate, db: Session = Depends(get_db)):
    return grl_crud.create_record(db, models.Usuario, usuario)

@router.put("/usuarios/{usuario_id}", response_model = usu_schemas.UsuarioResponse)
def actualizar_usuario(usuario_id: int, usuario: usu_schemas.UsuarioUpdate, db: Session = Depends(get_db)):
    return grl_crud.update_record(db, models.Usuario, usuario_id, usuario)

@router.delete("/usuarios/{usuario_id}")
def eliminar_usuario(usuario_id: int, db: Session = Depends(get_db)):
    return grl_crud.delete_record(db, models.Usuario, usuario_id)

# DIRECCIONES
@router.get("/direcciones", response_model = List[usu_schemas.DireccionResponse])
def listar_direcciones(db: Session = Depends(get_db)):
    return grl_crud.get_all(db, models.Direccion)

@router.get("/direcciones/{direccion_id}", response_model = usu_schemas.DireccionResponse)
def obtener_direccion(direccion_id: int, db: Session = Depends(get_db)):
    return grl_crud.get_by_id(db, models.Direccion, direccion_id)

@router.post("/direcciones", response_model = usu_schemas.DireccionResponse)
def crear_direccion(direccion: usu_schemas.DireccionCreate, db: Session = Depends(get_db)):
    return grl_crud.create_record(db, models.Direccion, direccion)

@router.put("/direcciones/{direccion_id}", response_model = usu_schemas.DireccionResponse)
def actualizar_direccion(direccion_id: int, direccion: usu_schemas.DireccionUpdate, db: Session = Depends(get_db)):
    return grl_crud.update_record(db, models.Direccion, direccion_id, direccion)

@router.delete("/direcciones/{direccion_id}")
def eliminar_direccion(direccion_id: int, db: Session = Depends(get_db)):
    return grl_crud.delete_record(db, models.Direccion, direccion_id)

# MÉTODOS DE PAGO
@router.get("/metodos-pago", response_model = List[usu_schemas.MetodoPagoResponse])
def listar_metodos_pago(db: Session = Depends(get_db)):
    return grl_crud.get_all(db, models.MetodoPago)

@router.get("/metodos-pago/{metodo_id}", response_model = usu_schemas.MetodoPagoResponse)
def obtener_metodo_pago(metodo_id: int, db: Session = Depends(get_db)):
    return grl_crud.get_by_id(db, models.MetodoPago, metodo_id)

@router.post("/metodos-pago", response_model = usu_schemas.MetodoPagoResponse)
def crear_metodo_pago(metodo: usu_schemas.MetodoPagoCreate, db: Session = Depends(get_db)):
    return grl_crud.create_record(db, models.MetodoPago, metodo)

@router.put("/metodos-pago/{metodo_id}", response_model = usu_schemas.MetodoPagoResponse)
def actualizar_metodo_pago(metodo_id: int, metodo: usu_schemas.MetodoPagoUpdate, db: Session = Depends(get_db)):
    return grl_crud.update_record(db, models.MetodoPago, metodo_id, metodo)

@router.delete("/metodos-pago/{metodo_id}")
def eliminar_metodo_pago(metodo_id: int, db: Session = Depends(get_db)):
    return grl_crud.delete_record(db, models.MetodoPago, metodo_id)