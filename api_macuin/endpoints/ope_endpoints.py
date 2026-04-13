# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

from fastapi import APIRouter, Depends
from sqlalchemy.orm import Session
from typing import List
from shared.database.connection import get_db
from shared.database import models
from api_macuin.crud import grl_crud
from api_macuin.schemas import ope_schemas
from api_macuin.security import verificar_credenciales


# ---------------------------------
# | CONFIGURAR ROUTER PARA LA API |
# ---------------------------------

router = APIRouter(
    prefix = "/v1/ope",
    tags = ["OPERACIONES"],
    dependencies = [Depends(verificar_credenciales)]
)


# -------------
# | ENDPOINTS |
# -------------

# PEDIDOS
@router.get("/pedidos", response_model = List[ope_schemas.PedidoResponse])
def listar_pedidos(db: Session = Depends(get_db)):
    return grl_crud.get_all(db, models.Pedido)

@router.get("/pedidos/{pedido_id}", response_model = ope_schemas.PedidoResponse)
def obtener_pedido(pedido_id: int, db: Session = Depends(get_db)):
    return grl_crud.get_by_id(db, models.Pedido, pedido_id)

@router.post("/pedidos", response_model = ope_schemas.PedidoResponse)
def crear_pedido(pedido: ope_schemas.PedidoCreate, db: Session = Depends(get_db)):
    return grl_crud.create_record(db, models.Pedido, pedido)

@router.put("/pedidos/{pedido_id}", response_model = ope_schemas.PedidoResponse)
def actualizar_pedido(pedido_id: int, pedido: ope_schemas.PedidoUpdate, db: Session = Depends(get_db)):
    return grl_crud.update_record(db, models.Pedido, pedido_id, pedido)

@router.delete("/pedidos/{pedido_id}")
def eliminar_pedido(pedido_id: int, db: Session = Depends(get_db)):
    return grl_crud.delete_record(db, models.Pedido, pedido_id)

# DETALLES DE PEDIDOS
@router.get("/detalles-pedidos", response_model = List[ope_schemas.DetallePedidoResponse])
def listar_detalles_pedidos(db: Session = Depends(get_db)):
    return grl_crud.get_all(db, models.DetallePedido)

@router.get("/detalles-pedidos/{detalle_id}", response_model = ope_schemas.DetallePedidoResponse)
def obtener_detalle_pedido(detalle_id: int, db: Session = Depends(get_db)):
    return grl_crud.get_by_id(db, models.DetallePedido, detalle_id)

@router.post("/detalles-pedidos", response_model = ope_schemas.DetallePedidoResponse)
def crear_detalle_pedido(detalle: ope_schemas.DetallePedidoCreate, db: Session = Depends(get_db)):
    return grl_crud.create_record(db, models.DetallePedido, detalle)

@router.put("/detalles-pedidos/{detalle_id}", response_model = ope_schemas.DetallePedidoResponse)
def actualizar_detalle_pedido(detalle_id: int, detalle: ope_schemas.DetallePedidoUpdate, db: Session = Depends(get_db)):
    return grl_crud.update_record(db, models.DetallePedido, detalle_id, detalle)

@router.delete("/detalles-pedidos/{detalle_id}")
def eliminar_detalle_pedido(detalle_id: int, db: Session = Depends(get_db)):
    return grl_crud.delete_record(db, models.DetallePedido, detalle_id)

# FACTURAS
@router.get("/facturas", response_model = List[ope_schemas.FacturaResponse])
def listar_facturas(db: Session = Depends(get_db)):
    return grl_crud.get_all(db, models.Factura)

@router.get("/facturas/{factura_id}", response_model = ope_schemas.FacturaResponse)
def obtener_factura(factura_id: int, db: Session = Depends(get_db)):
    return grl_crud.get_by_id(db, models.Factura, factura_id)

@router.post("/facturas", response_model = ope_schemas.FacturaResponse)
def crear_factura(factura: ope_schemas.FacturaCreate, db: Session = Depends(get_db)):
    return grl_crud.create_record(db, models.Factura, factura)

@router.put("/facturas/{factura_id}", response_model = ope_schemas.FacturaResponse)
def actualizar_factura(factura_id: int, factura: ope_schemas.FacturaUpdate, db: Session = Depends(get_db)):
    return grl_crud.update_record(db, models.Factura, factura_id, factura)

@router.delete("/facturas/{factura_id}")
def eliminar_factura(factura_id: int, db: Session = Depends(get_db)):
    return grl_crud.delete_record(db, models.Factura, factura_id)