# ----------------------------
# | IMPORTACIONES NECESARIAS |
# ----------------------------

from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
# IMPORTAR TODOS LOS ROUTERS DEL SISTEMA
from api_macuin.endpoints import (
    cat_endpoints, 
    usu_endpoints, 
    inv_endpoints, 
    ope_endpoints, 
    aud_endpoints, 
    auth_endpoints
)


# -------------------------------------
# | INICIALIZAR LA INSTACIA DE LA API |
# -------------------------------------

app = FastAPI(
    title = "API Macuin",
    description = "API para la gestión del sistema Macuin",
    version = "1.0.0"
)


# -------------------------
# | CONFIGURACIÓN DE CORS |
# -------------------------

# PERMITIR QUE OTROS DOMINIOS HAGAN PETICIONES A LA API
app.add_middleware(
    CORSMiddleware,
    # DOMINIOS QUE PUEDEN HACER PETICIONES A LA API
    allow_origins = ["*"],
    allow_credentials = True,
    # PERMITIR TODOS LOS MÉTODOS (GET, POST, PUT, DELETE, etc.)
    allow_methods = ["*"],
    # PERMITIR TODOS LOS HEADERS
    allow_headers=["*"],
)


# -----------
# | ROUTERS |
# -----------

# CONECTAR TODOS LOS MÓDULOS A LA APLICACIÓN PRINCIPAL
app.include_router(cat_endpoints.router)
app.include_router(usu_endpoints.router)
app.include_router(inv_endpoints.router)
app.include_router(ope_endpoints.router)
app.include_router(aud_endpoints.router)
app.include_router(auth_endpoints.router)


# ----------------------
# | ENDPOINT DE PRUEBA |
# ----------------------

# COMPROBAR QUE EL SERVIDOR FUNCIONE
@app.get("/", tags = ["INICIO"])
def check_health():
    return {
        "status": "Online",
        "message": "Servidor funcionando",
        "documentation": "/docs"
    }