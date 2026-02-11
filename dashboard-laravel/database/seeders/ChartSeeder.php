<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Chart;

class ChartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@infopress.com')->first();
        
        if ($admin) {
            // Prevent duplicate entries by checking title and user_id
            Chart::updateOrCreate(
                [
                    'user_id' => $admin->id,
                    'title' => 'Ventas Anuales 2023',
                ],
                [
                    'description' => 'Gráfico de barras mostrando el crecimiento de ventas',
                    'type' => 'bar',
                    'data_source' => 'manual',
                    'chart_config' => ['labels' => ['Enero', 'Febrero'], 'datasets' => [['data' => [10, 20]]]],
                    'is_published' => true,
                    'embed_code' => '<div>Sample Embed</div>',
                ]
            );

            Chart::updateOrCreate(
                [
                    'user_id' => $admin->id,
                    'title' => 'Usuarios Activos',
                ],
                [
                    'description' => 'Gráfico de línea de retención de usuarios',
                    'type' => 'line',
                    'data_source' => 'manual',
                    'chart_config' => ['labels' => ['Semana 1', 'Semana 2'], 'datasets' => [['data' => [100, 150]]]],
                    'is_published' => false,
                ]
            );
        }
    }
}
