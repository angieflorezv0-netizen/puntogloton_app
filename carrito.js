let carrito = []

function agregarProducto(nombre, precio){

document.getElementById("popupEntrega").style.display="flex"

window.productoActual = {nombre, precio}

}

function cerrarPopup(){
document.getElementById("popupEntrega").style.display="none"
}

function mostrarDomicilio(){
document.getElementById("formDomicilio").style.display="block"
document.getElementById("formTienda").style.display="none"
}

function mostrarTienda(){
document.getElementById("formTienda").style.display="block"
document.getElementById("formDomicilio").style.display="none"
}

function confirmar(){

carrito.push({
nombre: productoActual.nombre,
precio: productoActual.precio,
cantidad:1
})

cerrarPopup()
actualizarCarrito()

}

function actualizarCarrito(){

let tabla = document.getElementById("listaCarrito")

tabla.innerHTML=""

let subtotal = 0

carrito.forEach((p,i)=>{

let total = p.precio * p.cantidad
subtotal += total

tabla.innerHTML += `

<tr>
<td>${p.nombre}</td>
<td>$${p.precio}</td>
<td>${p.cantidad}</td>
<td>$${total}</td>
<td><button onclick="eliminar(${i})">Eliminar</button></td>
</tr>

`

})

document.getElementById("subtotal").innerText = "$"+subtotal

}