
from pydantic import BaseModel, EmailStr



class LoginRequest(BaseModel):
    correo: EmailStr
    contrasena: str

class LoginResponse(BaseModel):
    id: int
    nombre: str
    correo: EmailStr
    rol_id: int
    
    class Config:
        from_attributes = True