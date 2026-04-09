# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

from pydantic import BaseModel
from typing import Optional
from decimal import Decimal
from api_macuin.schemas.grl_schemas import DBResponseBase


# ---------------------------------
# | MODELOS DE DATOS CON pydantic |
# ---------------------------------

# PRODUCTOS
class ProductoBase(BaseModel):
    categoria_id: int
    sku: str
    nombre: str
    precio: Decimal
    stock: int
    descripcion: Optional[str] = None
    compatibilidad: Optional[str] = None
    url_imagen: Optional[str] = None
    activo: Optional[bool] = True

class ProductoCreate(ProductoBase): pass

class ProductoUpdate(BaseModel):
    categoria_id: Optional[int] = None
    sku: Optional[str] = None
    nombre: Optional[str] = None
    precio: Optional[Decimal] = None
    stock: Optional[int] = None
    descripcion: Optional[str] = None
    compatibilidad: Optional[str] = None
    url_imagen: Optional[str] = None
    activo: Optional[bool] = None

class ProductoResponse(ProductoBase, DBResponseBase): pass