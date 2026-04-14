from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from api_macuin.endpoints import (
    cat_endpoints,
    usu_endpoints,
    inv_endpoints,
    ope_endpoints,
    aud_endpoints,
    rep_endpoints,
    auth_endpoints
)

app = FastAPI(
    title="API Macuin",
    description="API para la gestión del sistema Macuin",
    version="1.0.0"
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

app.include_router(cat_endpoints.router)
app.include_router(usu_endpoints.router)
app.include_router(inv_endpoints.router)
app.include_router(ope_endpoints.router)
app.include_router(aud_endpoints.router)
app.include_router(rep_endpoints.router)
app.include_router(auth_endpoints.router)

@app.get("/", tags=["INICIO"])
def check_health():
    return {
        "status": "Online",
        "message": "Servidor funcionando",
        "documentation": "/docs"
    }