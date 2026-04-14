
from pydantic import BaseModel
from typing import Optional
from api_macuin.schemas.grl_schemas import BaseID



class CatalogoBase(BaseModel):
    nombre: str

class CatalogoUpdate(BaseModel):
    nombre: Optional[str] = None

class CatalogoActivableBase(CatalogoBase):
    activo: Optional[bool] = True

class CatalogoActivableUpdate(CatalogoUpdate):
    activo: Optional[bool] = None

class RolBase(CatalogoBase): pass
class RolCreate(RolBase): pass
class RolUpdate(CatalogoUpdate): pass
class RolResponse(RolBase, BaseID): pass

class TipoClienteBase(CatalogoBase): pass
class TipoClienteCreate(TipoClienteBase): pass
class TipoClienteUpdate(CatalogoUpdate): pass
class TipoClienteResponse(TipoClienteBase, BaseID): pass

class EstatusPedidoBase(CatalogoBase): pass
class EstatusPedidoCreate(EstatusPedidoBase): pass
class EstatusPedidoUpdate(CatalogoUpdate): pass
class EstatusPedidoResponse(EstatusPedidoBase, BaseID): pass

class CategoriaBase(CatalogoActivableBase): pass
class CategoriaCreate(CategoriaBase): pass
class CategoriaUpdate(CatalogoActivableUpdate): pass
class CategoriaResponse(CategoriaBase, BaseID): pass

class TipoMetodoPagoBase(CatalogoActivableBase): pass
class TipoMetodoPagoCreate(TipoMetodoPagoBase): pass
class TipoMetodoPagoUpdate(CatalogoActivableUpdate): pass
class TipoMetodoPagoResponse(TipoMetodoPagoBase, BaseID): pass

class TipoTarjetaBase(CatalogoBase): pass
class TipoTarjetaCreate(TipoTarjetaBase): pass
class TipoTarjetaUpdate(CatalogoUpdate): pass
class TipoTarjetaResponse(TipoTarjetaBase, BaseID): pass