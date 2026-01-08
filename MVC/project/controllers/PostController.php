<?php
class PostController
{
    public function index()
    {
        // 1. Obtener datos
        $posts = [
            ['title' => 'Descubriendo el arte de la luthería moderna', 'content' => 'Cada guitarra cuenta una historia única, desde la selección de la madera hasta el último detalle del acabado. En nuestro blog exploramos técnicas, entrevistas con luthiers y consejos para quienes buscan perfeccionar su instrumento. Sumérgete en el mundo donde tradición y creatividad se encuentran.'],
            ['title' => 'Entre cuerdas y maderas: secretos de la luthería', 'content' => 'Desde el cuidado de las maderas hasta la precisión en los trastes, cada guitarra refleja la dedicación del luthier. Nuestro blog comparte técnicas, historias y consejos para músicos y aficionados que aman la artesanía detrás de cada instrumento.'],
            ['title' => 'El sonido nace en las manos del luthier', 'content' => 'La magia de una guitarra empieza con la pasión por el detalle. Descubre cómo los luthiers combinan tradición y creatividad para crear instrumentos únicos, y aprende tips para mantener tu guitarra en perfecto estado.'],
        ];

        // 2. Cargar vista
        require 'views/posts/index.php';
    }
}
