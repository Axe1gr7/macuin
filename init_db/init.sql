/*
----------------------------------
| ESTRUCTURA DE LA BASE DE DATOS |
----------------------------------
*/

-- ESQUEMAS
CREATE SCHEMA IF NOT EXISTS cat;
CREATE SCHEMA IF NOT EXISTS usu;
CREATE SCHEMA IF NOT EXISTS inv;
CREATE SCHEMA IF NOT EXISTS ope;
CREATE SCHEMA IF NOT EXISTS aud;

-- TABLAS DE TIPO CATÁLOGO
CREATE TABLE cat.roles(
	id SERIAL PRIMARY KEY,
	nombre VARCHAR(50) NOT NULL
);

CREATE TABLE cat.tipos_clientes(
	id SERIAL PRIMARY KEY,
	nombre VARCHAR(50) NOT NULL
);

CREATE TABLE cat.estatus_pedidos(
	id SERIAL PRIMARY KEY,
	nombre VARCHAR(50) NOT NULL
);

CREATE TABLE cat.categorias(
	id SERIAL PRIMARY KEY,
	nombre VARCHAR(50) NOT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE cat.tipos_metodos_pago(
	id SERIAL PRIMARY KEY,
	nombre VARCHAR(50) NOT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE cat.tipos_tarjetas(
	id SERIAL PRIMARY KEY,
	nombre VARCHAR(50) NOT NULL
);

-- TABLAS DE USUARIOS
CREATE TABLE usu.usuarios(
	id SERIAL PRIMARY KEY,
	rol_id INT NOT NULL REFERENCES cat.roles(id),
	tipo_cliente_id INT REFERENCES cat.tipos_clientes(id),
	nombre VARCHAR(255) NOT NULL,
	correo VARCHAR(255) NOT NULL UNIQUE,
	telefono VARCHAR(20) NOT NULL UNIQUE,
	contrasena VARCHAR(255) NOT NULL,
	fecha_hora_registro TIMESTAMP(0) NOT NULL DEFAULT CURRENT_TIMESTAMP,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE usu.direcciones(
	id SERIAL PRIMARY KEY,
	usuario_id INT NOT NULL REFERENCES usu.usuarios(id),
	apodo VARCHAR(50) NOT NULL,
	calle_numero VARCHAR(100) NOT NULL,
	colonia VARCHAR(100) NOT NULL,
	codigo_postal VARCHAR(10) NOT NULL,
	ciudad VARCHAR(100) NOT NULL,
	estado VARCHAR(100) NOT NULL,
	telefono_contacto VARCHAR(20) NOT NULL,
	fecha_hora_registro TIMESTAMP(0) NOT NULL DEFAULT CURRENT_TIMESTAMP,
	principal BOOLEAN NOT NULL DEFAULT FALSE,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE usu.metodos_pago(
	id SERIAL PRIMARY KEY,
	usuario_id INT NOT NULL REFERENCES usu.usuarios(id),
	tipo_metodo_pago_id INT REFERENCES cat.tipos_metodos_pago(id),
	tipo_tarjeta_id INT NOT NULL REFERENCES cat.tipos_tarjetas(id),
	identificador_cuenta VARCHAR(255) NOT NULL,
	nombre_titular VARCHAR(255) NOT NULL,
	fecha_expiracion CHAR(5),
	fecha_hora_registro TIMESTAMP(0) NOT NULL DEFAULT CURRENT_TIMESTAMP,
	principal BOOLEAN NOT NULL DEFAULT FALSE,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);

-- TABLAS DE PRODUCTOS
CREATE TABLE inv.productos(
	id SERIAL PRIMARY KEY,
	categoria_id INT NOT NULL REFERENCES cat.categorias(id),
	sku VARCHAR(50) NOT NULL UNIQUE,
	nombre VARCHAR(100) NOT NULL,
	precio DECIMAL(12, 2) NOT NULL,
	stock INT NOT NULL CHECK(stock >= 0),
	descripcion TEXT,
	compatibilidad TEXT,
	url_imagen VARCHAR(255),
	fecha_hora_registro TIMESTAMP(0) NOT NULL DEFAULT CURRENT_TIMESTAMP,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);

-- TABLAS DE OPERACIONES (PEDIDOS/FACTURAS)
CREATE TABLE ope.pedidos(
	id SERIAL PRIMARY KEY,
	usuario_id INT NOT NULL REFERENCES usu.usuarios(id),
	estado_id INT NOT NULL REFERENCES cat.estatus_pedidos(id),
	direccion_id INT NOT NULL REFERENCES usu.direcciones(id),
	metodo_pago_id INT NOT NULL REFERENCES usu.metodos_pago(id),
	numero_pedido VARCHAR(50) NOT NULL UNIQUE,
	total_pedido DECIMAL(12, 2) NOT NULL,
	fecha_hora_registro TIMESTAMP(0) NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE ope.detalles_pedidos(
	id SERIAL PRIMARY KEY,
	pedido_id INT NOT NULL REFERENCES ope.pedidos(id) ON UPDATE CASCADE ON DELETE CASCADE,
	producto_id INT NOT NULL REFERENCES inv.productos(id),
	cantidad INT NOT NULL,
	precio_unitario_historico DECIMAL(12, 2) NOT NULL
);

CREATE TABLE ope.facturas(
	id SERIAL PRIMARY KEY,
	pedido_id INT NOT NULL REFERENCES ope.pedidos(id),
	rfc VARCHAR(13) NOT NULL,
	monto_iva DECIMAL(12, 2) NOT NULL,
	monto_total DECIMAL(12, 2) NOT NULL,
	fecha_hora_emision TIMESTAMP(0) DEFAULT CURRENT_TIMESTAMP
);

-- TABLAS DE AUDITORÍA
CREATE TABLE aud.auditoria_global(
	id_auditoria SERIAL PRIMARY KEY,
	ejecutado_por VARCHAR(150) NOT NULL,
	tabla_afectada VARCHAR(100) NOT NULL,
	tipo_operacion CHAR(1) NOT NULL,
	comando_sql TEXT NOT NULL,
	fecha_hora_ejecucion TIMESTAMP(0) DEFAULT CURRENT_TIMESTAMP
);


/*
------------
| TRIGGERS |
------------
*/

-- TRIGGER PARA INSERTAR DATOS EN LA TABLA DE AUDITORÍA
CREATE OR REPLACE FUNCTION aud.fn_auditoria_global()
RETURNS TRIGGER AS $$
DECLARE
	v_usuario TEXT;
BEGIN
	v_usuario := current_user;
	
	INSERT INTO aud.auditoria_global(
		ejecutado_por,
		tabla_afectada,
		tipo_operacion,
		comando_sql
	)
	VALUES(
		v_usuario,
		TG_TABLE_SCHEMA || '.' || TG_TABLE_NAME,
		SUBSTRING(TG_OP, 1, 1),
		current_query()
	);
	
	RETURN NULL;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tr_auditoria_roles AFTER INSERT OR UPDATE OR DELETE ON cat.roles FOR EACH STATEMENT EXECUTE FUNCTION aud.fn_auditoria_global();
CREATE TRIGGER tr_auditoria_tipos_clientes AFTER INSERT OR UPDATE OR DELETE ON cat.tipos_clientes FOR EACH STATEMENT EXECUTE FUNCTION aud.fn_auditoria_global();
CREATE TRIGGER tr_auditoria_estatus_pedidos AFTER INSERT OR UPDATE OR DELETE ON cat.estatus_pedidos FOR EACH STATEMENT EXECUTE FUNCTION aud.fn_auditoria_global();
CREATE TRIGGER tr_auditoria_categorias AFTER INSERT OR UPDATE OR DELETE ON cat.categorias FOR EACH STATEMENT EXECUTE FUNCTION aud.fn_auditoria_global();
CREATE TRIGGER tr_auditoria_tipos_metodos_pago AFTER INSERT OR UPDATE OR DELETE ON cat.tipos_metodos_pago FOR EACH STATEMENT EXECUTE FUNCTION aud.fn_auditoria_global();
CREATE TRIGGER tr_auditoria_tipos_tarjetas AFTER INSERT OR UPDATE OR DELETE ON cat.tipos_tarjetas FOR EACH STATEMENT EXECUTE FUNCTION aud.fn_auditoria_global();

CREATE TRIGGER tr_auditoria_usuarios AFTER INSERT OR UPDATE OR DELETE ON usu.usuarios FOR EACH STATEMENT EXECUTE FUNCTION aud.fn_auditoria_global();
CREATE TRIGGER tr_auditoria_direcciones AFTER INSERT OR UPDATE OR DELETE ON usu.direcciones FOR EACH STATEMENT EXECUTE FUNCTION aud.fn_auditoria_global();
CREATE TRIGGER tr_auditoria_metodos_pago AFTER INSERT OR UPDATE OR DELETE ON usu.metodos_pago FOR EACH STATEMENT EXECUTE FUNCTION aud.fn_auditoria_global();

CREATE TRIGGER tr_auditoria_productos AFTER INSERT OR UPDATE OR DELETE ON inv.productos FOR EACH STATEMENT EXECUTE FUNCTION aud.fn_auditoria_global();

CREATE TRIGGER tr_auditoria_pedidos AFTER INSERT OR UPDATE OR DELETE ON ope.pedidos FOR EACH STATEMENT EXECUTE FUNCTION aud.fn_auditoria_global();
CREATE TRIGGER tr_auditoria_detalles_pedidos AFTER INSERT OR UPDATE OR DELETE ON ope.detalles_pedidos FOR EACH STATEMENT EXECUTE FUNCTION aud.fn_auditoria_global();
CREATE TRIGGER tr_auditoria_facturas AFTER INSERT OR UPDATE OR DELETE ON ope.facturas FOR EACH STATEMENT EXECUTE FUNCTION aud.fn_auditoria_global();

-- TRIGGER PARA ACTUALIZAR EL STOCK DE UN PRODUCTO TRAS UN PEDIDO
CREATE OR REPLACE FUNCTION ope.fn_actualizar_stock()
RETURNS TRIGGER AS $$
BEGIN
	-- AL INSERTAR UN PEDIDO, SE RESTA LA CANTIDAD DEL STOCK DEL PRODUCTO
    IF TG_OP = 'INSERT' THEN
		UPDATE inv.productos 
		SET stock = stock - NEW.cantidad
		WHERE id = NEW.producto_id;
		RETURN NEW;

	-- AL ACTUALIZAR UN PEDIDO, SE SUMA LA CANTIDAD ANTIGUA DEL PEDIDO AL STOCK DEL
	-- PRODUCTO Y SE RESTA LA NUEVA CANTIDAD
    ELSIF TG_OP = 'UPDATE' THEN 
		UPDATE inv.productos 
		SET stock = stock + OLD.cantidad - NEW.cantidad
		WHERE id = NEW.producto_id;
		RETURN NEW;

	-- AL ELIMINAR UN PEDIDO, SE RESTABLECE EL STOCK ANTIGUO DEL PRODUCTO
    ELSIF TG_OP = 'DELETE' THEN
		UPDATE inv.productos 
		SET stock = stock + OLD.cantidad
		WHERE id = OLD.producto_id;
		RETURN OLD;
    END IF;
    
    RETURN NULL;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tr_actualizar_stock_pedidos 
AFTER INSERT OR UPDATE OR DELETE ON ope.detalles_pedidos 
FOR EACH ROW EXECUTE FUNCTION ope.fn_actualizar_stock();


/*
-------------------
| DATOS ESTÁTICOS |
-------------------
*/

-- INSERTAR DATOS EN LAS TABLAS DE TIPO CATÁLOGO
INSERT INTO cat.roles(nombre) VALUES
('Administrador'),
('Cliente');

INSERT INTO cat.tipos_clientes(nombre) VALUES
('Taller'),
('Particular');

INSERT INTO cat.categorias(nombre) VALUES
('Motor'),
('Frenos'),
('Suspensión'),
('Eléctrico');

INSERT INTO cat.estatus_pedidos(nombre) VALUES
('Confirmado'),
('Surtido en almacén'),
('En camino'),
('Entregado'),
('Cancelado');

INSERT INTO cat.tipos_metodos_pago(nombre) VALUES
('Tarjeta de crédito/débito'),
('PayPal');

INSERT INTO cat.tipos_tarjetas(nombre) VALUES
('Visa'),
('Mastercard'),
('American Express'),
('Carnet'),
('Maestro');