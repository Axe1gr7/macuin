# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

from pydantic import BaseModel
from typing import Optional
from decimal import Decimal
from datetime import datetime
from api_macuin.schemas.grl_schemas import BaseID, DBResponseBase


# ---------------------------------
# | MODELOS DE DATOS CON pydantic |
# ---------------------------------

# PEDIDOS
class PedidoBase(BaseModel):
    usuario_id: int
    estado_id: int
    direccion_id: int
    metodo_pago_id: int
    numero_pedido: str
    total_pedido: Decimal

class PedidoCreate(PedidoBase): pass

class PedidoUpdate(BaseModel):
    usuario_id: Optional[int] = None
    estado_id: Optional[int] = None
    direccion_id: Optional[int] = None
    metodo_pago_id: Optional[int] = None
    numero_pedido: Optional[str] = None
    total_pedido: Optional[Decimal] = None

class PedidoResponse(PedidoBase, DBResponseBase): pass

# DETALLES DE PEDIDOS
class DetallePedidoBase(BaseModel):
    pedido_id: int
    producto_id: int
    cantidad: int
    precio_unitario_historico: Decimal

class DetallePedidoCreate(DetallePedidoBase): pass

class DetallePedidoUpdate(BaseModel):
    pedido_id: Optional[int] = None
    producto_id: Optional[int] = None
    cantidad: Optional[int] = None
    precio_unitario_historico: Optional[Decimal] = None

class DetallePedidoResponse(DetallePedidoBase, BaseID): pass

# FACTURAS
class FacturaBase(BaseModel):
    pedido_id: int
    rfc: str
    monto_iva: Decimal
    monto_total: Decimal

class FacturaCreate(FacturaBase): pass

class FacturaUpdate(BaseModel):
    pedido_id: Optional[int] = None
    rfc: Optional[str] = None
    monto_iva: Optional[Decimal] = None
    monto_total: Optional[Decimal] = None

class FacturaResponse(FacturaBase, BaseID):
    fecha_hora_emision: datetime