# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

from pydantic import BaseModel, ConfigDict
from datetime import datetime
from typing import Optional


# ---------------------------------
# | MODELOS DE DATOS CON pydantic |
# ---------------------------------

# AUDITORÍAS
class AuditoriaResponse(BaseModel):
    id_auditoria: int
    ejecutado_por: str
    tabla_afectada: str
    tipo_operacion: str
    comando_sql: str
    fecha_hora_ejecucion: datetime
    model_config = ConfigDict(from_attributes = True)