# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

from pydantic import BaseModel
from typing import Optional
from api_macuin.schemas.grl_schemas import BaseID


# ---------------------------------
# | MODELOS DE DATOS CON pydantic |
# ---------------------------------

# PLANTILLAS BASE PARA LAS TABLAS DE TIPO CATÁLOGO
class CatalogoBase(BaseModel):
    nombre: str

class CatalogoUpdate(BaseModel):
    nombre: Optional[str] = None

# PLANTILLAS ADICIONALES PARA LAS TABLAS DE TIPO CATÁLOGO QUE TIENEN EL CAMPO: "activo"
class CatalogoActivableBase(CatalogoBase):
    activo: Optional[bool] = True

class CatalogoActivableUpdate(CatalogoUpdate):
    activo: Optional[bool] = None

# ROLES
class RolBase(CatalogoBase): pass
class RolCreate(RolBase): pass
class RolUpdate(CatalogoUpdate): pass
class RolResponse(RolBase, BaseID): pass

# TIPOS DE CLIENTES
class TipoClienteBase(CatalogoBase): pass
class TipoClienteCreate(TipoClienteBase): pass
class TipoClienteUpdate(CatalogoUpdate): pass
class TipoClienteResponse(TipoClienteBase, BaseID): pass

# ESTATUS DE PEDIDOS
class EstatusPedidoBase(CatalogoBase): pass
class EstatusPedidoCreate(EstatusPedidoBase): pass
class EstatusPedidoUpdate(CatalogoUpdate): pass
class EstatusPedidoResponse(EstatusPedidoBase, BaseID): pass

# CATEGORÍAS
class CategoriaBase(CatalogoActivableBase): pass
class CategoriaCreate(CategoriaBase): pass
class CategoriaUpdate(CatalogoActivableUpdate): pass
class CategoriaResponse(CategoriaBase, BaseID): pass

# TIPOS DE MÉTODOS DE PAGO
class TipoMetodoPagoBase(CatalogoActivableBase): pass
class TipoMetodoPagoCreate(TipoMetodoPagoBase): pass
class TipoMetodoPagoUpdate(CatalogoActivableUpdate): pass
class TipoMetodoPagoResponse(TipoMetodoPagoBase, BaseID): pass

# TIPOS DE TARJETAS
class TipoTarjetaBase(CatalogoBase): pass
class TipoTarjetaCreate(TipoTarjetaBase): pass
class TipoTarjetaUpdate(CatalogoUpdate): pass
class TipoTarjetaResponse(TipoTarjetaBase, BaseID): pass