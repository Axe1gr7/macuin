# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

from fastapi import APIRouter, Depends
from sqlalchemy.orm import Session
from typing import List
from shared.database.connection import get_db
from shared.database import models
from api_macuin.crud import grl_crud
from api_macuin.schemas import cat_schemas
from api_macuin.security import verificar_credenciales


# ---------------------------------
# | CONFIGURAR ROUTER PARA LA API |
# ---------------------------------

router = APIRouter(
    prefix = "/v1/cat",
    tags = ["CATÁLOGOS"],
    dependencies = [Depends(verificar_credenciales)]
)


# -------------
# | ENDPOINTS |
# -------------

# ROLES
@router.get("/roles", response_model = List[cat_schemas.RolResponse])
def listar_roles(db: Session = Depends(get_db)):
    return grl_crud.get_all(db, models.Rol)

@router.get("/roles/{rol_id}", response_model = cat_schemas.RolResponse)
def obtener_rol(rol_id: int, db: Session = Depends(get_db)):
    return grl_crud.get_by_id(db, models.Rol, rol_id)

@router.post("/roles", response_model = cat_schemas.RolResponse)
def crear_rol(rol: cat_schemas.RolCreate, db: Session = Depends(get_db)):
    return grl_crud.create_record(db, models.Rol, rol)

@router.put("/roles/{rol_id}", response_model = cat_schemas.RolResponse)
def actualizar_rol(rol_id: int, rol: cat_schemas.RolUpdate, db: Session = Depends(get_db)):
    return grl_crud.update_record(db, models.Rol, rol_id, rol)

@router.delete("/roles/{rol_id}")
def eliminar_rol(rol_id: int, db: Session = Depends(get_db)):
    return grl_crud.delete_record(db, models.Rol, rol_id)

# TIPOS DE CLIENTES
@router.get("/tipos-clientes", response_model = List[cat_schemas.TipoClienteResponse])
def listar_tipos_clientes(db: Session = Depends(get_db)):
    return grl_crud.get_all(db, models.TipoCliente)

@router.get("/tipos-clientes/{tipo_id}", response_model = cat_schemas.TipoClienteResponse)
def obtener_tipo_cliente(tipo_id: int, db: Session = Depends(get_db)):
    return grl_crud.get_by_id(db, models.TipoCliente, tipo_id)

@router.post("/tipos-clientes", response_model = cat_schemas.TipoClienteResponse)
def crear_tipo_cliente(tipo: cat_schemas.TipoClienteCreate, db: Session = Depends(get_db)):
    return grl_crud.create_record(db, models.TipoCliente, tipo)

@router.put("/tipos-clientes/{tipo_id}", response_model = cat_schemas.TipoClienteResponse)
def actualizar_tipo_cliente(tipo_id: int, tipo: cat_schemas.TipoClienteUpdate, db: Session = Depends(get_db)):
    return grl_crud.update_record(db, models.TipoCliente, tipo_id, tipo)

@router.delete("/tipos-clientes/{tipo_id}")
def eliminar_tipo_cliente(tipo_id: int, db: Session = Depends(get_db)):
    return grl_crud.delete_record(db, models.TipoCliente, tipo_id)

# ESTATUS DE PEDIDOS
@router.get("/estatus-pedidos", response_model = List[cat_schemas.EstatusPedidoResponse])
def listar_estatus_pedidos(db: Session = Depends(get_db)):
    return grl_crud.get_all(db, models.EstatusPedido)

@router.get("/estatus-pedidos/{estatus_id}", response_model = cat_schemas.EstatusPedidoResponse)
def obtener_estatus_pedido(estatus_id: int, db: Session = Depends(get_db)):
    return grl_crud.get_by_id(db, models.EstatusPedido, estatus_id)

@router.post("/estatus-pedidos", response_model = cat_schemas.EstatusPedidoResponse)
def crear_estatus_pedido(estatus: cat_schemas.EstatusPedidoCreate, db: Session = Depends(get_db)):
    return grl_crud.create_record(db, models.EstatusPedido, estatus)

@router.put("/estatus-pedidos/{estatus_id}", response_model = cat_schemas.EstatusPedidoResponse)
def actualizar_estatus_pedido(estatus_id: int, estatus: cat_schemas.EstatusPedidoUpdate, db: Session = Depends(get_db)):
    return grl_crud.update_record(db, models.EstatusPedido, estatus_id, estatus)

@router.delete("/estatus-pedidos/{estatus_id}")
def eliminar_estatus_pedido(estatus_id: int, db: Session = Depends(get_db)):
    return grl_crud.delete_record(db, models.EstatusPedido, estatus_id)

# CATEGORÍAS
@router.get("/categorias", response_model = List[cat_schemas.CategoriaResponse])
def listar_categorias(db: Session = Depends(get_db)):
    return grl_crud.get_all(db, models.Categoria)

@router.get("/categorias/{categoria_id}", response_model = cat_schemas.CategoriaResponse)
def obtener_categoria(categoria_id: int, db: Session = Depends(get_db)):
    return grl_crud.get_by_id(db, models.Categoria, categoria_id)

@router.post("/categorias", response_model = cat_schemas.CategoriaResponse)
def crear_categoria(categoria: cat_schemas.CategoriaCreate, db: Session = Depends(get_db)):
    return grl_crud.create_record(db, models.Categoria, categoria)

@router.put("/categorias/{categoria_id}", response_model = cat_schemas.CategoriaResponse)
def actualizar_categoria(categoria_id: int, categoria: cat_schemas.CategoriaUpdate, db: Session = Depends(get_db)):
    return grl_crud.update_record(db, models.Categoria, categoria_id, categoria)

@router.delete("/categorias/{categoria_id}")
def eliminar_categoria(categoria_id: int, db: Session = Depends(get_db)):
    return grl_crud.delete_record(db, models.Categoria, categoria_id)

# TIPOS DE MÉTODOS PAGO
@router.get("/tipos-metodos-pago", response_model = List[cat_schemas.TipoMetodoPagoResponse])
def listar_tipos_metodos_pago(db: Session = Depends(get_db)):
    return grl_crud.get_all(db, models.TipoMetodoPago)

@router.get("/tipos-metodos-pago/{tipo_id}", response_model = cat_schemas.TipoMetodoPagoResponse)
def obtener_tipo_metodo_pago(tipo_id: int, db: Session = Depends(get_db)):
    return grl_crud.get_by_id(db, models.TipoMetodoPago, tipo_id)

@router.post("/tipos-metodos-pago", response_model = cat_schemas.TipoMetodoPagoResponse)
def crear_tipo_metodo_pago(tipo: cat_schemas.TipoMetodoPagoCreate, db: Session = Depends(get_db)):
    return grl_crud.create_record(db, models.TipoMetodoPago, tipo)

@router.put("/tipos-metodos-pago/{tipo_id}", response_model = cat_schemas.TipoMetodoPagoResponse)
def actualizar_tipo_metodo_pago(tipo_id: int, tipo: cat_schemas.TipoMetodoPagoUpdate, db: Session = Depends(get_db)):
    return grl_crud.update_record(db, models.TipoMetodoPago, tipo_id, tipo)

@router.delete("/tipos-metodos-pago/{tipo_id}")
def eliminar_tipo_metodo_pago(tipo_id: int, db: Session = Depends(get_db)):
    return grl_crud.delete_record(db, models.TipoMetodoPago, tipo_id)

# TIPOS DE TARJETAS
@router.get("/tipos-tarjetas", response_model = List[cat_schemas.TipoTarjetaResponse])
def listar_tipos_tarjetas(db: Session = Depends(get_db)):
    return grl_crud.get_all(db, models.TipoTarjeta)

@router.get("/tipos-tarjetas/{tipo_id}", response_model = cat_schemas.TipoTarjetaResponse)
def obtener_tipo_tarjeta(tipo_id: int, db: Session = Depends(get_db)):
    return grl_crud.get_by_id(db, models.TipoTarjeta, tipo_id)

@router.post("/tipos-tarjetas", response_model = cat_schemas.TipoTarjetaResponse)
def crear_tipo_tarjeta(tipo: cat_schemas.TipoTarjetaCreate, db: Session = Depends(get_db)):
    return grl_crud.create_record(db, models.TipoTarjeta, tipo)

@router.put("/tipos-tarjetas/{tipo_id}", response_model = cat_schemas.TipoTarjetaResponse)
def actualizar_tipo_tarjeta(tipo_id: int, tipo: cat_schemas.TipoTarjetaUpdate, db: Session = Depends(get_db)):
    return grl_crud.update_record(db, models.TipoTarjeta, tipo_id, tipo)

@router.delete("/tipos-tarjetas/{tipo_id}")
def eliminar_tipo_tarjeta(tipo_id: int, db: Session = Depends(get_db)):
    return grl_crud.delete_record(db, models.TipoTarjeta, tipo_id)