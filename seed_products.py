import requests

API_URL = "http://localhost:8001/v1"
AUTH = ('user_macuin', 'password_macuin')

def create_product(data):
    r = requests.post(f"{API_URL}/inv/productos", json=data, auth=AUTH)
    print("Created", data['nombre'], r.status_code)

nuevos = [
    {
        "categoria_id": 5,
        "sku": "ELE-ALT-12V",
        "nombre": "Alternador Automotriz de Alto Rendimiento",
        "precio": 2800.00,
        "stock": 4,
        "descripcion": "Alternador original remanufacturado, provee 110 Amperes consistentes a tu sistema eléctrico.",
        "compatibilidad": "Chevrolet Spark, Beat.",
        "url_imagen": "https://m.media-amazon.com/images/I/81xU2e+S4TL._AC_SL1500_.jpg"
    },
    {
        "categoria_id": 5,
        "sku": "ESC-SEN-O2",
        "nombre": "Sensor de Oxígeno (Sonda Lambda)",
        "precio": 1100.00,
        "stock": 18,
        "descripcion": "Monitorea los niveles de gases de escape para optimizar el consumo de inyección de combustible.",
        "compatibilidad": "VW Gol, Polo, Vento.",
        "url_imagen": "https://m.media-amazon.com/images/I/51wGfA3D8pL._AC_SL1000_.jpg"
    },
    {
        "categoria_id": 5,
        "sku": "ELE-BOB-IG",
        "nombre": "Bobina de Encendido Tipo Lápiz",
        "precio": 550.00,
        "stock": 40,
        "descripcion": "Transforma el voltaje para entregar la chispa limpia a las bujías, corrigiendo fallas de detonación.",
        "compatibilidad": "Nissan March, Sentra B17.",
        "url_imagen": "https://m.media-amazon.com/images/I/61b7fI5oEWL._AC_SL1500_.jpg"
    }
]

for p in nuevos:
    create_product(p)
