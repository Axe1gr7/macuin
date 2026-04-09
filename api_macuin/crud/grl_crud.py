# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

import hashlib
from sqlalchemy.orm import Session
from sqlalchemy.exc import SQLAlchemyError, IntegrityError
from fastapi import HTTPException, status


# ----------------------------
# | FUNCIONES CRUD GENERALES |
# ----------------------------

# HASHEAR LA CONTRASEÑA DEL USUARIO ANTES DE GUARDARLA EN LA BASE DE DATOS
def hash_password(password: str) -> str:
    return hashlib.sha256(password.encode()).hexdigest()

# OBTENER TODOS LOS REGISTROS DE UN MODELO ORM ESPECIFICADO
def get_all(db: Session, modelo):
    try:
        return db.query(modelo).all()
    except SQLAlchemyError as e:
        raise HTTPException(
            status_code = status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail = f"Error al obtener los registros: {str(e)}"
        )

# BUSCAR UN REGISTRO POR SU ID
def get_by_id(db: Session, modelo, id_registro: int):
    try:
        registro = db.query(modelo).filter(modelo.id == id_registro).first()
        if not registro:
            raise HTTPException(
                status_code = status.HTTP_404_NOT_FOUND, 
                detail = f"No existe el registro con ID: {id_registro}"
            )
        return registro
    except HTTPException:
        raise
    except Exception as e:
        raise HTTPException(
            status_code = status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail = f"Error al buscar el registro: {str(e)}"
        )
        
# CREAR UN REGISTRO
def create_record(db: Session, modelo, schema_create):
    try:
        data = schema_create.model_dump()
        
        # SI LA TABLA TIENE EL ATRIBUTO: "contrasena", SE HASHEA; SI NO, SE IGNORA
        if "contrasena" in data and data["contrasena"]:
            data["contrasena"] = hash_password(data["contrasena"])
            
        nuevo_registro = modelo(**data)
        db.add(nuevo_registro)
        db.commit()
        db.refresh(nuevo_registro)
        return nuevo_registro
    
    except IntegrityError:
        db.rollback()
        raise HTTPException(
            status_code = status.HTTP_400_BAD_REQUEST,
            detail = "Error de integridad: El registro ya existe o viola una restricción de la base de datos"
        )
    except SQLAlchemyError as e:
        db.rollback()
        raise HTTPException(
            status_code=status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail=f"Error al crear el registro: {str(e)}"
        )
        
# ACTUALIZAR UN REGISTRO POR SU ID
def update_record(db: Session, modelo, id_registro: int, schema_update):
    registro_db = get_by_id(db, modelo, id_registro)
    
    try:
        # SOLO SE ACTUALIZAN LOS DATOS ENVIADOS POR EL USUARIO
        update_data = schema_update.model_dump(exclude_unset=True)
        
        if "contrasena" in update_data and update_data["contrasena"]:
            update_data["contrasena"] = hash_password(update_data["contrasena"])
            
        for key, value in update_data.items():
            setattr(registro_db, key, value)
            
        db.commit()
        db.refresh(registro_db)
        return registro_db
        
    except IntegrityError:
        db.rollback()
        raise HTTPException(
            status_code = status.HTTP_400_BAD_REQUEST,
            detail = "Error al actualizar el registro: Los datos enviados generan conflictos con registros existentes"
        )
    except SQLAlchemyError as e:
        db.rollback()
        raise HTTPException(
            status_code = status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail = f"Error al actualizar el registro: {str(e)}"
        )
        
# ELIMINAR UN REGISTRO POR SU ID
def delete_record(db: Session, modelo, id_registro: int):
    registro_db = get_by_id(db, modelo, id_registro)
    try:
        
        # SI EL MODELO TIENE EL ATRIBUTO: "activo", SE HACE BORRADO LÓGICO
        if hasattr(registro_db, 'activo'):
            registro_db.activo = False
            db.commit()
            db.refresh(registro_db)
            return {"message": "Registro eliminado (lógicamente)"}
        
        # SI NO TIENE DICHO ATRIBUTO, SE HACE BORRADO FÍSICO
        db.delete(registro_db)
        db.commit()
        return {"message": "Registro eliminado (físicamente)"}
    
    except IntegrityError:
        db.rollback()
        raise HTTPException(
            status_code = status.HTTP_400_BAD_REQUEST,
            detail = "No se puede eliminar el registro, tiene dependencias activas (llaves foráneas)"
        )
    except SQLAlchemyError as e:
        db.rollback()
        raise HTTPException(
            status_code = status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail = f"Error al eliminar registro: {str(e)}"
        )
        
# BUSCAR UN REGISTRO POR UN CAMPO ESPECÍFICO (PARA LOGIN)
def get_by_field(db: Session, modelo, field_name: str, value: str):
    try:
        return db.query(modelo).filter(getattr(modelo, field_name) == value).first()
    except Exception as e:
        raise HTTPException(
            status_code = status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail = f"Error al buscar por {field_name}: {str(e)}"
        )