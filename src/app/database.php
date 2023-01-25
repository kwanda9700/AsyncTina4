<?php

class database
{

    public function selectSuperhero($id)
    {
        $superheroes = [
            1 => ["firstName" => "Clark", "lastName" => "Kent", "aka" => "Superman", "image" => "https://e00-marca.uecdn.es/assets/multimedia/imagenes/2022/10/20/16662224157675.jpg"],
            2 => ["firstName" => "Peter", "lastName" => "Parker", "aka" => "Spiderman", "image" => "https://www.indiewire.com/wp-content/uploads/2021/12/MCDSPMA_SP025.jpg"],
            3 => ["firstName" => "Louis", "lastName" => "Lane", "aka" => "none", "image" => "https://tvline.com/wp-content/uploads/2017/02/lois-lane-amy-adams.jpg?w=620"]

        ];

        return $superheroes[$id];
    }
}
