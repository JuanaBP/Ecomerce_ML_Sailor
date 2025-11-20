<?php

namespace Database\Seeders;

use App\Models\Carrito;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Configuration;
use App\Models\Deseo;
use App\Models\detalle_pedido;
use App\Models\Marca;
use App\Models\Pedido;
use App\Models\Promocion;
use App\Models\Proveedor;
use App\Models\Tipo_envio;
use App\Models\Tipo_pago;

class UserSeeder extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run()
  {

    Configuration::create([
      'razon_social' => 'SAILOR MOON SCZ',
      'factura' => '123456789',
      'email' => 'sailormoonscz@gmail.com',
      'telefono' => '78416172',
      'whatsapp' => 'https://wa.me/59167754388',
      'direccion' => 'Froilan Cecilio 40, Santa Cruz de la Sierra',
      'responsable' => 'Administrador'
    ]);

    $user1 = User::create([
      'name' => 'Administrativo',
      'email' => 'admin@gmail.com',
      'password' => bcrypt('12345678'),
      'tipo' => 'Administrador'
    ])->assignRole('Admin');

    // Crear un carrito asociado al nuevo usuario
    Carrito::create([
      'cliente_id' => $user1->id,
      'total' => 0,
    ]);


    $user2 = User::create([
      'name' => 'Empleado',
      'email' => 'user2@gmail.com',
      'password' => bcrypt('12345678'),
      'tipo' => 'Empleado',
      'direccion' => 'Pampa de la Isla',
      'telefono' => '785958930',
      'ci' => '202020',
      'sueldo' => 2400,
      'cargo' => 'Encargado de Ventas'
    ])->assignRole('Empleado');

    // Crear un carrito asociado al nuevo usuario
    Carrito::create([
      'cliente_id' => $user2->id,
      'total' => 0,
    ]);



    $user3 = User::create([
      'name' => 'Cliente',
      'email' => 'user3@gmail.com',
      'password' => bcrypt('12345678'),
      'direccion' => 'Plan 3k',
      'telefono' => '785222930',
      'ci' => '2028590',
      'tipo' => 'Cliente'
    ])->assignRole('Cliente');

    // Crear un carrito asociado al nuevo usuario
    Carrito::create([
      'cliente_id' => $user3->id,
      'total' => 0,
    ]);
    Deseo::create([
      'cliente_id' => $user3->id,
      'total' => 0,
    ]);


    $user4 = User::create([
      'name' => 'test',
      'email' => 'test@dpsols.com',
      'password' => bcrypt('12345678'),
      'direccion' => 'El Urubo',
      'telefono' => '67816051',
      'ci' => '9674845',
      'tipo' => 'Cliente'
    ])->assignRole('Cliente');

    // Crear un carrito asociado al nuevo usuario
    Carrito::create([
      'cliente_id' => $user4->id,
      'total' => 0,
    ]);

    //CATEGORIA
    Categoria::create([
      'nombre' => 'Poleras Deportivas',
    ]);

    Categoria::create([
      'nombre' => 'Poleras Casuales',
    ]);

    Categoria::create([
      'nombre' => 'Poleras Formales',
    ]);

    Categoria::create([
      'nombre' => 'Poleras de Manga Corta',
    ]);

    Categoria::create([
      'nombre' => 'Poleras de Manga Larga',
    ]);

    Categoria::create([
      'nombre' => 'Poleras Básicas',
    ]);

    Categoria::create([
      'nombre' => 'Poleras con Estampados',
    ]);

    Categoria::create([
      'nombre' => 'Poleras de Algodón',
    ]);

    Categoria::create([
      'nombre' => 'Poleras de Poliester',
    ]);

    Categoria::create([
      'nombre' => 'Poleras de Edición Limitada',
    ]);

    Categoria::create([
      'nombre' => 'Poleras para Niños',
    ]);

    Categoria::create([
      'nombre' => 'Poleras para Adultos',
    ]);

    Categoria::create([
      'nombre' => 'Poleras de Marca',
    ]);

    Categoria::create([
      'nombre' => 'Poleras Oversize',
    ]);

    Categoria::create([
      'nombre' => 'Poleras con Capucha',
    ]);

    Categoria::create([
      'nombre' => 'Poleras de Verano',
    ]);

    Categoria::create([
      'nombre' => 'Poleras de Invierno',
    ]);

    Categoria::create([
      'nombre' => 'Poleras para Regalo',
    ]);

    Categoria::create([
      'nombre' => 'Poleras de Estilo Urbano',
    ]);

    Categoria::create([
      'nombre' => 'Poleras Sostenibles',
    ]);


    //MARCAS
    Marca::create([
      'nombre' => 'Nike',
    ]);

    Marca::create([
      'nombre' => 'Adidas',
    ]);

    Marca::create([
      'nombre' => 'Puma',
    ]);

    Marca::create([
      'nombre' => 'Reebok',
    ]);

    Marca::create([
      'nombre' => 'Converse',
    ]);

    Marca::create([
      'nombre' => 'Vans',
    ]);

    Marca::create([
      'nombre' => 'New Balance',
    ]);

    Marca::create([
      'nombre' => 'Skechers',
    ]);

    Marca::create([
      'nombre' => 'Clarks',
    ]);

    Marca::create([
      'nombre' => 'Dr. Martens',
    ]);

    Marca::create([
      'nombre' => 'Timberland',
    ]);

    Marca::create([
      'nombre' => 'Fila',
    ]);

    Marca::create([
      'nombre' => 'Asics',
    ]);

    Marca::create([
      'nombre' => 'Under Armour',
    ]);

    Marca::create([
      'nombre' => 'Salomon',
    ]);

    Marca::create([
      'nombre' => 'Crocs',
    ]);

    Marca::create([
      'nombre' => 'Levi’s',
    ]);

    Marca::create([
      'nombre' => 'Tommy Hilfiger',
    ]);

    Marca::create([
      'nombre' => 'Calvin Klein',
    ]);

    Marca::create([
      'nombre' => 'Hanes',
    ]);

    Marca::create([
      'nombre' => 'Fruit of the Loom',
    ]);

    Marca::create([
      'nombre' => 'Gildan',
    ]);

    Marca::create([
      'nombre' => 'American Apparel',
    ]);

    Marca::create([
      'nombre' => 'Uniqlo',
    ]);

    Marca::create([
      'nombre' => 'Champion',
    ]);

    Marca::create([
      'nombre' => 'FILA',
    ]);



    Proveedor::create([
      'nombre' => 'Juan Perez',
      'direccion' => 'Los Lotes',
      'telefono' => '745689258'
    ]);

    Proveedor::create([
      'nombre' => 'Luis Lopez',
      'direccion' => 'La cuchilla',
      'telefono' => '78024256'
    ]);

    Proveedor::create([
      'nombre' => 'Xoca Suarez',
      'direccion' => 'Las Palmas',
      'telefono' => '73024578'
    ]);

    Proveedor::create([
      'nombre' => 'Juana Barrios',
      'direccion' => 'El Quior',
      'telefono' => '78036987'
    ]);

    Proveedor::create([
      'nombre' => 'Lucas Gutierrez',
      'direccion' => 'Pampa de la Isla',
      'telefono' => '780245398'
    ]);

    Proveedor::create([
      'nombre' => 'Luiza Mendoza',
      'direccion' => 'Plan 3000',
      'telefono' => '78235896'
    ]);

    Proveedor::create([
      'nombre' => 'Julio Plata',
      'direccion' => 'Guapurú 1',
      'telefono' => '78023612'
    ]);

    Proveedor::create([
      'nombre' => 'Eduardo Castillo',
      'direccion' => 'Plan 4000',
      'telefono' => '780146325'
    ]);

    Proveedor::create([
      'nombre' => 'David Zeballos',
      'direccion' => '2do anillo',
      'telefono' => '78024269'
    ]);

    Proveedor::create([
      'nombre' => 'Felipe Gonzales',
      'direccion' => '6to anillo',
      'telefono' => '78025214'
    ]);

    Proveedor::create([
      'nombre' => 'Victoria Cruz',
      'direccion' => '4to anillo la feria',
      'telefono' => '78024532'
    ]);

    Proveedor::create([
      'nombre' => 'Antonio Sosa',
      'direccion' => '3er anillo externo',
      'telefono' => '78326111'
    ]);

    Proveedor::create([
      'nombre' => 'Jose Mamani',
      'direccion' => '3er anillo interno',
      'telefono' => '78302651'
    ]);

    Proveedor::create([
      'nombre' => 'Jhon Niuman',
      'direccion' => 'av.pirai',
      'telefono' => '78362489'
    ]);

    Proveedor::create([
      'nombre' => 'Oscar Oros',
      'direccion' => 'Pampa de la isla 6to anillo',
      'telefono' => '78065499'
    ]);



    //TIPO ENVIO
    Tipo_envio::create([
      'nombre' => 'Pedidos YA',
      'descripcion' => 'Delivery de color rojo'
    ]);

    Tipo_envio::create([
      'nombre' => 'Radio Movil Vallegrande',
      'descripcion' => 'Radio móvil ubicado en el Barrio Villa Warnes'
    ]);

    Tipo_envio::create([
      'nombre' => 'Yaigo',
      'descripcion' => 'Delivery de color lila'
    ]);

    Tipo_envio::create([
      'nombre' => 'Rappi',
      'descripcion' => 'Servicio de entrega rápida a nivel nacional'
    ]);

    Tipo_envio::create([
      'nombre' => 'TiendaExpress',
      'descripcion' => 'Servicio de entrega dentro de las 24 horas'
    ]);

    Tipo_envio::create([
      'nombre' => 'Uber Eats',
      'descripcion' => 'Delivery a través de la plataforma Uber Eats'
    ]);

    Tipo_envio::create([
      'nombre' => 'DHL',
      'descripcion' => 'Envíos internacionales y nacionales con DHL'
    ]);

    Tipo_envio::create([
      'nombre' => 'Cerca y Lejos',
      'descripcion' => 'Servicio de entrega a domicilio local y en áreas alejadas'
    ]);

    Tipo_envio::create([
      'nombre' => 'Flash Delivery',
      'descripcion' => 'Entrega ultrarrápida con servicio 24/7'
    ]);

    Tipo_envio::create([
      'nombre' => 'Envio Seguro',
      'descripcion' => 'Servicio con seguimiento en tiempo real y seguro para tus productos'
    ]);



    //tipo
    Tipo_pago::create([
      'nombre' => 'Qr',
      'descripcion' => 'Pago billetera Móvil Pago Fácil'
    ]);

    Tipo_pago::create([
      'nombre' => 'Al contado',
      'descripcion' => 'Pago en mano, ese preciso momento'
    ]);

    Tipo_pago::create([
      'nombre' => 'Tarjeta de Crédito',
      'descripcion' => 'Pago mediante tarjeta de crédito (Visa, MasterCard, etc.)'
    ]);

    Tipo_pago::create([
      'nombre' => 'Transferencia Bancaria',
      'descripcion' => 'Pago a través de transferencia electrónica desde tu cuenta bancaria'
    ]);

    Tipo_pago::create([
      'nombre' => 'PayPal',
      'descripcion' => 'Pago en línea utilizando cuenta PayPal'
    ]);

    Tipo_pago::create([
      'nombre' => 'Mercado Pago',
      'descripcion' => 'Pago mediante plataforma Mercado Pago'
    ]);

    Tipo_pago::create([
      'nombre' => 'Bitcoin',
      'descripcion' => 'Pago mediante criptomoneda Bitcoin'
    ]);

    Tipo_pago::create([
      'nombre' => 'Pago contra entrega',
      'descripcion' => 'Pago realizado al momento de recibir el producto'
    ]);

    Tipo_pago::create([
      'nombre' => 'Tarjeta Débito',
      'descripcion' => 'Pago mediante tarjeta de débito'
    ]);

    Tipo_pago::create([
      'nombre' => 'Pago en tienda',
      'descripcion' => 'Pago realizado físicamente en tienda'
    ]);


    //PROMOCIONES
    // Promociones Especiales para 
    Promocion::create([
      'nombre' => 'Día de la Madre',
      'porcentaje' => 10
    ]);

    Promocion::create([
      'nombre' => 'Día de la Mujer - Celebra tu Belleza',
      'porcentaje' => 15
    ]);

    Promocion::create([
      'nombre' => 'Día de San Valentín ',
      'porcentaje' => 12
    ]);

    Promocion::create([
      'nombre' => 'Cumpleaños - Tu Estilo, Tu Día',
      'porcentaje' => 8
    ]);

    Promocion::create([
      'nombre' => 'Navidad - Brilla con Glamour y Elegancia',
      'porcentaje' => 20
    ]);

    Promocion::create([
      'nombre' => 'Año Nuevo - Estrena Look para el Nuevo Año',
      'porcentaje' => 12
    ]);

    Promocion::create([
      'nombre' => 'Black Friday - Descuentos Irresistibles para tu Armario',
      'porcentaje' => 25
    ]);

    Promocion::create([
      'nombre' => 'Cyber Monday - Ofertas Exclusivas en Ropa Femenina',
      'porcentaje' => 18
    ]);

    Promocion::create([
      'nombre' => 'Semana Santa - Ropa Fresca y Chic para la Temporada',
      'porcentaje' => 7
    ]);

    Promocion::create([
      'nombre' => 'Verano - Ropa Ligera para Disfrutar el Sol',
      'porcentaje' => 10
    ]);

    Promocion::create([
      'nombre' => 'Primavera - Colores y Flores para tu Look',
      'porcentaje' => 6
    ]);

    Promocion::create([
      'nombre' => 'Lanzamiento de Colección - Nuevas Tendencias en Ropa Femenina',
      'porcentaje' => 8
    ]);

    Promocion::create([
      'nombre' => 'Regreso a Clases - Estilo Juvenil y Confortable',
      'porcentaje' => 5
    ]);

    Promocion::create([
      'nombre' => 'Fashion Week - Lo Último en Moda para Ti',
      'porcentaje' => 18
    ]);

    Promocion::create([
      'nombre' => 'Black Friday Fin de Año - ¡Renueva tu Armario para el Año Nuevo!',
      'porcentaje' => 25
    ]);

    Promocion::create([
      'nombre' => 'Promoción Especial Octubre - Ofertas Exclusivas para tu Estilo',
      'porcentaje' => 14
    ]);





    Producto::create([
      'nombre' => 'Blusa de Seda Elegante',
      'descripcion' => 'Blusa de seda, ideal para eventos formales y cenas',
      'precio' =>  0.45,
      'stock' => 55,
      'imagen' => 'https://example.com/imagenes/blusa-seda-elegante.jpg',
      'categoria_id' => 1, // Ropa femenina
      'marca_id' => 10, // Marca de ropa femenina
    ]);

    Producto::create([
      'nombre' => 'Pantalón de Lino Relax',
      'descripcion' => 'Pantalón de lino, cómodo y fresco, ideal para el verano',
      'precio' =>  0.38,
      'stock' => 80,
      'imagen' => 'https://example.com/imagenes/pantalon-lino-relax.jpg',
      'categoria_id' => 1, // Ropa femenina
      'marca_id' => 11, // Marca de ropa femenina
    ]);

    Producto::create([
      'nombre' => 'Suéter de Lana Oversize',
      'descripcion' => 'Suéter de lana, cómodo y cálido para los días fríos',
      'precio' =>  0.50,
      'stock' => 40,
      'imagen' => 'https://example.com/imagenes/sueter-lana-oversize.jpg',
      'categoria_id' => 1, // Ropa femenina
      'marca_id' => 13, // Marca de ropa femenina
    ]);

    Producto::create([
      'nombre' => 'Chaqueta de Abrigo Largo',
      'descripcion' => 'Chaqueta de abrigo largo, perfecta para el invierno',
      'precio' =>  0.65,
      'stock' => 30,
      'imagen' => 'https://example.com/imagenes/chaqueta-abrigo-largo.jpg',
      'categoria_id' => 1, // Ropa femenina
      'marca_id' => 15, // Marca de ropa femenina
    ]);

    Producto::create([
      'nombre' => 'Vestido Midi de Noche',
      'descripcion' => 'Vestido midi de noche, elegante y sofisticado para eventos especiales',
      'precio' =>  0.75,
      'stock' => 25,
      'imagen' => 'https://example.com/imagenes/vestido-midi-noche.jpg',
      'categoria_id' => 1, // Ropa femenina
      'marca_id' => 14, // Marca de ropa femenina
    ]);

    Producto::create([
      'nombre' => 'Falda de Cuero Ajustada',
      'descripcion' => 'Falda de cuero ajustada, ideal para un look moderno y atrevido',
      'precio' =>  0.40,
      'stock' => 50,
      'imagen' => 'https://example.com/imagenes/falda-cuero-ajustada.jpg',
      'categoria_id' => 1, // Ropa femenina
      'marca_id' => 7, // Marca de ropa femenina
    ]);

    Producto::create([
      'nombre' => 'Blusa de Encaje Sexy',
      'descripcion' => 'Blusa de encaje, con un toque sensual y elegante',
      'precio' =>  0.55,
      'stock' => 60,
      'imagen' => 'https://example.com/imagenes/blusa-encaje-sexy.jpg',
      'categoria_id' => 1, // Ropa femenina
      'marca_id' => 9, // Marca de ropa femenina
    ]);

    Producto::create([
      'nombre' => 'Chaleco de Punto',
      'descripcion' => 'Chaleco de punto, cómodo y perfecto para capas en invierno',
      'precio' =>  0.28,
      'stock' => 75,
      'imagen' => 'https://example.com/imagenes/chaleco-punto.jpg',
      'categoria_id' => 1, // Ropa femenina
      'marca_id' => 12, // Marca de ropa femenina
    ]);

    Producto::create([
      'nombre' => 'Blazer de Lino',
      'descripcion' => 'Blazer de lino, fresco y elegante para eventos casuales',
      'precio' =>  0.65,
      'stock' => 50,
      'imagen' => 'https://example.com/imagenes/blazer-lino.jpg',
      'categoria_id' => 1, // Ropa femenina
      'marca_id' => 4, // Marca de ropa femenina
    ]);

    Producto::create([
      'nombre' => 'Kimono de Algodón',
      'descripcion' => 'Kimono de algodón, cómodo para la casa o salir casual',
      'precio' =>  0.48,
      'stock' => 65,
      'imagen' => 'https://example.com/imagenes/kimono-algodon.jpg',
      'categoria_id' => 1, // Ropa femenina
      'marca_id' => 10, // Marca de ropa femenina
    ]);
  }
}