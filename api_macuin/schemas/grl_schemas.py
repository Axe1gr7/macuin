# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

from pydantic import BaseModel, ConfigDict
from datetime import datetime


# ---------------------------------
# | MODELOS DE DATOS CON pydantic |
# ---------------------------------

# PLANTILLAS PARA EL MODELO RESPONSE
class BaseID(BaseModel):
    id: int
    model_config = ConfigDict(from_attributes = True)

class DBResponseBase(BaseID):
    fecha_hora_registro: datetime