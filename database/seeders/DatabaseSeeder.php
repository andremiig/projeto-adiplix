<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Person;
use App\Models\Task;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $people = Person::factory(10)->create(); //10 pessoas criadas usando a factory de Person
        $tasks = Task::factory(30)->create(); //30 tarefas criadas usando a factory de Task

        foreach ($people as $person) {
            $randomTasks = $tasks->random(rand(1, 10)); //rand para selecionar aleatoriamente entre 1 e 10 tarefas para cada pessoa (função do php), e random para selecionar aleatoriamente as tarefas do banco de dados, ou seja, para cada pessoa, seleciona aleatoriamente entre 1 e 10 tarefas do banco de dados para cada pessoa
            $taskIds = $randomTasks->pluck('id')->toArray(); //pluck para obter os IDs das tarefas selecionadas (pluck é semelhante ao map de javascript) e toArray para converter a coleção em um array simples

            $person->tasks()->attach($taskIds); //recupera a relação de tarefas da pessoa e attach para associar as tarefas selecionadas à pessoa, ou seja, para cada pessoa, associa as tarefas selecionadas a ela

        }   
    }
}
