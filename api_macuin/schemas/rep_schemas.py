from pydantic import BaseModel
from typing import List

class ReporteConfig(BaseModel):
    titulo: str
    columnas: List[str]
    filas: List[List[str]]
