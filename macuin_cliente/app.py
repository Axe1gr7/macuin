import os
from flask import Flask, render_template, jsonify
from dotenv import load_dotenv
from shared.database.connection import SessionLocal

load_dotenv()

app = Flask(__name__)

@app.route('/')
def index():
    return jsonify({
        "status": "online",
        "service": "Flask Cliente",
        "database_host": os.getenv("DB_HOST")
    })

@app.route('/test-db')
def test_db():
    db = SessionLocal()
    try:
        result = db.execute("SELECT current_user").fetchone()
        return jsonify({
            "status": "success",
            "db_user": result[0]
        })
    except Exception as e:
        return jsonify({"status": "error", "message": str(e)}), 500
    finally:
        db.close()

# --- ACCESO Y REGISTRO ---
@app.route('/')
def login():
    # Sirve el archivo login.html (Página de entrada)
    return render_template('login.html')

@app.route('/crear-cuenta')
def crear_cuenta():
    return render_template('crearcuent.html')

# --- NAVEGACIÓN PRINCIPAL Y COMPRA ---
@app.route('/inicio')
def inicio():
    # Catálogo principal
    return render_template('Inicio.html')

@app.route('/carrito')
def carrito():
    return render_template('carrito.html')

@app.route('/checkout')
def checkout():
    return render_template('checkout.html')

@app.route('/confirmacion')
def confirmacion():
    # Pantalla de éxito tras el pago
    return render_template('confirmacion.html')

# --- GESTIÓN DE PEDIDOS Y PERFIL ---
@app.route('/pedido/detalle')
def detalle_pedido():
    return render_template('detallepedido.html')

@app.route('/pedido/cancelar')
def cancelar_pedido():
    return render_template('cancelarpedido.html')

@app.route('/factura')
def factura():
    return render_template('factura.html')

@app.route('/direcciones')
def direcciones():
    return render_template('direcciones.html')

# --- EJECUCIÓN DEL SERVIDOR ---
if __name__ == '__main__':
    # Configurado para correr en el puerto 5010 como solicitaste
    app.run(host='0.0.0.0', port = 5010, debug = True)