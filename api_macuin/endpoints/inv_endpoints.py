# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

from fastapi import APIRouter, Depends
from sqlalchemy.orm import Session
from typing import List
from shared.database.connection import get_db
from shared.database import models
from api_macuin.crud import grl_crud
from api_macuin.schemas import inv_schemas
from api_macuin.security import verificar_credenciales


# ---------------------------------
# | CONFIGURAR ROUTER PARA LA API |
# ---------------------------------

router = APIRouter(
    prefix = "/v1/inv",
    tags = ["INVENTARIO"],
    dependencies = [Depends(verificar_credenciales)]
)


# -------------
# | ENDPOINTS |
# -------------

# PRODUCTOS
@router.get("/productos", response_model = List[inv_schemas.ProductoResponse])
def listar_productos(db: Session = Depends(get_db)):
    return grl_crud.get_all(db, models.Producto)

@router.get("/productos/{producto_id}", response_model = inv_schemas.ProductoResponse)
def obtener_producto(producto_id: int, db: Session = Depends(get_db)):
    return grl_crud.get_by_id(db, models.Producto, producto_id)

@router.post("/productos", response_model = inv_schemas.ProductoResponse)
def crear_producto(producto: inv_schemas.ProductoCreate, db: Session = Depends(get_db)):
    return grl_crud.create_record(db, models.Producto, producto)

@router.put("/productos/{producto_id}", response_model = inv_schemas.ProductoResponse)
def actualizar_producto(producto_id: int, producto: inv_schemas.ProductoUpdate, db: Session = Depends(get_db)):
    return grl_crud.update_record(db, models.Producto, producto_id, producto)

@router.delete("/productos/{producto_id}")
def eliminar_producto(producto_id: int, db: Session = Depends(get_db)):
    return grl_crud.delete_record(db, models.Producto, producto_id)