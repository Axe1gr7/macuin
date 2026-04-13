# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

from pydantic import BaseModel, EmailStr
from typing import Optional
from api_macuin.schemas.grl_schemas import DBResponseBase


# ---------------------------------
# | MODELOS DE DATOS CON pydantic |
# ---------------------------------

# USUARIOS
class UsuarioBase(BaseModel):
    rol_id: int
    tipo_cliente_id: Optional[int] = None
    nombre: str
    correo: EmailStr
    telefono: str
    activo: Optional[bool] = True

class UsuarioCreate(UsuarioBase):
    contrasena: str

class UsuarioUpdate(BaseModel):
    rol_id: Optional[int] = None
    tipo_cliente_id: Optional[int] = None
    nombre: Optional[str] = None
    correo: Optional[EmailStr] = None
    telefono: Optional[str] = None
    contrasena: Optional[str] = None
    activo: Optional[bool] = None

class UsuarioResponse(UsuarioBase, DBResponseBase): pass

# DIRECCIONES
class DireccionBase(BaseModel):
    usuario_id: int
    apodo: str
    calle_numero: str
    colonia: str
    codigo_postal: str
    ciudad: str
    estado: str
    telefono_contacto: str
    principal: Optional[bool] = False
    activo: Optional[bool] = True

class DireccionCreate(DireccionBase): pass

class DireccionUpdate(BaseModel):
    usuario_id: Optional[int] = None
    apodo: Optional[str] = None
    calle_numero: Optional[str] = None
    colonia: Optional[str] = None
    codigo_postal: Optional[str] = None
    ciudad: Optional[str] = None
    estado: Optional[str] = None
    telefono_contacto: Optional[str] = None
    principal: Optional[bool] = None
    activo: Optional[bool] = None

class DireccionResponse(DireccionBase, DBResponseBase): pass

# MÉTODOS DE PAGO
class MetodoPagoBase(BaseModel):
    usuario_id: int
    tipo_metodo_pago_id: Optional[int] = None
    tipo_tarjeta_id: int
    identificador_cuenta: str
    nombre_titular: str
    fecha_expiracion: Optional[str] = None
    principal: Optional[bool] = False
    activo: Optional[bool] = True

class MetodoPagoCreate(MetodoPagoBase): pass

class MetodoPagoUpdate(BaseModel):
    usuario_id: Optional[int] = None
    tipo_metodo_pago_id: Optional[int] = None
    tipo_tarjeta_id: Optional[int] = None
    identificador_cuenta: Optional[str] = None
    nombre_titular: Optional[str] = None
    fecha_expiracion: Optional[str] = None
    principal: Optional[bool] = None
    activo: Optional[bool] = None

class MetodoPagoResponse(MetodoPagoBase, DBResponseBase): pass