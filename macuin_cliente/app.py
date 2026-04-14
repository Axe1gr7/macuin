import os
import hashlib
import requests
from functools import wraps
from flask import Flask, render_template, redirect, url_for, request, session
from dotenv import load_dotenv

load_dotenv()

app = Flask(__name__)
app.secret_key = os.getenv('SECRET_KEY', 'macuin_super_secret_2024')

API_URL = os.getenv('API_URL', 'http://api_fastapi:8001/v1')
MASTER_AUTH = (
    os.getenv('MASTER_USER', 'user_macuin'),
    os.getenv('MASTER_PASSWORD', 'password_macuin')
)

def api_get(endpoint):
    try:
        r = requests.get(f"{API_URL}/{endpoint}", auth=MASTER_AUTH, timeout=5)
        return r.json() if r.ok else None
    except Exception:
        return None

def api_post(endpoint, data):
    try:
        r = requests.post(f"{API_URL}/{endpoint}", json=data, auth=MASTER_AUTH, timeout=5)
        return r.json(), r.status_code
    except Exception:
        return None, 500

def api_put(endpoint, data):
    try:
        r = requests.put(f"{API_URL}/{endpoint}", json=data, auth=MASTER_AUTH, timeout=5)
        return r.json(), r.status_code
    except Exception:
        return None, 500

def login_required(f):
    @wraps(f)
    def decorated(*args, **kwargs):
        if 'user' not in session:
            return redirect(url_for('login'))
        return f(*args, **kwargs)
    return decorated

# ── AUTH ──────────────────────────────────────────────────────────────────────

@app.route('/')
def login():
    if 'user' in session:
        return redirect(url_for('inicio'))
    return render_template('login.html',
        error=request.args.get('error'),
        success=request.args.get('success'))

@app.route('/login', methods=['POST'])
def do_login():
    correo   = request.form.get('correo', '').strip()
    password = request.form.get('password', '')

    resultado, status = api_post('auth/login', {'correo': correo, 'contrasena': password})

    if status == 401:
        return redirect(url_for('login', error='Correo o contraseña incorrectos'))
    if status == 403:
        return redirect(url_for('login', error='Tu cuenta está desactivada'))
    if not resultado or status >= 400:
        return redirect(url_for('login', error='Error de conexión. Intenta de nuevo.'))

    session['user'] = {
        'id':       resultado.get('id'),
        'nombre':   resultado.get('nombre'),
        'correo':   resultado.get('correo'),
        'telefono': resultado.get('telefono'),
        'rol_id':   resultado.get('rol_id'),
    }
    return redirect(url_for('inicio'))

@app.route('/logout')
def logout():
    session.clear()
    return redirect(url_for('login'))

# ── REGISTRO ──────────────────────────────────────────────────────────────────

@app.route('/crear-cuenta')
@app.route('/crearcuent.html')
def crear_cuenta():
    return render_template('crearcuent.html',
        error=request.args.get('error'),
        success=request.args.get('success'))

@app.route('/register', methods=['POST'])
def do_register():
    nombre   = request.form.get('nombre', '').strip()
    correo   = request.form.get('correo', '').strip()
    telefono = request.form.get('telefono', '').strip()
    password = request.form.get('password', '')

    if not all([nombre, correo, telefono, password]):
        return redirect(url_for('crear_cuenta', error='Todos los campos son obligatorios'))

    data = {
        'rol_id':          2,
        'tipo_cliente_id': 2,
        'nombre':          nombre,
        'correo':          correo,
        'telefono':        telefono,
        'contrasena':      password,
        'activo':          True,
    }

    resultado, status = api_post('usu/usuarios', data)
    if status in (200, 201):
        return redirect(url_for('login', success='¡Cuenta creada! Ya puedes iniciar sesión.'))
    return redirect(url_for('crear_cuenta', error='El correo o teléfono ya están registrados.'))

@app.route('/recuperar')
@app.route('/recuperar.html')
def recuperar():
    return render_template('recuperar.html')

# ── CATÁLOGO ──────────────────────────────────────────────────────────────────

@app.route('/inicio')
@app.route('/Inicio.html')
@login_required
def inicio():
    productos = api_get('inv/inventario') or []
    return render_template('Inicio.html', productos=productos, user=session.get('user'))

@app.route('/producto')
@app.route('/producto.html')
@login_required
def producto():
    pid = request.args.get('id')
    p   = api_get(f'inv/productos/{pid}') if pid else None
    return render_template('producto.html', producto=p, user=session.get('user'))

# ── CARRITO Y CHECKOUT ────────────────────────────────────────────────────────

@app.route('/carrito/agregar', methods=['POST'])
@login_required
def agregar_carrito():
    pid = request.form.get('producto_id')
    qty = int(request.form.get('cantidad', 1))
    
    if 'carrito' not in session:
        session['carrito'] = {}
        
    if pid in session['carrito']:
        session['carrito'][pid] += qty
    else:
        session['carrito'][pid] = qty
        
    session.modified = True
    return redirect(url_for('carrito'))

@app.route('/carrito/eliminar', methods=['POST'])
@login_required
def eliminar_carrito():
    pid = request.form.get('producto_id')
    if 'carrito' in session and pid in session['carrito']:
        del session['carrito'][pid]
        session.modified = True
    return redirect(url_for('carrito'))

@app.route('/carrito')
@app.route('/carrito.html')
@login_required
def carrito():
    items = session.get('carrito', {})
    cart_products = []
    subtotal = 0
    
    for pid, qty in items.items():
        p = api_get(f'inv/productos/{pid}')
        if p:
            p['cantidad_carrito'] = qty
            p['importe'] = float(p['precio']) * qty
            subtotal += p['importe']
            cart_products.append(p)
            
    return render_template('carrito.html', 
                           productos=cart_products, 
                           subtotal=subtotal, 
                           total=subtotal, # envio gratis
                           user=session.get('user'))

@app.route('/checkout')
@app.route('/checkout.html')
@login_required
def checkout():
    items = session.get('carrito', {})
    if not items:
        return redirect(url_for('inicio')) # No checkout si vacio
        
    user_id = session['user']['id']
    
    todas_dirs = api_get('usu/direcciones') or []
    direcciones = [d for d in todas_dirs if d.get('usuario_id') == user_id]
    
    todos_pagos = api_get('usu/metodos-pago') or []
    metodos = [m for m in todos_pagos if m.get('usuario_id') == user_id]

    cart_products = []
    subtotal = 0
    for pid, qty in items.items():
        p = api_get(f'inv/productos/{pid}')
        if p:
            p['cantidad_carrito'] = qty
            p['importe'] = float(p['precio']) * qty
            subtotal += p['importe']
            cart_products.append(p)

    return render_template('checkout.html',
                           direcciones=direcciones,
                           metodos_pago=metodos,
                           productos=cart_products,
                           subtotal=subtotal,
                           total=subtotal,
                           user=session.get('user'))

@app.route('/procesar-pago', methods=['POST'])
@login_required
def procesar_pago():
    items = session.get('carrito', {})
    if not items:
         return redirect(url_for('inicio'))

    direccion_id = request.form.get('direccion_id')
    metodo_pago_id = request.form.get('metodo_pago_id')

    if not direccion_id or not metodo_pago_id:
        return redirect(url_for('checkout')) # Bloqueo si faltan datos
        
    # Calcular total para validar
    subtotal = 0
    productos_data = [] # cache to avoid double api calls
    for pid, qty in items.items():
        p = api_get(f'inv/productos/{pid}')
        if p:
            p_price = float(p['precio'])
            subtotal += (p_price * qty)
            productos_data.append((p, qty, p_price))
            
    # Crear Pedido
    import uuid
    pedido_data = {
        'usuario_id': session['user']['id'],
        'estado_id': 1, # id de estado Confirmado/Nuevo
        'direccion_id': int(direccion_id),
        'metodo_pago_id': int(metodo_pago_id),
        'numero_pedido': str(uuid.uuid4().hex[:8].upper()),
        'total_pedido': subtotal
    }
    nuevo_pedido, status = api_post('ope/pedidos', pedido_data)
    
    if status in (200, 201) and nuevo_pedido:
        pedido_id = nuevo_pedido['id']
        
        # Crear Detalles
        for p, qty, price in productos_data:
            detalle_data = {
                'pedido_id': pedido_id,
                'producto_id': p['id'],
                'cantidad': qty,
                'precio_unitario_historico': price
            }
            api_post('ope/detalles-pedidos', detalle_data)
        
        # Crear Factura Automática
        monto_iva = subtotal * 0.16
        factura_data = {
            'pedido_id': pedido_id,
            'rfc': 'XAXX010101000', # Generico publico
            'monto_iva': monto_iva,
            'monto_total': subtotal
        }
        api_post('ope/facturas', factura_data)

        # Limpiar carrito
        session['carrito'] = {}
        session.modified = True
        return redirect(url_for('confirmacion', id=pedido_id))

    return redirect(url_for('checkout'))

@app.route('/confirmacion')
@app.route('/confirmacion.html')
@login_required
def confirmacion():
    # Podemos leer el id del pedido recién creado
    pid = request.args.get('id', 'N/A')
    return render_template('confirmacion.html', pedido_id=pid, user=session.get('user'))

# ── PEDIDOS ───────────────────────────────────────────────────────────────────

@app.route('/pedidos')
@app.route('/pedidos.html')
@login_required
def pedidos():
    user_id    = session['user']['id']
    todos      = api_get('ope/pedidos') or []
    mis_pedidos = [p for p in todos if p.get('usuario_id') == user_id]
    return render_template('pedidos.html', pedidos=mis_pedidos, user=session.get('user'))

@app.route('/pedido/detalle')
@app.route('/detallepedido.html')
@login_required
def detalle_pedido():
    pid = request.args.get('id')
    pedido = api_get(f'ope/pedidos/{pid}') if pid else None
    if not pedido:
        return redirect(url_for('pedidos'))
        
    detalles_query = api_get('ope/detalles-pedidos') or []
    mis_detalles = [d for d in detalles_query if str(d.get('pedido_id')) == str(pid)]
    
    # fetch real product info for each detail
    for d in mis_detalles:
        p_info = api_get(f"inv/productos/{d['producto_id']}")
        if p_info:
            d['producto_nombre'] = p_info['nombre']
            d['url_imagen'] = p_info['url_imagen']
            d['sku'] = p_info['sku']
        else:
            d['producto_nombre'] = "Producto eliminado"
            
    # fetch method
    metodo = api_get(f"usu/metodos-pago/{pedido['metodo_pago_id']}")
    
    # fetch address
    dir_envio = api_get(f"usu/direcciones/{pedido['direccion_id']}")

    return render_template('detallepedido.html', 
                           pedido=pedido, 
                           detalles=mis_detalles, 
                           metodo=metodo,
                           direccion=dir_envio,
                           user=session.get('user'))

@app.route('/pedido/cancelar', methods=['GET', 'POST'])
@app.route('/cancelarpedido.html', methods=['GET', 'POST'])
@login_required
def cancelar_pedido():
    pid = request.args.get('id') or request.form.get('id')
    
    if request.method == 'POST' and pid:
        api_put(f'ope/pedidos/{pid}', {'estado_id': 5}) # 5 = Cancelado
        return redirect(url_for('pedidos'))
        
    pedido = api_get(f'ope/pedidos/{pid}') if pid else None
    if not pedido: return redirect(url_for('pedidos'))

    return render_template('cancelarpedido.html', pedido=pedido, user=session.get('user'))

@app.route('/factura')
@app.route('/factura.html')
@login_required
def factura():
    pid = request.args.get('id')
    todas_facturas = api_get('ope/facturas') or []
    # Usualmente una orden tiene 1 factura
    factura = next((f for f in todas_facturas if str(f.get('pedido_id')) == str(pid)), None)
    
    if not factura:
        return redirect(url_for('pedidos'))
        
    pedido = api_get(f'ope/pedidos/{pid}')
    
    # Fetch details for invoice line items
    detalles_query = api_get('ope/detalles-pedidos') or []
    mis_detalles = [d for d in detalles_query if str(d.get('pedido_id')) == str(pid)]
    for d in mis_detalles:
        p_info = api_get(f"inv/productos/{d['producto_id']}")
        if p_info:
            d['producto_nombre'] = p_info['nombre']
            d['sku'] = p_info['sku']
            
    # Fetch user for CFDI info
    c_user = api_get(f"usu/usuarios/{pedido['usuario_id']}")
    dir_envio = api_get(f"usu/direcciones/{pedido['direccion_id']}")
    
    return render_template('factura.html', 
                           factura=factura, 
                           pedido=pedido,
                           detalles=mis_detalles,
                           cliente=c_user,
                           direccion=dir_envio,
                           user=session.get('user'))

# ── PERFIL ────────────────────────────────────────────────────────────────────

@app.route('/perfil')
@app.route('/perfil.html')
@login_required
def perfil():
    user_id = session['user']['id']
    user    = api_get(f'usu/usuarios/{user_id}') or session['user']
    return render_template('perfil.html', user=user)

@app.route('/direcciones')
@app.route('/direcciones.html')
@login_required
def direcciones():
    user_id = session['user']['id']
    todas   = api_get('usu/direcciones') or []
    dirs    = [d for d in todas if d.get('usuario_id') == user_id]
    return render_template('direcciones.html', direcciones=dirs, user=session.get('user'))

@app.route('/direcciones/nueva', methods=['GET', 'POST'])
@app.route('/nuevadireccion.html', methods=['GET', 'POST'])
@login_required
def nueva_direccion():
    if request.method == 'POST':
        data = {
            'usuario_id': session['user']['id'],
            'apodo': request.form.get('apodo'),
            'calle_numero': request.form.get('calle_numero'),
            'colonia': request.form.get('colonia'),
            'codigo_postal': request.form.get('codigo_postal'),
            'ciudad': request.form.get('ciudad'),
            'estado': request.form.get('estado'),
            'telefono_contacto': request.form.get('telefono_contacto'),
            'principal': request.form.get('principal') == 'on'
        }
        api_post('usu/direcciones', data)
        return redirect(url_for('direcciones'))
    return render_template('nuevadireccion.html', user=session.get('user'))

@app.route('/metodos-pago')
@app.route('/metodospago.html')
@login_required
def metodos_pago():
    user_id = session['user']['id']
    todas   = api_get('usu/metodos-pago') or []
    metodos = [m for m in todas if m.get('usuario_id') == user_id]
    return render_template('metodospago.html', metodos=metodos, user=session.get('user'))

@app.route('/metodos-pago/nueva-tarjeta', methods=['GET', 'POST'])
@app.route('/nuevatarjeta.html', methods=['GET', 'POST'])
@login_required
def nueva_tarjeta():
    if request.method == 'POST':
        card_num = request.form.get('numero', '')
        last4 = card_num[-4:] if len(card_num) >= 4 else card_num
        data = {
            'usuario_id': session['user']['id'],
            'tipo_metodo_pago_id': 1,
            'tipo_tarjeta_id': 1 if card_num.startswith('4') else 2,
            'nombre_titular': request.form.get('titular'),
            'identificador_cuenta': last4,
            'fecha_expiracion': request.form.get('vencimiento'),
            'principal': request.form.get('principal') == 'on'
        }
        api_post('usu/metodos-pago', data)
        return redirect(url_for('metodos_pago'))
    return render_template('nuevatarjeta.html', user=session.get('user'))

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5010, debug=True)