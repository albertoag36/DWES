<?php
require_once "Categoria.php";
require_once "Producto.php";
require_once "Direccion.php";
require_once "Cliente.php";
require_once "Carrito.php";
require_once "Pedido.php";

// Catálogo
$informatica = new Categoria(1, "Informática", "Ordenadores y accesorios");
$portatil = new Producto(1, "Portátil", "Portátil de 15 pulgadas", 799.90, 5, $informatica);
$raton = new Producto(2, "Ratón inalámbrico", "Ratón ergonómico", 19.95, 20, $informatica);

// Cliente
$direccion = new Direccion("Calle Uría 10", "Oviedo", "33003", "Asturias");
$cliente = new Cliente(1, "Ana López", "ana@example.com", "secreto123", $direccion);

// Carrito
$carrito = new Carrito();
$carrito->agregar($portatil, 1);
$carrito->agregar($raton, 2);

echo "<h2>Carrito</h2>";
foreach ($carrito->getItems() as $item) {
    echo $item->getProducto()->getNombre() . " x" . $item->getCantidad()
        . " = " . number_format($item->getSubtotal(), 2) . " €<br>";
}
echo "<strong>Total: " . number_format($carrito->getTotal(), 2) . " €</strong><br>";

// Pedido
$pedido = new Pedido(1, $cliente, $carrito);
$carrito->vaciar();
echo "<h2>Pedido #{$pedido->getId()}</h2>";
echo "Estado: " . $pedido->getEstado() . "<br>";

$pedido->pagar(Pago::TARJETA);
echo "Estado tras pagar: " . $pedido->getEstado() . "<br>";

$pedido->enviar();
echo "Estado tras enviar: " . $pedido->getEstado() . "<br>";

echo "Envío a: " . $pedido->getCliente()->getDireccion() . "<br>";
echo "Stock restante del portátil: " . $portatil->getStock() . "<br>";
