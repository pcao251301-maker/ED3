<?php
// Los nombres de tablas y campos son una lista fija; nunca proceden de la petición.
return [
 'temporadas' => ['title'=>'Temporadas','singular'=>'temporada','table'=>'season','public'=>true,'icon'=>'tv','fields'=>[
  'name'=>['Nombre','text',100], 'year'=>['Año de estreno','number',2015,2100], 'description'=>['Descripción','textarea',5000]]],
 'resenas' => ['title'=>'Reseñas','singular'=>'reseña','table'=>'review','icon'=>'star','fields'=>[
  'season_id'=>['Temporada','season'], 'author'=>['Autor','text',100], 'rating'=>['Calificación (1 a 5)','number',1,5], 'comment'=>['Comentario','textarea',5000]]],
 'personajes' => ['title'=>'Personajes','singular'=>'personaje','table'=>'character_profile','icon'=>'mask','fields'=>[
  'name'=>['Nombre','text',100], 'alias'=>['Identidad heroica','text',100], 'description'=>['Descripción','textarea',5000]]],
 'episodios' => ['title'=>'Episodios','singular'=>'episodio','table'=>'episode','icon'=>'film','fields'=>[
  'season_id'=>['Temporada','season'], 'name'=>['Título','text',150], 'episode_number'=>['Número de episodio','number',1,999], 'synopsis'=>['Sinopsis','textarea',5000]]],
 'miraculous' => ['title'=>'Miraculous','singular'=>'miraculous','table'=>'miraculous','icon'=>'gem','fields'=>[
  'name'=>['Nombre','text',100], 'kwami'=>['Kwami','text',100], 'power'=>['Poder','text',200], 'description'=>['Descripción','textarea',5000]]],
 'usuarios' => ['title'=>'Usuarios','singular'=>'usuario','table'=>'user','icon'=>'users','fields'=>[
  'name'=>['Nombre','text',100], 'phone'=>['Teléfono','tel',20], 'email'=>['Correo electrónico','email',100], 'password'=>['Contraseña','password',72]]],
];
