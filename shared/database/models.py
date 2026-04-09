# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

from sqlalchemy import Column, Integer, String, Boolean, ForeignKey, DateTime, DECIMAL, Text, CHAR
from sqlalchemy.sql import func
from sqlalchemy.orm import relationship
from shared.database.connection import Base


# ----------------------------------
# | ESTRUCTURA DE LA BASE DE DATOS |
# ----------------------------------

# TABLAS DE TIPO CATÁLOGO
class Rol(Base):
    __tablename__ = "roles"
    __table_args__ = {"schema": "cat"}
    id = Column(Integer, primary_key = True, index = True)
    nombre = Column(String(50), nullable = False)
    # RELACIONES
    usuarios = relationship("Usuario", back_populates = "rol")

class TipoCliente(Base):
    __tablename__ = "tipos_clientes"
    __table_args__ = {"schema": "cat"}
    id = Column(Integer, primary_key = True, index = True)
    nombre = Column(String(50), nullable = False)
    # RELACIONES
    usuarios = relationship("Usuario", back_populates = "tipo_cliente")

class EstatusPedido(Base):
    __tablename__ = "estatus_pedidos"
    __table_args__ = {"schema": "cat"}
    id = Column(Integer, primary_key = True, index = True)
    nombre = Column(String(50), nullable = False)
    # RELACIONES
    pedidos = relationship("Pedido", back_populates = "estatus")

class Categoria(Base):
    __tablename__ = "categorias"
    __table_args__ = {"schema": "cat"}
    id = Column(Integer, primary_key = True, index = True)
    nombre = Column(String(50), nullable = False)
    activo = Column(Boolean, default = True)
    # RELACIONES
    productos = relationship("Producto", back_populates = "categoria")

class TipoMetodoPago(Base):
    __tablename__ = "tipos_metodos_pago"
    __table_args__ = {"schema": "cat"}
    id = Column(Integer, primary_key = True, index = True)
    nombre = Column(String(50), nullable = False)
    activo = Column(Boolean, default = True)
    # RELACIONES
    metodos_pago = relationship("MetodoPago", back_populates = "tipo_metodo_pago")

class TipoTarjeta(Base):
    __tablename__ = "tipos_tarjetas"
    __table_args__ = {"schema": "cat"}
    id = Column(Integer, primary_key = True, index = True)
    nombre = Column(String(50), nullable = False)
    # RELACIONES
    metodos_pago = relationship("MetodoPago", back_populates = "tipo_tarjeta")

# TABLAS DE USUARIOS
class Usuario(Base):
    __tablename__ = "usuarios"
    __table_args__ = {"schema": "usu"}
    id = Column(Integer, primary_key = True, index = True)
    rol_id = Column(Integer, ForeignKey("cat.roles.id"), nullable = False)
    tipo_cliente_id = Column(Integer, ForeignKey("cat.tipos_clientes.id"))
    nombre = Column(String(255), nullable = False)
    correo = Column(String(255), unique = True, nullable = False)
    telefono = Column(String(20), unique = True, nullable = False)
    contrasena = Column(String(255), nullable = False)
    fecha_hora_registro = Column(DateTime, server_default = func.now())
    activo = Column(Boolean, default = True)
    # RELACIONES
    rol = relationship("Rol", back_populates = "usuarios")
    tipo_cliente = relationship("TipoCliente", back_populates = "usuarios")
    direcciones = relationship("Direccion", back_populates = "usuario")
    metodos_pago = relationship("MetodoPago", back_populates = "usuario")
    pedidos = relationship("Pedido", back_populates = "usuario")

class Direccion(Base):
    __tablename__ = "direcciones"
    __table_args__ = {"schema": "usu"}
    id = Column(Integer, primary_key = True, index = True)
    usuario_id = Column(Integer, ForeignKey("usu.usuarios.id"), nullable = False)
    apodo = Column(String(50), nullable = False)
    calle_numero = Column(String(100), nullable = False)
    colonia = Column(String(100), nullable = False)
    codigo_postal = Column(String(10), nullable = False)
    ciudad = Column(String(100), nullable = False)
    estado = Column(String(100), nullable = False)
    telefono_contacto = Column(String(20), nullable = False)
    fecha_hora_registro = Column(DateTime, server_default = func.now())
    principal = Column(Boolean, default = False)
    activo = Column(Boolean, default = True)
    # RELACIONES
    usuario = relationship("Usuario", back_populates = "direcciones")
    pedidos = relationship("Pedido", back_populates = "direccion")

class MetodoPago(Base):
    __tablename__ = "metodos_pago"
    __table_args__ = {"schema": "usu"}
    id = Column(Integer, primary_key = True, index = True)
    usuario_id = Column(Integer, ForeignKey("usu.usuarios.id"), nullable = False)
    tipo_metodo_pago_id = Column(Integer, ForeignKey("cat.tipos_metodos_pago.id"))
    tipo_tarjeta_id = Column(Integer, ForeignKey("cat.tipos_tarjetas.id"), nullable = False)
    identificador_cuenta = Column(String(255), nullable = False)
    nombre_titular = Column(String(255), nullable = False)
    fecha_expiracion = Column(CHAR(5))
    fecha_hora_registro = Column(DateTime, server_default = func.now())
    principal = Column(Boolean, default = False)
    activo = Column(Boolean, default = True)
    # RELACIONES
    usuario = relationship("Usuario", back_populates = "metodos_pago")
    tipo_metodo_pago = relationship("TipoMetodoPago", back_populates = "metodos_pago")
    tipo_tarjeta = relationship("TipoTarjeta", back_populates = "metodos_pago")
    pedidos = relationship("Pedido", back_populates = "metodo_pago")

# TABLAS DE PRODUCTOS
class Producto(Base):
    __tablename__ = "productos"
    __table_args__ = {"schema": "inv"}
    id = Column(Integer, primary_key = True, index = True)
    categoria_id = Column(Integer, ForeignKey("cat.categorias.id"), nullable = False)
    sku = Column(String(50), unique = True, nullable = False)
    nombre = Column(String(100), nullable = False)
    precio = Column(DECIMAL(12, 2), nullable = False)
    stock = Column(Integer, nullable = False)
    descripcion = Column(Text)
    compatibilidad = Column(Text)
    url_imagen = Column(String(255))
    fecha_hora_registro = Column(DateTime, server_default = func.now())
    activo = Column(Boolean, default = True)
    # RELACIONES
    categoria = relationship("Categoria", back_populates = "productos")
    detalles = relationship("DetallePedido", back_populates = "producto")

# TABLAS DE OPERACIONES (PEDIDOS/FACTURAS)
class Pedido(Base):
    __tablename__ = "pedidos"
    __table_args__ = {"schema": "ope"}
    id = Column(Integer, primary_key = True, index = True)
    usuario_id = Column(Integer, ForeignKey("usu.usuarios.id"), nullable = False)
    estado_id = Column(Integer, ForeignKey("cat.estatus_pedidos.id"), nullable = False)
    direccion_id = Column(Integer, ForeignKey("usu.direcciones.id"), nullable = False)
    metodo_pago_id = Column(Integer, ForeignKey("usu.metodos_pago.id"), nullable = False)
    numero_pedido = Column(String(50), unique = True, nullable = False)
    total_pedido = Column(DECIMAL(12, 2), nullable = False)
    fecha_hora_registro = Column(DateTime, server_default = func.now())
    # RELACIONES
    usuario = relationship("Usuario", back_populates = "pedidos")
    estatus = relationship("EstatusPedido", back_populates = "pedidos")
    direccion = relationship("Direccion", back_populates = "pedidos")
    metodo_pago = relationship("MetodoPago", back_populates = "pedidos")
    detalles = relationship("DetallePedido", back_populates = "pedido")
    factura = relationship("Factura", uselist = False, back_populates = "pedido")

class DetallePedido(Base):
    __tablename__ = "detalles_pedidos"
    __table_args__ = {"schema": "ope"}
    id = Column(Integer, primary_key = True, index = True)
    pedido_id = Column(Integer, ForeignKey("ope.pedidos.id", onupdate = "CASCADE", ondelete = "CASCADE"), nullable = False)
    producto_id = Column(Integer, ForeignKey("inv.productos.id"), nullable = False)
    cantidad = Column(Integer, nullable = False)
    precio_unitario_historico = Column(DECIMAL(12, 2), nullable = False)
    # RELACIONES
    pedido = relationship("Pedido", back_populates = "detalles")
    producto = relationship("Producto", back_populates = "detalles")

class Factura(Base):
    __tablename__ = "facturas"
    __table_args__ = {"schema": "ope"}
    id = Column(Integer, primary_key = True, index = True)
    pedido_id = Column(Integer, ForeignKey("ope.pedidos.id"), nullable = False)
    rfc = Column(String(13), nullable = False)
    monto_iva = Column(DECIMAL(12, 2), nullable = False)
    monto_total = Column(DECIMAL(12, 2), nullable = False)
    fecha_hora_emision = Column(DateTime, server_default = func.now())
    # RELACIONES
    pedido = relationship("Pedido", back_populates = "factura")

# TABLAS DE AUDITORÍA
class AuditoriaGlobal(Base):
    __tablename__ = "auditoria_global"
    __table_args__ = {"schema": "aud"}
    id_auditoria = Column(Integer, primary_key = True, index = True)
    ejecutado_por = Column(String(150), nullable = False)
    tabla_afectada = Column(String(100), nullable = False)
    tipo_operacion = Column(CHAR(1), nullable = False)
    comando_sql = Column(Text, nullable = False)
    fecha_hora_ejecucion = Column(DateTime, server_default = func.now())