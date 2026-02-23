<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\movie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeederMovies extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::first()->id;

        $peliculas_base = [
            [
                'titulo' => 'Inception',
                'director' => 'Christopher Nolan',
                'anio' => 2010,
                'genero' => 'Ciencia Ficción',
                'duracion' => 148,
                'synopsis' => 'Un ladrón que roba secretos corporativos a través del uso de la tecnología de compartir sueños.',
                'rating' => 4.8,
                'user_id' => $admin,
            ],
            [
                'titulo' => 'El Padrino',
                'director' => 'Francis Ford Coppola',
                'anio' => 1972,
                'genero' => 'Crimen',
                'duracion' => 175,
                'synopsis' => 'El envejecido patriarca de una dinastía del crimen organizado traslada el control de su imperio clandestino a su hijo renuente.',
                'rating' => 4.9,
                'user_id' => $admin,
            ],
            [
                'titulo' => 'Pulp Fiction',
                'director' => 'Quentin Tarantino',
                'anio' => 1994,
                'genero' => 'Crimen',
                'duracion' => 154,
                'synopsis' => 'Las vidas de dos sicarios, un boxeador, la esposa de un gánster y dos bandidos se entrelazan en cuatro historias de violencia y redención.',
                'rating' => 4.7,
                'user_id' => $admin,
            ],
            [
                'titulo' => 'Interstellar',
                'director' => 'Christopher Nolan',
                'anio' => 2014,
                'genero' => 'Ciencia Ficción',
                'duracion' => 169,
                'synopsis' => 'Un equipo de exploradores viaja a través de un agujero de gusano en el espacio en un intento por asegurar la supervivencia de la humanidad.',
                'rating' => 4.6,
                'user_id' => $admin,
            ],
            [
                'titulo' => 'The Dark Knight',
                'director' => 'Christopher Nolan',
                'anio' => 2008,
                'genero' => 'Acción',
                'duracion' => 152,
                'synopsis' => 'Cuando la amenaza conocida como el Joker emerge, Batman debe aceptar uno de los mayores desafíos psicológicos y físicos para luchar contra la injusticia.',
                'rating' => 4.9,
                'user_id' => $admin,
            ],
            [
                'titulo' => 'Parasite',
                'director' => 'Bong Joon-ho',
                'anio' => 2019,
                'genero' => 'Drama',
                'duracion' => 132,
                'synopsis' => 'La codicia y la discriminación de clase amenazan la relación recién formada entre la adinerada familia Park y el clan Kim, que vive en la pobreza.',
                'rating' => 4.5,
                'user_id' => $admin,
            ],
            [
                'titulo' => 'The Matrix',
                'director' => 'Lana y Lilly Wachowski',
                'anio' => 1999,
                'genero' => 'Ciencia Ficción',
                'duracion' => 136,
                'synopsis' => 'Un programador de computación descubre que el mundo que conoce es una simulación creada por máquinas para alimentar sus fuentes de energía.',
                'rating' => 4.7,
                'user_id' => $admin,
            ],
            [
                'titulo' => 'Gladiator',
                'director' => 'Ridley Scott',
                'anio' => 2000,
                'genero' => 'Acción',
                'duracion' => 155,
                'synopsis' => 'Un ex general romano intenta vengarse del emperador corrupto que asesinó a su familia y lo envió a la esclavitud.',
                'rating' => 4.5,
                'user_id' => $admin,
            ],
            [
                'titulo' => 'Fight Club',
                'director' => 'David Fincher',
                'anio' => 1999,
                'genero' => 'Drama',
                'duracion' => 139,
                'synopsis' => 'Un oficinista insomne y un fabricante de jabón forman un club de lucha clandestino.',
                'user_id' => $admin,
            ],
            [
                'titulo' => 'Spirited Away',
                'director' => 'Hayao Miyazaki',
                'anio' => 2001,
                'genero' => 'Animación',
                'duracion' => 125,
                'synopsis' => 'Una niña de diez años vaga por un mundo gobernado por dioses, brujas y espíritus.',
                'user_id' => $admin,
            ],
            [
                'titulo' => 'Seven',
                'director' => 'David Fincher',
                'anio' => 1995,
                'genero' => 'Crimen/Misterio',
                'duracion' => 127,
                'synopsis' => 'Dos detectives persiguen a un asesino en serie que utiliza los siete pecados capitales como motivo.',
                'user_id' => $admin,
            ],
            [
                'titulo' => 'Joker',
                'director' => 'Todd Phillips',
                'anio' => 2019,
                'genero' => 'Drama/Crimen',
                'duracion' => 122,
                'synopsis' => 'La historia del origen de Arthur Fleck y su transformación en el icónico villano de Gotham.',
                'user_id' => $admin,
            ],
            [
                'titulo' => 'Blade Runner 2049',
                'director' => 'Denis Villeneuve',
                'anio' => 2017,
                'genero' => 'Ciencia Ficción',
                'duracion' => 164,
                'synopsis' => 'Un joven blade runner descubre un secreto enterrado que podría sumergir lo que queda de la sociedad en el caos.',
                'user_id' => $admin,
            ],
            [
                'titulo' => 'Mad Max: Fury Road',
                'director' => 'George Miller',
                'anio' => 2015,
                'genero' => 'Acción',
                'duracion' => 120,
                'synopsis' => 'En un futuro postapocalíptico, una mujer se rebela contra un gobernante tiránico con la ayuda de un errante.',
                'user_id' => $admin,
            ],
            [
                'titulo' => 'The Shawshank Redemption',
                'director' => 'Frank Darabont',
                'anio' => 1994,
                'genero' => 'Drama',
                'duracion' => 142,
                'synopsis' => 'Dos hombres encarcelados entablan una amistad a lo largo de los años, encontrando consuelo y redención.',
                'user_id' => $admin,
            ],
            [
                'titulo' => 'Alien',
                'director' => 'Ridley Scott',
                'anio' => 1979,
                'genero' => 'Terror/Ciencia Ficción',
                'duracion' => 117,
                'synopsis' => 'La tripulación de una nave espacial comercial encuentra una forma de vida mortal en un planeta lejano.',
                'user_id' => $admin,
            ],
            [
                'titulo' => 'The Grand Budapest Hotel',
                'director' => 'Wes Anderson',
                'anio' => 2014,
                'genero' => 'Comedia',
                'duracion' => 100,
                'synopsis' => 'Un conserje de un famoso hotel europeo entabla una amistad con un joven empleado.',
                'user_id' => $admin,
            ],
        ];

        foreach ($peliculas_base as $pelicula) {
            Movie::create($pelicula);
        }
    }
}
