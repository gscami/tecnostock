document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Validación en formulario de Crear / Editar Producto
    const formProducto = document.getElementById('formProducto');
    if (formProducto) {
        formProducto.addEventListener('submit', (e) => {
            const precio = parseFloat(formProducto.querySelector('[name="precio"]').value);
            const stockActual = parseInt(formProducto.querySelector('[name="stock_actual"]').value, 10);
            const stockMinimo = parseInt(formProducto.querySelector('[name="stock_minimo"]').value, 10);

            if (precio < 0 || stockActual < 0 || stockMinimo < 0) {
                e.preventDefault();
                alert('Error de validación: El precio, el stock actual y el stock mínimo no pueden ser negativos.');
            }
        });
    }

    // 2. Validación en formulario de Entradas y Salidas (Movimientos)
    const formMovimiento = document.getElementById('formMovimiento');
    if (formMovimiento) {
        formMovimiento.addEventListener('submit', (e) => {
            const selectProducto = document.getElementById('selectProducto');
            const tipo = document.getElementById('tipoMovimiento').value;
            const cantidad = parseInt(document.getElementById('cantidadMovimiento').value, 10);

            if (!selectProducto.value) {
                e.preventDefault();
                alert('Por favor, seleccione un producto.');
                return;
            }

            if (isNaN(cantidad) || cantidad <= 0) {
                e.preventDefault();
                alert('La cantidad debe ser un número entero mayor a 0.');
                return;
            }

            // Obtener el stock disponible desde el atributo data-stock de la opción elegida
            const opcionSeleccionada = selectProducto.options[selectProducto.selectedIndex];
            const stockDisponible = parseInt(opcionSeleccionada.getAttribute('data-stock'), 10);

            if (tipo === 'SALIDA' && cantidad > stockDisponible) {
                e.preventDefault();
                alert(`Operación bloqueada: Intentas retirar ${cantidad} unidades, pero el stock disponible es de ${stockDisponible}.`);
            }
        });
    }
});