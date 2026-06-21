<?php

namespace Database\Seeders;

use App\Models\Receta;
use App\Models\TipoReceta;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecetaSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the recetas table with 100 sample recipes
     */
    public function run(): void
    {
        $tipos = TipoReceta::all();

        if ($tipos->isEmpty()) {
            $this->command->warn('Ejecuta primero TipoRecetaSeeder');
            return;
        }

        $nombres = [
            'Torta de Chocolate', 'Pizza Margherita', 'Ensalada César', 'Sopa de Verduras',
            'Jugo Natural', 'Pollo Frito', 'Spaghetti Carbonara', 'Omelette Clásico',
            'Brócoli Gratinado', 'Papas a la Francesa', 'Pan Integral', 'Tazón de Açaí',
            'Brownie de Chocolate', 'Hamburguesa BBQ', 'Espinaca Salteada', 'Caldo de Res',
            'Limonada Fría', 'Pechuga de Pollo', 'Lasaña Casera', 'Huevos Benedictinos',
            'Coliflor al Vapor', 'Chips de Plátano', 'Croissant Francés', 'Batido de Fresa',
            'Tiramisu Italiano', 'Taco al Pastor', 'Kale Salad', 'Minestrone', 'Té Helado',
            'Costillas BBQ', 'Penne Arabiata', 'Waffle Belga', 'Tofu Salteado', 'Croquetas',
            'Pan de Ajo', 'Smoothie Verde', 'Frappuccino', 'Hot Dog Gourmet', 'Rúcula Fresca',
            'Crema de Champiñones', 'Refresco Natural', 'Carne Asada', 'Ravioles Caseros',
            'Tostadas Francesas', 'Quinua con Vegetales', 'Churros Españoles', 'Agua Fresca',
            'Filete Mignon', 'Gnocchi Casero', 'Crepes de Nutella', 'Guacamole Fresco',
            'Nachos con Queso', 'Focaccia Italiana', 'Licuado de Banana', 'Salmón a la Mantequilla',
            'Tortellini Relleno', 'Panqueques Americanos', 'Col Rizada Crujiente', 'Patatas Bravas',
            'Horchata Tradicional', 'Carne Molida', 'Tagliatelle al Pesto', 'Huevo Pochado',
            'Zanahorias Caramelizadas', 'Palomitas Caseras', 'Bagel Integral', 'Kombucha',
            'Bife Ancho', 'Fetuccini Alfredo', 'French Toast', 'Tempura de Verduras',
            'Alitas de Pollo', 'Pita Integral', 'Smoothie Bowl', 'Tostada de Aguacate',
            'Enchiladas Verdes', 'Foccacia con Tomate', 'Batido de Chocolate', 'Hígado Encebollado',
            'Rigatoni Bolognesa', 'Panqueca con Mermelada', 'Champiñones Rellenos',
        ];

        $descripciones = [
            'Deliciosa receta casera',
            'Receta tradicional',
            'Fácil de preparar',
            'Apto para vegetarianos',
            'Receta rápida',
            'Saludable y nutritiva',
            'Receta clásica',
            'Sabrosa y económica',
            'Perfecta para cenas',
            'Ideal para el desayuno',
        ];

        for ($i = 1; $i <= 100; $i++) {
            Receta::create([
                'nombre' => $nombres[($i - 1) % count($nombres)] . ' #' . $i,
                'descripcion' => $descripciones[($i - 1) % count($descripciones)],
                'tipo_id' => $tipos->random()->id,
            ]);
        }
    }
}
