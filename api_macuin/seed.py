import sys
import os

sys.path.append(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))

from sqlalchemy.orm import Session
from shared.database.connection import SessionLocal
from shared.database import models
from api_macuin.crud import grl_crud

def seed_database():
    db = SessionLocal()
    try:
        print("🌱 Iniciando seeding de la base de datos...")

        # 1. Rol Administrador
        rol_admin = db.query(models.Rol).filter(models.Rol.nombre == "Administrador").first()
        if not rol_admin:
            print("Creando rol Administrador...")
            rol_admin = models.Rol(nombre="Administrador")
            db.add(rol_admin)
            db.commit()
            db.refresh(rol_admin)
        else:
            print("Rol Administrador ya existe.")

        # 2. Tipo de cliente General
        tipo_cliente = db.query(models.TipoCliente).filter(models.TipoCliente.nombre == "General").first()
        if not tipo_cliente:
            print("Creando tipo de cliente General...")
            tipo_cliente = models.TipoCliente(nombre="General")
            db.add(tipo_cliente)
            db.commit()
            db.refresh(tipo_cliente)
        else:
            print("Tipo de cliente General ya existe.")

        # 3. Usuario administrador
        admin_email = "admin@macuin.com"
        usuario = db.query(models.Usuario).filter(models.Usuario.correo == admin_email).first()
        if not usuario:
            print("Creando usuario administrador...")
            password_plain = "admin123"
            hashed = grl_crud.hash_password(password_plain)
            nuevo_usuario = models.Usuario(
                nombre="Axel Admin",
                correo=admin_email,
                telefono="4421234567",
                contrasena=hashed,
                rol_id=rol_admin.id,
                tipo_cliente_id=tipo_cliente.id,
                activo=True
            )
            db.add(nuevo_usuario)
            db.commit()
            print(f"✅ Usuario creado: {admin_email} / contraseña: {password_plain}")
        else:
            print("El usuario administrador ya existe.")

        # 4. Categoría por defecto (sin campo 'descripcion' porque no existe en el modelo)
        categoria_default = db.query(models.Categoria).filter(models.Categoria.nombre == "General").first()
        if not categoria_default:
            print("Creando categoría 'General'...")
            categoria_default = models.Categoria(nombre="General")
            db.add(categoria_default)
            db.commit()
            db.refresh(categoria_default)
        else:
            print("Categoría 'General' ya existe.")

        # 5. Productos de ejemplo
        if db.query(models.Producto).count() == 0:
            print("Inyectando productos de ejemplo...")
            productos = [
                models.Producto(
                    nombre="Bujía Iridium",
                    sku="SPK-01",
                    precio=250.0,
                    stock=50,
                    categoria_id=categoria_default.id,
                    activo=True
                ),
                models.Producto(
                    nombre="Batería 12V",
                    sku="BAT-01",
                    precio=1500.0,
                    stock=10,
                    categoria_id=categoria_default.id,
                    activo=True
                ),
            ]
            db.add_all(productos)
            db.commit()
            print("✅ Productos inyectados.")
        else:
            print("Ya existen productos, no se inyectaron duplicados.")

        print("\n🚀 Seeding completado exitosamente.")

    except Exception as e:
        db.rollback()
        print(f"❌ Error durante el seeding: {str(e)}")
        raise e
    finally:
        db.close()

if __name__ == "__main__":
    seed_database()